<?php

namespace App\Services;

use Prometheus\CollectorRegistry;
use Prometheus\RenderTextFormat;
use Prometheus\Storage\APCng;

class PrometheusMetrics
{
    private CollectorRegistry $registry;

    public function __construct()
    {
        $this->registry = new CollectorRegistry(
            new APCng('market'),
            false
        );
    }

    public function registry(): CollectorRegistry
    {
        return $this->registry;
    }

    public function render(): string
    {
        $renderer = new RenderTextFormat();

        return $renderer->render(
            $this->registry->getMetricFamilySamples()
        );
    }
}
