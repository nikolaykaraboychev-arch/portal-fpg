<?php if (count($items)): ?>
    <div class="list-preview list-flush">
        <div class="control-list">
            <table class="table data" data-control="rowlink">
                <thead>
                <tr>
                    <th><span><?= e(trans('ac0.erp::lang.consultant')); ?></span></th>
                    <th><span><?= e(trans('ac0.erp::lang.percent_commission')); ?></span></th>
                    <th><span><?= e(trans('ac0.erp::lang.amount')); ?></span></th>
                    <th><span><?= e(trans('ac0.erp::lang.is_paid')); ?></span></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <?= e($item->consultant->fullName) ?>
                        </td>
                        <td>
                            <?= e($item->percent_commission) ?>
                        </td>
                        <td>
                            <?= e($item->amount) ?>
                        </td>
                        <td class="list-cell-type-switch">
                            <span class="list-switch <?= $item->is_paid ? "is-true" : "is-false" ?>">
                                <i class="<?= $item->is_paid ? "icon-check" : "icon-times" ?>" data-bs-toggle="tooltip" aria-label="<?= $item->is_paid ? "Да" : "Не" ?>" data-bs-original-title="<?= $item->is_paid ? "Да" : "Не" ?>"></i>
                            </span>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif ?>
