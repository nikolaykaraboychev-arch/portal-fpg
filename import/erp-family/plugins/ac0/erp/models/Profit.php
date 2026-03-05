<?php namespace Ac0\Erp\Models;

use Backend\Models\User;
use Brick\Math\BigInteger;
use Model;
use October\Rain\Argon\Argon;

/**
 * Model
 *
 * @property BigInteger $id
 * @property int $consultant_id
 * @property User $consultant
 * @property BigInteger $payment_id
 * @property Payment $payment
 * @property float $percent_commission
 * @property float $amount
 * @property bool $is_paid
 * @property Argon $created_at
 * @property Argon $updated_at
 * @property Argon $deleted_at
 */
class Profit extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    /**
     * @var array dates to cast from the database.
     */
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'ac0_erp_profits';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];

    public $belongsTo = [
        'consultant' => User::class,
        'payment' => Payment::class,
    ];

}
