<?php
declare(strict_types=1);

namespace AfOpenBlogwareExtension\Storefront\Subscriber;

use Shopware\Core\Content\Cms\Events\CmsPageLoadedEvent;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use Shopware\Core\Framework\Struct\ArrayStruct;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Werkl\OpenBlogware\Content\BlogCategory\BlogCategoryEntity;
use Werkl\OpenBlogware\Page\Blog\BlogPageCriteriaEvent;
use Werkl\OpenBlogware\Page\Blog\BlogPageLoadedEvent;

class BlogSubscriber implements EventSubscriberInterface
{

    public static function getSubscribedEvents(): array
    {
        return [
            BlogPageLoadedEvent::class => 'onBlogPageLoaded',
            CmsPageLoadedEvent::class => 'onCmsPageLoaded',
        ];
    }
    public function onBlogPageLoaded(BlogPageLoadedEvent $event): void
    {
        $session = $event->getRequest()->getSession();
        $page = $event->getPage();
        $path = $session->get("path");

        if($path){
            $page->addExtension("werkl_blog_path", new ArrayStruct([$path]));
        }
    }
    public function onCmsPageLoaded(CmsPageLoadedEvent $event): void
    {
        $result = $event->getResult()->first();
        $isBlogListing = $result->getName() == "Blog Listing" ? true : false;
        if(!$isBlogListing) return;

        $listingId = $event->getRequest()->attributes->get('navigationId');
        $session = $event->getRequest()->getSession();
        $pathResult = [];
        array_push($pathResult, $listingId);
        $path = $session->get("path");
        $session->set("path", $pathResult);
    }
}
