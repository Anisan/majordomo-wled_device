<?php

// add change color (SWLED target) to the existing device link group
$link_key = 'SMotions,SButtons,SOpenClose,SOpenable,SCameras,SLeak,SSmoke,SRelays';
if (!isset($this->device_links[$link_key])) {
    // older core versions still use the short key
    $link_key = 'SMotions,SButtons,SOpenClose,SCameras';
}
if (isset($this->device_links[$link_key][2]['TARGET_CLASS'])) {
    $this->device_links[$link_key][2]['TARGET_CLASS'] .= ',SWLED';
}
