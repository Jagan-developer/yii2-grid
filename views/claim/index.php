<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\ClaimRecordSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\ColumnConfig[] $columnConfigs */
/** @var array $visibleColumns */

$this->title = 'Dynamic Grid & Column Configuration';
$this->params['breadcrumbs'][] = $this->title;

// Define details and configuration actions
$detailsUrl = Url::to(['claim/details']);
$saveConfigUrl = Url::to(['claim/save-config']);
$getConfigUrl = Url::to(['claim/get-config']);

// List of all possible columns definition
$allColumns = [
    'file_number' => [
        'attribute' => 'file_number',
        'label' => 'File Number',
        'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Search File #'],
    ],
    'manager_name' => [
        'attribute' => 'manager_name',
        'label' => 'Manager Name',
        'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Search Manager'],
    ],
    'service_provider_name' => [
        'attribute' => 'service_provider_name',
        'label' => 'Service Provide Name',
        'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Search Provider'],
    ],
    'claim_number' => [
        'attribute' => 'claim_number',
        'label' => 'Claim Number',
        'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Search Claim #'],
    ],
    'assignment_id' => [
        'attribute' => 'assignment_id',
        'label' => 'Assignment ID',
        'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Search Assignment'],
    ],
    'company_name' => [
        'attribute' => 'company_name',
        'label' => 'Company Name',
        'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Search Company'],
    ],
    'invoice_date' => [
        'attribute' => 'invoice_date',
        'label' => 'Invoice Date',
        'format' => ['date', 'php:Y-m-d'],
        'filter' => Html::activeInput('date', $searchModel, 'invoice_date', ['class' => 'form-control form-control-sm']),
    ],
    'closing_date' => [
        'attribute' => 'closing_date',
        'label' => 'Closing Date',
        'format' => ['date', 'php:Y-m-d'],
        'filter' => Html::activeInput('date', $searchModel, 'closing_date', ['class' => 'form-control form-control-sm']),
    ],
    'expenses' => [
        'attribute' => 'expenses',
        'label' => 'Expenses',
        'value' => function ($model) {
            return '$' . number_format($model->expenses, 2);
        },
        'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Min expenses'],
    ],
    'sales_tax' => [
        'attribute' => 'sales_tax',
        'label' => 'Sale Tax',
        'value' => function ($model) {
            return '$' . number_format($model->sales_tax, 2);
        },
        'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Min tax'],
    ],
    'payment_amount' => [
        'attribute' => 'payment_amount',
        'label' => 'Payment Amount',
        'value' => function ($model) {
            return '$' . number_format($model->payment_amount, 2);
        },
        'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Min payment'],
    ],
    'balance_amount' => [
        'attribute' => 'balance_amount',
        'label' => 'Balance Amount',
        'value' => function ($model) {
            return '$' . number_format($model->balance_amount, 2);
        },
        'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Min balance'],
    ],
    'payment_date' => [
        'attribute' => 'payment_date',
        'label' => 'Payment Date',
        'value' => function ($model) {
            return $model->payment_date ? date('Y-m-d', strtotime($model->payment_date)) : '';
        },
        'filter' => Html::activeInput('date', $searchModel, 'payment_date', ['class' => 'form-control form-control-sm']),
    ],
    'loss_amount' => [
        'attribute' => 'loss_amount',
        'label' => 'Loss Amount',
        'value' => function ($model) {
            return '$' . number_format($model->loss_amount, 2);
        },
        'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Min loss'],
    ],
];

// Reconstruct columns array based on current visibility database records
$gridColumns = [];

// Prefix with inline expansion column (always visible)
$gridColumns[] = [
    'class' => 'yii\grid\Column',
    'header' => '',
    'contentOptions' => ['class' => 'expand-column-cell', 'style' => 'width: 40px; text-align: center; vertical-align: middle;'],
    'content' => function ($model) {
        return '<span class="expand-icon-btn" data-id="' . $model->id . '" style="cursor: pointer; font-size: 16px; color: #4f46e5; transition: transform 0.2s;">&#x2193;</span>';
    }
];

// Dynamic columns
foreach ($visibleColumns as $key) {
    if (isset($allColumns[$key])) {
        $gridColumns[] = $allColumns[$key];
    }
}
?>

