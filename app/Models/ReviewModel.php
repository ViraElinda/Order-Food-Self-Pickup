<?php
namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table = 'review';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_pesanan','id_menu','id_pembeli','rating','review','created_at','updated_at'];
    protected $useTimestamps = true;
    protected $useAutoIncrement = true;
}
