<?php

/**
 * The Kolab backend for the free/busy export.
 *
 * PHP version 5
 *
 * @category Kolab
 * @package  Kolab_FreeBusy
 * @author   Steffen Hansen <steffen@klaralvdalens-datakonsult.se>
 * @author   Gunnar Wrobel <wrobel@pardus.de>
 * @license  http://www.horde.org/licenses/lgpl21 LGPL 2.1
 */

/**
 * The Kolab backend for the free/busy export.
 *
 * Copyright 2004-2026 Klarälvdalens Datakonsult AB
 * Copyright 2010-2026 Horde LLC (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (LGPL). If
 * you did not receive this file, see
 * http://www.horde.org/licenses/lgpl21.
 *
 * @category Kolab
 * @package  Kolab_FreeBusy
 * @author   Steffen Hansen <steffen@klaralvdalens-datakonsult.se>
 * @author   Gunnar Wrobel <wrobel@pardus.de>
 * @license  http://www.horde.org/licenses/lgpl21 LGPL 2.1
 */
class Horde_Kolab_FreeBusy_Export_Freebusy_Backend_Kolab implements Horde_Kolab_FreeBusy_Export_Freebusy_Backend
{
    public function getProductId()
    {
        return '-//kolab.org//NONSGML Kolab Server 2//EN';
    }

    public function getUrl()
    {
        return '';
    }
}
