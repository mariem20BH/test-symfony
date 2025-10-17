<?php

namespace App\Controller;

use App\Entity\Usinemariem1;
use App\Form\AddEditUsinemariem1Type;
use App\Repository\Usinemariem1Repository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class Usinemariem1Controller extends AbstractController
{
    public $usinemariem1s = array(
        array('id' => 1, 'picture' => '/images/Victor-Hugo.jpg','username' => 'Victor Hugo', 'email' =>
        'victor.hugo@gmail.com ', 'nb_books' => 100),
        array('id' => 2, 'picture' => '/images/william-shakespeare.jpg','username' => ' William Shakespeare', 'email' =>
        ' william.shakespeare@gmail.com', 'nb_books' => 200 ),
        array('id' => 3, 'picture' => '/images/Taha_Hussein.jpg','username' => 'Taha Hussein', 'email' =>
        'taha.hussein@gmail.com', 'nb_books' => 300),
        );
    #[Route('/usinemariem1', name: 'app_usinemariem1')]
    public function index(): Response
    {
        return $this->render('usinemariem1/index.html.twig', [
            'controller_name' => 'Usinemariem1Controller',
        ]);
    }

    #[Route('/usinemariem1/list', name:'app_usinemariem1_list')]
    public function usinemariem1List(Usinemariem1Repository $usinemariem1Repository): Response{
        $usinemariem1s = $usinemariem1Repository->findAll();
        return $this->render('usinemariem1/list.html.twig', [
            'usinemariem1s' => $usinemariem1s,
        ]);
    }

    #[Route('/usinemariem1/details/{id}', name:'app_usinemariem1_details')]
    public function usinemariem1Details($id, Usinemariem1Repository $usinemariem1Repository): Response{
        /*$usinemariem1 = null;
        foreach ($this->usinemariem1s as $a) {
            if ($a['id'] == $id) {
                $usinemariem1= $a;
                break;
            }
        }*/
        $usinemariem1 = $usinemariem1Repository->find($id);
        return $this->render('usinemariem1/details.html.twig',[
            'title' => 'Usinemariem1 Details',
            'usinemariem1' => $usinemariem1,
        ]);
    }

    #[Route('/usinemariem1/search/{username}', name:'app_usinemariem1_search')]
    public function usinemariem1Search($username, Usinemariem1Repository $usinemariem1Repository){
        $usinemariem1 = $usinemariem1Repository->findOneByUsername($username);
        return $this->render('usinemariem1/details.html.twig',[
            'title'=> 'Search Result',
            'usinemariem1' => $usinemariem1,
        ]);
        /*return $this->render('usinemariem1/list.html.twig', [
            'usinemariem1s' => $usinemariem1,
        ]);*/
        //dd($usinemariem1);

    }

    #[Route('/usinemariem1/add', name:'app_usinemariem1_add')]
    public function usinemariem1Add(EntityManagerInterface $em){
        $usinemariem1 = new Usinemariem1();
        $usinemariem1->setUsername('Taha Hussein');
        $usinemariem1->setEmail('taha.hussein@gmail.com');
        $usinemariem1->setPicture('/images/Taha_Hussein.jpg');
        $usinemariem1->setNbBooks(300);
        $em->persist($usinemariem1);
        $em->flush();
        dd($usinemariem1);
    }

    #[Route('/usinemariem1/create', name:'app_usinemariem1_create')]
    public function usinemariem1Create(Request $request, EntityManagerInterface $em){
        $usinemariem1 = new Usinemariem1();
        //$usinemariem1->setNbBooks(1);
        $form = $this->createForm(AddEditUsinemariem1Type::class, $usinemariem1);
        $form->handleRequest($request);
        if($form->isSubmitted()){
           $em->persist($usinemariem1);
           $em->flush();
           return $this->redirectToRoute('app_usinemariem1_list');
        }
        return $this->render('usinemariem1/form.html.twig', [
            'title'=> 'Create Usinemariem1',
            'form' => $form
        ]);
    }

    #[Route('/usinemariem1/update/{id}', name:'app_usinemariem1_update')]
    public function updateCreate($id, Request $request, EntityManagerInterface $em, Usinemariem1Repository $usinemariem1Repository){
        $usinemariem1 = $usinemariem1Repository->find($id);
        //$usinemariem1->setNbBooks(1);
        $form = $this->createForm(AddEditUsinemariem1Type::class, $usinemariem1);
        $form->handleRequest($request);
        if($form->isSubmitted()){
           //$em->persist($usinemariem1);
           $em->flush();
           return $this->redirectToRoute('app_usinemariem1_list');
        }
        return $this->render('usinemariem1/form.html.twig', [
            'title'=> 'Update Usinemariem1',
            'form' => $form
        ]);
    }

    #[Route('/usinemariem1/edit/{id}', name:'app_usinemariem1_edit')]
    public function usinemariem1Edit($id, EntityManagerInterface $em, Usinemariem1Repository $usinemariem1Repository){
        $usinemariem1 = $usinemariem1Repository->find($id);
        $usinemariem1->setNbBooks(450);
        //$em->persist($usinemariem1);
        $em->flush();
        dd($usinemariem1);
    }

    #[Route('/usinemariem1/delete/{id}', name:'app_usinemariem1_delete')]
    public function usinemariem1Delete($id, EntityManagerInterface $em, Usinemariem1Repository $usinemariem1Repository){
        $usinemariem1 = $usinemariem1Repository->find($id);
        $em->remove($usinemariem1);
        $em->flush();
        //dd('Usinemariem1 Deleted');
        return $this->redirectToRoute('app_usinemariem1_list');
    }
}