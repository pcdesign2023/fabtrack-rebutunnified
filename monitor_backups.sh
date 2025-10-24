#!/bin/bash

# Backup System Monitoring Script
# Run this script via cron to monitor backup system health

set -e

# Configuration
APP_PATH="/path/to/your/laravel/app"  # Update this path
BACKUP_DIR="storage/app/backups"
LOG_FILE="storage/logs/backup_monitor.log"
ALERT_EMAIL="admin@yourdomain.com"  # Update this email
DISK_THRESHOLD=80
MEMORY_THRESHOLD=90

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

# Logging function
log() {
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a "$APP_PATH/$LOG_FILE"
}

# Alert function
alert() {
    local message="$1"
    local subject="Backup System Alert - $(hostname)"
    
    log "ALERT: $message"
    
    # Send email if mail command is available
    if command -v mail &> /dev/null; then
        echo "$message" | mail -s "$subject" "$ALERT_EMAIL"
    fi
    
    # Send to syslog
    logger -t "backup-monitor" "$message"
}

# Check if running as correct user
check_user() {
    if [[ $EUID -eq 0 ]]; then
        log "WARNING: Running as root. Consider using a dedicated user."
    fi
}

# Check disk space
check_disk_space() {
    local usage=$(df "$APP_PATH/$BACKUP_DIR" | awk 'NR==2 {print $5}' | sed 's/%//')
    
    if [ "$usage" -gt "$DISK_THRESHOLD" ]; then
        alert "Disk usage is at ${usage}% for backup directory. Threshold: ${DISK_THRESHOLD}%"
        return 1
    else
        log "Disk usage: ${usage}% (OK)"
        return 0
    fi
}

# Check memory usage
check_memory() {
    local usage=$(free | awk 'NR==2{printf "%.0f", $3*100/$2}')
    
    if [ "$usage" -gt "$MEMORY_THRESHOLD" ]; then
        alert "Memory usage is at ${usage}%. Threshold: ${MEMORY_THRESHOLD}%"
        return 1
    else
        log "Memory usage: ${usage}% (OK)"
        return 0
    fi
}

# Check if mysqldump is working
check_mysqldump() {
    if ! command -v mysqldump &> /dev/null; then
        alert "mysqldump command not found"
        return 1
    fi
    
    # Test mysqldump with a simple query
    if ! mysqldump --version > /dev/null 2>&1; then
        alert "mysqldump is not working properly"
        return 1
    fi
    
    log "mysqldump is working (OK)"
    return 0
}

# Check backup directory permissions
check_permissions() {
    if [ ! -d "$APP_PATH/$BACKUP_DIR" ]; then
        alert "Backup directory does not exist: $APP_PATH/$BACKUP_DIR"
        return 1
    fi
    
    if [ ! -w "$APP_PATH/$BACKUP_DIR" ]; then
        alert "Backup directory is not writable: $APP_PATH/$BACKUP_DIR"
        return 1
    fi
    
    log "Backup directory permissions (OK)"
    return 0
}

# Check recent backup activity
check_recent_backups() {
    local recent_backups=$(find "$APP_PATH/$BACKUP_DIR" -name "backup_*.sql" -mtime -1 | wc -l)
    
    if [ "$recent_backups" -eq 0 ]; then
        log "WARNING: No backups created in the last 24 hours"
        # Don't alert immediately, might be intentional
    else
        log "Recent backups: $recent_backups in last 24 hours (OK)"
    fi
}

# Check backup file integrity
check_backup_integrity() {
    local corrupted_files=0
    
    for file in "$APP_PATH/$BACKUP_DIR"/backup_*.sql; do
        if [ -f "$file" ]; then
            # Check if file is not empty and has SQL content
            if [ ! -s "$file" ] || ! head -n 1 "$file" | grep -q "MySQL dump\|-- Dump\|CREATE TABLE"; then
                log "WARNING: Potentially corrupted backup file: $(basename "$file")"
                ((corrupted_files++))
            fi
        fi
    done
    
    if [ "$corrupted_files" -gt 0 ]; then
        alert "Found $corrupted_files potentially corrupted backup files"
        return 1
    else
        log "Backup file integrity check (OK)"
        return 0
    fi
}

# Check Laravel application health
check_laravel_health() {
    cd "$APP_PATH"
    
    # Check if artisan is working
    if ! php artisan --version > /dev/null 2>&1; then
        alert "Laravel artisan command is not working"
        return 1
    fi
    
    # Check database connection
    if ! php artisan tinker --execute="DB::connection()->getPdo();" > /dev/null 2>&1; then
        alert "Database connection failed"
        return 1
    fi
    
    log "Laravel application health (OK)"
    return 0
}

# Check backup system logs for errors
check_error_logs() {
    local error_count=$(grep -c "Error creating database backup\|Failed to create database backup" "$APP_PATH/storage/logs/laravel.log" 2>/dev/null || echo "0")
    
    if [ "$error_count" -gt 0 ]; then
        log "WARNING: Found $error_count backup errors in logs"
        # Show recent errors
        grep "Error creating database backup\|Failed to create database backup" "$APP_PATH/storage/logs/laravel.log" | tail -5 | while read line; do
            log "ERROR: $line"
        done
    else
        log "No recent backup errors in logs (OK)"
    fi
}

# Generate backup statistics
generate_stats() {
    local total_backups=$(find "$APP_PATH/$BACKUP_DIR" -name "backup_*.sql" | wc -l)
    local total_size=$(du -sh "$APP_PATH/$BACKUP_DIR" 2>/dev/null | cut -f1)
    local oldest_backup=$(find "$APP_PATH/$BACKUP_DIR" -name "backup_*.sql" -printf '%T@ %p\n' | sort -n | head -1 | cut -d' ' -f2-)
    local newest_backup=$(find "$APP_PATH/$BACKUP_DIR" -name "backup_*.sql" -printf '%T@ %p\n' | sort -n | tail -1 | cut -d' ' -f2-)
    
    log "=== Backup Statistics ==="
    log "Total backups: $total_backups"
    log "Total size: $total_size"
    log "Oldest backup: $(basename "$oldest_backup" 2>/dev/null || echo 'None')"
    log "Newest backup: $(basename "$newest_backup" 2>/dev/null || echo 'None')"
}

# Main monitoring function
main() {
    log "Starting backup system monitoring..."
    
    local errors=0
    
    # Run all checks
    check_user || ((errors++))
    check_disk_space || ((errors++))
    check_memory || ((errors++))
    check_mysqldump || ((errors++))
    check_permissions || ((errors++))
    check_laravel_health || ((errors++))
    check_recent_backups
    check_backup_integrity || ((errors++))
    check_error_logs
    
    # Generate statistics
    generate_stats
    
    if [ "$errors" -eq 0 ]; then
        log "All checks passed. Backup system is healthy."
    else
        alert "Backup system monitoring found $errors issues. Please investigate."
    fi
    
    log "Backup system monitoring completed."
}

# Run main function
main "$@"
