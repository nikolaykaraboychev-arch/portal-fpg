<div class="scoreboard">
    <div data-control="toolbar">
        <div class="scoreboard-item title-value">
            <h4><?= trans('ac0.erp::lang.consultant') ?></h4>
            <p class="oc-icon-star"><?= $current_user->first_name . ' ' . $current_user->last_name; ?></p>
        </div>
    </div>
</div>

<div class="scoreboard">
    <div data-control="toolbar">

        <div class="scoreboard-item title-value">
            <h4><?= trans('ac0.erp::lang.sectors.insurance') ?></h4>
            <p><?= $current_user->level_insurance ? $current_user->level_insurance->name : ''; ?></p>
            <p class="description"><?= $current_user->parent_insurance ? $current_user->parent_insurance->full_name : ''; ?></p>
        </div>

        <div class="scoreboard-item title-value">
            <h4><?= trans('ac0.erp::lang.sectors.pension_funds') ?></h4>
            <p><?= $current_user->level_pension_funds ? $current_user->level_pension_funds->name : ''; ?></p>
            <p class="description"><?= $current_user->parent_pension_funds ? $current_user->parent_pension_funds->full_name : ''; ?></p>
        </div>

        <div class="scoreboard-item title-value">
            <h4><?= trans('ac0.erp::lang.sectors.credits') ?></h4>
            <p><?= $current_user->level_credits ? $current_user->level_credits->name : ''; ?></p>
            <p class="description"><?= $current_user->parent_credits ? $current_user->parent_credits->full_name : ''; ?></p>
        </div>

        <div class="scoreboard-item title-value">
            <h4><?= trans('ac0.erp::lang.sectors.medical_tourism') ?></h4>
            <p><?= $current_user->level_medical_tourism ? $current_user->level_medical_tourism->name : ''; ?></p>
            <p class="description"><?= $current_user->parent_medical_tourism ? $current_user->parent_medical_tourism->full_name : ''; ?></p>
        </div>

        <div class="scoreboard-item title-value">
            <h4><?= trans('ac0.erp::lang.sectors.investment_products') ?></h4>
            <p><?= $current_user->level_investment_products ? $current_user->level_investment_products->name : ''; ?></p>
            <p class="description"><?= $current_user->parent_investment_products ? $current_user->parent_investment_products->full_name : ''; ?></p>
        </div>

    </div>
</div>
