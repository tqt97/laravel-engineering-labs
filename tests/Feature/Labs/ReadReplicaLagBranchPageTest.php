<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ReadReplicaLagBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/read-replica-lag')->assertOk()->assertSee('Read Replica Lag');
    }
}
