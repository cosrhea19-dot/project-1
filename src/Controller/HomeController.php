 <?php
 namespace App\Controller;

 use Symfony\Component\Routing\Attribute\Route;
 use Symfony\Component\HttpFoundation\Response;

 class HomeController
 {
    #[Rout('/', name: 'home')]
    public funcion index(): Response
    {
        return new Response('<h1>Welcome to the Home Page!</h1>')
        
    }
 }



