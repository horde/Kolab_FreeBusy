<?php

/**
 * Test the dispatcher of the free/busy system.
 *
 * PHP version 5
 *
 * @category   Kolab
 * @package    Kolab_FreeBusy
 * @subpackage UnitTests
 * @author     Gunnar Wrobel <wrobel@pardus.de>
 * @license    http://www.horde.org/licenses/lgpl21 LGPL 2.1
 */

/**
 * Test dispatching calls in the free/busy system.
 *
 * Copyright 2009-2026 Horde LLC (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (LGPL). If you
 * did not receive this file, see http://www.horde.org/licenses/lgpl21.
 *
 * @category   Kolab
 * @package    Kolab_FreeBusy
 * @subpackage UnitTests
 * @author     Gunnar Wrobel <wrobel@pardus.de>
 * @license    http://www.horde.org/licenses/lgpl21 LGPL 2.1
 * @coversNothing
 */
class Horde_Kolab_FreeBusy_Integration_DispatchTest extends Horde_Kolab_FreeBusy_TestCase
{
    /**
     * @dataProvider provideUrls
     */
    public function testDispatching($url, $response)
    {
        $this->assertEquals(
            $response,
            $this->dispatch(
                $url,
                [],
                [
                    'Horde_Kolab_FreeBusy_Provider' => new Horde_Kolab_FreeBusy_Stub_Provider(),
                ]
            )
        );
    }

    public function provideUrls()
    {
        return [
            [
                '/freebusy/test@example.com.ifb',
                'fetched "ifb" data for user "test@example.com"',
            ],
            [
                '/freebusy/test@example.com.vfb',
                'fetched "vfb" data for user "test@example.com"',
            ],
            [
                '/freebusy/test@example.com.xfb',
                'fetched "xfb" data for user "test@example.com"',
            ],
            [
                '/freebusy/test@example.com.zfb',
                '',
            ],
            [
                '/freebusy/delete/test@example.com',
                'deleted data for user "test@example.com"',
            ],
            [
                '/freebusy/delete',
                '',
            ],
            [
                '/freebusy/delete/',
                '',
            ],
            [
                '/freebusy/delete/i',
                'deleted data for user "i"',
            ],
            [
                '/freebusy/delete/i/j',
                '',
            ],
            [
                '/freebusy/regenerate',
                'regenerated',
            ],
            [
                '/freebusy/regenerate/',
                'regenerated',
            ],
            [
                '/freebusy/regenerate/j',
                '',
            ],
            [
                '/freebusy/trigger/test@example.com/Kalender.pfb',
                'triggered folder "test@example.com/Kalender"',
            ],
            [
                '/freebusy/trigger/test@example.com/Kalender.xfb',
                '',
            ],
            [
                '/freebusy/trigger',
                '',
            ],
            [
                '/freebusy/test@example.com/Kalender.pfb',
                'triggered folder "test@example.com/Kalender" and retrieved data of type "pfb"',
            ],
            [
                '/freebusy/test@example.com/Kalender.pxfb',
                'triggered folder "test@example.com/Kalender" and retrieved data of type "pxfb"',
            ],
            [
                '/freebusy/test@example.com/Kalender.ifb',
                '',
            ],
            [
                '/freebusy',
                '',
            ],
        ];
    }
}
