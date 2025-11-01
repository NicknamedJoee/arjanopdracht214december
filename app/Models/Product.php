<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'Product';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Naam','Barcode','IsActief','Opmerking'
    ];

    public function magazijn() { return $this->hasOne(Magazijn::class,'ProductId'); }
    public function allergenen() {
        return $this->belongsToMany(Allergeen::class,'ProductPerAllergeen','ProductId','AllergeenId')
            ->withPivot('Id')->as('pivotRow');
    }
    public function leveringen() {
        return $this->hasMany(ProductPerLeverancier::class,'ProductId');
    }
}