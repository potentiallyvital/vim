<?php

include_once 'bash.php';

$file = array_shift($argv);
$string = array_shift($argv);

$user_dir = getcwd();

if (stristr($user_dir, 'public_html'))
{
	$dir = 'public_html';
}
elseif (stristr($user_dir, 'staging'))
{
	$dir = 'staging';
}
else
{
	$dir = '';
	while (!in_array($dir, ['public_html','staging']))
	{
		$dir = readline('Dir? (public_html or staging): ');
		$dir = trim($dir);
		$dir = strtolower($dir);
	}
}

if (defined('LSBP') && LSBP === true)
{
	$argv = [];
	$argv[] = '/var/www/'.$dir.'/base/application/models/';
	$argv[] = '/var/www/'.$dir.'/apps/';
	$argv[] = '/var/www/'.$dir.'/cron/jobs/';
	$argv[] = '/var/www/'.$dir.'/cron/internal/';
	$argv[] = '/var/www/'.$dir.'/base/scripts/';
}

$is_dir = ($user_dir == '/var/www/'.$dir);

if (empty($argv))
{
        $argv[] = '*';
}

$lines = [];
foreach ($argv as $input_file)
{
        $input_length = strlen($input_file);

        $results = trim(shell_exec('grep -r "'.$string.'" '.$input_file));
        if ($results)
        {
                $results = explode(PHP_EOL, $results);
                foreach ($results as $row)
                {
                        if ($input_file != '*' && substr($row, 0, $input_length) != $input_file)
                        {
                                $path = $input_file;
                                $contents = trim($row);
                        }
                        else
                        {
                                $parts = explode(':', $row);
                                $path = array_shift($parts);
                                $contents = trim(implode(':', $parts));
                        }

                        $contents = str_replace($string, color($string, 'RED'), $contents);

                        $path = explode('/', $path);
                        $file = array_pop($path);
                        $path = implode('/', $path);

                        $type = explode('.', $file);
                        $type = array_pop($type);

			if ($is_dir)
			{
				$path = str_replace($user_dir.'/', '', $path);
			}

                        $lines[$path.$file][] = color("$path/", 'GREY').color($file, $type).'   '.$contents;
                }
        }
}

echo "\r\n";
if ($lines)
{
        ksort($lines);
        foreach ($lines as $path => $path_lines)
        {
                foreach ($path_lines as $path_line)
                {
                        echo " $path_line\r\n";
                }
        }
}
else
{
        echo ' '.color('no occurances of "'.$string.'" found', 'GREY')."\r\n";
}
echo "\r\n";
