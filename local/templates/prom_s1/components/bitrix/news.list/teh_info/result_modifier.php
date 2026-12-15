<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();


function get_size( $bytes )
{
    if ( $bytes < 1000 * 1024 ) {
        return number_format( $bytes / 1024, 2 ) . " Kb";
    }
    elseif ( $bytes < 1000 * 1048576 ) {
        return number_format( $bytes / 1048576, 2 ) . " Mb";
    }
    elseif ( $bytes < 1000 * 1073741824 ) {
        return number_format( $bytes / 1073741824, 2 ) . " Gb";
    }
    else {
        return number_format( $bytes / 1099511627776, 2 ) . " Tb";
    }
}



foreach ($arResult["ITEMS"] as $key => $arItem){
    if($arItem['PROPERTIES']['ATT_FILE']['VALUE']){
        $file_info = CFile::GetFileArray($arItem['PROPERTIES']['ATT_FILE']['VALUE']);
        $fileSize = get_size($file_info['FILE_SIZE']);
        if($fileSize){
            $arResult["ITEMS"][$key]["SIZE"] = $fileSize;

            $arResult["ITEMS"][$key]["FILE_LINK"] = $file_info['SRC'];

            if(mb_strpos($file_info['CONTENT_TYPE'], 'officedocument.wordprocessingml.document')){
                $arResult["ITEMS"][$key]["TYPE_FILE"] = 'doc';
            }

            if(mb_strpos($file_info['CONTENT_TYPE'], 'officedocument.spreadsheetml.sheet')){
                $arResult["ITEMS"][$key]["TYPE_FILE"] = 'xlsx';
            }

            if(mb_strpos($file_info['CONTENT_TYPE'], 'pdf')){
                $arResult["ITEMS"][$key]["TYPE_FILE"] = 'pdf';
            }

            unset($fileSize,$file_info);
        }

    }
}