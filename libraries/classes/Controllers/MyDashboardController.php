<?php

declare(strict_types=1);

namespace nexadb\Controllers;

use nexadb\ResponseRenderer;
use nexadb\Server\Status\Data;
use nexadb\Server\Status\Processes;
use nexadb\Server\SysInfo\Base;
use nexadb\Server\SysInfo\SysInfo;
use nexadb\Template;

use function get_class;
use function is_numeric;

class MyDashboardController extends AbstractController
{
    /** @var Data */
    private $statusData;

    /** @var Processes */
    private $processes;

    public function __construct(
        ResponseRenderer $response,
        Template $template,
        Data $statusData,
        Processes $processes
    ) {
        parent::__construct($response, $template);
        $this->statusData = $statusData;
        $this->processes = $processes;
    }

    public function __invoke(): void
    {
        global $server;

        $this->addScriptFiles(['myDashboard.js']);

        $serverSelected = $server > 0;
        $hasServer = $serverSelected && $this->statusData->dataLoaded;
        $initialMetrics = [
            'threads_connected' => null,
            'max_connections' => null,
            'cpu' => null,
            'memory_used' => null,
            'memory_total' => null,
        ];
        $processes = ['rows' => []];
        $slowQueryThreshold = 10;
        $systemInfoAvailable = false;
        $cpuAvailable = false;
        $memoryMultiplier = 1;

        if ($hasServer) {
            $status = $this->statusData->status;
            $variables = $this->statusData->variables;

            if (isset($status['Threads_connected']) && is_numeric($status['Threads_connected'])) {
                $initialMetrics['threads_connected'] = (float) $status['Threads_connected'];
            }

            if (
                isset($variables['max_connections'])
                && is_numeric($variables['max_connections'])
            ) {
                $initialMetrics['max_connections'] = (float) $variables['max_connections'];
            }

            if (isset($variables['long_query_time']) && is_numeric($variables['long_query_time'])) {
                $slowQueryThreshold = (float) $variables['long_query_time'];
            }

            $sysInfo = SysInfo::get();
            $systemInfoAvailable = get_class($sysInfo) !== Base::class;
            if ($systemInfoAvailable) {
                $os = SysInfo::getOs();
                $cpuAvailable = $os === 'Linux' || $os === 'WINNT';
                $memoryMultiplier = $os === 'SunOS' ? 1 : 1024;
                if ($cpuAvailable) {
                    $cpu = $sysInfo->loadavg();
                    if (isset($cpu['loadavg']) && is_numeric($cpu['loadavg'])) {
                        $initialMetrics['cpu'] = (float) $cpu['loadavg'];
                    }
                }

                $memory = $sysInfo->memory();
                if (
                    isset($memory['MemUsed'], $memory['MemTotal'])
                    && is_numeric($memory['MemUsed'])
                    && is_numeric($memory['MemTotal'])
                ) {
                    $initialMetrics['memory_used'] = (float) $memory['MemUsed'] * $memoryMultiplier;
                    $initialMetrics['memory_total'] = (float) $memory['MemTotal'] * $memoryMultiplier;
                }
            }

            $processes = $this->processes->getList([
                'showExecuting' => 'on',
                'full' => 1,
                'column_name' => null,
                'order_by_field' => null,
                'sort_order' => null,
            ]);
        }

        $this->render('myDashboard/index', [
            'server_selected' => $serverSelected,
            'has_server' => $hasServer,
            'initial_metrics' => $initialMetrics,
            'processes' => $processes,
            'slow_query_threshold' => $slowQueryThreshold,
            'system_info_available' => $systemInfoAvailable,
            'cpu_available' => $cpuAvailable,
            'memory_multiplier' => $memoryMultiplier,
        ]);
    }
}
