<?php

use chillerlan\QRCode\{QRCode, QROptions};

function QRCode($url){
    return (new QRCode)->render($url);
}