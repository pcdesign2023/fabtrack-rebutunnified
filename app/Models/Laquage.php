<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laquage extends Model
{
    protected $table = 'laquage';
    
    protected $fillable = [
        'ordre',
        'client',
        'commande', 
        'OFID',
        'designation',
        'date_production',
        'quantite_planifie',
        'status'
    ];

    
    protected $casts = [
        'client' => 'string',
        'commande' => 'string',
        'OFID' => 'string',
        'designation' => 'string',
        'quantite_planifie' => 'integer',
        'status' => 'string',
    ];

    // Activer les timestamps (created_at, updated_at)
    public $timestamps = true;

    // Constantes pour les valeurs de status
    const STATUS_PLANIFIE = 'Planifié';
    const STATUS_EN_COURS = 'En cours';
    const STATUS_REALISE = 'Réalisé';

    // Ajoutez cette méthode dans votre modèle Laquage
    public static function getValidStatuses()
    {
        return [self::STATUS_PLANIFIE, self::STATUS_EN_COURS, self::STATUS_REALISE];
    }

    /**
     * Relation avec DeclarationLaquage (sans foreign key)
     */
    public function declarations()
    {
        return $this->hasMany(DeclarationLaquage::class, 'laquage_id');
    }
    /**
 * Relation avec les déclarations
 */


    /**
     * Obtenir la dernière déclaration
     */
    public function latestDeclaration()
    {
        return $this->hasOne(DeclarationLaquage::class, 'laquage_id')->latest();
    }
}