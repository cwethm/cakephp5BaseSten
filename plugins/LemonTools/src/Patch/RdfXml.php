<?php
    namespace LemonTools\Patch;

    use EasyRdf\Parser\RdfXml as BaseRdfXml;

    /**
     * Patch for EasyRdf\Parser\RdfXml to avoid deprecated dynamic properties in PHP 8.2+
     */
    class RdfXml extends BaseRdfXml
    {
        protected $xmlParser;

        protected function initXMLParser()
        {
            $this->xmlParser = xml_parser_create();
            xml_set_object($this->xmlParser, $this);
            xml_parser_set_option($this->xmlParser, XML_OPTION_CASE_FOLDING, false);
            xml_parser_set_option($this->xmlParser, XML_OPTION_SKIP_WHITE, true);
        }
    }
