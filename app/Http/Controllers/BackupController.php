<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:Administrateur');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $backups = Backup::orderBy('created_at', 'desc')->get();
        return view('backups.index', compact('backups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backups.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'nullable|string|max:500'
        ]);

        try {
            // Generate backup filename with timestamp
            $timestamp = now()->format('Y-m-d_H-i-s');
            $filename = "backup_{$timestamp}.sql";
            
            // Create backups directory if it doesn't exist
            $backupDir = storage_path('app/backups');
            if (!file_exists($backupDir)) {
                mkdir($backupDir, 0755, true);
            }
            
            $filePath = $backupDir . '/' . $filename;
            
            // Get database configuration
            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');
            $port = config('database.connections.mysql.port');
            
            // Create mysqldump command
            $command = sprintf(
                'mysqldump --host=%s --port=%s --user=%s --password=%s --single-transaction --routines --triggers %s > %s',
                escapeshellarg($host),
                escapeshellarg($port),
                escapeshellarg($username),
                escapeshellarg($password),
                escapeshellarg($database),
                escapeshellarg($filePath)
            );
            
            // Execute the backup command
            $output = [];
            $returnVar = 0;
            exec($command, $output, $returnVar);
            
            if ($returnVar !== 0) {
                throw new \Exception('Failed to create database backup. Return code: ' . $returnVar);
            }
            
            // Check if file was created and get its size
            if (!file_exists($filePath)) {
                throw new \Exception('Backup file was not created');
            }
            
            $fileSize = filesize($filePath);
            
            // Store backup information in database
            $backup = Backup::create([
                'filename' => $filename,
                'file_path' => $filePath,
                'file_size' => $fileSize,
                'description' => $request->description,
                'created_by' => auth()->user()->name ?? 'System'
            ]);
            
            Log::info('Database backup created successfully', [
                'filename' => $filename,
                'size' => $fileSize,
                'created_by' => auth()->user()->name ?? 'System'
            ]);
            
            return redirect()->route('backups.index')
                           ->with('success', 'Sauvegarde de la base de données créée avec succès!');
                           
        } catch (\Exception $e) {
            Log::error('Error creating database backup', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->withInput()
                        ->withErrors(['error' => 'Erreur lors de la création de la sauvegarde: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Backup $backup)
    {
        return view('backups.show', compact('backup'));
    }

    /**
     * Download the backup file
     */
    public function download(Backup $backup)
    {
        try {
            if (!file_exists($backup->file_path)) {
                return back()->withErrors(['error' => 'Le fichier de sauvegarde n\'existe plus.']);
            }
            
            return response()->download($backup->file_path, $backup->filename);
            
        } catch (\Exception $e) {
            Log::error('Error downloading backup file', [
                'backup_id' => $backup->id,
                'error' => $e->getMessage()
            ]);
            
            return back()->withErrors(['error' => 'Erreur lors du téléchargement du fichier.']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Backup $backup)
    {
        try {
            // Delete the physical file
            if (file_exists($backup->file_path)) {
                unlink($backup->file_path);
            }
            
            // Delete the database record
            $backup->delete();
            
            Log::info('Backup deleted successfully', [
                'backup_id' => $backup->id,
                'filename' => $backup->filename,
                'deleted_by' => auth()->user()->name ?? 'System'
            ]);
            
            return redirect()->route('backups.index')
                           ->with('success', 'Sauvegarde supprimée avec succès!');
                           
        } catch (\Exception $e) {
            Log::error('Error deleting backup', [
                'backup_id' => $backup->id,
                'error' => $e->getMessage()
            ]);
            
            return back()->withErrors(['error' => 'Erreur lors de la suppression de la sauvegarde.']);
        }
    }
}
