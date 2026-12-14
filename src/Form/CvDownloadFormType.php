<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints as Assert;

// Formulaire pour télécharger mon CV (rien n'est enregistré, pas de base de données)
class CvDownloadFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Champ "Nom" : obligatoire
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'constraints' => [new Assert\NotBlank(message: 'Veuillez saisir votre nom')],
            ])
            // Champ "Prénom" : obligatoire
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'constraints' => [new Assert\NotBlank(message: 'Veuillez saisir votre prénom')],
            ])
            // Champ "Email" : obligatoire et doit être un email valide
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'constraints' => [
                    new Assert\NotBlank(message: 'Veuillez saisir votre email'),
                    new Assert\Email(message: 'Cet email n\'est pas valide'),
                ],
            ])
            // Choix du format du CV : PDF ou Word
            ->add('format', ChoiceType::class, [
                'label' => 'Format du CV',
                'choices' => [
                    'PDF' => 'pdf',
                    'Word (docx)' => 'docx',
                ],
                'expanded' => true, // affiche des boutons radio
                'data' => 'pdf',    // PDF coché par défaut
            ])
            // Bouton pour valider
            ->add('telecharger', SubmitType::class, [
                'label' => 'Télécharger mon CV',
                'attr' => ['class' => 'btn btn-success btn-lg w-100'],
            ]);
    }
}
