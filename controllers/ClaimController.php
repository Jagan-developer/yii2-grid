<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\ClaimRecord;
use app\models\ClaimRecordSearch;
use app\models\ColumnConfig;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class ClaimController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::class,
                    'actions' => [
                        'delete' => ['POST'],
                        'save-config' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all ClaimRecord models.
     */
    public function actionIndex()
    {
        $searchModel = new ClaimRecordSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        // Get columns configuration
        $columnConfigs = ColumnConfig::getGridColumns();
        $visibleColumns = ColumnConfig::getVisibleColumnKeys();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'columnConfigs' => $columnConfigs,
            'visibleColumns' => $visibleColumns,
        ]);
    }

    /**
     * Returns child records for inline expand (AJAX)
     */
    public function actionDetails($id)
    {
        $model = $this->findModel($id);
        return $this->renderPartial('_details', [
            'model' => $model,
        ]);
    }

    /**
     * Fetches column configuration (AJAX GET)
     */
    public function actionGetConfig()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $configs = ColumnConfig::getGridColumns();
        $formattedConfigs = [];
        foreach ($configs as $config) {
            $formattedConfigs[] = [
                'column_key' => $config->column_key,
                'label' => $config->label,
                'is_visible' => (int)$config->is_visible,
            ];
        }
        return [
            'success' => true,
            'data' => $formattedConfigs
        ];
    }

    /**
     * Saves grid column configuration (AJAX POST)
     */
    public function actionSaveConfig()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        if (Yii::$app->request->isPost) {
            $columns = Yii::$app->request->post('columns', []);
            
            // Begin transaction to be safe
            $transaction = Yii::$app->db->beginTransaction();
            try {
                // Set all to 0 (hidden)
                ColumnConfig::updateAll(['is_visible' => 0]);
                
                // Set selected to 1 (visible)
                if (!empty($columns)) {
                    ColumnConfig::updateAll(['is_visible' => 1], ['column_key' => $columns]);
                }
                
                $transaction->commit();
                return [
                    'success' => true,
                    'message' => 'Configuration saved successfully.'
                ];
            } catch (\Exception $e) {
                $transaction->rollBack();
                return [
                    'success' => false,
                    'message' => 'Failed to save configuration: ' . $e->getMessage()
                ];
            }
        }
        return [
            'success' => false,
            'message' => 'Invalid request method.'
        ];
    }

    /**
     * Exports all records to Excel
     */
    public function actionExport()
    {
        $records = ClaimRecord::find()->all();
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Claim Records');

        // Map all potential columns to their labels, attributes, and formatting
        $columnMapping = [
            'file_number' => ['header' => 'File Number', 'attribute' => 'file_number', 'format' => 'text'],
            'manager_name' => ['header' => 'Manager Name', 'attribute' => 'manager_name', 'format' => 'text'],
            'service_provider_name' => ['header' => 'Service Provide Name', 'attribute' => 'service_provider_name', 'format' => 'text'],
            'claim_number' => ['header' => 'Claim Number', 'attribute' => 'claim_number', 'format' => 'text'],
            'assignment_id' => ['header' => 'Assignment ID', 'attribute' => 'assignment_id', 'format' => 'text'],
            'company_name' => ['header' => 'Company Name', 'attribute' => 'company_name', 'format' => 'text'],
            'invoice_date' => ['header' => 'Invoice Date', 'attribute' => 'invoice_date', 'format' => 'date'],
            'closing_date' => ['header' => 'Closing Date', 'attribute' => 'closing_date', 'format' => 'date'],
            'expenses' => ['header' => 'Expenses', 'attribute' => 'expenses', 'format' => 'currency'],
            'sales_tax' => ['header' => 'Sale Tax', 'attribute' => 'sales_tax', 'format' => 'currency'],
            'payment_amount' => ['header' => 'Payment Amount', 'attribute' => 'payment_amount', 'format' => 'currency'],
            'balance_amount' => ['header' => 'Balance Amount', 'attribute' => 'balance_amount', 'format' => 'currency'],
            'payment_date' => ['header' => 'Payment Date', 'attribute' => 'payment_date', 'format' => 'date'],
            'loss_amount' => ['header' => 'Loss Amount', 'attribute' => 'loss_amount', 'format' => 'currency'],
        ];

        // Retrieve the currently visible columns from the database configuration
        $visibleColumns = ColumnConfig::getVisibleColumnKeys();
        
        $exportColumns = [];
        foreach ($visibleColumns as $key) {
            if (isset($columnMapping[$key])) {
                $exportColumns[$key] = $columnMapping[$key];
            }
        }
        
        // If no columns are visible (fallback), export all
        if (empty($exportColumns)) {
            $exportColumns = $columnMapping;
        }

        // Write headers dynamically
        $colIndex = 1;
        foreach ($exportColumns as $key => $info) {
            $colString = Coordinate::stringFromColumnIndex($colIndex);
            $sheet->setCellValue($colString . '1', $info['header']);
            // Bold header style
            $sheet->getStyle($colString . '1')->getFont()->setBold(true);
            // Set column width to auto
            $sheet->getColumnDimension($colString)->setAutoSize(true);
            $colIndex++;
        }

        // Write data rows dynamically
        $rowNum = 2;
        foreach ($records as $record) {
            $colIndex = 1;
            foreach ($exportColumns as $key => $info) {
                $colString = Coordinate::stringFromColumnIndex($colIndex);
                $value = $record->{$info['attribute']};
                
                if ($info['format'] === 'date') {
                    $sheet->setCellValue($colString . $rowNum, $value ? date('Y-m-d', strtotime($value)) : '');
                } elseif ($info['format'] === 'currency') {
                    $sheet->setCellValue($colString . $rowNum, $value);
                    $sheet->getStyle($colString . $rowNum)->getNumberFormat()->setFormatCode('$#,##0.00');
                } else {
                    $sheet->setCellValue($colString . $rowNum, $value);
                }
                $colIndex++;
            }
            $rowNum++;
        }

        // Redirect output to a client’s web browser (Xlsx)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Claim_Records_' . date('Ymd_His') . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Finds the ClaimRecord model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     */
    protected function findModel($id)
    {
        if (($model = ClaimRecord::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
