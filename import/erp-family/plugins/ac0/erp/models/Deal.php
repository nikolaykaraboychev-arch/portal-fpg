<?php namespace Ac0\Erp\Models;

use Backend\Classes\FilterScope;
use Backend\Models\User;
use Brick\Math\BigInteger;
use Model;
use October\Rain\Argon\Argon;
use October\Rain\Database\Builder;
use October\Rain\Database\Collection;

/**
 * Model
 *
 * @property BigInteger $id
 * @property Product $product
 * @property Client $client
 * @property User $consultant
 * @property string $document_number
 * @property string $reg_number
 * @property bool $is_entered_in_sirma
 * @property bool $is_paid
 * @property float $prize
 * @property float $full_prize
 * @property int $payments_count
 * @property Argon $from
 * @property Argon $to
 * @property Argon $created_at
 * @property Argon $updated_at
 * @property Argon $deleted_at
 * @property Collection $payments
 * @method \October\Rain\Database\Relations\HasMany $payments
 */
class Deal extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    /**
     * @var array dates to cast from the database.
     */
    protected $dates = ['from', 'to', 'created_at', 'updated_at', 'deleted_at'];

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'ac0_erp_deals';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];

    public $belongsTo = [
        'product' => Product::class,
        'client' => Client::class,
        'consultant' => User::class,
    ];

    public $hasMany = [
        'payments' => [Payment::class, 'delete' => true],
    ];

    public $attachMany = [
        'files' => ['System\Models\File', 'public' => false],
    ];

    public function getNameAttribute()
    {
        return $this->product->name . ' (' . $this->document_number . ')';
    }

    public static function sectors(Builder $query, FilterScope $value) {
        $currentValue = $value->value;

        if (!empty($currentValue)) {
            $query->whereHas('product.product_type', function (Builder $query) use ($currentValue) {
                $query->whereIn('sector', $currentValue);
            });
        }
    }

}
