<?php namespace Ac0\Erp\Models;

use Brick\Math\BigInteger;
use Model;
use October\Rain\Argon\Argon;

/**
 * Model
 *
 * @property BigInteger $id
 * @property ProductType $product_type
 * @property Company $company
 * @property string $name
 * @property float $percent_commission
 * @property Argon $created_at
 * @property Argon $updated_at
 * @property Argon $deleted_at
 */
class Product extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    /**
     * @var array dates to cast from the database.
     */
    protected $dates = ['deleted_at'];

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'ac0_erp_products';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];

    public $belongsTo = [
        'product_type' => ProductType::class,
        'company' => Company::class,
    ];

}