<style>
    .claim-grid-container {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.025);
        border: 1px solid #e2e8f0;
        overflow: hidden;
        padding: 24px;
        margin-top: 20px;
    }
    .grid-header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }
    .grid-title-area {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .grid-title-badge {
        background-color: #e0e7ff;
        color: #4f46e5;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 9999px;
    }
    .grid-title {
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
        letter-spacing: -0.5px;
    }
    .btn-premium-primary {
        background-color: #4f46e5;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 500;
        font-size: 14px;
        box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-premium-primary:hover {
        background-color: #4338ca;
        color: white;
        box-shadow: 0 6px 8px -1px rgba(79, 70, 229, 0.3);
        transform: translateY(-1px);
    }
    .btn-premium-secondary {
        background-color: #ffffff;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-premium-secondary:hover {
        background-color: #f8fafc;
        color: #1e293b;
        border-color: #94a3b8;
        transform: translateY(-1px);
    }
    .table-premium {
        border-collapse: separate;
        border-spacing: 0;
    }
    .table-premium th {
        background-color: #f8fafc;
        color: #475569;
        font-weight: 600;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
        padding: 14px 16px;
        vertical-align: middle;
    }
    .table-premium td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #334155;
        vertical-align: middle;
    }
    .table-premium tbody tr:hover {
        background-color: #faf5ff !important;
    }
    .expand-icon-btn {
        display: inline-block;
        width: 24px;
        height: 24px;
        line-height: 22px;
        text-align: center;
        background-color: #f1f5f9;
        border-radius: 50%;
        transition: all 0.2s;
    }
    .expand-icon-btn:hover {
        background-color: #e0e7ff;
        color: #4f46e5 !important;
        transform: scale(1.1);
    }
    
    /* Config switches styling */
    .premium-switch-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 18px;
        border-radius: 8px;
        background-color: #f8fafc;
        margin-bottom: 8px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s;
    }
    .premium-switch-item:hover {
        background-color: #f1f5f9;
        border-color: #cbd5e1;
    }
    .premium-switch-label {
        font-size: 14px;
        font-weight: 500;
        color: #334155;
    }
    .expanded-details-row {
        background-color: #f8fafc !important;
    }
    
    /* Grid Pagination styling */
    .pagination {
        display: flex;
        justify-content: flex-end;
        gap: 4px;
        margin-top: 20px;
    }
    .pagination li {
        list-style: none;
    }
    .pagination li a, .pagination li span {
        display: inline-block;
        padding: 6px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        color: #334155;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.2s;
    }
    .pagination li a:hover {
        background-color: #f1f5f9;
        border-color: #94a3b8;
    }
    .pagination li.active span {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: #ffffff;
    }
    .pagination li.disabled span {
        color: #94a3b8;
        border-color: #e2e8f0;
        cursor: not-allowed;
    }
</style>

