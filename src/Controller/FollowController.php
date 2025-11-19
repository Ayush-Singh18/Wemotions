<?php
namespace App\Controller;

use App\Entity\Follow;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class FollowController extends AbstractController
{
    #[Route('/api/users/{id}/follow', name:'api_follow', methods:['POST'])]
    public function follow($id, EntityManagerInterface $em)
    {
        $me = $this->getUser();
        if (!$me) return new JsonResponse(['success'=>false,'message'=>'Unauthorized'],401);

        if ((int)$me->getId() === (int)$id) {
            return new JsonResponse(['success'=>false,'message'=>'Cannot follow yourself'],400);
        }

        $repo = $em->getRepository(User::class);
        $target = $repo->find($id);
        if (!$target) return new JsonResponse(['success'=>false,'message'=>'User not found'],404);

        // check existing
        $exists = $em->getRepository(Follow::class)->findOneBy(['follower'=>$me,'following'=>$target]);
        if ($exists) return new JsonResponse(['success'=>false,'message'=>'Already following'],409);

        $f = new Follow();
        $f->setFollower($me);
        $f->setFollowing($target);
        $em->persist($f);
        $em->flush();

        return new JsonResponse(['success'=>true,'message'=>'Followed']);
    }

    #[Route('/api/users/{id}/unfollow', name:'api_unfollow', methods:['POST'])]
    public function unfollow($id, EntityManagerInterface $em)
    {
        $me = $this->getUser();
        if (!$me) return new JsonResponse(['success'=>false,'message'=>'Unauthorized'],401);

        $repo = $em->getRepository(User::class);
        $target = $repo->find($id);
        if (!$target) return new JsonResponse(['success'=>false,'message'=>'User not found'],404);

        $exists = $em->getRepository(Follow::class)->findOneBy(['follower'=>$me,'following'=>$target]);
        if (!$exists) return new JsonResponse(['success'=>false,'message'=>'Not following'],409);

        $em->remove($exists);
        $em->flush();

        return new JsonResponse(['success'=>true,'message'=>'Unfollowed']);
    }
}
