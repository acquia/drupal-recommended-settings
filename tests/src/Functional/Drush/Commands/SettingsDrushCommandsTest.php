<?php

namespace Acquia\Drupal\RecommendedSettings\Tests\Functional\Drush\Commands;

use Acquia\Drupal\RecommendedSettings\Config\DefaultConfig;
use Acquia\Drupal\RecommendedSettings\Drush\Commands\SettingsDrushCommands;
use Consolidation\AnnotatedCommand\Hooks\HookManager;
use League\Container\Container;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Input\StringInput;
use Symfony\Component\Console\Output\BufferedOutput;

/**
 * Tests commands with the services available before Drupal bootstraps.
 */
class SettingsDrushCommandsTest extends TestCase {

  /**
   * Tests salt generation without Robo services in the Drush container.
   */
  public function testHashSaltWithEarlyContainer(): void {
    $directory = sys_get_temp_dir() . '/drs-command-' . bin2hex(random_bytes(8));
    mkdir($directory);
    $config = new DefaultConfig($directory . '/docroot');
    $output = new BufferedOutput();
    $input = new StringInput('');
    $input->setInteractive(FALSE);
    $container = new Container();
    $container->add('config', $config);
    $container->add('input', $input);
    $container->add('output', $output);
    $container->add('hookManager', new HookManager());

    try {
      $command = SettingsDrushCommands::createEarly($container);
      // Drush's ServiceManager injects input and output after createEarly().
      $command->setInput($input);
      $command->setOutput($output);
      $question = new \ReflectionMethod($command, 'askChoice');
      $this->assertSame('Yes', $question->invoke($command, 'Continue?', ['Yes', 'No'], 0));
      $message = new \ReflectionMethod($command, 'yell');
      $message->invoke($command, 'Ready');
      $this->assertStringContainsString('Ready', $output->fetch());
      $this->assertSame($container, $command->getContainer());
      $this->assertSame(0, $command->postInitSettings());
      $this->assertFileExists($directory . '/salt.txt');
      $salt = file_get_contents($directory . '/salt.txt');
      $this->assertSame(55, strlen(trim($salt)));
      $this->assertSame(0, $command->postInitSettings());
      $this->assertSame($salt, file_get_contents($directory . '/salt.txt'));
      $this->assertStringContainsString('Hash salt already exists.', $output->fetch());
    }
    finally {
      if (file_exists($directory . '/salt.txt')) {
        unlink($directory . '/salt.txt');
      }
      rmdir($directory);
    }
  }

}