<div class="claim-grid-container">

    <div class="grid-header-actions">
        <div class="grid-title-area">
            <h1 class="grid-title">Claims Dashboard</h1>
            <span class="grid-title-badge"><?= $dataProvider->getTotalCount() ?> Claims</span>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn-premium-secondary" data-bs-toggle="modal" data-bs-target="#gridConfigModal">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-gear" viewBox="0 0 16 16">
                    <path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z"/>
                    <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.893 1.64.902 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52l-.094-.319zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.185 1.185l-.16.291a1.873 1.873 0 0 0 1.115 2.693l.319.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.185l-.291-.16a1.873 1.873 0 0 0-2.693 1.115l-.094.319c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.693-1.115l-.291.16c-.764.415-1.6-.42-1.185-1.185l.16-.291a1.873 1.873 0 0 0-1.115-2.693l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094a1.873 1.873 0 0 0 1.115-2.693l-.16-.291c-.415-.764.42-1.6 1.185-1.185l.291.16a1.873 1.873 0 0 0 2.693-1.115l.094-.319z"/>
                </svg>
                Configure Columns
            </button>
            <a href="<?= Url::to(['claim/export']) ?>" class="btn-premium-primary" data-pjax="0">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-excel" viewBox="0 0 16 16">
                    <path d="M5.884 6.68a.5.5 0 1 0-.768.64L7.349 10l-2.233 2.68a.5.5 0 0 0 .768.64L8 10.781l2.116 2.54a.5.5 0 0 0 .768-.641L8.651 10l2.233-2.68a.5.5 0 0 0-.768-.64L8 9.219l-2.116-2.54z"/>
                    <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"/>
                </svg>
                Download Excel
            </a>
        </div>
    </div>

    <?php Pjax::begin([
        'id' => 'claim-grid-pjax',
        'enablePushState' => false,
        'scrollTo' => false,
        'timeout' => 5000,
    ]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => $gridColumns,
        'tableOptions' => ['class' => 'table table-premium align-middle'],
        'summaryOptions' => ['class' => 'text-muted mb-3 fs-6'],
        'layout' => "{summary}\n<div class='table-responsive'>{items}</div>\n{pager}",
        'pager' => [
            'options' => ['class' => 'pagination'],
            'linkContainerOptions' => ['class' => 'page-item'],
            'linkOptions' => ['class' => 'page-link'],
            'disabledListItemSubTagOptions' => ['tag' => 'span', 'class' => 'page-link'],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>

<!-- Column Configuration Modal -->
<div class="modal fade" id="gridConfigModal" tabindex="-1" aria-labelledby="gridConfigModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 14px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 20px;">
                <h5 class="modal-title" id="gridConfigModalLabel" style="font-weight: 700; color: #0f172a; font-size: 18px;">Grid Configuration</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="config-form" action="<?= $saveConfigUrl ?>" method="POST">
                <div class="modal-body" style="padding: 20px; max-height: 400px; overflow-y: auto;">
                    <p style="color: #64748b; font-size: 13px; margin-bottom: 20px;">Select columns to be displayed in the claims data grid.</p>
                    
                    <!-- CSRF Token -->
                    <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                    
                    <div id="config-toggles-container">
                        <div class="text-center p-4">
                            <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 20px; gap: 8px;">
                    <button type="button" class="btn btn-premium-secondary m-0" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="save-config-btn" class="btn btn-premium-primary m-0">Save Configuration</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$js = <<<JS
// Grid row expansion logic
$(document).on('click', '.expand-icon-btn', function() {
    var btn = $(this);
    var id = btn.data('id');
    var parentRow = btn.closest('tr');
    var table = parentRow.closest('table');
    
    // Check if currently expanded
    var isExpanded = parentRow.next('.expanded-details-row').length > 0;
    
    // Collapse any other expanded rows
    table.find('.expanded-details-row').remove();
    table.find('.expand-icon-btn').html('&#x2193;').css('transform', 'rotate(0deg)');
    
    if (isExpanded) {
        // Was expanded, now collapsed, so we do nothing else
        return;
    }
    
    // Calculate total visible columns to set colspan
    var colCount = parentRow.find('td').length;
    
    // Show a loading row
    var loadingRow = $('<tr class="expanded-details-row"><td colspan="' + colCount + '" class="text-center p-4"><div class="spinner-border text-primary spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div></td></tr>');
    parentRow.after(loadingRow);
    btn.html('&#x2191;').css('transform', 'rotate(180deg)'); // Arrow up
    
    // Fetch details via AJAX
    $.ajax({
        url: '{$detailsUrl}',
        type: 'GET',
        data: { id: id },
        success: function(html) {
            loadingRow.find('td').html(html);
        },
        error: function() {
            loadingRow.find('td').html('<div class="alert alert-danger m-2">Failed to load details.</div>');
        }
    });
});

// Grid configuration fetch via AJAX
$('#gridConfigModal').on('show.bs.modal', function () {
    var container = $('#config-toggles-container');
    container.html('<div class="text-center p-4"><div class="spinner-border text-primary spinner-border-sm" role="status"></div></div>');
    
    $.ajax({
        url: '{$getConfigUrl}',
        type: 'GET',
        success: function(response) {
            if (response.success) {
                container.empty();
                response.data.forEach(function(config) {
                    var checked = config.is_visible ? 'checked' : '';
                    var item = $('<div class="premium-switch-item">' +
                        '<span class="premium-switch-label">' + $('<div>').text(config.label + ' (' + config.column_key + ')').html() + '</span>' +
                        '<div class="form-check form-switch m-0 p-0" style="min-height: auto;">' +
                            '<input class="form-check-input" type="checkbox" role="switch" ' +
                                   'id="switch-' + config.column_key + '" ' +
                                   'name="columns[]" ' +
                                   'value="' + config.column_key + '" ' +
                                   checked + ' ' +
                                   'style="width: 2.8em; height: 1.5em; cursor: pointer; float: none; margin-left: 0;">' +
                        '</div>' +
                    '</div>');
                    container.append(item);
                });
            } else {
                container.html('<div class="alert alert-danger">Failed to load configuration.</div>');
            }
        },
        error: function() {
            container.html('<div class="alert alert-danger">Failed to load configuration.</div>');
        }
    });
});

// Grid configuration save via AJAX
$('#config-form').on('submit', function(e) {
    e.preventDefault();
    var form = $(this);
    var saveBtn = $('#save-config-btn');
    
    saveBtn.prop('disabled', true).text('Saving...');
    
    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: form.serialize(),
        success: function(response) {
            saveBtn.prop('disabled', false).text('Save Configuration');
            if (response.success) {
                // Close modal using Bootstrap 5 API
                var modalEl = document.getElementById('gridConfigModal');
                var modal = bootstrap.Modal.getInstance(modalEl);
                modal.hide();
                
                // Reload Pjax grid
                $.pjax.reload({container: '#claim-grid-pjax', async: false});
            } else {
                alert(response.message || 'An error occurred while saving.');
            }
        },
        error: function() {
            saveBtn.prop('disabled', false).text('Save Configuration');
            alert('A network error occurred.');
        }
    });
});
JS;
$this->registerJs($js);
?>
