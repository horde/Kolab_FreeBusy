<?php

/**
 * Test retrieving the user parameter.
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
 * Test retrieving the user parameter.
 *
 * Copyright 2010-2026 Horde LLC (http://www.horde.org/)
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
class Horde_Kolab_FreeBusy_Unit_Params_UserTest extends PHPUnit_Framework_TestCase
{
    public function testGetId()
    {
        $param = $this->_getUserParam(['PHP_AUTH_USER' => 'test']);
        $this->assertEquals('test', $param->getUser());
    }

    public function testGetCredentials()
    {
        $param = $this->_getUserParam(
            [
                'PHP_AUTH_USER' => 'test',
                'PHP_AUTH_PW' => 'pw',
            ]
        );
        $this->assertEquals(['test', 'pw'], $param->getCredentials());
    }

    public function testEmpty()
    {
        $param = $this->_getUserParam([]);
        $this->assertEquals('', $param->getUser());
    }

    public function testCredentials()
    {
        $param = $this->_getUserParam([]);
        $this->assertEquals(['', null], $param->getCredentials());
    }

    public function testCgi()
    {
        $param = $this->_getUserParam(
            [
                'REDIRECT_REDIRECT_REMOTE_USER' => '123456' . base64_encode('test:TEST'),
            ]
        );
        $this->assertEquals(['test', 'TEST'], $param->getCredentials());
    }

    private function _getUserParam($vars)
    {
        return new Horde_Kolab_FreeBusy_Params_User(
            new Horde_Controller_Request_Mock(
                ['server' => $vars]
            )
        );

    }
}
