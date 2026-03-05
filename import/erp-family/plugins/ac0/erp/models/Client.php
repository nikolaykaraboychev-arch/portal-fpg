<?php namespace Ac0\Erp\Models;

use Brick\Math\BigInteger;
use Model;
use October\Rain\Argon\Argon;

/**
 * Model
 *
 * @property BigInteger $id
 * @property Lead $lead
 * @property string $name
 * @property string $egn
 * @property string $phone
 * @property string $email
 * @property Argon $created_at
 * @property Argon $updated_at
 * @property Argon $deleted_at
 */
class Client extends Model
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
    public $table = 'ac0_erp_clients';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];

    public $belongsTo = [
        'lead' => Lead::class,
    ];

    public $hasMany = [
        'deals' => Deal::class,
    ];

}
