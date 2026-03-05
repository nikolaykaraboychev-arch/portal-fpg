<?php namespace Ac0\Erp\Models;

use Backend\Models\User;
use Brick\Math\BigInteger;
use Model;
use October\Rain\Argon\Argon;

/**
 * Model
 *
 * @property BigInteger $id
 * @property Client $client
 * @property User $consultant
 * @property Deal $deal
 * @property string $sector
 * @property Argon $due_date
 * @property float $amount_for_commission
 * @property float $total_amount
 * @property float $percent_commission
 * @property float $commission
 * @property bool $is_paid
 * @property Argon $created_at
 * @property Argon $updated_at
 * @property Argon $deleted_at
 */
class Payment extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    /**
     * @var array dates to cast from the database.
     */
    protected $dates = ['due_date', 'created_at', 'updated_at', 'deleted_at'];

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'ac0_erp_payments';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];

    public $belongsTo = [
        'deal' => Deal::class,
        'client' => Client::class,
        'consultant' => User::class,
    ];

    public $hasMany = [
        'profits' => [Profit::class, 'delete' => true]
    ];

}
