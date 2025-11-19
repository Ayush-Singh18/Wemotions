<?php
namespace App\Controller;

use App\Entity\Video;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

class VideoController extends AbstractController
{
    #[Route('/api/videos', name:'api_video_upload', methods:['POST'])]
    public function upload(Request $request, EntityManagerInterface $em)
    {
        $user = $this->getUser();
        if (!$user) return new JsonResponse(['success'=>false,'message'=>'Unauthorized'],401);

        $file = $request->files->get('video');
        $title = $request->request->get('title', 'Untitled');

        if (!$file) return new JsonResponse(['success'=>false,'message'=>'No video uploaded'],400);

        $ext = $file->guessExtension() ?: 'mp4';
        $name = Uuid::v4()->toRfc4122().'.'.$ext;
        $dir = $this->getParameter('kernel.project_dir').'/public/uploads/videos/'.$user->getId();

        if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
            return new JsonResponse(['success'=>false,'message'=>'Cannot create upload directory'],500);
        }

        try {
            $file->move($dir, $name);
        } catch (FileException $e) {
            return new JsonResponse(['success'=>false,'message'=>'Upload failed: '.$e->getMessage()],500);
        }

        $video = new Video();
        $video->setUser($user);
        $video->setTitle($title);
        $video->setFilename('/uploads/videos/'.$user->getId().'/'.$name);
        $video->setStatus('ready');
        $em->persist($video);
        $em->flush();

        return new JsonResponse(['success'=>true,'data'=>['id'=>$video->getId(),'filename'=>$video->getFilename()],'message'=>'Uploaded'],201);
    }

    #[Route('/api/videos/feed', name:'api_videos_feed', methods:['GET'])]
    public function feed(EntityManagerInterface $em, Request $request)
    {
        $limit = max(1, min(50, (int) $request->query->get('limit', 10)));
        $videos = $em->getRepository(Video::class)->findBy([], ['createdAt'=>'DESC'], $limit);

        $data = array_map(function(Video $v){
            return [
                'id'=>$v->getId(),
                'title'=>$v->getTitle(),
                'thumbnail'=>$v->getThumbnail(),
                'filename'=>$v->getFilename(),
                'createdAt'=>$v->getCreatedAt()->format('c'),
                'user'=>['id'=>$v->getUser()->getId(),'username'=>$v->getUser()->getUsername()]
            ];
        }, $videos);

        return new JsonResponse(['success'=>true,'data'=>$data,'message'=>'OK']);
    }
}
