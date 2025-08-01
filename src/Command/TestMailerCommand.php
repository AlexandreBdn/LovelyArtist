<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

#[AsCommand(
    name: 'test:mailer',
    description: 'Teste l’envoi de mail via Mailtrap',
)]
class TestMailerCommand extends Command
{
    public function __construct(private MailerInterface $mailer)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $email = (new Email())
            ->from('contact@lovelyartist.com')
            ->to('test@exemple.com')
            ->subject('Test Mailtrap depuis Symfony')
            ->text('Si tu reçois ceci, ton mailer fonctionne !');

        $this->mailer->send($email);

        $output->writeln('📬 Email envoyé ! Vérifie Mailtrap.');
        return Command::SUCCESS;
    }
}
