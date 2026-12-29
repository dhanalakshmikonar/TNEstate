<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
class Property extends Model {
 public const LOCALITY = 'Tilak Nagar';

 protected $guarded=[]; protected $casts=['attributes'=>'array','images'=>'array','parking'=>'boolean','is_sample'=>'boolean'];

 protected static function booted(): void {
  static::addGlobalScope('tilak_nagar',fn(Builder $query)=>$query->where('locality',self::LOCALITY));
 }

 public function priceLabel(): string { return $this->transaction_type==='sale'?'₹ '.number_format($this->price):'₹ '.number_format($this->monthly_rent).' / month'; }
 public function referenceImage(): string {
  $images=config("properties.{$this->category}.reference_images",[]);
  return $images ? $images[$this->id % count($images)] : config("properties.{$this->category}.image");
 }
}
