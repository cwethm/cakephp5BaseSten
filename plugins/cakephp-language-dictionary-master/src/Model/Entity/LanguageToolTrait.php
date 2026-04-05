<?php
    namespace LanguageDictionary\Model\Entity;
    /**
     * LanguageTool trait
     */
    trait LanguageToolTrait
    {
        /**
         * Replace accented characters with non accented
         *
         * @param $str
         * @return mixed
        * á|é|g̓|g̓w|í|' + $.keypad.CLOSE, 'k̓|l̓|ll|m̓|n̓|ó|p̓', 'q̓|r̓|s̓|ts̓|t̓', 'ú|w̓|y̓|7|
         */
        
        public function removeAccents($str) 
        {
            $a = array('á', 'é', 'g̓', 'g̓w', 'í', 'k̓', 'l̓', 'll', 'm̓', 'n̓', 'ó', 'p̓', 'q̓', 'r̓', 's̓', 'ts̓', 't̓', 'ú', 'w̓', 'y̓', '7', 'Á', 'É', 'G̓', 'G̓W', 'Í', 'K̓', 'L̓', 'LL', 'M̓', 'N̓', 'Ó', 'P̓', 'Q̓', 'R̓', 'S̓', 'TS̓', 'T̓', 'Ú', 'W̓', 'Y̓', '7' );
            $b = array('a', 'e', 'g', 'gw', 'i', 'k', 'l', 'll', 'm', 'n', 'o', 'p', 'q', 'r', 's', 'ts', 't', 'u', 'w', 'y', '7', 'A', 'E', 'G', 'GW', 'I', 'K', 'L', 'LL', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'TS', 'T', 'U', 'W', 'Y', '7' );
            return str_replace($a, $b, $str);
        }
    }
?>
