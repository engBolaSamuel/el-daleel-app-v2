<?php
$cmd = '"C:\Users\bolas\.config\herd\bin\php84\php.exe" "C:\Users\bolas\.config\herd\bin\herd-mcp.phar"';
$descriptors = [
    0 => ['pipe', 'r'],
    1 => ['pipe', 'w'],
    2 => ['pipe', 'w'],
];
$proc = proc_open($cmd, $descriptors, $pipes);

if (is_resource($proc)) {
    // Send init
    fwrite($pipes[0], '{"jsonrpc": "2.0", "id": 1, "method": "initialize", "params": {"protocolVersion": "2024-11-05", "capabilities": {}, "clientInfo": {"name": "client", "version": "1.0.0"}}}');
    fclose($pipes[0]);

    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);

    fclose($pipes[1]);
    fclose($pipes[2]);
    proc_close($proc);

    file_put_contents('debug_output.txt', "STDOUT:\n$stdout\n\nSTDERR:\n$stderr");
} else {
    file_put_contents('debug_output.txt', "Failed to open process");
}
