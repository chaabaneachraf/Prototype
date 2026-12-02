<?php
/**
 * Summary of get_projets
 * @return array liste projet array Assosietiv
 */
function get_projets(){
$ficher=__DIR__."/data/projets.json";
if(! file_exists($ficher)){
    return [];
}
   $contunu_json= file_get_contents($ficher);
   $projets=json_decode($contunu_json,true);
   return is_array($projets) ? $projets :[] ;

}

/**
 * Summary of get_skills
 * @return array liste skills array Assosietiv
 */
function get_skills(){
$ficher=__DIR__."/data/skills.json";
if(! file_exists($ficher)){
    return [];
}
   $contunu_json= file_get_contents($ficher);
   $skills=json_decode($contunu_json,true);
   return is_array($skills) ? $skills :[] ;

}

/**
 * Summary of get_projet_status
 * @param mixed $projet
 * @return string
 */
function get_projet_status($projet){
    if( $projet["status"] ==0){
        return " I am working on a volunteering project called " . $projet["titre"];

    }
    return "I have done My project  ".$projet["titre"];

}

