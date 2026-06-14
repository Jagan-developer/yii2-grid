<?php
/** @var app\models\ClaimRecord $model */
?>
<div class="row-details-wrapper" style="padding: 20px 30px; background-color: #f8fafc; border-top: 2px solid #e2e8f0; border-bottom: 2px solid #e2e8f0;">
    <h5 style="margin-top: 0; margin-bottom: 15px; color: #1e293b; font-weight: 600; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; display: flex; align-items: center; gap: 8px;">
        <span style="display: inline-block; width: 4px; height: 16px; background-color: #4f46e5; border-radius: 2px;"></span>
        Claim History Details
    </h5>
    <?php if (empty($model->historyRecords)): ?>
        <p class="text-muted" style="margin: 0; font-size: 13px;">No history records found for this claim.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm table-bordered align-middle" style="margin: 0; font-size: 13px; background-color: #ffffff; border-radius: 6px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <thead>
                    <tr style="background-color: #f1f5f9; color: #475569; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 12px 10px; font-weight: 600; text-transform: uppercase; font-size: 11px;">History Type</th>
                        <th style="padding: 12px 10px; font-weight: 600; text-transform: uppercase; font-size: 11px;">Trans Date</th>
                        <th style="padding: 12px 10px; font-weight: 600; text-transform: uppercase; font-size: 11px;">Description</th>
                        <th style="padding: 12px 10px; font-weight: 600; text-transform: uppercase; font-size: 11px;">Memo</th>
                        <th style="padding: 12px 10px; font-weight: 600; text-transform: uppercase; font-size: 11px; text-align: right;">Amount Due</th>
                        <th style="padding: 12px 10px; font-weight: 600; text-transform: uppercase; font-size: 11px; text-align: right;">Amount</th>
                        <th style="padding: 12px 10px; font-weight: 600; text-transform: uppercase; font-size: 11px; text-align: right;">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($model->historyRecords as $history): ?>
                        <tr style="transition: background-color 0.2s; border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px 10px; color: #334155; font-weight: 500;"><?= htmlspecialchars($history->history_type) ?></td>
                            <td style="padding: 12px 10px; color: #64748b;"><?= date('m/d/Y h:i:s A', strtotime($history->trans_date)) ?></td>
                            <td style="padding: 12px 10px;">
                                <span style="display: inline-block; padding: 4px 8px; font-size: 11px; font-weight: 600; border-radius: 4px; background-color: #e0f2fe; color: #0369a1; text-transform: uppercase; letter-spacing: 0.3px;">
                                    <?= htmlspecialchars($history->description) ?>
                                </span>
                            </td>
                            <td style="padding: 12px 10px; color: #475569; max-width: 350px; font-style: italic; font-size: 12px;"><?= htmlspecialchars($history->memo) ?></td>
                            <td style="padding: 12px 10px; text-align: right; color: #1e293b; font-weight: 600;">$<?= number_format($history->amount_due, 2) ?></td>
                            <td style="padding: 12px 10px; text-align: right; color: #15803d; font-weight: 600;">$<?= number_format($history->amount, 2) ?></td>
                            <td style="padding: 12px 10px; text-align: right; color: #b91c1c; font-weight: 600;">$<?= number_format($history->balance, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
