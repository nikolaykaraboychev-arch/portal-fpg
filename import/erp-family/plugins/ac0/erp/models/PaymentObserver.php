<?php namespace Ac0\Erp\Models;

use Ac0\Erp\Helpers\CommissionHelper;
use Ac0\Erp\Helpers\UserHelper;
use DB;

class PaymentObserver
{
    /**
     * Handle the Payment "created" event.
     *
     * @param Payment $payment
     * @return void
     */
    public function created(Payment $payment): void
    {
        $this->calculateProfits($payment);
    }

    public function updated(Payment $payment): void
    {
        $this->calculateProfits($payment);
    }

    /**
     * @param Payment $payment
     * @return void
     */
    private function calculateProfits(Payment $payment): void
    {
        $payment->profits()->forceDelete();

        $currentConsultantId = $payment->consultant->id;
        $sector = $payment->sector;
        $users = UserHelper::getCommissionUsers($currentConsultantId, $sector);

        $currentUser = $users[$currentConsultantId];
        $lastPercent = 0;
        $currentLevelPercent = 0;

        do {
            $currentLevelPercent = $currentUser->{'level_' . $sector}->commission;
            if (floatval($currentLevelPercent) === 85.00 && floatval($lastPercent) === 85.00) {
                $currentLevelPercent = 90.00;
            }
            $currentPercent = $currentLevelPercent - $lastPercent;

            $profit = new Profit;
            $profit->payment = $payment;
            $profit->consultant = $currentUser;
            $profit->amount = CommissionHelper::calculateCommission($payment->commission, $currentPercent);
            $profit->percent_commission = $currentPercent;
            $profit->is_paid = $payment->is_paid;
            $profit->save();

            $lastPercent = $currentLevelPercent;
            $currentUser = $users[$currentUser->{'parent_' . $sector . '_id'}] ?? null;
        } while ($currentUser);
    }
}
