<?php
// /free-estimate is retired — funnel everyone to /contact (same form lives there).
http_response_code(301);
header('Location: ' . rtrim($base_url ?? '/', '/') . '/contact');
exit;
