<?php namespace Ac0\Erp\Models;

use Ac0\Erp\Helpers\CommissionHelper;

class DealObserver
{
    /**
     * Handle the Deal "created" event.
     *
     * @param Deal $deal
     * @return void
     */
    public function created(Deal $deal): void
    {
        $this->calculatePayments($deal);
    }

    /**
     * Handle the Deal "updated" event.
     *
     * @param Deal $deal
     * @return void
     */
    public function updated(Deal $deal): void
    {
        $this->calculatePayments($deal);
    }

    /**
     * @param Deal $deal
     * @return void
     */
    private function calculatePayments(Deal $deal): void
    {
        if (!$this->shouldRecalculate($deal)) {
            return;
        }

        $count = $deal->payments_count;
        $daysDiff = intval($deal->from->diff($deal->to)->days);
        $daysBetween = floor($daysDiff / $count);
        $forCommissionAmount = $deal->prize / $count;
        $paymentAmount = $deal->full_prize / $count;

        $deal->payments()->forceDelete();

        $nextPaymentDate = $deal->from->copy();
        for ($i = 0; $i < $count; $i++) {
            $payment = new Payment;
            $payment->client = $deal->client;
            $payment->consultant = $deal->consultant;
            $payment->deal = $deal;
            $payment->due_date = $nextPaymentDate->copy();
            $payment->amount_for_commission = $forCommissionAmount;
            $payment->total_amount = $paymentAmount;
            $payment->percent_commission = $deal->product->percent_commission;
            $payment->sector = $deal->product->product_type->sector;
            $payment->commission = CommissionHelper::calculateCommission($forCommissionAmount, $deal->product->percent_commission);
            $payment->save();

            $nextPaymentDate->addDays($daysBetween);
        }
    }

    /**
     * @param Deal $deal
     * @return bool
     */
    private function shouldRecalculate(Deal $deal): bool
    {
        if ($deal->wasChanged(['payments_count', 'consultant_id'])) {
            return true;
        }

        return floatval($deal->getOriginal('prize')) != $deal->prize || floatval($deal->getOriginal('full_prize')) != $deal->full_prize;
    }
}
