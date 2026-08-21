<?php

/**
 * @package Conlabz_SkuRoute
 * @author Cornelius Adams (conlabz GmbH) <cornelius.adams@conlabz.de>
 */
class Conlabz_SkuRoute_Model_Observer
{
    /**
     * @param Varien_Event_Observer $observer
     * @return Conlabz_SkuRoute_Model_Observer
     */
    public function addProductIdFromSku(Varien_Event_Observer $observer)
    {
        $request = $observer->getEvent()->getControllerAction()->getRequest();
        $sku = $this->_getRequestedSku($request);
        if (null === $sku) {
            return $this;
        }

        $productId = Mage::getSingleton('catalog/product')->getIdBySku($sku);
        if (!$productId) {
            return $this;
        }

        $request->setParam('id', $productId);

        return $this;
    }

    /**
     * @param Varien_Event_Observer $observer
     * @return Conlabz_SkuRoute_Model_Observer
     */
    public function addCanonicalUrl(Varien_Event_Observer $observer)
    {
        $action = $observer->getEvent()->getAction();
        if (!$action instanceof Mage_Core_Controller_Varien_Action) {
            return $this;
        }
        if (null === $this->_getRequestedSku($action->getRequest())) {
            return $this;
        }
        if (Mage::helper('catalog/product')->canUseCanonicalTag()) {
            return $this;
        }

        $head = $action->getLayout()->getBlock('head');
        $product = Mage::registry('current_product');
        if (!$head || !$product) {
            return $this;
        }

        $head->addLinkRel(
            'canonical',
            $product->getUrlModel()->getUrl($product, array('_ignore_category' => true))
        );

        return $this;
    }

    /**
     * @param Mage_Core_Controller_Request_Http $request
     * @return string|null
     */
    protected function _getRequestedSku(Zend_Controller_Request_Abstract $request)
    {
        $sku = $request->getParam('sku');
        if (!is_string($sku)) {
            return null;
        }

        $sku = trim(rawurldecode($sku));

        return '' === $sku ? null : $sku;
    }
}
