<?php

namespace Axioma\BannerBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;

class BannerController extends Controller
{
    /**
     * Redirect to banner link and increment click_count
     *
     * @param $id
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException
     */
    public function goAction($id)
    {
        $banner_service = $this->get('axioma.banner_manager');

        $link = $banner_service->getLink($id);

        if (is_null($link)) {
            $this->createNotFoundException('link not found');
        }

        // increment click_count
        $em = $this->getDoctrine()->getManager();

        $repository = $this->getDoctrine()->getRepository($banner_service->getBannerClass());
        $banner = $repository->find($id);

        $banner->setClickCount($banner->getClickCount() + 1);
        $em->persist($banner);
        $em->flush();

        return $this->redirect($link);
    }
}