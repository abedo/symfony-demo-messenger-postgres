# symfony-demo-messenger-postgres
Symfony demo application with messenger and postgres db

```bash
symfony serve --port=9074
```

or with ip 0.0.0.0 in order to expose to applications in docker

```bash
http://host.docker.internal:9074/
symfony serve --host=0.0.0.0 --port=9074
php -S 0.0.0.0:9074 index.php
```

Create new message by command:

```bash
bin/console app:send-sms
```

or url:

```bash
/{_locale}/sms/notification
```

By sending message as HTTP request, "Messages" section in enabled in profiler

<img width="1220" height="768" alt="Zrzut ekranu z 2025-12-06 23-05-59" src="https://github.com/user-attachments/assets/9d19658c-a4bf-4508-8882-bf4b4d9c3978" />


Also possible to run console commands and system processes in the worker, using messages built into Symfony
(handled by `RunCommandMessageHandler` and `RunProcessMessageHandler`, routed to `async` in `messenger.yaml`):

```php
use Symfony\Component\Console\Messenger\RunCommandMessage;
use Symfony\Component\Process\Messenger\RunProcessMessage;

// console command, the whole command line is a string
$bus->dispatch(new RunCommandMessage('app:send-sms --force'));

// system process, arguments as an array (no shell), optional cwd
$bus->dispatch(new RunProcessMessage(['ls', '-la', 'var/log'], cwd: '/my/custom/working-dir'));

// system process through the shell (pipes, globs), never with user input
$bus->dispatch(RunProcessMessage::fromShellCommandline('rm -rf var/log/temp/*'));
```

Try them with `bin/console app:external-command` and `bin/console app:external-process`,
then run `bin/console messenger:consume async -vv`.
A non-zero exit code throws an exception, so the message is retried and ends in the `failed` transport.
Both messages can execute code, so the `async` and `failed` transports use `sign: true`.

Database Configuration
----------------------

The application can be connected to an external PostgreSQL database, such as one created in [Neon Console](https://console.neon.tech/).

To do this, specify the connection string in your `.env` or `.env.local` file via the `DATABASE_URL` variable:

```env
DATABASE_URL="postgresql://<user>:<password>@<host>/<database>?sslmode=require&serverVersion=18"
```
