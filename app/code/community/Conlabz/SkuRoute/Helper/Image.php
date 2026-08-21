<?php

/**
 * @package Conlabz_SkuRoute
 * @author Cornelius Adams (conlabz GmbH) <cornelius.adams@conlabz.de>
 */
class Conlabz_SkuRoute_Helper_Image extends Mage_Catalog_Helper_Image
{
    /**
     * @var array|false|null
     */
    protected $_imageSize;

    /**
     * @param Mage_Catalog_Model_Product $product
     * @param string $attributeName
     * @param mixed $imageFile
     * @return Conlabz_SkuRoute_Helper_Image
     */
    public function init(Mage_Catalog_Model_Product $product, $attributeName, $imageFile = null)
    {
        $this->_imageSize = null;

        return parent::init($product, $attributeName, $imageFile);
    }

    /**
     * @return string|false
     */
    public function outputImage()
    {
        $file = $this->getNewFile();
        if (!$file || !is_readable($file)) {
            return false;
        }

        return file_get_contents($file);
    }

    /**
     * @return Conlabz_SkuRoute_Helper_Image
     */
    public function create()
    {
        $this->__toString();
        $this->_imageSize = null;

        return $this;
    }

    /**
     * @return string|false
     */
    public function getMime()
    {
        $imageSize = $this->getImageSize();

        return isset($imageSize['mime']) ? $imageSize['mime'] : false;
    }

    /**
     * @return string
     */
    public function getNewFile()
    {
        return $this->_getModel()->getNewFile();
    }

    /**
     * @return array|false
     */
    public function getImageSize()
    {
        if (null === $this->_imageSize) {
            $file = $this->getNewFile();
            $this->_imageSize = ($file && is_readable($file)) ? getimagesize($file) : false;
        }

        return $this->_imageSize;
    }
}
