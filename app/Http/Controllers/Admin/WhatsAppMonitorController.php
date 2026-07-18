<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhatsappMessage;
use App\Services\EvolutionApiService;
use App\Services\WhatsappRiskService;
use Illuminate\Http\Request;

class WhatsAppMonitorController extends Controller
{
    public function __construct(
        protected EvolutionApiService $evolutionService
    ) {}

    public function index()
    {
        $connectionStatus = $this->evolutionService->getConnectionStatus();
        $instanceInfo = $this->evolutionService->getInstanceInfo();

        // Get message statistics
        $todayStats = [
            'total' => WhatsappMessage::today()->count(),
            'sent' => WhatsappMessage::today()->sent()->count(),
            'delivered' => WhatsappMessage::today()->delivered()->count(),
            'failed' => WhatsappMessage::today()->failed()->count(),
            'pending' => WhatsappMessage::today()->pending()->count(),
        ];

        // Get recent messages
        $recentMessages = WhatsappMessage::latest()
            ->limit(20)
            ->get();

        // Get last 7 days stats
        $last7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $last7Days[] = [
                'date' => $date->format('Y-m-d'),
                'label' => $date->format('d M'),
                'count' => WhatsappMessage::whereDate('created_at', $date)->count(),
                'failed' => WhatsappMessage::whereDate('created_at', $date)->failed()->count(),
            ];
        }

        // Get risk assessment
        $riskAssessment = app(WhatsappRiskService::class)->analyze();

        return view('admin.whatsapp_monitor.index', compact(
            'connectionStatus',
            'instanceInfo',
            'todayStats',
            'recentMessages',
            'last7Days',
            'riskAssessment'
        ));
    }

    public function refreshStatus()
    {
        $connectionStatus = $this->evolutionService->getConnectionStatus();
        $instanceInfo = $this->evolutionService->getInstanceInfo();

        return response()->json([
            'connectionStatus' => $connectionStatus,
            'instanceInfo' => $instanceInfo,
        ]);
    }

    public function getQrCode()
    {
        $qrCode = $this->evolutionService->getQrCode();

        return response()->json($qrCode);
    }

    public function messages(Request $request)
    {
        $query = WhatsappMessage::query();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->phone) {
            $query->where('phone', 'like', '%' . $request->phone . '%');
        }

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $messages = $query->latest()->paginate(50);

        return view('admin.whatsapp_monitor.messages', compact('messages'));
    }
}
