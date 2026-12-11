<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AidRequest;
use App\Models\Beneficiary;
use App\Models\Distribution;
use App\Models\DistributionItem;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Project;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('reports.view');

        return view(
            'dashboard.pages.reports.index',
            $this->reportData($request)
        );
    }

    private function reportData(Request $request): array
    {
        $dateToRules = ['nullable', 'date_format:Y-m-d'];

        if ($request->filled('date_from')) {
            $dateToRules[] = 'after_or_equal:date_from';
        }

        $filters = $request->validate([
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => $dateToRules,
        ]);

        $period = function ($query, string $column) use ($filters) {
            if (!empty($filters['date_from'])) {
                $query->whereDate(
                    $column,
                    '>=',
                    $filters['date_from']
                );
            }

            if (!empty($filters['date_to'])) {
                $query->whereDate(
                    $column,
                    '<=',
                    $filters['date_to']
                );
            }

            return $query;
        };

        $requests = $period(
            AidRequest::query(),
            'request_date'
        );

        $donations = $period(
            Donation::query(),
            'donation_date'
        );

        $distributions = $period(
            Distribution::query(),
            'distribution_date'
        );

        $statistics = [
            'report_total_projects' => Project::count(),
            'report_total_beneficiaries' => Beneficiary::count(),
            'report_total_donors' => Donor::count(),
            'report_total_warehouses' => Warehouse::count(),

            'report_total_requests' =>
                (clone $requests)->count(),

            'report_pending_requests' =>
                (clone $requests)->where('status', 'pending')->count(),

            'report_approved_requests' =>
                (clone $requests)->where('status', 'approved')->count(),

            'report_rejected_requests' =>
                (clone $requests)->where('status', 'rejected')->count(),

            'report_total_donations' =>
                (clone $donations)->count(),

            'report_total_distributions' =>
                (clone $distributions)->count(),
        ];

        $financialDonations = (clone $donations)
            ->whereNotNull('amount')
            ->selectRaw('currency, SUM(amount) as total')
            ->groupBy('currency')
            ->get();

        $distributedItems = DistributionItem::query()
            ->whereHas('distribution', function ($query) use ($period) {
                $period($query, 'distribution_date');
            })
            ->with('item')
            ->selectRaw(
                'inventory_item_id, SUM(quantity) as total_quantity'
            )
            ->groupBy('inventory_item_id')
            ->get();

        $stocks = WarehouseStock::with([
            'warehouse',
            'item',
        ])->get();

        return compact(
            'statistics',
            'financialDonations',
            'distributedItems',
            'stocks',
            'filters'
        );
    }

    public function export(Request $request)
    {
        Gate::authorize('reports.view');
        Gate::authorize('reports.export');

        $data = $this->reportData($request);

        $filename = 'SANAD-report-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($data) {

            $output = fopen('php://output', 'w');

            fwrite($output, "\xEF\xBB\xBF");

            $write = function (array $row) use ($output) {
                $safe = array_map(function ($value) {
                    $value = (string) ($value ?? '');

                    if (preg_match('/^[\s]*[=+\-@]|^[\t\r\n]/u', $value)) {
                        return "'" . $value;
                    }

                    return $value;
                }, $row);

                fputcsv($output, $safe, ',', '"', '');
            };

            $write(['SANAD', __('website.reports')]);

            $write([
                __('website.report_from'),
                $data['filters']['date_from'] ?? '-',
            ]);

            $write([
                __('website.report_to'),
                $data['filters']['date_to'] ?? '-',
            ]);

            $write([]);

            $write([__('website.report_statistics')]);

            foreach ($data['statistics'] as $key => $value) {
                $write([__('website.' . $key), $value]);
            }

            $write([]);

            $write([__('website.report_financial_donations')]);

            foreach ($data['financialDonations'] as $donation) {
                $write([
                    $donation->currency ?? '-',
                    $donation->total,
                ]);
            }

            $write([]);

            $write([__('website.report_distributed_items')]);

            foreach ($data['distributedItems'] as $row) {
                $write([
                    $row->item?->getTranslation('name'),
                    $row->total_quantity,
                    $row->item?->unit,
                ]);
            }

            $write([]);

            $write([__('website.report_current_stock')]);

            foreach ($data['stocks'] as $stock) {
                $write([
                    $stock->warehouse?->name,
                    $stock->item?->getTranslation('name'),
                    $stock->quantity,
                    $stock->item?->unit,
                ]);
            }

            fclose($output);

        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}