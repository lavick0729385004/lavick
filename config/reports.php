<?php

return [
    'reports' => [
        'financial' => [
            'DailyCollectionsReport' => 'Daily Collections',
            'RevenueReport' => 'Revenue Report',
            'OutstandingReceivablesReport' => 'Outstanding Receivables',
            'InsuranceAgingReport' => 'Insurance Claims Aging',
            'PaymentReconciliationReport' => 'Payment Reconciliation',
            'RefundsReport' => 'Refunds Report',
            'DiscountsReport' => 'Discounts Analysis',
            'TaxReport' => 'Tax Summary',
            'ProfitLossReport' => 'Profit & Loss',
            'CashFlowReport' => 'Cash Flow Analysis',
        ],
        'clinical' => [
            'PatientVisitsReport' => 'Patient Visits',
            'DiagnosisReport' => 'Diagnosis Report',
            'DoctorProductivityReport' => 'Doctor Productivity',
            'DepartmentWorkloadReport' => 'Department Workload',
            'AppointmentAnalyticsReport' => 'Appointment Analytics',
            'PatientDemographicsReport' => 'Patient Demographics',
        ],
        'pharmacy' => [
            'DrugConsumptionReport' => 'Drug Consumption',
            'PrescriptionAnalyticsReport' => 'Prescription Analytics',
            'ExpiryReport' => 'Expiring Drugs',
            'StockValuationReport' => 'Stock Valuation',
        ],
        'inventory' => [
            'StockMovementReport' => 'Stock Movement',
            'ReorderReport' => 'Reorder Items',
            'InventoryTurnoverReport' => 'Inventory Turnover',
        ],
        'operational' => [
            'BedOccupancyReport' => 'Bed Occupancy',
            'OPDStatisticsReport' => 'OPD Statistics',
            'EmergencyStatisticsReport' => 'Emergency Statistics',
        ],
    ],

    'export_formats' => ['pdf', 'excel', 'csv'],
    'retention_days' => 90,
    'max_records_per_report' => 10000,
    'pagination_size' => 100,
];
