<?php
// src/Controller/ContactController.php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Annotation\Route;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'contact')]
    public function contact(Request $request, MailerInterface $mailer): Response
    {
        if ($request->isMethod('POST')) {
            $nom = trim($request->request->get('nom'));
            $email = trim($request->request->get('email'));
            $message = trim($request->request->get('message'));

            if (!$nom || !$email || !$message || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->addFlash('error', 'Veuillez remplir correctement tous les champs.');
            } else {
                // Création du mail
                $emailMessage = (new Email())
                    ->from($email)
                    ->to('salmahrabi91@gmaim.com')  // <-- met ici l'email admin réel
                    ->subject('Nouveau message depuis la page Contact')
                    ->html(
                        "<p><strong>Nom :</strong> {$nom}</p>" .
                        "<p><strong>Email :</strong> {$email}</p>" .
                        "<p><strong>Message :</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>"
                    );

                // Envoi du mail
                try {
                    $mailer->send($emailMessage);
                    $this->addFlash('success', 'Merci pour votre message. Nous vous répondrons rapidement.');
                    // Optionnel : redirection pour éviter le resoumission du formulaire
                    return $this->redirectToRoute('contact');
                } catch (\Exception $e) {
                    $this->addFlash('error', 'Erreur lors de l\'envoi du message. Veuillez réessayer plus tard.');
                }
            }
        }

        return $this->render('contact/contact.html.twig');
    }
}
