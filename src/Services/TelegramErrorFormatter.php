<?php

namespace CursoMVC\Services;

use Monolog\Formatter\LineFormatter;
use Monolog\LogRecord;

class TelegramErrorFormatter extends LineFormatter
{
    public function format(LogRecord $record): string
    {
        $context = $record->context;

        if (isset($context['exception'])) {
            $origem = 'Exception Handler';
            $file = $context['exception']->getFile() ?? 'Não disponível';
            $line = $context['exception']->getLine() ?? 'Não disponível';
            $traceback = $this->formatarTraceback($context['exception']->getTrace());
        } elseif (isset($context['trace'])) {
            $origem = 'Shutdown Handler';
            $file = $context['file'] ?? 'Não disponível';
            $line = $context['line'] ?? 'Não disponível';
            if (is_array($context['trace'])) {
                $traceback = $this->formatarTraceback($context['trace']);
            } else {
                $traceback =  $this->formatarTraceback($context['trace']->getTrace());
            }
        } else {
            $origem = 'Error Handler';
            $file = $context['file'] ?? 'Não disponível';
            $line = $context['line'] ?? 'Não disponível';
            $traceback = $this->formatarTraceback(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
        }

        $logger = $record->channel;
        $sistema = 'AluraPlay';
        $empresa = 'Desenvolvimento';
        $host = gethostname();
        $msg = $record->message;
        $type = $record->level->name;

        $url = $record->extra['url'] ?? 'Não disponível';
        $ip = $record->extra['ip'] ?? 'Não disponível';
        $server = $record->extra['server'] ?? 'Não disponível';
        $method = $record->extra['http_method'] ?? 'Não disponível';
        // de onde veio
        $referrer = $record->extra['referrer'] ?? 'Não disponível';

        return
            "<b>{$logger}</b> => {$origem}\n"
            . "<b>Sistema: </b> {$sistema}_{$empresa}\n"
            . "<b>Host: </b>{$host}\n"
            . "<b>Mensagem: </b> {$msg}\n\n"
            . "<b>File: </b> {$file}\n"
            . "<b>Line: </b> {$line}\n"
            . "<b>Type: </b> {$type}\n\n"
            . "<b>Traceback: </b>{$traceback}\n\n"
            . "<b>Cabeçalhos </b>\n"
            . "URL: {$url}\n"
            . "IP: {$ip}\n"
            . "Server: {$server}\n"
            . "Method: {$method}\n"
            . "Referrer: {$referrer}\n";
    }

    public function formatarTraceback(?array $trace): string
    {
        if (empty($trace)) {
            return "Rastro indiponível";
        }
        // limpa trace do monolog
        $cleanTrace = count($trace) > 5 ? array_slice($trace, 5) : $trace;
        $traceLinhas = [];

        foreach ($cleanTrace as $index => $frame) {
            $file = isset($frame['file']) ? basename($frame['file']) : 'Arquivo Desconhecido';
            $line = isset($frame['line']) ? $frame['line'] : '';
            $function = isset($frame['function']) ? $frame['function'] : 'Função Desconhecida';
            $class = isset($frame['class']) ? basename(str_replace('\\', '/', $frame['class'])) . ' ->' : '';

            $traceLinhas[] = "{$index} - {$file} {$line} in {$class} {$function}";
        }
        $traceback = !empty($traceLinhas) ? implode("\n", $traceLinhas) : "Rastro indisponível.";
        return $traceback;
    }
}
