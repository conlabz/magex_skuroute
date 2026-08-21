<?php

/**
 * @package Conlabz_SkuRoute
 * @author Cornelius Adams (conlabz GmbH) <cornelius.adams@conlabz.de>
 */
class Conlabz_SkuRoute_ImageController extends Mage_Core_Controller_Front_Action
{
    const DEFAULT_SIZE = 200;
    const CACHE_LIFETIME = 86400;
    const XML_PATH_ALLOWED_SIZES = 'catalog/skuroute/allowed_sizes';

    /**
     * @var int
     */
    protected $_width;

    /**
     * @var int
     */
    protected $_height;

    public function productAction()
    {
        $this->_initSize();

        $product = $this->_getProduct();
        if (!$product) {
            $this->_forward('noRoute');
            return;
        }

        try {
            $image = $this->_getHelper()
                ->init($product, 'image')
                ->resize($this->_width, $this->_height)
                ->create();
            $body = $image->outputImage();
            $mime = $image->getMime();
        } catch (Exception $e) {
            Mage::logException($e);
            $this->_forward('noRoute');
            return;
        }

        if (false === $body || !$mime) {
            $this->_forward('noRoute');
            return;
        }

        $this->getResponse()
            ->setHeader('Content-type', $mime, true)
            ->setHeader('Content-Length', strlen($body), true)
            ->setHeader('Cache-Control', 'public, max-age=' . self::CACHE_LIFETIME, true)
            ->setHeader('Expires', gmdate('D, d M Y H:i:s', time() + self::CACHE_LIFETIME) . ' GMT', true)
            ->setBody($body);
    }

    /**
     * @return Mage_Catalog_Model_Product|false
     */
    protected function _getProduct()
    {
        $sku = $this->getRequest()->getParam('sku');
        if (!is_string($sku) || '' === trim($sku)) {
            return false;
        }

        $productId = Mage::getSingleton('catalog/product')->getIdBySku(trim(rawurldecode($sku)));
        if (!$productId) {
            return false;
        }

        $product = Mage::getModel('catalog/product')
            ->setStoreId(Mage::app()->getStore()->getId())
            ->load($productId);

        return $product->getId() ? $product : false;
    }

    protected function _initSize()
    {
        $size = (string) $this->getRequest()->getParam('size', self::DEFAULT_SIZE);
        if (false !== strpos($size, 'x')) {
            list($width, $height) = explode('x', $size, 2);
        } else {
            $width = $height = $size;
        }

        $this->_width = $this->_normalizeSize($width);
        $this->_height = $this->_normalizeSize($height);
    }

    /**
     * @param string $size
     * @return int
     */
    protected function _normalizeSize($size)
    {
        $size = (int) $size;
        if ($size < 1) {
            $size = self::DEFAULT_SIZE;
        }

        $allowedSizes = $this->_getAllowedSizes();
        if (!$allowedSizes || in_array($size, $allowedSizes, true)) {
            return $size;
        }

        $nearest = $allowedSizes[0];
        foreach ($allowedSizes as $allowedSize) {
            if (abs($allowedSize - $size) < abs($nearest - $size)) {
                $nearest = $allowedSize;
            }
        }

        return $nearest;
    }

    /**
     * @return int[]
     */
    protected function _getAllowedSizes()
    {
        $config = trim((string) Mage::getStoreConfig(self::XML_PATH_ALLOWED_SIZES));
        if ('' === $config) {
            return array();
        }

        $sizes = array();
        foreach (explode(',', $config) as $size) {
            $size = (int) trim($size);
            if ($size > 0) {
                $sizes[] = $size;
            }
        }

        return $sizes;
    }

    /**
     *
     * @return Conlabz_SkuRoute_Helper_Image
     */
    protected function _getHelper()
    {
        return Mage::helper('skuroute/image');
    }
}
