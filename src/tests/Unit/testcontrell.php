<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

use App\Http\Controllers\calculcontrol;

class testcontrell extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function testsumm()
    {
        $calcul = new calculcontrol();

        $rs = $calcul->sum(10,20);

        $this->assertEquals(30,$rs);

    
    }
}
