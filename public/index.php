<?php

declare(strict_types=1);

use VVOphp\Config;
use VVOphp\VVOphp;

mb_internal_encoding('UTF-8');

require __DIR__ . '/../vendor/autoload.php';

// Config
$config = new Config();
$vvo = new VVOphp($config);

// Tracy
Tracy\Debugger::enable(Tracy\Debugger::DEVELOPMENT, __DIR__);
Tracy\Debugger::$showLocation = Tracy\Dumper::LOCATION_CLASS | Tracy\Dumper::LOCATION_LINK;
Tracy\Debugger::$maxDepth = 8;
Tracy\Debugger::$maxLength = 800;

include __DIR__ . '/../templates/top.php';
?>
<p>
    The PHP Api allows access to the data from the <a href="https://www.vvo-online.de/de" target="_blank">Verkehrsverbund
        Oberelbe (VVO)</a> network. The data of the <a href="https://www.dvb.de/de-de/" target="_blank">Dresdener Verkehrsbetriebe</a> is also part of it.
</p>
<p>Source Code can be found at <a href="https://github.com/B0bbyD0llar/vvophp" target="_blank">https://github.com/B0bbyD0llar/vvophp</a></p>
<?php

include __DIR__ . '/../templates/foot.php';
