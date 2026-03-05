<?php namespace Ac0\Erp\Models;

use Model;

/**
 * Model
 *
 * @property BigInteger $id
 * @property string $name
 * @property string $sector
 * @property Argon $created_at
 * @property Argon $updated_at
 * @property Argon $deleted_at
 */
class ProductType extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    /**
     * @var array dates to cast from the database.
     */
    protected $dates = ['deleted_at', 'created_at', 'updated_at'];

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'ac0_erp_product_types';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];

}
