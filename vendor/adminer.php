<?php
/** Adminer - Compact database management
* @link https://www.adminer.org/
* @author Jakub Vrana, https://www.vrana.cz/
* @copyright 2007 Jakub Vrana
* @license https://www.apache.org/licenses/LICENSE-2.0 Apache License, Version 2.0
* @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License, version 2 (one or other)
* @version 6.3.3
*/namespace
Adminer;if(isset($_GET["status"]))$_GET["variables"]=$_GET["status"];if(isset($_GET["import"]))$_GET["sql"]=$_GET["import"];const
VERSION="6.3.3";error_reporting(24575);set_error_handler(function($fd,$id){return!!preg_match('~^Undefined (array key|offset|index)~',$id);},E_WARNING|E_NOTICE);if(!preg_match('~^(unsafe_raw)?$~',ini_get("filter.default"))||ini_get("filter.default_flags")){foreach(['_GET','_POST','_COOKIE','_SERVER']as$X){$mm=filter_input_array(constant("INPUT$X"),FILTER_UNSAFE_RAW);if($mm)$$X=$mm;}}$_COOKIE=array_filter($_COOKIE,'is_scalar');if(function_exists("mb_internal_encoding"))mb_internal_encoding("8bit");function
connection($Eb=null){return($Eb?:Db::$instance);}function
adminer(){return
Adminer::$instance;}function
driver(){return
Driver::$instance;}function
connect(){$Sb=adminer()->credentials();$I=Driver::connect($Sb[0],$Sb[1],$Sb[2]);return(is_object($I)?$I:null);}function
idf_unescape($s){if(!preg_match('~^[`\'"[]~',$s))return$s;$Pf=substr($s,-1);return
str_replace($Pf.$Pf,$Pf,substr($s,1,-1));}function
q($Q){return
connection()->quote($Q);}function
idx($Aa,$v,$h=null){return($Aa&&array_key_exists($v,$Aa)?$Aa[$v]:$h);}function
number($X){return
preg_replace('~[^0-9]+~','',$X);}function
int_type(){return'(tiny|small|medium|big)?int(eger|\d)?';}function
number_type(){return'(^('.int_type().'|decimal|numeric|number|real|(binary_|half_|scaled_)?float\d?|(binary_)?double( precision)?|(small)?money)$)';}function
text_type(){return'char|text'.(JUSH=="sql"?'|enum|set':'');}function
geometry_type(){return'^(geom|(multi)?(point|linestring|polygon))[a-z]*$';}function
is_user_type($U){return
in_array($U,idx(driver()->structuredTypes(),lang(0),[]));}function
full_type_sql(array$j){$U=$j["type"];return(is_user_type($U)?idf_escape($U).substr($j["full_type"],strlen($U)):$j["full_type"]);}function
is_searchable(array$j,array$X){if(!isset($j["privileges"]["where"]))return
false;if(preg_match('~NULL$~',$X["op"]))return
true;$U=$j["type"];$Xj=$X["val"];$Ra='binary$|bytea|raw|image|bfile|^vector$'.(JUSH=="mssql"?'|^timestamp$':'|^bit').(JUSH=="oracle"?'|^blob|^long|rowid':'');if(preg_match("~$Ra~",$U))return
false;if(JUSH=="pgsql"&&!preg_match('~'.text_type().'~',$U)){$ph="CAST(NULL AS $U)";if(driver()->convertSearch($ph,$X,$j)==$ph){if($X["op"]=="SQL")return
false;static$Zj=[];$G="SELECT ".adminer()->selectSearchCondition($ph,$X["op"]?:"IN",$Xj);if(!isset($Zj[$G]))$Zj[$G]=!!connection()->query($G);return$Zj[$G];}}if(preg_match(number_type(),$U)){$rh='-?\d+(\.\d+)?';$Sg='';if(preg_match('~IN$~',$X["op"])){$Xj=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$Xj);$Sg="( *, *$rh)*";}elseif($X["op"]=="BETWEEN")$Sg="\\s+AND\\s+$rh";return
preg_match('~^'.$rh.$Sg.'$~i',$Xj);}if(preg_match('~^(small)?date|^timestamp~',$U))return
preg_match('~^\d+-\d+-\d+~',$Xj);if(preg_match('~^time~',$U))return
preg_match('~^\d+:\d+~',$Xj);if(preg_match('~^bool~',$U)||(JUSH=="mssql"&&$U=="bit"))return
preg_match('~^(t|f|true|false|[01])$~i',$Xj);return
true;}function
bracket_escape($s,$Ka=false){static$Tl=[':'=>':1',']'=>':2','['=>':3','"'=>':4','='=>':5'];return
strtr($s,($Ka?array_flip($Tl):$Tl));}function
url_escape($Q){static$Tl=[];if(!$Tl){$Tl=[' '=>'+'];foreach(str_split("\"'<>#%&+=?".ini_get("arg_separator.input"))as$fb)$Tl[$fb]=sprintf('%%%02X',ord($fb));for($q=0;$q<256;$q++){if($q<32||$q>126)$Tl[chr($q)]=sprintf('%%%02X',$q);}}return
strtr((string)$Q,$Tl);}function
min_version($Lm,$kg="",$Eb=null){$Eb=connection($Eb);$pk=$Eb->server_info;if($kg&&preg_match('~([\d.]+)-MariaDB~',$pk,$_)){$pk=$_[1];$Lm=$kg;}return$Lm&&version_compare($pk,$Lm)>=0;}function
charset(Db$e){return(min_version("5.5.3",0,$e)?"utf8mb4":"utf8");}function
ini_set($Mh,$Y){return(function_exists('ini_set')?\ini_set($Mh,$Y):false);}function
ini_bool($ff){$X=ini_get($ff);return(preg_match('~^(on|true|yes)$~i',$X)||(int)$X);}function
ini_bytes($ff){$X=ini_get($ff);switch(strtolower(substr($X,-1))){case'g':$X=(int)$X*1024;case'm':$X=(int)$X*1024;case'k':$X=(int)$X*1024;}return$X;}function
max_input_vars($J,$bi){$ng=(int)ini_get("max_input_vars");return($ng?(int)floor(($ng-$bi)/$J):0);}function
max_input_vars_error(){$ff="max_input_vars";return
lang(1,"<b>$ff = ".ini_get($ff)."</b>");}function
sid(){static$I;if($I===null)$I=(SID&&!($_COOKIE&&ini_bool("session.use_cookies")));return$I;}function
set_password($Km,$N,$V,$E){if(is_string($E)&&!$_COOKIE["adminer_key"]){$ji=session_get_cookie_params();$_COOKIE["adminer_key"]=rand_string();cookie("adminer_key",$_COOKIE["adminer_key"],$ji["lifetime"]);}$_SESSION["pwds"][$Km][$N][$V]=(is_string($E)?[encrypt_string($E,$_COOKIE["adminer_key"])]:$E);}function
get_password(){$I=get_session("pwds");if(is_array($I))$I=($_COOKIE["adminer_key"]?decrypt_string($I[0],$_COOKIE["adminer_key"]):false);return$I;}function
get_val($G,$j=0,$Db=null){$Db=connection($Db);$H=$Db->query($G);if(!is_object($H))return
false;$J=$H->fetch_row();return($J?$J[$j]:false);}function
get_vals($G,$c=0){$I=[];$H=connection()->query($G);if(is_object($H)){while($J=$H->fetch_row())$I[]=$J[$c];}return$I;}function
get_key_vals($G,$Eb=null,$tk=true){$Eb=connection($Eb);$I=[];$H=$Eb->query($G);if(is_object($H)){while($J=$H->fetch_row()){if($tk)$I[$J[0]]=$J[1];else$I[]=$J[0];}}return$I;}function
get_rows($G,$Eb=null,$i="<p class='error'>"){$Db=connection($Eb);$I=[];$H=$Db->query($G);if(is_object($H)){while($J=$H->fetch_assoc())$I[]=$J;}elseif(!$H&&!$Eb&&$i&&(defined('Adminer\PAGE_HEADER')||$i=="-- "))echo$i.adminer()->error()."\n";return$I;}function
unique_array($J,array$u){foreach($u
as$t){if(preg_match("~^(PRIMARY|UNIQUE)$~",$t["type"])&&!$t["partial"]&&!$t["invalid"]){$I=[];foreach($t["columns"]as$v){if(!isset($J[$v]))continue
2;$I[$v]=$J[$v];}return$I;}}}function
where_function($de,$c,array$j){if($de=="md5")return
driver()->md5($c,$j)?:$c;return(in_array($de,driver()->functions)||in_array($de,driver()->grouping)?apply_sql_function($de,$c):$c);}function
where(array$Z,array$k=[]){$I=[];foreach((array)$Z["where"]as$v=>$X){$v=bracket_escape($v,true);$c=idf_escape($v);$j=idx($k,$v,[]);$Fd=$j["type"];$sf=$j&&(is_blob($j)||preg_match('~binary~',$Fd));$I[]=$c.($sf&&!is_utf8($X)?" = ".driver()->quoteBinary($X):(JUSH=="sql"&&$Fd=="json"?" = CAST(".q($X)." AS JSON)":(JUSH=="pgsql"&&preg_match('~^jsonb?$~',$j["full_type"])?"::jsonb = ".q($X)."::jsonb":(JUSH=="pgsql"&&preg_match('~\.~',$Fd)?"::text = ".q($X):(JUSH=="sql"&&is_numeric($X)&&preg_match('~\.~',$X)?" LIKE ".q($X):(JUSH=="mssql"&&!preg_match('~datetime|^timestamp$~',$Fd)?" LIKE ".q(preg_replace('~[_%[]~','[\0]',$X)):" = ".unconvert_field($j,q($X))))))));if(JUSH=="sql"&&preg_match('~char|text~',$Fd)&&preg_match("~[^ -@]~",$X))$I[]="$c = ".q($X)." COLLATE ".charset(connection())."_bin";}foreach((array)$Z["null"]as$v)$I[]=idf_escape($v)." IS NULL";foreach((array)$Z["col"]as$q=>$sb){$X=idx($Z["val"],$q);$I[]=where_function(idx($Z["fun"],$q),idf_escape($sb),idx($k,$sb,[])).($X!==null?" = ".q($X):" IS NULL");}return
implode(" AND ",$I);}function
where_columns(array$k){$I=[];foreach((array)$_GET["null"]as$v)$I[$v]=true;foreach(array_keys((array)$_GET["where"])as$v)$I[bracket_escape($v,true)]=true;foreach((array)$_GET["col"]as$sb)$I[$sb]=true;return
array_intersect_key($I,$k);}function
where_check($X,array$k=[]){parse_str($X,$ib);return
where($ib,$k);}function
where_link($q,$c,$Y,$Jh="="){$Gh=($Y!==null?$Jh:"IS NULL");return"&where[$q][col]=".url_escape($c).($Gh!=first(adminer()->operators())?"&where[$q][op]=".url_escape($Gh):"")."&where[$q][val]=".url_escape($Y);}function
convert_fields(array$d,array$k,array$M=[]){$I="";foreach($d
as$v=>$X){if($M&&!in_array(idf_escape($v),$M))continue;$Ba=convert_field($k[$v]);if($Ba)$I
.=", $Ba AS ".idf_escape($v);}return$I;}function
cookie_path(){return
strtr(preg_replace('~\?.*~','',$_SERVER["REQUEST_URI"]),[";"=>"%3B",","=>"%2C"]);}function
cookie($A,$Y,$Zf=2592000){header("Set-Cookie: $A=".rawurlencode($Y).($Zf?"; expires=".gmdate("D, d M Y H:i:s",time()+$Zf)." GMT":"")."; path=".cookie_path().(HTTPS?"; secure":"").($A=="adminer_import"?"":"; HttpOnly")."; SameSite=lax",false);}function
php_error_text($i){return(ini_bool("html_errors")?html_entity_decode(strip_tags($i)):$i);}function
php_errors($ab){$hd=[];set_error_handler(function($fd,$i)use(&$hd){$hd[]=preg_replace('~^\w+\([^)]*\)( \[[^]]*])?:\s*~','',php_error_text($i));return
true;},E_WARNING|E_NOTICE);$ab();restore_error_handler();return$hd;}function
get_url($vm,$Jb){$hd=php_errors(function()use($vm,$Jb,&$I,&$_e){$http_response_header=null;$I=file_get_contents($vm,false,$Jb);$_e=(function_exists('http_get_last_response_headers')?http_get_last_response_headers():$http_response_header);});return[$I,(preg_match('~^HTTP/[\d.]+ (\d+)~',idx($_e,0,''),$_)?$_[1]:''),(array)$_e,($I===false?implode("\n",$hd):''),];}function
json_decode_exact($_f){$_f=str_replace(['\\\\','\\"'],['\\u005c','\\u0022'],$_f);$_f=preg_replace('~"(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','"\\\\u0001$1',$_f);return
json_decode(preg_replace('~"[^"]*+"(*SKIP)(*FAIL)|-?\d[-+.\deE]*+~','"\\\\u0001$0"',$_f));}function
json_scalar($X){return(is_string($X)&&substr($X,0,1)=="\1"?substr($X,1):$X);}function
json_encode_exact($X,$Od=0){$_f=str_replace(['\\\\','\\"'],["\2","\3"],json_encode($X,$Od));$_f=preg_replace('~"\\\\u0001(-?\d[^"\\\\]*)"|(")\\\\u0001(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','$1$2$3',$_f);return
str_replace(["\2","\3"],['\\\\','\\"'],$_f);}function
get_settings($Mb){parse_str($_COOKIE[$Mb],$uk);return$uk;}function
get_setting($v,$Mb="adminer_settings",$h=null){return
idx(get_settings($Mb),$v,$h);}function
save_settings(array$uk,$Mb="adminer_settings"){$Y=http_build_query($uk+get_settings($Mb));cookie($Mb,$Y);$_COOKIE[$Mb]=$Y;}function
restart_session(){if(!ini_bool("session.use_cookies")&&session_status()==PHP_SESSION_NONE)session_start();}function
stop_session($Rd=false){$ym=ini_bool("session.use_cookies");if(!$ym||$Rd){session_write_close();if($ym&&ini_set("session.use_cookies",'0')===false)session_start();}}function&get_session($v){return$_SESSION[$v][DRIVER][SERVER][$_GET["username"]];}function
set_session($v,$X){$_SESSION[$v][DRIVER][SERVER][$_GET["username"]]=$X;}function
auth_url($Km,$N,$V,$g=null){$um=remove_from_uri(implode("|",array_keys(SqlDriver::$drivers))."|username|ext|".($g!==null?"db|":"").($Km=='mssql'||$Km=='pgsql'?"":"ns|").session_name());preg_match('~([^?]*)\??(.*)~',$um,$_);return"$_[1]?".(sid()?SID."&":"").($_GET["ext"]?"ext=".url_escape($_GET["ext"])."&":"").($Km!="server"||$N!=""?url_escape($Km)."=".url_escape($N)."&":"")."username=".url_escape($V).($g!=""?"&db=".url_escape($g):"").($_[2]?"&$_[2]":"");}function
is_ajax(){return($_SERVER["HTTP_X_REQUESTED_WITH"]=="XMLHttpRequest");}function
redirect($z,$Cg=null,$P=303){if($Cg!==null){restart_session();$_SESSION["messages"][preg_replace('~^[^?]*~','',($z!==null?$z:$_SERVER["REQUEST_URI"]))][]=$Cg;}if($z!==null){if($z=="")$z=".";header("Location: $z",true,$P);exit;}}function
query_redirect($G,$z,$Cg,$nj=true,$pd=true,$_d=false,$Gl=""){if($pd){$Qk=microtime(true);$_d=!connection()->query($G);$Gl=format_time($Qk);}$Gk=($G?adminer()->messageQuery($G,$Gl,$_d):"");if($_d){adminer()->error
.=adminer()->error().$Gk.script("messagesPrint();")."<br>";return
false;}if($nj)redirect($z,$Cg.$Gk);return
true;}class
Queries{static$queries=[];static$start=0;}function
remember_query($G){if(!Queries::$start)Queries::$start=microtime(true);Queries::$queries[]=(driver()->delimiter!=';'?$G:(preg_match('~;$~',$G)?"DELIMITER ;;\n$G;\nDELIMITER ":$G).";");}function
queries($G){remember_query($G);return
connection()->query($G);}function
apply_queries($G,array$T,$jd='Adminer\table'){foreach($T
as$R){if(!queries("$G ".$jd($R)))return
false;}return
true;}function
queries_redirect($z,$Cg,$nj){$ej=implode("\n",Queries::$queries);$Gl=format_time(Queries::$start);return
query_redirect($ej,$z,$Cg,$nj,false,!$nj,$Gl);}function
format_time($Qk){return
lang(2,max(0,microtime(true)-$Qk));}function
relative_uri($um=''){return
preg_replace_callback('~^[^?]*~',function($_){return
str_replace(":","%3A",$_[0]);},preg_replace('~^[^?]*/([^?]*)~','\1',($um?:$_SERVER["REQUEST_URI"])));}function
remove_from_uri($hi=""){return
substr(preg_replace("~(?<=[?&])($hi".(SID?"":"|".session_name()).")=[^&]*&~",'',relative_uri()."&"),0,-1);}function
get_files($A,$hc=false){$Hd=$_FILES[$A];if(!$Hd)return
null;foreach($Hd
as$v=>$X)$Hd[$v]=(array)$X;$I=[];foreach($Hd["error"]as$v=>$i){if($i)return$i;$l=$Hd["name"][$v];$Ol=$Hd["tmp_name"][$v];$Hb=file_get_contents($hc&&preg_match('~\.gz$~',$l)?"compress.zlib://$Ol":$Ol);if($hc){$Qk=substr($Hb,0,3);if(function_exists("iconv")&&preg_match("~^\xFE\xFF|^\xFF\xFE~",$Qk))$Hb=iconv("utf-16","utf-8",$Hb);elseif($Qk=="\xEF\xBB\xBF")$Hb=substr($Hb,3);}$I[]=[$l,$Hb];}return$I;}function
get_file($v,$hc=false,$pc=""){$Kd=get_files($v,$hc);if(!is_array($Kd))return$Kd;$I='';foreach($Kd
as$Hd){$Hb=$Hd[1];$I
.=$Hb;if($pc)$I
.=(preg_match("($pc\\s*\$)",$Hb)?"":$pc)."\n\n";}return$I;}function
upload_error($i){$vg=($i==UPLOAD_ERR_INI_SIZE?ini_get("upload_max_filesize"):0);return($i?lang(3).($vg?" ".lang(4,$vg):""):lang(5));}function
is_utf8($X){return(preg_match('~~u',$X)&&!preg_match('~[\0-\x8\xB\xC\xE-\x1F]~',$X));}function
utf8_length($X){return
strlen(preg_replace('~[\x80-\xBF]~','',$X));}function
format_number($X){preg_match('~^#+([^#0]+)(?:(#+)\1)?(#*0)$~u',lang(6),$_);$yk=strlen($_[3]);$I=number_format($X,0,".","");$I=preg_replace('~\B(?=(\d{'.(strlen($_[2])?:$yk).'})*\d{'.$yk.'}$)~',$_[1],$I);return
strtr($I,preg_split('~~u',lang(7),-1,PREG_SPLIT_NO_EMPTY));}function
format_status(array$S,$v){$X=idx($S,$v,'?');if(!is_numeric($X))return
h($X);if($X<0)return'?';$ya=($v=="Rows"&&(JUSH=="sqlite"||$S["Engine"]==(JUSH=="pgsql"?"table":"InnoDB")));$X=in_array($v,["Data_length","Index_length","Data_free"])?adminer()->formatSizeValue($X):format_number($X);return($ya?"~ ":"").$X;}function
friendly_url($X){return
preg_replace('~\W~i','-',$X);}function
table_status1($R,$Ad=false){$I=table_status($R,$Ad);return($I?reset($I):["Name"=>$R]);}function
column_foreign_keys($R){$I=[];foreach(adminer()->foreignKeys($R)as$m){foreach($m["source"]as$X)$I[$X][]=$m;}return$I;}function
fields_from_edit(){$I=[];foreach((array)$_POST["field_keys"]as$v=>$X){if($X!=""){$X=bracket_escape($X);$_POST["function"][$X]=$_POST["field_funs"][$v];$_POST["fields"][$X]=$_POST["field_vals"][$v];}}foreach((array)$_POST["fields"]as$v=>$X){$A=bracket_escape($v,true);$I[$A]=["field"=>$A,"full_type"=>"","type"=>"","privileges"=>["insert"=>1,"update"=>1,"where"=>1,"order"=>1],"null"=>true,"auto_increment"=>($A==driver()->primary),];}return$I;}function
dump_headers($Oe,$Vg=false){$I=adminer()->dumpHeaders($Oe,$Vg);$di=$_POST["output"];if($di!="text"||$I=="tar"){$Bb=($di!="text"&&$di!="file"&&preg_match('~^[0-9a-z]+$~',$di)?".$di":"");header("Content-Disposition: attachment; filename=".adminer()->dumpFilename($Oe).".$I$Bb");}session_write_close();if(!ob_get_level())ob_start(null,4096);ob_flush();flush();return$I;}function
dump_csv(array$J){$cm=$_POST["format"]=="tsv";foreach($J
as$v=>$X){if(preg_match('~["\n]|^0[^.]|\.\d*0$|'.($cm?'\t':'[,;]|^$').'~',$X))$J[$v]='"'.str_replace('"','""',$X).'"';}echo
implode(($_POST["format"]=="csv"?",":($cm?"\t":";")),$J)."\r\n";}function
parse_csv($Vb,$jk){$I=[];preg_match_all('~(?>"[^"]*"|[^"\r\n]+)+~',$Vb,$lg);foreach($lg[0]as$J){preg_match_all("~((?>\"[^\"]*\")+|[^$jk]*)$jk~",$J.$jk,$mg);$I[]=$mg[1];}return$I;}function
csv_value($X){return(preg_match('~^".*"$~s',$X)?idf_unescape($X):$X);}function
apply_sql_function($o,$c){return($o?($o=="unixepoch"?"DATETIME($c, '$o')":($o=="count distinct"?"COUNT(DISTINCT ":strtoupper("$o("))."$c)"):$c);}function
get_temp_dir(){return
ini_get("upload_tmp_dir")?:sys_get_temp_dir();}function
file_open_lock($l){if(is_link($l))return;$n=@fopen($l,"c+");if(!$n)return;@chmod($l,0660);if(!flock($n,LOCK_EX)){fclose($n);return;}return$n;}function
file_write_unlock($n,$Zb){rewind($n);fwrite($n,$Zb);ftruncate($n,strlen($Zb));file_unlock($n);}function
file_unlock($n){flock($n,LOCK_UN);fclose($n);}function
first(array$Aa){return
reset($Aa);}function
password_file($Pb){$l=get_temp_dir()."/adminer.key";if(!$Pb&&!file_exists($l))return'';$n=file_open_lock($l);if(!$n)return'';$I=stream_get_contents($n);if(!$I){$I=rand_string();file_write_unlock($n,$I);}else
file_unlock($n);return$I;}function
rand_string(){return(function_exists('random_bytes')?bin2hex(random_bytes(16)):md5(uniqid(strval(mt_rand()),true)));}function
select_value($X,$y,array$j,$El,array$Ai=[]){if(is_array($X)){$I="";if(array_filter($X,'is_array')==array_values($X)){$Ef=[];foreach($X
as$W)$Ef+=array_fill_keys(array_keys($W),null);foreach(array_keys($Ef)as$Cf)$I
.="<th>".h($Cf);foreach($X
as$W){$I
.="<tr>";foreach(array_merge($Ef,$W)as$Em)$I
.="<td>".select_value($Em,$y,$j,$El,$Ai);}}else{foreach($X
as$Cf=>$W)$I
.="<tr>".($X!=array_values($X)?"<th>".h($Cf):"")."<td>".select_value($W,$y,$j,$El,$Ai);}return"<table>$I</table>";}if(!$y)$y=adminer()->selectLink($X,$j);if($y===null){if(is_mail($X))$y="mailto:$X";if(is_url($X))$y=$X;}$X=driver()->value($X,$j);$I=adminer()->editVal($X,$j);if($I!==null){if(!is_utf8($I))$I="\0";elseif($El!=""&&is_shortable($j))$I=shorten_utf8($I,max(0,+$El),"",$Ai);else$I=highlight_matches($I,$Ai);}return
adminer()->selectVal($I,$y,$j,$X);}function
is_blob(array$j){return
preg_match('~blob|bytea|raw|file'.(JUSH=="mssql"?'|binary|image':'').'~',$j["type"])&&!in_array($j["type"],idx(driver()->structuredTypes(),lang(0),[]));}function
is_identity_always(array$j){return$j["auto_increment"]&&(JUSH=="mssql"||$j["default"]=="GENERATED ALWAYS AS IDENTITY");}function
is_mail($Uc){$Da='[-a-z0-9!#$%&\'*+/=?^_`{|}~]';$Gc='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';$_i="$Da+(\\.$Da+)*@($Gc?\\.)+$Gc";return
is_string($Uc)&&preg_match("(^$_i(,\\s*$_i)*\$)i",$Uc);}function
is_url($Q){$Gc='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';return
preg_match("~^((https?):)?//($Gc?\\.)+$Gc(:\\d+)?(/\\S*)?(\\?\\S*)?(#\\S*)?\$~iD",$Q);}function
is_ipv6($ka){$p='[\da-f]{1,4}';$rf='\d{1,3}(\.\d{1,3}){3}';return
preg_match("~^(($p:){7}$p|($p:){6}$rf|(($p:)*$p)?::(($p:)*($p|$rf))?)$~iD",$ka);}function
is_shortable(array$j){return!preg_match('~'.number_type().'|date|time|year~',$j["type"]);}function
url_host($Je){return(strpos($Je,":")!==false?"[$Je]":$Je);}function
server_parts(array$ui){return["scheme"=>(string)$ui["scheme"],"host"=>(string)$ui["host"],"port"=>(string)$ui["port"],"socket"=>(string)$ui["socket"],"path"=>(string)$ui["path"],];}function
parse_server($N){if($N=="")return
server_parts([]);if($N[0]==":"&&!is_ipv6($N)){$Aj=substr($N,1);if(preg_match('~^\d+$~D',$Aj))return
server_parts(["port"=>$Aj]);return(preg_match('~^/[-\w.:/]*$~D',$Aj)?server_parts(["socket"=>$Aj]):null);}$Vj="";if(preg_match('~^([-+.\w]+)://~',$N,$_)){$Vj=strtolower($_[1]);$N=substr($N,strlen($_[0]));}if(preg_match('~^\[(.+)](:(\d+))?(/[-\w./]*)?$~D',$N,$_))return(is_ipv6($_[1])?server_parts(["scheme"=>$Vj,"host"=>$_[1],"port"=>$_[3],"path"=>$_[4]]):null);if(is_ipv6($N))return
server_parts(["scheme"=>$Vj,"host"=>$N]);if(preg_match('~^(/[-\w./]*)(:(\d+))?$~D',$N,$_))return
server_parts(["scheme"=>$Vj,"host"=>$_[1],"port"=>$_[3]]);return(preg_match('~^([-\w.]*)(:(\d+))?(/[-\w./]*)?$~D',$N,$_)?server_parts(["scheme"=>$Vj,"host"=>$_[1],"port"=>$_[3],"path"=>$_[4]]):null);}function
count_rows($R,array$Z,$tf,array$p){$G=" FROM ".table($R).($Z?" WHERE ".implode(" AND ",$Z):"");return($tf&&(JUSH=="sql"||count($p)==1)?"SELECT COUNT(DISTINCT ".implode(", ",$p).")$G":"SELECT COUNT(*)".($tf?" FROM (SELECT 1$G GROUP BY ".implode(", ",$p).") x":$G));}function
slow_query($G){$zk=driver()->slowQuery($G,adminer()->queryTimeout());ob_flush();flush();return@get_key_vals(($zk?:$G),null,false);}function
get_token(){$kj=rand_string();return
bin2hex($kj^"$_SESSION[token]").":$kj";}function
verify_token(){list($Pl,$kj)=explode(":",$_POST["token"]);$ak=$_SESSION["token"];return
is_string($ak)&&strlen($kj)==strlen($ak)&&bin2hex($kj^$ak)===$Pl&&in_array($_SERVER["HTTP_SEC_FETCH_SITE"],["","same-origin"]);}function
compress_alphabet(){return
strtr(implode(range('"','~')),"'\\","!\n");}function
decompress_string($Q,$vc=""){$ua=array_flip(str_split(compress_alphabet()));$w=strlen($Q);$Gm=($w?13*($w-1)/2-$ua[$Q[0]]:0);$Ra="";$Aj=0;$Bj=0;for($q=1;$q<$w;$q+=2){$Aj=($Aj<<13)+$ua[$Q[$q]]*93+$ua[$Q[$q+1]];$Bj+=13;while($Bj>=8&&$Gm>=8){$Bj-=8;$Gm-=8;$Ra
.=chr($Aj>>$Bj);$Aj&=(1<<$Bj)-1;}}if($Ra=="")return"";if($vc!=""&&function_exists('inflate_init'))return
inflate_add(inflate_init(ZLIB_ENCODING_RAW,['dictionary'=>$vc]),$Ra,ZLIB_FINISH);return($vc==""&&function_exists('gzinflate')?gzinflate($Ra):inflate($Ra,$vc));}function
inflate($Ra,$vc=""){$Wf=[3,4,5,6,7,8,9,10,11,13,15,17,19,23,27,31,35,43,51,59,67,83,99,115,131,163,195,227,258];$Xf=[0,0,0,0,0,0,0,0,1,1,1,1,2,2,2,2,3,3,3,3,4,4,4,4,5,5,5,5,0];$zc=[1,2,3,4,5,7,9,13,17,25,33,49,65,97,129,193,257,385,513,769,1025,1537,2049,3073,4097,6145,8193,12289,16385,24577];$Ac=[0,0,0,0,1,1,2,2,3,3,4,4,5,5,6,6,7,7,8,8,9,9,10,10,11,11,12,12,13,13];$I=$vc;$F=0;do{$Md=inflate_bits($Ra,$F,1);$U=inflate_bits($Ra,$F,2);if(!$U){$F=($F+7)&~7;$w=inflate_bits($Ra,$F,16);$F+=16;$I
.=substr($Ra,$F>>3,$w);$F+=$w<<3;}else{if($U==1){$fg=array_merge(array_fill(0,144,8),array_fill(0,112,9),array_fill(0,24,7),array_fill(0,8,8));$Bc=array_fill(0,30,5);}else{$eg=inflate_bits($Ra,$F,5)+257;$_c=inflate_bits($Ra,$F,5)+1;$C=[16,17,18,0,8,7,9,6,10,5,11,4,12,3,13,2,14,1,15];$Jg=array_fill(0,19,0);$Ig=inflate_bits($Ra,$F,4)+4;for($q=0;$q<$Ig;$q++)$Jg[$C[$q]]=inflate_bits($Ra,$F,3);$Kg=inflate_table($Jg);$Yf=[];while(count($Yf)<$eg+$_c){$fl=inflate_symbol($Ra,$F,$Kg);if($fl==16)$Yf=array_merge($Yf,array_fill(0,inflate_bits($Ra,$F,2)+3,end($Yf)));elseif($fl==17)$Yf=array_merge($Yf,array_fill(0,inflate_bits($Ra,$F,3)+3,0));elseif($fl==18)$Yf=array_merge($Yf,array_fill(0,inflate_bits($Ra,$F,7)+11,0));else$Yf[]=$fl;}$fg=array_slice($Yf,0,$eg);$Bc=array_slice($Yf,$eg);}$gg=inflate_table($fg);$Dc=inflate_table($Bc);while(($fl=inflate_symbol($Ra,$F,$gg))!=256){if($fl<256)$I
.=chr($fl);else{$w=$Wf[$fl-257]+inflate_bits($Ra,$F,$Xf[$fl-257]);$Cc=inflate_symbol($Ra,$F,$Dc);$yh=strlen($I)-$zc[$Cc]-inflate_bits($Ra,$F,$Ac[$Cc]);for($q=0;$q<$w;$q++)$I
.=$I[$yh+$q];}}}}while(!$Md);return($vc==""?$I:substr($I,strlen($vc)));}function
inflate_bits($Ra,&$F,$Ob){$I=0;for($q=0;$q<$Ob;$q++){$I+=((ord($Ra[$F>>3])>>($F&7))&1)<<$q;$F++;}return$I;}function
inflate_table(array$Yf){$R=[];$rb=0;for($Sa=1;$Sa<=max($Yf);$Sa++){foreach($Yf
as$fl=>$w){if($w==$Sa){$R[$Sa][$rb]=$fl;$rb++;}}$rb<<=1;}return$R;}function
inflate_symbol($Ra,&$F,array$R){$rb=0;$Sa=0;do{$rb=($rb<<1)+inflate_bits($Ra,$F,1);$Sa++;}while(!isset($R[$Sa][$rb]));return$R[$Sa][$rb];}function
script($Dk,$Sl="\n"){return"<script".nonce().">$Dk</script>$Sl";}function
script_src($vm,$lc=false){return"<script src='".h($vm)."'".nonce().($lc?" defer":"")."></script>\n";}function
nonce(){return' nonce="'.get_nonce().'"';}function
on($kd,$re,$za=null){$_a=[];foreach(array_slice(func_get_args(),2)as$X)$_a[]=json_encode($X,JSON_UNESCAPED_UNICODE);return" data-on$kd='".str_replace(['&','<',"'"],['&amp;','&lt;','&#039;'],"$re(".implode(", ",$_a).")")."'";}function
input_hidden($A,$Y=""){return"<input type='hidden' name='".h($A)."' value='".h($Y)."'>\n";}function
input_token(){return
input_hidden("token",get_token());}function
target_blank(){return' target="_blank" rel="noreferrer noopener"';}function
h($Q){return
str_replace(['&','<','"',"'","\0"],['&amp;','&lt;','&quot;','&#039;','&#0;'],$Q);}function
nl_br($Q){return
str_replace("\n","<br>",$Q);}function
checkbox($A,$Y,$kb,$Gf="",$b="",$qb="",$Lf=""){$I="<input type='checkbox' name='".h($A)."' value='".h($Y)."'".($kb?" checked":"").($Gf==""&&$qb?" class='$qb'":"").($Lf?" aria-labelledby='$Lf'":"").$b.">";return($Gf!=""?"<label".($qb?" class='$qb'":"").">$I".h($Gf)."</label>":$I);}function
optionlist($B,$gk=null,$zm=false){$I="";foreach($B
as$Cf=>$W){$Ph=[$Cf=>$W];if(is_array($W)){$I
.='<optgroup label="'.h($Cf).'">';$Ph=$W;}foreach($Ph
as$v=>$X)$I
.='<option'.($zm||is_string($v)?' value="'.h($v).'"':'').($gk!==null&&($zm||is_string($v)?(string)$v:$X)===$gk?' selected':'').'>'.h($X);if(is_array($W))$I
.='</optgroup>';}return$I;}function
group_system(array$dh,$Uj=false){$I=[];$gl=[];foreach($dh
as$A){if($Uj?driver()->isSystem(DB,$A):driver()->isSystem($A))$gl[]=$A;else$I[]=$A;}if($gl)$I[lang(8,'')]=$gl;return$I;}function
html_select($A,array$B,$Y="",$b="",$Lf=""){static$Gf=0;$Jf="";if(!$Lf&&substr($B[""],0,1)=="("){$Gf++;$Lf="label-$Gf";$Jf="<option value='' id='$Lf'>".h($B[""]);unset($B[""]);}return"<select name='".h($A)."'".($Lf?" aria-labelledby='$Lf'":"")."$b>".$Jf.optionlist($B,$Y)."</select>";}function
html_radios($A,array$B,$Y="",$jk=""){$I="";foreach($B
as$v=>$X)$I
.="<label><input type='radio' name='".h($A)."' value='".h($v)."'".($v==$Y?" checked":"").">".h($X)."</label>$jk";return$I;}function
confirm($Cg=""){return
on('click','confirmClick',$Cg?:lang(9));}function
print_fieldset($r,$Vf,$Om=false){echo"<fieldset><legend id='legend-$r'>","<a href='#fieldset-$r' class='toggle'>$Vf</a>","</legend>","<div id='fieldset-$r'".($Om?"":" class='hidden'").">\n";}function
bold($Ta,$qb=""){return($Ta?" class='active $qb'":($qb?" class='$qb'":""));}function
js_escape($Q){return
str_replace("<","\\x3C",addcslashes($Q,"\r\n'\\"));}function
js_escape_re($Q){return
addcslashes(preg_quote($Q,"/"),"\r\n");}function
pagination_href($D){return
remove_from_uri("page|next").($D?"&page=$D".($_GET["next"]!=""?"&next=".url_escape($_GET["next"]):""):"");}function
pagination($D,$Wb){return" ".($D==$Wb?($D?"<b>".($D+1)."</b>":$D+1):'<a href="'.h(pagination_href($D)).'">'.($D+1)."</a>");}function
hidden_fields(array$Zi,array$Se=[],$Qi=''){$I=false;foreach($Zi
as$v=>$X){if(!in_array($v,$Se)){if(is_array($X))hidden_fields($X,[],$v);else{$I=true;echo
input_hidden(($Qi?$Qi."[$v]":$v),$X);}}}return$I;}function
hidden_fields_get(){echo(sid()?input_hidden(session_name(),session_id()):''),($_GET["ext"]?input_hidden("ext",$_GET["ext"]):""),(isset($_GET[DRIVER])?input_hidden(DRIVER,SERVER):""),input_hidden("username",$_GET["username"]);}function
on_upload_progress(&$tm){$tm=(ini_bool("session.upload_progress.enabled")&&ini_get("session.upload_progress.name")?rand_string():"");return($tm?on('submit','uploadProgress',ME."upload=$tm",SESSION_NAME."=$tm"):"");}function
file_input($b,$Aj=""){$pg="max_file_uploads";$qg=ini_get($pg);$vg="upload_max_filesize";$wg=ini_bytes($vg);$Mi=ini_bytes("post_max_size");if($Mi&&$Mi<$wg){$vg="post_max_size";$wg=$Mi;}$xg=ini_get($vg);return(ini_bool("file_uploads")?"<input type='file'$b".on('change','fileChange',(int)$qg,lang(10,"$pg = $qg"),$wg,lang(10,"$vg = $xg")).">$Aj":lang(11));}function
enum_input($U,$b,array$j,$Y,$Xc=""){preg_match_all("~".driver()->enumLength."~",$j["length"],$lg);$Qi=($j["type"]=="enum"?"val-":"");$kb=(is_array($Y)?in_array("null",$Y):$Y===null);$I=($j["null"]&&$Qi?"<label><input type='$U'$b value='null'".($kb?" checked":"")."><i>$Xc</i></label>":"");foreach($lg[0]as$X){$X=stripcslashes(idf_unescape($X));$kb=(is_array($Y)?in_array($Qi.$X,$Y):$Y===$X);$I
.=" <label><input type='$U'$b value='".h($Qi.$X)."'".($kb?' checked':'').'>'.h(adminer()->editVal($X,$j)).'</label>';}return$I;}function
input(array$j,$Y,$o,$Ia=false,$qm=false,$Lf=""){$A=h(bracket_escape($j["field"]));echo"<td class='function'>";$ed=driver()->enumLength($j);if($ed){$j["type"]="enum";$j["length"]=$ed;}$B=($j["type"]=="enum"||$j["type"]=="set");if(is_array($Y)&&!$o&&!$B)$o="json";$_f=($o=="json"||preg_match('~^jsonb?$~',$j["full_type"]));if($_f&&$Y!=''&&(JUSH!="pgsql"||$j["type"]!="json")&&(is_array($Y)||!$_POST["save"])){$Od=JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE;$Y=(is_array($Y)?json_encode($Y,$Od):json_encode_exact(json_decode_exact($Y),$Od));}$_j=($qm&&is_identity_always($j));if($_j&&!$_POST["save"])$o=null;$ee=(isset($_GET["select"])||$_j?["orig"=>lang(12)]:[])+adminer()->editFunctions($j);$b=" name='fields[$A]".($B?"[]":"")."'".($Ia?" autofocus":"");$Kf=($Lf?" aria-labelledby='$Lf'":"");if(!$B)$b
.=$Kf;echo
driver()->unconvertFunction($j)." ";$R=$_GET["edit"]?:$_GET["select"];if($j["type"]=="enum")echo
h($ee[""])."<td>".adminer()->editInput($R,$j,$b,$Y);else{$te=(in_array($o,$ee)||isset($ee[$o]));$Nd=0;foreach($ee
as$v=>$X){if($v===""||!$X)break;$Nd++;}echo(count($ee)>1?"<select name='function[$A]'$Kf".on('change','functionChange').on_help_value('^SQL$').">".optionlist($ee,$o===null||$te?$o:"")."</select>":h(reset($ee)))."<td".($Nd&&count($ee)>1?on('input','skipOriginal',$Nd):"").">";$hf=adminer()->editInput($R,$j,$b,$Y);if($hf!="")echo$hf;elseif(preg_match('~bool~',$j["type"]))echo"<input type='hidden'$b value='0'>"."<input type='checkbox'".(preg_match('~^(1|t|true|y|yes|on)$~i',$Y)?" checked":"")."$b value='1'>";elseif($j["type"]=="set")echo
enum_input("checkbox",$b,$j,(is_string($Y)?explode(",",$Y):$Y));elseif(is_blob($j)&&ini_bool("file_uploads"))echo"<input type='file' name='fields-$A'$Kf>";elseif($_f)echo"<textarea$b cols='50' rows='12' class='jush-json'>\n".h($Y).'</textarea>';elseif(($Cl=preg_match('~text|lob|memo~i',$j["type"]))||preg_match("~\n~",$Y)){if($Cl&&JUSH!="sqlite")$b
.=" cols='50' rows='12'";else{$K=min(12,substr_count($Y,"\n")+1);$b
.=" cols='30' rows='$K'";}echo"<textarea$b>\n".h($Y).'</textarea>';}else{$gm=driver()->types();$em=$gm[$j["type"]];$Aa=preg_match('~\[]~',$j["full_type"]);if($Aa)$yg=0;elseif(preg_match('~date|time|year~',$j["type"])){$Pi=($j["length"]==""&&JUSH=="pgsql"?6:$j["length"]);$Yd=(preg_match('~time~',$j["type"])&&preg_match('~^[1-9]\d*$~',$Pi)?$Pi+1:0);$yg=($em?$em+$Yd:0);}elseif(!preg_match('~int|vector~',$j["type"])&&preg_match('~^(\d+)(,(\d+))?$~',$j["length"],$_))$yg=(preg_match("~binary~",$j["type"])?2:1)*$_[1]+($_[3]?1:0)+($_[2]&&!$j["unsigned"]?1:0);else$yg=($em?$em+($j["unsigned"]?0:1):0);echo"<input".((!$te||$o==="")&&preg_match('~^'.int_type().'$~',$j["type"])&&!$Aa?" type='number'":"")." value='".h($Y)."'".($yg?" data-maxlength='$yg'":"").(preg_match('~char|binary~',$j["type"])&&$yg>20?" size='".($yg>99?60:40)."'":"")."$b>";}echo
adminer()->editHint($R,$j,$Y),(count($ee)>1?script("fire(qs('select', qsl('td').previousSibling), 'change');",""):"");}}function
process_input(array$j){$s=bracket_escape($j["field"]);$o=idx($_POST["function"],$s);if($o=="orig")return(preg_match('~^CURRENT_TIMESTAMP~i',$j["on_update"])?idf_escape($j["field"]):false);if($o=="NULL")return"NULL";if(is_blob($j)&&ini_bool("file_uploads")){$Hd=get_file("fields-$s");if(!is_string($Hd))return
false;return(JUSH=="sql"?"_binary".q($Hd):driver()->quoteBinary($Hd));}$Y=idx($_POST["fields"],$s);if($Y===null){if(!isset($_FILES["fields"]["name"][$s]))return
false;$Y="";}if($j["type"]=="enum"||driver()->enumLength($j)){$Y=idx($Y,0);if($Y=="orig"||!$Y)return
false;if($Y=="null")return"NULL";$Y=substr($Y,4);}if($j["auto_increment"]&&$Y=="")return
null;if($j["type"]=="set")$Y=implode(",",(array)$Y);if($o=="json"){$Y=json_decode($Y);if(!is_array($Y)&&!is_object($Y))return
false;return$Y;}return
adminer()->processInput($j,$Y,$o);}function
jump_input(){$Mf=['select'=>lang(13),'insert'=>lang(14),'search'=>(support("table")?lang(15):''),'schema'=>lang(16),'database'=>lang(17),];$I="<span id='jump'><input type='search' form='jump-form' name='filter' value='".h($_GET["filter"])."'"." placeholder='".lang(18)."' aria-label='".lang(18)."' autocomplete='off' autocapitalize='off'"." role='combobox' aria-expanded='false' aria-autocomplete='list' aria-controls='jump-list'".on('input','jumpInput').on('keydown','jumpKeydown');foreach($Mf
as$v=>$X)$I
.=($X!=""?" data-$v='".h($X)."'":"");return"$I><input type='submit' form='jump-form' value='".lang(18)."' class='hidden'></span> ";}function
search_tables($G,$Gh=""){$_GET["where"]=[["op"=>$Gh,"val"=>$G]];$ik="<ul>\n";foreach(table_status('',true)as$R=>$S){$A=adminer()->tableName($S);if(isset($S["Engine"])&&$A!=""&&(!$_POST["tables"]||in_array($R,$_POST["tables"]))){$H=connection()->query("SELECT".limit("1 FROM ".table($R)," WHERE ".implode(" AND ",adminer()->selectSearchProcess(fields($R),[],$S)),1));if(!$H||$H->fetch_row()){$Vi="<a href='".h(ME."select=".url_escape($R)."&where[0][op]=".url_escape($_GET["where"][0]["op"])."&where[0][val]=".url_escape($_GET["where"][0]["val"]))."'>$A</a>";echo"$ik<li>".($H?$Vi:"<p class='error'>$Vi: ".adminer()->error())."\n";$ik="";}}}echo($ik?"<p class='message'>".lang(19):"</ul>")."\n";}function
on_help($Cl,$xk=0){return
on('mouseover','helpMouseover',$Cl,$xk).on('mouseout','helpMouseout');}function
on_help_value($uj="",$zj=""){return
on('mouseover','helpValueMouseover',$uj,$zj).on('mouseout','helpMouseout');}function
edit_form($R,array$k,$J,$qm,$i='',$G='',$Gl=''){$ml=adminer()->tableName(table_status1($R,true));page_header(($qm?lang(20):lang(21)),$i,["select"=>[$R,$ml]],$ml);adminer()->editRowPrint($R,$k,$J,$qm,$G,$Gl);if($J===false){echo"<p class='error'>".lang(22)."\n";return;}echo"<form method='post' enctype='multipart/form-data' id='form'>\n";$Sc=false;$Um=($qm&&!isset($_GET["select"])?where_columns($k):[]);$Kb=(count($Um)!=count($k));if(!$Kb)$Um=[];if(!$k)echo"<p class='error'>".lang(23)."\n";else{echo"<table class='layout nowrap'".on('keydown','editingKeydown').">\n";$Ia=!$_POST;$q=0;foreach($k
as$A=>$j){$Gf="label-field-".($q++);echo"<tr".($Um[$A]?on('change','whereChange'):"")."><th id='$Gf'>".adminer()->fieldName($j);$h=idx($_GET["set"],bracket_escape($A));if($h===null){$h=$j["default"];if($j["type"]=="bit"&&preg_match("~^b'([01]*)'\$~",$h,$wj))$h=$wj[1];if(JUSH=="sql"&&preg_match('~binary~',$j["type"]))$h=bin2hex($h);}$Y=($J!==null?($j["type"]=="set"&&is_array($J[$A])?implode(",",$J[$A]):(is_bool($J[$A])?+$J[$A]:$J[$A])):(!$qm&&$j["auto_increment"]?"":(isset($_GET["select"])?false:$h)));if(!$_POST["save"]&&is_string($Y))$Y=adminer()->editVal($Y,$j);if(($qm&&!isset($j["privileges"]["update"]))||$j["generated"])echo"<td class='function'><td>".($J===null&&$j["generated"]&&is_string($Y)?"<code class='sql jush-".JUSH."'>".h($Y)."</code>":select_value($Y,'',$j,null));else{$Sc=true;$o=($_POST["save"]?idx($_POST["function"],bracket_escape($A),""):($qm&&preg_match('~^CURRENT_TIMESTAMP~i',$j["on_update"])?"now":($Y===false?null:($Y!==null?'':'NULL'))));if(!$_POST&&!$qm&&$Y==$j["default"]&&($j["default_sql"]||preg_match('~^[\w.]+\(~',$Y)))$o="SQL";if(preg_match("~time~",$j["type"])&&preg_match('~^CURRENT_TIMESTAMP~i',$Y)){$Y="";$o=(in_array("now",adminer()->editFunctions($j))?"now":"current_timestamp");}if(preg_match("~date~",$j["type"])&&preg_match('~^CURRENT_DATE~i',$Y)){$Y="";$o=(in_array("now",adminer()->editFunctions($j))?"now":"current_date");}if($j["type"]=="uuid"&&$Y=="uuid()"){$Y="";$o="uuid";}if($Ia!==false)$Ia=($j["auto_increment"]||$o=="now"||$o=="uuid"?null:true);input($j,$Y,$o,$Ia,$qm,$Gf);if($Ia)$Ia=false;}}if(driver()->primary!=""&&!fields($R))echo"<tr>"."<th><input name='field_keys[]'".on('input','fieldChange').">"."<td class='function'>".html_select("field_funs[]",adminer()->editFunctions(["null"=>isset($_GET["select"])]))."<td><input name='field_vals[]'>";echo"</table>\n";}echo"<p>\n";if($Sc){echo"<input type='submit' value='".lang(24)."'>\n";if(!isset($_GET["select"])&&$Kb){$wc=($Um&&($i!=""||adminer()->error!="")?" disabled":"");echo"<input type='submit' name='insert' value='".($qm?lang(25):lang(26))."' title='Ctrl+Shift+Enter'$wc".($qm?on('click','ajaxForm',lang(27)):"").">\n";}}echo($qm?"<input type='submit' name='delete' value='".lang(28)."'".confirm().">\n":"");if(isset($_GET["select"]))hidden_fields(["check"=>(array)$_POST["check"],"clone"=>$_POST["clone"],"all"=>$_POST["all"]]);echo
input_hidden("referer",(isset($_POST["referer"])?$_POST["referer"]:$_SERVER["HTTP_REFERER"])),input_hidden("save",1),input_token(),"</form>\n";}function
repeat_pattern($_i,$w){return
str_repeat("$_i{0,65535}",$w/65535)."$_i{0,".($w%65535)."}";}function
shorten_utf8($Q,$w=80,$al="",array$Ai=[]){if(!preg_match("(^(".repeat_pattern("[\t\r\n -\x{10FFFF}]",$w).")($)?)u",$Q,$_))preg_match("(^(".repeat_pattern("[\t\r\n -~]",$w).")($)?)",$Q,$_);$w=strlen(isset($_[2])?$_[1]:preg_replace('~\n[^\n]*\z~',"\n",$_[1]));return
highlight_matches($Q,$Ai,$w).$al.(isset($_[2])?"":"<i>…</i>");}function
highlight_matches($Q,array$Ai,$w=null){if($w===null)$w=strlen($Q);$I="";$F=0;if($Ai&&@preg_match_all("((?|".implode("|",$Ai)."))su",$Q,$lg,PREG_OFFSET_CAPTURE)){foreach($lg[0]as$_){list($Cl,$Qk)=$_;if($Cl!=""&&$Qk<$w){$Zc=min($Qk+strlen($Cl),$w);$I
.=h(substr($Q,$F,$Qk-$F))."<mark>".h(substr($Q,$Qk,$Zc-$Qk))."</mark>";$F=$Zc;}}}return$I.h(substr($Q,$F,$w-$F));}function
icon($Me,$A,$Le,$Jl,$b=""){return"<button ".($A?"type='submit' name='$A'":"draggable='true' tabindex='-1'")." title='".h($Jl)."' class='icon icon-$Me".($A?"":" jsonly")."'$b><span>$Le</span></button>";}function
copy_icon(){$Nb=lang(29);return"<a href='' class='jsonly icon-copy' title='$Nb'><span>$Nb</span></a>";}if(isset($_GET["file"])){if($_SERVER["HTTP_IF_MODIFIED_SINCE"]){header("HTTP/1.1 304 Not Modified");exit;}header("Expires: ".gmdate("D, d M Y H:i:s",time()+365*24*60*60)." GMT");header("Last-Modified: ".gmdate("D, d M Y H:i:s")." GMT");header("Cache-Control: immutable");ini_set("zlib.output_compression",'1');if($_GET["file"]=="default.css"){header("Content-Type: text/css; charset=utf-8");echo
decompress_string(')c(GViDWPFloQuDeeQUO^DgIF+y?4O<cX<jDcJA*[iuQ/YeF96jOuG0x[iu&n>{/Lt(peel""twnUSV4BjfRQHIaBSj#}4}^YKK<$BQMFP!+g0;Oaei]~TuoHWgJWsnlo=Q<zp
uKaG7hs1<!+Oi==O^}->/9Ea]~3synPV<Bm<c_L,Wm<:hI3>D]aslZ$SmG>H4Jg&]_G3uM_JP:Uxi;FAxIn_^J<D92mCE[jOq`wQHqqX[abvndl6
BuYT?K{gCgwCMO.[Bh>G.8O8j4cIh5,JaCXgWkoIQ!Xe%"4xCJ:#SsY.cQ)wF)[oAV@<X0jd2+]KMoD[>B4-v8{,,5LHUM34%n.ryR|:FR{0:aICtMI@=)$E^(E*:+o^~E%/JJVY<6`t<36)7mKyhI2:4Q%)Fo6^*oXn"r:NoSCF7=8WtpI91EqD&q]%mr`%zJG0Us@Lmi0lzD?Jm_.!%96.
05-6$9gJ5ax@d2@W#%4dOJ)dKrIhH<fII!d{G[[I[ajMju&sY5,h-_prPbj1%#EWXF1Gq.K+lD:sy4U_,<r&5^8e0eNI+ZclG?lfYe9UG!7:$;LSenK}0zA}Hr"r6Hk&7{RDK%2"Lqg8d<iC84Z1HzadoTQIv^Nm637v.T[>ekSylqlA2,Sd0UOW[GOnj]?I(rr3D?<fp#f77<J++3-&%V.~ZnmNJH[y]`-^0uG@G4iId}ogQQE
<?w%giV}f@vlXb
MvCbX8f:=d3Ax]qKEp-m^PAQ60knO9)+,(K`(k_*pRZtYK2oEe>T<T19
8/KE0QRqMQ2Zi{y|s_*Z*3nf*SKkX~pV^ZNE&eF+E=*;AA"3>99[b}$CN/W3C*?dXP.!6E:7&
8DN`6p1]rtfE4<_
f(P[Ux2ry0nf<PY]XTU^Ll=8vSj8kmWn;8oo8dfJYdbKvrr6d%L0F6vmh%?=RDtJ>od.Kf_;-K&lem4.[s6-U8?_qZ!30>e
#,<5F60=.DmmVj*!6Y,vLqPc2443S*-I32v==XWfqK[TF2if,l72YBe~P:GUq|
X/rlx#"KguG#c7PC`orer$85!$5Tj8oa_"6XJgGlS7}9bUBF
:+9e"$IUt8G/YUY$<R%(D.F*RHQ:R>7?7T
:;`qB5t:65dN2oNk|;n3M^iUQN&@e-?9zZ?.b`%JIj8_J)
`cMhjz
][wofYiC
gdGrH?eQrkjyw-N|Be##pH#<Lc>6W5y#!tpHi439wyIApL)uX2<QNy,BPQ4}75%o0I.;0i;.J%(pu9KQ^{&h)*yu9S-q@n7`rr$s$qf78+R|D,B"/R"Sd})z=(Ed>Q,IpF&r#&g"P}1G<Cq&*"[f?fU85I0e::"@.fa;1W7q(QoXN">i)rx,jnB>]4-}`5EFEN4C2Z&IW"dxGF(]u[$EwudHf#X>!zsbDN31mN7/?E[{/U:1;Zw/e{YysExxYZM6eH,KIC1x72,.aQ"rHSs99nJ%d
Nf7^n6N:mxZXNKlGB4T*hRa*>nL-ZO^pl/$W=|^uQr`Pd"B;
5Ztg*$}E[pbUg5NY@=se`iV;,T0NVF7p,3`HFXRCH"j%tYQJFf~)h-uKw4BIUbI,&<}AFHP4ApY.r;;
0m?fQ4<mpL)wya|rpAEHX6"EK.xg.u:X]QZ:I>Q:_e*oVAtEIG8Tw]6#ura,4q,yjoUK{2x2Q<s8V!8YX_QZgJJVf!wdV]qWh?6^^48=msu1g(B%jO@Dv/krFZ<gQ(h$6BBa%/]=1Os^zfTZMn684",4rZmBm6f-)1Q!p%D6-azWWSqrT0PgSB90R<.2nK~x
@oln1hq7O+Aq%HS^!j31w6P.*!P1Fuez2Hg2F7[wTUAMI[!7daU^NVgGj,(*sud9I%PQ:?as)ZeRjm"7P!3F7)7cfrnHqB]TUQn&*~?yBd/f*H:J]~6,#9nu3646kl/VY2-F"pVVvb/4Lp@yY>^%1i#[
R#?q]:E,DDTcKxEsah{FO5ql6##D.^U
9lP7cB+#dtG9=_ce&gubW4L;gi_v{,[Bu/ze2=6C3f0v;.gnQ+=Cqy>Wu7aS3m`=/9eotIE"WigNR6W[xiMjqP#7g)xry3KMzUQILw~5o"/"fVz]8&i4~"H@}!v^cIlk>nf(j00GV!c%w0u3N[XQ
4FCk-&%,qxg03ekJnCA/fJ*AGxq_6O8@)];9={1=b&UTTX$uBrk%#QoM:r&huE`/FzQL%NbKRzbMiAQN1Ty)!IWWFXDRh#D$91F4
aj>R#u`<W4t1Gle.GCy3hYOE$`:H]m4pBN@#9c?>~nU
@7-Ts2bRIB}*[NjBCVhMH5h.+HLiA,7hUq{H!:=di6gt-W.qJ_sHC5xy5P%LOiv>bQJ<Z?HnK;:0#8c.~brLL`#,5i"u]n~o<#llm)#vxUI2%yZZJhA<;wp.UB3bs3?6)>2ZI%qQndQ
T]5gzW2-n?gm@"p)H<w^@Fw?@2[KO<H@NPr9x6J2WkpFe#_:`sS;
GXbLGn+r)`Eo4ey<#;J%XTCwn0,>=p[>U_a"J;kW/pDY/_x_#)w-v7s`C$?Nlw!-H=ZqKs
`:vt@c?@J.4:qc5ZZgXGjTRuV45fbr?[%$Hvf$MkWC>ULwvjWX1Z9?~XGV,[XDs?o?GgmHN0_X
L^]0=@$D;[IS8u/J_#n,0"_GG[WS3rWgE=3dmk`L<$?
THTnl7Rf#X9pU5%{6FM8t
I"gBZqYQyz!f`0z#-o%5vUX*dsG.A]a_0M%"K9)Qw#e
mHtqBU79kPRdi|e-EZp{H|_&7)/
N_I.m5%,Z0o/OGXvnRm#[x6ekMvnjMM3UUP!TBn1O![*hz>"Kr1]&D
W
Z5$v%dUWG=7$;-<ECt^3+%DW=XK:
1"K0qn_2.@)LiPG_n[^PVQqCWQ`==P0+jkvK@1KknKh.ZwoeA6
~eznxnCbm?Mwo.#,*,qM37xV/pIbYBwnSQXS>oWa5xkV+W
xb92pkfK,yb9[PvzK|@1rjy2R(.Y;"x"^5:&T*TqJDr%=@qh_:UzXhcD!0WGGXZ;yEhiFKUTJ*Kk8#wWEi"Mc@aVQY;h8#n~=O$i2A6b^-g0Z?)E$qWnlMSRpkmM(mVM`cp&LSsrxAssM"o(_.&{uj1Xcp2GCsT},D0p+JVt$a2<WI
fmg7|`7/[LodN6i,FG
Q_??cJuY,CbYEVVtJx:2vlAyr)N!P)bs2PMq/jUtW.SQ5z$axfc5c)RwY&R"IqTc+FbU55Jy>*y>j
qeskK>9ywq93J2i_3{+-9H6gB(dNv:C0"!b`d2,:^XdZ[jbQ(O%~EIXlv<xqlWr2DgXucm1h/pDKu_2]8c(m!>O;3g7EaWUfEM;VJGF~86X%DB>~Kmc16H]prlDLk?X##s*OJpy/^M2(Ft=+=]M~rEWLI/(Ed`d-,gNPb3UZ#r[_MiN@I0qisyAblwd1>p(*@od#I^OxQMysaxAt^Pw2;txV)Vh}oeAll&+33dRQBmh/vH(B@rt.Lo!(^Tct`z?^C~9Q&xn2/KRZ"rh+?]s,QS>XrDPIDS)Pp?5U!K1]qjZ_7tadl)(w-8F~->nbf>=;
T*5>HOv^S*De*8<5mnd9QO})f+}L(vmCc7r2=r[wa[~;NWpr<ZYgB"O[n_H!b<Fx_N6Y^nT
1D++zt@cqt%Fpi8ok7zmFDkhpZGATQv]O##sDJ>P|&)lX6(1p5iU]AbU25gPwQ9hCX$xu7sVPdrG5@|CG*]*d7fsUy|tXV3Z<o_QFu#l=vfIBEIl,MWlNkGc%kS1NI$!>tP`r)/jwQJ0Mmz+t$uy#lFKoS>fV88!HKxp+=qR<(6ZyH>m|pRmAw,a&Z"aE6pVz/fW0DEr0qr$$sEB1i_k15[L9S>/iAS]NV-74b>Xd+.gv>>0qF6Yx6[g2_A9b;fX5Hm,Jojgkw0"rWp9iC`l<1h+z
QY"cvdCodF)?W,7v|ce>a,9:1y&E*f*$SqJE&Pm?nZQ%D#xo8SXyNj#ke]eN}tE3|AyB9K-+DA><h1(jZps!qH-wO+@ABI?jd/*<J_B,@<HcsUx56fADck+,(Ft.`h
0J1^GL;Yws*)pU`J
Y^N&##tKUjZ9}WYO~q-a*4=misg7^qV_sdlZ{,I_Kj]urbQktoM^6`BH@LttF!>Rtl)FqHveX!0T^[#A7nsg58]a:;>Iiiu+{[OQG5z9Wy_-{!3jE4(.Jl"yh/N>6bi1`xO0dK00KndG4-+IOC9-i
MtAK{J_F]^-[_K5f}*#W8s">W:?;y3u8+SZ65SeUq:K8>5EuOf6,LB,AZ/TF.7wF%E8refF-oEV/x]Uu%,[9MaYdbpKG_;BeQUW?Gd4Z:Qljb*A00N`(zi:9#0M/0sj2rAKk0W*/I$q7+RSe{:"yrN0S8:{YiJ!5KuSIqBcB(_f$YnJAoqCJHy@s#%m(6UjP3oO;K$?WZN;.eN@"suLeyu7Om:3I>rG/!Bvka;56`hT*ktV*xWXZ<H$eqt$j`ovPRn,.pNza>1#/Du5#nhVUr2h8dG-TUlGF(7[Y/TuNOA,^g4edCldg.MkqwVfB%]WD~e#+h#rwG"md(2yx<,+rk*TmtNIjfE8Lu)oyywJ.BR(b#Xdc?gTHmG":|eN@RD+AX]HhoQ"q[n#vLpg?jy>`s<Wcl.d3>PALYJ[tSZXhc?|?N=S^J0^RlZf8K:f?mFSc"n0lm`w>DN@;:rG0=["rzTT(Opk?6O}HNEYcgTP@hR=>TsK;<f]Te*nCqKRpTo2VpIOSI!+6W>k)7$5v%:#vXS^=M(qJYFR+j82YKu5YaZI*{Xz1IB^:M@=IHv
yl#HhmP|9;sbiw[b+z&^Jcx!C"(|$PL:y5eIHy(GVXQjsRN+z"WT;ln$,`qmvT
G"r@)>o7}#E');}elseif($_GET["file"]=="dark.css"){header("Content-Type: text/css; charset=utf-8");echo
decompress_string('#OsbOb3V?!K0U*,j#-4P2Bz+35Y(O]|GIGFDsyf"RV_CWG&(<hG7poe1|](vZ=6gKb*-e*bfu`XNvNZUFTxP<kqOjr%%43Ge]*BE&fsS#$XGQs=jy?$Jqw)[=$pZs!#`BwhTS`Hx]c/
gWB0SBBXi)^FyF(MQLF,

CntAU.ADCkT^/<4hx@Sg^
Q:{DP1JO0$3OTgwkiNq>)k;xr&Qh*bS(@Bze[?PjZu!*h&UmI7<lxWc9)SaQvxR#;%$<pQAd+6,HWq@]vu3^lY1Y-Ns9y3L5H!=QP`I(rW5Hmx2spr4^XPbOa]@XKH,y^@Lq?=.-z7}qzeIF=B7yM-[7f*y?wDLK<WkFEA"t,#vW6>r<#Kf"]LY,kcXWxcX43
Ass`W9ARbvKD)]-@s[:$!rwYav_$?oR*(xrD_R;EA_gOpnVg]m(S7@|g#&qK8`wv8>Ve+uJAe<BCTZ=x251_N$KrVP!Q@9e&?&z={f4CNVgErN_i?URd=Xht|Qr-%P%uCSWYu<D86`]A3;1;d$x"Gm))J17Q
ZpWmu{G[:S:^$855HJcKZKE;S1-dlyr~:<jt
vN|yIqN`"?)$N>~l|SM3|;g7*iHMqkDXK,u=-Hto:2;IM[pN!44bS5#B},0<$3}je*,c@B7eav8x71@N{#iT(Z;#k)kUdlPj<1JMoyDm5@QZU5N:f5nPG96r~P]]M=:)mv=gMBhrpK&S2geLF@mf&uke2lkXlf8RiG~[JJkKov&yU$W
^-NPh_0Dd/,;3Lh5Xqqi+oH&|*hdQ%wk_U3(QJAG!:|Lxc<M4!tXBPGbzHyeN$$4U![h!BOH|/uZL0S@0?`M=qbV;Bk,}@3+n@Eq"FY;GKX`tx."s9E7uY,[6Rh;.v
(<8kBLH"Ke-/4^wv
dI2k`b#;@i+L}<oMML3kc
T*|N]?c(A]J!zj7Z6v?+[v"xR^qVr&HXOk_>=2=n10?w,o5J{Y;tk.Fnt^[!s$xmrAHN.V+S6?wVou8,Nt:OJ3#T6');}elseif($_GET["file"]=="functions.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string('.`KbOf{ZE1pK,o>-X]@k)$0L%iC"=R=Cn,_I(T,TOWm/15^<RWM%w"/K#t8pN!DGuXVym#Ad93,vty{UhAZa!G{,FM/-h`!]|b.]HUN3KF`WFLJ](Vws]k|G;f:ri
qw:a`?B_AqM
U*S_&?gH1:J`O<fAL?It1UF57]
6w#(v}E!c9F"59aJfLN
sX#Jw7&=
oe
G[KYvIZ}Pf@o=_"-xkQ|Uobyy;M*,
+oMyv!KSQhl;67=WyTYUQ}_NM1pD3x"
]/pjWEiohMD~[F_a^oM/*Ke*qUnf
t%kdn67o{#xBnkEj2YDWcIJG%UNiI;"e#CZF2qFq0$Q3e0AC5sQ:DY>ws
UP$n^5SK1Hn3K:T[1[`]JPZq.0He;-8.quj/8=!<Ri,@[1C#!5le.x`V#UgYTTVHj"Fl:#?K=pZS3InUE,zVOuZDX.|uZV:Ansz]G[7>bq7$Tr
L4!+<2biPW
S?KiAGcUABOm+)ab}j60>rN
|ldqtQ(JHq;j`e5@0bIn]nmeqAT^~A5:s8W1eBFU^HuW:eZk*gLx4=.<m6%*EBQ;N;JydXKWGK{Bao"V9KwxQMrJmw/uE_GXkjgcD7|Bz$![Q6.18-}1#Vy^ie|RPH,DRKVcYtt(|_D/g!G(Q%o"W^L<nOt[pe@y&FP5Sd9+VT@<`$d]Snj
v4}q+%M%BqQr4X~7Q%TRmYNohL7@Xg!TdfVWDf<x;&>vhX&%i)3cNZs(d,}!{_hgC^6/WQ)B6O6*(`,Ax8w22f|Yb(tB};K/nk@sGtxU?*uNhOP/YHWtRUWd|Q3Z}bhrWc^#=54Y@kGFS
sMZ@e$If8U^F@3hA4WaX$Fem&w7#jD~MbXfE6DaZy4cV
`]#r_YGgtyM/!ecgs|/B!:T"%7fWe.yMnW72Rh[%rC"RJQe~P//
LJ8.#6wpwfAO7rv0x0,uPK?K^[)?<86C;evKP7BbJq/hBGe6C$?1%$A"pv4<R.=IK?n_%QF|B0a`QyxKij@ROy.)xgm4DnSL;p1rs;7v:<j
:R&6,m
N1(m<q[b;#
VP0X@`y[UY*"Z}$!:1"YS-ZU9y&riZ+Sc^K)#{gzEUD"fo_Nq*]p]{n.>61,Us[FW6-wPya3$D52-TW)]}S#lUvfgpmrl&]HT8Oj;R5ME>-eBTD_lo1>@!OIwjF%(dX#TKHVF;PNuZBcp]IG?!I~>Di7
x2ZS9?cRKd^
kB5TGUC!Dnal3u2Y<Z7-B/-"-fY1DbVJwc/3j"rP,8[v{HBMaSrdN8i$M"]aCiLObu*C{rThCEwK4cOmkr;)s.{gip(E>yZ`wM"Layp6)cM]<Qj<V8Ht;xWd;JC6BT9^~ni?k$%#m[Z!R5J(K]o[pB?nCbCoD?6hr>"t}[aj}U"E5Mi%~W/T68Gaq+exVe(f<SM=]a&Zu2>+9qB]8eWUh^J@h-D5SBBIrTU-yeXhu,b84?D[7&D:QtB_E
c65Ksh2JJ2}L$K+#9Vzcvts`:vNKks
:D<(Cs:b46w9J]OA+,ctC-Q)9It<_^20k]YP8g3hN#+h%CREi+wLiK#SBhKvEU<__x4fFH=_sRLbjq)wsZa/&8#fWbTUH*/,&Za((`lK7`O|]ss4eGk*8F4Bs<(NfXL}.#q%(R=1H85Hd1a>({vJ/;[:bsr;4f$1TLwG3+aDH[gO0>u*2VTzSaLCi/tNKa!<KWK]jjp(8+>XS%Rhd{q2q$n`S8-3!KS%k}U=ucx6W9D#)5gRnf$9gP9/!A_0ETvOt+PZQQ.-e.%WC%QmF3f+:u;"uN,kt
"R24GA@fU$SzUcU!Im7mg<^t*q$ot$)Z55pe>Ou*SqH_MDA",+/LsCqylr>.9$Za$a5AK3QS=tA>(#c<>k$$?L]2Jm/(;+hUOI554-WEJ]-FY_1yhaTG0eJ%s0"+`R9uvL%Hd0Jiv1t<o
Pdurh@jR,j=KXS0)^f2*CpqhbOjZ3hqGF~!}d2qa@6r&wl3"Dpsca1iATYy:utA_T"k!gzFZLjmldoA}cNKy,ps5=71Xd`81y(3)+q(*qu-g`yB>bGlJi;lIfLiwEyc"KqupK/2RS?J_G(
gMnS
MOF$cJJ<_Le2ZBf{DeOG&sm-C5qlH^&f?OxOurD~w]]SIu=y;C^_UF0T%tAjCig7L{WQZtUF[Tg@=/H<L8,N;FB,9G%PP0]4IX4=;[!2o7;-vU:kKCj{x"`)%*2N@DAa*]Oz8C(0U=,BT"M!rf]!ODl?^nJ`PI(v/jv.sYJ0076icHqJHH!)_h;79:TbgG0nT-OwHc?itNe|T>AGSEpK`.Pm-#Su=K$(<BQPKpsCQ/"]FKW6uYLF>t]9OWauAV@`EEOJ<)M[q_IJ"_Q~hf>^CcTGN[4L9[7SFm0C
TfAeK?Je8m=*1v>vi]c@;tSA]C(5sw1=~^wRjg;
]v`,Fc+CJNq(v6x0D%vHR`dZb"Sr=:f_[+~7PRb-C6i=w14/-o#Q,w@$!6ZZ4?QWGNeIT.h6&*D1&VIx=xH`l5>qvr`n3u_/.O)W;OJeP=N_";=0UI8dl%]S_C4*-cKtr+#b&d<*
5M^X&H+`oFHtjjKn;sv47?H1cRYyG~oyv(C&`wy3cWj:xeg}Tvtc^r(udwTT:7$,X.I3O&:26d7XHjyMYN5b=O""v:SDS&l{8$-PD!.>IG=Z>Z
qRn"_%O_72Kne6O6=NJXO5(R.wC"hn$M#N/aUEzIg$wkVag]Q[RfS2p&V-}=8QO$]
*dM-5eCLs8R1s$I7:q*
_MrO`76[)KPa*FG*v.8`K
}t
wUiu@P%G$?@f^$<!]klvrFK3>x2G9s@;%8G#MT-:9q/6bc,y<}Iyn3_;j:!wJo(~U1rV0L_X#A.^WQUb0u#w:37~!U>D8&2`h{Sb4oTkS(=X2e/{Uw7dg]%Ch8,05w#_/fnAYEeG$&PU:drU

uE`0sLqLY+T^[A%<HWgTHrpo,~tv11-1<dseM`Au^!/)1Z,wlx/H(]vN>ER]p].-Vsq-h=&;4`G$fTUb*MFkcj[=>oQn__-=wm3_wzArI:_y:XCo!TPt]?DMqLSc@92{2Z^.a84Z*p`r,~"dY1UG3-XN$@^U$+W+kWeO?9L{,n8HmmA>D1.*:..-ecZ!Dk1X[rFcd:YZXv[>I{x43kgAW/tHqYTvc~R7D-754)xBS5^pG!D_rNDVDA9=TbHN.I2Mus6x!t4K>[ZTSsv#p:6>3Dj"`I2d$G711xopZ~?a,v[27!fUUcXpl9QRiUt%7].G<~all
/&/rq8TV?r.iU`[%n
]vhrxD_?vkN=QTQ09&E49LY]MMN6-Po1*7#qk8<}ok]oUp57H1Gdz"@7%?aGluB2=Z!-eOH:t02@iEO&2y+w=>"%$i3Ccd&Gk:p(=_Zfwcb^F"xdA!RTRE@=;306-O#I>zbx0h>%pYVU5Y9guH-/-M+q2`hg!S2YJTrX;1.6];8{>R;@.7MEb_NSG=tcy#1$=4_`P1?fV~[,GSR
vlYJBV3B*qB%MCDHrjbk1GfF</)f4Ge!.mB&
kpZ)x"1C
W:1"YSYp"?k9[uS&?"NV3ZkiqoYtk|#d-3GD3iVxN!jRCf(tZnT%Sb2(6J3DG~E5L6er:35(o6Y-
<Vx^8xI>H$?3@2FDXYP6^i!:_SNEXK[xzQ.JUj}M@9-<w2Az!MbyVmba}qBawd>G)NXoN75c(o
oh9*RnCDPZRA>tahz)SJ(mz&y:w>urz(bgJ(gKO0?2V=u%[k4~3WrQb=>V1DVdVk`YF>QLc-]t.J=:;=uw>G8uk@Q1O+f9IiEObuqJ@.]l,Ld(n$hB6ziNJ1J#@+TlwN%_4COFbl)J)#`=r2l[WfqHUK6!e42h-VQ99p)*QaJ*P[m7tJGBIjr@)qLQN&5Ty*b"uFAb8ETe-O@C06[?r<!^x|?.l7VI^qhEn
eponyJ]+4+L*L{pwB>/}QP_&Q*p)Ly)r.8cOlZ8!?NLht~/}]JZm*-nIBDqtCj*6;-6Vn<B[k__`!l2{O*SH,z=wVJn$Btn=#wsK@lcN0tDBh$&;Kh4o[,Y~khX#c&q6wWH"kAqC
BHjhfNDLm`{E3YAb~2c/EgStgi?c@coH-+$"-
t25<SLrEo/8_D.p,yp+/^,Qs.G,TL#<dS]JPD:2pPWS!O:=Fsg{lAjA_QJM+2W)#(](;KoYJGq3NOU9>VgZJpg$0WSDX0"T*nS[P5w0&O"X%ES)nb*bEgs6:K>=$}IcK4K)LN$DgJl.;ial%R!A+|q1j[W0/LJ19j=;BmyimQ8EH#AE`<c])
J`cX4Bma=XkAhx+?&%`i5>SI,s"cuL=0-!l0D;Jn6UaK=3bpAyWfMi^0Uw15-sF}W[Q3M^w:(67X+cHIvzg:J
*%]hqpr~p74bS)_FKce`7"9gh
XVhl[Ay3PR=vq-4>`zl%B"=Q=ok)Q)
Ly?pfjZ
EMbN|M0Ky%k:qXtRMXgf3ULVO@rYTqDJg;%f.+/BmkRIA@O)ex"Oi<Fwd?SEAHwo|AZ9-mm]]O)<H`~ZkT8Q%#TfUd)<KqBCo!uSVu[T(7sP{Rv%dt;rlOa1]<s./j@JY2?,?iw&buH<"vOUi_0M*++r=xW40*r+?&8f
g$r3?91C3wgrQ/No_*UsD=#hnr&8rS>$1|=qY1G#>1..GyPZ!;RiCbb)*oJ^EmaV)G_)
}AM?_,,w/;=tYa+%G9:()=_M)ZXu{5LF5Qt)=!yL1+?&5et,)&?_C?ektwnAWxEdAlHAv8^K^K|Mwr,4=W|xd0[]A&|EYeDN/kh)hK"u."(n-;a1J#]R&N}umep@&1pl:WS2aV;#/j,D&[TtRwDN^0#/.[?;rp-jR*|b">t_ADgOQ4ZtVO9AZR2iUXm!@=KXbu}Sci;.EefV>Jz.^h&t_l[j7YW0rhFxd
_#lR}y&qr.Y`
E46<6d,``8<TnBWJt98P:~ZFJ/I]E
e}TUAe7j#1F&69@}E-Yr<^hHT$r7pt
c3%+eyI7r0lW2=*k%Da1TGVyag;]>M0Gq=pxgDtF+AjM}PV/OCRk!Gz+/gl@vJnr[^5S)U+$I>A-LgzO
VzD,rj0P,F1FpoS|[BAkGg;Z"@S{0st@LzwDWb%VJXnS/2wxl`v*h<d4s@l37tvM`gC-[98k9j0Jfl.&
ry.FUh
g?`w89s02g!nQ8@B>M4wt~avGdY"iRq,GJMP"?/abJL4q1J?1}h>sw!*!le[d8yXPsEVHSS9MJ@ECvG_"xjHRAiDi^dq/AV$FQX+=.c,T%Nw8}-jK"Dad!.`M2V,!P4;mL_eN]49wp7Mb)R|j%bTW!k:7sx"_^3Yxo=;)Esf6Sg
IBXPD|T43)s|`M`
u@A/pGf#`!8Yb~t*A5[`jz=K@po/nx&/VTJXtzG%jHV++/r*S]_~J
eBdlaGkZR*;(KI/ND?2`Y{8]foF|vil.peHFRs`l:h3;fGv3C=K/OFskxyXr+ZTfx:n1sO2,tvrmP$,muy%+,H?&%U63Tr5%_u:SR<*e$[4k-oiz8.tCDoa4d#ty(+GzS:L&Vu?I]h69RQ@/=I]Hqd,sK"Jk5&9|T&K"26M-@D[FhzSz,u-)B,YBXXvknNgqipp,@qJrk/&cx#6e*35)a4xJZZ(*8SPuQdmFjl
!rAfC,u/HR3.If^+,:Qyt[rip:ZVTQXRh_mO-$*;"7kkVEHbrx
y&c/R6*(*]-86lU{p<=2MD3@j;S5bNk<mRNJ
b8E!D)eY?nTUYc
yBRmv>.0Gi>]/X+=y^w6Ij88`idp;TuEZ>Gedi-al?Y
t}Du7}a[esmx6i+COVJZVRccYvTvf7*|D[4&(gG)%+]tV~y6vJu)9`h2<5sXQW_r7l[;D>T@EF^wnm8SU[X2j[uBnR8mszZzX|$C0;CjD0c*lu`jHeYKZ|F9XHU9$(a=;i2gy]J:DbEm@.GAu0>,cm.b.cU@6j4w:TEt#Y>Eo)r}q]WX?];B"+XQWH<F/+fCm~_ZP|Q=k|bBG4&Qd5+H;+bohtZ3/bu_
pakW6wn
~Ck!MlUpHY%2Wid8W^)p-b7,+bTN/C3ynpo7*d
P<I|ND"ENIa`"LrZ)6c)[r`w<}*jAVLSrUjP"DMJpuvpjmGR?IgWA;gmq*0lcd5`1a?1J|vxN?$%:n!:]oecx/Bw
iSY]kleh?-vD8ZY8:yY8%EjaW51]_7"Pf7?6%:Vd1_}])Qpc_%j,2L<D5@hX@=6Z9s.Z4-xr#t
rW5jMfj)JONT/A6L""o{#1;zg6cg">"Q+O8[N3/okIZ8<*-2o]w~xk3xA&oUJcP6v$t&aSy<W?U$2:
fIW&o0d;;mWs*Qp1:2b!NdQN)M9v9=-slx/BUgSfZm-`J*z?>^mGwSH^eC=^u5u1RUcDM?>&[hoUZjPNB
A^St:/N;`>&^aBE:I%|L
3iL1wAbpfRwHRefVr0y/_4y^x<p69il?$zY.kEH1r4-jY_@Q6c,k<jX&&nWjYD%`,8L>ZX]JO:E{"$&}cs^~OCNLrOw7g,5N6"e[yzl2%-)u#S-l^Ca|f_%...]eE_f(8AaHa@((U8ekDP:LVR(bdIoes^<a[[]}ZUEDy,[_V[I}GM.+"+Ze%<2k:
89X9bZRn"oP[-KJuN
@W="u3t2Ec>W`^3cd|Rm.&>uGGq}h~wK>j>1YNKWI~N6%^r}Ya39<Nf+Ec[s-v:rwp]`Dd]1QlxMIfCh]6KPmU,3;B?|PD&Pi$2#MKV2XJPRD^S,XGBF*|o=*Om5U,*?s?RZby?[Jk&SwOP1Fu^_maN0]/h(]h3"*)!W+wI>Fy0PN.b8!wB|sUni71-,;-#vi^Y3QN@Ou*#/Y7ePQ(%e!}j<W5;dFJ-2qFKV=g9^phX!ZD5
9Kc;a7P%QVE,FTNEa5+!V?/je4m>09</aUdzI0)X%J?UpMA}7o/VR$/}`<
vQPh_tIppyw$y"avR4aKE7;(uP,dF_.[?;Mop*Me/dnPfk~fckQ,*I*&{Ee2;ZaIqIb0j/A2sG;<5L&/Qk_E
]=gI<^33d`93&=+P31AS_L_/rBE-vaT1/_.|!+4/!ecL;%L%G@i4NPgnFhkIGw@@&qe:cvS9rE-vcoxdY::[1K6YCDTG.{){"f9b!TtmGu6"qdPg4z"+wcGk9?L;6K:$1H#~&2p/d+w3g=DQe/=pg8d;)Q,"8gaQxuDF&M]y@;)K?bXltVNj_{yn6M[;RT:l(%nhNUQ/y
@_hJ8R7)
vk,+7-P_13#+h[(IYRlq#UXl<&wMXM[r%LqWO${i+ti:UYm8.D^
*_l?{Mq2}.|fW0yXdb`TnA$S!:lD;i7!G[ux:SgP5y!XA;;M8s?BHg-T2?xY^,"h*AKlnC;wfKh$
Urm$
@nVC|j%T?f-DrQfl?(bU$nvRf4j-lo7@c&^jWNw6vv/Gb+;([dN
Fl7#d_zivB2m;1!p51R,0mgPJN?=V^e-?Aod@V*8S(mgG
z=laA"1LuDFw_Kwl;FB:)lsWgh$^89]rz?SVD!}rxO;etY"`;.WJg:SDu;e&EQqTK/!iDj4j51Pow":-2+)a6:B.6E.$4>xk:_TnjFrUFEvU%N"0QZAMR2nn+VaLp<P)N/4G7cyM&trSH*_P&fg[4#dPtu$9hs``bw5w/dfIKqAlfHo4e"Du
OG#
DWyiF*v7pn/sDS%l]o"3Us)W%sA:%2QRP$Rw@@295Z-A<)]MV%=)[l-v;~(eJ<MGy-O0<N"L=JbN!*D!=rf:MMX)>5k+0cetuRrv@cQ1RMa]Rp4Fo9Ku7Voq<&vrVKZ.ZZ+Ur_5iB{2X.9&`6FkLNf<r8*^(H8e6-Gqh:,8hSfR=;q&CpM)t_T@P.vZ.E4:6S:t;n&ep2B*-.ZnVPlp
A]mtI)_K^dAY`v<db6M0md^~+/pyb"yFn"H+((W5]]mM_pH`4`"h>:-bVF-7g(q!lzevI!b++.%hyHM_stYJ2|M=]_9ZP]NckE6X.h4^$rlQu)^l@s/G
t$B1(8-V%j<AO8@OVNF$n=(<9=7u*g`^_#NMO`_3662BsuQ,#/w(/1DL/,<INp5M8w<Rr98hCTmwe;Hk$0%VBT9bUM9x75
-{Rz-_+7>T0h.mZgjuuu
HjL`S?mwc]S!4,dh`PA?8,eI3EH8bl)R-BddMF5tQUXG?oUOsYRWQ0~Dp?k[sRuod@,MWITH|#2dm#K$(_zk/mLI1lL]tWcKJ,h/]Ur5AMU_c]/<%j[yesI;JT=l(gtiejW,Cp;e8SOh``u"AopkEvAuH2CG[L3!zwMf9,{gXW4pK3.k6FnnPYLRC[304u3sJ-&]`C6$@XQn8U&/y`=m
a&k>%Nr+@1#y4Goga<*(4CYg%N)(a+YKf>&{YvW{J?M#(8U
@4GqS=r&d4,NDP;N(Tv:Qosj67Jt1
/3GtfFru4AZuo0^Zi4lUi]"41kR47)Cm#K3m,|uY2OaxAwOFJ#(mf2QWbh)jh//bk:e[?3eGYosa^pggHrg9*37UDZkjqtYBPG_KVr)9[`dFiDm:Q@@vo}!6
*YJ^!bRg?urq}BWTE>Ou&ksqWdPCUG*3jAIohfr4>73P<J8leqQRn+88pQuZJAx3,GV--fQYF]#B.fD.s"7D-SqC/D(JqE8wD(<Q?[ryMfw1edY+-d#V0$,v7O$TeuM4^Q83T0R]GKx`}LjKTi@G$J%kpnl
mi)N8P<qR@@91?)fqYXid[j7h_<0y*S:G"g],,C?F/2R4S-^pa"HYI%aohq#BuFgJ0C#@_Pg<=y@OaE]Z^R#XyT6;<xWJmOR>6Vw~M9mznm7<D6-Qh*3],#-=WD,NP@jwn
Aw:V,
rBrmj(Y#+jRI2Os[XBSK,%^QbJ3{lD6eX?bGn#vmOIrWP_bqfv&NsMcbk`R"612/@5c`&IFAhQPxiv*B&j2%B8pj(7`6Qw_AeRR8DFkpb>Fv;ykB9xkU9%%TOEBduikX?L-y28akB3r>2/$^o%*t+$I,9U$pA5Ffn8C$Uk&(.m0R5$k+P<R_=~"Tn26q/~kwggk;1)
TmNEl*V@Ww~#GUn0n^qA!_36DPUt:p@EnqhyBEguhBiyvS.SJqA6]$?K^YE
qP?,#d08Hg0/gMWFv=)RD/jMz=e!1>dWQ%|)w.,y-@`d)87kUE3@{q*-:3bbV7z-"a?U+$tv3W
=8MORaImViX6#rsBFD;yF`,_4&(.Bn,X10(rV?Ti;;$AE(P
bbb)9LL{xlIgT2"l29d[3+7=b!8$gC<FFXS7n.Y!?&7T4Vv"r9u-0*#/6=M|.t`1+l#R&^bgN!^cXCM0?9;Q&N>mU8<QLgv8JPughJu72$3JZXVD:4q<hWCTe5ss77iS#9(iHX<T%;9$adkliCqX`g"^fg2#ay&AP1o}U8wkBY3y@{+pv?:@:$wpl>*bTd+zs(f[KV9XjKIlwi<Yf#[.HPGTJ@w@q4(/918BRdXOiF(x;Eh#Yjk.N8<FTj;W^kKZ&qpf7Ub|yq6#N$ROmt;P]+$WSRBlAZb2O(]
(13Q/:&JTShlUcG7r.F+T/@2_p)B(),mN_qPi/jmEK*Bv|TT?JUAc6u.WAB"$sI7rUTc+S&>*&*B2hruF[JK$T[6,%Rh!nd*xay7@F3lTW&udA#t%P=]D%^s*}!mQAUbw.mp7V)Oh+0=^+3a/XJeJ90Ge&1nm3&Mea1eZv<,VkK!viP/>An7k.hi&d)!w.h;C
U(RHf3x9B6!H)F<P>XpYQYfjl;dQb,4iVMSi&=ScO-Ez!#G&X1KI
cTr1d3(+zH(R!i7M/&gl"6NenV>nl(15?Z;[O1Uwh[;PD?QNhyIlR<%T*^e_j"H2|@A_"
b/@PU8Ud[Y3#`^*9"fxn+.)(&W)XhQ@[olSA@TeSm;j3CIYe&,jO!H@TPi_fqYA7)XqlTU4"4I?"&;`v{d^gzmFAI$eag8D6Pd9(7]Tn`-6)>2ZV<JPU(J,=cq[5:v5t)lYT;9s.m;rBtlWh^8.320qW@=r.Dy5cuY$$6^b.GbZg$8tM+pS2ZwM"n
Nlsi1+_(j/uK7I-f2Kp&wITWT"09e6C9ZPIm-g1@2LA:eW6kvIlH~Xej03f"74c]3FoP}&M61P<H4jKGCu
N2
8x"*z:R#K`tC,:Iqx`AEg%H
}/.eY.fz%e+SlQ>/^9fJi77Y{SE"UDCWr/t$|mdu]UOr:QPWb
3w.d$V%sAyd7jxc)o9`mU6r0>X
sLlVl8O2+jmnwemb*;I)3K-?]Y3Z5l*=mj*
p!V}:L2O7t%A-Fl.uJY;ni9r
17&<qwAv0J.Q]6~;WhZ5j)_qpdj1Qk*WyrsJ!b0=Ny5#T>)"/o&d$:e!G^u.ZA7dhv%-ADLi-R5eJX
P!PhOUdu3B<V-&RNYv=ORKr^3{Ny=`fQ
4M"]s0S:p04?jZ,q>@g#gX
jB-(wDi}>wC#f$
hx5>GW24a>Y8gkid8cKT|1mlNnXoehK&uF;d7%{fh(pgrmWj=Ndl,KSu*;^M9S)2(sA%CI;("9IVD"^BPE@7jH=N^+Y(q<
aP`|VR6(3WaBgFsH&<_LT9o?%E>)Db5O*xgcfgME"^pP&uQK.O#c$Yo5dsC!QLm;nlq,T
eC
}AgPtJx9#;bmh;1%MOKrPw}Vz]QZIw94knL*"PRVGMn]tW+
@fXD}$Y[1M}WMnYj.e&tR"S:7
PSOsy&:X66ET?RjTIRyr)gw"+Udc{9HZm!w"&X5nxkuZ.Lt^_EpF$oCDiJ{:mE9s!p&R]j:ukDRS`GFZssEDxgx1
?d#;CYs,#knnP(08BrT|qF_)gVyuQh"tbdjWUcwvgWWl0-mD;8${r@1%D}/]S;H[
2FwO6_s=E--QO4"W$*jAQlvuBT(a[M1dE)SPL0P4e.)3B!h*(h_L&D.`FVCDa7,/|MgmVT[AlLi@3SIt(%&c;WRCB
Q5"ROcEd:V3jn$6?0L4wD&=;w(Z>jo7M0ytlL*K[_v#4MZvkLLK4p)f^xYUym+LyFok7+.<`B1]u)-E/UKUH]#hNAYiL"Q,esET
@n;qN.r[$:XJ5+_eBK)"%f+kz9&]ij&a"+/
iaaamkiVY7*Pfb?Z%<_UQEYG:U9bSAo]j
XH(VFAz8nF_p0hOhbc*li`R<6BX%_K1A0k4+fv@/5#{(K[S8(<:).H|(]$37laMR`jp#2qH"eK1i0r96LP|wygu>i]M":d?
$MGP}pjqtIe_O>DP)h
+;83<,ypEIFDmn5J`%+Iby5TGb`ZKP
4M:1d4PilhVWa1PuyZ,(K]p98Vb(<TlT_N[a_i"%P1on%dA"*NjT_<8O&4kN(A7S8k,"xM-iANg3d=,m6jwbEDHdeqk19T8xNjeSzZb<A-@R)ci#EqP:r%R9Zs2W2BsL:LEw<7_R|
(W
)K7N="O,WHXw"G=W2"Y4tg.)jny$"2l)$2vlti@UYUr^7&MY?8F`F>R.)7V}4;FRR8.q^~aCsVxRg2"i4XZ[;%+/cXXJ;eH8Sxfxz&1F$Xth"/l
$O6473dwuF6>r:Jv=pA{Hz%tDbWX?#:rQ[Br7OV33|.+[>ghp{(,ycdw6v!Tq$isB0s*F3P119m+w.73vG/-rF,h:t>7lvf9"7kWd+D+JyrE<

`MAM6&VTLV#?>B?m2ILS$]BtB&g^~.,q9FK5G9!f)%@h0vL,7WVWdN~U:y.;P/a?[;riY_s?"B~vX]g!-Db*+uwLg]Jo(cLEfL{Jyc$a#1jG%ZP9/0x2k]TtVtJo,E4(Uv-Dn[W<.^Wi3Xh#&a^MudzX-8WMVa{tQH<t6VSquG0Vnw0@G@dNj<;EbdSjKKI*O)+kr1J
wu~53C.Q"Xj]ff*3zc!T!<$+~B!W=MZ_&;"Mgj;2@EzmNq}VzX-&qk2kPw"nrP`LInha
H54{rGEcfe,lGQe"obG@1~$fuc5@X84xbkx**VP[&05/GN]g6kVNxRqYR2^{@@.;vUF;C-Cc7e%$Cu/06bOf1|&denB<b@E_0`q|tE;|)c.vjh=dV~tmCOXgff=.u+^SDauS/6FZdIr|.nNd-<wW$12,
K.,rl7^?HrOWJn0G2_Y57:xxR4IT2d$a-4;G`wQ%5/_P3MSyMN2uTfh8DL5"f8;!N"N(Kf_53odj*qm*j_Ho9e%Z`H])k:A9!]["J1VnF[m,id:S)(aG.$7V&Ywq"Ci)Oo6wD.nOBK|N!A0JaP}[4g5ol0I8<4O]#nH&%vz_yJ7P1k[5x6uK*WHH*BW2V[O05PRQVOt;)c&b9K=xx3X$iE|F;9bsbhw9(6an%n0o".2rz^>$Kq[r(4z*?]~k}wa#"%bCeWrl7,9qRC|6Jw1=j!?94i32%q}J
.l1yv(sCUXb^->[GbpMqq+93?H".K&![.PQ9elQDQLm:=4doIQal`UHN_XMat+E2eo6(G9O6gHa!iD?pG!buPcK]/M*VqR=OKJ:f,g9>kpMb"%ufov(cmBEkOG`4bn`#t/sCQ./$42F9T"NuO:,t$EmCM)_9FR/$K3eS"aQiJOjIBhO`4n?;[qD4eF/MK`M138LB-dCr)"Z_YgILCdYD].eive7A^<A$ID@9fc:%A)ca^d"06-RcIDCw^8vvwjmXmiU@PIP5lx9~($L=8k,rXc]EOC+H):58BEP8jc7UNZ"gUpMs`k,"A5c{)clu6z2p@+"X+!C]2{
#Fk1=mMqhrIgtb@J64HemYlkFg:j+1!9=b8TCso_PA^!OuQkO_/EO$b-!NGb_23G1Xi06k`HfZgdk#08*ZkW3XkpVn
pY/0:?Xvioy_P{N2vH^H"G1fjkZEX[L@2->1tKw@B8[
O(y@TTouVK>1BF3QCe/HtYUcU9jRB&e]47,c6gJHp%0(kT64=sm|ui%>oW*?],5>CZn=f
Fl&g$Ul{%rtDr,0d#r1$L/j}/R2xiz!yty.2/q`pVzmnsQ:rqQ${NzXaE~LK_(P)lQD3NhO*9e)7[~sijiWn#+Wm=h]U<%-j)*60GlK`0n7h/}60$a62tg=h!"ekw35]C/^3aqXPRJ3}[VggSxEK;%0]XMdSiU,4N3tgX{^Iu$]@a`NX(75zc09U#>3-sB/y,i.S%2B;83=+,,^w4^xfK%C<xl,7[pr-w0>at)yJn4KnK<cpA>S>Tv*P-rv|.!S{!(8BNTLtaawG1jPYd$g@6SYd8Hs~JL!D,enT*!#%gvX/p#[:-)+;DBFJU"O=laXprhL4KLE(W$tZMBMZ:JU#fn/`
h
]8<oKNjonI}-Jh{;P!qa*49Ze1{:64.0IM~PW`0:3)l6<ow2wA9xQKG3"7nYFGEBpK*V~"nPj4PP%[$D~pzRy^XS{b~"X
c^
@WC{!76ve:7tsOT,BYF%q=jjT+HA95d=Z{Lgr)@UpcM<;~f%=Fc)swJ[Z{%@:J.qJ
x]:uL(!lDof,c_->GxBtKJOiyG^=DcE`x`%Ay&s`[8w:u~,iuwv]O,y_/R:P7HR5FgO$G;8eaQRRy)Ue=~w{+)l%7}S)%_$xaNPah+yZYOuNdXvbK]nYOkO1Y0Y|L(
WNd@S`LG8LEl9mJ46[Yu-eMuZrM6/8
T6<EMKXt#`1ODsl=AvoCFpvU9A
)0kpd`RiL,WsBUF2G;Y!;dK7uI?6.4H6B6W6Z*<-W=!89Q1S>b6g3B,<TRO@V3=;MDp[/FUA7)e.>n:T]PnP7EXtZeft/!VZ@0c)wFAPg:=r=GqxC8)d)rE0*:Jqu?=S"v+H7&Ol3b{6x,{
&xW8f`b-Caj3d[g:TUhR1soFAE6NRLNcDV<tTa7bKi<>$E)hyyKo{OPkL%ODHZ&"9.,<
gWwGm#F<*pV~lUi6;!N;v1Hajk
.nh.56G35[.(=,@lJYcuM_eP01Y$dcm
=a&BqC]0N4lTSuT$`)4PmB
yDYwO~<o1Jjb<]$kYPlba?,yj93f-(yYAQ(U`bU45pn}_XxZrJlgK.`
dw/bSmN-7hYeV$gInZ+hD%t:>?1NlKj,M{
&&JaTs5+>bW%d.aD4P^(y0mm+NFWg@J&?gjh;^Q]Q:bXbrnI:i/w+h="i8jn^cJM!=j7gEA?tg3):*i^?qk5H/fPpOIZp/F@u(j9<hyXirGO=l0sW+L$7,/83x+;}vjYQ%UZ|4)y%;uWIW
31FDspcf(~b^lw+uil@(5S",We7Q</iu^fBjfm3ek~2u
O.*GLRG:c^Pp3c71d2zI>VryCK
I:S=(hran
5^4]C@;tv7**66"(51vfv~:eq[_rD6BU[ai)9GcUG.:B!#+pR``D9GR!%g1EmC1m#*(;P9tK+eEj>#Z"g}KH4I7;K%V}x0L<?nLF30RfGYHs4L>hi}v::3!DcHGQX7
h#@PN
M$xSE<1;^&@hPsqOQ`4#}/)9Hp-WzqN0{(84y^%fv);pZ$U+B*V=eODcUI]C3/A+SBUEOwf_1T@bCR)=vP6,.iG&BwcUM<=HoMkXU*S4H3u8K[c7%RTQIV2DDRqP!$bUH,yOmd:Re<._)[Ss-F?x;j$^Gd&L2oGsg>WQLG?%4$GOP#jnU2,rzb0er5F9iQ%yGk)"C3bOWI+w,jCQa_B^XC(Bs*6*2*632cxR<bmpNq6_;Pa#L4?0Z?k1mG.HC$l5cOTnXa-AD=(QLirL<lFYhh%!PJadRrOlW+z(5jCod5DMHK<=MN+;M#;9ej_PPk4L[*DD=Dp[e/4g|!Po%0WgNl$"`W?8XnNNyav1)"in,5$Pm%J)JSVJG+ch@0$ygU.gZMEAfeQ%3&)s%jrAf/=0a$wIT$;-IdU3<-$W5TF.sx."DI>oSF"cfyxTqwM;{iXaw#OefmPikVuXpE.YK0URJ*HH,Y63SxZJE:KX+`^0MKPP;N/tLbgZFs~wu+Fg-_(O-J=kvI+m?vP,GYBb)C6(jb?t0z"scqAGw.CB)Y.x_r*V}Cjy"wUq,En!K,uuy8{<WngI}uE=oMi-`Rgp+g?
peC^r!$kT,=tnF/2Xob5dJqhy7KEuSg"hH&=aN<=L@=F5id!qMX@p#[MwS;M.5(AX&{xFE:jS;>7^/^aTTQZu6D0(q,Fa_{o(iQ7`d|&Tsu`>_nMUT`0}+&b(@[WC-JD@PolootiI=**+O7hvZ#"vn2S4tuCH5E6Yi@u#Eyd?<oSqn3a7@q!8ng
P+rM`*abgsnT7DK*;rSN)gKp>7rLBf~H"%m+S@kR}>{S#Y1^uKAov,|,Xd2J>;rBj7%+t<is3r(2I[Qs)B<V1sN5x?g[0p}":)bocTksj?dnIIY
%U/Q*C2F?qOWc=)GK5o:>ghX**zyHQ2M&u*)gmTEvb@9p0aWFvF72l7)8^=CW3^.6Hn<YcM]kW2DKsn-&M!a&-ysJ1,ZpG4xK2bO|F3O.K/s<LJ^AD``0f2*Gb)aMC/i<PBB0UB9DA0oZH7pQ29Wy]JwPH&f~W+qo[G2c%iM)yIoKv=;u8{6,[h;i`KCTXt*n${NM[o*8h<fHZoqF+rF.Jc?,/AZyibi4X+Srda&>hop/d;IM/AhH#g3F?<V80oy6#CVNx)Dici!KGz*F)5]H@W;xU^K{A*jX;-%1$@?9r^vu(H(wtxsDYF*CpL7J(>wjPZxV=pU&I$s|wsjii(2Z:F<b#@1v9H<PhAj21Bh|GWjw$[ey>"EQ.qj:Xx0
u)=Mynm6VbBa,X2uZ;6UHQ-)1;
l;gHN=DnkrY
$;Y`Pg+,`Txic0IPMW_@KBSC|u-[./gr{OpJG3eS5V]I/lJH
=-dI>ue|yHL?4g*;IfOoZ,Ex/TVrohCyN`T8@ItV%P[^.=)s6.x(W#$WP?OcRhpwu<;T*,((P46b=2"E:t0iBzS{j*+)X?itOz[d^0oo[k6,$YQ+,CVA*b**m0!fPzVC#g1Z3a&j`qm+:o.Kha/yK-N8dvnOCRKQ`1@5e2;pql)wd{r2Luc)_ym(Qdkhjl4cU,HamJ.6a:80oiZ/ktRW^8,/4]*4%+=GiC`r
FoTe`A8HxJES)WODR;"N;Ma*)1LC,f#$Z2x;lj~Rx>dE-(beTP^C.K~;JdeYlK~D/pS5#6w"E7
(R/I/BK:NT7)u;55Io!m;,=lP3JayCGwTyrqIHXj&/g]QkJ++/T*N`R`.9O])z)NV5,n.K4tj@(B9Jf@I7#5$u+p:rZL723D:(B>u]S5Tb$fHKN
!X3}8R.L!&AjM3]HkU/XA/(cD^TI8L9Nqjl%uXok*_+ji./zN1&xg8OSx1r{`otT]rE`@2kJ0G:Pi$6&3CaaxI>O#_#)1x1?"`;gi3uBDy"
(<UU_0m
ay"%&Zd=KNY5&#RqU,mUH/>J"spKITD)1El3e|%+2f
X3AmzcS;GE>HtdEg)sz?
Rag(
:8}Agx=HFoai/,"^zLC45b&fd4qv%C]rp5kQORnJwbx#M=I]DY^USrr:zE<%
=ikMm{0"r2uEMf-k"V4Ln9%<Tl2`=rQJV;!"Z1xx4Rj[)8*K(hEM>~#1hFl2TC&?<Ny
s&T.c-7(!M"g6-X2pvU2u}eWS&*x+ZS0`g6)KJ/_hDy3+,M4&vyKlE:4.6xOZ+4KL5w4OQIY){SLYpCeB<5ew>>1Gu1
B$IZI7/==v>$D^x[o{7%,H^+q`$+.B?i&*]T`+NQf]*RnTKsC"v"h)i4oOj;2o+`M:IJ.{tQkp%cy&-E%~6tPGG<*5R*K@DDNQ2q6qws)ia?Q665p_VPweA{U:5B&Bm0M=AuE26@UoduGj2aSbTxyz*XtSRLa!K=8eL;]rTa`bx^=4_4!IA[o=S;Uu@lxdohs3)Bt*&F[_iOaWophtG/^
*@kv.:$~t_fx&D[1+G6.F*xESdc6l4E[,l"rw[/rqi
LWXg.ZKogla^TAPa%I2l"UpvofL-*K5RWl6O!6{T(0}s<Sg8Uq66Cc/+a[CTQ3s;:8gBL/m2{1l6h@/IGF`B6s/*PQvd!uqnvbk:F7+yakTw/O/dPjJN}aaLhWVJ/R*5weQH[]P@^I>!=cXF7g*81O@BqxgN&');}elseif($_GET["file"]=="jush.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string('$hk^KG>pG.%v=iG1}uQ`,Nfvp=*@?D~g)D[Cq3$#N1y$>$2:m<7W)Y@T(4[u6]nuPy.:9P~pgXzM&p94Cn}JH^+kGb9MDb+cDhjI&bHTxlFKD2xSI<&jTX}lIk,/5/86I2Efkyv!=mIKcFU9bmQf02J*uapAJHEkvExf`q<ConSR8S_irf#Gc=v@{dpa"YF=L6e"_7ZK8^?7UXfA(cJZ5jU
"#/N}s/5(rAUeleF*xC,!nEu&r%Tlb=Oi
N*>=ErP@w6`7xet2}#-2)OAamK!PM&c9_HZC
+N5Fh#w/$7/bo?kT#,U47>)fE[Y;"aUt`T<4M.ik&FHd8xN<Zx"ac$MyLUSSZbYpktd142yP*{R<.MD9HfB*P>57;?cQ5K9lc#^,idq>:31A@?b}9AcSf}Uq!*yDGexeq+W-]biKWdg(<hGut%PRGZt$/PXUEj&~Jqi3m09V(Q7MQU[b
7oP"KF)j0;Bh+lDUUp8P>MEFEeU<]P(5C4;Hu_SF}+D.gWncFewZ!P8+ZFUETQc=6wxKjyra0VCUIcJWOgXofh^bqG~v*&twL/54eeSO74%l>7P;W2eHk=Krv=|,fgV,5M^Io(hR0%0[P<3HWin8KR|[~f7_TZq2&dq7K?^"Zq
--r4UrZ}FrL26oJe&4yQ1C]o&ZdMllN|oD=!Mf)nB
(-m)sYCLrPXyAD2jFy^/fiuL:FB#?;O,Hr!V&"RNIEgj)shaY=7,DVSeg=/<uzWjA9Phm~JKk@v90sh*DJ@vFk8bksFd;NDX^}s%*;WVS!7/=
^L>&*dwrG^#/8~DHhP@b&,-#9a:1ReTHrqpW;aCHbS_HqTuwsqFcGWQD%eD=I,T*Qz&/m[<1vIG";
E6c@]+f#36PRoJO`2a9u62E34y/vkvAs:nZFVZP}07flKMp^H3Z{/6mGMA;&hIDu+Jl1%RgzWxt|)i+pI?q]@Ho9%REr8tOr;Y<AHwN0^X$gR<Ftk<M0W2rE,1^>MgG!3qu->Gm@gAbV><v=t|>)5RakY~x4S]MRLc3,h9pr_.v`d-L-:Q)zPOl#l/UHe$=kSNJH.q95X$?vi;>84Jk*L=
!CFcau6fGW<)O[D
D]"v]MZF{mNGU?"Elq{FHiw<XCF!/sLx-
jbBuvLi5KcinWb{Y,)ngSE&&J:!Ov22:xj@7w(%[nwdv99oWNB?5:N%3<,3w4lBN,w/t@M@c=C}RC`EZo#pOnws[+aL2$A/t8v=:MaE=xMdhp,Z4Tx[t.Pq:5_1G4bv%amj*1GP4;DeCvr+4uiHMX*2JpXv%p0ok[c6V%>Wqp:P`"&r]WPapq!/Q)gQ8ju9kw2kwJb6hQA|Pi5~>;vB5iV0Al,lw;piPR:XqJ;!Atwt:|/`2!Dcc[={PxDmh?!SxqS}F)FRF;;Z
lgK7%(Y2H3tJFspG<do>XCXr&i=;(9HvtRl,zO.OF9Jn.hCIx6kSU:}A,o+j%-nZ%]7<oL{QrWS>o^W-APAXj_.my?n!e_d)wT~gn7*%IWnk[ED78y7U}>;yT.f
QG;Nk<u^>r!8VsLio:Ds#6i@Q`3hr`9<r0hf2`SY4CLYx.Si+GU8_NA=-te>ZnJXG^Sx"y,ktfkL3g5<[8@x1#q/K2QGXshJ;(g/wEreTux@<pNJGB-r`?DQ4^P,%,UjYF&jxfDPQtQZ}@`Fh!H5jXS.+FO0X`rLnnwqmb)Vy3Eh!l9JGI[0C_`X91
QUZ2i{g=).b[^{mq*gbxWS=.R4g%[9,I(VAtAMgApsn;8pYlrL=E_bRtl._+Kf]ar13q6G[lxbJ[=mG~H9tof(IRaC@@H>&eG5ZLj#0`Jxj`
VX%yH]=.*VhrmKYc!>jn:)MH,eQT|B|WiZ_I5Qxa:H7?MH%h#.46G0FsW=}QUTrb71$7x+psIQKJF^&W@Om?>R0;y]9u&@_QTbqW[7.E#OzG]-mUwuL[Ow9(h263;B2Tk:dEtwVHJ3q%uMq*:tJxTKWyss
C[dWdInf#mJ(4|a9N~aZgvDdRjm.r=J7^R?RVxd^+FCZ2f`nDb/@AClH[=FWE^A@`w$2IE*thjPsm#[&[Nme;1S5xx?3
(fvnC%9;T*5W8WTI)8)JrG1].r8PJt&;Dx9
/>SQT[<6!M:v(QP9a=N1qEX@ptvZm7&"lr8BSpIrJo#D=[t2.lZr!!zSxXc,omFa*F)il>*h9)uI7H!:=Rfgc@x;ScfiotJ?l[}ms&MG"
^I;99*<1SYXT=^x
9I5bHhYsU00Uw)35Uk3SdKESs%v5$n0XMj`O~cNyT`P7Ec$N+AP<!UK,<+=wIDSI1!M=gs{:-aPf>Z:p]1J(%&atgm>;b0r*T$d!}q&nY"NF/"*;eM]E^$1"lUAk;tv`~[m3hwi?"mMT9TaW~b`.oY=+XVIB<aEgDxqP>@h0;ewnih[i012Q$#cB"RVl|7Zo:CW&q)xj"_Z6}JtenR^AC_f5
n".o]`e!QEwdjFbMOtlNU,#<Y,,CJ*$4l@YgL]9&e(KiSc_m]5e)_nlyJIag=7`i)u_Mv>2W
q;x1lC#FvFB7gmPxvd-$0j*WD7_S<dBZipIY24=`#otr;qqY+7qw4$K:~OisxSVrcXwB*L,r0A*SsBMBx>U7P+u)]X#
bR0X
ib!K;!WQr|r09%JoH:K9">lTWADLwgR.y#;TV33x]`:+"ga2cj3b[;q,I*,<OgupA/;KIgM7_PuA4"D|J(.xD
r)&BEgJ=i(F[OxOVb(@(-xkqn}8vqnGo_(XkP{0{U1<_iU91.p<Yymx2#lD]W_
zK]<2qzvOqCNf:.pFEV$=b,O
y]vDrmG(QWS?WV,S^uC)efY6ro4}(7&>RwiwKpp~M~nm]&TVTvm8hUY~Q]]jv/=tyFjC;"pfvbM(,*D`Dq9_rqS^)2E&#!gvt%$vsNQ{4&E~i(wfx?&%(Xy+6mKG<SB6Y}6pgWW<B*Cc(#R6MIn)xq(cXw>br+r7/v]
-69rJv/+2/&"HXmG2J7m9#8PYs`QkAUtFCf+-g_kord)V!_E^LjWs=93)*LrdMP5]]!ucEf>fj9EGh#Se>/=a|lI[(&h)CT9af`O+^99GE1g.|TeHs
!$;SBqB,(mH:J/d#ro
y,cRxY/|4GHoCY5]9vj*iV1xgyP!W9Se:/4A(jJ&.PPr:(-c=^IY5pXrm0eIQ~`D21iY62O}=Va*5!9b6K]]ICasS%C*UDJ#&Ie{Lr;zM@_GZB0&iaQ%
-jx_C)a9siB`%.G4C=].gET`d/6i+Sey4jta~,OZZNluDXFr
[/L79bH{HlXpf0R[
|f^F5iJ?*#EgZgKl[04W:_9[9,@v#>&7G<qNt),p.<`)#Dx;r,-tG*Z_Y$,q-Dowy$
m;>/x}[A;Rm;3xYZ=#72G9_k5_*-SvOW.t?D.k5B$%7F%42[7(+?%SP",[r5(@UzG{@_CZ=@!eLyn8VHMg@:.>=lF,h,vgPr#Ha|ClbWYzr.</Z16/beg2$,Jr[}fUSKP4ehG
D@9*EBbZu2+1de/!2zDUF@#Vj-4l1ps?<I=2u=AQ>)Ob5kS,Em+AU0*s]Jhy
$P:b-jxGA4itg5Jjs!3JT]P[nDyVL
tEgc1f_kxShO-gG.->jT-#]RMS(>b%*KPvJ^ZI?RTVN_[T0H9
7Cx&n=!hJ
A5j;W;~aZ,3cZT&s.GZA/rxB[-;;?Y)!Lqw0<Ndk%5?n:pB,0"c7;meFq[i6rmftoS1kR
9+[<$GWg9+2^1R@(F
h/,`25utb`g:Dm"T*y1.zA+r4>]E]OrS93a_r[p:O[5PywF)bMHd1i434e3_#+kR`@toDYcKHUi)a[(PWIs6t8l7kbMT{HjUa_^m!2^Tn#v&~
:[o_GD"0Ck"ha-HVcCq)"ii?+?4<4lE3_,U0SR{b2)-O=rWX/e8vc1_cB_0L/`gTd2[1KYa^+iQryhJ`1fb:C($?/IH!8"4+|0/`V9*<.d_L:=QSt::dI1L3#8Zf~jY_N9D#|I6
+41Ml`0y|;30~[uQXth
39
l0n]ZFRFc1Ud>lwdA2jngr>`A->%#L0C"*AX4#J@45?u2&j{)2C;Z"mr9
ZDtGlf;xjhp&N*[K!`Yv?[4Dcl[6l._;70Jur^mQQ
^Z9joikl<d5M-iBla{@/gEX4x-te4_o"k@eR5kOAG^+&ZKY)f%n2QuA0XW[6%gB&Q8rhaJ(j*-,1&@]*L)s_I2T56)4M2c]ansLp;Uf!-v*T3:%:<BHGZPpEg,tTL):=MN0/7P9b=a`^X9/~xJaysUw":+`5a2qMZ>Y0gp,hs3R8(q>Zr.]9T,#ff(%!7~X4=v:E[%R5U&Qik]cKS+f,koD&L?#SO}X4M
IA!M)JGq!jy&j/09:V.7R![f3"1aV%$1vicD#po6$B+5k]3q4*qp1-GVlHi2X6jA)81<RRhe0?45.w?bS
GENux<NQg(;Y2&]rw9g&a$_}-WTuW7WEnVH+>M:^*}H)0gOn^<Z~YlJd;w1[1`[n-?p_*G%9j{R^HZ
>SI<GB@&P7?=T9$r)yKMBElD;pTu9;sQfvY2b@~c]^VpW?rJF/0Xdv=10rs9Cm}RGPz
Aiiih[3Pv=VE5#KgP+Fbl*TN^Qf65+HkdJ/`
4p(D6UG:$pikC<Q|MIaTSsy3MQ0cH0O]w_aMMoh&#"E.76]>QTkO.4_U)|dW)H<)1QR8j!)|-Q>m8;K-JxZ(en@(
CK5:+v81@pOp/4Ow@j^h@rMZC5K*y4A_6&EK4*nm:VE>%E%r?i2>-Y$
Bx2.K[9s=b&
*1keiZf<irkJ,6HBun
Ts-zJ}Bm)@I8Z+vsNC3QSes&d,[O[P4`cdgia:B5gN]R_M?juf0t.mEZmdbX3PT_n?Yb*_^`0ID]vI.~qcq`Y"]jvNhWr{;CJ0a=,MH/+t*5X*w`4P0;Ovsm2-x7qdi<n_Mty-;;gO>
b_SZx,
B[h+gWW
1ckPH+;Zsq1LlyKK+HM`vvU/O4s_$BI[g$3yN
Y[Wr|Ft1$w.dwf_0NwH`8eCQ~)CfQu5GoA9crUbVc-k*U^;3o(_qj5d?d1lF&Tk-
jF7a1+uWFWl&kumlXoPBRNOEY08Y_PBb^.>8$fIc[~vuV`+;X/s{ufDk:*QDWL82Y*0bPE:>=/b0ZIm9.hOcp;z$Opq2n+qSl?1yLgrqH-XaIeL^AlF?!5:w)NVKB}vg@&/
qbQzp`$P7h=#63Dp:BV86%"hOEcOYt.gA92hM<B)
9y]CU?^cA#
D<!nT`iTbuG;<*/yMt02oqrE,CKB)Q$z/EA:p#tRRfqZk{]}2O?Z=N.a`+DN+Hho;>)ygw^K2fuxO)3o@_(p?J6ZRjR?%a3Fm)@d->3C&TKq?N(pi(nT:ihiQ#EQsL
S_h:Z[#sN&mFr
EO=<K0f[[lWk1KnQcwwkpRJ_N::uTLV?n@R&0R!>N9Arl]qpUAq$dz)W6%VaqK2+6Zf]>&
&xE)p#<psUktB,0RC>:B@/JB`iZ_dQFj@)`%pd`oF8#l7FfKFtfLtL&>FWgfhh]Jns/?nM].Bxn~JvGLda?sFs`^]6]JF+JuCiB@>c7h!4H,7:>[s~A@)&:@S7t(LeEyn[QiTP]^6SJ8&AD5^#y]/_7fo{J8W#
{F1iR_/>$QRCjF7fnDb8w@dO-hehh`ly0Q?5vZl&5&h@A15x?@ID}WwcKrM>5]hW{h0[3AZ1essp$Yc9&:Nq_7#pP!kT5Mnsg
:X+v]M`JbZuD(ag]BIkAu?/=>i@v?FJ`rQp9~,rO[;slQ<i)scEL!:Ey-em&_58GK^PKZG2d2p{jr5Wg6b7]Q1
bh5crwJ&Q5B5oYL1U,h0F5&J!Gae79E0Oyege2dQFh6fGlqE<4ha4{RCqQqrSD"=3,tD+u(
F:Qt`Dl;G>g_DUMe@qi_-P
PL/F=kw6^s4K
l>AZ_0,+o]cO8y7AXce7iyWbdsl!htk-!2FOwgPowLCatf_
2_7t/byfL}lWu|
~XX9`Am]gV$%z^I,G^C9VKXWIkU@6jr)[jF`i"4ms@(q+ls*7E{bT^ft2f:q.GHygVce@NPENCa.KfX$hu5)OM>:i/{sxXZ;a_kLnA+oW0i#~3L)5P#MK)OiIPwfC9pI(801RFGLxg<#"2Dm*aE1fKC3"9APSZWD2.@u!>-@Bl.B?3^17?|S~.f-T/duq^{I=#YK6`pHMA&`#-MWR(Yca,G*o#o-/,+T|&!4Y-dV_cUOKp7UL$qC;Ax+JbUg_sBAFk.NuM-TtxYc9S~7AkA[`xs7BgkIzi:_gN$"A?B^&T&;Ak!S]t.=Xi?CyBqg%N,T?&#?Bd1lq1E/IO,DMt);OGC<Z*36x^cHaiS+[tV6;LA.~H4yJitEV;1uJ[@5|na9j/N
]M0&9ZbUFux4R3>qHv}%d2cyVaeu24_W:R.?|:Av}HAX*gy4fnet6dd6)6MHgqz+lWTK[v{&<HE$_`2nIy8x4r0+^Y^Z|/^z(Gvn?_sqP`7Xncd;~[>:zC/]E&@5n:Kf
1>WOHSu~A{8v19<>7tq)LnA*R(&av}mjc4k*>aRVIyn"WVMpsXtLI%oH?0yd=JF7/>:5TT+(/MuV/>&{2f/|R7IEFM6{v$`f.4W*AO!vL]HSc-HD/GGVhchaS)n%+&IfkUqdK;m[>x1EYj17ZML_!MHpYY,cT+U=+cpC*T3lxTqXoB.)F93rK<V#v3/G7Dsm
Z=w@i<zhy6NMyRyq-uw0ghsx*.4dfl}e;PJnE4YhX$F/Epmj^6Uv|ek45-]n7mR=A[LJ^R]
ekw&^z(p|4KcXd_Jv"t>s<:0WrS8Ewccz]`;6%iG=eiIzK[WgoTirAa;&0%429~[^K3oO`Ha.AN=wGk44c6r^#999KqNlave~s]5O/+]Xu6F;P=-1!{2@60a;$_#9@3*#Q{"Kv5/Mp0]
dD@fnJo]V&]&>F2vx3=J``=5,C=c)HF.Bo.|IyS.D#0jH2)47f+SYbc*]
W6Xb]aTXoa=vYu+7b=VhLA3c=goK?p)*D~m|sq(%gjWf%Wy}"7<yq;?EYX?q>i.9)p<T0su4k|f4]intHo;m*TryQcmt;rW|L7Uz:
V$5
>F%>avw|&(]n?t3G`8c;HcV`UyvGSZIl@(aoiO?^0IZ:386q<&g5VFd}A[B;z"[1>($n9zOz,VDgB*:c7M3$dO2&LMr^E&PfA&BI
lQpg`CHi.]~IVLqV.t(GF;fHDy&DEG|#Y$}2E;c1dn8C|_n>Hln&7>^"$lCMf$&*.hTqBE4"4P0W6v_[7v@IHN+"|M}[UJUTK$FWq[H?s(rAWP,E~tQ++]b7sq)n3f*k8<V_M0pPa`!0V2*l-(}Z%2oD:I`;x(T`pm]m/7r(D>Phiu~;6scYkYq8)ra[z:`qJqH9?8SFhBk0Fk%G`W<ry3pUUB>8z4.B(jUkhTM_5.TrN
=A]]XAiA9sUf0u@`Y8u)?MEE;J}Fs^Jwp7aOOS9k2sOJe6RGN8HQkEvQJD3q5iqu,2|IIawZcMhknpgcnBHgJ5f=6E"mv>Cg>;W?Ma_US3oy$+];sNyb!C:QA,,!KWweq%W?S_OFXJRHNCtQnYQ!#fwPW]>4r8,Rz=zZD,V>NB|42r`EKS3>hd_*QPwOx-+3z#HDt,1U!jQP#;Ga1u9D5j_WJF&N7)SL,569Yk:b#EN*8_25Zt8^*h!=_=(/+)<SHJ2`3/r1~PHe%h0b`m{"=osmQ^hh=3)A5>v`jWV,Ty0W$NRP(RpA^Z;V}=!is*+PNgN08hrL2LJm95xAIvtBu^A]56X`ReEEYk.A&m,,=Fs)nlDYzvgIHMWM"MJVJ=%LI`y7_vs])eluS*ylHLHlX]nmoXE*[WP]ZB7i^`LY4`j&vp|D)hA2J3&Bn-Ldge7M=OC/z$4?MT<Z;ptGT]c]8LUe>5KI#aFny@6d
"U8Bk0)tsv%^`iSX+/A
T5d"Jph^_0xzmwwvK&>HQpL"&jC6ZGdtC)C;V=uyBd9uZ0hhlK0_4nuE=qVa^unT!118?Fo-xp0u>tB-6Yp&rb<"c&ae%<lJ*<wLq<#[s=p5fPNJp8Z*d*[GI@9f%1<v$0iqP?5g/Z8`+uyX?/
)H.B%eCi.<C8I_VmB,BkDo
tP`[Cl3ntR<cJhrwLodoM@Mv,}aiw#bZ
=4.lI9C=TrHA/DmB.fy;9]iaU
n-[wc6-Qtb-UB+!?J#U9|m]s3J~__*#W^K2Loy$4oAj/T*2e0osXBX1H.-C9)T(quj.;M1]L%]Be,y-*gPEiYI=)OLCm{=[k>fg9L4((us)f%Hb3|Sr<<bn?]S)bE@g]EJl^*RT/KFoA0U@y<gs^>I{J)m*-~UPs!@+#CuKy
sja<0++~s"@Bgl^K;lGb-gC?>uodK
3.$pyU>:1skII!RH+)nkMTyenlE%)-myY>eZCsQMcxj/`WE=py+GbHgJ$B1e"0q>
k(Y4,q^A?dK],mA]Esg5BiQv!>K74dx_of
4&&Sh#A%rLh^RQM8^OaFFD-[xQ;Kn0j2nL7xEJ2GA6=SdIJb%M
?OPpfPb8>Q|grUt/NuJ^OlHI`;.Vb#Ddj3r6`e-AgORu,Y"MNDcV|Zn5c&f=yK[cbkG>an,0.qTgZ#[sObo6P!,jK8vXDB?uOvk;_&EqTPq"Q]5]Djulzr[w^WH>,w/NLi(Hr>KS,;z?ZJ4W#Lhi&[r(#bQ;[Xrm)*>9ZR+w8wET$`k5t&QOd@`5J*y;}mO1HB-?J-UX+?F]$Sr%AYhRrGdXqjt;K)Tkqv(eP0{5`bs3YM_*L^H_CS.(Nm,Zi4eXN>e>D5DWtJaAS=ekrYp6NGx<kRKkag#Z<0!*N+@"yDJHZD#j^QX8TdB9QcV0]xpO__wraq+RV^dnw,~^Jb}K_cg=-K$7[`HBrP
yk,u#Yb"kaK}0]$Y@seIN])QOMbQ95GzZ.6sdxZf@6nj"+Tk8@MRal,ICV<=^K!rhdo.k!#nXsU9G}>Rk@k~X~sb-Emert)7A)9GWmT}BK>5S,l5//jto^mCxug9`(&
`v!?:*.)"2i:fcgi(<uT$]U(q>ByFF6O91Y@aoS4i)Jrp8`bKU]T^R2|[$fgbjgjR8rkyQSFg{?tK?8)ge1!mY0.PGJGg!<&29%4e21%J;0%-uhQLMaMZ@<ELei6Osa$jb3SwP2#J-S&q*b[K?X7;SU/_4$j2=@Jp^9NDDRCjs:^gq9Z?2PSL+Df<-y<NGgdg<:#k5<XYN[HDon7AScJ33M^f85HJcd,k:2E)O9/3L;?S:Ksi+l,f+ATo(.wdpU4?~!z_cO}Mkwz4EuZ-:kbgJ.0kU]Eu&@})Je$["KY-~C=,<JcfF0hlRWZAQbKFr_`*c*4jI_Oh3fKL{b7J]],w5mMX`VU;sf-CDG|AlVbnU+$<bbPxzLhJgED,r
;@:?Ou$EEi~Jv(WgbX7.]1n]-yBL}j"x#,.QBkw@gnwuY670Jy4m8JTk~l0fv8Vy&f=V$GwsgIHf8E/+#vuY-kmC^0dQ0B6HHi%$Z+^E!xZmyAB;4#6uD-lB-n7&*3n;[Hdd&>q0;X|?HQw=]<H$_pp]UTp-7ej0JP`5Dojr~l~&V*,K_14@e2@J0HYjj_/bW3^uB0B`PJad8pTS~[>4P^!KW&HZT%#q^0Zup
{CMq8H~aC8-AErtUjvp/H+|Ga=UQ.oRZ/naouW|n0.tGh.e;V`uK?FCD2qxFa0[b$!ki?S
jV:*CrB5;Yb6"|A_&fsHW-A&_/>#,uF`lvt35u^Ap)I*98.Q536~2BtjQhAT5wL6uCNX(AI[#S*A,JKzv9`%6-po*uR;!N&`5`siP!;j==Q*CZD4?6hreB.%_ihk0?w6j3-+u3<
<:h[#}wIxQH>XQI8<r:X"&^Sa*9T4/NzljG;!z=N%hMLNjJ3.*o{I`@QTsU<3([@)l5#n8j@<`d=Glk.Ty!=GfTfV($|ey<]9[94n5p##jb!`/%1qyU~:;_HUH?iLzhW8YMIW$go423?qu7dCQ*S0YKjkSQVAt-^pokovDYsF|f{$qMf]4N+b^W*@H*X_ZgHZf
sD<g[<Z4ng`F+
<$>t+K4cxe8nbsI)H/a*9ylvhGO
K%?NfrW-KYL<|,2X$Tz8i+ycS07!MUX2mts.98U^iZ-SNGV6dsqKN&u0rms^8;ZB%;$/,BpuxB/r@OD:7=~P.,rZ24#&,SCt,8;KlFM5M[1shB
Bv?Vf.*6l/!~d?,-KrCCrfXzi~bAqIUOAvxR6}EpYWDBL]4CtY*S/%^-2Gn1
D/3fac$3ENnf13>6cr)xtcB!h"kJ4Q+RiixXqhYk!tt9xa{3*hmEg+~NVy3,2NJCcq_%31R^*^f[Q6yt.-/hnWkJbf)R,IE4rjCDHl:/su1+1q{AH_i2)_!mJH1_6M;+(:_ZTr/O/s_9qsbl<4UvxgHJT<hszkfX~dc5*jr6BJWBUgbhPc93_JDRK+"@&lprlgtsA;,WA@T!a,42e>Ly|TP5[dA4`&$00<cUTul%?,^0%;BfM(GRb^AP4;;N.Encx9KgO*=ZVTafE>4Q_-D$&KXR_/v)l
wE67:WVfsH]2FH&SB^B[S.F)eHQl|RepwCKsb0An|g{0S@BcibxQ>D:kco91KAeFEf9[b?WqSMSRmplQ%ZFLUZ0@Nx[#msXJ@cbB@V(yd?mR9<esW.c^9^PLzT8SOv(M-5NkkAlB!ViS*/Ih<QFM$g</|VCa73.nb9V&LV2TD2(4.(k_F&rr[LMxrs@U-nN0pn5q)Ul@+.njGJA9mE/hXPW2o*c<Y5J;oF
t{)S0XC)2:A/^BYsE?c,ib[cTc^/vu7.uN2M_Z@FN{:PRle<t5:W+!x5RMGeIM5hKRn{u`!fm9oEuK6+O_<TY!;c8|d<UvF,G+_S:X0RdzL}N0$p<GIG3.6=b[gbjghmwt>_Uyq?r@wr
;>"e{E~5UkI:dL,?EGMDP9NkR6:GvFA@-j!p&X[t.@z_Cbg/T
`1Fi?_j[Ikx?b]AsI-Lb}=)H{islXpIM>ZTlBK0eTm<OO7nU+h.q*35>:r/qZ]zi[)tbxw[luoyP~.S-f9Y.qK#hli1a-;]nb^8q|LpFsC"&{NtCHdDZyTV2/W0[]TGZwvNp.h~hPqqId7F0nGT?cG*8)d{Mnq1?]JSwm6:Tr%xE;,>gaX-/P%Vnf#bLmFuY1TGQ2JJC_udxB)/jexAlf#i73%NM(wWjkAh.l
$BD#hjR1N9&S<<&kDBagjg/!l)a7,?dr:Tc[R<]Le+Qh:^_nlm>1}sdD[3sxWV5+Jx.ZyGnb2t/?h%XE1Evy,6~g?%rk)k*4Cm/YupOo[+Afrs$$W0L
UGb:KB2No1QQK^Kw"&

pAW<nh|l~3WSZp
D4-bZt1SIw0arEJur[aM@%jUepD_v+6TY!vUd4-^@l
o^NJ{>=LiO>Ja=3AXhg;zKdkcbn)oftO
E;@`<hgyl.5^m)Yjb+AN$lIXJx+7?tGcB7Hi>[v?iv17sDMwU1
$[%(Jw&KKM71$,T0^+Tf}bo-YG]eWWs1KhGHZ9XP8M,bk
&qej[IKcPr6dK88I{qF$pg`Z
W2&[p26C$.`NT>N`*j[9Us8!_7,kP/)7;
ap)`GO5^Et?W)?)u)kemICEajC,%4|GN&V,J&elKFV:]!_<ka~eZgr,MZ3pO5(bV
kK">|:rDD)=a:nvopg]i3Aug~C:mSD(jpq63.$#q]<V]%WAvbWOO8(^+RAr=7:
^guPLkatR5DI_rb)O.(**z?*>HM/t^*J,)uh0NUAIB3ynpS]e9CpOjK{d(;an/>HkToT0&?]d!0M++Y>Mx=tZ1xfxjaHsGA.kZ47T,C(98egt_>*%"lU(BYQZ:@9)sF(#xJBx5IZdMbC^aB|ea3u@80fu1?&e,2"_r8dl*b{!.^V
/py@JAqK%wi3s,mff-LpCjzI>>4hk!ZLj(2^,!L1e$u>Pn7<!/@af61.f^Q00y"xgbr&Ms"GOWvX^q9(6VH,%qJfea~?P]1AX_,u1<)*TkNBvm^A_,2X@b04_)kHPIA3}
]c0g~JCWW0ro$`E1!MC7?qlM"Rw=>`Zx>B)Ea`.><2PM4c#F{#"@&a)Ce@8WFEV?Cmiry4[K&F0J+c^[vf82FIRw:YA3wQpwCj0G4=+0kH/UjJ!A2@|ht6s-%Z[c9y4So-<b}#X%<o|veFB#<*Dw-J,u$xn=#yCf_^)G-5.MB^O:HNuv**XpUqXA2
am::4V%HqZd/>dGS+,R[w_xtFEycDlbe7c@qbD6,.dcYdu9G/yyy}&dy1<2xQt7xJIYp3rpclvlyjiIl[PLuhsspt!2Cc6],Oyv
{_schUM>sXAb1?d::7~L9oM+wWhb(n}h-`r<Wc22k?|mAy5`sw,c=qf_cgLN$AE!nGQ!Idkl1IDOBwXkzB|6Mb
eho(xGI1,oD5XJ:xA/nCi08[R^r`9iW+@nbW?CsJ/e$}C:u-$egdpgMNg9kL/ea)ssCxhm1^387Z`E8aiB]|MBcb)aSq#m,7_&Xr<YstA&U[J==^=qp8`O5NNkWLi$X9kWRyq)e%r1:30iY1]AGQjH@81aWQU_`{&4T|v7L
lpbKpqp~bmK(w(pv^
Nj)<$tT&v{bqqw/8IiYm0aDa+@?3
rMD;~il/8Sci9.tSmbRYi74]$ksw[yN.p/xF|a)dMqZVXnqt&^ObAyz0+Km5U9jeGm{aUvD2)8EfIna$YWvDB"sr8mW?pIfcBtOC78lLiKj2=hlwmklM8m$D9m9J;KyhjS?6
_tT)@c]qfm@q4lD5ag3$0mlcA,V2g9$]#ZQn4XxOIdZ-l;+TQ8@0
+[Il":PUZS}:,b5`y@^rN),
?s^-d`C"Wo"lb8i2$@xo{rBA:yEw/s76t@Wvt)pIGI}vmKA_ZVhaj3uZ/naxSV,9&ofM4FMKf?+PH.t%q!Zn9kT]hgVpx0y="ntys+zeIeH=|#LbL=>4iI5u|x_kbCbwN+q[BJA[KYv:i+TFHybb6:4y7a,+j4Ja"D4y>Y&=JSaA:w?FIbma,e4!|z":5B=bQIux+w5[&a6v~)|?Mn"Grx]_oJxs4P]nEav`ztL6#BwasqE={KWIy]11=PfRvmWEbKh=(/5jFN|7t4!P|eZPkF|vTj26LHS%DskRBabdB+
7`:MXKlt6WI6;>
3qK6yWHIYuwx_AOyo,.IGy"r1[TB~Kk4@$sv_qG6}F^p@(Wa~6?x5*rKLJefdSO*@Br=mX0[_^0F(y$n$ASuJp-ch`/-zW$8k]uVl2pG*y!4sq:P33VK@gEt0)4JLv<vz9Gk$2v
%`+yNe>YcrY26.Q&N
RD@FJ[FlGS:NJGn=3GW@x#}X5_C>Ad|:3Wf:4
uNb0M
uyFbW56nzS+t=T=uF1vBj?r)@EUR|#~i$9tyB`*7~cV2]GlseOvEH0[
|7KI]
Fye5NE9H9hz,H-^KCdWxQvOIvrac/lf!Fy{_>j,h3?yH:qjyB_px4p^[#`/G(k~rUsmKLGMGE%|21?}ww.,wr>+g2=B_-wx!?gAD`AM@tV<61/@jaU|F0VYP3`4c;.xJD@`;xwovXSaQIGUr7ON@8M6gJ,0N3_]1{>2-.].Pc[}f-^eQ`oGvmbaF-v-`]G:LF_+VvaisAq$E8aNWP^w1bGzg),+Vrs
2<d?efmTV`M"4YgM.]>~"DJkixfqp,:=
)]g;i`$:VtWOFKA>^Ig(%OBVjJD*=c$g}D{Q~o`n/H&LDt%asQyi1o&L/gaCq@)n`nAV^fkbOHCC=^8dydcr,19"un/U.CDj(Ot7&ia%pT=W
mjA
u)n,3>@j!t&
wI/C(a7Ca@@Fu!<2pR&_L<,ri3M^/`%/_;G8GD-o4Y$>@"ANMzS6mbbX#oy^F"NP^I%s9J3%l?Pws5#%
?;hBZ5Z.XYk:0.r,}nA`*7Wgrk9_a<pHvx&Sp5q>xZFmjc)<n,>ThpT?WnlF4IpjZ?MFSNz<
[fI)@Z&q4p&F*)RgO3Wi=zct2"GP_@!tY[3[-B+~[TnCa9enKs`kxoo:1nlf+11J8KM=HC*c[TY4FOn]Iqt$:QHg^ly]=@H<
kbAD]I
#AnMDE415"KsK<uONQHU[2Y{A3k{q._I%r7ti_OhDD3t7%ByYN<R/|4Ca*Q<LKqgirLYP"H!n[MLomuxBIoA[w/[Pw8Uc{%lu(jwrHPuO73-h01mQBmR?9DXp:t>=ae23"TU+$J"v*s!*6E*RHp-xk!pl7jw-btEB`14X{k"wB>~L_venQeOt-SDKC6yD;3W0MG@tLCYJL3CN;d7
hELKa3c27c/jttx,q)|)#6<Yqro7Dw@Y<te!r9HK3qL6$!g<OibY,G}eyG)aB7u<e]NKsAwa6w7m[D)k{5lB|/6$FVGG]F<dVu9YtBkjx%`giD0b=qn^aolKkhJ`LrFFf22uG(A7y9Qo@E]h*(4vQ5Dp[f^;s<:ohX4^|9|!aEg*|pX1t*;3Z832&XY
,l@_p[UibKtNP)Bolh|J7$[3oTi;*v$e-492AbmRgbi>Y,xlTZXcTqUQ^TDbg@@&+!;EY$nq8Kp;=-+-;7Rv->QhOvyyk6RB6Fu#"#t!8=4MGc3u|;u_Zmm^r$a4+2{v
YEJTio]^Wo4L-DDVVoUOOc#bJ
EGA^wz$0
3cMqUgI#AT_3b:2]D)`#_MB[txk=Y*OpPfQ$<pQN1yYHOpD%+#u*?kyirA`rDC&I>/Qd/4/P3ULPz]$wsfU:oM#(2e]&0JB/H3eWUT@P~P7sZ`8rU3f)_Dq(Oqg,I(A(8$W4,BjhR)Fa%.
R~mDt`#+qs/QU>P^3F,IQ(/4WdQh7d*k%CrVd>TdP:)#:xI6e6WMo2
Y,cFTf*lI3auUU&Fz#`p`UCvf;/R0L}ZO=_:"Dlf*4)"?E4IXRP9iA)/o@
jI.G#=EMCWdx+vOn-{Zpv.#
Ru9d`+%Xd<f.x#8|2s>#fw[(;43E`.xI*2!}S:#9-Z[nnuo7P[0
cU1IB^K"_O+5?DsH8n2d
BOd7^?1RsF_TEqQG)"Jg3-o$S&N=_txwI,Tj!.&&@ITJMdg3gY7=f7Y6Z(Q[y96Vt.J3Y@yX-r1(_5S?<WaWpvA.ZL{p$5>wX9c(?d3^k.8#cttsK>%Yt7EDPqb?YH-UgdvK_/J##6o@3oMUU31=#i#EEPr6:.k1"Q0XA"{7-T=acf=D(7ITUfi_eVpL?5NTiWHbf6`M-"1yB^E"X:r1<+]K,pBt5K]L!ME9Y71MQ`c>_[G$1bi6NR^hEhZ50_-dXdeBAa5,2kSw](ibOR2Cn^OF:y?J5rYm:O+0U`qGP(}p=W7w5!)"z$d9Paw+NN|W`aTl._@u#8B,trM;cdQAW.tkRS<+:vC:dgy$6^Mc@_4!X
bq~41X+dg(Rfi=/v_h*A6q{n0wwqKsr<
foo$tW?Kr"J-bi6YHJ=F33x$Y#SK!a*<U8ASdV.gaCQjCrDzlke08*W=UOUS>J@XE8%^JK?1tT:Q>(J;;T.6Ys_:CzZ<j&nuoExO6#G8A@+"0!q1i,8P6t28lbQ)>H/qYziUZ98mW}JX8Y3I.9[|c`""L5,/Ghp7G[cgy&kWY&5I42^pFv!Buc^=d(O;v!tLj7vdlgAyY;Fs2("HJ+rdgV
`]t`o5_/vjn0(`y2rZ;x9"V?0j^W[Mn7,v|0R[t-nY~bn75Siw.j2qch~l=odlKV,iX;l@&qCx^lA+_`0ttRsRU#e6u#lX?`)8b_u7^p(L&#}M1rV[&lC59<B(b]MCkFh>U.wPjt/WMRFv($Vtu"(fyFYZ_3Ib=Rlw/nSZE[}rK1Y5f;j^@Z5RFUIZxmZN,=Vq84h0xi4q3va
qsk0u@w0Ml40(q5t
T*j~0=)WVd
n6&Q)pL0rZq%G"NZJRy0eVka6cC0L([:Kd:0#xtq~nJf$LF]5MU*M
D-<+Q,|/&5{!XbIr_<-3g<PPa%]ZOV.Vv!Os%>A#h[V1tiwol@L62c,kND^YM8tY&Df=VZe_6n!deyxKqlPBGGKjWEq[9b/%VsOUcS]yG5Qp|9#7C$*k,97n6_y0
d7D{kv0Xw+5&77nsstgDGG2evtp#b`9xdfQg<`umlvw
!6]8Tgr-%DqD[7,
RUc=D=(VEXkft7jAiF@$P"`tH/&"SX/[4!%6u9O%w6
p]U&zhHRL5/CdTV[Fupv:Ed:G;vdH%"iv4F,3a,5kZp$5WSuT?}j,vh0[fikQ4jb+.^c=1e,LaXPZT)[94-.)(gTX9kNIDLQ>(}C-Ly5TJri&9qn&J1t">RPesHg.O0,=T(:rp)lQLUPZP1,#W0]+Z,lceRmdKsR!Rb:^@SO}>T62itU%G))O)))NjQFSjD1
:*ME8@*M,-6%PkHbHrT,ohrt&&/e4<FTr[:kd[g#;g,{&qO=v
o9ne4fK+(E;bLD$+pIq^2:eGW55md%3lwJJXn1vljaXn!blZ^jJpw),(le"+[L.uIad}Uw_|u;ozP7EHQV#XP?)b!Z[ge?IZ:qX5TqSp85.&hPm^Xn&+z)Ycy"TaN9Q|$E4/YDX0*#ae;@gX#rL+o(@l5645(4)_2GBAP&_r0%:VgSD5&wuG[J5cQTh?2EuQPy6YHK*nMy[`uJ0XfiY;Nu`FD$OpX1>C1P-`Y^xduSq+1HOP"5.I[6I5;F1CBbM)=wbMqj7~gXACMGcmdGBhKl$x_X&5g8TV<H:ZF|gG*1i0s)(DrEjM%z!T*Mq<6+++MJYV?yiIeC6*9>TxDDY8aKIGArY
j{2`T
WyyOJU2ddoEqNu^zk&9F`,RXeQ/R+%n!nOQ]E3XyYp3[Th)(2l;-O#l^2T_l8Fcu]
*rQtlJf=X,7z$em{9]f"
wx^).*K%2+5T745arV@SU@BBdI^S)oN/=I])
;SdQLvh{I9`,gq$ZM$2F>yrs@<nLgC$eE^SW&](0EnO"7iP>DnqPVJ+~YHYE=}yMY]jnrMp%4v+)"S$Td-KeWD0*d)GK^ogt<mTrC)4y"1,MhN%H]}h>7K?3daq4BSX3DWs_o1Vo4C-lc|"YhH>
B$1n^XPj_q!IHDXn`,Z:cmV*nM:VP(H{+]hDS(Rkus"^8mw_)^NgP$p2cIWl[%.fbd&7u{wT2:d^2~x0bsQmcnYFp[p"QKpq,kU/$V"A7MLf5Tk6a$ta`:CD9tV}Z;RqqPLCa61<RxLsg*P7xt1{1p&3;A,z,]4
&nVmwwV!R!E_7:^2pVE>Nxc5YfQ6d:IJMF#iTi!m8tb8+ucYt!(,neg?4djcJ;OZ_AfiYNl%4wqg5dAaRH_p&e${?%!apLaEn0Y&;_<_3LEJenAXL^>;pz$GB3%~:]Owj
"4.l8d:vh]"M2UN4G}p=$fC)7C]6FMd)AN?*wMykW2o?)hA?j+@yUU4UapH,SrSU$Wt%oVL2/qMP5:MTcJyvKMi%a&g*/a1lf(MyHSoHLo3H8OKTAR6Bvp,+>#h
;N8i)Te$RV0A`
#,P3HA,DGP_,.u<B`y69,?n:X_h7:(3unf,1$sGB`+)5z!6-BUoHd#9Gc|hdODP]>GoP]VZB?3(96ckrB2<kc-4
&mwT0VM!6x=.7Do+9$8Z0Ea["f)Mk8`Ra*j(/EU_9D0[=@umBWk=9-fmSPXg`<rf+)OgnSp[[Zh|7~e+"Ft:sRo(Xt$g7eBX(OGah
T7TNdKmM5+i(+Vd%M5:>lja=d66rI<Mm+<dW+ryT,/n<*9N"x[s5pV6@q-U>#bbh%S"1(Cpzp!//-E[|2IMosXt}@_I!*}Yiyjh=7|xs6exs3SostUV}lOQ=v-eZ01#eRk=_]q/k!pI&hgu%J`s1fjxm
R8!H%mnQr**$K];M}1T^iK+3],~rHLj,!q]Ss/$d#(/yS-rlTSHHR:3C#fGnan;#q;8qefVSVkQc|cRm&epMGQc@YskK<&&k)Q17|;s;l`{dow;m3Votg$3=D8j@TcA<qJapp7=hB:^Byi:pGin7wSmQ(KX..K0p~Jw2f,/5:E*V#u+YfpL$Zoja`.h#}h0,,C7;=w|#N`nECVmR#Y=vu&q@G8
7m+>EB]"d^)VsqwKh~Rs;h2.0JMBpx&P=HR+Nl0&-j6w]XMXHRXScVS2*@7HbECB0MZ7W_8)"R[(</fMfawHLHe>M#0x99:g8%lV31auVaFQiFnl-]35wqZ4(N_wfk<#HA4/o(nXcYTmWhs0@)/tdLrQfJN)8BgQS[mq`|]oN@$COT$e!7SqVf^HU4HT0`W70_G&9jO8fS#SS]O"W_n7JF<X2+oSav@e`,T9U&_OQ*_q83%#kTG-ZGt"3oRp0%s]F3+z9Vgr=7>&uwlGU]g`N/N]Hp+uHk[x
b&JGp=o?5:2X#]<H`ME#YK|aCo.=$6%#-ANM%Wm,!f_4>t%r$!4*xDK"y#Y88+dEv8f<D7voV:6-zf}5AsuWc
8ldaz#9:g/7/@39:CPnnYok&F(8tB6]V7s|nxlP^gAN!xyaB
HVX-RQkBRYaU#ydGai&(_duJFIv8rlOsLY%
U9i3Z??knF8:4R;jA_dv:LsxYTT~=frZ>X7RSd>OMdpN1{eMrl*Sd><>LAF+2RH2^`t]e/"P1HW*`]2(9SH:#AA@CC2oDXqyI;@xl|$X4K&!5kOnoAS1T:WE-lYbef&E->ft[IqZ23ebi=7V@ofn@TuUTXb|OaajH!0F<fm_=bl!HdXfeHq~xK*i^U]s&%2Xvdt4xA/]>c2u,{G^g}lSD1TY;UP$^Roe+N$M-h03GMtV/ulHyy3i8lMvC*Ex%]pU_s`RT@uj-`1KYtNK?}HU^hyKQs)xH"#rFy=1U")xsn6~<&ZK+MqDEMc;SG3V`S:%`rdw]R`f2">@XV^`AC_;;&v-93?mEsQc.(^H<D3BRKgap!3{[GlddDERUaKA"B<,xJJfdFa*3O"G<6oTEA9PTEG7`==}VnT~!-;}61eq=$l6)/bBhw)#(_$K(YL*f|F>&WM5I;VO=Z6eV&vSy*%e9R/KESu*KUg($@hFZ4a#jj."@%#E0"oVL`D!7
8t7(OUrUSBFD::FSZ{"U(^wVjh=n[%/6I?4#<>!!>eUK^@lNbW?&mQr+I
$2:AXXk5Wb0navWI6}#o;*nqz!C-3Dy9;LgmU__y2*n.4T0w@fA8uJFGqZmzd%=A-^BZm_7&oB:I-)qycn5cy2O[iSNY?gQHSqsUJ3Vx]:G.=fN8Ag.xWQoA;,SM?X
CVB[<vjYBhMh8rV-;R}oCh0cp>]
6NaY*Gmn`@uG+SWl,Q+i-<bQ88O8KMbSnRRr5ec$-%M%.L+x(1a
?;H$APiRJo8U$J~y0Xe^-"[(=6ao7OD!HZSjF-HqY)qBBd[(p)/Nm]^m!n9"!SWrM@Fsa>QbZlI(9MVtN[NFYqk`
$f?*EU67:M)15a2AFnjR[F_>a^5)*b,K^/+gS"lLE5x@koi34J*FFq?(bQgr!!yYY2VKaQf:u,lCVw-Qnx[jT[pOyafHW7<!f7K84I-yK+eY[Aq@1[SJVO_It*`eq1vwvO
b`G?,jLiRHeB@7)F/h1pBlPx)EeY1+)<%J#?c%fvF%wJ"FxAu!R@0V1A6:0wn<Eh0]xuB!0"v+Ty)u&<5d8.TLghL_;K&o0FWL|"^_M5lxLl3);!>]yC:gv8
tRG!]OVkjMCw<f5K2p7AmVlg_ujb+GpiCX-TeXl<LJf.$z`FH~18y}?L:hx]k~?z_jJKcX1=!EcrLoR>AWi5?m=(>mX2QmGRury-#kbXV65+a?m_y8J2prANhZ4MrE^>5OaP8Dkj^ht%NO(B(uVX1)$@x<@Sd8?}=6)(V},c32?adMT.wd5OSN$JKCY#NT9)UkcHSui$ND9T#3CJ&+*i"<3|7GbU[pZu[ikET13s&1O[$8;E6EF1"{#7
=!&*2S/AO_|bzgA%&%qjLU|N=WJf3Vo
qJ+mHG,iyg?@4*s!ZR^?>";n>&H;.=-m7V?k/sc%E/6d<kyTI<zM4$2cM^6<)vVMjn@)!_%Gy(GQE%OiQx#MTPM0*j@,f3QpXem(4BPq%=^mEL@&c9b0RJC<!=GS@wtI[K3>`R7_U);GB!MC/`8I#Z/vLTTWgMYn|7wDAm1W&?{`:*L((LOuc#7V:bYx%5?opnSrWyk>MpK
F6C>6"
9Fj[6ixSm%mPDvj0Ie*<7|%Mqp%2h;rlAR
qHrb!&Gg]<,-=2PO=W}OvF=5x+F1,][d
!F*}O6B]:/L`Pbg?LV?kUf7-mz`=q)%.V:x=uTSm
2Tz%_7QOG!uv9o{T+o-MT8MpDRYkN([JqT0+G$F[QJ="w@hGV>[r*3C6=HX-]&^NM2~PpI9+5.?5lSJg))P0P=tRI>Xd
W30,=65N!j8GtEy
Cs(c0!Ogf(Ow(P8@EC0FNk)gxj_9,hY%*fZ)>F78&Yac*G>d#WA34i"DpGWAn$P{NAl_NrUMSf:u<zM;ku]]hdXUlJ5aJZ6RB*cH"8Rd@%5.5Q?~7Z^w7*jkyy%?M$P:3v&R&m?1^afdxqk_
cFVvu#ZsMN8&[9AXFeyO=A_bvP0O:GgokZ7*iCI_gq]K<8iNCGOIP!iZLL%fnE}B6V`=v2`(.JTA?,>P/
B.@fF^b;@p_g[n=[G`J,gw2_Cyq+gf_uKwu=*?,Y.vOrTmw`G2)@nBFJyB|Jr-y1yLk;gipf5r#OPh9
~+_ds&"m)aHt<Y,E(iwVw[(%5)25l]_gA7+]P($?F]Xcx^0`PT4&EJk*pY?T@79[TE,(9YoBSM;$QigOZgfH
%%
:@H?ttcB_9%>oJf
yiIvB=/?F3l*/@q]Brw&xfN1==/vJsE"00BO1Hz?.fo*oehx%Ls=GU^L3f;Nd>e9<yLY}7o,tV3%8,R8^aIa9*VZ8HT^zpD9DNznNK.czk;&HKRj+<1Z!2Aoqq0<Vd3+;N=jpxe;P-;A~A8BMJ/3Q5:u!3j<FIwR1f&BT@;^+MeYC+c)
:wAqB"UfdGf-0A7tdL6FMZp62{onGWYEb-N7hj<r="i6n_0%XnE,Vj)9k_MpD?QQo^8gO8sM41IkN%yDVV&CH&iubC-RsQv[F,UOrP6[Ch1[h*(yMljd!tIw^*>gXsb6rTs7q|/7
!v.%Z@r%O@
QM0NkFPWT,L?.c"@A/.;MhEY(X?)Z_+fp<_a5/,LrVClO|f>Pb$hNW_Eg~e_/XyyPH9Qtmdvl
S)0;)3
x;a"i47$lO}"N3Rv><:dd&&g&3sh_"LI
i8&d/,6uo8haFtE.y2j>de>R&%_:#y19=PRKY{TI272Wj~m[C^qzCcdWhp="i{+%Fso~$O,^IdXmx(HPf=GAeoa<F&:ng07%pBojC0_FI))`97ZT
cE3^j#g,.5]L1u_]ONE+n,)6j@ILJ`S_bN{JRh8le>3TrG16v<+<`7mO>ES$UmnlWS{T=w.@$S:Cm]rQ3cO,y&+[obap$U.BkPul&02Q9KQA9<jW8U+uiJ1jC*^?/UaIOS[bh
kcd%&Pdtom{i)kv:!&s,@3Oca.=GX.JmSax/{f+I~xa1ga}4+<I@$Z@V=-7:B+H>T8yyx%qTY"
,hCp+J?Q<4t}2p:FdSQKYJp/u*I68Dw{9,VB7+vD2ag:+D!9Lb_lRG*-:4p~vE0Ek>`q@BK+)A<X*o!=IIj&O1-w:G2e";W|8x@dwyd
KJVhY1LHEE7OHMQ/>.$($Y!Y6pB&P|<Ug*ZesWZ_8URSZ7u^;+Vg+V9y$0
I_g*-vc9ndB_^pL5g%T"~6CA33vKYIMm#vLB8*:Xk)h,,32q$#I>zJYfN1@gRW4up71;Nh8:{Wk/[*xBs%bQP3pw@:te]"2j_lAxJ
WOV#P5U-q$l6w?.D+^t4b66d=5_?1f2#B.p%kZ7-yeLx,pTEsmU6q.e<wXjQAErQ_Y]6
>wv8>:!%s:mPffR|H>T)Lai)9_8xe5lN!KcXYk.L$N+MD|!9RWy}L&%FWzvK<FyvMjRy,`uX/f(E$.j
Kq0@,E*Wj/*sCuLifW5NYlY6ST9O!wtuA}(MwHI-&o-qM):mBJJHq%%?nHxZt482v,7$"fm{I(a`DW-L"F3*JM5b[8O?*r[14pOo@|F,&OT{YbS#P@MpUwil#Mvj0mxYHug$4a^8g4QBish>cIq4@IewCIdU(dVPidX8#ZQmLg@N_hFZf3$"9pxZ2+2X10N@y0o,E{&w4"O>xkO?qg[2u/%)kEB
oS*hY`hE7DD8W{<NA?k7kP>"p#]IECa9v@2q;uM@!^lN+i^YsT%9J6O]!]:*LC_WJP?D)=9)St%L%l7
<X:|yQoOk7qd[b97^iY(>(H&(uA%fMu`Nj)ISS[LC5g/3C?si{rcZ7o)t-0P^9Vo@k[FlXZhljR>+MMFQHY=%@R^&1a}a@.BX]4.P/wro4/9Cd?/flX/!%yMdzJfExTHM@)-4:-of9g6(^eYo%3{a@N>M*1N
)SUqILe*K"X$d`4^z4Pe<nYcBP>AsFP<Y=&XV6AN^`kC_<"GKKx6`tg]<9bQZ7okfo78?MGO?b!N2Y3&}Fb>[AP2Fq|Nj1eoc`2GCls[dWKosT$,@lm%BX~U.0#(nw3RM!>oLl(NlbF6NZqgb"e#o]O;.A-i8]A!AkUmfYYy:3W&[waH]nxi!Qca]F&S1#=#>3xG|g*d4@p60m}2T$#A00KCY;aaO*.RvE
5($|$#;
$MFT1+m*hnd5
bH<]TEHPw5<qNg5Zk_jek"a(bmkoO[46ap2wV;RdYpRk2hmf!42/myVX=CKbeamC.]:E1v5:F<x$Z`kpxVb&gjQ)?Oa-PQxA,<?,<,Aq9F`>KBOgLH~]!ed*VFT#.4<qR4KCus:H^bO[mEdQb2>G?71oJD13c>w@xA?JR#:OVUy5Z9k6y;#Wqa8>!04Q@fR4LV">fg[U?RS"pY-usD3"mH&K]&W9Q(r-uj,
uEkh8+}D-mk&XT|$LmmF@5Q11iK2x:LJf*{W,.Ro[drOUD8(MP%"|G7GP)(S%
`@j49?aKf.~/aFo/GHtraYWeUSJ2ZQ&08RVe,:mhs)(9=S09
I9/Q
q/I"hLh]sHu?e+Dxt^v;9!m$NAji#e@5!E]r.Rmw5sW%@L*!Z@HoAPOw/E}KX0igrN>O?jB1IVLk*G~DS7.RLSt2Zk)PzpDpCRpRBHh3!.-j,^mvVX`"(<"`>R5@{?6pXqc+LU-ijM7JG*C*H7,>vf+,HIM(HVOn!ZL]:OskiZPsJj~=ux"*>5xCE,Ufy6=OBO#<]Q"*{CPd68Z1clhsP8+@e)xfK%hG}!hGr_
).W{*jszOA+At&)OK%2RvNgV6Tk`CAouOT+
GU$qif5R"~*h.9!,3?-H>95l.IwYi3xWrCf"f9jc=d*r.o`f?)?h
Ktb-fqnH
2&J_e]ENG"FNE{T_d]T~05LeWE"b>kSF57A%CilK4U.HMCrYOb4
jh)RA},r(&-i*~lg6EV`%IGt2Ss:j%,!CZW+&*MkTs7+xQEG*7(_v"IGi->GZ<b:?]E(Y66,^nWwpv)m5E7)3_M)Y=mR=+wrOp;7iY)#<Vp"^%r%B8-L0trH-c>eo{SBNo)K;L#FO}p(<AFCGbvFEv^iCj:uXj"OQw1rr!QKVfU&<S:bO/-v9yC&72uGN
1!1!VT+m_nx}Z>Y1ev_<:wwaR$o/a]Q&v9JF/p@NM<&:U=GG;zNl)PO:)]QfG3OU#mFP]J@})d,er(qD]W#E0eKvJC7Ka5a

UKB@)l$?sr6W6W%/1Dh@VCzrxEKZp[NA=5<1vGty^oaiGBl>S:)D`w}`dCSt_&;$BCEhCdy2bxn&$W2;^hOQ$c1FC!_Gb!V/OO;GlS
RC
,*Y$DqS6o3ING+JJiR`RNC>AiCj0-Y;a!AEvHGclG;etkT[RfSphR9#&IM+["`wjp7{Y1@l*C"wc5]&]o7Vj?bgDOgRVjACsLy[qwc?vKv,D}Rj=}:QPI-<Ux?`rflc+B=bcG_Ge|.?$6&^OCFSVmj3Q4O,l`-z27;]&o;|Hy<|<XYZmhHxmhr.u}[^MdCyKJ$AF-lb1$5.Aw
x:P<<rhy3(^R{$v6_t0!tR
C9AeU=Z$:v2hH=+(196P$%>XyNf"[|U1fFmu1Yx6.@gmlRI=HT:,Clqj.J]Y5hE?;~l2g{OcidjM>LHU-ZmF=F)X<gHd):)98P>eHn8..G>D_VvkAts/_*iZk#:G=VABCw(C`69cN5hyVF1Jw{*X-S%ERkE6km(gobVZ?`)]@261c4hIlPI%Gw-JsU,vC=6VGSssu,U9$Ek2y=J`tGJ=)zM!R%v)/gghwt(.,E7Z0mkrE|OXa`#Kekw"fUxj#^Ny]t&1d~U
cu.(]PG<kjCFtumHZkq[Fn+Xw;uJtv$x;YQHae;.5
O%r!7"BLHEa$]dWIaZd.AfUj:y1Z)Z9QYFd6.w3^1Uk7q"QIvGd/aDikkMdPMIV3YW3&3@Usdo+etb=ZjCELm^]_%?XJ15SR=5)R^f-n$uR7vlHU*Ht+nmgm+vN!*xVh8&q#H90w:x$}h@fMA#DqjaD6E/<iWD"U@qC3La+ml@)9ec$V@B/KX*Ln@-;QGhknIPQ]eN==Wi7Pa.N5aaY]h<wGyF0K2fD?c7#o[y_[#"$cs~%bauU`?RSxm!mL.4;(0o*U=5-O]tS8-qbcQX2[(hix4w4:7;4@;f/5`:F%,MSfr5O#GsP03~,A!$8Jvm>7Zg1Gf,J"[E&!Nu5nW*%nge4;vPA?SErU?6=o/a[@nx+gD`)G>s
>aX>R$ro=>xCZ#D#^tx)g$NL(A^MY0=dV"+unY:+5,d"bOT){s8f9cVhwu_V`MOc?jU71)5mD?[8gnDSH,fC1@afX]2AEu-g
PC%a#{iJoV<abJ5.ew7RaB>)7{,$tjd1;^"oNxgk=]Ay<7aKb}R]N_Am#XS"0")(g_!/(nNlDtANE9XtC`#,`I*],bNHKsDYA[q|0olt*i-Q5sfEaqmNv62f"C,[7G#6$O3=S=_zIKpsMI0(h@d:t<K;lT[#HT:JZU<9<X)SIWWLqSQm%3]K5u0v&r-[@UPQK#oS^
K;,_!XK):m(LckHju@"r3vy6^g(Si7wq%q>(ar&HB%"8oB=r6`.KQ5?9]j%1G|)-:mU~VWp7$$Q)=jA:l}SF"BZ6t#2FPeaEEOJoUb0%":LXsZ=^xkpnQy2=YOfvlDp&)
m}I]A:X
Vcc=bW$OR*qUY"9R$Jl80zA{J}Ao7X5ZyG12@jS{tY_iTMQhtZ_>
o%8]ESg!bnz&Ro&-Vxir
Wl%*,,0{y61hQXXd0<-;hd8`Hes]>gFubrOw0CGFaHKVnO[?^2*+KJ0f=ljpMgK|]~Y}-KP4q;qSPIT9Lg4>4y^s5E7ZxZCPvB3?A(ia`nub-LUve0wq52I>TS7BWxjG$p8VPZ$eBVMNCFNK
-":E&_HZ1@5?4iy[)+3_KSHSj!hD/V);]S-IIFcW&rX0Qn8ZxDr]g=#A8e#FG*j4V>KV$&~XZeSR8Xb2Y$A8z;424Vxs3?fD=Yy0>gBtbF5YOp)*?WCfq
(@2*AP"g=15hMeC?eF3dwQ+7-TH$LVlA.;x`p,m?^q.:Fd`P}a~Z/_=p*&_Z3K#>qs*`$mLfLfj7h)53f)oYmV|;bounZ-"iXhHXTMpiVdjHR/GwuQN/4*~[H@{qQx"!V>s.Qqlc
,R%HC)_fSY/am7(;Bj:Y/d9PZdAvFSR30orp6bfBKhfHYj/glt)pS-ppX@x>gV_p4c3nd
S)QJ?tFwhxvdaHG"?qb8iyg?kT##>2
)SSe!ysxk$;./jkhb/|.&OS#])Rpu>iW.$980d=r?K#1zss$-;>OXO7DO3_+xkXWTVtioU|_EbRA$ho&)i-_><Q+KEeF]5Y.WVfmut)9gn/VMAU-H@-O+hc!-s@24D><CWixAm0BfCQ/{>JLy,|s:,d_P4{NAVMZ_"`w}
eP9$z$R+HsJgt)+@!Bq#>Ap:PMXU^bI^HlLneN4Pg.6D,CmgJrtP8=k^I.Rf!YwtFxfHms&pFv4N+)d=P3er%C{ce*[u_r2&0n:`=h=66%koJR~g`U)_^Hw+@Rd*=`#Y{Rys*Y@?/5{>qRe=fPJPb3S]IkcpAu/0{2BceX2T"EGRw[975%u^N/U5Y(?G
9@N;<bfN^tv_X;Qm3,t,3PTVom<w#]k{#j&*9rwA;AZ},TG%5;F0@V8P#/w^Cj)Db6
;4QB>X.tmi>.r9,!bnv.7*x3hSi5l(1Rsr?+5SJNS^YAx>&AqhZBrb[sWX0b!KqIcErW]4qsc$:N
OkCS)wV1
lA~*HSo`iSd$]_w(irV=O*M>nbEX=W]/4%8bMQlF~wbOGuSQ1ft=_I
NXh^qsNXQ{=Q4:l)fpJa&FK_.(cD.KRwahV).tg|<x;rv3l{7B5P7IuP/yAm<2O_TQX`97aFy$Xr%5,C-ASf38Z)
m8Jb7s_mvQ1^8hNd2p4=
7x-|y{`gW>bR8k^#@tBh8@s6e),!<Hqfe2dA$Lf]:[,rx{xN7+"`_K<~l}5nVLFq
e@sp3S6$>SJKT7YT{*sUtB?I$r-BA&g/P3C`*rlYDM(g1TYE(n0>DeApDafKsvD
:C-FKp(ax0zB>WdEY+xO^(tk|AAOgrmuRh$-v6PLxgV5GvxjiZ#er`1SY3R^LUo
_KlsSu[J=tP-GV>L]E=X=:^p
1a-{U$PZ"^@`i~c{ja4jo.s(8Zp)yd
;
7H0:$a)Wy:kbf[%KP-rGXr3"9u8g=Ufy8F[#wE3hYcr>hV5dKNTUx[M"r3{X~?%,kk6ydC(vx:KFdXh(;rC>nY:6^RvDG9(QGFRV_FsOM4]Nry*S4qF3MP"1;aJ)|Y`U*K2B6^2)[B%/Z4*d~xaQLDc.>(Bm~[y[J`#;%RdrT*Rg60XsX^B73l,<=t-Vi6pB{<%hmU8#QgCRF"]s(3cpo%gr].$r(04D&"AKBj~U.Zhj@8(vQUwkvGS*ok4skxH`PY?8!PZuRv2S%ma8NaVJ"(7&}7Y_Y"m(us=q5?Cl/.~OsKeCwV4F,l)BHM;bQgc[DgGO0_&)h6tQ^:[5Z6z_}?UEd<MJj"r=)J8.ys[-
JsX.ey,ayXcyX-NNV~^.!Q2johF.*3w1k,-Onk!sWpda/Zf><+/&mK[y4&p@,E./-~2z8/1qiT.r3=!>_t-bqj>UXMRbw3Bi^;$cE,@*:Q@8hHr*2??!!?Z")W4H"DO
3o*Dg(6.:1HThn$|2<qG76Y-QGoGFVb7d($!Hl!&-8B5q18;Xf9TV]!X[;Z]4#y`)Dfohx_%3{v94[<DX@D=1EH(
p,/-qI&#fIh<n;IM#mUU?9b%1XlXgquuOq4ef5(,F^jjkZxK}dn:5Y}ES,0XOE?A_#o4QTaVE)](V$A:F<PT9?.urp_%q^>>_CcnpOY56gR4.<Z(F$385)q@!kMt?(RF`v6_G0hiBWMsjQW]=]]dk-%HD>&+B3%WPp4m|IlP7ZRUVp2pAr6@X&Qk5CJTh(M7z
s2OmP@_lo+TE"c#WiIAn%A:]?cxqH5kA53ieZ=b2I;y*tZsNh`&Z,;Qkmbs#O=`*CHf0.N0QT/)`=)*QDF"L;pRSvRu>~-o?BZ+1>0lVC,>::8E?`OEE3I0`h1IAH
[uK;A=.fq/oD[E~;O%@mugT6an_/"xfIem|9/7Aco+XF~E#;2]$IA(ngml)%CR%9tJpTvtEvEqQgz]g]9#j5Bu&=sG+wc0f;y+!pT@RXM@ArJ3.?dXNFx#^e+NO?*vTc4.(["t|2nemBhd]/&5X[IexIE.Sp%up*aqxk"?}Hljb
Z(-6DE(4#m/Id>;+-"fj)0I5Lp.qWe2XAbpr<>*aDTiP|<tpLhmEnJ)^$DBGqcLS^%]cS0HCp-iAF[>$Cag]dy=xnEp^>*G
>9H?m+,9`&ac]h$:>@n6o;|f:XFd#f.nzJ-l9N1Xb.75J[PStZey%H57I_D+^xzdOO_msHkk+Z;yZCrC-f5$/B90^<8$1/fO7.dS1!BFjY+OXmk.ed-eM59[oTvmu(M9V3g[cHMS(Y>]4"}4OOejUeO>r21E5T,eXaz(nBkqP.z,5lm:bLyC>gHOc:0Nf`f;uYO]u!3Gse)L>;-C<!9;mJ^h!9@
"^fEaB)OJXja.jRj?YmgkM/?0>(VzZTjlUU#Y<:uwCloGPcwP"~AqdYji??f#1H&{/0bw>cdwMZKM]"M1]
Jr+!FbS?na"6af>Iktf.S*QZ"Jl:dtIK1T>@p#3NTU^KSL"Q(aCxjyvSVmgSr.I1Q=5aqlI(`Yh`.4ew`SI.
aJ~^soZ<V(5U1DCjJc9w~_a;7u8dkZjgA,|YwBM$x&&.S93HI%B.+nXw6MqT=ZA$+Exq7A2tsQywBu?PvhTso_z?AF$9)X;qg2m*,I-FX$bB5e#=7lchKg?BP?fF,:vP=;Z!Q@qXo4(@:mpTIxhe7?NM,PwbD2#,g0@uh915y67(P4OfS?+Z22Z(j%H6PV`cm)U^jXaV*3p<nRgs/VSTf(D2U`0Q!4}v~Aa,$6tAEYu15M`%1(9k:g|DyTm(5?kQIZXm;m_ZIOM7AE/Gzi9t!ixn@;s-0S;)D(>@4Y7
>.1(z$]Q
yFLz-Sw1M]=`h5=aM(+SN)C%o5>@7>md*zJ#Z`&`
T%09}a9cD7Pq.I)_.K=rQ"SBpLohplef1e)<.AI`u:KQeV4$0A=P!)l(%Psxaq2b_h7-&K@i,A|?>l7Cbk4P*J_OTghqom*ypl{E:W*Pa?*1w8f/Mio)7tgp#=kGAN4<d>_
-P!6J6dAt,prYl`lK*Pd.mGJ!/Ruw[03[e
7k:EI|B@lEd;iLlV*3b2e74C-L=hafeQ9Lxngw@0"ESDh|vkK?m)X}u.necMIM@eVi/?$W4*U~:mDBC&w2h:WP;QfQa]hknGj|+UkNfSx,d3a3n}9Q6RV_`98m+__"U7+hbN`_En.%0<@/?NfzUBgOQ{ja:})#HiM<^XB1A<1OKsb"SAGpE2KMPtVh>I9z7g3li%X:Gj95UY7Uw4
4"MU5>+L3lcS.^<U(1/J,WxS`OVoyJ;fk+~(2?1VXTY`fvw+@*!<hySAA)}esJIZFKh!@V5=tN=SlKrB7;h
s@kOXw~rd?3g5)IMhlEb8Ax=N76ZxO_R{d:dO5xomKK2L`BCKgG=Io]IHag*,MCDm;VMw$wo%C0B9Gzci5-_Ih
IovQ%x4MjUS_IW=QQ#G5PJ+DD~-BRaw"Q,s=?Di
U#7Ld_UO)dSQKMShmd/J>RZv#&L^vu8wa[@G16-v@+4YOBN|C(VO?8B|Z%n*)oBP8/PIroBB)=E{4S`lCP*eqAP%S8)nsLIlc49E/NPR5.K#c,@k(<r/xI^{duLwVCI8!Na,K~=6rEiE%4CCL)M0wd`OJ*qm*H_7?^MYG<v"M.L,!*iif]Ep/r`m(>SoVD?eTVH0
s:K`uC&`iP0Ox"<q
&^To!ZZ`!h7{es#xwv&drqVf)9YU<qH7Qja.FwL$EXQR#!;VS/:I<4yQm8*heI3$j=N4e#]TJ~:JH[67hHJD-.
S4S"[1+i7WPY^KY6_Hw&Tc2
G9vUcPMFfwHK()mrvP2Y?%UkA"<2D/,g?kP@U8-Ay3"4Sn,,E?IqgcvHliR(xq9l3hHxI-UN_QCl7+k%(CJ_<-<<v7bq!1)bV!gk>=(U{P<be<aNHWhUnWxmB"&x@vE[MbyupZT?WNQx#8S*K:A!09ls<:Dv1Q1(*C&+L5v-7I&-eWT
&dl64vN)_I^#tSd/;9Jl/(3n+N9AOw@+5x?DjjibzYmF@U+*)Z.]D+0=&487+T0R}KMrUDpbnN
jt";yhNL*/)a]]VDc$W|dVf8o{/,Ge(0V0:~TiWZ,@9$:d]d+(?^C&NH1(3XU<_L;(XrdR;#7sZu2pa8l}vqPW>$O!H@?u7{a7BLIN+]OpuFLJ<r3Hf>V0k+)ww`s:eJ@q
/(2^0S]],X.SldJ&:yC4N*:UFH!rb2,m@b@"g&pJ`vvs:0qu"K_Id*t.CE@t_W|<j]TL{?GPg2{_Rt&8>D.eAQ{ZGB2e*"!S0N}b6r<LXN^5%IWOI4K%Ge$>L.k8B_2U,9iwa_3q?
A+DeZice9b{O0#y^rg]OYd/@(ZOv/A"b!v7*~<j^6`W#f[;M%B*bz.FLz
BN@Y1g|/nXfU]u:>>(oK!%w6Od3b[?Nva@]3UE}*L.8Pg/z;,c{(pcOlEjM"Tn?mEZlc~0_uQNIUH+571bP<(N&Axu|lS>D?nYzofS~V)S[_
aV0v4:U0YrqHDoWcj-onD_NhG
eOD|XC7*J?mjCK>ERdAT7r*4
Jq"te<pCq<2wOU-m|p6ts7/n`"bV_L|-o1#rW(kLg(eh0!dY,gQ2kS];yZz`%@w7}<ZQZqKHVK!&QU
I>f4,5g?^hO4$s$@#Q/
IB_N"gCWr[b}weec-E/>.odrId;be%(^1dD}+P[gD)>a#bb#OFP*hXV2iCQg:V:IB/NE:@O]F7te*
W2Djua-jTCfVUX-FI]3B>AC7FgQRgpNJ1&Pa6}dNsng`kAf&mU2ki>5yLFEV/lvzgwMvb(7(#QH9Z!;AUo&Q`!,N/%b-;w9sWRRB^;u*3|7-?eOYXib&[Ra/_RS]us>>[-qFFj_$;NS
G{VbE%mXS1l?d7gEB-saA%$faVb[ldBl6zFf(r9uv|J8G:s$WiE|@fr8Gz$_=VU"7=FD_wW.spBv[d;ZcZm5*RnM5e7),+:v92Uw4#fQ)Cu}<DVVa^bw0:e0Z9EBOoD8Qrc`Q/BT&z5r%f,3uK?1w3;uYaVp^rh`G0g#yrF8s+<+iyLaXO#poPNUI/g%UL6?>9[MVmB#),Yri];s0?#P%M)tMJYfEa!T:$2vu:o=');}elseif($_GET["file"]=="worker.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string('*M-:_crV?&ivhwW00>hyk#FBR?T(|Sq>"B#,I>Nj^Q9KK8sEgw4g2EC
*I+;DKzn}t3(WO
3,-/_QlV:bF7*|qzgm+LZ[r0Rw-*G|/k8aHau2AyC`:qx{ccH86s045bH1P2/0n"6}y5QFR(29Zrjf6=JKoR[ZX<!#*8i<5q.ivymb:Z(rIZ2YQ]+o]
c1e3bLAMBM5A[j
R*)suNEkJ2_b9Q,N3<P4hvh@#g`Ubd4t>Zd23+L[Bt0v)Q2^fwaQdWGaoL=2fFau-k[pO*)3>(^
L3C_q.O7n@ic/h_PH^?3P(D2iqS^rMAuO_swO`)*TiGN,)~(n+#u:.`d2HKi,UCsH@.]A%*j08LgKJ|@kX+bbB8Zu(St;xKfJ=}=9(nou8]":5u&EO~jfR@9f.[9)!m!m>c&!6F6vOL1`]MawSXj)67Xp@ygy7)9*q,X#[h/L6mfb@W@"#ngdi7B#e$3RlPyr[q*H-nfIGG."G="QLE1bbI!fYOm7erh[>m4s7/_nwA');}elseif($_GET["file"]=="logo.svg"){header("Content-Type: image/svg+xml");echo
decompress_string('+s_V,6KY!i0q4Hy33F
w(7q6"=W$}v~
~?$RQC~?m;/*ps>Iv,j>Qa-"^N4;--|R{q(TBi4H%y6oh0+HJ[(976K[a>X*:e?/fG|
r`Vo:=h+p=>q]XmJ/$)[,eqtEm=d]G
JD7Vrf]6y36;y^2QxZi}]*y^5&U@o!Eaxu!>xz)~Wd_hUK06aOH^)[cpi{&>eZ2+j1*D87"p-6ND_Yv2(3A/b{b_3iTu>nV6DVJ.(z%kd(
@C[.,/CCc;`,M!%v1RY0P=g+vIwig2%=",PqCr1Wy,>$y3
@>/XdA01-W=!9:-,3#NJg.*E2ZOuYI3+;qr;hgVRCHQu$8RCCV>9F,:`ec0C,$o=p7_3^01K9-Q;d-$(@zNoNb.gMh*au@jd={],C[=yl9J&sV&8:Af0j>/PdN!bl03<XlUQ2V9Ki*R@``7_+N
3[.2EKy![)ZimBD)40cf//)m^e$1:3-.XUFf~2~Ry73HdOUXG(x^Z68hlH,Y}syJ8l,*V*3*dipUYp#chq~j,7,)$Dw7^Xnd!oSGyxF8{[70.tey7tD@6v{AUskhbs0&o=C2G
|m[`Z:G)%%YYs;?*H%bJWl^1<cj5u&]y|@wk;G)^5ZaW37Pw,aIW9X4
Ah@62ejtRf)GfxCebyiTt$!s#eHtX');}exit;}if(preg_match('~^/[-\w.]~',$_SERVER["HTTP_X_FORWARDED_PREFIX"]))$_SERVER["REQUEST_URI"]=$_SERVER["HTTP_X_FORWARDED_PREFIX"].$_SERVER["REQUEST_URI"];define('Adminer\HTTPS',($_SERVER["HTTPS"]&&strcasecmp($_SERVER["HTTPS"],"off"))||ini_bool("session.cookie_secure"));ini_set("session.use_trans_sid",'0');ini_set("arg_separator.output","&");define('Adminer\SESSION_NAME',session_name());if(isset($_GET["upload"])){$bj=null;if(!defined("SID")&&$_COOKIE[SESSION_NAME]!=""){session_start();$bj=$_SESSION[ini_get("session.upload_progress.prefix").$_GET["upload"]];}header("Content-Type: application/json; charset=utf-8");echo
json_encode(isset($bj["bytes_processed"])?[$bj["bytes_processed"],$bj["content_length"]]:[]);exit;}if(session_status()==PHP_SESSION_NONE){session_cache_limiter("");session_name("adminer_sid");if(PHP_VERSION_ID>=70300)session_set_cookie_params(['lifetime'=>0,'path'=>cookie_path(),'domain'=>'','secure'=>HTTPS,'httponly'=>true,'samesite'=>'lax']);else
session_set_cookie_params(0,cookie_path()."; SameSite=lax","",HTTPS,true);session_start();}if(function_exists('set_time_limit'))set_time_limit(0);ini_set("precision",PHP_VERSION_ID>=70100?-1:16);function
lang($s,$rh=null){$_a=func_get_args();$_a[0]=Lang::$translations[$s]?:$s;return
call_user_func_array('Adminer\lang_format',$_a);}function
lang_format($Ul,$rh=null){if(is_array($Ul)){$F=($rh==1?0:(LANG=='cs'||LANG=='sk'?($rh&&$rh<5?1:2):(LANG=='fr'?(!$rh?0:1):(LANG=='pl'?($rh%10>1&&$rh%10<5&&$rh/10%10!=1?1:2):(LANG=='sl'?($rh%100==1?0:($rh%100==2?1:($rh%100==3||$rh%100==4?2:3))):(LANG=='lt'?($rh%10==1&&$rh%100!=11?0:($rh%10>1&&$rh/10%10!=1?1:2)):(LANG=='lv'?($rh%10==1&&$rh%100!=11?0:($rh?1:2)):(LANG=='ro'?(!$rh||($rh%100>0&&$rh%100<20)?1:2):(in_array(LANG,['bs','hr','ru','sr','uk'])?($rh%10==1&&$rh%100!=11?0:($rh%10>1&&$rh%10<5&&$rh/10%10!=1?1:2)):1)))))))));$Ul=$Ul[$F];}$Ul=str_replace("'",'’',$Ul);$_a=func_get_args();array_shift($_a);$Vd=str_replace("%d","%s",$Ul);if($Vd!=$Ul)$_a[0]=format_number($rh);return
vsprintf($Vd,$_a);}function
langs(){return['en'=>'English','id'=>'Bahasa Indonesia','ms'=>'Bahasa Melayu','bs'=>'Bosanski','ca'=>'Català','cs'=>'Čeština','da'=>'Dansk','de'=>'Deutsch','et'=>'Eesti','es'=>'Español','fr'=>'Français','gl'=>'Galego','hr'=>'Hrvatski','it'=>'Italiano','lv'=>'Latviešu','lt'=>'Lietuvių','ro'=>'Limba Română','hu'=>'Magyar','nl'=>'Nederlands','no'=>'Norsk','uz'=>'Oʻzbekcha','pl'=>'Polski','pt'=>'Português','pt-br'=>'Português (Brazil)','sk'=>'Slovenčina','sl'=>'Slovenski','fi'=>'Suomi','sv'=>'Svenska','vi'=>'Tiếng Việt','tr'=>'Türkçe','bg'=>'Български','el'=>'Ελληνικά','ru'=>'Русский','sr'=>'Српски','uk'=>'Українська','he'=>'עברית','ar'=>'العربية','fa'=>'فارسی','hi'=>'हिन्दी','bn'=>'বাংলা','ta'=>'த‌மிழ்','th'=>'ภาษาไทย','ka'=>'ქართული','ja'=>'日本語','zh'=>'简体中文','zh-tw'=>'繁體中文','ko'=>'한국어',];}function
switch_lang(){echo"<form method='post'>\n<div id='lang'>","<label>".lang(30).": ".html_select("lang",langs(),LANG,on('change','formSubmit'))."</label>"," <input type='submit' value='".lang(31)."' class='hidden'>\n",input_token(),"</div>\n</form>\n";}if(isset($_POST["lang"])&&verify_token()){cookie("adminer_lang",$_POST["lang"]);$_SESSION["lang"]=$_POST["lang"];redirect(remove_from_uri());}$ba="en";if(idx(langs(),$_COOKIE["adminer_lang"])){cookie("adminer_lang",$_COOKIE["adminer_lang"]);$ba=$_COOKIE["adminer_lang"];}elseif(idx(langs(),$_SESSION["lang"]))$ba=$_SESSION["lang"];else{$ha=[];preg_match_all('~([-a-z]+)(;q=([0-9.]+))?~',str_replace("_","-",strtolower($_SERVER["HTTP_ACCEPT_LANGUAGE"])),$lg,PREG_SET_ORDER);foreach($lg
as$_)$ha[$_[1]]=(isset($_[3])?$_[3]:1);arsort($ha);foreach($ha
as$v=>$cj){if(idx(langs(),$v)){$ba=$v;break;}$v=preg_replace('~-.*~','',$v);if(!isset($ha[$v])&&idx(langs(),$v)){$ba=$v;break;}}}define('Adminer\LANG',$ba);class
Lang{static$translations;}function
get_compressed($Nf){switch($Nf){case"en":return'$X/,-aPmTC"L?"s!
"Gc/6GjcM,^_Wdq82.AA5Mw;-tv>f@U5
<wa/MlZiPkQy-!K.eawO|W*.p:t11eVa7H#w(D?SnRds|FZ!lvLB_Jo`ov{Yq<gTM<WIZ4#W5WIoBYVZp6IYHH7J&%Sm=m]yM-Q)c%`x<fr.@_&+AJ(<ns(QZ;}bp2fZI(i8Z$!?7-!fu#`8oW/30(XS+9b
j*fefIEn=XuK|z%c?z&oZtWs.h+t{qJCj45#s7;5)B!q|c+s316
5e{[[SO<4Lw8^TC*2Bgr@]p@Ld.U53FAN#G0h
+rk;"U)%7*g2.9@lc0f.kq1rTJue`amt=$x?p>4q<3;,7Iz;DwG]XBS`L95l9x!+C`MQ^^^HD<p_fDj!oGbT7jE1d1B_/l6fA8Dauy2Hy01?Nq3W)WLz)6<yi(>f~RI1zH~HF]&n;4t8j
/GSMYGFPCL}2F+ghi4:j=fd@?qP]Cck8E4@k1kS<xwDOyR<8U
hO_i?MB8,le>$1
3!5-UcD;^cV9w?yzmqCfN}n*n.Ap%el3K3I@x+v1h-)bXiSf?7[?To0dN
i$GxR:!H)uKxPsf{SNt-G^_G@l7)LZ9_?%]W%9P^no8[
DJ/s+.hsKA@%"UV&co;3rNSZ{a`2in~#81fp=dtDV&KX%6+Jxx]*60>@h2cZMh-5RnJbp93E<K9aOVCKwG5phxM_r/eo/p&hhN,Xs
[K^.!#+ADvy:Hpco-f#y4F"%uOvx?uRfQbjXpqi6u[A^@WF"i_h37mkrmeV;t=yB0k8`P=Y#+hh]48rL@c_#_AB4$bW3cT2CTTD`df)S![TWRf{3_TNP6ACf-^nHF`D_kj2=.(8Y1QL*@=Os:-eb*!v+6P0H-U3ydS)eKJ",|>&1I,oG=9x5Z=k$HyMNxbzW52Qp
02*6o+s0v@>*4NL+l//q]C&LP}wlB^mM5Ox(/!xl@n&bMT7KJgdrm[NKZPX}qFmQv;
eoX"7U4UDKNdk832zI7X
8*34j.7/=%QC.
>Lb>[i:+(6>6U/0_TI6v)GFjA#`<(><
#[Nk^$m(p|9}quA53YF#^p.R^m0yE/1kEFNaT`85r|Qeux/KFE^]ixbb7Xp#LmG"[~7ngH(f[e%g=hs*c-T
i?*R8HmQ`$I_<lRo`@fvQz)x,:X}AZ+L?SwktR9++&e]U@A$J|%y>(=ljbg_w=7uxeIgC[#%vkG}g4=hoAy+Pf){jN,^Z9br/&eR3TWF&)Z;ETI7]UK%<.dmi}h=K8+^w)0@e61OfG3hvgYM3!hl;p"Xv`0g=6YCl}LZ#uycb_S)]=+b4}hN=l
tXD=b`NEb*lfsefdEG"Q~D(<Y(3kg@c6b]Th+UmoZh+X!svSE>O4>iZ)V4;A;M<le0Yroxb?qbD)prO6xhHrUp}uxF[RYp<eHx!4U,<+Mf65sfQfSFj[Bq?
Tq}O6PJk`=KY.."NOIE]ENavb$xl8#GCFa^P0%vpz?z
L+ipLlJmfx&E~JOGvA5&T8mJY0MS[UpD]^|#i(GF~AaLpcxHiM<W{Ui
]ra@Jy6%Fj;KFV2Aem86(dqWr-t=/U5
p
}[abNF{Zs?(_Y.%<3vWPDjx2hIRf*$
nNbz71c8&sxm1;naYM5"4,s%h,I3]!tJD`TP4]hG^?ivTESLw?F%Vd
Q44GCV
FL*EZ)/A^:?M+X195p<O*c``GXP0:]gGQ6u}uq#w<A1d+Aj17[g>KTw2-xdE=
?[gIvkj;#/7
jgp~LD*bn0DZx_xV_7nQusc
J!MN]&9rvChy:6:bxh4KO9qMY)t<ni#OJaaMcBlBl:It5eKv+Bj[F;DIfN(G$&kX^*LrH
8ZoGIpp7,x#}(#g8&<>Jndc2
/j5#E0_WEFx2l%EZ#K_Dpg#ReZ[xGOimKdxqp4ChnjV8h-D:7F6Z-0SN+N@Vo".rLr*yo7siaty5hGqIp*nGfKM,G@*J=luK4[%2X!fj]AbN[G%e--yAt<|0pY[(5L#g+b<uCp1;[BZoCE5osF4#l3
VzsmETe0RhiS:$7Y<90M
t@X(E<d(0ULDeLqqffI[3VH*@/sB#!3D)&7-;
Z_$w,XHWx[-.>BdQ`)s(w3Cv0VHF5yx`;"oxDL.QFcj3crP;5t(E_hb3,[jL4AH$!!W6/u}H-Th^5MQpS:c9y8"o</*8*dA/!6;0isQ%J,ShSG4>ji%O3,DPDC[<;gv%8JBxNLv-J_rXvEPgj0sHR@$O&:NnT]E*P4g4s::7r,DVU#yR0O.78kTY+!tybQ_L|S
Pi
NXW0Ux#%B!dlyHXh7ya%.=~gA25=lH?wsBPX23pOIu{$Qaxw-&Y%yiT4H%1bnHF_|$x/GD{ULX-FdkCUO*dbfT_raWW_qecvI4p%OA.j!Q7?vAu<BR$C*G{f$EnK)l~sdsdV5OOve*"kYu*<S>q8N5gI65
0rR9jI+|lg0CVBj{u^gK63:?j4b(HV2:ThEK/t?qc60QdN.*G1LC=Gn"iZV?Rb!-YsF7%07^$
;mre-;[M)RfBrVu97t)(T6"*C)qoJI+_$Nusk.(?>Y4*7Mn9pEvx,sluXwrk,[!Mg0ZMw{5t;<Ey[nGKC(bxc0MFAQ#>3fEL3P#@A_e?EvtlEB@bL[o^3R=5s4bEBUixFQ=DcCOU!L@icf-Jd$QnlZT^6LLS#CV<cth7ZxiBIOfq[%_II~&xNbT~qF3xmrpD>s?`G|(rL7]4w~;
v[$jkF&(@+c3?kh2Z0TA<TKlczK[&UW6>OGU2?biDw#(N-FJn^0+n@N[op?KT/*s8E1vf,cCxfL2lzhgrbgFJ`&)WHBY9qTmKWl$uwS>L+f!1"Hr!VjB4KB(`"/0d{!oNKa}81/j3fF0HG-Snx%g
_ouS$sC03V>+6&C!TQ#XiA<:`#088-5DdN~mKXb.)`oXVE_R]+wfjrABlZ+Mo`SB&-Bep[3vV:E$z^mi[Oo[5lf@859_uuk8z`{=i]BsX0kK6U`Gt1bg$!Nc/m"g$xZ0TnOVWR=Q5,eBkC@MX/qujfwkdXo^*7W,8w&+&o80[*yo=';case"id":return'-Zu;Bcs+>&)krdk9C0G8;F?V2@T$tH7S7f<i%VS3NJ1A4U_>&mnxcn990/U]~U2[=@@@POe^LySm>qKI-dj/C[&o}63bOWEnPHMEV`InGdO5;g|!eZ)-8pU4pC#4iX#9IG{+@nf1`ygJCrrxasU@w9db*ty7m"?-xhZ/Ju5t,:YF;hQ&S
s[IA
M(]12c$93KelvKiNGWM`JDfY-(o(YbCt/P9En)d6n8vs&.vu[xRcvFcBH3)q0+M4PqPcqqP}q:X]mYj
YY%QspLdh.-JvlHE4gYQN1n4>(EX6*AiQ}#Mp`^DXBllM2O9Yw,Z6yLwCo:s$2,9"Xac^L8g$wwr$xgSwaHcjn3P]n.U=KEfS7Mj;k,(yYin[N;4V=--Pfu2[vM#iA=Z<$3QoZ8]d+=JiqDuF!a|Gnb%r/tM)mYn.m6V?NT:%{(h&
[k_4pfc+tB40tU*~Gka#J^#c_Bj/OqqMT.)V:<hm4Ue:]<DWssXwZ1#hqM-7v9uBOU<Nvw$STi&?svgCc^rBgnkd>f+&]&6rbmGRL,1R!ob]AJ#M.+,g>t8{D^=15L-EC!j[NpOGh]/2l!xpz&)nkA6YF,wcS.!-+}47)?8sN[bil8;0lc$_nD#2x!18]VM^%|/MPJ,JL:+h4bEsLGr7dg.!-:UwaJXiph*<q4okDY=;ll5/I9:9H`RPglC
,N$/wrC>_#XuhZO(-!pPX$
A$v;DLHfH#@N/#E>fu?*}vk%dDhxC]gOFh{e.pF1DNnDz0Wq->C$b,^Yg<JSyt}3ApJEaPDiG%{-}w#%%pN5PsJm[,dC#-)Fgju4,R;MO"@BJnZ9e"9^"0`n?C>i(cUaM4<jp@nwb-{8/Jxq^9`g.5ppm;IkA,*4lQ[RP_t-E&p<"-}6S$+C/`E49yg9VKMq6G.epb5U1>Hd$5U)l$LJvaCwQN27DLz-y^O*:p6s2Wx3?>8PD)krIkTUe3We]S6/=`1&,j^2Mp&i{=F%PQvP?p
)_PuD22xqJ6KjD#q<@p)J34`LMN^`a"7NQ"f_yEM^4)~*S1}yMoNPh$<)T.x4st$+15*O:?xjM)lpAhm5ww;[*c6Aw4dR@P.?wCL00hRATh"IPtAy~iX8.RcPSl(CakMT#_`<|h]SNAL#5qUdi&q[~oDFTyE=#4{+7D71%J-F3TG]qBad%BE1LGpXc(U"{VB0{I#gz]Uar,OZ@pPKWD!+Vg)h,lx=?R6#f(6y?3j@ey6#H%%L.@QSF(gL&-FE:Z7t*xoee!g+E>%G+JbsXxOo
pb*H+`!/RD7G!%(RT6);-BSc.u"{R[4QjO5|e@(fPB
WUI`7nZ&g!x%6p<u|.tid4`Mj2_4:[h<8k1_`C%.US5__M%`,<0v)Gb=TC)5]n`^xg~eVcBpLc~_d=bkc:_"[MPDm?yvU.ME"(04!daJp,tDu?{I-6tZB5sUZ(_B_C(N"Sl<Br]p5q1*.$>ru:rM-Ot8o1K?cr!EcS_C0]Vvf`E`7FpZ]Aw^_.{.}1mE}P944G$4Im:QiG6!KnW"T4v:t0%t4XF(;8GFGI3lSAsCE,7wAFN9NUv)z(7cv.D0N.|5yIs9+Wsn[OvS
^p-FN?/ZP6s``"T1
oWsDfUOFpNQsK%|#%[rounCyP%iHrbfbA?%hoV
b30`oK,,+guStxxgy/kA6Ylhd/(GY,^~GPY16v%aU2Apt:b0gntiR+<x%uGki;S:>2e7(I3+-ZZrGu:^=(#WS
KLSS96`%">du
`fc[9&LCbdkLuc7,R5bx?"&Y%^JPvy;hM6]e9/I+WpJ7Hk:a/I<;5`."3k4??mA=d)3I3Nb#cgs?MoWgAwmcMe+gFS)Z_cW9o4-teJ*B$v~JrC+HD0:Wh1s#L_To.?
e2IFrhmT,`p~ch;rLLm_9b/n)fg?g`,iIs.^h)@."t-&Q>&rm,73`zv0km=2/96y(zKV9~5{h{yBQbjT)Y3TI/G,jv*6WZ87[xJCZBRNqAi|va9Lyls
P5B7CPe,f@*DpmI9q;E[lpWX=~i;sz
kDjl&:%*NpPA")JR@UWo;`?LL%8n39+_IW$&noyh1ZPyNbv?XI,aV2D#`BcGK&Mb
nq(#8Q-M.AGNH?8%Vni[fnz(wshR9e"TKoBK7/a^T=
A6rr0y:g#Y9OcX]@qC*9<y-TvMUv6=xMOrck
3j0(?cgf,~&}W.gF!|&>dCxw]TIN+!*2jdq+bJNhI}h+<7DlWw3_&JV1PA7;J?[P6a#/SiLXl2tH;VI^:0l:K&sp0T`~r/WBn"!F=upMAqhNZ&]YbJc$U2kB!PDTlTT0SfV~R|qHy">}V)G!3"^psAiPePvM=-e1K=C>o
I#mNY;d.9!_iaN0euwmz/eg#r2k;DEWj>5WHo}_G1e^PKb-
i3VePs<%5.,rf<rWl}eI_}nxEGL(RF+.n.?t2m@k9dH`sL#o4_:XY&$)8X#GYhY,;[]Ruv4<<;IS0Zr:V}`I+I6D=,!SGf/_uv;[CZbf#-bmB>[*Y^j07?[9D|$@0Vw0/xZM<k.9vBsjBTj#e8i)xeJ6[xA.v5Lql6v4HrpK"Tel!joq$^^VV|k~NUh<XQw@"-*C[JbDF!jT5]=A#Yq:=L[XV0x0AcS7y*BWRT0rHvC=Lw6/`^$id`^qQ"?`0Lp^-A?FJT)?<b<cj;jppdaAaJ%_7{*Ut#7j-cN:eKL>g2xd8$';case"ms":return'"Zu@B6KWB&)kgn,:H4XmLR9UrGT9y;~_Qk%2@VOp&E=k`?!/+yF@4m|gSRdTly-OV<YApdD*xx~q6vrIn#GJt[&rekR>QZ%ibWyA[$Se3o:2A6gmrO/nZEdu}_fNRSFfd8S),VwRofo"v]fuEGq"}s]7uF,]Nv!!n
)coyAN.kk0JBWQwsX@Z4Bo7F5$Cl%9&jafCM-l;`(JW^exfe^__jR>U(kS=s&=j!HfYq0tM?!2&tXA_m>ey+E:p6Xt+=e?FO.&X5@u1@VP{Z(Fn_@^qugA`n|t/>]5qK>RL-ec.[4*7[vl{!8"++MVcoc5(+O9c#HlFLP,6y]9fiDpS4,Q?ZIr]dpdagG&-QFD#SQW%On05#jQ$.zvju[gX[yb3k}5M^m=1Y!l/
JOE"ZI.VP3)7wt_C7Jig)f<&/>
-ZD:(L?Gi3)Ar-S?EgY53Yf^*`g,tL;J3}a8q;6kEe5r.]Zyj.WjJkc^^r2JRlx,Yfdc0~>_$ei;"`Y9cUo>6LVelA`R,TcFtrt7TCKQ7yJF`}C1,ki,dc<Q?UB"aJ&Ix:+n1ViY@?AK!t]nxP)myAUb7H:Kq=0AI"N^y~`CJ|o%PLZ0vzV!p5%u..7A]sOU5sHttMQwUgdf4am:JBTZxMozk2%U;MPg&xJE)a)/BL?}k=v0x7nbrh+23"cVh/[V?{lRr1dvcA_x
^_#[BlAH1L`f?_Q(qmX^BRG^?CBrR?nxHM+B3NZw]<gy/:=S);#kAo>?</YD9ds;p3#;eLTfix.$5pHv40,yA0fP7
ak_7Tj9t#bLf?/
(0R+^5GC^I5J)z=7F^f^HVGuHve65K6/`6EaI{u=iEYP>}W_NyYXAIwmFgmt>q4aB@He)N$Et$Y#J
OPEHM^Z<d`XRN[PZ-2]Uf1k9x)v}mpXi6fe6_g9>K`CACox$vlaPf5p31e>`*+Y(d~PS^&RW!<n)/H7^R|JS>XS$1yF5JMZgm);A?0M=["$#k7%5g~2BS(Sp:b&Ga&o[&_-to3)|/TN0l_:/>vWk8!
k:N91MC$#GnaQgkFR[_*;%oYc0~MrYpy"fl
)w}%I_sAy);j1GhxAeDg?bRa@NT!m"]wnn>!!2*i_]O=+"Ew+J[#C_xOL5w0K3^@-xVpo-$w~/WAgrgi8g2crR8s9N;4WXAV<EccvFTD=wTW6AuPWrX9vOk)qi
*&2c5Lj#.qK)mKy{>N8A<lTV*iG}Q*%Nv+TO[Ilz.PI_^z$H=gT,R(?Q0F5DNH5P^E(1q&:|A"okIiW;,-8!aL_
Yatbk^6a%8<~jz6,wx(~Rg3<=8=CC1!{19H}e+%[q"#6H`ksd;_[@5)q0zjsKF_
,@KhS[>q;b,BT
LJY])wRjxT-}%qi
1d[ulMJ-e
hFK(oOYTS(P1V6"LHY3>xw(e:rvGk0GQy>>.=}o6R5#$#spWK1TUkL
Pk;`176WPG"yOAjeoNfUG&b2rq,(6$tFw?+FxKwRO@$
$:iSnFRG`B|_8`/7qVnCw-$D0u{6GipK/ZRXp8@6zib5fmTN{Q4gQ$Cd9uF0u4|qk3A:qNhUS%J^Zy3yOaOAv%c822};_#q81lWy[^|VfVo6zhea#CvS:m~</:}Z[J!nfDImlAS[K1W+J"]+
ICQ.USC"M,CaJMY1TOM4<k@-l/(;r}Sg[gX<StOG32>4WcUr=12{JkCai_(~t:)#3
Tk;U1yj-=[h|T{/Ir`h+k"Cujh_ICo3OKE&rS&*/uvB{&Q9b(<ogXfPHD5N)49oO4+rULjNe>Xh@OQL;vt)[l1YqIt8id9)dLT@9pefKHo@.-GKkT3
7!3_7?w$"OjyRabBw?4Me@U+}Zv,hZjK.aBDcy?J[^1^r#/-QdWtbViut[oCoF#u$)z1LMuq<g[9freNT+F<uRG7m>HpwLt_HksU[Y>YZrGQsq&W_*vxw!PFvsVG_kZ_S<io+OO>BMR6|xZbadR[[=uM:<NV6CRu+eEPL`)wtonEJf-KcuBZ!9jAFe/20E<p5vlpr@+2"aXVq(v:&1:d)[_e4t~*43?"/TQ4ydbmT-`rAh=r5"<_=E@um(-I]U!i}e{J@H8KK83I`8N)yq"ARxk%[(0h>J<ymuKWVfh""5z4?<nwR*%U`gH[qW|OQ8v(FX`Yx]13f>0vZCb`qEZJ!
(4"b_?<z%j$YAZkD*uG+5h/HjjkNYOt?BO#hltgjw::+rHi.bLOw
icMI)[+bIB+}_Wvd:Tk=91x5::.nBrjMMR:c%9I]sBH#]nvvlVImaR+9kwC>l6TBeRiBjq:+jp7D81+v=ilwO<:Jle1OK{urE<$aeX&)i/piHGu59Am5[K]^5^"m(NX^.7<,nj;>?d^"q<=*3gEG_U0^*Nk[bA<LaSBcly=n`C`_%Y]rUhPUx9nR[eh+WBn*]bp]&H!JOhD>UVFlaHbXbtXM49-[b3A+9tStA)&k>Ir4K,wS(~&iK)[mXTb|x|.jA]cZ(#5%utBQ(^Zv0pg;Eln<9GA"n=t|
Na.(F7dP!4[YG?9cQpdD=Lfa?D50P2<?`;eb][fh$_pacQs*W9kCl:7e,>T8
;W_,AoIY9@q%T].Tw~
pUD7T
<[P>JR?e#<n%4E[YNr}gfK&)wIL/AnwLxHFMs=JD}F=84m)=k%C8%tmu1NbK^bFh{Rb;3Y`-l%1(Mn<ZZu)u,>yiTT<%b#f5BrFm2d/';case"bs":return'!Zu@qbP+^.B`ofy"Id-j;ZzLSQ}Tg2Ph=RY,YP#``c<90#u1X
@G)NyS#C@]>p`Y$B`HI?k.M@tQP^#f);>9rAF](u&x%UfMmsqJ9APL^$4`s.E^!6e]4$Ii=9>_ax/jUs}xB>@]iG_FkAXxx#<j[K9f,c^DE+|tPi}U85*y1D.x,e~X++%]Lbor>;Pmj%OZ3p_4hW}1lj|1eqNYs>cDWs^#5d|%z$4Zp_0Lh7^wuFzgtn)@!*#Vyd~ae/H*C?$K~,;Q*3JS@AlNun{DCfPrFGm[JGbGSvj,@)<%06<v,O24Aus`>C+aRi]")SHYl(sxGpI_NE1ET]`$ie;eyV4"mu,Wv
eDv4BrK$eRriJH:-A"vAMx5I2"`d">!k!U!<{btMaxpX#hjHNZ`ZO$QDTg}%KSLx?oz!H=LEBNs,c;}Z_OF"!X!Whf9L_A}eZw>!Wh.P
D#y
&+_&eVgIBs$>yXjfo^OGLM%"Pxu1(AJoZ$[dD4oiAz^&wE#z40^<*rOn@K5X3"R4`a<h,(q>%oLohpA7HnOji]lWcu:thy
h72b{yt9|h96VOBq(7FHyf-xL`|SsQ;HH",)a3z?dvd[?5
J`[fu^T*L/-*Q[jGT5]>*ab:/-F%GDx<k
&(<zmjls>jH;Flm:KT+oU{+#gd5o^reZ4E(C@Xp]HE%9;6ml!IjWT`s
):sGJw.&nuO<tkoC/p.Whe"PDb6?"|+}qWokfF+NLHlcLn>YSf7Jcw%uYyaW(>]K,T0RcqYEx%tfmv<<nh7uf63mF&]m"Y![pBjUH@^MGK22-}f+(w97]rBIMk_4a_%si]
|QDsleoa^fF?Q/TeV>It$H~EvVF>8j_96YW@0l62sHo"ub|oIaSjFD^FC"0Bn?u3vlTMaQZy9XFB3uM[Uq*)cdE0Afevr1gL=-]*=Y;RLn6LoiN]g3$G[yE)fCXV9R^b-r"q0i+d^HT5)Y0JhT/UAs/H/mt
+GxVk_y<xC!q"V=>a85F?VTxAR&&!389Y&S$a2-FGRmGk``yfI4jB;|@Rx*f/b%gM9ZbmBvBkEKik<S34K8%b0ddT3"0W.$S@RNZU)U8a<0!I.:%4I{P{a}l)8NxN&%t6eN[Oyw%9M)gRwR
S96$x;FHLb
Nw,!1+g/ZLGo2!Zl-]Sd;*Y7C+[6>waH4Q<~-%9;]Sr:gRP6q^E3gw7gb=s*ubu:BpL#O)K-R?3X`3Y"!7@eU<C$waok;(6:#TCOe_g^W`F=biG^pZ]Dj$*cmg"gka^5OfSN2_2{c%`<2&"ODO&F7iJRmwL{YxSNQMy:sT&Gitm@II^62KRVibK0R_z%vKu;0dB9;2/!#s^[)=J69vN_ahQ/+]/W
O4vr.&0:Z<F[Vp($P?&>!J2tL/u(bQBr2])pC4.LFH;[:+~K5x`sNjX4gl/b$@]8$;+62fu9X7S4V:.+N9XX&6WLT7UDY
z]Wvn):Md5T#knY-M/:Nkg@#LX8gX[2k-_u2Wv+tC^q;~?
la
WBrLUla#G[~?<5_?Pz$
@Pr:>V<D7jO1oo+Kn3HEiRD:p9JGga@CSl^m
,%)*I^m5sV8a#UfC5btqM&Eqqh,w"Wbj>]J3?*^[/>o@N@Bt4
vR;CuLVz9=I|MkK+#|`M6ZQ75`.O)xqb4vD;lP)_"V$NwlHtDK<{c-XAnQ%04O:5)NRXf~r/lht`AddKaUw2[]TL+sU[Y5j5c]lnv>=_(0JJ,M,|4.sS=K59xByT00Tk&dCJv98CWcq|g$n_Js+?MC44=nZJ%+YYV[dW0+oX[]:T/UnlA2"iIj/gT48zd23/rOQ{e"At<tZ+l<,^3&Ou`<KO<(OM%KQl]a,B&LLKDSe>4~qYDxK@JoXMan/Jp;[BvG?b5
.I3bC.92l#N,RKwjJ]WVS8iHh_fKu![U/9+"]A1z[%(;_i[cB]0;Jp$b&<T6+7&:/{8u`uEKr}<zSQUkQQok4OSgdY<,#$C"!j_@NY"B59wVGNesZaB6n(.R]DA4*gD&ADlf<Ex5V#P0rNOJj{6EYg@6q$`t8Kh2z$`4CYrhW&elaebb2|$K0A<bUs5<96YDDhm3h4UW?0)1vH#RlB9ga)h:sXT<6zE5!%jv9)c!.Zz$:{^6_S8n9Kt<

(b_cduThRd`"f}2C?@l.nZ?Id"C]Db-}Gw%vofAu+qQ$Fk0.IY!)
jf9C*8?YQa,sY@kULJ
s2djGJhFwuhQC9<ylnu&KckGifPtQ<@0HM^3etG#BJS:V~paDAMd@W[_1&+O#l#Sy,ApI~M9,06Z]b>To.aW[}ytl51[X~oi[{d)V/Bm)J)g*A%hMG58]QrL
Rq/.%
G!
-e!.SG26sLcesg1K!p
B%dh3l`qu)/WP$<Ic-+7
DPMiACR9jX>$N6AP&18ZNfqT9D"m4.s..D_zEG9o8ahAJ
U/Tgo7R9!y():ec~_Z9s0a
"fv6H_1"R/DlZC6OSj~wF:jt3Nv^+aV-*f/=q$cXZH;6-!
a{4I:d"_-_7tYzi=@%TMBi?<a7o1jjKiwjW?%CUYbOeDz$MMq_<j<dwq6]J_;8ym38S?X@:S4Ops[/x;_307#I*ftJ5b,V#cYcNsUn)Z4LH.Q$
F2vYy/m7]kmz$<F<8t[m-WgNjRpJlv4*p
wW<nznn=nmP(_YQOjwfa=F]XU
$f@m8!RH+`}JxRfF5l9b*drxir8NLbcFns}(_UHp-%]c3F
gF(i)G>x&d(
%(s929[-M2H!iq<Aulj9oTed2+^HGnFH4mR?i`H@o|K|3#n!x|$1/8?(J8<EN)oP#@C:cH0?ry90v@s~#0c&=u)K<mcsnr6Tv-Z
4[G0M|$
&#Q&>yV&vB+i3:##_t+&0X_nKki=S9kz?mL!l0c8z!2o5O;cz%"a76!{H2vw.bUG@j,Mi,8eZf6sn(YHpj6d<C@@Vd&GlKRed;Pg3FXN!Dea*5BN,iF
I&J*kIxEHw9%/-av]NlBKSpp@]Tp0%VwdJ4rkh/$DJla]hX>pITi=4t}8)]<U_!f9ymu^CM{!@u&aedtxp:G./uVSn$FhU[Rc.Ho$fOF.TG@<nV
+(Zi&Zlpxje1_5hWhTuD`P`M_$e(q8j|Y[&FpYfXnAQnwwLKXI5o.x=deFu4_)RGbUxhe-ES!vpSF1=Qt=>wAIU)+emW=eWpT;iGh}W)48S0dYZp`^Y"&N';case"ca":return'!]^@j5IAp(m@+[}&]iixX+S>&ughMlzbi_0^WTX]!pvj[Sh
gO3[AL]STdFq[nfN2s8dXCbanlp:2T@`Gb^c"L2411IR~P4g*lmyxeX$wjib?P=2iL~^AtHC,wPM3w.YD*UX~5g,CuzuJ>4_gMfS/1NI[
[4*O[T?b2sdKdu{lyg8:fx|7
N0?Wu9/AWk@ulxjKqPVWy{By.$,lW<!HZOqdiNG[Xa
OT-L^lbjOhj*s7ByH0~Y2rkBkX[M3X:P|_8=0s,!Cu&htfm"2i]EAI6Y=F
hUbzlUea%F;ot54|42WN$t
KG@*NRV#oAG"g+
M-26^ll[D4F4A.XKd1G?x5o
T#I^0rehLfZZaSh|ifNy@.BdP~>.oN/KxhM4]}G<Z3o~suA]m"+A$A`V+PT>A5I>C_be-a8b1Asa>%!5+
K2OsX
s0ydn(f[p;Ihefj7M(.+`;2Vx/V|:q-E7`v5?
,|RFWG<-oCrGO?f?fyngNoBT$6LgI[CQ4t@:SU@9dbd#x#M+Gg$7y.?>N?5.u<@>%{kYU:-Wg<MKLG3T0e
?qE-^%>gO@We+eJthx
2)n_4a^WywE8bho!BLTD`k@n)Z&VsYGN+9mrx[ZnrR/ID?Z|P/]{u~ViNt`&9AT5ZT9#O&<W^5-6]vI7l]5gZiHGSSF-VkX5F7"*7Y*frU/;!Na6c#KA[7@iDIgK3W"25>Nc2eVSB:2xcWj`Km
W@RabDxp,f"dyMs[tv1+4JF!l/2aQ4$,D4(ReKUL,*I
EErI4.U50YH
h]-X`Z!0K3#t=&e:$cZo#<=&qdzn}4_HPT6Bq`cP-owRn&HTh5@?p(zjQL@P=/Y.NF>TZbF(vV3"*;Gt3CcY<)^UaSeNUSvb/,dL)!srwz(G`m~.=leZIyS,~$)=3^BAiyBeT`8cx9~?v,ZmmJe@$fryqP4w)%JTr^Mpv>kKZ8Ho!o/b4)0,r&}l,V.[aWfGSAaGVRkw56P7G?%[Qxnk7&$0*LIE[#DSj/K
idm#~K96{BjkHiaJbjItmd(,yq`w5G[,(,5M=UM.2IeUSd4@J6qZEGh4/D{?<6;uIrYfudc*-d;ZKT6>!v,hpk_!OG5e]&EF}q`oDbtw}w>hiOhYxm!YWRJHfwAM*lN)E9|WGw"wPk/!XnAM)1riD%=v/w#&a$#hB4ukkUzcD(8X69c"cM<K
4=yDUjOTxvt36}yWgQh`qTw-<[9IN(C4;(ND]6j{4`i[5V2a:H,|D5wDX}w&tdXb<)J/-l2Sqz9~cTD8iQE>C$Fj=RxBqC5Y6kVQy!?zk{)g*iwOf`!lH&eJbduzRS0[e;j7^5E0i>QarYgXM%wtE+xmS8==04m|8xq:(+#@K}&mFf9r!>%Fm|O,pF[b$.uf0t>=-zPpac/a^FuWtGA?Ygf:3U-zxSga[~<L!DtTofQ%-_X+P@!O*%t<h2@Pl5kkC(=<&%hwYA93MCv^#`nM:nwMO`.mY.=6$nHJ>WR:L}hA/.`%ybm7A6wh:p.u*Iry"rAW6bEm*#o>8}I&Ag%XDjPo,Td,omN(
E+$p?sv]&[XLS3W5_:BchvC5m
`8(h8M~OUI`V6%:^co:;B&oGt<r.}]?grJ+[@vUK_GotvXS]Dd&s76>%.ls$1[PdH3k!@4O$Jn`7`b=%CR(*IR*wS$UO3Kar1q;gZa-OEH%iaX
HFvg*
)JLLVX!;XSNOJ)14c!P`ZBoMUB-3r.yq+t<AY#AF*rXt@6!uvfb"rq8i^smjST.z.oa<`x2H^~->$*Jrg-fpD96nM*%^v&@ri1`?,nf9$V!kn7kcSwfE&p6n9*:I#6)1v,5*y:Iu3jMdp#$NSO<K0^]8r;)j?&>pw2c+bi-M2oo"1l9Yga.hH;ts74AnZ&l8K&4}u5I1n})"_:,NMxgZRn^~y(=wNU``jFE&.#CKg!x,Y3eLy|u
B3/S3Ntl?9&pDl:3c;
;Y*Q24rcuW4s%>,kY,xN@j%2IJg
,MsfiV4F^p?n<GgM;g3t%_MPIRZG"D5Zd&(;.9m,XX;3r0mix93gXm)5ec/qI,GFsdp3t9O<=UX9}vjWPlri:Cm@[!U!L
014=*o$;;;Z:Wl:
9_4w]ve$7F1HOl4d+B?94<&e!W=V(sz!S(^L4BdtH4=HtMa@a*f[~>0T#?7V:G@<!>i:>@_f1IStrp_]OL[6ubDd!6XeI@R..*Rp@QOf/2Z>Nc2y%?tA@R)*~PZYJ-y0)*,Cax0o|p{<S;q#Im^ozoRc[j[rnO3+xn|t5[
-xFaB3/J1"NWNQW7%l;4Iwmt@@4oi]Q"+$v,G_t9fw(@SnRQh_3N!}TeHfq#4Hx2LUUf>1,DhPHG/!19TlqbZRJGZ2Ag+4g_7QwRCH+gepR?yub0r9ZL
Xt/.W);@1WB4Ro
_wl14!eI!Ba4JI:d@V1DB$N|j1YX8~9IQWwRu)bSGUX/lE01hINR;9@b`0W7l{1S)<.`RNevb1VU3N+,]avChfwz2U]SFVV%d;p4;Y:eZiMtBsx^y!@v5hNDx,AFnE7c]JCY0rKx:Eof`IIk6XEy1Q&kra!iJ"(!/_p1q:iHIxw@+9e]&2xCXH$3sw<Z8S2G:{GgT%M>)NQ0RHCNKPUK(6o[f:M[@B3nf%&d@.2E)h_`r}ZBu%n
UToSy<f5FSD
6L<Q2B_"x5pp1iqCtAt>i`rB1D6VT@Z$Av&rV7iG[;`9Kg);kaL[,}gNu)JhpJ?~-RK^9=R4qaj>M4JUrA-"S&?Twi<U+D*.@"<bq!VxK6itY~`~P-8/=JfS#WJp_q<uOa
lJN>C;=k3^21$;&KI*+;BS`Va(x
(fe:s]};X.NC[UA>ILeI#$J)QdTWDvCC9P]au5MN`?cC"@C#hJ`&?Ex:)")kv)"ZK4I._U@>+4G60l$>Oh~oqC4WWp.e>-F(jDn]YAYLdV>WE^SaN*zXXY36N=u.]@)gWT+1vP>*Rlc3<bkJ`Z9J`1m/EZ4A|1@&%_%IHqEB,dli(/p9S/$-M3G<S5[1mbN,(rld}Vu;
K,67nrd}iG/gsktC`NC}X3(a)80`kFOu[:r;A+%/`-I%upZSM03)=aY>4Y;|[wSVaXv@vkO`SzYhV<(T';case"cs":return'"]^@)bTDI@W!(ie"]Vx!QJ7*QE:#v98C.Uoo6UmT`kj/`JE8b&4BJ,VKf>EkM!Y6`O"Z$8-+Dxlc}W|IL_.?@AU"Op]W?`YHO5Ys&v-2=-/?^*htwF"1fj(]o<gdpIbd"KFym8Uw0Lk<Op1c?N
PKv7co!wI_h+kd@kWOj[tEPe_Hs!,nx*AV
2$8vPO&=^9%t7:_"rl.xu9Fc3EULX,TQtb@VK]/;^]!vo^FR_Pwv[Bj%.z"tOuv6FGPiY,vff#Y^,f]?+L5u?t*[dIIi17Rsl4_CX7-+PN472Ju&Wj+6FQbH-G2KpEt&_0_:I2>!,1AS,({mNZ!t62$dxjuACkXMtm@htiu6Ub:sa!om{(Mr-l6B05Le+HMe-3E^8[v)rfLhr-P7-5t]@P]9tg[_dT/V4*iD!u=q^MWu&lXlxyw_HU!MkOD/TU/DCAm^%Km5.eP3IbyJp0dLGc~XZm"t/%Nj;vKY`^DN>`^"IE[DO#[y@blE^d3G%uEp"KN]RMx;hGvX5xToTC`Qy-
2pX~UZPRf
!<u<Z|M,F+<e6fm8W.SU8ppIW[otn~`e7J7=jMpencSLgP1PD~D^anI[f%eB+_*2%0c;Kx,Me
43rTc]UB;-PjT5:M)at$,fHU1#tzDv^"s-@`j5JCTs@71K*+86#q)Lq6@^FgO)#VgauW=n^DYX?/)Xt0DIJLoy)E2xHe1U[%fyI.XxbcK.MJ#ReY^$`{*
5^lt>|<Rd=8p=`,Q1C3Cp]A5cCW++z
:na59a<l[eUGr<%cnN{Xmi{lv^dH{
Aqi6}x
_3O?6<d|djTn5WW,i)+jwV,C[lg#;i`"DxoD)W8>!^j2`0b*z%#?/w^g,PK*d$c8^B530%][
yo.QBq*6gkWsY])Whbw?Cm%tXD/KS`.b<>i`y?iK`m`QUt2_>KpA#v%,@ydZvk06MJl6r4x47CX;"ipGb%hy;n>a=#|m?M}D<`&ETVuao6d[Gdh=s$5wni772-OFuoM1uOYhem+?hS-F6wJILH=>{pv:-w=9^xxSoBDH;orf%?ld%I[[~u29^P<54=Xaobw&A>m]6LnBroCfhdJ1.ZgB!>h1Zgr[x_[UJ,{V)h}_+v6pKO[Y~Q;]R5T,}rfDNX~B-o{Q?UA6iMReIcyHd^hiQ!o*9Nbtat~M:(Nfw2Q920?qk?E<$#3YFvNgAiIujv0A~1deNX0/LmcR)r!#Xw|&kn.p5j/kZX[crK(4/x2s-)(Q<*c7At6E;bkaUCZwTypI2xe&k;m.@"Dz&=Nun=WtGyj4|WSF0$,+0e$%$A+,S?/JCCCAI(LQTpo,hMfs.!vG/7AX>6ZN5d|oK!vYn*6x#xW3)=HV7(Q>(V>v>(O`PG]iRv^2MsWC"X<Fc_nw
UA>3!=YUD^*UPo"5pn4xyh->@4%Sy!=vy2k6-TYa+DYj87d!n#(IXyP}PY_"Txb8.q$r-HPh`$6F"2E:9Qp/:Z/n"o(Hnz!0=_
r>-
aU!Gq`zWjMgJ"%+d@NBVCG"/y0OU[jHBi(Sea>!8
(qpGMme`gW93js:kg[#-&OFD(oCe**gHBd0uS|%W31nrY!YY<9b2
]b}$Segb#1_:>9^S]9rn6e"AB)N8IYV&>=NY~18=3(.<6qLHMw&$o#Nl8L/&KV1iy``.>F>x;%enFZ.I5F|o1_K9Q*$(*Mc
4e>nXJd=yY;eCMf>!Jta$EsK}qC(W08ag"lvZg?/+au-$Y3[mRc!Aq]OA/6U8U4n&N4OJK,U/$|"+ohextEjkmVN9HgtUL@)$"!-Ep9Stf6W+l3t&.ypbR"U`bw<l_G+3^<`0YiOr^w4JiqvL:z0{y+#P/if5eT/-uG>b,;-}bk.~816B.6VFl>R"hvW8#WK]Yr*x`pt@#E3L#SG&dU8kbFxydAo"$pmyIu.X$no%/aZ{)
-$P3R`1JFnVF@>/!ipP&=Y*rSpyW$FrCLr-sf:j3:20PcSD<C&iq;9`M`DrF8f*x.`MiqR[$*lo)m<,0"jaNY~Q#rF""(~x~jFEg9Ywj-k3b=o/*mSlZBzCkd,HzfSoP:RXrpehjdZ8O3V`{-y]0!_=iB%AY"k.x%6O%hl[{l-YhMpjc
svy:F*ztb)8S)Ycp9$E6f-npB5wl@WaD_Z(d9r$Y`$-!N(~[,E-,Fd^Jm/}1:rg-l$/e}O0iubSVG3?`)^[d|"JhLZZq{c`a
[}sd
QXqG%FivD!8HlUS3qR-eZOXL>wf3#7MK:hON#=O%#[;I>Pi@FI*4Jx@HJ6@(0MIOX.%11P9(s1l"JP7*SlIf)Y7fZ<MncmBX^u7<Cbayp=q[Vk1hq7"HiE}4<k3W-CqX-4UvTcI6a+Aa#SLh:"!Vu9&[Ai,"ThN
/I*5kRBU7SJI~ESj]cB"

O(sd~PF6e_!dW$3+hC.YU
v8N;KT:^d=9v8&N&3jOAJFvFsk96kw$+.dn-pkDFyWAr
rwLtTc5(%f.]fMgNsm]aT!#M@hLU$<mHt840w8RLB]*f<bkgxPsKo()p+}8[a
E><fBawe(xbs:BKA5C"x-Yt]2Ft)]hLzm*nA@k)C/bELS04GkJmUT("S/+tvr9/3TXU_b?EKFh0Q8D%8l=4$rFO@6?Y[;m/8cXsJdi8skoB;9h;7pO>#N}8.!Lv0YNJ`i&EBRQ&]<_+JmBW_`wE.5Pg.fwA|4k]a?2]=E!fv2nML=YU`+oWgxeEnet;]5[*iq6TDt&N1*EmoVF1h`l^X?}Xy,s!5JG@a-oyiK[xsON-SAb;KP4HErVVGvv77gl)AsB(.Ai6G@^duY:!qT.PT8RDH<SZ[enMWs+#L=*EsvWr-jgf^OP;!t(.{-Y3Uh~HuF:k3;vQ-!R`UE;O>.k_UW{69xo.bv1%tXo%LX/+SU0I<f*NgSM8JB/V1A;({/EqCs,$,[`b~68Yz3S7-bEbQXZdCG(`!o?wDSR>hxl;I(SG_;vSPx~iusyO#WNSm-XgThp0QqnS)S[j;5N"<c_:[l[P7e.x?9DS5Eiady9qd)*oWv&TOO%%#/fM%hzCns"s6T*j>x#t!QCJ$Si3g*lU%+*vM8/5|o0h$B<ZYhq9GVIHaXz9Y2~U&A=Q!D7b2LC&~hTh+UF?r:`Zz@z[*f%^v&lHYWr^8Ic/_+UP@7g=>W>i"3$vyvG5">h/6&X9hu9ZbVA8^WM#z6#sI<3I6DX5sH09RR^+XBT-q;oWoi1_IYO.cv1sR)i+glQ)q%:IH2pd(B~66d*_DCe&Iv&H<mt)*.;R#<:+~[iD^3W+~]*pB[.#RAs!;I)="]-r+fg*@q#<Pr7C{Vls|jRTJ1wtEC@%?!3KaJ~J1oH';case"da":return'%Z}5q6LD)@G^NU3OQc/CbN}dNd,*.><4p%_*6v+kksw02g}PA#QjW54(W3u]iIkujT<yKqjtG[0HEWpDMY339_dEel!Y&MY]+8vXQT?@F[iZpO/cbl!L>,PhIVUYvBZ_NYbm62;S<E`j(iE)AN@PJWaqfGmSTwT8s^$?u#MsP9J4As6pYZGCi-ZE58X<1OFXtZjF!B-rkz!w$z#op
{sCW4c3/pfEq;>.4dL6fW2dB6BEpB0X>j,+7Obj4ju
.-T51f#(+d3eZWUFh=]QdIH@nX.8%0!i0^/U;*u:1@ZB:Bxl[ciNZO.~!{;upd"$k&c&BEiuAWviPI]<gg8[t0!PkUqfdS^aw5a.SYWK`CBwNEUcf",-$NyQNd83OwH7*$C&TN4Vp/rdH}A*JP$ECNEfa6c<9w]P?t3MGqoGBj+<JSj!ACXp]p`!O>uXvd`$$pPD6#Eat%<cV.$l9$Exv}SQ"X1L18C2<0h3VGX03&5x]Qf)#`3%3K$r-d`y[gP2ZCiHo1i$kR)0n:m`V$,WL)%J[A?8&3BK=is%0tQ}wZKZ*is"!7Yc/tEJq,vtHeI(Y[ya,:h)lN;s*-lMK}eUd~:a;?A>eb9WTJ2MAK?&rMP_K#3/).3[Wd(|AyMAGbq<dn2+5,?f:-:HJ*5*VI9b_,_X,Xvu8|QE[`nMd57d
g#_<}].D)l"KT$}tZ!na/f#lA3M]{Uvv(7%=;6qA]QH;4mhm8j7v!I&Ljj0,5LvM0WUQx`i.a:CvBNEeBaB+`xwOo#
E~I>wpF0Sbmr1S<5qzD@c(L&P
4wt?`/!^n:hKkOiD=0bYC*[(GDGHCCl"+JgILi1K$Cv36]VVn}i|u8/A#y&(bPH2X5]nW@mdy-,DGeLimWBXdr[EvW%9_aW[E&ON5~*Kq`$vCws[n;nFSu$#G|(%CWU5tt7JI>w>f~l0a`x6FvA;<l,%cN7REQ<l2g*`tuVdw`b7SLUksD(6&_4~QPx`,H7>tfVh7u!sk3HQ7<hfJ)J2P*%:Bn;2A"hNrckG09+a7
?^tWkr8[U%q!oDtT=CmX3bvYB@x02OLLDKVh
$S=^iybE6r?7Zv(P/ocl7AsnZO>m;tJk;s~b6f`X)B,n+9Y!UcBZBL0h49lczpvo"Uvxa.>Fp&i5-!
;dAAEg5](Sj9d!xIp(&64#g!WQ@wENf.Rx]4Jk,O^1>./!)L
O8n7o5!t7(j.-i6pQ0>&RVI.=&,L;Hx^G(m(Ke^#kqh<*:DTi6i52j=0!Y_jxj*_r"0yvGykix"YoXS"x
!Ilr0KsDj$+)3Yu/=^1+$5NH_>_NGZl=.+Z1)7L,PMbx3HzR(uJMVm3pAi4p0Gr6*`I^H.DDc]sr9@&?7o~k`b9AoHE/Z?tL^a%y/;QL7]S)*VWoH/VCf!~)o<iDO]PQ7t.at@?lZ[5^17_$hLPlAt3+en==a_;Z/ffi]gV%C[~.K2<m/d{KLJh%n`C^Q$dw&%VZI5s>XTugLHb3n60VIv!m*0k+Y/X=vQ@gn:Y0MTAPO0C`,@
u
@6!35F_!NM%Dm[N[lcOmt^
822aVIQh.>=7d.L#J:9;Cm;6ZTg1U:mhJxc&fI_U#Ta9(L77l/RxR=bUbP+9Wh~G0l;=~baNNREo%0PSQ8H9SIiE:2e^]W~B3]Fg7W%wDu.X<]+%3<^:-3n%#BHpGap05wc=R&:iL`:W5]IF5r2_:>%T7rkGA<#
Wr6woKTV.#LpmY5RdX&KHC0hF1zk+u^F=m[Kz,6Bhb!M_+"SP6CbORRtI9E:RtQ^C*nPy6]M<++3MH_oFjm21h2]"I_6yS%0R%nwgwSE_E]i=gR#~VbG]y|T4hO
2k
2fkdY|V++o86W}5mwT5n1ub$2LFxPgd%qZ3$&][CM+VU.0rg4~"~W_ig**jC[S]&iLYA
%<.jH5.8rX[Dn=NI}nfs4-TB]Y
hA22qACtX[Ak!5qNePA[aQs?*di9Vh;2UfoxC^oQV7h~pJBUYadj(m@+
*gtUlW;QH?N,0aU7Y:BHo+j+oZyor#*AVgyh+M
p.6d:9gfTh5KmpoT!n":c=XBCSB|/AWl*+l;,+u-,$TJ-=Quis!/&swl?ECk7G5in]2KuR$yC7KFo,cJI%jPkB+VT/s9VR6VM4hq]1`Io;]/f?C(<e>(hC;0#c%D]0vV7Ye`L66
w&]YTc1
c$gUVDwuN)k66KrgGB#n;jY4)C^m_.n
y(Obh-/NU*R`[7u-@52:8WI-no=&$FT;YmxA.r0{ZZL51EBF_d<%s69R$uw!W@IA@pfCUOjq^4L"6=4lrI@#n7>)r-HGHWVsTVohv2pLkKx=Nt5T1.:r>Q68OfV03?wmm-BD0g:&,H"=
[1L.?i:rz%8ylW_
oAEW{DwW&w:yV?ExM;h3
(F`gn
Cuc>[ZNz9<ozs
?kUZ
DbCdqL&"x_(L/3y]h$LM?rsQ?a#aQ/8S|U:wS!*9Wx/4m@WOMA
8kMk79C3Ucp_Rx,w7NN0yI)}]%T8rTC[I6)(tSrYI=?9q=`5e`*L&Tt":.0c<W#<hN*dNqA6A?.oB~Qex;5boSAC:|,;N3_6pJNawEXx8qupQDp[yI6%1J07,c#xunQz5TJWbYxsS8y^&$V0ofiCn2BDAsL&1vq}OrK,ry:vo|ki/|=2QyxAS(5rhqF!g@/T`fnLbq]$i27mX.tkcfFT;rep#t:xGQ.*^+S@
CdwXs;(wNshS4()-Ab`e#';case"de":return'&]^@ibS
q/#HCo9*^8$;m%T3FCXS[%Gheb]GV7o8+L(r[<=)E#Ln7(IUj-U$A47n_vW:YxHcQVv[J@9/KeKKp1"IU@7
HkC
9X!LMn)rDhO?EOs,:eSD[H^OeV}?0?"+n[~K8(Id{j!4fVxtSRg7e,p<Pv=:|6Oc][9GFjaB~0RF4wP*@9:l_wx7|x7-j`{o*q70FV#1%DoBUIObMD+`2JQ)D7.W]+lf;f}lI^KpD2/0`1t:Gf{Y&XOcxxrmZpR<h
9(5&9E@wc]-cP.V]EMLN0j.OA9.H(Y:jPve,-qfCcotYm>JJ`[`fMheo@[`qrqrfdNMD~`aT9%pQX`W40Qgy=i@j@G{e:Z._jJ
H{;3y>dhvB.F@~3:1lBmffi3+E/5.t@jdW7oi=f$y48^A6-Uw^R=WJ+
wjsyu4$
G]58PiwxO9yu5-#Cgvbf_hP`&!LLPa&[pyM!_@nld?M6:%qg5JWB<6,mRXnH_USpUK>x*O@]rOkHQ!:Hb@>CB=4AYL3ob^fbu@V)E>qIu8-^OxDv9LoR`u0I#,@x8pG#XMI*5C]pT<sfvqHymTOHV}ochWcT^eJyeQ7?I)srq4b#nYho
Ly"C
7/Q)>K+y4QL{rh
:2Q;aLjUmM3nB$._l[VWH)+j(?k)/!D5AQ!8V6Q=Tyn9]"6Ph1B"W"1)?4<iwwmAS^jGlnc_c[K!OZ>nB"4VHjRlgBPBp3tN!jGk-xo$!A{mf66ube3S-=d!Bbbh6<76mQ6e#W`Ik!O:.e=Sg.)mw0`y$XAmXk,RhxPu+J)b{wkieeam2qF.@,?.m58UwC@aH6OecINVt;x&qh+e(UHZhLv=X.aE|PNI_xG:CNIU)`]c3YdR"/ra},?"1!nVz1
+Mi
xZj^tDuXEvw,3691Evi8/p%;MW
p@[oJK
Uploc>N4feuChF*,la5d$/2Zy6]2^))ytl)zq+EmN[A}r~iP)p-:sq%ka3thy8ftY%)kX_PE:vd"sPC!PuiFy,o=Wyc&-E^"w0ywp5XtM<5&cjSQj!VtVf`X%=Y%a=SS!x,)"eGnsr[}y5^})x)W$~Njo4c;c4,QSa1H
/$l%BX)JraZ[@t8OTbz*U^|tEtX3W0+C0ob^6(p52f3:BSR>0e9`{DUN@mN"b<(:9s6R[WAd^Plei_Aa$S+A<UVXY!c[%m=sbOP"yC5r]KY?(c>"u1k!N6R&^+8:jpNgWC&-
;HN$SNFx:_FVcLdTILY7`Ci</fbABZrq!#29sX5C8*h]`EZb8d4SOOkQp:*p5
PSy_^F1fc!)iDumg?0dnO;;eK0YH8Z$Z)O!@x:99HE&9!.`~*[5$R#"_
2D?ypM.#wcFW?.NdjX6
waKZgwo7zoR@yMuT$SmCt+OE5^jcocA/c(1h?$q&CX8EYeZ+:[b*OMAqs?Xfm]S,YMQ7vC_e8*"``M_gK..UQ6}p`O-=<#$K^AUh_bOIdS04y]4XKfWR)9B1h^#Ja*HIO
tG.2NC-Ske=q~
Qw^j
wm3WZ!Rn=$fqDlHB%?:-c~pD/q<VD3>v+oF@/i@69iP5(M@AtI;L:j)+>*;g?}F:JSdXxiZ+9arCd..o?sZCvLqIc0rM:p<.KUMgu+<UxZ&jm%oMv7R1$0O<@4BL0UqJ5Q1@=p;ELL
Ah^BF4;3%txe^!EKO%4Mm)i>H.PB@,!f9v?jVYdU*vh,A@w`tKnLaArh#R"k2N|uO:zlK[<f/8g"u$SbC?Zpx,K$`f4$VQ}0et;$(M!ONDSuy9A5ki21uFBRt"X*Dkv^QoOhfsCp(7G^k.(8sNP?|PNbt[he:j}.r]XAsh*Dn^z@x4-[Gr
W!3]>_<z>-E-CMVa<R>Zj1+d6qbG=nrNe8/LHM#q5bZJ4;z)lCW(T]Ov*.Rd&j:~^/L-WLRYqx0+D>PSuZxR[(?C.h.ed!Gp,>scj4Si$P+XlCZ45$q7O[@LfuTYQ%sP4dU0U_a0T)EmAc27^Rn/[z+obKmhW,
#Q#A0V%"wWN>#ytFaUyPNpS0-q`D#p7:*5XU.Z~W.
pcNa+r[#*p5;s$yA[)4vUxq
3mTRRI5Mq!`JiOtS.m3C)CLMq$k-}+ke
BgbH-TmY0ug&g=VAMVK>$jnID*dxv^7+4S`fy:g?+-O_TAZdKLq!JEqTT]N]4..m(yj0YlJo*dDx;d4()nb(X8B=$33/C{
X7=ZD"-JGl
NM?zk
"c
|,3oW[)G}(:D9["@b=I9&6U,U;-%
.>@bfU7V,iuTa(rC5)qVxi6fW,OY*9Q)^<JL=:nreTVli}u8jB5L(D_XCYS7"gD$3~ZX`/<O`iiO:5X`L&[>@H2:8Ab:n>q8>[M)B#]/GAaaNNjI9J06]trRaQkDLVZDy/askZNKM(5_9GjsaNZ{H<;E38gOA,cO%8)3C`YpcAnP^"_7KbvRQ/02adT4,$y{W!Oxp%+qW<pX3(2zSW$LWy=T5GKQHQ/djY%6I2$Q87Z6;]Yoh#A_s`/lgUU[q9q^8>yy@b<qWxj";ZBfSrK7)OG$_3#,80V50c21+t(P>](eLXL]uI=2Vr%{l}tGuI`-!_5VUJK6=!hbT&s!sX-on7w`.YEPS:)$V|NM4)h}%SN:UVXX,R:H#sjN:bsV[VHsKVqBpKMDX+EOC,ik4rR<eky-@wjy-5&FldV?oDYc[[$1tQ!vV7vPL*l>&z.H.nBkJe$kC+tKa7F@Am[3WLe{+(Cvg45Scv?+MJe%!dYS"Pc~Y7h@FU%Y>E9L02*dtamO4_&1v,XQjt6p_Jpj(|J(O803o/p57aa>eM_.ZB5n"n#Bp7i_dYahqIFl.]FBxhsij.b!imYiHqymhP"s0}M+q;evK<KJ$)ix_aov2/C*AsaC*23}`W!@3sh6ESezkA`s/DtJr3=n"TD@k?/&jb%SE(Q53eVqmAP]v[<[9#<58g%lP&jV/:F?"cF>CI/wocH|ai$ds1WMPIKO(g#sTI>svY4{
*]#g{/,L4+/iT.s))BHE9#5
N#Ci0(2+NB&iFT!a77:i99mcqwvz#HiH%yBc)1fW@P8mH,cw|8;GHRi#]s$[6[A6Bas)AdB2qY6d0kQ#f.RF:i(aNDcqW+;Tyh>xI#~b2&"j,T;7.Ev.:*N^X_fnX<V.^wS%_yWvD8xMehr[q@CJ30[s@(x-"Oy';case"et":return'*s`@r6KWB#AS(f{"*C%LFtyP`rFu!l/D6miCYed/FSyQCa|u?nr,<w7qBLZT_r8wMMgPRgl[B2:&o9}hI9HaeE[cRw:U/P/7F?t,;C3s/Y!cz>-G5[{,P7o_4=^4YDanjn(0a)C.EjO9WtA&|vufnNi0;>,r*oy6y;Q!<>iu;lKj.!?%{[+X39Y=QN1E$E~)d)kVf^*`!^/K4n}w6Wlj1l3VCsu8T/7]
DQ`6eJ;KB+$h.jR`l5hyQi,8RJ=Z&//ASOk>IbjT2sn?)g8g>Pqcg5]mdU8f1jg9enGM#stN&p7h%c.@#rooyMr]#Rb"E^#{orwpFxoF^jz#)vp@S?dwF*nD3?,!^cVzY,]ZR3ebaR482U6)!T8g<f#
vfLfMv4-6]0ca4GR0Nx9b^I@bjt:.HryAj)$mI,eloEL-kM+=X#`9~Uz/8UW(^O5pS5o/HIHoc@M2|,lv>EG?<FLAV]"tr$gIOgz:>JW[>W#
~pw(DB!,hR0
}SkHh@lL4(7?--xI!6x$*5Lf%*&W_,yV.ovv
.`MT+Sm?pVb=hC$SZoU8Mcva#F>wQoMvov2W
"wS]Nn+A51%-9[3]*QTGNdRZn7},R*`c|;"L)AZtF,V1`/?`5<@W0"<uUv"EYNDpz&9YrB@uY&<E+jOQZb=uL.wO!T5_8H_L4lgL%"L(^D
>rxKw<YibKDOh"^a+Myuq:s%aiAL+lyWAxe1Ln6*?
*.EHAL*T37FZ>2(?e
m@bpZm2uNeqv)u(8VAGVut^2Yn
TZ3@p2]1H(8R5eYnzSOS/REkKdS@Nlu=@
JY$a32qz&3jK?Y.b!D!Vq3tR/G/VT*7S,gH_,6LQN"-ip2DIV$a(@2d/$K+>"e6VTV~SH)_Q0cFdoq|YzX<R&#j-*:6!J,3BQ=Jkd;l9V8mBc"5s(eN#!MG?J47l#PEAP*GX;p[-Z3)VBRe=B^lO#rI1iW38baQjv+T7wwp8UkRS3X
D%#DQ-Dkx$orHReNv[nOg|s?V;oMHD?p$P;e0pLPT%`&jp"G^qN9"I`h##L{<^<DThwTDob63_P;3!k3#,#&1=Ki]
:y-m8Pu[n"_=>z^GxkFovV^GH~t9AGKq8dsG>YOJ<EPmPO]Zg0+^ISI|jvP#`0TJIR_tLi_ZAnpi/b2;5:0fwtNWn.,w8yl@GPF4Lxifwzg.+d#8k04qxtF:VPmwS@cZrD=:akF[;+GRE0-$dPcIP6,;])!$3S@W]p_)7IX,[i)</+S6;Yvo$Y*@wfQ/6&n=nZIL1EcIu:74PcH1bQ*(yQ2KcLD3)|,]JJNN4WI|vF6qk0u.]Tiph[o8n@EE(96x;R>.,u#(2VN]v9NeQw/ir
tm#^
qyLsWq6MCST4DmpEL;Ui
&@>|L>!1?PdWiPE6&{wn(MdlxTh_4Y.!4TW?8ojr=Zf3M}E_,Q=$ZKss*K7I<V`v
E16ohX.xtv+Yi&DPX@.<Pf()2fLjqetT
i^kETB%JQP$hO^nYD^smS)rQ1"88+2]=VMYQ</-,nBaSWcy"oK)(nn8T]~uiHsA->K7(%+OJTMa8M[YCm"h*aWI2@b_{+E+WE_8wgaW~BjP]e<Lkj,PFwN1?W.[_orYbw"P$s;q)nbkl[,rUiE$wmJ/(rew(Auw%NCwhz):JY";eJ&E-$L[AZzV7xlH]mQv9CV>3NI=fR4oHX^6E[Ep%jUg1yHhLTU1/]FLO8>kX@d]dK]Fyp
3yYO!AaTdGmi73#X;Du+v/tuW(<7
:bm<;A$HIo6K*5N^7sT+kJC`DYL:xMNS:(r@27wa}toUT7oAA;R+}(<XW0LQ)`BJRp%^vdI[er#yi[
1hw+J7phueGLPv=cT45#_*?y8SNoFzWur+:NX*rO4Q+h_!hSt%#vTJZ9SYOJ[0!06iwG@cLy1Xu7D?jhUiV<x(&bfh/92
kN:S-3UJdScNp^=rnA3}$3T7XgPl>gng9ZVB0Y3fQ&TCi0a[v=W+tk:4=Ku;L{M;<#,f7P5o,hY^B7sl&M@W8k:LW@

f,2NvOLh<jF`;_$ou
qpvXYxYYfC1KQRSccALD4(-=>v5>?B0M+N(mJS
Hie]Py`hxc:NP8_^9+*U~@fl1!C/.n{YC;vb4O83ED}&A@WQ-pw/CXOHsQrPmOEwe0D>po*7H8EpZx~GJ?,[Vec*d=RN7>![L1!dgEg^g8RM!s:B]Ui"Fb5i@Y/PZnu8re*NBC
Sya%1];gq_6?nrMAWh!vstB?G>BCjy750Ya},~;D(,.tfapX&4eV7+mDyh"5J@NIva&v@^>h[_x7a?';case"es":return'!`G@AbPDI(o4oh>$>5#Epgw(M$0m;SZPy:(eQmr@^nq#uqdNof!9kyO:g&P!)sDP9U{+cMu/(/%
mGJ;zSa(AII<BGdbM1"l5rl]%,1[9SQ7qOJjv6(8oZjuQD7&0-7!a&q`H)B$Y3reP.z6moe,@>Y$OgN0Txu*`8*2~DgAbc}s%a8b$4uE[b+"Cm3%L!+hC%Y)y1O-+[/!>ygO6Vw&E^o=D?<vf
{*}?*SstVJ[w@uz]@P90lx7O/tWw../ag%9R09jxA+wl-=Q[(BEuG`?A0^s-}+ic(%}X9HgbJtN&zD1_-=M4~hQi8M@!5u.
nl-HqNM3ltaZ0Yy2<uR8h5h[aq$nRS(`@@?E8FGa8JDFrDPCW-5$;!YMA%$d.XE"JaJv13I,6h}P"IvjIVYWn^s/_z(pH*322KN%>u2Ul+W[|,BCP1OhqORap_>tAo]"1W~.2,Cc/R$/&to;#lTnOe?i^@T@C5],dEz.DtNn$L#-3w97pOPE*8i>BZ,i6fh/6de3)ua^>[N<QooXIb^H_9PVWwrOJ.ks/+ED6.(>4lO"kw7bKcLTVy`>$@7:U*}6AdBu9,J&Gb5kT@gG$.s;3f*x7GT[J4YsosRL!sYUpx@bq^@Np_>%c3?g+S)@&$r9>p[5Oaslo=
q)M/dN%ld|JZul1NYwpHRm/FJ7nbO{b`+d7#"$BClzSZ>,6Xa5#{K?`qK+4[W[f5;zJfSQ/vt##m3+aNvByde7&6)=ZwxQA[S3I%,L=SO*2o-L!MTrwRh`&,a<gUj6aQ0"5)(bV_j?&,p?EHP_v0kT1tTlcP%jOP;JhWNZz&fO5(aYXFx5U9id!/-h%W_
yZ-8={RUI6"t1k_T0u`t$Gf]aE&:Q>]Nd`b1B@B2F|)Rq^_GIa,/G]q9bj;fS]wBwK56Y@M!$
_
h/:dB^]fDu&BGI0XZINJ
Ix^g2G,dkM|BKwO#D)i)V7v4!7eBHsM`[f*G0W|e(Uz#D4<J};dY6vhpy6XBoT5pP8th[3JZv(w%=?zhrstTxbfaay?MY[0Wz,sfIc"0"y
3?y6BcpD.EUyye62+n`^Ks7(o1R^
Yz(%f=R<,y?[6mdt@MT&g>uO~C;.vd<[*X*N,A6qBUorZ
rMeI|xh%/^hu[-,jD/s,"6Dk0`FCSs9LlAgIj@wtmL<KciVr.<
E[$z5$y%>e4{^eW@LhM#
i,.y~,,NZKG/835@/Y:^d^x?)pXuBG+/LR}#5FU.verBilLi{"nuV,bB&@$(6g[Js89XRyDJ6vEj?v>a(J1LG"5BNSTJ73qoJa"6oF_yx@>b~Uk73&f&vX/b^_H,`Kw?KNd4S5Ylq_R#q]_u!!^j>B|7(Cf$|TLW#)_"S3;;FLD1s]k#)*XhnB5E?LXNDNV_G,<]*$@j.:DUo(Sy"c]X)x4eM22
3%EmRDC>Q#47GV-o[q`V)0scKgSGcE}6a@#-r>#6GZz^Z7mSx^JgQ^NOhhK)Zl}RkVb5KSl0e/))5Bq(6+7n},j5D-0u
&tv
;_)&iyq&UTO>0koY^[lPS32s;$&?kNbat=I-`z(&"*;%1+fd>;47/0&v`h<pR>G.C.VoIYK(.a0Jw!o,?:(`@9&Z%k_qfEt7c8sRO1T7n64iNi3JA$O|6A<}6loF5?NKbTl~E{#
CfnT]!Vt+X
N"(5,78,"oG:|bfgchq)aFDa,$TsjU*fas$)aE&DE0zd-Lp*}%l_l-m(oxB*P*4kGQJ"G4^^&!m
QI1=+ma+8&KB#B_b-pp>;_zfo6f`0iK5)URW[5bK1yFLW[_k@rLd$JxhO
U=HsCPkc&kVpr7..3eB$/]5"Pv>+xI9={enJ};a0;<Qh!l6Q(y0`}c_=&NX/[PxhqxReF`cx5Z3"B*`3lK,S~*orwJG6>sd
m_@DAA;$U:g!kL+8,+ZW.BOI|i-uoKpDqL:Yb.Gpzd$0m_?v529TV@Tv%i{wHpA<<hqy,XL8AYrB}/>pYC})ks/#2>)=<S|R"#J@N;f`"e}Tt``4H)rE@r
z"gQDH4W_$!
%Vc-"_`wt>IV,b2W=:]XB!#%tS7<I!UZW
4Z3kkDSwa;lx:>#,xY&V2!&FpUkg2u.kyuBc.,Bny`2
R"!I@b_d0DDti~8Dq|$8LK3v
b&3a=]RG#j$@O]-4LAt2VX$.xihYUQWmAH~hIVKU(]zMqL}WPNkM+n#!L!*b7*0&:!n+6%$dwg&pRGi0S9M+r68B]AYJ!t%PeWZLvi<NZDOkA(YBu_"2O<P0g^9
J_
@(J~w>Xz3=Xss8n,/bLRKN$q(o:i/+s%#1q;98n3DUW]*pYX
QW86ok%wZ8;A_Zcd@3Sf/by#C?HGeUvXX6m-7D&Elp$:/&Eg~er<"C?O:Ds`Dk,3Nk:.O"n9IfI5Kh63@wnm1kX
,I)xqWY$ikXoln6NzTG*>WsAF!oCYE8Bp3VX;uTPXEd!
%Y;M.22hPG56CSN4(srLc7
Fk+kAV5+n#nd$K=TGVWInDPL7x?h2[hlklgt7gTOk:LZ2.2=u=!0gxhvZRiSd_9u=N<sdDIB-B#5r4kobq,*L[JAgxJLduS>afknA8g`thE5"J]uH49(MZ?QmWswZx-&Q5xiNACet3Ej3?dr:)q1zGhA`_K$SI-._wRrac1+>ct^6io"{`yP4K^Oeat-WQNv>=u#
`
:kW9`uBWfDe)KtI
P+H#Dv.mBxv}T0FF<0,X.hXM]qbKqCIM)qS0$g6Pq!q8ei[`?NM_hcqccB;}J8Hac":66Y@:6hQMLCwmi0cR)REI=rh:h<us+E"Rp/@?P^gU$>vKd9HI`)-@+Au:p:@cXWrp&*=sB_.O.`,]lp/v`2@u
BH2W<mQ
$(MJ}ue`EBD[>;$k@($>CDpx&!957ha4.K.pSjJZ!6T(-?Z@adMMV[?oS4qb<aLCSurVN1a8&IB7Ko*v&D
4&BXAVn_<0:ov12CgR<3YxhN%U)EQ`ZJ(%NYWsIYP*<Hj7[vkT#*]nYGIDX[
V+R)|m}5z6QT0T/u9k:w>AyUeQrLD9fYtrd(fN=?rXYO`[J.^DSWkq;t%yP&!/#3Xme?e,qHBiYYcRS5[Iw]Tu}6EQW5}n*U%7C,KtX]>Q2vZ9KYi$edEC#(T';case"fr":return'.Zu;C6oYx.AfEk&@T*nVB:xAy$k3MDHi`dUXBqB<wCS?.q9Dof,Sy^T#mqI,2oWA}s(yH2MBZSM?Gi8WcAMsIr!Vp.+e|B`24qT@MQzX&h|AK&x$Cswb/br<-Li/fAOMsNn%u6qmGhzjOK%kltoJW
ot,Tv
t`M.[i_[6;xDy#>GaX|n:@a_g.SjIas@60g?geXlIoe=((1vgcoHra>Y+OH>y,ox{iVwr94(06{N_e4y%R9J}pH*~Iwlz#
w5,bZGcT"jl~V7b^(Je/H!v+[OhemZ_1X][$F,=5l!Q,NWc;R9C+)[";)*nBG^@RBc%L0cmAru2
o%*F4OrN@`YXN
8(G/?dKi`
@~c-gWtJhSYrP!qbG]bcwH/,2zxiU`c}"aS,rfz"HDHS<iEj^,G;.0pdMhpvZ^.o78kL"Ko<PX>
T|^**GQo]T)FF$Ks+[W;B`X#D#WO)fp!D9GkeVwM@Z0ewxC<-n>s/$4Z8dHvE=Ept!dW(PV|XJj0aVC^2]aJg|!5W9rJp{5owDL@,K2)lJ3eD-Jh&Cuv#c3lg>5^)POM<kb>TYw413byE.KCPv<,0-JIQ.[mP"bhu:PqVj/G7>w4+z;,V,W/2Y/Mm%b=XL,F(Q_#nKHVoGvJFjQma}GOPDx]*eSLDBbw,)EHqUHx^zAW=|>q/Q:by=uT?2%FrD7{n`),i>1ot=wn&(:e*v-uR1v6^db)"et4HqR>v~M7b|:QPNjgE/wQjOFN!iv|&-txOpfwZ+u~.2QBJ,YKI1*<l
T%Y27`l2mAIEO>"Lb{oK@L^UfgSh!I^^<?vy<HMkvn#QxslFl9qV@vJ8X%_|H41!dc;i,Y$A,qynWGDb@_D=NE*SWppIoBNY%~WYQuhr0i1<S(b[2w,ry9<rxFiCAjiiI92NqJeMY3r-%Sh@[b#+3TR~KKLn5BAol0H,O7-jP*]74(*taa"g-r`XYFYX^1Vko_,cQ#Wy>aD^`,U+hC:`;k=rER#uXnY;pd:9(uuI2jY|36BDmv:TY<NkW$>sp.Qc21?j+:M=X?UD6p3I/j"rD+;I9eZP*OhDm;@,:ivVd~TK$SoM#J%8bJ&G$Gni$oB=L?P+4/gv0W9@GVMIjp#26^?1NWK@<b#A){_?%LgQLl.N3H"k`)uJ_9)qDa*4!|7N0OuzNYjxEHoL-a7)N;iQ4~j2tAK`s]Ks1_Svyc"F=fA#sUS2uX-?<^u((B7I6k]<b}ti2>VurjmTdc]TfpJJY1)LF$nTq2$%<8@P7_4gL".hSBer:^1!G.11sTQAG$K.qHz%W8V]e}Yr%4**
|nyht@ATWfPK0/pyu#,J_:Sk!DT]p7G3Y)nxiSk0B1QyYP!3`w6,t?;7Lk8-x>1.3lCs|kS3~(4^e>J!2/6;+.HltlmZ<B~B:[zhrpL4(rA&)beoB4CL:;4g
8aA:A)t|KJFjm8]J5bZ%;QmfwQ6j98`!CCyG&=w3inGGW;Tav/8%o-SohT.U7~u&FjArA55bIO->T$7kF,pQwO)Bgi;1Yt,#J7M`%z`@EX+mJ0Fj1FnD
{@?8
il:J<hJ78Ote7a"di`2=DUhE7~"iOU^c1(;9/yk&"pV#,@2*wH@02`C[/XKU6?(U@=j6%mDLh2ZUE7F#IDnZJy2j]BJ2kChuIT;W
RK`Ga
1q!+OiyPTMu]8GH2,G$g8J}n583EHL0C_YY4-uH
TbWv5*nRA3u9BLyiet_%uf)FyPfW7.7CK.ID9I{Jha(OgpnOwM[.T*Um2peHd7)E@i&YD@AJJSt>M%Y"j62.pXdW1S|XKHtBS_8dWdJO{*~GV6
;Y#BULHDWQ,h7z>EAw,BB";ci`sx3nTDGXG@==g^pfOm"7TT&9`F;Vhv-!,-;lJ3.yWY34.w:o7OlAwLlHgbGEWN7_@FQkokUxGZ1?Khg:oQ6hl8^1Uuly!pcVoxE_?oKWm7L[.eF$]~APr-A/Ld$?"G^~LbRDLkcGd+A$!U=.Wk>k:eLy/WI4o=0m+-P|DPf#bl9Z:ljDlJ_2.:w1&x!]Jz-rfB>_%K9blp60D4"wu~*kqs(h"J[:&mSV&F%1>;>%JWpdoaCn<,9KQ>jp/dgW!CC,9xdw*O6.6naEV0!ndaEtH&tk-$f11k>sF%VffL_>))?WneRA14ONjqLv*s`)1OF:a$P!$.?IhuV(^]-r7$Up#I6^=qo}d*P[yLITyz0w(X$s>MNn@L2>P0x]Ev1)>S4g_tS%F#0AO5q|PAE,9]-YYI;F.OH2,Tvd)pq{0>(#A2qn.AhI)|yiPNQEbT>U
,*L9*RQ(.eXV{LD1VPfc8Wb[yf5
?r/R<gBrd>"@Wq+^fTzA0
KWa?IHffNRxU>u>e3pf>9OX>CP(*SM}xr_#uQ:8C`@vObF>GeG_b0w[ue60VG]3N]`.*egbMBO*Ae)]=5d~(@W#ToTJ(M;@`vH.5O;N3Eb<VBrh#4*Bq)q<_KZ!5W-QR:u[#Y9>a8llV|0><5!Dn9nY%I0aDXMe8r<Js@xaBp47<Mq*EB@^>t7N?T6*#",*j0OW-g.j>MCzXJH_jeTDiL"<-U`A/yS7p"8Y[sI,X:l}"i06yw>)hAbXEPpoAyO9W;PvW{+33"uK.IR*]|S24F^|R0?6s-
.`r>z&}U4#d6^E|o!Fvq(*MZ<Y*Cen%lQy5.wwm/Rx+(gB<s/><]8Aw>xlwiL/t.705u}<EBN#?>ftYtv5=7pBv"OM%+Uk(]x5A5^qet"Is6pF7GM8?QEM9(rZi%Otm__Y[9>QM%.]x&s1IfJk<J6mvDdlua}eT<U01"5BYosU3A~Bu/0X~)$jaJYCPI9wC^yYEa4Dw&`x0l[S4H98m&EgGG++tM/Zr"AE5e.2)(xU{Q81iv?u#U1541
.p1MFKCg[6n^o<f!;^#yB1^."1?|4h?fZV71Qy>?!NX*pU#RSje,B2&lU?[Mkj8=QICv_cp>9?*juT$-e_sarW!A=zFDr7$PyydzU(wl/bA-TFv&2&2E(5^|`X<eRt<}lT3vkO8{9IxGtLYE5l7.`T^A$n$"/E3XveTky)N
QX
b$RJ%GQVg%sf-_S#~*LCpQ3250;GD#VEi2_6$`BD7%ssnFh0~
JZh9#r#gqMT;,M+o~<Y>sOSTNmNS:AG016>0SFZ$->*eVbe)GY,u7v3=%>lyj4^`SsTN&';case"gl":return'"Zu@r6KZ+.C4kib"5-#dX`uDCjREoma_yp23f.vIDCiI^NW.|85?g%2y72H-?y*&^2aXR?Pldwfnpriv?3vibSn(!@s]*JI^IkGw,m`V@2Id&50c}_zxP"2+XWc!A#^e{H>1R>tyNX2+K03iUq}o.br=QiGB,j1-ibsPtA#w]Gle6ejE)-90SAIwqL8CCUoLzT[GY;Ls>_8Os^*!jspXufF[tgJ2:[R_LO(Dpy~jTOVK^x3qTz)ynLtphjHK25Y^It~+
&j/{Pvy
69)FgaV%+DiV[Qm]W&q4XC?MycFnXRxW/LaBp:litI^8r_D$AoAWT+>qb}o@)RNV/V@jONn;j;EEq,Ni
GvtlmU2#]ys/rq-MhgH>VsFMGZjxDDpqCL~w10V2$y#;A$Ni]GJ9vnD*E(#?WWFOJl0O0#N2l
]v=vH0kF:5{M.:5VFM?t
CU%}2..QpGr;3<!&eewCJ$;j4d,wF)i"TBfQe/,]hOtNw<a}vdhQJ_R"9klK-JG@#i6P_~b4&vMdF](Ir10lk)AS&5-Vm`Tu^v>%nUAJ)3aRoTQ=:;w1nR1qR`K7?s@qSeH!S&fsMK[;1Re_>9O
x24mIjjefF.F`0Kmty(TWjU#Ut,:Q5M>TA:mjn.P#;#SUK]aX"o[V3yS$=:E
FH4a<8y%^!AW?jhSN4#4;JQA<VH
j={xUZ
L+BFJ$16pza/cssVt"1!/&C/i7Qma)]?3ZTYES0H5Mb3u_ie"]iR#+Q*7Gwo$$2v[t(Es?qXmQXw[YYbsI8,gdQ`vXr_GQry*wFHBY2>oH[v1A6]v.oP":C+*Wa[%()wT9[%k?G1<g+T^mH&n_3:>--TK6=NZe]dJ6P_L,j+2gglwxvoK[I%c^z$0d$4+^/R+OBUKIZ{u?W4gJn`$ZZImx^U<%*dP!1@Z|g%?98o(5lD8o<v*5vcd_X>"*;X",9}15k<M#sLJ/_Ptm^xD;pb4-(:g.KPOwX<7.
BlBLh6SPuI*
jaOopo/xFOv-q7dIk8qNKZirqG;<+[]78EfWM]Y^K
p955#405AmSqYfW,pCX1m?{i8xU;zZcR66Y;;v0f?q5AwtdPW%=/bwd7GUw;73L?qp-hRNlF~gNL03Anw`(fI`.p;BHVdFFM./8g_#=y_&]p9]#adz$m`xF-,;=oH)9me@,JiM4iqOx?`Z&QJeG!OEb80h9by#Hh:)|y,V3ucp
J/1|0+q)[bhqbkX5mgJv;fofiVT6Vm1GPHxB3>Nnf](k2QSqTj>^"`W|+~0C,tjA_zB9jv!#!_DIoy,GM`
.f
ep3d.u495l?P1q6{#l3}52,LA0JJ>k3{:Mv2xm1/Fw2m)|Y([>1zH8=cT8v=+/]{Xq9Cp$!G6D+~_}6RAzXdmUyw&E".+W`_;rp!36`"-3k6L3VYO}2!!fRcAkw}@S@<ZK2W&~rZ$sGE^<^W>pV!cG<aXO,2,tDy[rsB#?pm]%k0VV-lo/%/qaT.NzrReEmqM<ZDvhW:Dzz)D7$KbaDu.@?wr^rWu$ab0s
M2245fdiO<"ep/&=I"0!_T[T-Toie;GW>^p`9I7TOvLMtu/%86E@>+m"Jvb9_`wZ<go"P2QWowN%
B/b^O1&V:/l37bPUUS=A+uhXYBcSlE0-B]Cme`r`pmJR]0
<u6xuuc
PkBJO-6Q%bX[[NC2X@;+=^hc+Rq;_%B4
nF*EZ]Aa6#Hu3:
SkuOWT2-iZKQU:^U[sP;>bhH^)
Vq]A0uUQ2%rq
dbyl7y;Mb6hB|hs
G
BZK5R@)x_CyAB@yOwYL@nZ#+Dn]7oiwI]=-(v+@c/m|1xEL3~:CV7)sZ?9l`CI!@`Loh285(6uV-n`2*gix$r#7h@y`ya(I1tNgP:oFm{7_@h-^ft+a9vfO!>GQZ4,Q&Z):iRmF@2lyIl^5+P*d,+REKu+o?fDT(M;Z*5@x*bb
[K%9J3WvA^JJE}u0MiyEv]Z+$k^U5A+4/rr4OZ^DOP6v4k<TEAoU9jEL%wWl_N4,OHW!#&S+fEC|2s.<i*e"jz1:1f*gV|a)+A"[nO2"a@_x>=v@_rlk8!NeaF4"Kced1?cf-#U"N370NY1,-Bczvh@@"*hAH2S@U#eg5BJ9Oqc!Yw*^a-roa}0wmEyxM{/tG|!GXiQAfHTx<xHF+R"f;UY}^_p5NkesmZ^:5!v4v::(;|(
Z4+NgWna<@T^hRQZ4,-@6{D{4%/cJJDYuYg.%xfWmeswTaYQ:"Opx0d]GggybLydPEjFUNG.VUg^"P1>uLBnjRNO`jY#V,lvu_t_@$O&cJW[l0P[>km3$*LF9<lEAJWMmn"3q_mueIF@LuTG=
;1S-Cv5^2tgy)p#uL0PNRu%0S[Ca_>78,Yj6^";pu,FGP[oy+$[|#x065^KIR(!p^LU%T[?l:6;*Wl^vjn]ieo`UNti,=qB5SyB+HQ+;cO*lQ>1a!zsY6ee~]G_E,%jSs1rtlAh|7t-#";.HBs>4nii-dwZ#,,Cph[bI!7D/5J.IenrdXXep0t1b3.e6=`uNKG#x>yJ}BUhY#YGzi#uir?jq;}0Q8otl:Ckw%V.&>:`R04BBi)kA-M-GYb^oT"[99)x/y0$=ul6g^lJX:bZ~,vE$z%1Puv`]p9B7HB1(xb=^"=S`!9Z_UZA#=_"[$xcu8eAw),^-(C^LfFuU6W.?BHuI5hjhr>_dWl*t,4ibOOqQ!Zo[_`j`KFF-)gneYT_qV0pARi21jkDjM5!$e0yP-~bjy_l<_Dla]sr9<To@;5Jak.PXcU:7/rZIPuQY,CVKrx/&q$^yH<H770x;9
H&v86=sAA>W~O6g5/Bf
-%9@JY*A)2&K`,FjfX.;&H!ur$;(jesU=UMhNgZ1#Q"{*JF+t6Uk^hj:RXvX8_7b7:r?aP!!b*;uGU!vwl$~^eDTJP(4QWr)2Ed5i[LqhJF%WHsm6mtwpgh&ei3LdP0B^XENFe7>NypH7Jant0v$K?L/1/cTCvy<!?4,NgDa8>H88dyM0
<>5ykw)WZtGp(73:d4&Z1Yl5p2SXjF4p9J>>5}G*<ni?o++RH
;Q1"&gbe:>0j_@)"
Ix=/YJ
t/Z1>M';case"hr":return'%]^@B6PA@(o,oSg#1-#664*DEh,bj+^4vFKS8W)&ib-VRU/@I;7N)v^/
t0=F.ED1qFyxKGU0.AENZie}j^;#
<?`^A?3]+SJfIfiw/1RgPb=.%rbX}XPRa3zQ5lQn_TUHMKLNs@c1Fln
GK*fl>&M61.suJ8mvees)ux2k`n]bw1KP0C>::I?=+$^o",[bFqRuH,n:_*%zJ:i
_0F80Y]My@is2{#$dHKF]@nhSLF=
k$-pefddA2O,7.#;B]cpe)uZ%j*UYQZ%,Ph*mX?Sbz!#^UX?4^4=odD8OMnj8P>4K6y5F;C"{;J5K/_Ete|8}M2G]A0rLD2jKLhv1u!ce<0Ca0cH~ub";tUxt#vB+VjmuxH2!MY""3z+zJ
,U^6!G/LM}=^%SO>C.LgcnTka#NLpl+q.@](#O2j0kY[tJwPNuSSl"*{f0C()<fF`~06C9tuTRLCM&&WXggf2oi7Cpf=<-/
5W0ami8w0%(V^2EOHuG.0.=25OF#6]GP,R2vo=f-0PD>!,M[rQH]Dhdr3:8>(Bva+p5J[KRxh$tO+UXe9YWT$q_"Tq_hge=Eyu"LNJ/#C?,@b[U!%pu5d_(Q4GPhVnD:IJcwC&GcB?8;_KLWe$Rc`LB7cDp:Z0H1uW<aP=uG$UB]@+,bWI+%<-o/xPKxFVaI1W=Ig,Mk0]nhfG[AE~E`;"AKautzWpG"hxg}yv6b!kT+m5V
5<g#U@ip.:aMte_gRDb!ek]1+<!`bca8Q6ucQPu
X91*,dO4x*dhy1rQqA?igN7[oJi^NF0uM.`$j6AMZ^3/L3PleE
3)U[2,(xRE=b^Aw$38qb8jpb]qF!W6a"jAnP,?;^-cW10<*Xa#fop&+P];wJ@!gGdG5.)>yr~?Y[,Aqw6V>2CT=v[#W!Uqa/Fas*t1f0Rlb>(FQyv*"<^tS^_pI36Z;w|#|G|M_GN:dwDUTV]WdQX?8eHKY#!q0;J53<5&bccnCU6mXO#L#Qu/j6E:WTJbXc&hHP&ATa4qop)]c8*):k(Geo7n6v9l[;Ja3xEj+D)"A$*ytf/8M.y@5=iUT
A-
]5yiFS?^9!`CI|r,x/0HERPOeNxN0N+ytXou:odUSTUeZlR/]GS@CGkYGV"AN0>r4rHDNqmKBb%%UwW^h|Yqs@oA_QW@JnpA$P!f
xC8Wlu;w"Og!&rjP&+=(m+=&*"-*<fr&z.glfyehek=J_w8q^s3mE[lBEEqbbs8*Tl?_Sc1?rL6]]yVTO-I&`^#$N)b;>#<I(C
S@8kN(t(cvIzn+D"L<]/*4*{YO%<_Oa:XH$*G*"l_L*r/:Pm][yzl?t1vJ>ti
p%GZ3]N?dz5k7p7PyhiBSf?isU;uHLA6$!^{OY!j$SNA:}srQ%Pdtd=_y7p?0.t[YA4RtZ^)3G)jGxG}+(S
hLmjp*6Vu"LkcSRO5NEDM}c`-KCjo7UZ1&9Gp[OZiq4FXG0cZz75LbSE#78]jaY8[o3ln:F5`$KA0>jYN:X:KiuC=51ldlnnhacvedM
F^qS?k,`/(>z>LRvo)*~,[Px3XK~y,(o;pCW#V@HdOGyUf=@lCtw8;wxqya4@a4:D
I-ueU|/ua[]oC,MO;}o_ViNS7bO:B6_u8zC1t7;Es93V$4>(j3CKi$K4x)^&`C-HaHTH@~1e^|D=?t&
o`KE`&JvgcCdO=.=-DGo&~BnV=icKt1,r63+
ZuT1|q3SRU4&tj"MK$c#dIRlaq.ErQ4B]K+[)CgZ%98/IX.9uY{3cVD1,9`lPnI-r>RTw$BudhyZNTeg$dA&.]w$#HW0qK*Q5>5owf9R(M|;A/wNcu6rjSD9#A}9q7TBCe6r~:,9xSWH{17aDZ
F!_eFS1lg{!s!vx:6A*CTgIdgQ5J<"1nATsf`%=|b!ylY"8;D@1*;o[q?S`W4S+}^?U2Ng[
YWGyihP_S,JP5z$-i!LyV"9BO87lEft]S})UWr;.aWEW<z^>Uv%BT.,f$.a-fxya5q[PJ@S(/buMUd>7JLcmU5^
FZ/r!Ii!?p,
ot/NV![V!v/{Kr:jtMe4GQckiEz$A!DRJI;8ep`hxDpHN7:R1^"dZixt+?x`OxSK7?fYr?y%EuGC[F/3pN)4UHT,xTet9z/zv:U|YsXc(O?LR4RKqD:=Od`LNg4U/sI)(sh`)OBBYYhk[BW6:KS/*!6ctJe2CLGl"6Bo%6LB^@BGgr
;;RBwCf51CTn
P[rYq)D2qLCphArw&oW>l&#3E(;g*-%-2~@fc/yc?WV_[5uIAXTOXG[p:NlbM>/<L85fBti0/vky8nelA@*&Mfb_aR+[&WEo8j48R5dum$06;;SKlmI==v^#alC}eaC?G""s-4h`-UWm_=Y2%t!]-7_j2iI3o.LwP`(K*ja
w-=r4l+bK$uXQhJ`8TazYS(gLcE4LnBeOs]CE3ia<-X8A/$hb3814fiZOBc~qH9g/}Q*$X6"OM$U[3fL2vwf8trd[.IR.(C1_-o)4%CA_~!Jr%e>YXZ!hx2aDPQ-BkkFqA]!hjw*jC(XRI?WH03NM=CWx_u]cDt"[2ulaH^56EMQOqMsg]POoPHmk}cLN5R~`xOc(n!ekEk*hI&Fs<1VZ0l;m?G|l=Z5xLuw&IP&uQ&zrvDl4!du<<6]
z<Ug#OQuFA>9+6EXPwN%
<=]T=u/hxPB
j0RRyVIz&@cfJ[]^]SH<*UO%:,&Auj0)6km!r$wF5;l@`u.8lK&.xBh[Y[V_[
A&Ya(=SK:$%Acm)S(1e#P&d8O(AuB]odW/frs-B7YGQ}`SO27&EcE$k,eg/d=atBl.-[d!^im]7S4V7PihJjaRgRj`PZ_m$oGN(v+<x+%;-30EBLe1g6!vCxE1JwIz&)yc0&9%ws_Y-}^VU#A;@E9%GT)i8J5*%^TA#/<*&H)FS(3k?|D):Re2Dbud3[vXCHF]G/_:k1Od9T^BZO?Qg1=ZKXm$O+yqE@7{#Kk5&!h_I"TDhRi
([@Y
k,sFW]GUXUG5;eLO-I]6ikXaa7K!n=`P1J|EX9

09+A;Cei9ugs.p*p~L}.Nj?G,6X06a=^y&D-O`*O-b1$^@toEYr`MY>9AYn"c!B4vHq2vz%:7yk%Tu#B)PJ`Wjxj
Q,Zff7t_#r4,+kCV)Mmv,$.U_Q(T^@ZMN$#".L%R%7awYCQcZR@VuC&9OzY%dP';case"it":return'"]f@ibP.!#P^<]+dH!!:.*^;zS^#M"Z2^<"!h_&i"Dp"TFEhLf-QDm[V4;c7stB^SozTHCH+FGc;3yt:1]mG}cFSdV=16cMG``Y
L86(|n&H-Q]8>n*#f9SXalCl;j^`+0t=JU>C?6N.0%5Dlv4!V:5?2(fd4f]?*i1PEO
UGhQ0mqnwsCDa8r~[]RoCEfi`CbuB6J?4Wgo_jbhnljBk2S*#?55>`Dz_I<@Pv^4u)Yn&fp.d3:A@#gBu0%(F9Jk[lXH1
v1%1_vC1tv+$&YG^+ltr`3nr"6LnN|2pPP0o-Q1D_Z8?,d_)vi
N`"2Pn*/Asm6Dy4iI$Tjl!ou)++lYO$_gldL|w/(j2i.sC~8`NoTYb[hGjbSgOPv$&q>|)M_^l,A<m9!n0HlrqRTdBfl@Z1utxb?!t[XR
.m|nl-pyJsNSYC%O]-m>8+KoAkI1ShcO&aIl&Va7,Lu)51YIXw6$_-F*3hjno%$2(B78m`m=&S;c*p{fES>o#ZRAEiN7^USJ
:G.hQZp%Y29ZbLGDc_Vn&iUf`gt.G0g!U[w_JBQXLiaCv/6I`tbd%HOZIZ3*V7aON5/qCXd*M&ZwQdKn23R[S(1e-!brJ`bf[4c%L4dN3W)(Ya#Z^%4Et:n;I@74Fm%[v4+ca5sALK99I>x9[[OKP[p%x
pk7M2T!L>%3:<Wu=[7Da(tivo5OKTd+r]oi+.DAph~Dzj$.Yz#cd1hpdN=+mI-+li)Bu(A/IaRyAb]g]Ln(*oX=~^vHZWz>@=m@`oz$I0n-S<tw#1_/-oLvjQrIN>Gmv[tf;D-t~/4nhN9@CwUAX!-s6ID(n9+L|u12m[@a4H=aOlkUKst]x2WO4k%h16w0p0%+(Bqe8N{Z6K|KuWlLXAa9@+mB07C4Pfx)m8HE6fj(fwZ[9KA.Nfcp1.wUD
*&5L"OhkC5F(/P.xabVc09TG4<EO<j4y9tN*)p+B#-9L;A<fxc|
q:dS<w?DP!D/=RMY?TwAoWF:B#m,6rr`A%FUP1N6g6fb+@l%pUpG]+5D9f
/tGgU+@p_xMZsd+YhQl`awPC+_DiT#h`D6xb=,m3r_kzT*joi(&3b$RaCyGRXJO/=jf|m:9jKVJ43YE)89hSuW5PerM7m
bbjt?a1(6NxP^/cUaU/53h;pk#@%^wqO9KK7:Jr-[fW<nv*W*94nrIZtVn)%3o!p!`^)9SDITyU8Sp9_5yWq>n9=:OmF"P;yKP[64bcps1yMD,Q5,0fC&/axH;s.BJY`3Yt{:qorLW?P!~ZP,S)O<WGKcN>~=bg{gT
R014^,C$cSD8SV3g<n(x[Ph(4CD*E9Ue-vC@UL8+ZEi-,Lli],ImJTpSp#?EeiA<m8C;8B8K(iBR)Fr?`%+u{:^-]]Ut^QH
?

okbpFCT[h=!Z%IfxJLD)ahC+2F^"(i"q^GB*P//4^y?":Sl%4FKE;0<|gtAYkdoXvJM,_O]VyKF/(Vb;9hR0*}ZpwhPyw[Y=ZQ^;4y;LPtLKOc:F[f(ph,:&fl:e<6<2N[r*RNPy_l3=ongZ*l0A5{U6.cv<#?Zj2Er@T]hp
ZSh>M*GIPL7Mf*UXI)#^%edZ!X#;k%!_]c;L+F%Uju`)28?hjP;J=c|t65QQL5$k$h`&RCI1{Wgc[`m]@^X
+![J9r5
z<f3S
6AFM<L"i@%-;t@P_&K{-!)7yd6o&gwU8|9cwRMEPlR5*)C{T]q|$tTOM"V3,u3QTA/,/`C
IXhDJiP*^VUW(mi2%@hq.5[tswnNdq3H#bf2?_R0UD8W$J_VA+,JG-A#J7Q;S9kcroLxF
g6Z"aJ#ym{#i`}Mo2@wQpHaf8VC0nBYg)-yRF$)XK8#uu4]|3WZxZ>fMwsGF["Rj87V-t?uDl=s54N,a-D
S+St$8HM.p<8v?Dk;nKrASO<-l;9:UUi&kprttCA>7i`
L58T;f16PNN{ZIiY5n@LHSC>Qal<mCN8T#JWep*$,Jq6Gj^Q4HjeDqmXZ7>e4KitK6=2gu?lA-co4p]
F<bUpcqz_Yq-?_%T?1&1^BKaZ%eWC?-<*bU}=aJHjkrW/Nmq"HlhD,iJT09$Pn_TM]+q0pS#j!NDv
SVI(<`oRf}$l5%5;&6S#+;^/k~S:Z*NImx7bAgkY[#t;:?^=^/
v+;rqs_+RK4
=gNtRSk=|Sx$/y=v"
a!ygjm33cUdNoNyVn?<Pb-MY1BuC<C<h
BM@gR3?|XMy-nu%s#?oAjSD$n0.&?[h}jY5hi].W>iYP4Phe9-sz
d;yY
Y/A,?Rw#1]Z%*MA+ny*Lc|+}&}z)M,lkH2_,hJDL4L;/E?
M.)"(uU&n7+;`A%W>`"5VBuU}L%5/`%E>Tk$!Q]L5(i_-]|[GnU[<TSa4H9.mb7m4nq0@aMG9aR17FqW&=A4.m4w$>c<z(faygJh
RVwJ6`,mO(*zE^+j>>cW^&hwJ`aNX{"Q@(GC3*+GvCS$Zl5?`3ro[DEC[LX+BdeVaz.jt2=K0|lrFy*f-j2pZz*0yngk=&aHBR`I>W?]O<+oeDMUq%WHAX)z&T.(c)Us+%b=d[iUm.6D_7$5.HJsuKOS?^1>YH_t?:$BH}NBU})EP7w+_{x#=EHUycS-i"
qsvL}giEh2KE%b
ehUDE@!
(ni,%~+3Ye*D;,:u,8jY^Ro/NWxZT_@ybR*nbc.;x@jFa_%Y2GJ_N}V`[asuD6r[$xm>_(]iVPtxHl&&j1EPD_%*';case"lv":return'*s`@)g~Z+;h+HtZCKT
8Oy!`/0ph%@Wi+22_ZDI(7Oy@>k@4+,j!L"Fp^/34+ri1>pUG|6LOBFW@O$M7JZL=9eyJgscItl2tC+:mlleNv^6]^w/+}u!)$9b<kA;1w0I83R]l%Jo]=jQa54)Yq_`UBsl23w>nkX70
f^Az@T(sGJK2hq
.]"B/lC,vRmB2TV?P
+<a[Po/u$-D,.q`h2U|funXY%u8k<9-D)ZypY:&ht6w^~bac$MXS;vab-UhsjDU1uspBsaNLQe&R36{s^K)p*APa=HZTdKj^Kj,jUH&z"
jdys#n.F:?Y]1P`@*Qivt&ZYW"gPH&^yc#BtkEgsm,5xu@Kt2S?=0#0*eA^pN1e9L4yM[[D!|tGH[!paok:>MUwI*kFE{[S-]twlnG_)C@DH{1V<tNFR;J~H1*|ChI/AA4Q9x[w4Da]go4,Gx*t1K4S^nxg?WY{
g-
XZ.4s3[F5Ltuvp[VcJB{3:&Is~u|$@RFcu2?v2+XYDTzx4TRq+";B[4P`uqD)`l8c/lV7{
*`V]vM>^@^O8wcpQDuIh&j}=5r&H66rR;&UvthXo5KSuP7yt^w;b{cK4*^dht+E7jMIq|P[]mf%><"0(z
z,MrIt;KQi9[Zq30d8Qa$HBm:_|@-01YXgslgYOKwM()O:_#%%{D9D$I-8%O0Ln.B^CW==vc
`6me8[1-0}x
74WVJ(X_0Yc5maA*`e>m6MeqAYnQ(nyH;*e(txAK7Ofg-7e>_wk4:1"6P{GVm37)8*HKIf5o^Dl)A^=;Y9^Av_$IlZ^a)2Be4qWY%QabDM;I-k?C8v`pab9.#t5W[lTh`f/2+XT.WeH3"7Ga$re`[,L[AEryM7ntS^b6a
vr&5R`3sN;G^JTD]nYJ!w{i*,;0h!zy*Z$qv:IN$[&ys^fp3hU:h.u88V^!ow*cW.l+HdNHR6IN?1gXsYULOL<H/50[T`|Xgy`omqy,"={d<8l/hh]Sn-.Y[kTIwEt@T#CN%Hh=VsG+,k/:vsTU@x_!2"CxGdGb?Sqw.vjux[Bbg^%b<z)a>[c^U*4foSp_e@^$5S^(O(
W@PLN.HtMK=S
#e3WA[f&+!Gnp0H5))j^l[5U4mX%GCDILDR/C2Vm?E^Khv?q|Y
;Slb^963Y3m<D_7iMinc1xd^x
R4BB_yJy^avOx|+T2bUY.IibpMD0F:A}&}9m>qW]1;iWHxhg@B)ZHvQx*z]|B#^]1+9K$H"(A9h^:r,z`jRCI2Y:"lqPZ&e)6oo0_d>B
FFhDpNi$XY1jzV"$sT]El=CycS1k!Mj+E5_[6:6.SF"f0I~CCsG]-FJ*bPDcK<=-zu`V~/[3G9~K?JR/TYgsuE?O"N-Be*"kbGp_o2aTyfkSLW@PSWZh4?jgr2
?xShZ&mU?7";=EcuCjd6a!L4BR3i)awuw
@A*YZ
_p,`
N&46y`g^a2Zj^gU;c[T*_
>j&b

U%gS#1Q]MQ1XxG+VeG>o0S|"SHqo:=j/waN*iD!K;aM+&,$)(?{RJ=4k8UPeBM4YT=.x%U%RfNVu|j{$LS5gAI>.`O-EF$yt_KZCb/3h,R7)fE&t=R*ycGxs?q}0xB
C@),j|rwq*be,=+6l
<xRw9L288rK%ASO-$WTu(/<tmhF=E(N(Y2@/l,Z<qfL5&iDNM3-]O}h9/(w+9;j>nU$a+~CD2dyjdJUIg2Y}EiM/L`*E15:s$nC>NnV{Xo.0NS9xRY]U8e?~vzHx#qswy;Vxlp[m2;)NJ44Sm4_)h,C1Gc#t3If@![[aj_-H4{Je<@:KU;cH?->7;h9`F$$*Sem?e4[$Q^T%VX[KqLvS&!Q@/|7T)8[1n/K*WG;Bq9pK>wf&_crW*#"jTsVMqz$^1>[<f7eEkoNm4n^|94f&OS;~g82)q#hMt)41U9doF
X6&0%Ue!h;D?IkV;I6a|A
HkWvl^52?N8ST#/Q5hkh;f,$kK(XpCGB+h<P!Hj[s;oo_netKffi&#/pI3qp="[wEp=#N/l%2%.U?j:9.{Cw?SnB2[@23z&0
DE8L#-#wg%sH|]z,L3BH}
ELKly>;WU#H:4b8d)5_k7`o"2OP_
.`c.IA0NY
sQP33/D]cefW3v&t35ShE$OkDt!Dq+%)Xi)J+HMC(?AYA!V!3,Gt
Sa:W~^RAzVQ&1R*x&e
0+y6i;/+Syn:lzLlH<C5aT]jJ,;VTt9dnC_>+);1rNV|Su,gS+EW9fx#_q-{(eK{Rgw;eGP@jFXR,TUQK|R4tUA:=
^dFo6d:K2h;.b"!UD~Z|-6-TP_CHojrqFR&=1.&D/N2#Ig,AY04Wr"(:@>Abj:FhWN1H!B5$]2Pru@pm;]3iac;DgAX*Xml]K:jkT`<";wd;XB0{SswbK~@a<.(Y>aDPET!?Tt/2lXr?<biwZ&Z^x3PS%&77r`;o"5fV2q?xm=J]/D`/P~D]@t(;k(Rvx1GU*
5q<KLE#nW2cd_=p*t]D"3BBKKD+/54T0RQ]6Sj:_]}F1=b9@YJijs-to(9mY5?619.fr<~2?E]]ppqb`;WH&NK?g>&-!94@nNmla&w&P;w7Ej2pjUR&V/]qA$FR!1[u!S^!e1<d5w1N[Q9B1jQ?W.&dIc^9~g<I&k>]rWP)Gm8"$239WH}jf<9Y}sE(ldHl}$1O:bT(7V4lRg@BPw6S$DjEE6!VY(f^wP@1l?y@<pU16
Z(M)#%*+Qds<XGyDE<4cw%$@-P$Z;Mh.QWF#qXD5ljULuv<<wBFLE6@O$WnMto~0WNTTPl!gntCl+O9%@OgZOs`T"n~!Q';case"lt":return'$s`5pbOZ+#B4kid"*iW?PLpY?_9rj$,=>xY?+**
:1/;NI<6<ITQvd~XdKM,.M]/!:}v1MiMh090Y(<Rfr*-;kK*#Mjw4<jcM,ib?>26"AEsk.=a
oJkv,)4TLVW"w;#LEx"(H$1ax630jCGww87(rO0iEsUnF73x?[dB!5W.rB.|5tf]L4IdugJ51;5&`)Y
n"So4:g2Ks#~d&%|l;WFf_^BqN-TM`3G[h/Fz)AFaXLOQ5r<m?vTeP[UO7,vf?Kp5l^3>}jL^}>PliU`]Dn>Y4bLnJBkxF0Enc->Wwy!GK!~
]h#]CvRZKg/k|WV3bN3SAX#!,0bpF
1.(imFinTa/i.wCb;*892yIlovOBE637}pCQA/MUZPWH^]}2<R[G75*CT$soP"]mtbRm
(!^#lCIqyP@Urfu$d<*5NU^OSW<}]VSi5N1;TTLVdYsRFx`9+:u?ICAq9MejVQvZG+hvx.R-/hwwnMRYi$uq<9*uiba$cPS2R_s"CA+^w%@39gWjux0zlYL.AW$J[3PRQQ$(Y"4BsEb?KXn&!dCAo)5R.7,M6OG
u>(KaFqU<%y,Fb4aJ6m,fDlc@oM6@0Q5u3C92n4Z`PF,Gk`I?ohc%(V"^pEdUALQN{IAj*T)on]qxnvu
VoSer8zZ<#O8VS):|5Vj0bGCJS9k$=o1fc@HFLS8+2qL2rP<1,L%f3~Pk^T!Nol:.WrEPnt6nM]KZK9+M<Fu[&ltZ1"x/eCpIS/*F0l_M@.[aF}&m>1xl(SvR?_Xw7F;F/ym8QeXb!<!65B1:(Q@(U90<of!4n
.}T0=R.7,hXrpMI5Ovo(@zLSyJx~CLnUHo]#qiPa_"M
9E8M4L$.Mcnm3vhPepJ@(;V>.LaSa?BmO99E8PlbBf9Sn4=Kr
(p^8P[rU/ahe;l&cu@:-!)$McKU?c13=>V[QG
I^_MSmiW>pdevg"X&NV+/VmGN/!Duoq_0-vF=/>AG=G|^IE(([eFIwEOF"6$uGwDLmVXG48r-`VtC4]/
8jW`T$2O,K{X{K999H0u6#@rb)&%b!1pv&rY=PeVJ6j3aJ87Y1Cd$Qx>xSgogV_
~O1?&[)#~*,NFo.viZT5.?f+p-)ALmc9R"9B[u+3":C@U2!Eot."8LH/SjmFrj&JvtLr
Bk$LyBe7HS!|CCsw8-pm1
"%g/b9"yB^pKX_1$#sNFjRJ]SE#<@|(o8z7[UT/gf|"GDY$h"fH)DTHxVB+=Ej$}`.9m"MO)tHDb6#2A#(j^))2QBE(4$!
ti7G}#{
XZhSf2@<v7kWV/!YeveH~2{J]0|?K[eeafA>5]=fo,qE^D$mLO""pqXC>JboE*{>~T^s+eo?6E
ab$dvk""!P4&1mR3eUb:_zmAJiSbdhMGP!hb2uk=L/Aj(>ZLU.Z{5&1L-P"r^&C/ILf?H_IoTES!<Ny
$/&ES;MGD(!5#6f#cL$1SJbYt&>3c"MW;DA=.O0sy
2F1$y73*5D6t6b+N)jjA+*7~-^(EI`3Lj:l_WNc]"mb!#KaPz$.@t]!,s9#7"?!Lq;<T41$VpW8],^kk`.I{sd4{$8:Miq3P"9,9Oo)RH/7TvlDrDr&fuGi{f|EcP+D|"[0"b3%c=#cXYJIHr0-ou?:
J4LT
oYQD+aJLCsU!irHkqjVGv7qjkmAF;FM)fUecany`sueWOmibr5:ZM[W9XYgunC2&5sI$&<.SFqgWMWsE9x"7rGIV|q
d=v,]5mz
~vc9&q@fm(=-GPSXg98Yy8b`&t&=rfPrGQDj^PeOPH4m@s-*-YWX|94P#+ebxJ-s!Gq,RDpYnE+RU?W=DD/sQeFCO3T]<.hEE=
sac|$`74d)E=iDyM2$8vEin-)jcFc`d>hHxrTUB85{Vl1C`F-T8nvZ^k:|mFM?_>CG?Z@F=Kg_2*mxR$)Oo!wu;^%;I%OIi0Vl@0oncASz6b(7oL66/yCNYI-?c8F:Y8gjA
2!J67v4CXXIv&12ib*2am1&7u`+*)J
2!$8Vgf`TCI",B]:%IcTF,><N<hUidH]@r7=7XK$SUwd|.jT"%t83VpJx`s!97,tl9Ka{Ef^BU?guJ.9j-7P~6gPHNV7N>R"n7*[w9gP`7`f57Mk%;&;/AUm=93h{31)3[A#Gc(T{!0ZGh
AuL!:S=::^pzG)fN_}5#K8fA!,Es`*#7iXYU_TQyIGBVGq!Wocf&Ri:3kQNA)EC0PNTo)us-9|X>ndv=""m,<l+fk*xBcW1]fewO7Evs:e8A4ZD}p@$Fm`SL>s7{7G2P-gSrSql18
>QM+4nm^qD3|xg,s::8,inR^%H=^lS*d7I)P@GKGHgVs*NAM*|so2Fm&`|F9HS_Tjy)7q>4FaQg=tO1k>gN"?xp(';case"ro":return'"]^@ibP.!E&@+o;"2C%k`jzlpUcJ
"H-<#C@nx120
9NoNrSz.a<ZM=P.tdSzN52Y_OGB"qgh7^L5;p_LVj(>@(?_.An~w$Xx4vRv-GN#L"+N3U"A>V%tUd(3cgo6qs"]SasPSSd%bD&R5DbCsLED_-^vrT0]_*(k6ss/spt6"^Md.
,~/3n?8$Xn/vR<&V4F;9EixG`%QSBdZ1o{q[]ws`E^,4M[@A
d>1?.
aZ9P{K9uf7hfcS-dSM5
U_1nX4n:9tFpIy8Kt^,!S92c$wE@>+Qkdw"c%NlNBK?X;oeO
,*+TLN,}jMcpDAISeWJ{%Hdnqjf
V;glf09YO6BImT)Y5!wT?tJ(!^R])Lvt1zQ+wO>uU(JM<oR`EZJ&GWCl6^:bUO#Kkj>=)[!HSQDW,KT^f>rE7KWBu,qN$|Btk.fXI%(t]ncQ8NnA7/cL,N1<rbqw/Q#5a$TPu*7dV&ZPN)lvnA*VpjIJ>Y<E4j)<pK+qx1(d9;m06XEygfdFu=tDp#wJ)2s:$8O8pZD>biLwfPgEbbt(VmQ?JsS_"TFlXHA@,KVr2oS#71]S=HnLo;v<$eJiM;etUBQ9tagsliHWU/9=T<OjVZqze`)f8Yt:Eds;pgh0JF.Wu@tLB%)Kn&]A_7JI%eqRx^qt6!p-$/O?KBZ+AJy.vy9RS??#c2p{"1;Q;QLRHWGm%m&1q:P78wQki6R"aU*E?|GEeW+nCQI89T]ppaN`<VInC&vwF-_bcf*XtC_$aG?>V#Un$pT
78hRcGZfL0Jv-)/fCpK^=gNr-n<~AS,$6vo_G6=qnFyU/m8L1^[bx-ldITN!nK4cmRp<:G$aP;qfjgOQwtU&(?ntf@gK=^hWF*B#,9YgZx,~WG%HlIH~<EyRw1bV7^pa<{sv+F@W=*W]l[Tf&]-6fX`Y
tIA,Sz&q(A=/hfOz%S,NLlEc&F^#]YA"!bK[KE*gp;G0,$jM;3EVE%?<X5d<+cT$}
@&]e7&/"zCy/iD*cJ/a^
VG>>xDC/[D;xt~(H.-#(oFDa&fH-0Q&$7%r^B{L4+@;Ygo$QW3j[UCf)m!fCO8r>wzp90AQ/nR2#g,9,1|]%S([Yi0K?Q5oH,^7bPxW/QU<6R::n-fv$XJ
ubx(F(T<|vU.jX|]~2-y?+V1H8N.GW<
5@<sLHef18:BB_;&h_%oqQPBIP!4
ZYquU"I(,oGAxk"f#PS&A"*&<V:qq[tS=wyyo[)pl})8"oa*9`b|P9P}WL4~r;UiZ2k.RW,1Pcu<bV_.$*$FI3M&@jxf]i70*%Hs9=<+2;Eq5uYhh<B2EIH";Km3hmJ?4@M,q}nKlLl?wc?#Y+FD88m^Y"Bxeeo$:dytC!EgrW@=Q]),#nYJ>5+Y>!ZVBI52+dK=!<SM^TInUN,8WF,;S*`M9aP3ECY:4GXcFfHWxk&vWY5]Y4I1E:=`78,t4jA;!j%[EQn`/7&O][B>G5F-Ml75U.TINyH0rmAj
mJC`.QtMU%]oes)eT@T[/,0.dqn759$dp`fTl!wFR_%u&iReU[ZcM>li#-4;HP//m-@o!e%"6H:7wpJCRmtg&Z.yj>:TsSl1DLR$59};5`!$~fvwKJFesh"7p&"@@[Y&{*k+^a-<uny)/i<8KVu2Z(4-J4.B/#&lr;RQY"ik`;^$pRbu{IsC>(c:P9Oa0vr]yHbP3+fUjrwZ}y-5+d:V1dKQiW&iGl/i*c55]19>(Zo$-TmW

~ML.7HwnI=`V|/)62m1Ots=%@AjAwkoJd&Hjybs$SI%RBWR?M.gPO-:"[*PT(kyt}$nb:@Qr1bG)G_"9PQN-z;SX6QWc$6G[GUtG3ce
7`h9<tH2)uPqE"ySJ-nXjo6YXh:OUONi/c|+!scPyj)[%&G%w6y/[:>R{%G5=TNZc]?8h3v08=}-+LeR1x1<XxWUTg!cU%d^(J^,?fl<R)$QAPM+n*$n%sv"x!O)6&0V6_`eB>k)d
XJbx{?3nP2VVdETnsq@9MCyAzZQ*v-!R+Mk7AFQ1JhtaR,Nm[/6IDgZ(jyNCVH$C>$$bS@DY7l^^#hS!U&5dcJN<7)PRri3Zz.6q%B1+7>vYt:#VWaBR8Bm3/<Ak;0Ovp"R]XZA:)Z*Y!p5eC
Ei<CR(TH`Qi66M=s._aZ_j^azc;q#Cz60<e^,3>[wTe.q/6tb?K7*Nff6[`]$%~mg[<9x/0w}ew*SV5VE.@j=x~/PQ{346Ael>Ic3D:5%kA=oT2kc>JhB;:E0:HvH?Qs,&FW>@yV.QJ9cVne5*%Us;:rKCs9Ll914s4Axj=L=YT8T(s2I61#GXBd7(1[m//(^:3..nJ6`Eo!Vi;4UNljCTF^PIzZcla?TB{;&BqM:ml>iw(#0scNrm.r^yW)"$`u9^^%5T~AdL>)L%3U7"E/F+v+MTMC[pGWP6!_C0Gd1y/R09tgvI~;llr?,l35Fbo-hrNnNS1qS=(%7`r>
E7b~^rP$[P)
2FRZr2rXsj"^=9ionV`/jAlPIYhWWj14T771^l.bjT)N!]@:7n4I_
E]VQ?IIFtxv2lWET3)016L=;)LqN.d9}2YY{$O4jWn.xM;a|5.T|f"]FHZ9<F)Jrhntqr/NcxsFzt@yf^M[d`GDMY_+tx=5t,T7FFCS4/<`;M9(+)0CQC=im`42uhHY&lM
|k3Tkt1N|dUX9l}-Ng
sUz(`jf6V^VMKPR?6Qh[XtKHegqd@S;w`Z#aV54o#RX/)9gUX=A&^a?!p.
oHMOO9diLKO`7&#s2Ya]Yv;g|Xk?`sj<s4G.Y#L/L4/5%xcv8">Xy(N$hrx[v.vL$.*2VFzvcgNGu5N`sSnhIKqW/@T0O//=8-QgS<;hY)H(w%,-/vVQAb=*/1,Zy]A*S?0U3_NYesz&;l8hhBZ#xqW1xMZhW4wlnp@6:0uGIup
vW;gh1JwlXjM#;V(P
Rr]qyJ<D5FnJTelX6%`^Oay/h:GKxVE)=9YH}SF(f.]<kM(7N+SK0fb^(JU>j
^)>"ei@M~8V
t)GF=rGQJp~jP;OaiL7!}uK[I-7"XD.
D6;7x/YU/-sCY%@Bff5>T$?-[1SDs7}bW"xniH-FCCcyU;.AWwVHx)kXl8VZ(f9!#-UFq/qaoky$-wI#xGT!
c=[!,80$>k&,!wc4)5hW@[4{mmji-2V!L):%i~1cjvA.Z]RQ08v?RT#<!)0ZAaNH2=f5ufLwJ~g~=cUQHge|,B_1&X?)&FVgU1yTKzKqm
0#h6,Akh6{gwjS=#@sWG7Y&whRR9vn$y
uDn7CNRE9wA';case"hu":return'#Zu;BbpAp+XtCx!"3C!u>j{cEWJbfLB
|$^4YnM9(^ACNv}:P3{=I0SX#
u&v/"iA-(N~%E$odor#xvBtBT71Vqm7*R5
/4&ag==Iu80i<#AwMhR#PgATBTb9I5tP.#8-yqhhew@Q"[7PcB*uGL/kbPkpOLunS=E%P5cWr|>)GfM*)u_q`Irq-m]/>mo+H.mdg<X3Fk#A9U[YC4EyWT@^In(L4Nl@@
4uwTj7T~L<+JQFUOLu5`a:qjtOumk5M{]H?`y2b)`hQ(GZ>/boyQLd*(S]l8Jy_3],"psce7BIg:WXM41Z-Kc
>1/sH_P2BDk5F^(58oD&*O;nTHvYoi>3t79$<z,2vnt$TE[^ncNyVJ6CbSN|y-UXolg;ntq[MC6&GG(D`{$XcziK6.4IkT$WD1XkjV>79mXp=KI(4ua-XkL.rt^2,-B8
oD=c6URK48um,Xt?8[,tBp"y|e9ryag_G.l@cawj*QGbmWe.ww^.@r?;o;@l*V
t6k}KB5)).RXnn<210gTM-/"n-yo$1<mp`GFsJTdr
A=d`5>j~*TmUjKik$#2GtAUP_NZCmT8
NRL<]n]QcQsZ"^%nbJvd9T:f#}2d08`CB?U{X[KBlSC@025q,xLhtM9<yd9nXD
?dyl:*bvd9)jvZOC~GoC^ve^^)3B4I4E49|E)UM@*qt-Zyc`k":f=`@9Ml}O9J-WqF-f#:]MO,Ln3)Qoib}
SxQr(r;@maZ;j9oVzeLe"wR2#7otu:~BS,{6O7mcy$/g=CIoCZP)g(CiXd5#|3L$|F{Y5;$makNHc8RV9n-g1x`ts$y0MV=8C/=9)4EWuSUf_`Lf-HN^~V#w6Q->QxCt@vH<&b_;<1%KK"4bh;w]zdKkU,)ZE&:9Yw
V:l#)F0zhq%:=D[.IGQ189snE&D."q1EcZt;j+:PrPLeFJ6.,8?B*1Aqsw*y)duxwO]4_$2C.Ff&GX`>LUlgykYoCoy|#q?tDYnETo%AA$h*#H3mJ+nMBvRA&|1=_;q2f<cLLWA|`z`<xdH["5[Z;)=e>[R2"E1=P:SIof4V^`V7,X43q_"}.QGsK=#PX$DC=~6MP~D*W/OwxNVJN|_Sz(@<0d-zZ;RorsB}D_t02_`]%+lC;aFX
b
DczwIsZ?Ks}wQW)a+;I#.+.3y1Q3(@=kXx3V>&g>ZG?bPB="N@CN69-g,SpgpEa$$pXW{yAGNwfda82[:F#.l2@Rr#bO>P?i[Laq138#J"MVR_J)DJ=f%vpkmWp*{0,4HhTh{[f4n^B`b?uA>Y.Mp`
@/>{J{RjYbP,[
*V*>"waK`=>n][-^<Mr^_iK]$yE&a1wxaRuhp6o65ND0!>3+g2791C^z%iV;kab_G*@4ggJJVlUf:88>QANrO#n;wV9-$1kb8v9+L?MHO/Yxc%brQ}oW[5jIw9#tU@>Oup*_A+Eo1mpyo00*kqB}]AgX739u[+@Fx6g#-O1;3HXY`b0o/$">btc@WQ5Djx%NGKYRD(`b]^Wf_$*%cAOPnhpT^QV)kvV6p[s#6bQM%@KXv9WPoVM>mXYvge</d`QR+9L{:Lv7?yTfY44O$)qS`3Gq7MLm$EoHa2)qA0+.SS$qWLCp4|$G!c5K;7<jWdiN)c(*(aPt7i&1Z:#_WnhG4)=5CmZGe
f_2XBqyd$,TX=J-[#XK.R6q=Cigx4%%E(@uH:y(pmRMq;Dr:P{/<d*7_%r-3rzI,^W52`@CW/)&nsH6cF?d+s5W*RT&>S=bVME^qPqb*)BA"F3@J(:W2J*dIh!%W(F03GO:rno"Q_)Iow2@9@
S8P8lWizJ#n02rZHdx5S>8[Q
{A=*O#OehnL;F<N1YOF23wn2:!jA4d*q`qiJTIWR,#P>)bER2U2DYpylAI<YAd;5v0H1/Jx`}QKNGBW0dFW[/Y%S%`;r3xv[M"Xs3-e*?SI4YBCNGL"JHIf-FvIWcAsS7.$ByhK*7P1knFPuenb@Oqp74TJwo#G;~f@Fbe|HM"g7FWSb
hQHQBC0x*<U*8h"L(c8^wjG=+hur#VBjF/7Y_K^oo&wW^$HNSHp-Hxk^c3qo6d]~3kgI8l,ee#9BVI<s-T9DH-wt+a/}WY)<`%J#wZgv?/3Yu?h;cwp.e
[)CLJBl%js?`]ZoaXms%^_/>fzj|j"8qOuOakR$wQT#cin%CxT8mQ5qfKo_-[Q."3@x)-!r2Nx)N%ROoCq.}_{6:4GC9*{Az=kL}jqBPjn)S8x""u7g/Dvfg;p2|-`Owv:x+3]B+
amo;EL}]rO`mgnFK%I<
^/k4GEL7/hR/SFX6=@h/rq06U6v;8!SCPa$JD,8vfO6FC9A"ka5:wD#Ni*g/VpM86<,kH)>T!>+&wL96o_#w`4P,lsByi2k=^s.@T4q8!pRl;>xB>#9[e_w=MT"R6$oRn<SO;>not/cBe^dIoTDQyR/5C"5YRt]#fhr-
O9Tb;~Aa*su9qu,9FMQOH#0%e1T33!"AOusB`S9i/l^`-d5?e+?pc)?IPY96*
>.aeAoj2N}!=a.q{42!5B""_[sWL,B0I;*dQR:bURB?n!Ijt#!B|eKVN3y5w>,iPE<rI]{$D7cFCQ?:&Yb)o@wMnkaXDNEANk6Mg]!#fX41}g@h*,(oNl)]+wHSe*Bh$MrwN
dCQ("Gi[Nv@M!rE)
iikq[ps69JLn9H$n:2J;l<W59Mt$B!g;B>wV.>?Aq66PRf>4_ovfUMPe0F:!2ESL#*typX7h]o>byGi;gIjF)fdB_J)m=,%Y>A-zN-67
a!.JU"ZnF]n:6Y1(]!YuP6eZ4OL=wTAu<nFQ/Q{te+PF)d4(K%CtAAZ9O3~c}+RR"9q*JjFT-HUx[)E+5p&%@F%qfGT9C3gCa&bh`WBsG0"w]S;!sXkQfYd1oX%ik"s,;B2Db6-#b"12`;_:FKqr47seD.mu[?}v8xw8<xI4[,J5ts&de-"r80KJRUMFkAD9M4/]H
5SFgdn<Dn:a)ntLZo7BEIpXV>>95a<EpeYL3aE6cY2Wx>Rjp]i9J,D>;PxtGcqn0!:AJ#Emx
FpDp74lU!)P]q&rxc&6NM#/;;P`Zd[F>qzk*P}rxz)v$<3&I)nWA6scG$*>=#s_6,Fg>0.v7Z(BvqCo(3o;hBl#tbj^inQY?O%:(.^YoDJXzVaC?
peuGPrE(V@i1r(_ZkqQ=HT4=gI2v_^IT9
c:8b&0jel:gZK+Ce@5Hb+x-WDG{B
shv(0:k"JBq(0"6N;AdOO?>{g$
Fw(%Lg7*#!W/
$%ys#$>8dM:Jm^^?ggvK.oZtu-i>j%1t?H<uMVf$L"$/yXA>MMOZ*`J?5.h
^Z7X"YOh.hD}>v4b+soFtsi3cR
w
F)h<aXDpkie';case"nl":return'.ZuALbOZ+$c,/Sg"upd[48CIa?yYWdvUa:!?z#4k$"kA1DP(=;B,xZ.-VxhMxW|510SD$iw2[`3nA+L`hVdK#;olG2lS][2KiB>y?yk[yaQwXH^B-)
V!)H9"=WRXx/pJ1!K&,k<TX/^MF@x-s2e4ts/Q]N#9(8aSs*3Q?gYSnXtPm::eF7A*kBtSw(N`9tI?[OiOoh[8exs3R0&Eba..yNdLB|Dzm":W;/v=&~bHq$Tv*FF2aP
Zld,6_z^/[4463r]Lz%lJOmUR4zVcmJj_JnpA=jO>LAfZ8DiX>P>DtftIq.M4L(*3Mt>e
q780`u~w;]{>OoVnT<<U61Ns2bDQ#ySEUhRSrQpYOF5qD5.(DXQ(j$!q%aJwOGvm~HbB
+dqRqK@4C
^b+z2
^+<6t2-uF~Q7m^?J;4OZ^k<|
DR->v;e=5`~MYVt[kRSxY
?@%p2UD5ma@jdlxim`>wzyzxUycKYjpX#K_0-`lSTk^G.*PXGThhEPtdcLm#k/XrWk*xBM3V,6:UV<na5_J*.wM4$4%MeoG0PeA[*=N0!DGU>Mifk*#RJmwWU;{T?b$,chVQpM/:S+JVliM`7^Q,#_$AachJsVXwGb9lILSXlj5(.d{y55/u6]6tZ#x8R9U/3o"qerKlhU5te_0f]Y_,}Atd%%uUoB!r.*cqJYb7BrwK-^p1!N"-T%"Y[enY$HlBf(aCgD:4AA{tJf$?0R`I#JsrCj;W[aJQcc0T(s~qNkmJw1ial[Xt@qa(N/tbDq]7gR_j@C{eB8;=OWy#lG0#IBOE]]}JykKHN#CM|]vCccD-xIx#Mt&)}^)PK;O/]BYc__o8c.9#|"Ly3a;q3YUe@3XKX%6BkOpQ^=FZAM1%Y/VL511*wF$1|i~l2E{fgoZQSy5OU`p$HR%IpqDbS<aU7C2GmR%mW&Z=}4-m5qH!NK9<XPod,QP.@G&a"fk8UK-i6?SQ`B50)c>&e6H5-IvKhKU.{J{q+V0Mn*#tWY[_)]_91=1y/XBlj?O(/h})yAA(#skj]C/CfdX>P687H-^<YU&]^eK1tqG,suU%):ix^%MgU6VtKX!V_RS%W`;0L;b>"H7J{e)&&<T^!lE]v/jDt+-Ub4-&pD#!6jjp.UGhx3#)&X[t(cdC)X1/5Uyz"i-rZ3TN
@RUCANS"e:lW$sD3s?^/G/!
D
kJ85-5-OHN*o]a](jZ9btv`pr
=/oeU~GFH&0d2Md4*bUZlE^?wAQwt8qpS8pvaMqiyh;*#X#PcJe9ni-vwz?Ty[sWM{"0r[c_BZ`q,g]U9Kv[wFoAu!H8_N
tBPC-)H
u,)ym:h$rUC7&[Sk78{(H*U,ZBt,,pk,-(j@eLAGciNFiXg:R1S^jqooBC:DU)ws!hDHj#/8MgMHlcHWzScO?<w2;Sy%8W}o^whAx_?ljR+b)uQ)?G?3F
Q=T4yXF-|JBZ5"ID9i5KQg$"C,3WMjlN/:"$^s.10:RF/(e)^g@=tl`K}ME"Xk!KU@yqA4]&&,MC5C<`/5X;GCP=Gl7aI<]GvKD"@!-L&s!LK#m9bFV*A1%j].r%KbD<,5eNQ*4q;MZ<Kx3x8/3/{O<)l87tRhT:fhDCq]j&{#zB_-}#Q1"U^Fd4j)H`tPUs~m.%%FF@R/IIL#46ec+tovFd3d;*^81KA"+r&4&t/hLNI#&RoBMHD$,&UgPf_3*17/I#bnaBweOOoA`lm/aeKR}]&cFn)7FoG@dc4;~!lG|d?l#Zr.[BN<
^hxeYUE]G*0PtQ-&
>iq9HEEu^J?J}tsUqR|-M0}+1@+B:Xte,CRDz-/Lkcgo991LX#.L4Z%;sOiZ]nRIP8P4lP,21<a_I@+tI,sQN@FsVFP"&8[Y}!cU6I=SzpwT{"jPy1}^3pnMjHobGf0k2gB8<`Haz[w>3VD$Y=e*<llP1@JMdT6yNn6q:LTo5cO5h42X/S990w7"::*"4ogJk.#ClG>-r1B*S[!sXKw9a95b}s71/hu-PS4
37?(G&c(F1.G
uS*G495oT|OcG%Skn*>J6|VfF~4LkmZ<6j16VUnhSLF<jR)[-vql4^Q1^vlI#g_EUG7
@ER&H!?h0l-cii$?hHq`c9tyHCQhk*!Gim,R9Eo$)&8g<Uw,DzEJUPU|`vZ|;H)]un#dS*?QjHd&TM,6M-u|2qG"7iTUxy/B=F-&l~@"SfpdtRbcZ
(hOZ6soK?[>Hf<q8=v)(Bw=w1XSLNp0ms
r#ro:+1.nfwm95ZrUn`CNI0.phh.5?VV]-F$b2H:GgV4WHS0q9*<f#7}ue;,w]
}a/!UC<fKkhWGt.Uqdpj[
NL;W:]4l.y`F*51Zy
h-CH
3Sa4RY<0pH4dRa4k6]617R_ymE>!9sm0u-/=v4(B:1Qq#r4,4W!VS:ZhNz-+oVWi*i0Y"hrSF!;aSa>Pa{ZT@Nhvu0L];ghKOy96?$,0@b(s/rR#f;8-hy47l,?KNHr~XCYOj5SM<{uQ$u$ZCm$]sG
D:SrpD
sa?-(~5j(QdV2mFj[|8
N5k68sK<*}-ZO,-;(Pr[yN>R.ltii<AhT$.7$FN1+.4XaQ"8N~WZGvXZ(!ryrkRKfgCLQ3@zq3Pq1^gg?;%@DviV5!RgUYdD3FK>9s(p`dL]ay#,5d)kjeBteajHQ7LV-a(^b-xe,[*v;NACpqYqS1a@1lJ.iZa[25;7X#Une;>.^a8#fsMq2}KW(y.n6MU{]sd"]3T|4og_r|8^NRlw%6"$c[Cg$0fT!?cb`/,Dv8mXL)W>:exdN&';case"no":return'-Zu@ibOZ+:%!(id$11q@~b!5#YXAciY:te
nbi{F-9gPD<pU;B)v*yw"Gl+l/Mx.%jHM=J&PN>,*~/n:7oW(onU5yqQB93i$0T+-
;wf<YsPIKUkt<mskl#mMQK+?gcwo-7]jM]OSXK/[>e?nht:"rS_"-QPJlBA`_LNAlNb5;p:$j5x`ILn*9L:CbZkO$+Z0r;C[3Ug}=rz)bpL+Ma]rD=k~hgZI?iqn424C+O1oA#=6#^7Pn#AM5j<:M=iym>I>QtlYgRnN0<DKn#KWX2&c`M
Au;;}U^Z>+f:Vp6"9PcI_j(XzJ$V~$RTP8P+wVa/nb/A3y#,b-}k~XB+@&BJ(OG1:@<YeB{hhsRF+5}$aeh5j:X*L=
j.x>,:GOFX2ZajP2O#rLp@JAodZ!M[-J&MK5=~s"&uSr3_tLn54P(nC}W|mxYDo
]6O.@y6X5l*Z@c/@d:bK
n2X-K;iL_p<kR#y@[q#8(7w7XUcFIA:D*b(Z}6M#2a-B2cqsme4nroV_NlB(@pQ*(PL?rY+deI6c`TmrV)F*7xNOLObKXMzhr$[@$D0BDN#Ez6}o+$Ns65IQ+I}!k-.P7qJv3S]HE/|ku#sg>:%r)KgaLQKBP$0e!n`?fhF4g1Lb99@P],TjevDW!1klSAbG1D~51^d`1])73r[
m&VG`%I3=f+x>?la4snnZ>>DcLTUGB9Rek~HUPxB&2V$/92P?1][:
/Enf:mST7Rf`ZQ/na&bIz=~SFrs1=3m^,AcA~:K[nMnsoDfKP+O#CP1s#:8jYOsj
2UY3:~]%:CvrpxtdEMIoqv!1SzU0*0v!Y&rps*4R5j<$D=>;B=;8kytPn-,+3j>e]=0st.s`r0l-TsO~qid?:$F|aY=NotfZ1%a02*nAJ]EYbEhNv!/bD@P`.i4InGQ?EQnOu4n/RMZJk8TQvcP7bTVtjcJS[&f]IVuJ#GeG@&H+b&(j2Hf?u*5t9d,qm},clL%[RD
fDXJWL;o*$Ma4CEX:MP<a$A]*i`Nx35
~s6ygo|G
)(f3^KlpH4Rrx&d)j8snJSv.G!r7=NE(MALA*BJzd~N%[gx(;DFa56qgW7Pi,}.*e-,X&)oe],U?RBZP
Nb>Fju|N(0XA.RgFpRn:SgR*y75:e$BvA-#W<MKS15%Gp[(N$6mZUm=wi,0c">>yaEG7Ba8ct^gqY:6Z#:z;ZuW"Rh_V1BG=vD4TK0Uo!ta
YkX[,IuVwREFR;UR6d(Yv0)_67nSYEo4R8<GEANVVuB%zYkhUoNm_wLZcr624]BR5sce;lo`l:vairE9:VgK?UD!z]n-XB
YClV<{#X4iK;<X357b;sU
Dj1&;A!AX)wOYZgxr:YVAv8Te]3<[`R?@JFo0"czq,fx$n3/%o,CSVwrmr`m+($C6s1Ihb^}VRR8gtc]inM-KDl;L*63""hHvm8o,#WVD1]
q>9}2JRi,"^IMhi5PE9GEc6r9dg*E{9/@zl-7N9hA
u,C4TB^~Tu[.,-mg-1jGYr>(3>Z3O*Y8UcH?SKJ=oHW`Upv+wJ1Cp0]Kj{H<k^IoH{Tx:YBB%h2E>6t!_D2"*m(_T|.O<huzSv::UxQ;lXOGV@F.uSN-)XDLQUr;+6w(:ZxH8>0K$/h.F-V4GbUX>V^=?*;EY|.)YTT*s.1{x--].N"*LAny3AZcm/Yok}tqJtT?yK$Kh"J|iv//]&@RY+=Ru8GtV
kXH*Oqmv)tuDW(bW(,d>4mA:3YA^aGYpCAbOi43F</wWDdm(<;nK70
e?.KVSwU$4uLkNJJYYH[A5(5:^Jco$XoipXuNSN+@:1eV[;6C4Y-uYr1k5Y;xO{AbUJ33*1uNAs.kNF^/lur&#e1peQO}Sv=,?)#J3/R(iW)7++x]dnn5`,
xUuQdL05_%NhfE*iH?lfk;MH#8XaK8JT!iu)NwnQqal6`Y0oDu9))w*3`jbQ>
Y]I>6?t.@E2dHVQbd/ANEX<E6XfTE."JFle27!ti"kqTHkl]7i5gi%1*9S$og9Z+;9;(mwWS{;h;N(]hpMK]&,&uDhHm9&f`8Tnlhlj)F;bK6S{dgWOu#P[W)mW#Im}#gPF!Lda`J(W!MI1l~%s`T>uXkrPgT,]P=q{%wT]wUGo_]213w4IH
vFX"5t
$R,XW.;vZ-Tb_Tj]^71F-h}v
Ci^yv5)vuuMEklm?G:@mo=VXd=(v:]7#v*b
WeV~2d/WyfI
mlH#b{L8b6A1$rNAc0%.7+0PM~0Y">Qh1]q8k/E,Y]d;J+
/"!PJYA.?I}xAjJ^H$@r4@c*f.y5]"j
1rl@=3K%ECG"%N7*&Jw9,-v+3?O]ob]tb@wD8atZmwm
z]ov/59rzd%gQ]WAgF>S1
-d=4<1FHn?5S:_[?40X>]rO`OrHvNn{Ycop=.&1[~HO]aU*s;>s[
&|2C]Q]c.ym*:n=qA;)+c#1b(X[gwW,m#1.e?Wv;fOape-KVVZ<+t0M!@3n<9Y-zAP#u&BCF)CW.4KHtf`7_AK)Z8I?]naQQVL6-eRMb)4cV3.TB;vj4qvq+u%9#TQr$Y{B*k+?#HnNYm<k2%Rj05:0/2[Vl<4
;6z#odex0r,XFdP8WiA/D0#`F,d4Y8Z6Mid$#tmplelSoVRJl;~l(e{w32l;#bZk8syxp9e?v]8D1JV4T:e5jXhDq[WV:9i,tQr]#9K!(?8P>8vOf:j>[Tv&n)bFgl<-m
I[ISLFg`VS0F~xt4]9zh|r}]d;yTd
P"{Y|#
w!h{Kgn<ET(38![z>Oy0JIQlxgd(';case"uz":return')s`09f{WR$"vqR<
iHXM/6/!%LD@FGD8{_yP@iZhTusMHYdB^/wwj/bB#_)d83JQbg6e9/Rxg>+xBK,t&RE.o?7vgqT6NT
Q%Es!~vqt[a5b=aJoT4<=b);GZUP=<_X
*7WV}j6c*?]5/qZR81[JPYr;Wst>b8Gr.%ORY[Z)cY;nXb-H%r;:oE^3lmewS7&i)`kgHMMsXiuSu;i13t,qlz)u5BgrgE!o#QH=jrZ%uGUgzKVT.Gj,1j6`=DgPwqZpj
%gBr<rF#j"XW@pD^<9gSL=5*{=T@P,i<%9aW!Z1ZT[4c7Z2b`2aZw!&;
/Gho,Z#
6dP|uWP#b^SccsY6H
?XDo.W7_9o:ydQ/7yh
@s^^P8Af7PXhWu<#BBc&kSOC-/F30#X<MY)W<c[u-sipPFWC(
*_mtChp]|TDZcBu^x/jWU6L^U))?
8_,uP4j*.Zt&3J:up<Bg@&`Y*sU.9vQY8>[V-XMF0ACF_y2dtjMvYkcO=rv<re.9`Av$Yi!=k/XdFkq$^]><U[l=IYv0`5#A=e1`Grc^U4(tF65md%ipK$Hdo[,zngoq`kS:)6r-9E3oFtXs?W*zV6GbOT)c?6sdI1L=%f#y5hof/jy8v@60h"ZXTJIMqCp^)=3f+/xO@(B}7~(qF]=Yq)/sG_&ni"Jz_W,yB
Vb[pJ}2,,2fG:)Aj1NLf+4h=>PC]B+`V<N;"(J,RE:%9]h)+Oz-_s=kVWK/dT=XZDk3<Ve"lFo[vK2?}e*eiDHa&^9&S]g0^,.06
5UcLC6KO%r*[n+}JTlB6MVOC=J{.`.^I<Jbx4P=m~"Xme_{s4j%n|#I=6g|hosZBJHQOwL!kp=T>3x@"Yy*p+nOIul^U]KGFm7>#Rp!xR-)
rcHnW2&lGWqXfK+KJT6@"VCYzbXVE!&B#t%[%Y2.Nq4pP"gL}Q+XU;jj4()HYx!uZlv!"59%;f8E+c<7y)x)bQkSpc0X&F)%Kx9Z/@!]4cEh!QvA2jP*~=K>VlJd?"-V+eE7n.Ofrbn]$dgd*LAcWR
!|C[c6$!qIo`G;C1Svpty~nj-|;u7&7YOWuEk}18m;gW+/[qdv]Q#I@Xq9.Byrwtxwp+gGN_Nh6.U_hC>.K(b&NKpMS^yXCYBF.V-}:m]l>}Xk8rqfrfR&"[g=J/Bb%t!)>l!Ha5^-jB
=-=-F8*^lF+.y>}Z&Rv1tiipA$b9X4:4Ty+WfJ;0[g$3M]W3U"T<gMzQe"YOd#-Nt/p&o?zEu>I*QWBo1m%5I8;2Wg)45
~jq[(WaQ@r]6hBo;ztvQ7xUj0<8u69+a@=A9Cet_*24N|$mTisMy;%+J#e|ZfiW<c4IM9%oQHcS1ULntP"N)Qo:oqg"$?h:K2Scl@UPd!Jo=Ub2*21f1Ee:;U;lX8oco>+{,fENNCbrPGjCN)B9fBs[@@ZZ#}?cJ
C8)"bRP2wzqmH#v@lQ^MUiosm377m{laaA@vMTN>r=x[(
_L#53sHq#IA=t%_KH<yZ;LO@"A#.+1L~#y&l(l*7^W)`Nqn&M^?;&"?2am.zO.:A)>k:R:1xaYPgKk7p2<#Dh!IVBV#]v:nU^GrbHDf9<:"XrWktiQeO558{6+k4de"gc&51Ps9ws`^z(GG/:Q3T"Ns<aY"nNyXR+FAao+`ed]2rsXCmR&Gzaq>QrO00<VApOJS}"^85AbXgj&N<omeQ`0EOTI-s?X/>]s7==mu&d634j^A5a->:1:8=>Bu.N}N^a{Hj!?Mw108^!"M<Ae7!vGKfal:R?ErX)%OZy@)pCHHG$pMmao9,:6jp:p*3=]xVD3c_6hdP!ETpC8WuB{iP=!ojG/4%S$+E9f=tTUk.xM0vR.do0"0lws:mBa-j:sc#!5NTtq:WkiZ8MI_Ie*abwTRPNdJ*4%QrODDU[W.gnLX]%@x6iH
APYp7hAB`c#5L3@Vjcyj[vP$gR"bXm~_m#^$GXPj60E49
UwJZQDj:yy=VBK.=Lbm58lFQ~/9g)Gd^wlm/fCK[4s<A}#@ffM(q^QrK`hx]R>&0l
.r2h;;6f&Z{VUsx>v7bpu#svD5n@sup8(DD`decNSj[m<7S<O)e=c>A&MV[XHW_>nfRD;aO*z<7(L]HZjV0jg&|"gu]sBY#T?cCWoTfHtE48>Z@j>qWdib@;|FDp%GI(e60ndlpm`d
8{``U#%;Y"iTnJW$Q:/6tu.1j@ehud<_q:u=C+IsDw*k[]uoLC3ehfX)>l=+(D-7Jf1t^g]/->819>Og@{S7<>4T+4X-v/i9.C0w!r)9UuJ$?oN|9(-fvov*1>U{WZ72f&$pC
)sq!(=qPN(hVJ3Vc"In<H8;Bm=FX6)DGhSiOBU8Q$S-XF^1r//nJLL?Z$V(2<^.H.g;oDNh<q6DH*X77_1E%g.FtvK"Qm>A@dj<7>%J2^&xvo|p:#B9vez6Eb+vqqZ*^NG/ajcuNnkoe:lMR%;tq,>dPX<-1wwv5j-(RML1z&1l3H^je=D3ewFXXDU`#Yz$wX_kj5=R$ArAJQ/?Rq;
Gw[Q%vRcrS56(F,@WLzSV?Ny=P5..]Aw
DQ#3@xEfHYn!UqPB9Y3{-$[)+j5oxj28@~r[4qKiD0#^gLkR<>y6]@5/+*(!owWCJb+!FQah-e8?xYfRgJjvu_,NNJIE.7hx]wa2KdU5MRpzdow7Klq_r;i7NM@s^*eh:.Rj>RAiYeUnU++$66.H7#5"hG#CJ$wc#`Jx
l04`1LCOu!Fix^@OKK"624pEA+m6sOm43.^JD^"c-bb';case"pl":return'+]^;;6LDI)R*#fu$Y]}2Tw;CEFVGI(64C7([u$Fp~2$]WT#49:z;/au-?0E9/=nelkX+G[)%$xmnW@pTQB(RJT5T)Bh4^K5aPRn&M<oM)h+T{.3IO2U>"0Y+FZVZzvT_cnyPe"IGLO?LIY`M"vqMTxL>rL46VhK^L"]?JPhc:np(!`5mvp#EF=FnWrZazDBW)$9HIUn:dI6x@
X"^njUzp=*(9C6]QlSB@;z%GP
pc1h>"&.$R4dlN"ux%;ML*v.G-jKmj8xw;U;is5&RX+nH.b7VKVjP+;
4$OXyP+y0%aDz96ydm1n6]]j^5],;Cg@gq@&.aI,!c[l6@+TTRgTHm.30-iuZU?
kf~?ta<%-U56gZ<14WcC6a-6Uuk?U2NfL[T6_T/@q0Zb6H$Xx/@0h,nc)/Du/W,1IhziLM`,ZLngcV.$.`7c,eSLCPIYO50[jv%i;))O?>TXgr/HDmv[!5lai5RC}@!;T7C7<
Q"pY_9N;nS>d5Rur/mxQ0Mk/@Ix1Gg~*Wo85ch8.weqD2]n+=vfBYa!alSgDK
/Hlet:V)Fi@+0%PGn_oQ_=%4+":A*2(JL&5URBbxSku?zQ{A.f/6ch"GtlBc0,5rd4!S1qwcNM](iQ)TXJuL%RMhv:EnDTnoEFbXJw4D~^x@,J)FqQC/NAi.t!)aKFMN/h~
7T_K{te-&eO
AZz6_hunI1z@?JQ$>?f,o3b>Gc5
2]Q@f;{G+.W"LbO&V6%ME[$/.GrqPVQYqVURjsIMr8Vpa)("yE)wty>oYth1aSh9k@AV[c)qY(M@a^n3a4n>v7MS5n@Dh-lXsm}S0qs<dttOV(S63?q8i/Wi"u8p`CA_6Wi9]UTj|<hQ#=hsA^I]1<{w-;j>,](7^5,_*"Z`[>v1{2=BJ0W<yH4Rg1i2A
T,mO]^3z&au1$e=gONeQg-3*bNWwG>tsC_TwdJwSTLMCc?j6t2m3Ju2tmGHMY"f?+R4/%5@JBP<RAu(GZhl02<sUWKK%)]-o%1ZOHVInRf9uif<f%thkqjQ+cBKk{jK)t-gz)WKBvA1`?,0xrB)<BK+-Q,#_sRGMXnPV0cmg{J*MfBmftKYi*W+c/6+hQeT"=L2dQa-=6I4N-,UoiRo*%,$3vw0?jyqQk=~PyoZ)09#A{b^l4l7o0u::!oZgdJTA;o0MAWfA2sORgforbFPPB*Trk,R*k@2oD1&b2$#$SjY$evvNI"S^$o%:q?bOEM-K(MpVcr7h81{gzt/a?#ct#,uj76gAKDhQw7D:.<m;F`;tAHrM8y&D!pJ,6KC1`@cZ)0<=[[rP2pdL!jk&+VUHX]
KfJez%BAH>VCsoWqnuVNGX;UD
fqCx>$#Yt<]l=-A3Ef@16GE-3GY2KeC=Jh"Bmbp)l=XYGC%YyN9-i4m6<YBV2IMD].Z/K{?Vu::rwZp/[;=[HrabSv?"#;Z_LDZBDs1Mq~$jy>X<QIem$emkZkQ+xH(QIgd|>(hZ5NLLJcf9EXCT8Axt6?EXyg
F(Uy{U@e"b(N|u&d-W51a.Q3YuE"f!RyO71#*#fE[.e(_L(m/Ixgi-/Lvga:.+
o<f-Q>SEr#?YPb&0nD.CP
_x8G2j$8t#lJ8<W=4&STAY
}pydk!^_
^9o3c>/2vCuL!!g(pL+51<fd;7es+p@N]yac!Z$Hxs3.P>[I))ucj*O>-/iy
X-4vEF/1VNT6tprXK<4G$B|.l?6[u&kRM={BB?J*p.Djbh$THpJZ.C`y.$kah,I&+R;^>A}C+%]%A373;cou+^/NQjBDh%FOe,~&//pno&~0>2[$RSG5e63?z[!.yqK@:TY-:7DxLur`zJY/aO0U#WE9@*l63!+"(26chhLo8U>ePhtmET1<c/`^M_8$99>3`r?8Dy_5/#j#Mr]aMLc_)1FveH4]vZ
s#1(P)
RA6iv3U
5C%Er6!IU4,-+.xss){OB8)2pT`wPvK
L7KY0[I/|$2-66I7zkUJs)]7)$=.AOi677)y1jJ<.LH!L`10}EmlbGx5_0Xf4v7tvsR@O+`q([n5|PbK=_1YsNh>}D
Ri?,;CpAS`3vu(?EZZiP,)ux#P82Fk^4A},q%UD-gDRAg^:j-SUs@2T&yz9~>P>4^MC%DiV5;|)%/i:P.4f-Qwagx>",eOpD$,Tb.Q$nmwn}X~%?QW"k&*?VXwWF8Lrs;w%tWN$7-2Iph5eYq%*(:y0Ot5Ydmg*"/-PB5Ky&E;8/$=-%7x4@X^:F$Z3Jj$nhxpxgkBa3?Q(ra$WIkL!}elt8@</]`^FY&2oI0L
mQs$]PwU:=hR3gFdD`1J&aRgldFX"7#cz>/r(@Z]kqa1jn1GI%Wg1Wy8fh4%K]uH:
6Un<whdQ-w&l2/Zu4;tu]X?qd-"DzGsOlIk9xxgl)V+y$I!0[C/BGEF5y_aBu4]v1gl2:Ve:thg[a
gTGMB7K?RS5,G-7AbTOfUmO]k5[-xQn.>Q%oj/[>_RnM|Xr8J6UJX2am.qN:lHO%io};}JKl(;m+nKQ*)Vi_8J8=$T"D}*@^I4#_.Mc48>E5RC`%@,u/#XEG6FZv]NTH|>omrqu@Fj[4fiOx6k&Vz[BAaAg0=.$O1_D1SFmo@u*)
w~6<&o8]Y_p4)#srbP&)ZeksGg1.ah`%cMS
pZ(oDcpTFeL:Y4h1mT1W8oROGbg34rs;P2I1`klk$Bra`sKRG:h]SHB4W>vij1o6W^PK`%*qp6w?&X0iV_YEa&O+E-s8Qs+oNqFi__S#dr6!OiYsk_1mi=e*uow;1.#F$A[w#
b(0![0`qQN%L*hJ|`I.i+UHwh;d@m&md&}1k7y;U>anM"+p
N1]4e~T0eVO&JE"Mum6Ha&l8Z4^#ozPY<t5fV8I:d~K<KKB%Pk62=]_s,7/)MOq{%[1)Akaz:Ki=9T/(jOY*PT98,y#td28$G|]Ke^K8*`]h&Q(E;jVHO1A65R:#+e%@-ica&n*D)J=$<z%6rxxc5^"dy`Ke6B/v1R6/V0I;uQJ_m{i|VN%]1z4sCHYLelZ@ufBUj5]b:zJwd~h%mX/g`M#ecx+i(k^P&p(
MFSHo8Yr2#;4O+b
G;.=<jV:%{;7PBX;^+))g[qwWvjN&[24D:q-)<hxho)irr;:o/`2t312#{0k.~//GuB&@>?OU.Cs->]C8
n"P)QJ7SqUL{]9X0
xN^qMlTl`#(Eh,34:$WWi1ZAo_?O#aiweH(Ty(1tGPC!bZlDgtla8c&h%Q7W,IoLt?kUUGv1cEJ#*1+&yOiIf?lN2w2ZE"Iq:+u05ux&>7t/_o_`iJi`n[RZ-rjbUT7iCr,hh1=^<!kE6#(RC)2m{^9*M]q+@e?j"[nSo<ZYsa5L9#^aYJ_wO@UqFoflaPs<Yv=yL50+imx(-OQ_uZ<;78JB<rC<z_LH6RkU6,~T?+9.,dC/Vpbg<9qi4L`tX';case"pt":return'.]^@qaM-t#Ai>lQ/IN(O|$0P#.^$z#GnGpgm
[DOGkuntX@cM/TiY+u+w#N)%!sp>X*xi/eBl^+7m9/R4;sANK&
EkWMZnu2ECHCoh3uV"Tv-+LrLI}%BNPd4-4N!7YpF8?<jI.22gXPD
4Ti0}DUdmnJI,K6eh>OD`r?nfBvo*wd3@u-c&WXjOCc`nv:xg@T./>5Cmyo5CP/48s5kG`
cH@&wgwvnIF)lN%)/b*CNEyF7Pc`k#hQ*dHla%8*vWG:ATmWBGu/D<;}5"YB53C,iJk&Y0UjGwu04&yW]t?C9OG|aUDoqnDLq$=A]dNN@<&^L+P^WEChi|,566=tia)0*$eWZIZlMIJ++;?
(r+
E~_gQu#V&|F1[`J7?nd[Eqw+mpl~qpYQ,
r?cCS7]*_%v9ANur8"Ahodb6RTP8mG5!!g<9DVbTaz89SOva6$mF^XE_4[v&5H8b.j;D"IkMxYPIlHjA92bl"FMv&i@U0ndl4
d>(>9c3Ld>D."?[skhXNRtLE?M
iS@U,TQcBmDVm*m/wOL8u+Gd^cue~9uX+k
j7%F&B4{?xp;55oaa]_1o%&n]_=qXAHK2`%t.Y@@oQNS1-MC:32Wl}n#(~>ww9nzAgb!GZlbkxVhDh.h;ZPUP]+kwuF/]&gZpzPu1e-E(Z@grP`;]Fc=T^M+`M4ih"YR8rJsI+UJ#uF4sw4{JtZ*9,^jWzn4ws8
P)kCG#I(S,P#p[F(`h6#OCPKFBn>OQbgFopBodxsis1A8Dt`4L4lJp"R/uRIWxRck$guhyFm0_jR$H&!*.valns
a8"=,eJQLq/5w?uk;W^FX{3W+gZ-%4]L7:!)Q,2Y(XoVn&D;:Vj!<I`M?dD0-JI$!JE)Aeaui:>/Bcn[G$0|/cujV.:65Z3F0K,=^fy|6)1vq?%uORM}-s[$L{K~!uYeJ8GrSFR(sj7N*i@vyf"pD.HYBm)cB4v]$a*Ig}iwv^W?AcM^ZqZ]3D:XO&kjj!1`:5PU>_K]sU1]T_eaj1>%pspd^7J`b2][X~xM_rMUwh`O33TO,eb
#T%?suAw+i*@Bm$<[U<^^RhW2q3^s;/t9ZKV4L<<.Wn6v8W.]piTI=Qzr$lak8k/w$T;+mFRrdA?pjeP^MY.:c
-FS%V]0f`Y
U/<iK>Z+>*5VW$j*N%ynbBNn
.K`0h>Rux5h8ew;v&KW^-*hXMMhJV"
YEqRJ^"q`?`]9.a}[5%SHD)}gh^JZgt>/N"
BwbfKbM!68_<QD6>!=jwv
$K,gw0nJT|cq[/h{S$=Am8rMyuf-xvpKt.-_?f0`JTZw"[Uao1>0J99/%!YS
!`SjC8e#o.
/==93gspFlZ7^k!%4p?#(*d7_"Ke"gC|+iYoNyI42jUAZ[u6M!Gaz#vR*4bX.2^Dj~7sU|#5PU#A[["sHfShLxM2=__Js{=$_XfzQS5,"7qz`.e
LVmL]rC5pJvKFRTrM/BCZ0h(K@N[M3:*+55GU0k_J|dgP3/c"-cY=GHf.vq"N_.;Y?d!H$vp4eYhAJC-n*ec$rW93ih{TrOV5+Q^mLN2UJI4Uc%G>1!p`/qGGi5fXz*0W68T
?LQN_#K7~*~/R>quY>,-TRD-[iPsq)_ZzuRmd]jh_;8cpUeb~w.J"F_rlk3f{bzTO8{
9tE
.]~a]yoqyhF"<d.jCXt0hX^YEpM=hP/BQKElOqW.b)alOb"7E?42MdS3Yp;7l5x([d0F6"$]$2*O>N
59cOigQ+(qhQR7=Vckp*OuRopR"#s*S6`mHpMU@neL9zZ@OfSK/KP@uHCZ%jNT0E
G$uIrN@TTxs6f>{?wZTt]O>$U64QID&s?N
<.OYNYCd;$Ako*7q3P/3kV$aN*sovpLu;`u0,m;?s@@@?*M}DH$lY(O_4Xm"(LyYB<z&GQ2Ydm.%<G&TW~H@*umF8xtydg3>v-HX/Am*);,[G`UT@
6A,3!a[.nSvzpA+Z<
9RV3!Jq=F_G_Oo2]r,=0<$OL1YgKg3l<H8k{o@WLdHMtF)6Yd,8xUoe[otulZ|!Zh~+>LPLS!
a_6fa]gG?uw%3#Z[ZcY_+#BGn-mw,gsU7[ku,Aph)UvebV)dKo9gP?j{p6#T(KuA;3f"/VU-67`qH#utB!JR*b]]!Qf@oxTJTxL}hnJ9WUn!lNfFhtAA&a2+Z(Vzpz_-I11ou)jlNlff#X,`[1]|>]=STGb5y{)UTfvSc^3fSh*_R"<:Clv3=vU,PM(u.UDy<=pZ1:.QAILbtabOf!>~:t5;l2id0gGwp]s6C]xX/tY?+6dQ.BaSrl:27zVrIk$gg*;j]GiMpv[^L{AB.nqetio%nupuXSD-fyD"B9PX6ZJ|S8?fbit5D+2W?Y`2%_R_`T`!sZ4LB^
~Q|s1DJe`Goq1L%c]1jlf_GAyS+Qp*6R4EZy>ODSz^,xkIEnxB%@rXlKG5//z8o.3K[;1`_?B1(D?lE&R1zQ0!GcU:w.e$;LgSq95`iLZ3UTAuyH*8DsiWG_l?7g.edF)`n/h+1f"y4prXm8,p:jn-(Ex2BFyvw;*<(muK%9u`C13;{7xm*R6S[07U`M(a3>70X0#NCRgDgM@[F9KA@_w@.hhhjQ4nRr;SP5f_KGWZ5ZKO{Yg!gMu.R+k"FxoY(
Nlrm`nluy@*lD,nh,c:OB[w
@L=cDF3:yF#e(V(`$2SJvGKj(n?W}a+w>V6W-&wT/AC.GD;=S0=rI%^%aA"lm-]cKT&QqL?Nps[F0@h<uF.k|[v/uuT!kjk,QL!<S:FY4o&T<Rx>h5n7DWw,;Gv9~5OIXDa*>mX;2G5PB)R%:i9j)Oz5fURf@Mf4D)<FjD$1cyBR8NnB`LL*x&o-/TS0kVykRn(D
x./Asw[E_qm7iVF5r*/~s~^I_1UmtX0do_JgJS-Vb]-UGJw0rd1Ma;fzjCm*/g)qx<^jZ?f`Ni3=mdWzTsG]bXng-B
F&=h#`;rZsD$?/zZ9lCjA3|*.JLH(Yo>K5zH1jN&o3TQ~Ap5u7,cm48FM;pCz@:J}s:N&';case"pt-br":return'"]^@j6LD)?T)nie$><s9HD{30<yoiooZP4Vl:WEhFW*_nF]>d%vBf,~$y3O#G9LSe_S3Nyx*9(gtOQ__2.!0&gYhY?aL[c#p?qgB?&OLKykK4wOcCnfd*q`bca9"9-6^P&~)oJ}GjK9oG#q;qlYJF:>-~on(kLhbL@xVV]noTv;dfp26
7Xdca;>bBPjY,??P2ZYwL8p(T>?TU8$HN;<j%AR?
mVQ=.SbC[rnm<u7-Hk5<Zz&ydHRA]+CHa0D_gLA3lhh/"+=9(By)UG[63$1P#MFI&Q&AJAi0#0:z$OFLR<(95*@_;;-(FXGW.+Edy9`,!NTV>KuH^;-2X%@=CO|a9PB,$YRj"]AnR3un~RpAcDFH=FLLE7
B~$z*!K"Yk%>gX_6c
,Q@Geun25^Qq#52tk(7kT]+WL8Basds[;l3cHKX/&H_ZJr-Qr*D*cG+vE^(ylO&i,n%GMLKOG1=T8`23dR+SE3G8R5K
fAKt3Oe{RF<9u;F&5T6R5wO+/cP]>>ZcveuVg@+X:+T#&E!)4M-~dzg-P:n|fgh`Q+ZH@`@ePc5iWp)Jspx
>#yAHr6r!K(=iKQ5y-E&=
J",J,Sl-k#G
R@.=W{h_,Z3Dd7/%0,2&sM^BX:b2$y+wd;mK0OO$)Ynq*KQl9cu~dj6yW_78S+rM@DX3gG#ky>elVs]"N?H7m3q`PyX8i]X-2&(kq-7jP(o/R0F"gq_qHCN7MRb~Fq&?GI-H-xUks).]I~5.u{QP6J&R?{w([!/82,o[d%T4t/Xx
{tHEl`uPYn$^Dfd@OKvp#@+NF]{w1(<MfQ_uIq6CoQkP5c6nR5z%{F*+n.SbVX`V8gsg(I?jrTJ5*p5w;_EsT^;yxy@0T:hubU/3tM,@Dm*,f;27Lc+Tvr3nhjs2_Zo<GYI.TAUfAo1;L,kfiFUbn:k1UNbwt=hs8[rSfvb,;)KXxy8PNP5k;d~E8RQ?]8O$y>DdFN{vkde&W(J$1iRyoC82&6v_+7YG]f
W1-`h|-N?Rt2NDn2hgq`Rh;07$qk2pu%3A^.4`$#]l2>XzBW
YpIw2&iJq
!EyN
/Q*NKdN[hL8C+JN~z)$&MIi(3_#;>Q,#VS
B(sSJZ/+_:H-)s~f{6xOKfGtvh7z"vI*s9A[/Byul:h$gyk;]jslqo`(0y;Q]T]2JE.aNI.TOJadY2Q]4Nk.m"
KFx].e[@Bt8O(u*}Y{PHOHXY`(pQA]6EP25:Jvw<<CC*GCwrk.Y:u}&mf"k|t12I6LpS%g`eI~59%72;Y^"@:6aO+Rl#T!M#!Uh=o?aY">obBy
jp"t((z7U(N+3x_VQKVfo
5!LD!qP>K3`y!eNp26-7bK
y[+g!MWY7(2bb,+0"F*Gu`-v1wHZUvb40j;L
JIF<XhfE
AY`IdM2b%g$8YjeO(:SBflv^Ob`xS>D:?>d]6$]knv,~Bh-f,iU?HdHj
S"68f9nI/!CbTfvp]S%5&bU
Kt0%+8;TA^6!X+dRO*LF,f
t]rPy-6zi[g
_]?E,"b>0*P1+=ce_ZH,-}1B#H5xS7+:`]I0G5X/?-d%6I;OHtVX-THuRW<BV2L7PdQ.`Fo$T[tNDEcIZVwx=rJ#$K.om-vAi4UM*2DsBz`^ug93;PB{l)*0&6.+/blIb?aK%$IRq|`e=<9oCiqtmwn^<lk.UoKuAwf*_n
#8nNjlbu[unsaX"$
-E(CsPXzlVqmoEMk`~K6%/LzF1jNI[ez(o?[;YZl`?+h>![p;n4Alq:4e4+Tk&*fi~H]a6i/i8(<
*v1Ng-Q`;dNu:RLN}N~D}^FF
:qF5?Ig:(kFs/b9X(Su06Kb)1_2@wKS^"^F{SP92"
e.pOej-_"cLJOc(+"l5(1[nux?%RfTxq^rq)gK"Uc[HXl11ru[,@r:YoEk8f4sIp3y>W6@`pP,3F[57=uo/|XTZpR&@*28CoN?_~-YAGql`,oI)Dz%:;aOkC]
oo9EU35Q:J.6v@"1?r[4]iGh&tAycEAX>)IP$n6Ok&F@hgCivSL{uJ+&*|_-<=1ZUo[s)*x4xwjb@BT:P!Dr(sSwp`VNPrqV.rWwv;TK/CgkFUx]T&Zg?eDb`CaAotOG;c>;upbKjavy;J&FJZ5FAPpunoMOAHy[kqsa+}TM=Aj^Uct^dD>2I0qwy2"<5dwVJam.yp/f/>mbF+F5;!Q`:>^[xZ9H<E<q=mE|6TKcg0$bh6o7!>]}$mn,kR
>He3g&H/[AK>~B.ayVM4J<SqE&C)q_Zc^G5YQbG_!9S<!PRx!0<PTEzy(Y0]`kG>pj9;-TJ-;62l$I(21Td^).%1`l44U?/FG^]OVX5r*&O%aIy`M(8t,8W$MBo9x4<:WZWZ#F=sW)[#9?@LG]|wPL
T-7{iNZD;rAZl%bk**&X$FAN=JA=XsUPm:FklQI&3w6<[oSTxquPsHDp@?Z<>F#;uNooLbfbSR.}!Z9N]T^ntq=w=sTlW[a[yKeP.^
zww0$VO:;gdZ$#PLVUc=7K7HXEcm-FsG#"OR<vpm
BXjTg[QIaI<BkJ"}6;Fj0~v+;o7NT:wOfo/"ffKcs
.!!Lo5yxE7jhy+4-b;Oq9R(b7/,*`(q>0Yrn7%WK_~+D(I$A>t
)g
;_XpsrT+
_;QCj_}tYvPd:BUmiLDJW@*i<_5p3wOa~M(,LlN?*JI+6(c,$$j73=g9Xxf;
qh9~XuF_xI(c8mj-)WZ,Y7.Tfw@}-)7,4LD@J~0:p0194D>zg7>dk6I-8&t|1b5`2n.&De]+<URMD;[fYD_chA,FTEY|A+m2dPqKc^J(dgOh%(G2vcu+(S#IhbB
"cLDvhQT.?D93~AzM-KDh{sZO?.DA(:LP`4z4C*H3<Gz(vZ2p+CN"snt>*VK[FxP!1RZyl-WHUD/A3_!%P.@)n$9&0l=lp$]M6fU3(G7,sT)r;A>K8_9L&EYDgv@=_Yx_r/}@-U$L8&jS&q&6<BAx6H)-<%N-,E`WL!RjD7ix3A2Y[N3;$El9|R_=TjXGj:1OT<y7s]J>O-L[.KAS-EZDuH%wA';case"sk":return'"]^@*6OpM@W!(ie"]@dK=rL2yPc#v<&PIl^.iY}(;-f)<(DNEBH<{YWGpo5%OgQNBs=d^i`.iyKB~G}Kg)qc/eQa<:.L;w.k,I`y]X}lSuc_1X%E^MLqjF1HQPpe
tM]Z[[WWyW-Rdza<H0!i6K:x`P&hN`xN/*`RqpuJp$v3y#JvMhT7];8/sfyzeRZU#0Pjf2hNG;QtV3CrK{MMD"MN+4n64
MJAyn$7ypa7XI->K09R!_G5qm@1;Dvz!s*o#v?`;E_b=tH3Nb(Jvi<,dE!SYbRHWv5@Z_R
cL@W4$fh|%A=.^quC
FtLP^?b,&^jv-*igDH6v4NKF?>CyJ)=ms.`_Gw0q0A!rT/nbAc"%?g"Wlq9=)
CL#%dWFc,oUWTrI$.[~$yw&/:>~bV0P$NVz-=CwFlk!RGO2?qrhrh4cQga2Ml#!eGg~hq@
lSc67jWNhZ8B!?*X7!MV+kw6Pi%XKI&o9uTOcRdZ,3bss:p"faAY!/X95lfTS:e&db
=hD:?snT;tedh.*?.k.ug_j]*g1acwuf8D*gBIXdkux0/%b%*lT6m]4.

`tyF
_b_Akp
(>D1Ui*m[QvqH)4@uu{ys7(%$j0sVCQsl#hr@ZhYw+<#?$r,VL%V[8*M,_k]>Ns8qs9h^nb,S5]#fJTKM1F4J*Bn(@v]SWvUagu$xRMP<mvu44eDh(6;qqcJ?X4_*P;8iZRsS^qTk_vi!*xI!ex*G,U]kWrgM%>GNK0
_mV?u/Mv+`MGEB{G7k1G[$*fyxk?USnoXn0LxCPAS`q6]bPq~mC(|IFA]T132P,=(J)c@sYVQx$g_T2y_Ajbv*FOgc#i@5((N;E@r=fk/[qi!<"4>8L*t;^G.]SQVjlKa[XR8XM3AxVW24OV`7MlcJ?a16vK1uj02R/W6#8l]t2wrb0(Qo*YTZd?w;;BJG+K01l=E!CixeBBOHe%2i^PE7:Nl8Hn:wQ=o-jDKT;mBnA*MAPl>^Ya$YrG0uc6Q)tPo&}qqFQJS&zlANWv]Pt
u__^%&sQUWdX{[7r*ZyFoornt,cuj<xtj5Y@C=0C{C}];[&uQU^n$,y1_^jhVL0Ca[LVPyf6Glrb3.CSHn%5
9tR{3nyX;{k~S}/G-
y(R~ZR4>,Cqx$<y%&8/LXkjcb1?=.|eE*>$lcuvX+4,G(3Jbx6i}!
T&eI]Xlgs2om8!jfSM^.@ZCz+F&Ta
lJ$^q3;BKzU}m~UPfV&4p(
/7{qDTfw@)0JpxJ*f)vJcu&07f5y0XuSO)l:i+BT3C)-g)Fxbs/4G$ew@x)*(21/smdr=KVue`(lS3wI!3lO?h-5kPz1Xy>cjhqQ(,M-f0p/K$,"h9
^e4k$gu*[%W{.6Ipg_&/X&7;>b5UV]Xcz)Cak`K!+9.$F:
iGb+}Gd5$"~D50H%QX[Q*5]ph^S+igYf?nr/6qM=V
NKsN&N!eXB#dxx-CTG)E,;>e.YAqzRbRW^Z.P
;1uAPKEis*;-7iA*F2Qp)`#3dc,cfoijpd!T9Xa(0-1$(QYJBJ<H?VpQ{;6VoP>Y!%CYAFTEv0$Z0/E#+Z;nP7YM9!JE#9cRU@@UmrfV
O*q4hh!U3>2g-zgc.;_|0.LP.B.X;}N,q8v,r~K`@=0t*E&HJ^O!/iw7h;WM:qKF5Q>Ks6Ai=,b|.o45Bp&!DJ/HR
yy
ZuI!9qkvPaCHuU79c/(=,R;t:=BLj<M+b>|N|iQ1%i8X+D3S@cq]6r(OG8qe+I/N.Y0#6b;@Hpo6F$4=eU6bV"7D{k+Dim+3m_}2L"SNW:r2b&!v?D)6,M$HM7Bjpg1[nj@``i50|$|7!p}$cU]^UQ1Ox)r
a["i:"&
wF+dY+Ub<Z?>sOhkONM!@r~Wo-?n-CDj2:}u2`L@;0A>&dB9Ah$:H.#mosz!=k9,K&Gam3qGmF[T-&;E|9Z))(@>G-P=MOF%O!~(4y@,HwAH^jZ!e^N7P,Trkms%@(
_!N;<0yHQsy{"WeXMr%HcPY*KwfEp(/Ro^O&ld5*hUp;d@2Bm&GVUBfWk7b.8UY4N|$g>0"IcM[xOPawUD*i]a&GTzRejG&;XL5LEI3|U;MqZv"mdit6de[[[4]Ss3E*>%q+R_f7%~sVA/fQW=7tr8Y0fEkWe$`4!zL-`0=Y*@7g@t3?X?#FjxAYYq&~%RV,$^uCqz/AOIX"f*=hxn!ZhgpL//I2k2?P.BO#=_l@+]c0alco
9*Gp%IrDUCBo
o8_]22jNsY-J0KNgE.&N`.;5CSU{VnTGSry`ANxio*%JW]Q%A6VuC{>ojtM<k=)h,tWCKk[]%gv-D5AIg3fyEGS`Pb=IOxbc5=BB;TKI>QD&Eh^cEac~f;x=YlyJ9bCX#s2imz_]<@2+vnQs6
QSUMl$nDxt1DhCc"]aruP14dM~F$prngQ~>XSJ>Nol8*(w-
*TV*Pma,bkyw8!EgLYoB+rN?h-x$Iyp"<1b"Q?`GYAU)6C2gJcFLw?V6:@<{GA0;Cd2fp4hkek4;UA8~!y)sHBL#NGSz[0YipO0.LtxWSc12[tu8FhI&s_^A&mSXj0e:Gp[<Gop^/``X<+hX&fCcxlSf<DZZ`|CUV~e
DM*D$?`[Qt,ovEg#F&hPoyg6:pX?K16^8x_~)7:pW|1x/ikAhbT(+tZ4*>W#ZKAQnZ5UyXh|`:N5>u*QWu(,b?O49E:QP(4#)<[0H
K)*jBpx(a&cB`-MPx4>EL!Hw@R0f5z2<"8xG?@@.*"qYaDN3tL!d$GTPb0(~UWZ",&k._>*Lxm$_^W@O7r]5S(8#g5`AeUhFyZ)Kkqp^aj-n/l1
o,xJ13Z~Cs/Pn!Hfkrc?n?mIw:.brW(H:2
_XFZv1
Cn^ruK<(:OO9UVD;mij]EG,K?-6xm3o<psAZi[9`(w
^%2:wE5/"O(8-@M>80,CQ
0IgcG1&f6ebq5A~tZ/&sV^inKgBoW=Q3xNL,`vW^.d3#8;iU!6Nnj,Vs3=HQ9`UIlG471N|!(S]f[.ldDy]hHyM@Zjm
`bWlCxSJLHJUXE7Kqq!9u#SCgWm!k44!OF2>Av
HT5AdN/;hQV-mDh(b}PY-lWoM3?C2/Qz5/XY5:IN=wut4%`V-?KKYvWu01XA$W/9;mtXaXV*3BVCc!yM:LO{G-)8ECBmQWotxVVC!J^`oZ)c-JV8B44+=.Xk_f)$Flj$#opOGybc<Ro7)8dB^Bf7q`j1f/2KB2:#Wz?gXTy_A)_{9(H%]tT,AMj:0z"E[m56_zh&Ym;-9Ks6Ciq*-jX!E%>kJA=qZytIQkVdf(AvM1N9WAq4PGaD?*UVGRIiwqaAVo"$^32u37W%u8"<x!Q%B<&|pV][w:>Rw/pjw6yz5V]Ta3Q#S=]DNSQvRv3X+`X~$a`mk7odN_`h<xFeXc';case"sl":return'.Zu;:h%pM)QH!Y39`n
Z/O`na6l.>n<musGkp8{(}<:#U#e*Z^n*b,LBj5%#|lB`~9vNpyR]FwU6Rv=J!:vn|gfKl7f1*Wf6D6U+*iJSXO9;<,5Q>Xo;{MR:aENLKfKz"c[^eH>O@rda)sD2F_
[`
{r&v{n}q{
S<_E
S,l:f!aFW.iN[`u@-wiJy;+rfRaBBXK4^T6"g+aPRyCd
H+/^[m`7$F!U6tOnuy~W{f,k.-6[Xr]/2=#uA$HYA,*5Eq&1)J!Py]TanfHbg%H
oTU7o0rFybPNQev)lV0pAMaT*6J)OEWwJ6,,>w1&)T&7oR^:1LddvWM/7-()z]b>^*,3^r%j~,mvY"+wmK1Ft+S,LmZo|Uee66dj5eL>Rwu/17TVUjqGn?j)b</tK8zJ@/u+tQ&)m2Q[vnCBxpXbP
av_gym0BAlZ^,?f"S;vku"Rq!5n"
,>e"8++7&
WRebYebOpU+9c>S{L$KIEfu(.!Z2
2JQ+bu7h>e.,6p=l
A=_iW0kAB$(hIp-F2wQ_%yrAVd].yHMW@O/k6iJpbno0xL[huG1e6`Be)-rW%58pCm;,pWi;Q7&i!DN9ga8Q:aL97M#ALb?dc]3f>KjsNc)i#`SO_wc"PZB2!`]N+34Nn}(Z$Oxj-S/R5^R#A3IeeJH[.hT44*sv[_X3=GGWmBM*NFn,PXthz(GmeV:i/29D<m:#!yBr05w)lacS7jcfjrP(a~KMaV(sV>xuw"k]4,o.)=2S*xnxpta0.<ZUR}
WXRc;dRj3#{g?7<::pH6DW~7Fm7n3F*K>q}4]pMk`MNEUH?,`BQ[UR?CkH6a2?n@Tt&B|!|EW6FT2])+~c$SDMx]s1[5{^R.)d=b8+_UfbQ(3(,1{u-yi^D@)CfMoKDh_B>f4J[J^TB70-=%(p&yhxyHG(0oP+l7y<gu
?p"|Q&!K,PTvpQm
cZ;PM`>L7S<6e.obR<nm%=RsNp<&#x/bU=3QwT@cg3YDSQhbBSf.S"2;q:UiI;]*NKF+Y3U_7;k5-w,),YN_B3i}Wf
wb"X(L+bm2)_.$P.T_!R.UlRXhKAD0_[
g<h|OAV/X"-R#OA{0dAFo{PO,JO!FGv3o#VUCv#63bZWNfw4XEI%:kG$4iMNW8B(x*T/k<Lt=A3~oFsr%r;WxwHy[bI_XYA_d8_mdQT<<+hgN%t.79Fqs[u.J|/qkia|b_v%iwNS98xrnu[;eA<$5:_Q/L5,*l!>kV=r5[C~!_xPRLr*NbWP.OpU8Xhc/-jueOS@]kp=Q)eKGG"&-%M4Y"z)rJr7vPx@?j
<VUFB>34Ss&aTp:FY$<Gn?s#ZWd
H8TP3yhXf.ZX-hh@ep..;`/4j){w>n.qIEc<.#LO%/(C&U_;6R+.L(8+a[pu)ELWD
6RAc03?0@i&uH?0y$EC"qVjn%22<H)!CdCD39)u7uDa"%V$+@@qMP,"-O#IHxOUIuZw&+2)W"6dD%mdTx.?+71"H^.
J{,|,#-ob/dv;+F;5gj(DP.PGG%84B8_gjYedC*z<nWah6&@.wOyK%6q"8mvPRQ(Nj(*e;bjZK8JN2^b%p,/S/*l9#NTXKRq0ZiH*[0aw/I5:=_loMr..xHIuMEkeeTp"]#IE^/8Hpx?<(0s36c*b29.6kP<d0skF7PC@/yCn@NcsCJXUNaHaNH(RhD&Cb9V)U<T3zMv$<Ws)~G/k*@G8bU,mBrF^Ue(,E]Y2qe/Wy.8b^6Dq*b">vUS]~Df"zX(O~V"+}^_dDDXyv"`9`$k.@4V,rX$M<VbJtpQUXd3mdom8Sjs*<J
KXTPsODo`#bS-{maG)$pwEI#4efw)`t>,?1vc(
n3Efb`$2p:m>M/<A6GEmf^X>N4bQwydGX#YmqYinDUK&tM8%-e>3zpIW3(4)3!zoj)")cI
O]h@aQ^[Dixw]6gR#KyRN`5s0@i0uAQW*u0<)P5=0l#R_8@Cl6vB`-$V*7L+G^LqUg:6;1Vz
rF/*6
ZR1
Xexd0V"GBG9&H;609k_IQ$
QB[I6OrwIs97HNW___Cc6_+$!2@ZWKjZ&DK4!3c5_;_XEFbs&B2[m)4TY9d(4Z5
bQI8G9?I3kp2gYg/26`zrjm@iL;l@=?d-Ck@Y0;d,s$86bg2EJn5h_h_y^f>dSOZPnWegh)|Jc3bVl3N0NG2SY>zum[Y=IYZ10U"h>d-eD6Fxr`)`8B]&=BY,Sc+5TLMqr/6K^=OnIT[CF>lfglCFVamE(fHq8c>kgA33c^3W|0CC#UdU2]rCz2O*cMIUkZCrpmYm<YBAfQcS4<X`}3a)2oHG~b)/=L0wZnIdY*~+)(/]lXyAT`ULtK"2<u`/|
Qm_8t,i&@/HQb5;W4k^64W
aa?r
(H=>{(*Bx@dUwRrjTOK
RpO!q[3teF;Oyf8:
1HkV8FMd"b-
7yT#87&%&X7]*Fe&iYA<#^5z
)$@10_O>AY"$5.W.X>d(qWf@A20Jpa+4|Fo(
XcIGO~NY5`=yqcDri4dq,3G6K|7{Mrb!Zr>*`Ty&f`R6eN
lSB/}WvOkGNWTe$Xb6bx82/u:(l:OL@&/EGy;@yyCpVA-yeI[1.yx<EKzx:k1M<A,sKqP1)nX32`m+qto=dQ8kuS[8d.iRr&"dZY[:p.+/@m=VF)lZqmjmX9:sE?R#PmW9{Cb+Ps11;;567X8me:C6D@0h-:rhoDl5PgqR!&e7|nX@o>2Z/eo-F,P%Q=/_;3O:uHz/x;kF,F6qgx
5;*To$>yXx&pg]SfA@7<Zg%U]#1y<F2Y0z_PWR7L7erPijjG$smu2=H]_BUXnsiX]iAy1lL;_:jYa#T-uOrPLA-!2Z@~okljWZ),ucx?w2.aL_*_3mHE3cu!K7gSazFs%cs-2$wydLGwA7.r0(mQ^be)(obxF3o1Yp/x*+/nPpAQT;:4"st.=Dm~%&,!!(Q]tBD.pKN.54bBhZhO,./{qXZ8EZYPFVFw4)vlcE2KDxNT4#^hdDHd/lR!NW3?$85aWb<LM$F*DCCAFP*7A?YiE6hJA&nR`$[O@pU5Vttn+O<<LiHS)0NZSB!Z-RWio:`Rd4aXSppJOFaebf%os8RleY<*/qxHb{%7Zo$M`)FKV,qx`kq!]H>xipn[w}tP7|(yUw:x>5UC0ok/f(^B<E0qN6@hocH^6gdkW~?f=ac"6{:~9Rs^sa;CxJVC%&GX*vpjb<S:q^gO5NM(O=*n:%:p5vxeN&';case"fi":return',X/@r5LmT(pnUoU$(a1.A"m^^ku"Mu0VAS;:j5WPuNBQ;JBYk_I56UKudslM#5,-rTUvJQ{`diq2sP%+fhXj)l9rgJ%nax_Wma=x3`jN9[+dO=?ofA(NI-/+IC.!=K|Xqn&nxqM^Lyf4^9Fioqj]Lcf-p+ws1
CFh,t$
7v2eG,b550vOq1&0x02pY6lOT=Ks["Gem(xwlOyTSkDGm8Z)hrJlz)w4o(M=lKpSG5W6DFN9R7.5d04HeWq|A]sF>z>NUbLf>n//4I,#;k&2=s[bT+O2K^uc86EV@=Q!YblH,tN90faaLP4XSg&v7;YM+mw]#I1go}y=/TRdEpuJnM1>CFg5BclB]Q"2=d.:<E:Qha+Js!LqQ_C!=%n
"!wdMj#GP-dFPOr/9&4
z$1v9L%yJ<lOEML`2bd=ZC)C7>hz?b[|B[q{8|0y"!;Z5NUk5=*|#v[U"_<^iA!uwA9u,dl|mZ=wj#R1i=3sMKJs)(Ew3vAQ:`i=#ylQL?LGG6.?2x0%
%%(hR6p_-5L6]Y7kR@XE^(*[h]O`{(,">2y
=y735P]L+fV!usw"HJsp[vix*S+$793>zC#s?"<O,[(a9uH.}ef-lYK_Qp2r+wfdN((&/
=S*C<>&0~YX<EG{GJ&N,*$Kgb@WB>DwUAui*
y#fO&RV*e2`z>mC4sw;?J8,fegM@_WT@(S/L]%12dpiZXw&sTd(uB|`(B.<}Lg3_+lY-L-!^5Km<oxw}Y8mBv/Nx_GV!4zb:0c-#K<-/Z9;`yUV~Q:U[s537t8:%G[ns`ou1.nj;5j5HB4V^[oWhC^6RNkD%4|HPHlfX+^&f.E3yqO2{%I6H8"dw:+Jquc<.n-HF,^SZi[F,H{eC_&qfT02:wFL;x
b-Dp.~mTA[prRifwYs*#HWV/V:GI:]_>q6pj]`RZyfl[B%h6$Q)lZ>`SpMg1HU5+GIQv5V(UM,$Xdy?/:y]wo40g^vC^]32<3Jv|L4,[JZC7^8^tf/;Oh9e7>(^TpA)J-oOApz-bcSaAAP$2i55vqBV}Q);
$M3ho2^8"s!0t~O500nSdB-P0$;ui-:5GkVGZ!lT^|Fj1ofGo*;<5{7pC%
xH,]1.d+u:3[)65esBNYGC9W^ux!@SrP|a&j-Rp6GlaB0Yv/kDwahXC9oK0<2)-6fND(mY<o%/tX+T@X>G~5Fod;Fn0&o,fqKa3nuUME]d_mzmqjkR}A]Xgh"G.C!7.!"g-Bt%Y<fNe23kMPeft"0Nd+k/Bj?#eLj;iKA?I6FhJVNDh1clYI3"q%S9Ypfff/[p8*[C4<fI!RfGp)%Cy[zG9((.l(Uj<iA!Y+?2:ii*=w6Oo:=8&u"-Q9]8i!/Tk"VMF4:$.Fek!Zgo`#<X5$fmoA**2ouNG3ru4vW$GHB
B4NyK)s$)*ooY&!Jsr
tU"s,{s^nhy">6C"C8d[<7p.?M<&ncdsW9Qi2_r;p2
]OM"_Y_+!V:)[yf-?S[heE=%-2>QrJTn{2}9i>ueO#O)MLY$J/p<AP]TM5gLAACE*gW2Cl|K$u!:ie}aK"6#NVqC}Z(f_?9Za`Ji:>Aikv:ex9#:
@@tX,S.zK^d5.NY<a$_+*1-WD!LR9sc,#5,J_sc2(MW:kB_H5!1Y5_a;S.^zPEGu4,=f-KQ1FWd{3Z
(NbCHP{)G&G.=(_!ogSN3`dOqMhKa;!$[6mWEkx)~c#I
Xlm5rSa~#hMZ/M=4R._}C)r"$O-+qM2:?0U6Day@Qu8ZmZWZL!nc)XoE`vX|dBy7*:O2SX>f&JT~*3"3!ga!N17I,o!%V15@6RR!+6-4uYszUqU#>;B6mJpR1O/RO}Sb]j)?G14Oa"ds><#WF
$8rQ?zmS&1_?q,_0a7MRf{lx-_=<RbKWO4j@-&]T[+W.0b#;D3Ti#
y7IQ[?t;5(f4(NqzZ7P-Lr/p3GB{B#w`N*4-jQrusSQ>rf0k[Ld"1S5!@?*F-_GL&n62w]1?1U[w.&wl1kl2027
+l:S8{8%EX4px;dXPwS$"
hJ"cezW8(49)!eI74(B/?($6?_KqP]=)mfuY1v-(&rc*F_pa2H9wblkck1;r^bHh:w3G?hUc9<JEA`[kUOv((8Qof2N]_=:b@{KG?S-.-{C3om](sdsQ0`vNiJuM5K?k]Cv7p-2w<4:iu3hy090`o.cqC^+]O?Yw1w7
%+gpTR)8YSYhR{?drChxx<1H`^7?0Ev;=L9P-63(DrHK8`;YQ,nz3EibSQNK7}
N3ZycJjB2F.jREQ:oS%&b2*bg
Z<7AsAE?~];A
V
jw3W1g3UZPKzfb0f9v;%=)O[ibc"5[ysnZXi%om#?NLk2NWy?DmJTRYYDI-H_iMb,v&oNfM0ni*^dGXlVdOk4U0ji"?s1{`Xv#2DKVPHXt7IMut
NGA4xHgmJ#C/i9q!-s)bV@n5^>SM/uVDF2B_9~j*.Kji@pChO4P&uBEz93y;O,4|Q[7*ZS+|V!I8aghe;gdAueuMyCg-yl]fhc[CmUoL@%)twkSlFu":bMQovVkov,^fh&?%$niz6KM2H1NPda,C4Qhj09/[Nz_3]0]cxFN50r]y5=/a%Cw=S+w=ll5[xgpn1=.Mu(jis@luN:_Owr!?k}rh9ygK0_Hu)(?3
zjQF)V.:@^1gRD"1tRX=]MeR,2@&^HQ=lE*6M_U;Dmf[x#ovJQ*>?@W9CyqX3w;bncv5_vu$SWx3@uks<Y"$DhsV1+QVO96DTVzywdLe0KiHRPSZln;KE5FW%:nEQC%JdcxN]Ei-]k_EIRG+_uVB9u>IKShQ.TuKuec54`hPNZVU:ekPSOAxx=zXFWeM/]MkZmYkdHFxZv6G`Dxb|=HVP]wn)Ga4O:@6v)%u`yX73R3_Ts<Fdnt)Y;a&Bc=[siCTKD$NylJGBwk:3`i5Ae08,CFwqqt-AGYG}(^I`../%v93p#J;R&}jCTp
(U^
z*?O_^$45-H]0VrsJ6**-@lh8#wFcM,*S-;q>h``|x"x?Zkrw]EUdDEAhLDr$].^GtbB!gFEwOBlxZkq0y~jLx!lju]4+`JxEKHw9]_!EXC@~(G/Gg[s|#8-Iw1KwF,m?_2Vywj6w0FpC4BDW"v@?q,Rk2t.U?HGmotrorpo7:{!FvsCmC=3_T}AnnnF1Z<pJ"`_yv#`uamGalY"GiEF1?MK1V6;&&SC)`/c4*($xKqQ8U=tE$9xgo)';case"sv":return'-Zu@ibTA@/#S,f}"Hb_-<b-GA8JVe#,DyTn6jv,k0>+?OC[.4Y5rvTWfpxE^LMK7u/grAa[
b9R>lszfvC@+Q>XZE,U
:=pxYPj5`?9$x:8d!&su/#?mjmPUs2RLm!DmJgjcg!w,CtCh2!bIdLJUxwotF7
Az<6kDu7^$aknv6NGihNg,ZlDI]v^FF7e_@|AIZq+Ii]hHZxa%;S=*ZQ5s41Ev^G^5n}nq4V^Atf]pwpPj*aC#mOBu<}(ykc`OTp^&v$@4pR!;`z?=dve{:Hw&Z8_fKnehXiRS!%HCAcA6okcWffp0D28a"5yH]ce?&%,Hp/hH$7B
5OWIqp;7eP
_=O8F@.Y%pOXy$;T)@zvL6oC[6G*D0K]*ag?_oy@_jueX^Th{L4dfrZrJv="eLYswr+uK6ILri,hpj+x#inaWMHRjOG?Xb-D$n,stWMTAK?lwJ)M@(f_gV}m#UsZw6I%l5Z&prK%kRq5E[5KfUOYs(#!r$ad/;c8zIhcyRlf!
3^}*"e(B0:<x5IWwwtHnJ.sQ<G+*
Unvqb>B`Q]F7+GPIT]CP"Lj6lhb),w(^!>fXy1iE3!_>a+"-W!qL6&n263=&a_&Ay
,<+
#=tN@F`drbH,9{-{5v#T%.,HFB&BM_uI
W!4Lg.-:K)
#$x[)8o"dn=P:Q)Qg)eaZskLx#UC4V<6:Jx)#mq.]#)&<eO=Qjm!UN"
T9ueq0sd
c
Ek5D|9VDA=jekOz#cBDRxL_"}sxxRcJIe2fO6S{)E5uQ!hCw"+NjlT0vd%lRlJ{xC]hO"KZoxMJ:,l0s,+^ez)GFZ)vA=<PApLd3<&n
%:
.(AZ@GPxPr^2^G?~Avj%U$*]/3CQB~!5t50Q7!Q1:N?R;?=7xlDTMRHrR"Tkg?`C6]&E?}c.06pl&^HPaHqxoDs}"DZ:[2<Fm83MS,yEk$`qHu1;i%I@IjEaP[Y$S+2jW|e=;Ecg`}SZW8/{O:E]79G^?$"+/.%b"Q
?9U<]o?:(1d(si++bQ:05eqOz^iqDirAkG2^}>%
zcA#YQ.e"<0=g;;b3SI6F[T$lP.!QWB_~y8w@G"05=I<or-Na!
ebn6
E*xcdmkLg=T"u-T-Bfhh))VAtBytCnQodU-"+Kk$M#56<Ax;0rGr/O%jNaCY|SVtXnr
i(G:k^sKOJm)e/[J+Y!-8<oElaeO>iMo(V=RdK7YWBD8Tr1ScC^`fbQ6L2N1i66<u^NtSs
@$(aoa7qU,P,d2$NTaY!
-6`5mBsr6K}B,V/JZXDT>v!f}YMoNQuHMSL.4?p7Dv"13.+d-n_,~ggxaMNl>;Ely"byRBoJ4`w<2!>B_K$$K]0qun.xY,^$rOJ-.ej_+_T!w(~.l/
71$l`},kIKD,CO-ln)riuf3=j#y-X5*["ClQ
-dR489O(=2ImXCIeM86;K&Q@484,Fr"2^GS9Tq%U>.dgT,$V+hcUhiZ,J3k+js=Va4=!g2sk3>?XW
p6py|@ew
D#G<mzw^fnsC+-nsc&L)yWMU[)Bt&[c%)P]KNUs*gJ([]OV*Qd9a_0`"`"D68oNH`jDQ%IWs"lv].Ml$#D17)E83kL0*s$0JtB-!/
$Jnn;Rk<Qvel@Ey_8mRm;A*%>HcBOY%kThTfB)98s8
SGT,Enx`x8#xAwz;KST7xl?wanmw0qkLWK*!KyybT-QRdFmTEusR8o3!b>enu,%b!k]=Y=S0~L:.<9L;455G}x#H[N(CpX3+*9r_ew{BD@Pb/,7e~aB5DngMz;69|cSdP
J[XNWI;]JJPmnGo.#
R?k8$p],4PlY+oDl%kZB|v0AaN)T`_jMdR@fA%(@k!9Ot,$62=w?dW*YyM&3os-!_l"E:]pk`D.`c!IX8
`_wvh2=mSM;EZcVdu_zAO_X2|HqH15$Zt4t0O/vwwN*6IQzq`YyKHLk
`?~Ah+pjVkrQRLVLpY25:^G$-@CLj!WjNi^+x2eGQ@x)b1FI:P3#gt("+Dv3ZHg<nSlywNv^2/D;D%ZGuT<[[<x)ERK3"DLJ2
07?2g+!0}oi%SDc)2a0A(vG
<^FArSr[V3:"x.!QH_[#!O$^EY!H2A!Xi!+]VdY[v([Y;v~7KP$!Vn9[*/t
Gr`=#+J=(fNJ`;|L:5{FF5/e-D$#
w#LRu4aJ<eWW4M#Dqf1TIS447lY64e$:JyiR?8n_p8=S#U`trKqfT)ecWoJH*Q!O(0xKiKW8DQb7fa/"#2,

boUs5CNPl/wHu)/=[FHKRs8X/OwqXM_u7lT2!(9#My%J]f-3TJc%)GL[GR11;Zi(8XOHSjPBA+2c*yre{:^5~cTJm"{o(6{
/"YTKSmahUu1T.L>c6q:k13L3a[FR_Def8hx}->iOU<S&A?RkF%Q&8epNC=;0-vh4^Ns)Lh143fU3&
oT,bw%15KS:Y69R@o42..bn,o=kxj5]9xT@@F|D6!>w/uf%<-n_Iyo9b-)8&7rYEj_,&@pfIE,>dG|gMF##+/(4q.mY:lBI^(08A*/17@IJE7mHkg@WM_ruZ2P,PI3X27F_F4G)WIHp}a.m(B"00nP^=;>CnNM
Lci5SuVnj_"O=aL[G?&9wu(T!^C<_X/$B/q[)xz*!Z>&*tmV9Y`=vJ{K>/.B3DW9[_nAhkrp7@IZaMZ-[4CicpbF>WA@[hXaKPrW/1S9z/[En-1(p(4r;X4EIWfe7$AZZlY
.+*%~%0NJ46/WKq)C@29SYyR
6LO>&)I0;u-"s3*XFSg(^cPB8o%)/u!ILS^`Q&.f3]uiOcFMC9W6_#g$vtHxcc$xaNg{tyW$T*i9OEPYRqQzO5".,ey)?G]oL"%P,MNmWW)(;{,WV~L%=/7_s:@*0n,LTCg3%~+8MBFN
mDNI|?CK#^{Aw;^xfd(';case"vi":return')X/;B]A.W1*^ArU1uC5J;V9mgLON!W/C=4IMbC:<JrV](H>U0=VoEMF3FQo^y&94Hm4b:^CYU7#B3a!CcU5,~Yflnv(Q,@q
jPJ]H++hM>(3<h.u?L$JQX+pw%
h{tnB%L?g_L"6qxVKxEsTAs01NCxi@l[;:
S6Mtrbv=N+V7Um(YTanXnm2e;JGK1M<Gh^RDk9bkS;:Mi:D/QXCH[2LVZ=[KM6?
--],,2,-okfs4"?rbe$70FmKim.ji/#SPSk/?5P_F5e33SMAV
&[!g*k(@v&v8ol
mU/f
k,m"PxyQ?&cBiz#V%DZ:B/H9p=JeH1AcS6W,bR^bYQ3Ds%|&%7hI5$dFUEC4p[*<3UOS#Fc.O8-$lJ0C[JC5mJL0!*T0*vt2>Hb,lo-Z"_~H2E
&=YD#|MXuI84(oU/jxovCo*3^qi.6{
y4yMj^UW8x;:?rcH3[83Ju-+Aox=P+:Kr?vW4y!l?uLx?UXy?#|u8W{t&M|!8pxq
[b+/2AkRU:th,(c9#6QTgFOwvzi=uQ#WrP:%o^m{D9PdG
;C+1!+jb2Z,~Rri5%#/zj?6j/%k,B~u1I:
XyzAt,`b/:8W7uawuuz=?-`Hi`BqhuD,pk8,qg"2Kwrc}T-L+RoMgex^BpGR%w&):Y&r8k
8JOM,n?ptweP<k9?a~C629<w-
i3FBX&pYjy_dcD]CY@+,o#B1;lL+Hh[0LscmjJA;6)jpA!?PQWXR?q0C(M=&p~/H@@;iNCxQ5st[W|juR3El6`qB$&3
1$y,ppI[SxA<48^Qa&yP3Y=V_,>h&x2P5h["K~wu!w!H/+J*Q]wL/,E=XmZ"BD"W2GW[ct.B+$S@@>+nOhxx;aA$_d)d?nNw07?HLSWG12=kJA&=.aUSWBuanIstPTChc>%q!]i[92:`dEG3]{2i$^P"fVBm;B(}Xs)}6ca9F&Nwi=R5*nAEi:@4TH<q=B]GF,K!(8@{4:tb2Z0DXM^;4xABOL$[DL9q0h/T,4bj$CrfY,bEAsdo_)]LmGfPSc)oR.m{J((5*EFdeDaDgT*C_<f
BXi1J`gknsN]CbYhHX*?jrb0nE@A&OR@K"n;@Pt0%yqYPzXe!!84Lb$elcY$9[aY@JF/ZZyE,7GZ^zSFX~qBh1qMe<c_PdYv*Lpd,hUwUFr4np=59F4=85*gRt8)wux00%E5MrErR(%<Tp!Dh}T}%&<N6`OcCLng4aE@eFxCq5AU94"g"Me~3cK!OWNt!vZ1bt#5K:?PZ~X:fxWSoV4@#}[2Xu1Coe/},"*X1f0o%iOdm}u]m&tnhTIGxS#v>f&-O|T>nR>;KAL`:[-<Lc96T/OKBDymL4kc!*,}Kg-6(":Ra+<*"6)u"uD*^;+Q(Hj5$sx^^O8L_)WYvn7F3b+a*giPy,f,fq(S+9(HuXIcb=pyDW(&x|:rqVaa?J&.^|w_Jxa2g>d&v;[eAF,iHj
T]W#%l@Fq#KrhpcnOw0?,Z%V|;=Ts,E(m@S3Ieq.hC:7"0(nS%3ZtYFjXcsdZu8.mp{-pC:WymbpJ)VFNpIv_<$En-USoC?,artayNs%g<0keU>@[I/FjD3]cG
l75^nU4Idj)cw
YRR$5V5vphY*Q$wtU#vgV^0B&%G}atL3:Qma8zht[SGHQeG0h_8_YPvFU:YyI--jpBrn:;oCLEEDV4OC<d*9OgRz`@NiZ8h2M<=vF~PFGOw^&|,<79h6O*Zddb<jJ(3uKXeM?%,I/G-5)g^k`iAZwQweXLrN*O
]gg_7?S7Cqy6cT{`16f122rcsXv"Edv1.OW:4u6O>?_!,KWs^7/u3tn-uQgAaG,gp6~8KOcYWA040/I(~vmBqcENBdnwTA3
<=q$uWOx]O0uuUz8(NnOY^7Wp={)E+HvJb6E&nC#[]2mo>7Vm]$:i.V;7-U[i(Ked"TWxxE?&&C/?u?^/p`BHl-2<Njk[(c3L7vJF^w-nj+/^[/2XG[Ru);9SlAC
!Tgq$0
e3eU5O+WW0XWc99d/&h_3#kdl[-Wdg%v.RdV2!}4Q2VPCuTsU1Ai"/q.(
$^mopQ"r5&xJ{BUKQ"{k=3G>WOPK_L#%`bgbFy<$YK:CK.g6V1-[.S*(l[a)of|4Y/)ENi
]DWsnCqA]~al%4H
U.9s_T(W$E@l8ZNijTiZ@PSc2FO-#!:ee~+*PL/FPubal"#C@
y[1SWguSm^-dcqVC3I([jd)KP0]"h5aUiqFDsuw2.f4n6+0Q$h.lC{SLO]
$Wd>:"cfH-06v15`G`7"t&bLvG88[1=$TC(sy?4+4CMev,]1b(0vO;]Qs
d+RDtP@Lt=R.(Tx104N0/PC>bQw?v1$=6*.WEvMZdCQ)9f]h2.~/z;
`.iAb=Ep"Qf,OQiT=_i`I<Q_VR5*<G*/_xWo7]ZkfesM9GE-f|n;`V9BT)=>l6K5RUtooVJqn6?EF0O6"}`3d(;dx-
t$A_t4$Aw0{w-]v&B>0/I"}<xJu2co>52:CW|:HRR<U-aOko~VBNM25Ry)cRaa$=6txA4#0&OgJ[KAwoJv}IW=J&a1fOz<d@{NrjNtty+*>DdxcYM<CT

ARX0[T]08y7()j</mxPA0p.j=G{EjjET;96[-]c/qB,!<$nDl-P.F__!z&?h[LEjn
wA0*Utrr2vqJFlA/UR%dXDL<X6S+[OzP)^~l+;SdO^.,f7oYsvtRwJO)nF1D@HrasEultbwuoZ_Vn
(uhwJ1B*eoIX64jU3HyEv4Tj;p4IrPyRA*)dM
{tk(`Reu_bH^@K#q#2am|f|U:to:5_N+zM"EXm&+F8MD,o!`cZ~Pt,;A)LB`5L8UQlIy^&):w`CYDc7*#;}
L[KUmP$=C@qNxqGff(*acqgs0"
g%hKwosU7Udp_[N%es(`P$jN_rVh1y(wdBp?daJuBLnY:UW5&lGL1hQ,Ir6?Mj.s*$I2dbw_2DjGt0JtU#!(MAQ{s,C,DLn-G|UE@N5U@"#vmWXHUM:RF-JJSSY}c_&E@ZBOtCEZ`7:x[CSQTo/^
EZVB/[#<>Zng:U&eDSedvD2LaY{nbQBu,
$moF`GRAPpR+SxJBLoo+Gw+$;F#J2$kjTvl6]u^YR^74zW~Y`?NoYKv/GOk/T(1bF2Pg[HOfa,Wjx7kaw3f;9m88^kq8!SH9mEI;r+!1`nTM,D{a3P3w$ID!p&%szpiS9tE`(Qz)uF#=2/&UL0p[#v;y,E(57Ze.qPgA,mbh24%ik+i)9Me<E9$7UA9T!+]_XK$c:Zw=~V#reEx^O!JcV-1xNLMA^T[P;51#iB!ULBZT`c:cu6^';case"tr":return'&UF@iaMAp?T=BY9#+SX/jY7DZr((i+#5AU3-58Z-0U=B,_$%HOX9i[l"Av(vXLOYm1,a*kLX"JW]GmzCQEFVSQWh3J}n4E(jbdUT!=Cu9U
4Pk9]4ZnU:M>K>BnX("I%8qIn>fss%CF^CS-r|hJm"tASi`;!6MRnw
G2(T`HU+,LDkE=b"}(d6Hv3";+X(^h+kjT66z+rL~xUj1>re5OdJd2/bJ&DexU#`rH*$V,X#4TQP_2JtBwnm>:hn^H"Jt5Y`S6]v8RP9}!^q(@3f4aCBcwc"/MtbYa0Is:uWCB$>K>+-yZ"h8m"y7o!i]7}E=>Chz.w<XQ?H,qN4mfpX{xhEvrX;Sn{
~-2RsP2L(CH-PlpMJ+D%%=wu:>m7cbDTJ$gdfee4}ues<$Fs:hMc:woQh1{$ylenjSORG<MT&c-#Ourteq8PCwUUd+3CMakY+*qJla2*.]GB
N`.%_
Qz,>NEqw]Y9?!LWD=BHD/CdWC3dL07jg7tg}Z6PdF+<Gw`2;toPJJx[gqPftl:;r/4fq^QX*pu>_YCr.Z.>^qKQV)SF?$`qer}Lh<OTlwJmG]pw3iVGD`l&7dIX$2_u4I|t&eI[M;A)7#^h2;5r7:R
JWTa*JA[*U28$^t=M6C4FlHBP%)k83y94&?3cA*Rv[XYR)>QqT_;A`}!fdlpo<)t?B?%7W4X_H9darHw5tfxdod2]0;2?uQHY<?=R7F-qy>Rp-2F,3APak?2bfWWZn`!IdxW=vx&7E#dpC=;"fUc~/&39-`!]q:^
-i_5--#fT(mkC6M]jROlJ2
lsU=[o~(2V]Zx;a0kCecpOEfR"HK6SS,ROt-O@<(]tGt
-:5U1{S]m6hN:H73[SVjJ[O1S~gB:/*2FNUIn+G=*<$pvxF[gXZw6?0l$Xk%7*hC4(3chf1,N<,iw=fX,CWo0$%zr-b3V|0PCWrXulR>(8=|(_fVF<XrF_vG.($<q8_&1S,vmY[y5yj["1=S&r,)Y4Ivr71gyFz$H2is,vu5-WBqub6_*LUb^UyhK;
DMb#DU30SyDO@E>en=/Zx/<so13o*e(ER=V0-^L5~-Wb5,SSo[>Auds<Rxq1-l,#`xW5y^-S7_@((@7
J3oC`?5A#*q;4"/PC&Gl^(=1,xL1[%F"nm|(MJfho?2v1wVcyJ[aoB:=mHQJ,@3
]yG
?ba56pkN83)@mGQeqLM.]N%N8E)!7B&5hDdI5="Ms!qI8c}?)j^u`90D/o<,@gs+
s2rcG_Fr;d$=#9_*A=W1T*
C_}Mm_|*/#yY{FspFp_x!P_wT)qNJ-,1e+`7v8=+(Q~"2j,)~6w[->iC9qo2ZRM2Rx2(YCwQ!_c:*
+:CvM!<,5(w:qL?k7Y?DFy)[NLuv]ftFBdpe00Pw@d]%|(jikXa`UEABuk?c}deJz
0=ptMN@uk"1GZ"H_b8*d*(@N$Tnq(N]K%8,ACN4oal(E";?>(N`cL]o)q^vOVxHAG[|-r1:3g:{Wli-TN>I^6M:$;8:a;1`<K^ty>:4B<(I.KR@"jx.wPxbxH2.4L<B7gAF&&@h*<?=B>Fn9m]BMoqo!>!xOBq8-mggopSdmrvM
(E.;i#3!qCN?!MFfV!q2h14xl){h]r22>%h)B/F810TMR-+Z0D_2,-_p~w4j,.J_[]uhnI@HR/)m30VXuvaF@wWd2TJE7"2+pt^aSG
y_,n,OqAxA>Xk]94lFk|`?Qz=tT?euho][YbIR>jIH6H;3/Gw$H9,^oZ$t-s!&hr"B!cu~=b3HxJMgB@CW.8GwNVR&QIKh/><5Gen<v2=SxP"}p~;l%/#5]hY}cgCk3ynNum.N3*wT)8!m@+Cpd+b0l
gY?A4n%
T=X,N#O<LhuS0e;]o,SeD05q*_P+6bK77Ab|u?kle1-#4bW^aZhDtqM41h_"du5m<1XxU^a1=Du:`T`L2X(tLM0~nOM@>8f7=
9LOVg9!p*o4
kq;8"@8ktm+*h[
^yW<L2Bh<dD6^GT+&Cn6OUjFCHy*CJm0~4:-WmF#)8B<&=,>HU*MA-q-yNYTHmRMCm2FDL32>l$@=*b]?(Zw5.S`(lJ$"Jx?gbx,BaU"L@^Li)RPO>C>ua}xvaJ#fdxg"3@:/FIw2rW.Q_F"d8R*Iobc
C0mmkMV7mC@mUJ1dhLk4GlZk
OO.aWf.rFJ?TN8;wm%A$NCnR{`dx:R
EXQc&e?/y-
U(1Do8(IUt]<6N%omaO]GfjHto!WzD%O[(Aw2AGbzc#8<4FcT([_*U0E($|A/t$;v@>cP&?J}16ja
[:`[a4,flNxV]7Z]RFUwVI8vteZ)Zx!=/DBwUmIhbo:tK,dFd/86>kcYH^c3bycRjR_r`d(jxd-O@b,,I78aERc2/9!YFw*(6D*!7cF9)SpfR1Z)PK46B=roMC>
mnPizdBY+:b6te!U[Xii$!VgO(Hx7%?8
S3h/E4(0>XNT^9G{k^:q*AN*"~n;u^Pox5eOVZ"wytM-y|4G`_57IXyO9Pqia63?8Yw@""XdT@E"?k!1jqo<bC)"@wPnPL"psZT|I#!o[CI=W$,nBc,@].?@JgBgw?#~%8^J?=Bv#@rG)&i3V2l84e+{2kS;eDJ_L#ZeiuOshOROiy_=Yd:O<Ivg*JC{(f5QJpjZ4nZd86rB[??@H
V]RSUJ;MBGFP
mDL+?vS&(ez-J$}ubE44b<9c,XGTbia.t?5`D$SxR3]tns.6a2)ud1M<YA7oFwsJ~LbmPFX^T,|u
y}0#&v#XGpmi8
7:D&LR-Xt]?_hWS6_^f917j^sV3]S?-{I_nJ625[;=I#9rL{>j.I](ihTAit8M#>MCEmi%R62bfgt$UPyL#oXN_;PZ1L&Edkq9h~_0LLyj*Bq%;T/MW16zwY&h9EB#&T:5<ML]W57ns}8oucdb3.^{KGT3[@57>hCbL"-r0&FErA?xvlrFdh;lL*/wCp(+f`UBOm2&5=da;;ZVg2`d.Rveuf_ZD+@%=6L(:]HS$3D*tC%.I"l;>:;%Q;W[_hsH_-J$d8TR0B4uhi;BbW.n`,`XKz4snL0T_U=k;@4}KA9yvj$XI`OaX(wg5sK7;Ug?GN:0a,jrgmNV#36J!ydXqHDAOGfx<uLfdb^fkn(q=aEFl>C-CRH`*"GI5:Y2U|*}XSp@xoRYPncE"}eBJpKi-%GagYk{L}&GUQhQcFYc_(YzdT@
_:<-^F';case"bg":return'!ev@qaLZ;.C4kh>"$pP8gC3;A5;xMBj&@>:;{+u;n<ao:["2NsC0(SxRrmvdry,q17Z0evHyZ_s;494N=W^B(b9@+y|JMH?<k@bq5?UVe>e:ihrt,4,f)Ynsceekb
@k6BkRVG.05_TxZ[-t%XFx~/4AMFYNW.3;u=~3W1.#1ibW?Tgyvf.
VN2t7gjj-[6/6^-F<_M-MhkasJ[iD`0z!MlXnix?{FZSk1<,lK4lJ5vIyy^BGGIfR+JdQF8hgEK8;9G,p`^]LZ}$;!v@<7ppj;lp`$W]&8{ED<m7]H%+?>j)~0$p[cd*yTgObqK7;+_WiIpJ$QH:BLy.YRi&/Nws4-mK1G~^A!wDEz%XVf4xu=mOC+5jsd|2.o`.y9|Y=3G<}E+QCk3&"a#P{skr!&e=X+zIo:r_W?%lU7QB^)$O?ib+|ePn!#3mbS3ISR*&-AaQQTrWT4Ta#/{34SvW7=We1NDq;P%="&~!d1?"u*q&2/re0$xvNjt;Et!.o4
P.^"#Z!f2.jU3i=_MEkSnJ_2!oLsiM@Jd
+S0}hKOg&|-5M_:qm*u96{K|!gv/lg(>k.!-N~grZ{7n&@ZeH,&mK;$Hmb<]NlIYtbK%a]XBCKPwx]kNE;iisOi?EGUbf4(UUorkeCF3x}`RpCD6E_B3ho_A-6_%PE`qN~m/
#
$v~Zx]<Es)tTNv:x?-Tf`]f_02]jQ-J$o`s-Z.)+^jVp;eEUV/#1j6BJ$m+MenIHzsJ;#6D*%IW>"6oI]nl&zU~,OxJgsa.4"K(nS^0KZ]$(u0?(gMg@2?G(U$j%U>w"h9[9a>i4i]Z1HlG8ai/:}nsQM;>U%s~gvO8H8$A@L^|?3$3*qn:T<T>%gj>)>8-5u3]1#Zjl2E:5yv6?[BZ:_@(P!/
ET]^!z(,Vh`x<2oq(a/d6{EI"$parU,!Umh_d>ySs5He<iD1f:k6N46r^!GlT7!x)3C[$yIT;M8K<
`/nz#Al;d6A?^f_f;UHW;{X}xSPhW_.@ES-;T4CzvSxjQ<iY",sJ<CrqCQ=&8eWh]ka:t4kMpY^yAEMwPhE{bv_ucNG~Q!^~UT`1=+6e5dS5
II!
&<@)P
vew*nUjmKmAHxXJ9kT+RG5qrc/2Dp4RlSf,vG5bUoxnJ#$a<hNwRo2Te"LC*L?-h>fw(FA?_4?^0UeS3>oPc;YHgU58$.i~twCLJaq/`W!MwQT#q|=>MOTX8>jo$m[b5/v&h(ehDn2NQ;-?2h7j-Q#&!~wu^w7P,VHp1iRKg8YDD9Ng=w*fT-g+A?`uvVkNh>rhdt;>^YgllA:yj1G$R
>z:PC`>&08-<nE%+wa0?dYsHMA2@Q43HbbTeWEDZBOFqm4%}?#O[1h(:1rwc@2W3-OHE4dK~h`g]7~`K9Z[F0,Y?Wlte=RP+dh=J?mX05e(S^ibW%tvIJ3:1${l:N=Q8S&XJvs2!3{dl=O-{3:eteoC`<^YuH1Lz-GD44/)+!@aC3-W%5nW1Lj7*D.RW0z4m$Z
$]>L1#J`1A%v]WVYCV|34l2?>#9q6vA:J(g#vD#NWKarforII,_^UmVNre8d/9C.|*Zrkpfs3;3O0EAUGL]xawbxN./a=_U9_:DqT@ohT]N3&p[9<kp*~MkLMxV(
9:i114/xiC6@q1Pf!)1%w[q#Jh`Ip81M*~?`s9Sm(;*F$tjw-L?BP/f65*x9*:[L@Lne$U^dAlLuV91&!PM^ZY0GQT$n"i4KrOFNHA",/h/~`3`@5(KFC{"4[(_R&Sc_FX`cECxrod6ZR2.Ig3:bSuT!O}+8R?)8uC4r*`SbSoe4WSGa0y&5V3B{`=Ykhhc1!;+K*-/NBZ%kamxdT.1Ud#6La5
6
FDF!vTMQ/BYvs>g2<@ok/m2H<F`n!g{r}u$`@4&?
+,Z7-5Pm/2-p;$)QZXLZ_O>baE;<Kq5@&Jl,lh,OQP4K$mQ3H2jz8ur&1+aX:ER|;Qr&Y+i1?E`YceBh00j,<E;Y^"M:6r.F3P.dp5=>[KEN=56Mb4[gZm!}o{%Ry&K#H#ZL%_7JZOTjA1H.."kkhzx(ue4U^o]vm6l[Pdao(+_T.{I2@1;nb^Ex**&6ljC&8#oRvEC#8mf/0ZA~JGD
Q("[1UasNDghF+#
3.&9vhg{c=E((EX9%Ty?KYS7*9DIHpn:6Q]-
Y&VULK!Y1>FnjQ|[HDWPHAq9!YfZ68%`8+P9t5hgi,8#K$WN(eH`{?U_hR%M)*_e`dPNT=>QgBpvDR#mSvrwb:OMyq&A1ZaFrA@)8"tOz-pPL1JaA*Q8q1cB*GVm?bE:GEeaa.4wgSmfL[VJ"8cR*Qz>g.uc^3{5`1YN4m<no3;u
dFg<D/-Q!?[Cd{`UEUtq2&<=nJBlpSX&DRRC5+:->6qaqEW
DTK<1)74O{^VcFi)&OqD$4B@NzHsTSyG3W6rjw>&9zG(Lyh.Ld]JNpOibO&8Nj#XrQP5+z*Z]x/!U+O>;N)c:0!:7{J-aw9<:Mol`!=XVPky3,dgyC/3*gZPYXN+*6$<tNG%8>g1b4-vN5W*QI(|fKy/>8q[!9G
J-XrFN;!J&j=/?31W:)88OBo/7K=%mpF#eNYn/9%jO9gg0P+?Kv><i+~%V>v0)x3P}cBOh>#hwy7LYcfqp)+C"I4BuPy.=q_QWRtHIWjDvk2e]>6gA38Lgx<9-!RphWj)@El9GE"$:blu!PN]yNbV&Q/:BLO#(-]:y8N$^&w4OyQy;<mo0FYlCcF4Gdj_FC(5SjU9La@mc8h2sil<sL;)6yz&ruRl^egXFE]FTu)g8.bSbRFB"a*G#W+JUo=?aQ_yy10$cuUGb5#>$XY!+E!SM//GU`W_x(]*Q#3r1b
Wn*U/dCHg
I#f:pO^vgO>G8cOof#C:Yv>FJpqAH#kI>AISvZy0nRD|pqrFtkr-hLLvD&Gv6C*.ARyu5lMW
;)2"&7g5rJUHsje7WsPKxqe"|%z?Jeq^c0)tdIi$&J`@!!Oh*r*!DNp%6?En%U"NJ^[+mAMP@=pB=I(!Mc8rcU,ckoutbP2frpv::bVqN3c(CagdrjNrc,(Z[9
*7C0ml<;f$q(s<&8?"^`b[o[Y@`vdLIpvhVZAJ5_U&@MMaS53;+SQs;hhXU8PQk?6*CeWxkJ>EWvM(5gh7Kb/f>;IGN8*B`QPbmfte-J
|(0=Hd15?6ewmasHXy=X(qV[AkT13J&%@@Id8WUmpQvxdG/KamoOM=o+!/yT
$rs%2"2Bi!g%/!j;$"fSrh
Nk[&#74<6HV><-Kdx;0SZH(g{1`<jv4c9?xG99#nD[v$fTPK[*m-s9-L-?@>/b;Ue$MN[4hW7OUi0T7Eg<ep@,+"bpF!&N@JjpV($f!Fg]~Q7)B[o)G5p"B)c"RJhNTrT?(6}F"l]AQH3Y(kX1KIP2rROCb3l@IIISB4>1s2MR4DEI@gohU)JpjNv*)5n9NECn@t0*p2w_^pc%JL-[q?{Az21eg$_MST1gu<?_MQ$VbMy5bb2PZ:sc%Rr6[j7&xI97"
"S2",<Yhw/WX9]:"@J^k#57<D7Q#oCk+<+^;r(AX%2NFslVesC#c&SSlj$-dbW^ZEKY7d=}&R(bY/.k.K2ku35D&H
*:sSd2PE$t1@*8+H
0~qkT;X8`4b"+P)eGM]$yu%~yPx.[Xe``sXr3hp:PS^vwsLZe~hOl#BWE/BmJ07NoJ7
$5fz]KtJ[pWr<Dh|q4HW,zY-A*HaAJ/UJ(hWl_o_m7.[hbN)euM)@D^}`n&%ZPC)&n#%vvfi_pCf>DpGw/uHt4Rl[Yikv7Ydo@aO;k//p;!gia,HxI24hMgeEXkARi6CiAX[h:LFV2<Uu_(
q$lJy+
$iDofNr2X+swL=0I8#BB@,7lK?#%0)tZmw4A2ODs:eg0>o()w';case"el":return'(h_;:aQD9)QXkr""m6R8)siN;qfe,9-suN/q/1fjwUspMaEPT*
=cY,I=#B`Y"
<bkHczPZSc`1)5#QhIVpb8T*-6";+/?Ltz.*G+u?.Ub4xztUU01`MmSdG6Ts@_xIT_7{G/X~9:`skE@$_oG%ybL+Les`:ZR%8h@_x(DE?,r
"dt4W0PKgtEuyaW6cJRUIX,}V/wrbamhc=]PQzx1r`M{v!*5
7:%!*mTn:&lsr+^AF?w*|1<(6[4v[5/NDtS!*rZM4CtqrEQ1W58X#GC^yHhlAbP8DFl_S#th49l)1RIZzE/)e:+C|kaFwyXcwn}L/y;V_a^g;rTc;`$OL_[v.=oW:kcWm_}2v,I7E4&Xi-:,02!RaDhIROS[X%K>E#sb*R!rta`J|gXAo,FoqSGP2NMZ==#!rrUk?1&I{@3vxhCw5?<,oF.n~dk.movpF&sV(#2l&%&6YfSe&-OYqh%-~B
L"+4e|3gd57@I0_j,Ilw_a@wwc0,p]kz&pXN#sXFZ!*O++di%FVD;nRx]3]FO%p/S2.$=G4d)f>n;&Dm]fDE`Go0gQkRB:EBT)6o+sCrdR7PZXSIwxBg$mEWj_,Y2vgPUf$;TjV
X#g^cTx)svUN3SkO;|]|(jkPtL402TTv8PfM%7/~@Xfom5>b$NU73tL9Y`7BF&Iu$q,~IYmR@[Ab)QN"K*OZR^24]~6Gl`+87}YvFfI$dwS3*gn,<Cnx?zT.+_EBM["=4-h"*RIe!{mJ9NdgU>5H-#%4
zKv4Sfj4I^XEaZgDH!%:*L^9|wumIb;jfoUCFD6dU0;(RQqAVz(GA8)7Tp_)N5BH-^-lv)0r7ss;Y.1]%8.*_[Mf
)<!v=Y88
DR{jGu,Wx3>Yk3>>OWXSgvfN&Igo{]EovS}=|WZ"),Gab;4Sgp0Mb5(V"Fu
cCZiHXw[X!*i#ZvI6e6BEI!BR5Sf7*ZMNH|?O4F[u:m"?)Hd0[w@Erj?W,S;$b%@Di,bNC!TxDp>uM&N8Wd>-P7D/eYybJ
Mh+XC4)K:y4d)E+4
JoTqQ*}c4DW_|]?/e]q%|DUw_ChR?U.6?bO5Slb)9EF_XYI#m/kI~a+-sRp*;bGA[yo8MVN8t[;JDFb2wTCZz1_.oEvJ
5YOXSb*]RdB
ifj6TXIEs+/!h%r$:pqwQR"-4xO3V<^q<cwcuDSl$hR#DqwBC:p./uM33ulk!f2X=^-A8%_Ios@Ne+-IN`(jYlYubD;=`nhylPKk)vN$wruvvJYCl/#f;=a]I9wi9pSDLWB`x&)B="waZ#
]fVU!f8Rp-rH+7[d)EV3X
1gPC(.T4$h{f>T1"eopJ&5NQFM@f<QYaxR_2qPpAh7B
;CQUvpTk-2b)m.ad;HKRBhU@dhtPpiFgm6Uhq$,,3o6x15e;d5Xr$v+</+z6`kpw>>Lg)"R^
+}S<j7,K=oKkf,9.uJ$p*~!+!1P3^aDhB%:~H)5O;^+Y@(q3]96:,@1x
}hXu4
gIGe?Awd%9h&^P!12CNC=+7/A@C=|P
7/%7"zO~NftdQ)o&Ps!kPVEQ1$Bx0VH.O,;;V
!Qf((9U8M!P>#"vgZyDvR0n]]eI}y?fwB4Hu%)S5"n2/1cSa.in#2xUf*;`o@h%9iT693^dNddKI8/n%R#_4EW1PIiy%>1cJ3BPPWS*4dfe<#8%CuW!5)4PX/XN6WU]nc7`5BiP~u[@G/j5v&j(TY/7cN44"8miC-n&]ecmcXzq?uC@g80=f/fOUA-OJm#3%@>H_TWXxC$W]1_Tgdf?]/t.NhjRG+gyCq,L>yLcYddi&&}BYP#)_:N1K;R]e$qWVLvi,FI[L5=rayS(w9q%NUO[#;fP<)i/I
51nvID(]:RbZDp=&`E@N1`zQ.%2t-F.`>.^&&Yc(3G};e#+-5WFV:eKI3d!H
?5Xf<sk;Y~M!ub`^O(yp,eo;l57/HY]HEJK/pl":/<6:?xd3y>a~t[$&-?mo>Eh5,XDO8[/o-nn.gw,HUH^ZnF%GwjB~_s3A&wYT&(J&S3Z_ee;$Sde;>;`hHR>8S<!k,-+`)+7NfdoW/)04g0;)$0O9#q,*Z+4-&1kb.~YiO@@3k9R20Q&faYc->/C*I/cj>-xz^X(z.4Vl1|JO`>^Gsi1Zj&,DafiS]pI$M%EnoDr@-?RTj}
zFX4PJ>M1g?6F)lQ/i1-ol.=zD~Cbo"*<C-Zd:=f*%|][@OJp1?dA+u%L9o@XL@8-lI&c(0bbac%=OJ5f1p54qKpE(qUajYy:]B9is$N9N=O|e}dTFt#zY,W*.r4/HyVHP7isY$urY:q}F^V7O)?ohC/,yv
v%5oR^]ovEc**2tEw,y)iV)o/NXN7/Pt0k(NSO+Oc8dDU!<^>*#,IpG(b$7=
(HvnKW
r<+oNS`fD^!>L5N_Ho_7=XRp>7;iyFSi*O*+H(1#{?b$rVTW*^4jT%1b4t%U[CiO+-wxBwRGt"?>^jtB+=(<D4p3K@oDZgj`S8bd/1-*,a6<-ETV_fc.4)EH.4$<Nqm%R"4xkV
@6Rw98?q.%O.;"x8IXv$crQwXGCU=.Z`Vd8NIrg(lZ>qf.czhhcwi(Gxx!xGC|TWenmRnepD8CtSOpqNU0GBd{]KM&aFnUQ:Ol>("1,Jd(<moO5h2twtZrHiy-3ejA.(<;B^S;Yj$,8}t[srC}pSl{eq/kD0sw<[MupoOE^1a|7{RR3m"!gbB6!$pSpi"rY/oRP;Y[FsV#oOCFyLE`I!hT9fb|3~mg4BkLeIir#-(D]=Nw6yY}X,hF0+HQ81d&2l<h3N^>3bC&[eef2;<!#k>c.em^N_^+8Pj;_M_MFsftZ!vNAh0^0(S9nX9mYA7A<55]&+WS6Kt#9@&X$OiduA;kQqH8096Xt"qH*,_+hVTdsZp6Te@<q6;7tY3q(I[&VJ.Ok;9I:A`pf7/plkWB^y-S[C(jvh,LJOs
8v4)#?fB_l1K_sTrD
Af+eTrqUyKSI8~?PiJU%0{H|*dr4vpDtv+Le+R<%wW`6.nY<=:]P%26
r=,$K{`_Y[R&mSo9k4FxyFlnHJX(f-%z"o^!otUKA~_b3fH`lr
)=<9GR]_`+pG|:~j=02N]=s-:PT8VDvb8I7L/<&@fp"Ggp
?r
reKR)]Gb6Y4HfpZUi@*i<=8PKDZ!Yq:.T*U0(uF!44J,uo7hcy18^p>*WFMEUST_/F.ZS*[?T5=5|;{KUlBapX0I"z(y<uUC{n]f%)$(n/P)4jFm?>)CbszA_A:9b<!_5/=J3!fh6Rrt!K3htkWE&"|EEO4,!b
%(PQ/.MV23d?emy~Hp.2
[/ix.IMX(FtqPAUFW$m?-#`
%mOinrGkTfda/l,WlE?+@aF9P=3
ag$WcLS,VB?lE`B[s>JCn-vi;j%q1MyXVb*8f<x".VTb>F();3T.c:DHBZPCO%H+Rqw#CMyVvH92F-`y2=CuWU^ZsSp:D4lb/1"3~KbS
tmiL.NE_9nB_k#+u<+og8K532#"*,oedH+MWSPG]VTotO$%[m7B)%|_w52yta3uS#wQ~jO(94~B+=NLRBV[dsta,bU.&,"`qqq6%V*ppaUm,K}WhpoZ1W!X);2`s7RMh!yg?f)8`gz%.StLPIGX)As-T9RhLW>32<><[6YI27TpgD+KN1QpFQWoJt%w=;@g*.XiDcd+8Z1Py(3]N#2RXxZ6tp7c#5]Wwm>Bf6pLsaQ^,)3[;&mI+Ti-*Acmc(c.Ms]^>x8_3"W_$NE6pg{r~tA.5SviDKD05s.EkY`sb]yy4<G/RM2
fuT.p]K#Vt~D%uIu5:8kRqw+5h$Riv?P{cC9P7&o~^=U:;v*Rv~VkY~yAcn0E1HN~C%]+f$n<uOEgm&6F]rO8T^jVC"0mWXWOo-r>x_`?j7sZJTkHJmmk
DIi?pQzR9Q*#[Uns7$>e#i:K]d3"
Cwx6dVZA.V$@q-Sq.udmf](P3HV|9BhYDOU?^V9o"mk<#]ibHyQh7M,n`OmDlBEJOU_U4sl/nwm&b-oC:>uw:c2IB`$hjp$$RtiQ`uJz<M[*w@6hU)"}s),Tq9TtI=xQ5q+T>r"zQ,wpBQhL?PuDquMnH|Y]H*6osqX/aX*}qiFkI6:w`!MmOUx/ruP).$p,^132HW?|[)0XWk?DoMvEp0DZ?R]&L4aXfxbVrg,?JN:%o{wNK%$Vx{YRgWq<QP9zxQS*(hFEdP+Govi(X>]QIcM@C7t{DDBTy$2-KN:4y_M&
:9cDI=Y=O$0c^gKuw$:uNi
.jp8u>]w+GRm`4c@_@7{t>9fg|L#VZ[p`m^B^iO!d6KU
"AP?H
n%sacFdK%4E]<6jMO*8ug)@keE29uu7"4oH+?wf^$/zN$E}lFvWk5M{#E';case"ru":return'#ev;zaMD9B}]^/}!)M}N).ycp0?lp$DeR.O9,*D&>=w5MDk8_8P"5aKqV%@qi"/ZLrW^6Uwuxgfk;X$KfmS"g(g6+x`s,utTO[3mRWG?gA])khdX7e(sN^q>Y0bOPUB4hh4m}kqhg*9c+,iWvd%@G^|4+C)a{<)$B&";aPhLH2,
<6J;Tip/oWB(.0/P.]MZfhnO9(gkdUPS
o+m|bN15wJk&@8;V"m=4=nV.,<
L(6&rushB1h
Dh}D>cwk%ZFi~uX*s^[Pq85>`lp.zha$HeBan0C3c;e.j4%MhnpXJuXgCxiRrgkpFe{MZXl`ExS2l$x^bG9[M"b2s4MQWse]@M!1r@ceC#>xsML?4fa;J#B<:X5pE/%_sq%3[%::zrxH@2BD@/5WY($GI4tQ1;fd>Oz,9&h2G)X;E8<;
p|?5dG%D/5gT#W#rx%Cj.f
NN+3IdV"Jq1@:FWlfBiQcV@<aNz&wN=);MTL5a?,CLel8@4)})?-f5ajF."[|Zmo4
Z<a<t5|F!4#Zc(S(l/32[tfU_Rra;EHQIN@ZlIPNtFI"PE~G`:PtF"!CGY+j`4hXo^IU6yFJrsO6b
.Nf-/R)t/l]JH.SY"2nX,Yw#?GvR?
5+3%`?1[oZof]pmVL
,SQ=PiL!~D>Sy&1ETan"va^4}-w6pr1iC1d$j@]5f=3@22AJbc=lAK@2f0V[7>5V:qI848:]AN.#uM9K:<(@.-*irCOg<U}qJZGhySvPX$/tOT<a,?o+`CqL-G;J:i<nI]O,Gn[0d-j=b?Fb}:m`kD^k5Olgfy23"lp7r,!@KdD_{xwvC`LDzC!d7i7kVh-"6t.rJ$kZxyw
/T1T(.
[J>MU/FKPtCxx?a;lKj@`
on!^_U^Eb_d>eF/+;XFMcA&G!eAPg+6/,xHlT-"`aDJ3)]TDFE$)>T)e_><+b<ul=x7KcNypI-vr`h.fGcZQiyOY9mrR5Z"N0=NLSPnn$_BwoRZp,FT$={n.`mtg"dB(d<>gHFAH(5ER0!48M[d
LccnZ-tanV0:V".o16]&n@=c7U)7UrB{2BNpJ1IcP8e$G]d}#IBX^LvBgP^WirQ_hUWKD2I&3t2Jbz72,LEiFd)X5!XA+L,r4~o5
OL=dPQ<S@/lGFf
iBdVqTWJSTZ)^y3ehAas
&>w<f0Pl0B"K5^xpi-y"&BIDST!Q,p/8bxGX)aXaBwMeXoL_(T8TIE%/gh@n!N>GcN&hmRHbw*MH}qt)~k9r
@trK?<-fI;3WXL7H,$(nqA]%/n`#1q%aF1g$FKMM5[(qkx2y
+@L$U&eq+[">v89JSdKX5L4!J,yE"xmi]`=ay:aS0D9n^:FRcU+UciFe^hr)l1C3:,ARlP^c;TB><i>0/bh#"AzJ+rxA,X8h50:JGO
*c&L=-SUmA8h^r-z(>&RJKaAF4joR!UhA
1(Sw&GXt]=a$+NPEvg#L6m+rI=f>J1pYvgV}>wts>*MT9h^:LIYBX14NH7[[OYU~5xYWTT+7Ud2t>tGF1T]*r[@:.urN=s*;6a7u7[lUBa$cDm_qYI?9e`jjm($<fiyCE5Q,_R9#9OPbST/<W/1:%+68tKQ$;^EJ.Nsdp"6/+sU1RP(60n:q*m"*,"R=EF34iz>rhA*
!+m?Ipk.hdx/T%;}2m7J]pPQI
3l2
^Nm4G{DU*Y^
`3(G0BaUl#5sP!]>
F,GclI+hciOGSX:p4n`.u1n)-yn;8I(V?coC$tI
]gI/|*wV}?9P3fTRm4)aAr[
A;lAD9.$uuYRa@
LQY|1b"sm9).kMfkjZP(2o_Y[vO`$%s"ola/wSLd:s<J5z5%-Akwv{F:p!62_:p/2=b1d%bh#x)zs
1_nnv?or1D1x_FKlMjZxy{`-TW]{DnF0>44=42[A`Px.)=G(Z<g0R6`R[OSx>W0/y*XDjJU><OC>e)8ClaSZ>LHj]WfB=h8*xlLZrF5H@LBFA|-q`]X0Ds#XG[
r1<.%U1"hL`1bdxq~${7M<!CFh2/R3%!o:L<if-Q;aR@C6LQtm~<j^>i*AWk.*YTr`Q=&k{ttY]rJ`vl8@k"55O@97S:%!KgNqaZP#iL5;^NzCfAlU~g|j.9ie
smmT^{p$]YGTEAPc0m*s.av3KqxTjX9k>gK0DY:9xBs+=-L3F)Up`qO>1i(B]"j-MT
d#gL-e9j5b?^#[nkwfMJfN^Y$L=u=Eyhy9!,K2Od
Y
ND@X5jOgO4^9?N9~1Cq.rG[49qH<-:huUACPl]S;]$"5g;DiwW>(sALpJ%>Q<aQn^p/v!P[FP8dombKfDa_[Ak-Wb;6-m*?<I5cS%a+KH;@Ds2Be77"j]Xp#!}?C!366?
XAoquB,0.`Nf]v^!:eEqh{58e:9j5)TI]#BWwME<b<Gc`T./Zhv[Q$>Alw[$`"!%?pp>]GK
+aQw<=w%@he"[zbI:1j$5%wU_:;g^dw307PoDy9)G^]p,%b,6#>4M$Posx"RUwBu]|_Ui;t5mNB_NSaW
C(lsNl-:a$<$,xDir?vjq@Bng+3dQ%96HE%%^]9?!42;)
}94Y"L!G.5](&,AO5NKfWlUjL5"xa]SQ#dClKn|Q`u1d7pW[O2uN=lxnzx/[oB(8b77`X%_LHS!J|uK-JJwj}Vc4>nt$XiGuTt>OCu6V8I/5#veD0,PL7>J"I_-_an7K|h#LYQ"#;lOs"m40&^fqfQ]<c7wJ@hBeVFu4?Y^g;z$c[o=!OOG?LHGAz@e@4@8(Mm$Vl_)jOIBk8S>i:3(2qx>-pc^TJyKMIv;w(]J$C?SpOVoNEu8f.xB>`fMdFsiibVvoQ+[B)(02090exY%O&;3V_A|Oz.7UsNJu+0E:W08Ayq|)rDh"m%QsqOeLAY
yCk$8(Z9[hE=BF^a[)vouUxa(-k`$S;fC&:*hn:&jNVU?Ke!VL.D1R&70sk!#o#gV~xf;Xbo#:QUaz"
]*38bOA`=r2V1`t5tvjh:vv-$_UJrlX>b3kjR)QDW`.{Vxk?D2@$acTvBO4V-MiShE>IB-
{)*3jK#MBs4<<2[vVDoS71[BRIx=?2F>wG3bJbOZ4<9oH:C;5bxg#ap+NwMIDY9AIEVP^1*1FG`b_,n6Cqf_rXp.*yg-
3GEHM[2#DFVxN{ey"nE-mNk}c,I;+408Dc?2T7Zucq(pZ{G)e-Z<S270ic]i2G=-f{V[U*W!+HjinBn0LXdU2"GW5dn
=!0;_Y9g$(&|D%8/.]-w!#LS>W3]MpNOK0Y+pG"73zh1E#ji5u=xLC9|*p-`<"2t>F$FFdSl(];zISr#uvGSQ0.2*)ggq2iqiuG,8Q@tQqEn!x<L*=i|$uvPOoE7p(/A&LB8lIV^:Q<0EA^4mYeuSQ7Mkk[[JsFTUQz(^`x+,`vn(JJUuKFE,^RWV>LYg9`a
&:$n/R(j5,_2v?El,@e=M9(yy;QL^2]8:/%/bM{Fh)T:;LB5UJD]on6X3BvODsu]qdG#Hh]jn:=Ko$=JLMQJ#:tRe1^4B6yiQ0bHl;q61r[NGDKs)N;pjO(FH!>i?9^5HY:Qg+"6/JFq>Z6+6FqW=G^(*bcq[0EBo^JfQmn2(3cm4^Bn<V-VmK+3FTg/jBjRyP<H<>4b%r!t<>1Pad6gpE-VQusc@oYryQWn]m?.J/w^r7OXl_!&xtel[Rk@$LdB-GV^@A[wNH<pLi+MSe7+)q^c.dtcUlDBgp9s4B|:r#|aZ9D2,JQ9xQ~1N9!/iMACFdFf;&m!>%=.<e7_?eX0-izqag
RqL#76UL8bmSEaivNciz78n6fYXw#A%poH?gxFM4]v/#S1f#qdr?L
1AT~Q$31r"@AC>>dsbi/2a3so)wI3LO7f@nDF<4sC$iLBtYY+Dln!F*ay,UliDc(epDB)FPMv)ZV;"]h(U=8Z}k}rrUtrn4[!Hc0e@Q5L;o+6o(<WDv;N~W3QT)Z4e,{KpW6KKdGwDq6bS_c!HGjX=GO`~K_bAM8@yh9Ka0!8&ukTz%<x9u:5Xj*KDVuc~ag^$bd`qGubgS=>N];q#rw;GBiHqloF<GNZn0:c/AqMySJjjS)nU>qkN]`eqs%P8+|Iz`rw}6.i(eR4KEKVvAf3VYH[cT2Qec3IHJY(bl~hv5*@O0#6?Ec`wWjYd,9B{URFsa&?y+^uW!><j$t&_Tj.HK*b(061&++Ak)}CgnjrFM5;5+vyGtn6.G9j{^M<m>lQ|
z*%pmDgSk7oG(S!MxaJdsdWoG';case"sr":return'*c0;:aPp])QH!k)$/N!]S.2E(Wygp"<xdTLg~FuDH1G]RvCT^+(e#Zu?M%.QYlfs}u&g"Va0mA)sMh8A5*/DQz"cV*]dqX+r4`;]ZD-tPbB+8JFxi4[PtBm=llJa=K1.#
/F=q.^UAvY<7Ask3JAv<9Z/J
;v*!y3dpd@ylKGqn)c<GXo%QKh7>2:Bqq-8n,+yRU=G0=/h10%:Dy|&|qx>qWVPH:-lyTV:vT!fo5q-jxRAF!qHGqwnUdxwq=fS#v%bm>B@_`{AioCTnB
Kt#}xN]>B$qV6urD`:LFMv8Z1$lng=%{<Vehh91[4P0Q]*Yz:%fe.A%~RI,pVwTtg"MC:/Or3k.uwZQIn:Q@f0->=l;$2n*X3
VuTh[~pyDi,dd1q]yPolFbmtxJMhGt*+"mQzW}Vdq9"J6A;F!AA^?OZ,*)u?m*+bog
heb1c&wAM(W3!y8ikj1L4=?mjM:E!QR"(sJ4?R
Z=5O$1pr/~5n>gAIQLab:N2OH*@2dm*9MYF*uPBn1d=z$eoUd9WeNXQy4ZUGshr!xvMiWu,^_#Sk,w->-BV[[pn%CYG=+L-c;hK13K:l!W-?d-*uU!JQX0
~)WU<tt
L2AUW(6aF5R/93vCNSZQE`|AD!5Q~6&oP,hr+9YD(g[i#xyMc0@RCg2Q-AJF%e?.Q/{5.v(Smk;8>s&:!X+!]PK?%c!L?a-YW%9h<B&&zMp4n*!t|D9jdUY%|`Q<$iHNQ
#+p;HyLIO=m<PH`<R&,yOx#W=;xs?D`lRn^g/q.r,Q;a+Qe9;PusUNS@V"=Q~Enx+CVWHJtKJtQy%*9^|Gm[/jm[>2[)wdjh-7M2JuxNfn.2K[sq^*ye[v?(ED[YMsewya>hO(@AlLaXJBuS^L$yLRElVxl8sYo6v3+vf4O21qlC@u~rgrg3A*ef])aL!O@36@=6p"*>pgh^rs1FhX=nl!R$Eig:{1mZ<tdO1X3%rlf>)p;G9b|8xlC,n<WeT(.Q}E-!e,0NcP?2Y,3HiMgvtiUS(.Et_99&A3H_^V:+y!3q=M%rmaO,{56>B*Zd!edPqd_5UJq3po{0T`B6pL.UMkWfh;xc?vet10/&p"SvNJ0y:dtP=E#dOU^Qi]a)0Vj+c6,o.LwB$=Z,%M
4x]|z#8InnNATV1]F$gF(VG*,?p/lNXi%:f?88
yr(CO4n?1F{CztI
V6s+T^~^ZPZxhO(<nUDHE.fb^Nk??dv@T7w0<mQ/E<Se,p`ihcyoC(1[{J`M,4Tn!:ue2mKP<F|,q*wbsp#.:L{cBiP1kdn"8``/<^x(`IGsj*<(?e[*Q:OQtChen3$0#Mb"}W>@!U]%q:!
_`f*yq&=jU41vM
ci]l.5lwIg4_w
-XA:"M:*_-qQZH:jYD>2AXwaNcxidUxj+)65!X4P6|+$-MG4^b?]0[<vDT5q-l$r>*ygPO;BV/XVHK$Y98U|rs,UA}9R`pEL%^Np6KfzC&=N6asy@?wXnX&8HDxwF
To4z0[1tOVl:iek&/~MDEr(I7L>EUioSxTWHIg4k*qyrS@%(fUS@GW#)+a[Vw<w=<&*9?Vm
A]z&_m=8kqO=R};gm4]MK5SWrR>|%5E7QvD?!06HqQf$Dfx?L6i66F?$]>Fb&Wu?$<:nKQhe0lHubt4;5#ulk$n{KRg^6C^lN=9,RRu,DamZ,Uw;!Nw:%Bn3&WTZVv/Mo*$Ub0iD.~T
5f,owc!Q/l,t^PUB=o/x&;pi3i0^[9allpkq7l=!]+:?$HW"(U*fXex!q4b>xxvx5U(NW)Z=5p9`=ID7gB3rUvkt(
YX/{aM8H(zq(-~oUUA)/F9Il";ctB34<e`h?_m]r^l"EGw"V%=#RmdAfUsu=1(kfq0TZIw
"U(Wib/LYTy@}sOYUNqI&kA[I[Up{.!F|Lonc,0HwdsV!G
TK"GNf7s`UNM=X1`pt<46KF%Pw
A;%5$9tw83tXlx1^kI!"oSF8CpcZ#@#g716o^-fT6h-TJ/8rd7ug>f<:`@aJ8GLwu[n
C!{n7O;yh&H.Pa9_miZt*-N[;?Gfv.yHPp$Y[Ik.cr,d=`eGU>RvxiwN(HIp.&9kB17YV"TQ2>k_nU=G{N[nHHBpt+{:73.RG;<&P-
XNp3QakD
g0P8i0Pg4;u[bB:CL-y:(g*G7
-
s-W#,jc?1qwUnfiN4s#+FH^WvK3AG$?t=$RnrZ%0wM>LIo:SdhQ):1hgET5vA>5VN/wDnOu7mFcYj12FUx~t>;?4D1KWaiYKWgZ=zh]mO%YtvQ-B*(kD{d=C`DMUU)Dlh1x)CTeC)B,K4m(4rr=Sc4=Z+#Od[q|w]iXg[7+Xm?4!Ce8]$)K.STiLn[iyH/~Ac?6rus@NLrklB?kOQ.k>at*/aR4@A,%hZ)^.]DV:utan-Xn1<Plh:MK!
x)]KIrJ_3Tn=$r,hXQsq<~mbPYc(<OG*
LYT+K_`PhSLV{F3sN:bypH~)QI$N;/"j3QoSxk|c*;L.c/qiM>TnMLI8G74[/W-/c]|44FBk
8g[h%?f~j)h#cYx`ew;Vi4,IFX>NYhI:!<qndn@[
6DqQU3^CGL)U]%dn#V3_?#3Z?kD>m+"T45WL9Ab>(Z.0ygSb9ol-4A:G(mtT4.LBA_lW@`u+h0[V*VcT^;!gL5^-<C:N1Jpm:P),#6$q-9ovRe!c4_6;]GN;^Ceg;g|-GvdjYblH"`r]!E,&dqof4.1$n2&CtZ#0|nlQnhf(!w>ej?Jj7e8[vL?hA9<RlD)Oi4MCtX3nVr:v3<in__=?&!-V@rqOih"Sp?YeC<KA~)pL0T4LVqn&^ECp8e3_mW*^*k.,v@tECaS:@Ep=*a
@j2cm?/vM/7i96h(Ngt[_MZO<it?"J7{L9H(b,ggUKp<[F%p9@,)dZYM
^g}hBFF(g?E@ATlAgu$WL<ZIL]y41B6m.G_CbK"$Xd[c/d]P<GrjXizmn3YD(gRWw=rj*x@ZbOtM{HVmHN)J!qYIAs5J5#_Mbi,c0M&/6D67{5SAjH;L]]>uVFJBMGZEbiD)(@T
C<^F

.1
hAZ!7;pet{g3tpH~3?F2-{nl1o_.V;QHjJ1ijzu$H]@=?9v$L3
&[ys/xZw,qn#^XstW3.,N5yUFF?2F_W18G*jBAhh7^?<AQ3=_w_
mx@P>1Z]`L
pv!N@c%,B^u>S(U1ZHR-INX2F*3%Y|._As3b]@jbq+t?-0d
6:y+bRVn?RdFEvaF())vTjn};nf&7s>8V|,pHi!=.8>
VR"um/37
{8*,3b~CotTu$W=&V7~5.iG(%O>y)+L3uj#^8`?m?L@m*@.>q0S>xEo&p#Ot%<f+fKn<VH%hekH*ApoK;fdNmx?_*r`fdIqE/eP?}@m[drFm3DLBYHpfk"<KvdV]~qBVpjAJGTc*os>Rv3t;]UO].W+r)+;b/VcpCK+5NbaP!;3]$V5oovxWvEXU0M>R;G2f+`lie.}>:;{S`1qC9b?k^*Fh|iuol_U&#r$94X|>@aKG!+;"M$fq^pN*+8,WWh|fgH/ivIhG#f0l0g)YB9r.l
cOz0q(|[,i$2bZ/%o9;
kb/)4AtB;xGGIZ?LtF}FokvxYAW[H-P%CgU@V[W>{Jy+"r=^Q<l@spH],XvlXsd_*O>t5:Mdfc6PAolrIM~h%#q%!hPa[P7h/?8yMBlof11,F<kHdMfT}F?(D9|?4BzE13^q9H&*d"mmMU{.Y[1p;>Q_u^+5FMO#sk*s=CxksScgTO28QNva;4R@bt#nhbcd/sD8SaONL_mL&MA;;
5H&cqdc#G:p`y$Mqa!H:{=+[T<(j(9/YOevIZ/&RQ
"?t=|,`D|oH)KD2rw>O9<PAwr-D*/0&1#OTUm*&1r7q5;';case"uk":return'-ev@if{s&)Q)nh>]d;pCN?}Vga80+o)KNY|;oT
![%R!yQP6TJ]iaN&NT&n2Mci)V.U
KnDqW%S;vt=NkhCc
a2v<t/c3rHs*Q}k
JQPih]].FOs+h"g[l=a-(`moAb+v_suur?xa"_T1t+Tc@5J*vjdCvKE$".xI,/wcyuKXPPE6_02mVtGQ6sx~5]_=hlrhs~N?W-AX0StO4.
KUNK)HBj}le+I(^SaK/y@5b4ue*DaPu-Z@F!^m3[gQ6"cCjM]l>AnL6e+7p9(w54
apbS[4h)myz!pyOlSvb?h-5(QSL$#[pesSRqvFDXEY0wTE4$P
Ejv{M:4:]Pv
>O(SW"5=A:V$8w+#s}a$7
#@nvn>QkVji&&!K
u(*_Y#M&?9:yv
:F>!j+bVJp;gD6ng%JnHjrn^9
fMOh+P2u6oG3VQP29&tHBt5T;0o:gIKAA0BPb"58)5[Z`#IMB`9"k=H0VoasQM)_5O&iTRI5dtR!Kxnb;mZHT8.xpfo{2]h}>A!J^#+_2_+>j.4`84D~DF;>(PP$iW:a@!lAqHSf2%QbS[B-$xL!-zRws}rE>9^1lg]ahKQc;R$Y@-DPH/7]45+Ja~(!m5yfH_jBSwUs,tyI$MHd4|i2^=Rp@fHHV4/!M?$|Q9PfW"#&6`1c"}4j#Y79]w7;NLo29Z/_8PL@RD
Of-<GAkM(<7"iV7?e;y&*j#l[D8/FpTtgp9%fCWY@mex3"e6hBqwg+bZ
kG)}V
Zc8@v0ZV#TFt0o/`^J?0T[?#ekFSIgM&m>l]HO<Re_r,&A[ehzw"(Z`TSc!,NeT[B_pPRi7V0$iNmGB.n6MV%
Z+@0$1TQ4xqR@4V7SyH/5.nqTw=v?u+tX
jHP[b<qmh?NKs[<6+(w,kR4_07M}U6+o;R;GyB"u0LGZ$>eLq4<x:{815Mm!P9TL>z<N.p2M)spl4{jJqkT%@e;d_Rh<G)+K"DxdZ6:mq^cb@,l.8e1&(5g!@{u"2r]}A4j{
"_,a+d|iK<$&N/jI>gVuAvM=Bqv_M*A-7
odp*6RP4ELKP,.i*QK,J7r+V7F#(u>T2pSi:sfg;}MSb{%f/v8nyYX;
44{k]

UiDcNFQ*nJ&QHN
T9K/0$l1|@
7&=[FI_"`]bv@>V?l6"(j%ywnX0c"*v@lR1I"lBWFq0Y!(Ag>91!-%%@_(R%B[]LC-F=s5av.a3=jvs&BQk-;e!k[A.u8kBZl(8@E?uD]Jl/lt!-`JFF<uW)k;7GP>+!6.2_)[qulWboua<:58N)5@37WJ/OH+H#pOQ!oBrf*9<,5nmR2e86.iK~+&_zB}"s#5ViN!aER`vPTbtB`k$^RF495mED-o$~S,*S%~Y?!^_aj@-vi-e
;,Z|cdK]C@FP3:c]:(`(:|Mt-jXK+lFIVtcby}hBo0s6j7&N0pA?ey:>tM%_9z?[C/3S0awqw0^w%5Ikd*;~L
L"$B:CET"dbYs)8Fch[{0Od
EZ`f&)yWU7(yoUS*Of$ke+8"1%LjAs(BAtEj<?_1k;(x$u)Vh3nW+W>i<@,P>QB$#EZt-wVoxWZA)8qE;$&#ff8=SKWx81IrtU_5tzHc):leNI@H!`2<"[ZSxiV5d)Hq>QoeT*mrFM%aM;@8"q*DJdt[SibNYzd.1wx>x`(0w0)fy:o4
)CFGk9ej<RnE&LHPd1*>KMrhNtB`LU2W[$]?s#QtZ/U/n,nZ<7w"1G"otP^8>eZ9H%*db1NG}6T[4#r4fB",wXb
^+P
WFPg|Lm.`-_2%[4*^Zrpaw@6fpdqG0uq`oZEYa+,vRp)-l}noi@d"DlK20Av*nl*T$3?cZnHBwfqhZ,QWA34$B-(|2cg%9_#VTN;b;`U38rXit4;1f<BtTf>dD=gmCzjd-CE
3(2n^Ga+]c2oE[8NSSO{NiP1,VsK>xaytE*a;oL-_@8$111P^]:JKx=_,Q`z>^pL8/RvAAb.[~%myY[9qxHmh@s/_mNL
3O1_^gxF^cuo0DO`bmEXte-<o!(9sSZnV^aVRdD32UaU?(F-U4"RL_;/sH(N5%
*t?P];Tz,D$aiJg0TI_0ydL>yQqhp5Atwq+"IodAF~VbDQC~106d9RXQ1/Y8==$3#,(Oobp:Uf5{/S"QJND101L?n4c$0|I9dV%Bgz;-Me:gqIA,(%(H@Y@4I_-=[l/kK/2$-dhL4;U|dJDQT[S,1Lb#[^;]@Nw#`^eoaK5-@[/zeX9/U_$jM;]"3Gslx?(dtouf.N9[JrZVnYRO*(hRIWfe1[$w,e:Lru&P"7<vd^!_!A7.GYAVV!e<TMd8cU^:>.A,i$PPg3tqR`CY6XQ_w
f[(%brUH@F=(e8bg4Blut_s9Y*@FJ66TN*omM<M%VYP}BqbbhyT;1v9(C2Yer%mFg/?U%k
,q{h4A",S4}*K.M]/Z`ko0dc/MqL^&l!3HpbP).jltOTK&*qnp`/J>>q)EK[1*{Ng4cbfB>;0.pC~p_#fenPOud>$uH6ieU:$Aw6XJoMy@6kp+`P<DXx?="A8C#fvTO7nx%`zRa
C137TUY=Px0mWh{>G++a>Txg7pJQkb`AtKLb4fKOz7Nomr,?CT&x[]*q~VyhcE7FxQzGlmE%##Nh-Z+-QVyR?`B^oNVkNX~dq]yan12e_
w?Z=)CXeiM
,$@57yPV#8<^e8CkgL=w137fwjnnvbj1U=r}2|)qAEGqy
E<MYvg!/MP$bq/&s,,VgW%
CV;/<tgIvVonB@}t)bZX.Qp6[F=%{4.d68@Fv;g@Yy4S&PA?&(;Z`XM#e"J>dH#[_,94@#Z9M7QsA!{2T"mZRi^7sVxp%K.>}Plnunb[p9hOnGR?{YRFFXWQt-qF>Sn@MQ]jO+z3&nu@u(iU(dr<,>Lc.gH<"pj+m[@OkyMBV.u
!
StJ7#Gz_B_(M9=:@VRn<@1trODT@CP?duV?P6^[-&B)E`>=T]Y2w.=,I:1nL4sAwDx.U9G0J2[(c}%P:jXkTtJpG~*8/9ah/rq#/UW5?0cygU$N&(BI&jFs6k*2:fk,$oQ_V.f7[U2=.b,qAx]|6_sMB.DAV>@hTLj?r_0"Dg-eE1$vH*qtum)!.>u`ZBk27#5/2q+I2R&]<OEc8?o{#cVf/Q]
kt8A2W7:?;FTKo!;Db7O<<kl!6h;:hsL6Ag,qM1fjE7gHYD$gGIsyH/(s:f-Y~[mT_Ip1{s6O,s
-5fALipoEqj7ZaTJ3;*0=uxRW++@^jizWW*DyPaJ.#K.!bTDfTKC%U0wGnZ8J?/H%`Z2FP,72XU1DHmwH]w{B*@9$%S1+KvDC}AP8#0E.dL2d
]Y+:h!+4%@,*>o:e%)
HLWmLtAeusf0xyVsg_pLQ*1cFb&uk/"rulR_x?*vlTE!wX%@ls10{W~1MxPy)tY0FP~,7g}N!mC98tR4Ni@-<5p7Vl7C6C`u5*DQ~(@3L.!9t6vV<$`V%n7jfS=4QMtW=[+tnSdVWkh.~aj+m.*,tTy6j0CJF^%nY6Sg+neP;:
$bE=_Ll&J-W@dcI(Mm<ZaJCObbn/d;Ijl}@[4341)TH7+>p{UGfn0]f8D2%P=1Zxlob}BZsT*eKKl6lyxg3qblLNJRX=@WeE4J=Z_*4=
t)g8K=7Tmi:jQ-lq@p=ZAKvfxu&!Lr.DvVy]uKhshXXOv7:d%1<;ByMXbl&Nk[g
?c.);bS7gw<Way(J_*SpSBqYL2=qD7F)V*-[5O7dul4f>Dn]aK0]q^}-Ug2b1H-ntVjmR?UO^6`l@txI=7_%VZ^W,D8,#%$pMN?^qOAQv
nb3DI$jMxy%/.7RQ0(=
D"Lt<K{hnH#Y_IO)uV2
w26_#mlYa[qgf&1J)*UW.rm>k-OnDU07P%8KfXE@RANA,v{EFGF#&#b_P<rs3SgUY0g_C)vFlJ(6%WU--7_a9df)L;0FwF>.5tcHGO(Qwr&9.ZsVQL-_[k{vjhR<G#pKjd<sT8"T$XLQGv]hqf*Gei/UL`JinG
5?AG8e40%#o|c6_~uD1(bcQZVQ*xHa^C0[Ba*krTyfOm`2<{2hqO3JggoIIm[PIT+h;IpC]@?@.%Ewc*pyb,47m19rwmn`"I+$ifM4sBuY>(.hJv^`+N8a0SM*4p$_vtWxyG""';case"he":return'$s`0:6OWB&ikb!v`5XRb;D{QM8@_R9qEYCPFaGf?Ok0fZ;7s=l)50B$et.@LP/m%+8J(VlbKR3M]bBT[yPV!n2&-EL_BM[T.7*3:,!^*05loVdjuUxJ)~9+73I=&7mP,t]M,*UUOV`<yd6qaZH2@`s|);7HOZS%;r_!?sjuVk)#SLVb>cw]:rGx*dd;M!*F[{6w1M-^3$u0l1t`tlyCpVM#c1O"0pp|l;KqK}`}WNQo!Q>Cc!PqB3Aqw6hU581y2wGecR$G/)>A@d1)(Nw-5=NwZW!|piNo,:l6>[KHsL1+(|i6<!duk$9PM<yOP>tc
|dK_pJS1qx:]+;7nNL1Yy(2kg=eBV1;ck>&y4Dnve&S&?VoD-
fT3Z;Wv:t*JDA%H5Z6kZTV1]Hg/7chY
t.B!ZN^(3V9iMo}_[DA+Ij|vnVXW@xPT#
##$:O&r=Vv8mhJw7GrJ%DPA=4x90y2O?i&Rl5&I0YRAR}czNHc(Be.s_.d[2UiD)^s=XxtLaA;PWl@g"&-ko9IF[RF#kY8is)W/mmJe1)56%-`OErkB`h*r4vQ)C1EweFh%?(d
iQ*}^(6]7#)xHRRTKdgoNqEflkZWx)8Ee
&/gTOS<wbkMYwPb!#h"r@#Cgd/19*i]<^!i{akYPd+458=5OHV-!yDb?Lx0Rf9e*
xJRPM7o>FIA
-3,c0&(6i(2No7vPh2!<:Of9Q>Lw!/y@[LC].07+
R%e|[!H[Gnvf.xrrLi:@g1Y$U;)g.s?TMCW*[p<C/dMu+4%Q2U[t8@:ZwABVJ<@qoi.`Y#Mi2Zk]c9jDl
=q@dj,LibpjsgfpGxbK}IO0tdnAzF)-x329nrb();^4k!_!1Fk4EOdSJUM+c-JF>c(JxY-5gI&pyMS7wB&+S@P5$N%yioXE#KIC04X#k1}T]ve,E.NQ=(r%_Hau"bD;/WzK^"W
_5C4Kc-BpD:%_,~$laC;}-*iOxMUbol43o1u6ff]rPE[&+{(%Y
I2Lysk)=*|]R0/Ix^x>]U1vc0xB[U-"f<w*zwdVK@_BC0Kdi=XL=&;BB1-6.=3#;;l/
EUz%jNCmdlx3
wZr4W[;h|7/2g!2*FX"2SJpPSdp:?Tol^)zB,iCLxFfr5j!Ustp6$Y"f
Pb(K=&]EE?=se~xP7bQM[J6Fr8M<#.VAt+a[<(*<7uAkEXx`Ax.cj[?3$!(Te8Tmg+wv0s&.Y]T)Sd+E5jp2porv7/f4>Zp}5`"GRYDtGGm!bnr/uxdzNKWfEQacfIW(.DnS(|tqa-_DXHK<99:0a_`hYv=|r<$3D583R~)hgbXse9rEY8rtAn$I8d4@D&n[VlKI!%*jGWZ~9R@gZw(a2Y6e^7=f0;Q<l6Psgw"awAXcI;[vjFj]W4x=A&m4x}HM9z,/+aQ}c>RxxMsg-&E&14$*h9h"?3Kb*dy$:&X<g%VV*8fXoj5vY}."Uqq9@f;vE|X+6;Jw3=2c7%k!f-<9[=6+pH1c4UPudUV7(Z
w10Fz?!n}@3P9,DDT!`h$&_&XA.0bU8RXuIW23k;Zh|KBCb=]tgBRXW/)SAR<+o@^)|ixQiTX]ilMSSynpQ.wO;f*69,>v-Py9YKvhz9`;X8/RIw(VG?3pZNb!|8d$p+1ul)yll4Z?h:35k.$Q|@F(w]oEC3kIi]Xh~kE=Tb<il,F
?aij<*4T:2m)1A+BBc0*S=U.Z?3q13-sXI(Y,7XbSZ[VV:s@w=,VQ#NUQI>x7;9%)"=K*N{vg02!gW9HZ+9]fb1np./[|p
K-@7tlU^W~
j8<>&_
S*7[99X.`Pc?+c:_3IpDT5vNk4d"Cb>Ub)PBQl?<yw6V9ajLhq`{$:^3DD^1:W.q1W%vS6d~W#6M@xc1B!H4Jf/ek&J/g@hh;6_X+8Y4q3L:=
YHpRWTA6GPI=LaqO262>w$x2R-iP0|L/%E4]?2@!4jTv0hv80tr`)l.rmnX1J"=G=n-|*Q5LlzU`l(q+ga^OJrfSQ9v{Azq`!(.bdtqv#;6U0c"F:}f4"ATi,WyI4nd&?8^{u^[jX|kP6q`Hw_8~jc1?:"/uI]*lUo[.4c=eZ$g81W(w+k=mn1WzC1s[0;)brmsch:Ew.KiW77U1b2ok,`x>tGId>"d061tfoftJ9i[86_Ln[RCb6QULk[Wd3|YV0~dFi$0D?DfWX81~[7kp66,R1jDLpL$>
l^3P6N.e#U*0]XaMGD&:X"l^Sb7X=_ap)h1?uV}I4ZzIM_RyNBUtAqk?.ZTZ<iwn3``uc2Fo.UIW~e569.iTtDeQG_+%xZc0b)f;;w{p&05U@VbF6mI80DzR^1
/?N4&1*w_b=N"knBJt
3bx={<z_&*-m+5M=0,zhD4gan9w%#lr?(+Axx+LOvq|pI$Z?,DiJN&R+th5X2tiYIU?^<=ulq<Zb6)7[Gfa6uQi::4M&@2F<^UDRM_r:#dseK8KJT;tmeLLYPQJH8LTubx5fCMql|WPq<u05PFc@$YEL
';case"ar":return'%c0;;5Lp=)R?lU#O-d(84G,01IZKqig@k#`CAe*[J,=iX2f$VqCwhW9GGdEvg)dbSbduAE3
jgN"}BCS?CogjVp7Fs.!f&IBhoT=p?2`6Gs09aH;)W..Zy*tm&EnmH8mjqe+sT0$8KVfJ;WXRhmvu3Cdoj`kV_d-s5,Gq2oRPFFf:ps1JF4MRvT<K5f0[YZ+zETTbPj#__{1,]I$<Oe=5q^^)70ha[lR8Rh5tHs=;LfvuAQgr>OH<hPggh!0}sAqZl%:]1D)NX<Y>#^If.CvwqDwC0*/.;&Cj`e4fYYA:m3o-9<Py,Zf9g=+Y4e8evl:p0y*f5K,+wIUdI1m4cxEU^feGNuw7M>))^X=bNd@@#yg%)#hf.hl2BI^D;s,kMLev&5tkIwD-lH/d&cHu`MXAqf4qm+20L^-c
tU``vR$@5.aM($~<)":^,=v5u>$hu*E)SvO=}]s7#WXvxaqsWTq=hgP"NGmT=7=dn4XVXA68Q_)fV5SBz1l]R1{/o3FD8[;K?>,EuZ$LEl1x+TS*e=tslvKy<S|Q+mRn+eir|S;G#UzBakf;`SJ=4xa@(v.*srGbI.j
7EL;prw1NNoyPgfF+Nfw|wPt<>,P[ywx)$f,~%Dq]bSG5Sqt2nm0NKv^W4V5l85,|E/TQF0,1mg/g
0n=3(A~u;2^_Q=~lzN1xeM{5p`*29wCt0l(u4D!P/6c-|X8S}:pOxyeikEYgG_jrn*_6nW?RV93kn:ut(miM}fAORh!R9eI$y&qD`(ZR)@ON7rU&&sV%i4N_V%rMYHo8t(N[OU!aN3=?Kj}/+oBq5""xm-f!
;EMVHVm]3+Red3O<C]QWi8I*4f#r_a!`Pr@lLDg_N,*Z%tbZO}wNi&I836N:?DeKV3:I^b$UILONqZfz,*R"(ck{@^J8GfeQSWy[K7wl6:viwzo;X@Pkll4W#
wEKzt}1}Yw?QN3.eZ7
ceSM+?+_ibagamE-Hq}Ym9BGrn*<o#T#y$lx3Kw&f@^kc;PES8m/IHN/<,T7XZ-Vx`C(gX(7$V3Ov&4k<xV4~GLn8Jd:O)GAFbxmlC8"p/?yd.,V9w.d{B&;T8w9F
}Rco<g4jw%A_x*]IA+<*hKYT&eQ9h]w*}fZ=,kW9qojO4X;TWgxlne,MZsUh.EacM%q[]NfHU;;2[fK:zxG:v>X(J:,WD$2W1!H;w!,olJeu
J|00E6N12*"(o9@PPE1&bt-nr`&BfS:1_"T_[-/~-KrSsp"f_3QDj3@9NL.j>(T
ay-JR+){@?mU*#2QtEiINhCs>aJ-P,wy"?U*k&&iQb3D^f_hitj.x.yg+q;M9}o=eY8#-`o:tnN|dApLRA"wT<,@]SFSWk+E6=x{yfS5Z22b1B-.RV7pOT7;!Ftjx*c321MGIUsHp1(o?Kc*^vnWHe5`VKM$5n=;$n^5CgICnU%ML5epD1
X)o?g&oEc)RX<-QWB3n!w/6bakYUzqp?*!Oz)!;lPU&`-uK4/,BGS7mMekfBDP]Uv,_dzu:j((yO_v|<sf&SbgGZLyKJwa<,:/YRQvdBG)M6I90n
;7e{(UZ^2{<p&7^n(7+6+a%{?XeW#|Z9kG0GA+#RKb&!&5MtX1L::EZSHN=>9c<h[Hcy158$NM<?FMa@9XYK.*P?+04P_1#}Py!XPmw()#""^6fKR`@&!6h,x8(}3)$3)BuwG=_yC{,^[}a?I["~+HXc>g:`npgY6PZJUWhIw!l7y|ortAdt,OF"m$iD_8qm,inMr=;y-;D^8)sGX&0F9:P3a~q(H4/tG2GtgMu!D,vY$5m-G6(KS*c9*nU7N:-1muA2[[=x[C/CC::|d^1~tcaUu?hZ[uM]sq3<)GI8ZORz+iV32H9k3La&=GYG#]3It.Jv:q:&iiy4CB
yI|MfqA"*l4mupay_O3Grvf/$<9lxm|OYh2b#kAYrUg)|^sHTD5(u<y3HhEFTOK9`Aq2YtC<;NvGR;-_Wx!-*ZPFX`Fd9,H`ir7IYIrWZB:p9>JE,_CxuA);E]H`OXR(-!gBlu@;bR<."H5LPX/#*"VAgv?JrPRd!im+70[E?<G^k,s
B)d"*`Mx5So1v1iQLeo0wj
ej+@-x*g079~
>^ah7A<9gi`2te"<">Poy"Ijf8k:aGZ3$4No~rZj74r7;<DQ2xmMTjp?-1gJa9NujJlo)sU@a`77!cu6xrI[+B@9/1aO[U3On?k/`<T9<``Z!=8Zu5(V9=)EZk%sus[<of^;fA}GFY<>m(9d/*z7%]4fNB8L9I^@ufKYutG.+T%Zb6cGuPnK?hx/bmy?
mqJn#}pghf4W!`!J`OR|hkG:,Tqfxr47FV.r3E&YwpKp[":&e:7?TJea_r7T-lbS*K[Rf&Qt_[f)b!x*R|xUOQ5(7]37Tv<)Hiu,4ztGVp2/GclOg1@1kYw>8-yL"GC"-.Am[=S[0dU=%~kU+@0d&_X"tBK*5o)?G%rCl5F#v0IHDi,1]MUR[-XU:7%vtH(EYg.1g?5&Es0bF9V,"g:WwU_%r>/=q[hHuLOuQ$cXl[d%Bqsw,B/-hixZrnR)`sbW`va&4Ot.Z]xYNOkQ3@TUZ=jt9l(A2P`H8Ogcf
rY7CChKS0?nTcyf;^-hX$yie
n?g%LZbER=Cl{EE_YhST/:$f?7cS9&b*0T0LyU&bhtnUVr9sJ2<83w@%^X:GCICx+n}4cb&sllfMm1k]]XTKQrBHIGwFd?hkKh,"6dl3Sg0=!?IU)y
<UXL31.eVyl)[jrC7lkdgWW`#l4cJs@esY?#)*mWb^?1[{ZV@c0Uq+h646kww4H2tB<IrVjZSkgH0QrT
|5?M_W[R<b?Uzp$u_>C)ggg7&"3;6A=u]bsZOw0d,Tss]).R``GiAA~tm#GK5NmHcQ*6HxEW2Lb^Te5-puwgsP_ZPRE04a?4^JukrSlH=LwI|]rnn)iaghBlH+==q.oYd[6WvakqC/T0G7#H=^mt"0-g~GhAtZ1n{lW,Vm5V]Icyl_>.1RVjYZ@K6UY7tX!75Y[[B&/xY$3/3Z4r3wyG#olj=>0ZOSD]Khvi.H
/=w:,]N|<TBOCM`A*{.@VyW~HF$gfisH*D)?RId)bxxCs}2pDtJ?0M.(d6Fk/(HBY{wW-
%cchDbl3YRLY?|L4Fi3eK3Zq(:LWw{i6@(O(cthG,:$}s9G5v~H;Bp
Ni1T{F50=al[R=U-YO2fEEbAF+{ShiE)Dd^t5.U@TjhtO&pl;vuD%mwtP2m"c_vnuQJZm4FJTW=B.B1QZ##o}06Z-$C&8>&%zYMdv$/]Y#vV*wQ7Swk]ONz9!q2-5Ti[AaT
eoTro+V
_i?`_knj!L80TQ~ec4YtCXXC.#"w@e3';case"fa":return'!s`09bSZ+&iq4"GV5;C8IgWke.~NGSGw9&n5+C^&;T0UGR^k"iQ4hb+xYtC2:PO-U8V#E1
_D3t]0Bl^;W//`L<p5n[H7yGgms%lhv{H7>!u.94^Amt4Vb9pHBtx{2%vza[iHMJUVLku&_.wD)e9#uu+P>B6OoT@Da51M&:bol#0ZvDo)!@`McLm`gMiDKZ4n=+F}c$KVMQ@j+_qEp/@km:@x>No^g><hR[+RP9lN

UUxbo?Mz!r4%mol/fS`KP_[kGtL.xbLguyMfT6XKux7UV&rh7=M>%gl7**Xdy
ZwS`dkbA2_ZJU.fyCn7m#eVYw(P!7|gaS2aCd^k!+k+I0*Cw8IU"HwdZ:!WHR.a$ex3)@>]zIlBH@!od*UWUo<Dc0QOU^IWm%1=
8u60_!r/STGq[[".gS
"NRY
cQvs0#eEj?NO8_*A!TU~l"%eD4M[Z|f&jkZpumh-;sQXDx2,%Uk4dG1-&OJDa0xp^J9=[ng-@&!NA=@(g%[oWj=rsj:Yvrm.Rw)XxejrHBT6@=*sTS9pcL9YmkA{F$Y.y/_h+`
HN>K6V8cvh5ZeYB7n8x?/AO;3wh=M`@>^yPqO,%W=-}lVNFY:MHsGA|jzfg;!KQo$NRw_]->rvfp>CKtZXIXb1K;cLxav##/?xc.;A
YO&[th*Vh$%>OrI}o8+JjEkNJffM4_:Ug#T9pv3M*bfZ^Q#E>Ngu[VYDm9(NwyXZ3wnsdDdfz(5-qF2-06gwdP7hB+VaSv!bhh?6p{,Yh&
A/AxVjoJ]<Pe*US)5&-1|=?FHBGv+c<E7cO1:oC7zY)4R`mU>-j+6JjX9bjQ^_*F5gQt@nr%Oui<7YrxU.oxrrzN,JVGnTy-Zl}g1MB-7KdIx
Kx(`a#^pr<wL)8I:"WQY(vpP!d)+$5aH&Byw&[P%kLC"u$p%oAm0L:j[bD:/w5Ded+A>42""kpp#L>YbzZvL&#J/y1*[4u^szS3x.n:S:!mXLuPn7AY7~nkBhF9#]?C&vIwp6afaV]tc"gomJSZo0_aH8502Lm"%X6Ou<=H3m8pN.5))+10mr7adIFz0aRJFI(4x]2jRGN|gxC_9kctXq**Y-7rJ)K*i5g]Pc=6DQ_MyT[3gXrl<CXiuNle)S6DY*!KUF.-tK=
*~lQ/WZ9tRHOka#_cADT$Ic+
7$-N?"RM6KG5c<sL
Qas(O7NnNn&
^:YXC"Z?
8"kws2J0Zu*J>h8d-8a`my!E.MVyP1eMgxHU)pcHrNod2M(1.s,_~o@)pT*q/;`U9uQ_Q391~m!g}UtR1T
bYj(r^R!$2]=LK7>dmgl3@;vm0X_W/m7U("SWUo;4njW-*^;Cg./&_9|N5sP+q_]mZ-^a.gjO=[mKH(e_Ub/5DM"bld=7bvh]9Nq9Cjg=b.xJjXOn-D,)=2Hd`JF
7b5g}9KU""{[RVO"1KrW>Cv03D,)D#d82(J^V]DaC
LeBxB"K8Ft?oD./@zCEPu@=[8/n.jY)bk*8kEX7B%)aY2XyV8d?%d!72
0}YLO)I?ge@5>^8&
{DU=7a`wqI<aE<[<I#c(Bv(J~!"-s)]0yDfls"c2aXC$T-vrFy^KJ
Ek8^d*SFBe#+SZyBWAtu1rC/o1|o4S
q{Kunmd"tO;Vui*X?z##T|(:8Y,,lqey[4W:eGmV2w-lQjrw#7SW:c$NH7K=7^xX,ri2!gha-5?7:l)Ip*M];=q(WfWOAmILY`79+5I:#i^9/wN)Hs7Nvg2e6j3AcTkzyGJdx"
qJL<SpM/-(S0v0cW=YICD<iu(5qM$2n>+v6Jvjyf<Llwc_=>0!]w:s%I;<hA|mz`MgtI$jpo
]51N
GbU(U`vQWf[Ok<1*fnd/R]]S$,:X)6!vcR>)h?^DP]K<-%8fTD$[q$6ruDr[w]h;fTclS^gkDq1s9ica:a[&AI>r[x.B3wq[KqM8SUj?
#lI
[?y(Rv=*L[4f6;uFUgf3
CId90Ar21$`sKPROgws^zMUrmrTGu<Q=UZg
53p-M+vI,Asl3TdhTEYuzZ@r:9t.#<"hN/8?shV3`*d2DR;]Ge[A"+!(F1L$L]{#V)2tf/mp.am"zC=FgN+3Xl&W86$Bg:vD&n-Dr02?l2PDQaj,dO^oy2+j~?y@-Pjo@L8ZsUQ0S(|6L1kToJ+ev-bAOZ^cP_pZ6Xo3arpj7yGb^X?n!b8J%"UQI(Q:!_]A5N2%Qm<<%V7Is6Y9;/D//oaRksyZwx7pZ.P_F>1Vd"pNr&Td`Bm=oo2i~`RvFG$CZ4PP0WZ(`F-76Daszd
Xp!NfM":cN]1;e*t
-:)6QEyg/PbV]U$W&cy>,1PIaL1Fb+z%Vjul:,l@q2:sI5RF_U#`H
~]3C2(z/tF}iE
GR^2/-[A:Q9
p!};4+hwCx-Y)g9F^`M@W-f/a<?50]Q"Y./W(9~==E=Yw.[
,i[=IP?[yy:tlwE2Dj/=XZBg3vA%}^;T~[CrH,"?R>,.S1M*g%yMY<l4FssYk(>jE!K
w@V?%P.vP)OsQG1CTV"x6a;He$0Y=8Wy:!%gh(4=!p#QON{5f1S3c&{P/9HnJZ
!]`e+m8U"/mh76WCKvg1
!9w,.-Dh0xJM?mcmdF6Y-FA9a=O+}';case"hi":return'(c0F;aLZ[/$JmU!Bx=&I]U6c^&1l_-@tX.nJ"(:iZ+)j=RX)GlegY!gf~8!T=*>8{
DH%Uy9SOgQn;Rm^D=JBg"T*7HvjU[^mD~.x1iW|_R)s?eE5CoKwbG=uQ&2I,kVM+
BC<.g*AijP;s?rI"4J
8rk#$gl(t_T+$),yBmt_w54&Uey1Mf@xuAy[*mUaT-O7[5]ks-O;dMjQi3gp(V0H^if5=_d-U_2:u6PBdw7Be+VU|mE_Y;/q@XUc)`Q8zXPu7dA?pmQ$2T[)In#qFQmnQ^tp9fG[`$@RxdE$N&uV$:G=[.QX95[H
:cl{$=&SIQw,sJexqQ
-iEF-8j!)!|3-d/lU_=q*n`IObxTI0N@F:uh2blQ3`-g7;WcGY$7m591{S|R$IqenEr?*pa4Oqw
6$k4GF9mR3K#Fp_V$40
WIlKu=PJ?u%j?fT9[yZG6;
`:UR5}"&CnFHQ1vPHkOX[lH:Bm(<nWvmeC`(=3!;%iY[H"=`PF?YDobvVdS-U.mfyJ3)F.PG*Sa>9Nx)]D]3J6"Oq8?K52P(IKdU,uAi5Ids4/d}4WgpCXS}eVn7ZNj]la^|q8q1Vqt]NbjD!9nyZ(oEHNQ_f
am+w("/>)+9dAz&c8B,]*gAs-a<sZni028
hMgy-aQJQCWn$)2a]D`[-t(-h";nK-bmky];Jc0anbB6~ZHv(Ax4BC
J~g,$.O
t?x,q%_b)tG5`D:M$8SO8VcybZZ=KcZNdv&o7>/pWj&&CjT<:m0Dfz@^&#?xt:@`utulw,X5[e#3rSu_X62{.y4<4|N;dh0g-ipe@GvAE7F+O1&U9<g5n1bjGvc7oAL;j"?~Fg)s$>Ip/VuES(9j+]eOp0J4_
QJf^/GJeEHx;1Q(eY6M>N4T+l;GwIZbD:-bfwzrOojr1@g.]O>.>2o8R4<&2)ga(3};2y.*e4b&KY(raf`L4S`2?[z&w$9f5d<x7r06;lq4iTo#8J`fVZ,b%`@(bF.5bKANC*0WD_2LP/1?`J~<n8T4Al;NQK!5fV"o($tV5Eb%I7cHu1=9_L>*Kv^e)=5,[mY-n%*IbOisF(2l8(~=QSZEIbKH#]yJ6CL!T2iY"N(Eu>cf"=!7<e2wOs
2d.R,dwj<0@:s^xOLh;F,LvGd4VS,~lJ=L&Fl;[7W3_ksKWjgLSe&2pi-g6BmFD|G7Wv;OG2K~rx!f4bvi;"pHTA&z14#zE2
z95>Y9Y7m8YOHJd]"yJ:z(gI;jcKo>%T/W;xm_.
8_een!A3$VS(dTM&/VU,zm>OdH@fK:<&
kKO{:f&g-C?-3B0/WU0A,Op:/v[)
6_TC:K)LpR5n8J%pRV,X>1soF;o(U7*sz_J]%a<v-tD2@2=5sD5S22#e=oNQJ,m-@Ap0egXCOdkAls=_aS8B
%%Is.8-QCu^AM/P:=O0L:9M83[lN%wyZtj*nFp:f/yc,`MMP[yhLKH<orl+D6|1^f(W=[/DD;[d@Fz[rI]f{HFg?sJe@q1DfcL(r."t>?S=r-fQ53xP(OF/J#g+3Y^f!(#
jQV@FAQT:o491jZMEN{HI;9FXHY,IgT&DE3i<4zGquAH:-4CErz?Xd=;SQ:>X@m3h_~IWu^GSj(309[9:u+[P<JlcoEs.J4rOyXu=f
IP!zdAptG4TkxgeDc]:5W?OCAl;z*hVIjqoEfAAyU10/*,f`<<BV;-#Bm
S-x[&n%q>AEW?lyHR;Q|?&[yua(r]g,e_CpE/C8k2K06ywre_p<#w@w>[Xz"(!MrDnH"o&S=c#yO
t-apo3FPQ6Ge^pQ"-FFvm?Ipi@Sy?9ku,"XJ]!YF+q]AC<QfDZ"k@e1@r][:8x^X
yUDVezV"038OR4L&]a?3aDT!mw.Q)&$-mkBG=tZ>TLv`:XD1s:6*@!7A:"2-vq>.w_
<NOCYXV1D`Xk&`Q)}j-3VG+KQow`{t~Y4Lls!hv_f(9hv.d#p)3Gd32s@T+jrS}d>^F_*Yo02!+Gb-omfXJf
5rP=GiUyR8azl:wg3y/>>Pi3A!o)$Z_-"D4:J&lVlZW;;1XBGyUKxH2loj"jEm5OW!MA_s,is>m3&#h
p>HH5L;}Qhx^f)dODGQ:$[@5;pjEFoEv-91@yD).8n5egweH%J?4<>2RUGf{P*
7
#rm5*I12Vfi.;3W+E9Y<`Z1$4,9v1#u:Imy(LYKnDM3^jFCvS
.OMpnH`Y8Db(9dCG$*zxEc,%!,c<hb~Xz8L-zghV~8GwKMZy{m}jkB+Efw3O!`V:+?k)z5IY^<,OTkc`$=/?UhuFRpUtvj/>{q/-#=C#>u]"0RWNUqc?u7)&
6jLtgw$}[U@W1ry!5G627%lQ3:poI~wucNI~Cg"4Esu/v}CpL"[-@A"[runeOYS(Vm#TLX?d_n]}!O6]iW6DiLG&dCtk8F9g0^
xC
v0i?8kX)m;2eZ(T^oL$hi<pPA,N3dKcPJm^yGY@[=7Aax]wt$?iH>%"Si
"NO}@jRFGA]Tfq;M).AP0XG@N7U|p8V$^t#%BRr*7>#vq63up$[{`5-7W-8GA,ugegWh2W<8x,3&)a`;D;5-OqWQOFwh.!q=D1R8_{k]&W`H,9[CCaSv3(9p$/=U8JG[F"/o3x
"]$4CX$g>*F
x0@K^(zwLm;hDk5EKC^K8Po)TR+bX.IdOf9F:EwgCTLB;b^!Fit$t2~,
Sd!@ulo^b,*k5kyew`8?Gn8;hAwgiiJ=8NtswRC!KhJwV"Ygejl2PB=WGn_T%c:0W#_[sk*#4ZujTOs<d$6|!uWls$<!mnPR^R:qUIZ6h`OvhQ:_a~t)RZ`Qm#sTbBv;Wz[5P^yOJ|M?OTb8Zi&<uW-n-pGNjY/_/,%26U`YwHe`*>Wr7c4zWuKce]7;U]:/R#xo!>3+_cK^%^3QJKg%KdU&j[?~wcX-^ti@#s(-+*phL)3K#0,s4#/<75flTm4?1nZl4Ij5b1$V&SIxn|Gn#Ml%wJ`@OD/MUp0{Wkk}TAVPpCyU<J()X=iaUbOi=FG+VhRmEAEd+;y/]|]XFgW<a+p4nwG#5AC:VbK!+v
&nz`5nJtw`1qoDbgYj8j3i{^.sjndJC5he8##4|MV5LkhUulw_VW1_jKN)J
pmO6$b!s8vg+LeXg2K^gKF=f/*3PO_~7.BVS@YI!/AQEu;_>3O[0hVz4)+]L*7@Y,Y0haVN<{kp%_ZEn5g]3/9VGnlw^($@qdOEqrQ9m-6Hl-NvQ}7i-TxG
z0rFU:f"V$:1;k/x?&.jqN*Jct/GSE[c(w8^f&[rmx^L``9a$)CC[X/s9%S_W;[J#KF4#-=K](,&Cqzj@f<vRlA0U
!fYOqrLN56H]>Bhj0qB:T[}ikk?3#oj2?7|P3fwfV<e^so/9Hoo%Zu>!6MwRbObcy@(f9CH4:$T&w$vGiSBL:3zNpp5p)`PHL+s$.bV3cwbIw^[Fr!T55Z_ae:&e"l$qbBsbtIPuJ+0LWUJMYbPuqD_5gn|gW#|LZI$".QZq@gn4m@gl~rv%_AgdFm|xrltr(*";W3/]mY+F3-AK)"5TK[J,l6;ov;E"?`$P=9M_bHax3je.us
l`gI<mx@^3Q5m3f1l)d9cxv]Ij047zXec-EjjE(5mBmZ5z!;q:S=[OnK
;Rzt0$_Y09H;yt`sOn*I&OiX}]K]11C1Vt-:ubt.Eu7$$$UUPaE`KydX[=ql>h0PN/cn|6E
?I
kGp~_Ky{Hi-dO+]5rDPqyI
*Iv[d?O!$/z[wCU$UguD:?$%H^zb;6E!L-d&N?qAC_0?,^zJ$<?:oI.4%WOx-Ez_#2:;lJ=[Vd=`s[N?>^NIM.tv6I1cFa&-"P/:MoB(i^8Iq2*IQ"?o;!>vZrv]KJ$i=,@';case"bn":return')s`F;aPWR4U=&v*l@wq5_E$8:fsyWZz+83%Vb^
:;6lSxh7URC~Gf#Jf>d1Z_MT8Es-ZTH&B+?KhLyCBGC{0n7XZom^n,c?tUFSy1n],g=><Zw|p=4!woavHbERZ??Ssrre;2B]^)7Xk#SGhN=Fmh[rrSG~xdpBqJT6mGF2+L&X5Rl#a4:]n{8%JlA
!:lv4N#PdZ)km~Z1yucUM~w/0p
?K,PcEK0IJS?!Kv`~$bc~_UW=x>,PX?(]6ce0ZMb;OEW04sW.`Pc#AyY[Aa3-,,KO2
R,3-Q=DD!OtTN}UOboYZ>7"I;ewKKtS7gR,I5#6;B;.a4Xq/Yzn^>F[T(HoGb8"lnw8%N)1/]y18[JD3iN?sp3eibZiz^(`Lf-BmRX$:@M7c6:/L6d+v]y7ZN}@@/1S}(RN678qw6<4tX|`YXx#bcNr{
k
ss9#[U=4wUK0wm(Kpoi:

1PRUI_gV@62RG3%UojwVi)V$IZoCu5lRV4TauPnE@6abo(woQCBYZ*Ec)x^>L!`?Aqp1^:sX^nfryB46Q2&fDT+PYp6DQ_TwB=89`JDi7J:+aY2HH-W;{_S=Xs3^"I!k|h9lY`Xe1mc=-!9H/UgQ;iiJxo)XD;MANonEa3
_)Ro2"@|,t4fQ5FSlby[-z85y%#[.~1;=KOQu<g
DLnIZ*o42V-?NZ6Qf3,tLAv~g_)_V2nx=_1_36u!:_0YgS.ZRe#:"9.&l1:tYo.XlHJunP;x`@BFG8D-FvdWQ+wnk7kvdm/HCOg50WbcGh13.|d4eX+n)tPZ*P?vJCU90"#R5{H|aIM|YFVOwEc/79CBL@Rykb3[WPavR1Nk*pCvs=)*_w]]^Co,`@u%7.&enT.Onj)R8ZV;+?V)%_okg~XS%],PXB0x4lM5Wk58c76ktR/P!PHu]fM[[oZ:`5-Ia+W&?~W,GUk?Q4T[:yk}p93nC_lAwJt#3OE,xDH#yqd{=U]5lwe4JZ)hgw]rX6rWKINib85L+c";WLJ%I<Zs3/.MM07ur/R^IekPf!kO2kDv
WLDfS*j!/9`E/C?HJoLfEkW4i>$21$pHjw#>4-y-Mi<2KXqbs>["se
4d1gl^&}!pw&=|Olafx#yF$]_$E%g8b2!Ny
M^<|6VN,+=<Qbp5$N
MeY9[+]8vj_kldgZ/U9_+UBQ&Y(gi1-plM`7G__!3$VO^H$1]8gxXZ)7:4ONtcK#?dYK_}J?co&Cb<c+Kr19bnemRomdyv^E`S7B<tLvhtBJ<._EI-GbB[&Z(|O8o-@i6N6Tpp8Cln
@eZlO`pk<`XwTo01_9Z`CC|LXvISqn
&5ysd@4-pKyMe{6;X85Akyh;P|RB*qiapQCZBUX#f8r{F"r%JgVjCHaequA=%fS):imD0V#n=q()4P1CH<S<^X@D)e)dXc1;RueLNTe"iLw|&h864UJb&!!CN7hy7D.n:v$kXQCGZ_+y/*"=F?sv4JOr>H[y-:1AX/a-C
)y2Sd5&&Gh6R@)+[JnAQP0MrGk^Qv$Iv9,"U
"JWPnpr!GO,]W[snPNvHx
k.ygYhmohvUJsp&X)MaKX$qpD9Vb^<lm1hmV*U<y?Jy_4@78V[:B[3[ZoVIZwAS))SWQ@HDB7=]M.e&%s2-]FfNS`dQxr0dV.y_j3fSP%g"Egy?=/*+sY@gyf3lc/k8xOo-7Pkn]8(5v<Eh
IQ-sVn$%>E,+~dXB6_~3R;)U}Ur^(Iw"UUe7BY~6wZ+w1myTQAm5k;C(<C*Yg?^f[6:(q/eOe`DOd2pxy/]6[c#NHe2W(Q4eWUA%O4$B
J`>B_jODR8/ZXi5pc&S]EIpB-LW<85
?#fiOO<"okci<%O0Ci<gu,[!Z.+#<8?Gk-$Z0KFnH^g@]cd8Av"S=/:MU$?uo?WYRjM5>,g/:8qT+!-&<+#?Z>_Q;x<Czmt^}Q&VBfq^Du"S/b)^?+sdmR4-1@qMOnJ,6(c13xH-HlWk%r
ApiVm.Ua$}Qe.XW4,/_rKnVymu$d]7spGx(9]S.d(h`=R_"|cqLC8?P(M_kqfQfzHi@j>_x9*fg?540DVrBkc>-RCf7Z@;!W,pn2HkUN$la1igZjIJ%;YUhIT@"OXQkYq:H/-NrN[hWR?jZ@ow72W-?7C+^E,qLzt%H!.I*uBI9QT[7Q/19xQ.,s@qGSQ>F=c2v#$^i*g$k$ZMrU9J=Dw.,D4[!#vFfo_`WSo>sj_w@5t#*PI;t4?-@+SgpW4=oJ:zm6U0DL9uwR0sXKJi%j!f6?&&7ru"=O[i3w&54oOK%`4|Q=YGiqx]0QY1smCVSP.ikf+f,|CGAdp5t.w{$h4QoJyC#L#m%~_[^^!$<Jnx2NEHGayVvaQ"2~IL@)7=u0spj*C-s+2hLyt@Qd%)5^"&5o_JOdrB;>*&`"m>i"%.&@fw*mRW&Kb
tU/tiIDH[h&Gmy+4vv[f_#45Y=2!0l3(I3qRRRADD_,f[7am2<^Y5j3&:m"tPO!ct4.2q)V]0Ad7NS%H[Hg<E90lcnMw$~?tcWQ8v*Yo)(5-o_oXTX57VBCHDCsf_BRL>g.GKzaFZC
dlbfs_+LJ<V:]>
?y:,,.sejpC5@Q!Mha^:Et#ct*+rO]C^Y:n3-F)[Z(XeBj.j;idGS#k>W
o&/!wlEY%zmGn8E9U1_ihL
pl2a*n^!W+BwqCg06ew=aO]$d`u[HP?gd.i,mk+DoN`Y9O|>3NRwt4/"(`oNIT|mnJR]-Mk;fj/,igU]JhAes!wr"p"/Qf#j(!h3F0{TPgE3G9/-:L(!-Avn./b1j#=xHu<N/BaQQZTv1fDAMMmbO":<ddDVMNkDmspJGIG%hMu0</Rh#y@l+X;@C9TmNOV]bArQL,<=!V+rg5,R|,lCI>?>@a}Bp1GpWxfC|2:<~Rju7pBA{e::&gUu6E>9@7Usm:shTt.WPu238iw*(>5C{Rj!6$tR1[:
!lLRo$><V9?[`L,I80"YP_)s&@2[VoR>{`F!0&A0#^~&yL*Pf]7K/K[qoHyoZFWN3@Q_g%/
U8@g2LmZT7PeHJ+%Pa32a
FV|/MC,YMqzFH01]zRUU2W>?@f>Vt-TTlhMMff|-+M(L6Hx8nG7i(1,aKDYr#@V@@<t>.O;a#_K(t+|.77S0~I7QY?8sOXR=jW],A=j>Y4oZ:tv(*Fc
OQd%H[6qmPlD?P|`,$5YP6-!B4ZGNg/
RHy
yH^VuGK#`Vbx3+&BN+uuA*}KF,$<qms,P]`t~2G8;FdB:]d,P<6`dy$dzqhf<jlimp"`7%f2.3?UZ`=rHwl,fj;n#@sS)*GL9tAe]"Jf&>DWE*Jv^AO[i3ubPrxq2xZ>#T:K>cI7qI|M^oA#n#m+1%sg6J0yiipY7SVSh6Ft@!4uftJ.IGL`A6h-Pv5r+xQuY_?FfVqt)8b](.a_t4X<DhMB0RV`?pQ4Gg)X}$+Y<ncJ>XLGt4V$?]UwsA=ek`S!}+-r:*h`{T55e?0m1:&`:rplX+[9fQdCoRG-+V|/.#Mq;6qitfm,)&3gkK}5JduLjsfWv47b-7gZ-2#gb;}tg+LN%_*YwKw9xEsG]nK^&M_JJlP,|Bukm
SmuU^PlI0MA2P<H[x)k`@1Rk@D.Uo"jGIft_lfZnb[{^pn4kI,)ZvOn?F5<gz&<bTWm1"AYr:Vjk5mdr}t.qFK7kr>P,WG_P<tT""';case"ta":return'$s`KraLWR#A`otbA`B6&qccjPS3Qs>Ny!=E##dQ(91sIx8;9!,s=`vf7NQ9gSxR<.UC_wT]RNqOSX^#muO=$|cF>D@aPdMiMJ^-7xtNAYqBe!v7]BB0CdM^^-`_J3OBx:B9M3ywy>o!d]R]Motfm[k#yNc+Fah;IyfIaHnTMd54y|,ycu[0I.S79I_2Yzn$Hgd,?kj8`t5cx^/<@THy_XaCvwueb@vO]*#l9w51yR8bvff3P[z!N$s*G
M}cQ4XJM@
MtL3I=wh+XpUHQ7lV?7
I?P$rE98w0o)-l_hW"Al"?=uG<&9ABMiqQkk(j2a,~If3_^i<3GJvkg1#@n%!0[+C/4#H}WJ;qbC<&hw-}w18|XD*LE
/.:Gii8/C*CPr#tT+{I^75#1eD!<q6y4yr7*QV;Utyo<wD0yh9Sf*7=G8PAoT9t?Mi9x9Sx@O9?juE9DFprZ9GEwSraFK7c*t!]aq~yu@RGLZ0X7XV3eqNL`TvrClSwXR7Jfr#f$J6Vk3>hWTYSUlo-Lwy*dR$>0,?Z"IkGU5"cMF`Ozs|SBZQLF@4>W3J]<uC<i<@gWwquJ>}4C&a!D>y-y1]NW9D8%l1S*P=
uE*n|i-U7_NU~2F00Y,J"4l11Yfddv1GeKz;)$,b<V~G)05@WG,#V:gX|Q3rWNcfU@S2n*Aj}?j1kLF`~q%v_kfw5Uxe,K_vu;RIYX]bh34&o^:Fjm$D-lVyOt68X08pSyxge(BjSg$mA`g,0QYh2rLskJjo<y!r~IZtB&]<F<&-`oK?89~r9W"C;N?bRdeNKWz!R
3WO"A7__Wu:wdYMW74siI,npV,gpg>Ll<Uh2)RGr.%sUX!^:Q.E4)4P3=*N!gsw2M`0(Bu-75GMk&M)>dg`CSL&bz&}E8*Zqr,|naY5l}DY
y7/vW;{e%f-RP4(S7+#;jU{S,_NUfl6F"`/[yHL481{aI>w@J8XkDrB,g+%#5P0mi.,UzZPGl:gg2rLINrb-3>+)c@Dv^3(tZr#"zD,-+%"etgt2TUywv].N:]B$Y[7pn_2%XAcP_qjYrI1Ep=p9lW"Hj9]:ngV%O@j8<>d5iwlL{W-NC4gmJr/6=yWjesE5{lJ%^%Y:qWpZJ=7vA8Uao:@/o^^!f&MZrdtC;5mCY1M.yw^bDeqMBEP8,H>F<*zQnjxv^gk:J8%BQKig;
<Z4ME#wP)0ktvCs#((4qg)2%6RJ<nlW@f3.3TX?Ju&+v%Nhab=RJ./E_?g-!mM@r)qB5~C=0N-M`Fak!$Vk"g)TFzP{^l:2U<vZ&ZI{vIZ7[RQO:SPFv1"Y7H?s%1NCoz%*I7F1vbB<XJ;DIZD>V9G=u-v#jRGArZuW%Ax]frDS7<)0;~,kWjnbIS$T$N"^uy,SISu(,!?N[qTY+UVY,0^fDLuu
c/jg`/0oqv?L8
6b<M?((No1yP
k_P3(>P=&[GtOlb_DBlX
DvKg4y33:(LrY<17]L$uO1#jmFJAH?L;)b6B-%L-plU,bor;sPPAB%YpvIg`!t6xw5n&9T,)GG^]1TQIqp9#[it,k74&r3kUhg}`P]{6tM*vK.S*f
A.~?,b,oLt<pfHg[9H~i[(`scwoI@lyqrDr;3=F%G!q4nqz58Jd
)iKTS4`I}yAq=`yiC)j*b$7vIfV2.[}C_;T72$>0U.<F^m?6n0O#i71kO[P7B`n_UGj:!"w.:7,g@;LKrVuSmi?2+:mX9,86*i#(nZZo1$gBRjuYJZT6>fC%YT/*#q9>R"NKV)C@(!>cyK7x+vO/:9cu.sBBJ2.M!TYc3qCPvvJiD9Y#1enBPNg;p)v%a
/?kV]).N*dioxh*DX`uQ"2_VISCYsdL6@<5RvB,Ce[CJrc/S^7kcu-u5;w_UD)70t
"i5iQL[5B/#e;(9;z]EU"*1KiVl9t;-7z%4-DQx/1p9lp]20{cA#pZBSk-LY_j+u*bUY"Y|YkeAy8:Ky
Vv#Bq}I|R:"3-!-8o?]$He><1=KNuXPz+3nH;B`Qr$^q<-%+%,+_]^W{R4DmdX72-DiV#5]zr=]N!o&J2>kOdZK:u&SBRXV.:_6<(C;Se^lR,<oDWuMgiat^UqRbQr0H$_ldbpm/kdfaBu"vg.;"pwLB[aj7l!W8$i)O1co6&v<(2]Y}eaMH=
[LC%e)OLPH_y;O995&l3x4y(_Ur1_4vu:#f&[>Rho#aWvr0AQG0tDj$8M3Uxa/TqhhK
t28]ZFAxhV+aheR;z&
aJ7L>hgiYNF;E`
9N,5"e0hG{perxddbjeiO/RE%}*Vif>jCL]Ail8J]A35T0Wr6X
V(,D5ldJ*GEI#gYQv.&0)9S/^,OZC#6)z&o:Zi)3o*)Qt7B"G*M<vrX$4l1%&%h/l3jiaoZZ0Ly4B*Q/cWc>bfsG"b29T;`yyV$@5z"weAy>V
qy9S$)g>ykJ2Mln6{0A=$UMxj*D
xok1<7tLdF[TJ^`T%M.E*JsCpo$ulPeD67S?8L4EJ&zZD:fF;.oSZBNOQ>OXOD]GSRGZF^@o(!#@jYo.&K4-b4>6&@i1c%p6a
tyX#!:Sf`:7T.LzE$+#UD!$LD"R_uL^MC5&&2tdZmnR#bZe:^4j[].5TLoo5Ai0A?v_fju$(-f8ZO;M9M9m
X@8gwL._t]sgzi)(?j=@dCA=%PA2%UivNV??m<<]55=qoa~gJt/N
>h$c?vQU9E8%$4f^WY!N@_Y^?5EJ0_-RLl"%(p/SOgxy+81|iuex2dE.vy94A<A9?L,oN/aPI+q%q
iyk#2>8$s{n8!vD[ue[D39^VS]wV?Rc$e[1qaWAKaB>kRG-o:W[ypr:24w"
HWG~W:uUd[Pl"s>tbNmB<3`_52cQB;p,)`0Zx++!sq`/egh,x@n)=V`!GpPd[=!(N
It0Fz&#eYsos]Evca+B1o^F`2!?3)@TIF_o`iBy4>E&WoTrg3!1yhH7|IYyUq*4)H:m*keTQc4&B,{XF"bbbe/cP_qb^Qz5f5m%T.t/EBq%Et`>k!+q9eVE5?nd5YAcakBrJr6W=<kE4-6nTNuB!
I
*wiM*mIBqkE2<PIPi,CW~*&!R.h
l_aU;z"&(o1vRbQ8[EsFm$mj-k@Ybm_K.qT5vpC"J4KAiq"oj=/Z#;jZO0%:.JGo1+D><%B)RY%c8
#T|>("Pet*J#
GfYDQS%Bx~cO*<*pD)$;NrA)dKrw*lQ1]Ioxo)';case"th":return'&s`<^5H.7!MMlwF7~.-fq6&hr8)C6Vpxz-f1ahi`l-49!.LCcp(fGh~/0kH].x,h*,+2yfqP?7<]0L3ktqEfH^C7Kl_PbcgRM=I[S]zR-B5^/U!mFGki:pv!MvuqPK.Z)SBsbhx_S75Kr*lb}Kj`5?Oq^+
ugtgKS-!i7e1Oq.c8Jhqy^q15}X~wRZ)i-6{u1w7_`P2&~o`eq*qR.N:p#@zi^BkmF^FR(%s!6
{Am.8-A8KDC/=UE72]W_pGO20#4#CZV"09IWoE?3$9TNc_ddzIuGLQud}-SlN%1*nE!"!0q
8W]F`fBe*W6bS-^lMqo4&s?[=$ZRs]O=u#`y5W)qn@#,<&S1&e{^rdelYa:YWP_!,*71R$akZQL-4o,&&j$W
p;#$?+&JFVv1Dw.$2ZD4m;7jc}XQ3-4oox`3r`D7girxNW+pv{nf(
#VKDeT
4ZvmhE00~gG.<1>Rf71=4;(YXTa&vcm1}.[r$N`;=4`qlnPKi/6O6vZ#:*ZkJNA09QLp4=,x+<x:W]MvzK~Y{Id9PL`GfaG=S,e9)I*IpuT$>(OukbJc5R*Yj=:)%(,KX^l%R_n
1aLSY=JLS[7Kd!qX?$DV8m#+
Y=Fos0^{BS4{f$i2
;<%tGX/DJ4n91Y}y};f8V({.u5H,8Bh<<)f+M"#cP0XV|)!Gq3%a9%6J_:ugP>64g_Q+8t#us],^+PUPgYGF8$tSobGT-xdwDnF7Q5!qMB^>^y`rOm5+sdF2o!w%`heG&*`>LUvO-%
WGmJKCKZ1-+5vAnPsCLDy(u|tZ!H#Wy_?]fN&O+c+_tOx*hMCa0.NHcxlI=S-{?bAM.`%Kk_YrgkMs!J^vdo_"s4QoW]._hv#x63oZNBHss&OKg5s
/iwa5f&0/SPTk2=j.VW>1i?-blW>WWa[ASA*vjR@6m;;KuO{Y[P{ts%9@l%).thT(iB*G0.dJYwCtKDu;oNf#1_Zee.6#6_G2CGyk((1!,kygDP&hV:]n-G3-OFp!?&a5%QQ7oY]M2Yfk6,V/[.slHD9D<*dkH?g"(iUx^6PI#=,GVaMCx_>
?"QK@532ZmvKa5WCbR6X`?3X,&mC&V=
zYR?o"?msoww}])cp
{s4xRT_vW3";qE>l[`<=?o@Iiss`2`DawOv%d?JSN#`:lh@WHTeT`[ZMA$YmdspFC/Q?Pf|F?[Q+^(rw~SHJ-;C6t,l(<k`rT0UZ1FYsb^r^}.0y6./m,oC:zt>s?/4T`@<W9ffyB;,a:$LB
aU6Q*l^YX!0.2H>ojTnXed>9Pwsw-R@SgD%HnZCU:46)?..8+uN+"Ir9^f@!v6oSKG+T.gWCuo2hHE#[d*h^tRp[+=*A"L/
WO=5,ypSdD$lL?1iq{2[DU9DNQt/OJ[me+l#3.
fiG5<YXFc*7iiMU2BPC1V2QD+*2;N75].%zM0u>T5S.+57W]dLeTP">NXx}WLR;KA%X-r]"0FTKaH`RUM*bhzTv^e3,di@aMLQ|@^uE076KZJ3,&yMc.|"iI/MG#kB5Qsz$pQnL+%f{`a<502:0lwyAh]@ZH0^qNf(`Dqq8;Z_+v&i8
;+{;>n[2MwA9GKgYti-bn@HP&$]cZ;_qS?v"hvEtjG{?<*[(cFs[k?)*Ga7[}a:S?y
k^PVrqk/jVJ(hs%lG&2C[@"Xx|P/Dhk]a]&R4uvU.V#s8W,V5qS]D0w[%Bex!uxU8.l[Xd(
u(v:^$s
_`^T"AaL.y_dk~$7:$)7%X/SE<6SheUic&>0!.;H&fnK=tno[}ZiNvsuWs:!U!h#Pyd2t8l;X/+dfHchjX&``PehPxS{iJg2O5O&@4a%<i2y.EU66aC&3:df(qZSn0cF8mqCRmS))H=6D6f5:*TWAZ@)xmw@,A2F:9gGhgqCZ!HV`
2|jEGyRSU~CiK<"n6:Fk[|0
>J=veP^$S[8ahDyTHiRG1#6{4k;z`"L1i~m4jK=]j<F&)xmC3T>KlZkJ
!U&f<8ZEA1X]cAl2$ta>Om`*&D2+;ySjV"<R7u@,3]erT]59E
CcL&PJK2t*{
>8p]P&"%XP~nn?0da[}u3Ac)
(Gn/St8run0t/4;D_#E0("M]>D/#sZkBBOJjC.HY1#G]Xa<$7No
_r`LP(l
Gl1NTSK.LgQ7#w
cJR
E15a>9}o,^C6P54L46+);M.vBDQ-%uUm_[{SnTf-ED|wVa0n0V"h{$1ops1"@m5a:0zK*
L1yCsw-tjG]x%0xw9p7QylS:9r?ae4G]=T8&p+%fG)PjJfiZ)mwO{g*!$9{r>Y`pTS`8J,^kW0gdN7D]h7H-cYlv1LDb}Q-hEZe_e5N8x3?
a[I*g8EPvuZ6862(e1LPaS![}T:30eK>cB>wgOm$S3gjb1ru!qS@ey<RpaNO+pnGbxtXoo_!E)kWR[By~3A_v-_h6+7#FFZ;P!I$t:dJ)cCAo<x5$wf0|>YGt^D`JiH*cYigQ:6yT/ASju3KA^$kttR=5&RqhAm*(Zp#m,>UkJh*T*DT_Mj$z_h$9[745W6>QVg/6i{0cj."PJ8b{0qFp,ZUT0_@l?,r+jU*[+v"TYUrp)a`Bt3c_*A55AD*-8X$aX6?nA0I=A}-V8J6~FFCUk/ZkIU(g7*.>^k_c$C/]/<`*P^+*/
@%F:GK._JgO<tH';case"ka":return'"s`F;h%Z*hoq40n>[57d-gR)b.V?*uC0^ZkFO_-ZOcJ0&)`V
l~1AMqsy99TI/m$nb<.Y`i0R@_Qb)f=r+%".6m^+G(V(YfxCoHyqg.1tFEUuXni4B,mXU5g^K;Ca"2*wRLY<3TfUx]@cVM"j1,B./lULp+?dLO3|</B,5>MDV/tZ9>Bjp/`LtHB"54]#wwc*LTmzJTlH+`t5">qAgVXmV8N03//5TiH=bQDJ_:rdkYek(
I;tx7
M-KQpcjYjwDvgtKp6?Rug
Q]BJSd4&FEmr?G1&Mbz&UfplHq
,Ex,;n>$@c*vwctCpZ?Ykb}DRr:Nhd@L2Xldw8&V!^;(ghwv}i^a:&2sj8yXu.jtV7AG;J^,.9G:fVv<ntF79"c16&cFxj"Q]nGCZfkp*K!V
JpyiT6fP&Fb]DBu9Iqb?^u,W6/^^dO.#p:fQ[,Zs+e&5vT&}A)8-2@Uq$XH8Xk_74My`jUP!29Z1lw8B3BxG@{^sr9K6AEWw24jxC)=|.?yHFJN!v0#5xdmz]g0e,
RCaWY/g{Gx28?L^6.HW"AW>C+l,rV4)k,Wl5+nabmD$jmJ0-G4u:F05!;#uVB.:Vht&L+pfqs{n0X5[V!XSL-,&|SG?r5l#dP4-gx~jrAGh|=}n}4wxwR@TBxj@"y)(2#3tgj$ABU;vf>4f)A~yi&JpyCjhfsr<,V}>!^to2?6ofpX:[^CF<HZV<;@GgZS+JE}<-X0+j`(39m>)(q_hh/nV`2qf}l5Zw
8s&/j-?usB8TH1c(-.|ZN2@UX@!n?e&*W%/MOaY4_/y2hAx@m
mPJn_K]hEgs.#mEJ@#_-[-BCUfd.=PF_$5~.JKQo:V&9PJfPefBO9
-*>i.n!-7B?Z7fD9wd6i@S1ad^V1>g&dT6-agVo.v!f6["}Ck<tYcXK!%U|naHP?3_VxiBy.&5:x]F>kv$)vJR05/N~&{Q
^]pfuvB5#GKjk<#y!V=H,GE6Q=/xtk9MAprA?=^s-Lg0
Jfx^D-rbD;lXTUE4ymh:_B-OK)%$
kP$,^B/?lc?Z-MhPS.sQ5M6_BVR}M"`]RfS4H^W[sNC.[o-Bi3^A#`2?-vIAK,3``U3xHfxQH#0g5H[n?a`#g+l(=s-*"|4XTy>[(|JdNr2<P0!./&-(s9st[Pa[=fg45lu%-;v>msq5D+[K6YFn!MPH%Gx2Bp`,t`]ZoVP]R]_%,zdpn`:PK]HPhhvr_Do3LaXE%p%fXTZhlRL|/5uyg~&CyLMhb6ta6~Yx&#/&!CUejr`@L^qFOr0[/P[[,"&|k/u|BBf%:T$DQlrBZ!b~V~]e*CiWJC#*WG:cRw!N;1XIWH%T_3;6A"tAM?0]&#C
<XxrJZ#,BJpuptv!Dd>5(C@G/xc9UN^HWT>6UcJ(iKD`g[NjrMVN:V<IpBsrYsEuc)N[o>R!%lj0p6gHH)BdcAJl?@ig=o7Y?)Izg;>v?
2;#+V8f_Nx(06}.P611UE,)J1P@1/qje$c?Q(bi,<G.FxQ<-c&]p,RcOG|AW-)*RqD?1viOr%<eRjV>jV~hOi7sm29)/>k=j#VZmON"YK"*ww,>JxeH{&R3Dc/6hZ.EI#LU4D3i9O-1q:$gtRgfl.V>XOSI}`7qSLe%MijB+C,yZ(brQ%w,=%iI_vreNyJ1Fb)9([!*-?a:YpG>j50Bz:5:#I`wq:r?"p@$Yuq/9#gBM`gO89Be"%^HF>9ET7gN*I?b8PA9qNue@&$g"&1epQ6e;I~$aaJ!mSI@@?.Ji208=S}7sXP)SQ)TpME8HcVRa^gS9]4;3uCrwG=@NQT,z`(EZ:pXz-rA4h4S!p!oRiE;sE#fW]`]BHS!7@=(AC%tXu0rwZ-v2NyViI0,2oN2llS:Pm!HD)]Be]r,!q<%X[CNeVZ&hQSen+rRm6!2c:a$;Sl*di/bQPGOjvPM:]?GaGySYz)Wk]>;<C
!X6UAa*&$C8n_fo_[PxdE&13lIr7J0F-8.wq#PjfZ-S^Wd:TiUW=
UMOg~qr@]
aapHqS}iWQ7MeYsf@fu/O8+OvJ/OEO)Q7yvcL&|mtPw#Tm09xIoQ26tf;Hh;N_=3s(yjDR%wbJ-p>J#S,AQS_!
sLF7T3IaC*,!Li>:3c/!Ue1R92qz]+BLxUhfW^z%;D+o5&S"p~[Pn/C3O],70/#(GE_^A3[J8<lp-7NOv`YS0aF"8~^6d@jQ=;YGVy(92sZ|#cgXT,a2n@>WAO)PF{X`*=$G;mu0f2c_gKk?N*_oB%2eH%!s69n"sRQ""yAOubZ[;hJoJ{qXFcm[X5Py!C8
%o?l+vX?W)PB.V`AOAXjck
6oS=X+KlQf4LImUO_LZ$oD>
B-SZ5Yqf2uBld"+>jkdsT[[&3lg7(X_%?a?`:&O1{4Q:SEL$-WN$^`xq+"$
d
C9xK{e}Zpv+I7R>GgJj[`$9qPLdqV-$U;0F,FiA"UPrRhC}
Q4i9mo9lW-};jKFU}MMhZnpwLHPYP*=={/-L&TfMnRYZc9iv%QNQ6@Q?+iB0(`I
+ml>5K3jVh4CKARJ56fqV)
qNL6`IHhYq"GKzah"%P]<
R{pW
1?amO8wHi3>;XWu[y;}nAH8/o1(A;49m6<G+)M5,B;S^XpmyTD"c(nB^)Vx2t;C&;b;%
jkPA.gozlsSO^oO|2peEAij}[b@7qH_^G|BoX+%m.$KFL=.P=z5O0Qd3>!kD@~8Qr$^9I?_0&&euCp+8%2*a?m[~o}=aig5_ciZp"ng&u]y<b&4LipbKu*yKu:p8xzVH7{KuxR<)lylsAp<
Tn>.<rJQh:SQ_N//:GJt+Lw3^AJSqgTuB?f5TX4:v^Dj_HC2"lg".pqGpidV7>F=CN"11k/#w.3`87T2y^*)3B9RVlV#h#6B]X245B5Y?=2S)a$oK64|6[:6,Cw]k_hG1<1]g4_]5bETi
t77mXU(6-PK3FS@W_93aQ@owk=)&HI2Lb+<Y;c5cF7X)%PBA7U
Oe@tR)CFZOOe&hP6&mw=
4SAG3[T~TU6S#U4hr9BLb1Jkj{3]_M*Z/#ahVC(X)q5~=dAj),ZBTY_tq[gO+&ubh7@d,H6d[hm2!)h];qQ=+&$5qqi`QbelWPEiJh
@u,fXtk%:Fuks-SsE]@B+^j:HY@p8uOO7g;%![sxX>OyI
7Bg)~]MTurPNc^+w_$_0LGGAzuIwgebbx8/PWx(.
;[1/XB"2tW+5"h1{LWSd';case"ja":return'%Zu@a:{Z[1*S*mc#x
YI
@#`lqij`s>`75yWD2ex%y/,J&Hhh-m-7%cOa+~#WOZYr%/W$,B!v3j
[p1m*9L9Q?-k+pb0e(!jrw_BtpOs{`|nw5#7y@:N`&ymFRLDE?6QNvQl%iISOJ#LRH=tFB^&Xcfn^h2tKK+MVPQS4;{6|+yL}rcqT"kHWXu7Jx[l=15&K-qw{p%pEl*^^-aj;uaDV.`w.Dk:(q<nmn$J|nmnXqJ/a>jVy#w=N(bV=Qr8vyN0Iyc$afAfa7_1-
d)"]_
IM=$d:M)|&?-Q&FK$s{n>y@a85+iG1I4E5pc$kH%Yt!M&0[MyDCIbmT[fCD]Mfulx?$&_rHI7iRnPy&Qp_!8M8~q#$+a2s-wHJ6V%@"*OB!1S>bILBRSFrDar5{e{[6Qz":^$q<A[dfx>_mFDv-S(?u3RtO"K<>3x:Ri,xa15cRHJ]==~yC*]o,fXz!/"Nvr=d`>wqi7FFM+DS|`jA/!mXP7PXg"DTk
g
HJ_cbmCO<EE;V`Y6JuBT1lm`_-stYvvOuA|cIbhptDuQlw)B|K&rzBXG-,L.C*tv!c%LbK]-BkxV2#=(Zm*=Z(T+P^IP5noTIBuo[6j5|0yN%wEJ^A"^.9cX`XkD54%)6O$kQY![JJee
BGT`JFkrd@StbgoPvC>XNs$V"7VRaItwC])Q^RCbP6,%L)mNLyLgtc&08k0w,=imE582%#%m"#NQ@h/vO78-@;u@RcsgXGaPBfxClEUj>83RH4
vl8#;i|0Aa
={QSs=)9RQo;4XGfwJ:qXU,2:WC,>EXbyNM{DcBxW/SOK!EntSP[TSiGAYP69U:jB`W7*4!(wNF4M7=ob[@A4m-H[?aj,6-1kfE=KCnW-0AM`<u"h<.0x9"<LA1*7)Q{,>2Ny5LA$:J;Z
hmAw#0$1.AIMkRuHPTHNv"tKsL8}]M>VK3la*7"3Em]Ir/ln-2f6E;8d$LgZ1?8+P}TVnf"nLzz)xwL2rdW4&RUE1=nFoGPU<]?KOHjK"eY%Nwaq<SXQ.Ve9=c!bZ4=g6l0LfP6+hz&s"600QYuNdZo1CfN*(*rQORni.e+FWgX)g}c/:9kUX!LWs+*3DY<uJjpM
)Z^j.WBVv"A$#-@xu>hp`9"W#
Lm(!tiv1,H4Aw"TLLez&9FF4n"kd~y]j$M~0yEh`%As-57FiRr>sUxbW+(Zdm,]0"7+JRI*BWKDJ/XNN=Azr"r")jJky>?-]{$~,r1Eb&_EnZw+=mCW=nRL`de3=IUcA%Gx8"2_1$kGkz0sGYi*O>Uq46YQDpN`,ySdur9VonN+b"+eKfIt%hJ$L&$g&/i[t(r8BLh,ed#>BL5QXu6*_zBJpA-1ogcH[Hfp7dXU8u#"#W2zx=+f[(%kT:djMLVOAdq}KmM,j`^I?"x5a>,|`B<;x(/Nl]x0GfnN^?;ku<(rGs`7b$un-3q{l2,=/~&#BZsiDDO`BUk/))[E6A4
l{c!T|l-&0H~if%D3qS5Yx*J_Yetj#3~s;Qs@TdQ;LL&yv2RI]^:@N.L$JO3/m#m;%fyXG4d.^^}+|MTe&+u<.2Zy^Mk&~MkMQo:c@.K8o:R[44]cp=PD@SRIulPm(9Q@QF.kN4DEl!&h<2oT%jGi)v`9Zg|87Xr?7_^B1cb5d?J%.Y`!VKo*BcADI)E;HONu[2Qa@>6cn1dQe[X[V=Ndb1#;3XvB"4#s91k.h0Ao{rGW4u3kXSD^iJ}CqBP<m[F:N#_m{aAkd8FvQ>zMQO)rvlcFAcvBNPnM$wa$Va`,[Q<$z1*w
?d@F>*@g@x_V1g>66bd56aaPIIIk*AR:_v,tb>x"SO)J1-[o!)(8`c]OazH}5hjSU
pfx9*%&9;L#GQ`8n,"O:b##CgT8I-?OLiUG;sJ:Vo:F8ME-KBw"QK>%9%*>+3d]T&~%s7xP8mO__08q8aUdyhhX~1U^ry]-^,Na4)X!%0cn6#8;t[uTuXvP;[WYta0$6
2b:+IZOcPO#%v[t&W<,B&[0+6DN-s2uTh={/)j_q-8fGUmR^tPkz%]j%I,]W]9P2HlN;J4Jp+m;`9U?B;E9btpex-Q&x/"L7m<lX%S?lv:i055(NWsNsYM<TpHhelWI!%7Q#pl,5h*j11AdA)MCCB#xFUWnCy?J;q]@L~3TfBQ
vWw*Nm_9-",c[uh~8_Ku.&Q4Ocko%8$95`A%TqEN^"m,KH97ZLRfjB1lM]RK3w^Sx*X/t6RIS
r;,tXZ.$UIg0Ge?S2VGL9-MOX5Go%Ned_2g.iw4Y)4xH33mr<JmjEQYcPYo=qk=`
`b{^|EJZaC$yN21
RvgwH)Jlf%/!09q)W=(C^EHwu*z`oY)NzjAsQ/oXU(he1qq[xn%QDOh"=(my$Q9+$`8WY./`{$xp")(g9>Tnur_hhWJqF<tdr_DDMjli=K30LR$!+fJ"T$2"8>dbjA}^,nRh!#Eha3D>_-
-`4%G%a7Nz*c]Rtb#qy|&=DrYM6Hcf.bW`jzAX87O"ukweNKSXmqLzeK::_;@t>BVXcZ%W&*p/ctGkw2qTQzWYauV-nL7}O_mKJ;.ZX{JE+9%"IC8g[Lo686?e6j;S@ZO=Rbo_MJ*OS{?#AuT!9SV59^kz+7Cakmm><U[Cd?o:%Y:!3G7@4?aDhnh672D.jR%VegPS+vl.,05S=:6LDn6sC`$!Y65ruDs[=DNe3~HT^S(LZ4sU:HyqLt"DZz@
>HKf*My3aVVdluqPK3:*!"dEm=pOh"pOo`cu8@lL.?xbJ40xSgRwCS2M*QE]8f)<u?+oijHaO<e(jqD>Q[s)EJ9;%
>f2!YsB&R`wBXj^9L^pB1acA<c%[5/qKjO]+?c
jVP[1rO1wdCf?=f-iEX/./;3dDZesN~Unu2hWa,`96mwcQp"I+$3NHqgKL{hQss2#
@!EKl._WyHpRV,<dRn^QQKrSk.r`.IgcR2kp$XxOYaOUj3AA6
a3<SkZ*3!v?V!i~N1m0GCI$BnCV<_:{4b_K;BSl.i+JEu@066;%Zrd5?G@AkO>
g2E47-C:%B:~.u6&Bw)WW?Zwt4Aa=Co?;mL_l([8o1_y6x1#B^H;jo+F0;+koxSxbPYIJ0$c@6iPX
tLD&s/<(HTsGAx1t<$UD,zy;UtNSjRAV9Q5UDL
Whx+N."(s36f*xVc._H4PhNFUBu1$%6Nai1&(UKee-bOW)d/7::[(Br@gVYU;LO4(4s3+6"1&/(t*p6.yt4YF`,+{D[F06XQkBD6XV=6R5J;64&AKQ>2>tP`mls7s`6$1"
2tNLMlC5`4.b:P+)+Vn9^v0Vb3fbFW95cwHPbZi?B7dgGkw^3G6Yi~Zzhl?0`nEFSbm&Ue+|HPZWMU$Ny;C*af!hpRJ1rfm=7xo?_
@7NjL_!I';case"zh":return')UF09g".W1jR|GV8bdAX5tDvSr+_t30Cs=Uo*/!"~][&v8DU;8u%U/8jC/i%!E1K5pU;kD;tq*m"@_
imDm#MRP,CgMMbeX1~$]BbVa]1+V;6o6ob(PfCXo#"AtT/ZxD-ha)1biIR%gRAkHE})NPhh1_hdtnaleh7NwOcy0v]`B.9
g3U)PlkPE>(o=eG(Hx[RP-BEHh%3T5FL%!+S+AUd89@LDFv0~KLk
:Q8DRpZYm&n)aCfb]2y3AGBi=px]pVRd.UW
9Eq>CzMT#TmaB{-E<I.;v)ZmaiIeo41{w#%C+BK;T!a:)5
W8e[Vh(Ogp^QuKBMEc3
d]59e9eBMj]nOs>%_t61v
qM{$w@6YD=3]/j$r^hK8k5JH":JxGIdiv5jx;$FPTGMgE_V`_lj/L1_@+^VnP<;.w(Z^?&)?D2C)##+F..>A3F{Z!dfrPh%jiV
6>r4H5BT$~UEiEgQf
$,Gk3Xkcn1oPQqG!Fo_Xkc@kAZ_WkCqksV0r`Mc<[L**!*0lHcXb[AM~um8HF}S?
;C}cNAUN4Ox%R5v]Z0zOU89hbk@

R)&
h.7BZm,SN}X5yN:0Fs*5PpKs<Ki"*9RU*bLnCn[Xn:D}pD*Zmm^9i:lj0B6KAA=ASH1nd;T-a1y%*1/*ph?~,[&:e-k(V9^E-CJikVOOlX
NK#qVq-Ebay5N"P//;oo-_fQ==,KP(XVc-1Qqn-&A=zN`RS18Wf$3#5#6Z]mce/E.2_C00o"m9`V5j?"^x6OTl*[a%dp>Mh"lD1@9*S=Z_X/woy][y_=/(Ah4vL+-<IZ1QQU*p{7Q>L[bE-Y+reZp)z3G`6:E;caEei1E+CUiK#F-l;[@p"HWYGqiL.$|7qS;e7b)8&CedBD`QNOy`i(
afw#-8L-n"kmQsnjZ5)s!/.~Y?B1ggEa.1szR:`Yh
+X%gp%XmLz5.PxE<dL51,,[SNAsTcS6u^EC%j=Mqmz^-r*q4S@v5z)8vUflt>]LtfsEA]JD>er,9lvk*GfAg!-f$m:jiSIwgtIm(!3f.W5D@%t^!e+XM&+I2:,z%,0sMNGxwdv`G?Dx1FcwaTFc|C,_mxhQWU}Y7*iJ$({"=^HAtso)F<~V~Q./s@*:x4e*qF:A$x4&,`}./iN,5SqPD,8NOfiDUh]LWrh-O,(&2&wSXu|Fk.RP0MQmM@:5@Fa3an8XyvXrF[Yl5^M;c!],%?kcv-0cU#T!M$vL@2{rco46%TPS@Bi5L.V<bvN/=.Cjm-Gt?SgUe
~"[8^m$SZ&,^=r3a&CXM[gqTxXeRnx>M*C]3g-AHMxQ4i%B#-*
2um5vSS;N%jO@.cdv,/7x7Im2f2KGgwN]ft04jF|6-l|_;Ft8BVv8P
e(vML)9`YJI,{fd<R61DWx5vjt-w>@NmkYjp~_`M(W[M9vtxH8K%_h>C](DRb6W/LjyN$y*CX13K<jbs,3_a{lYM5v*&HhL=85f)ygAlfWkUKPUWnm`obpA?y][O/O[k,!9q{lsqyn&_~-X*=PX,uFXvv2TK#b;R%PyFq-op,GMxT3{!oY/pP[?(MH1J`tKP^[10tTJO(l=:8TH?~bJ*T5;ab^aM)thA!@*^C-{!uVo76hiwsNT^0
q
HVZPJ;?VbQsg+)j9_BlS]JZs:eA5I&:9z`7rP;`2@6S-_;%XkO/e2E3uUu~ZLIFlB[aphH[r5-U5cX-`tkT.po7j7`^o>liI7Pow<qlvPoMGnj39!&s;DMs]p/K_Rs#w;*$/P[w>jbFKqv]-yBDjwoFYs*+@6Q|1QtKO]d?=tg^TQO{LZc_$H,}.P
Jt.t]";ExZo!7n2mMO~LXGkobHi=xI=6)3dCUcE"i+`nb.!Jp33e<2pHohybX8;0A2((5-4X/S[0lDf/%8[MN+sFx:*@Z8pG,)HL=he=PN*O~%4^J"2(>?>h^b_B*D}uKhf7+>d,uc*5Tm_gf7[I%xAK)I.b]1Fb_Y!p^GXbN-hAnxr7:+1=e=.j<glP
RbaOD26DtJ%U%$Ne8+YzUC%sQl#EbU!#r3jfV3yJ%Q?spn]w!&e%G1Vf3g/9_5
{@?DpV>po4gNE,pO~>I%UZBxdN,k/-9"|c_Z`3nCv(:2em-]Y#4-KZ"ksHjsg*E[BJ`m=5GJF[k^Xe@n4aytvV]JsCGyqB2``<@QS<aHx!y=+p-
b-"kld"K2[pQ2.7sqUvNDj8sKlRe6K^ui;H#qbzw7W8XVL"hb=cZ)-O8g,pIpRgQ/v=`V_Dbxh8,?QD0_7)aU3wIKGoLSZd)9(tXiFd?46%AX8y4d>scURH:5eH%tcaSH
6!BYxR]sZVmxVTj$tY2
rD>?I(WsD*Et4Zt9HaKN,*Iqnf}Q:#f%]KT3cfi_QC2LMH2_`.GH?!wHV-~TNN*XVVr.Yhtn=sBi,a2?aB(#S0bBU%_qJw!b5,n&L%A1=M?D*:C3ulep,$RL)0~CYY/x"gI9ir&gmX_!2frtW<QD*pxk+C2RxO"ZU)ZjTPEvyB73pLmD!K>AO+@^GeaR_hxG@d8";b&_Ha%,@FXB<#=S;c[6?=cZE=-p0H=f2w"vD=Jc^C@7>l=]tB(0`bZ_`u=a0p/friZIGt>l`x#xhhajv`yDf:EW(kXG_tAmw7_46(Ji4BHWl%mx=bcH7AJ_eu"^4swEZM`=6.#ieo*AGWB327K_`
y8hT[Q;(plr4x[B(bod$7R{u_]a;cnM<R(r=8fZyIT@Rqd6iAb`3lRxL#Lpep;_f5n/>NFY6q7"xAJdS1L|JmUQlG)~##X|!"RIvx"ufk0894vWa]@ZrwXlBuS5UXWp#ZZ
<PC03-;%uPG]Dnl#@?3.51tF,KgZ
T6uQxex2o,$Jbh{W:N,bRsC7w9qSQ<hEE],dUdgi"^((7$)0s#Z$F?oqh_y!1Xpc!G2>Q5uuDi[i"2LKxa/O6A(dCW8QY"V2j,x1/';case"zh-tw":return'(UF;2lQmt,;f3)j[,@2`nw8jMJW^Xl>%2[nDXUSQ3Hn;/g%A2=u;#/2Z2
6,8dHUT
UMc+^+r)Bns:)
8-3/iNi!By*m>a<s@T&m,gNJ8kzxCT3^`8{v1vH1IDnvK6_J)q#T~WHkHH=E09)^1T0D7[#Mq_2kKo9p@pU-a?%Y]p|vkl~(/t-K[FkXM*I,ZXi!K5z990~).iD4m9X`KKMp{
<FH]sf@>kvhvo)/w{?dmrG.t8"/IMqdc]8S
tZI]B<:M4aI=#9Nfio@_p^6=!mMp!F(Rk0YdW&UUx:Z]]7YsO#fx:7-
Vx{
70ia#,$q4SCSLX"
m#aHDB="9]#[HBgd4pkE!S3RJAc/+o{4O993kJp_?>Bn9vA@Eh#`8[;YS-OK|N!^B!HK0mRALo~j-dk6W0*rwd3PWLr(1nro"^j-u;)l]wz)&>Y@+mW0*Jxa_82"66GS,cC>$i5S6Zte:`pHbIMpy?0DZGT#
5Lp46YripqI]GnxgJlAMiBU8>`[hT:kqqRK[@,1uXL%XZb58^E??39*!;O(skmm-l%r~GjGGSLL@>/h#!_53<VarLdW6uoo#=,O8ryrq?*ef9s1{kHgc.<4K@(1Zh!Acb*wO8ka06LBG"=n=A(e6`SJQfaiP_>l}?@.nLNyPls_J`m^;;bnqu!Bc%2^:T$&t[f57M
TfauE.Uz[jAh4^OH]!,-vyQ!$.j=u*GW`7%rV$BUTl({w5q%L#n)w,FW#L/ZG&hrv"iHsGP_>YYP$C#X.5!nq=t"<Xcg`b?gC-F#I/]{tng_PQ3l/sXwD^DT!8ft%8ABo@UPx-1&_XbL]a!ko=Fkvx3cS=;b@8ZO>K<V;wM:t!9h>uG{u*#Q.<xpID,>WL!81*q*N{yS6eF)txU9*T)@&-vgAgJ|]tB9oLDV0(OiY$R[MR!%Mo]ljsU8U_s*v`MIR^-L;m
"rIIqK="j?Go>!%HTK@*an`HPaqh[mF[m4GnRsp0(6xg,na[]x_tSsn8)<19vyna$!?@OjCGnqnxGEv>L8_@iOwgf_
#?b:EdONs0wL;}[6kPSZvs?&e~GkiqvDk9L"r>e)k6ytqx3n94jf^A(v>mq~ZLJMknNEWD^+g*w8y$Q_Z`d?]8FYU@lkW1z%vLHX/$Lb+5D??GO?,E+dTePL#$LEd_o4`UB:-6af2xPK+Q&JnIH:b-K/`ceRdk%])~wG5j,YLe%uR`]/XU8X
wKN4h%TFD4#h@X{]^mecz^ztMo_qFPi>D6UUF_X"G$*fD;[==
GM{6EmytclX<8D:$TS2
tCRfmCJ8>lBJh.^ixa_TkXL[W=5;.x(!J[ur@6~IzD.c017w[Jry"h%i@e5H6q+mJABbsoP#EYFdU
`SGSNtQ>>yQ3t>NW
qgZ`5?aDDVL>31LnbAN"F;EG`hfH5eB&[RA;
JUTpn,4?#ccsDhme!@Q!=A/tgJ>MPcK&m8Kp,!]w%?*C/,@Zbfe5rkOE;aHkiMby~bF([Rn[md%9krotYS3XUJA:UOvTPiD&DfteS+p*Vo#=#X&t[^n*xeahlL{dU.{TR.huGpvudD7%hT$J
Y6VVgvFurn%b)tRL0X]cEaZ5*fWf*FpL6tsjN=$0"n;rt_&$ZYF`39,
,NRHaC6{Uica/+qmr7Lq,:kYOh0q7NI|nI/L6S1?qX+1Z;ig%+*Er!mr&O@$B%23kRLm`ww~&o9O2P`|-GdF`larP8;Mwg=}+puE(l({P|NE3k8>bFN8Kqh(KXalJIL`t=G0M>z(g[:X9*[]$p!&"?m#
f0gR++Gr3l{h3).XTc4jlBa<VyTE%L91^4")_gS/mN-`emJoU3rSI4uxZ^XyhV*FU
mLEpL(JM[-e%H3TLHV>0OyMgCE#VmXnM4t*)&yt5=R1oI@q"9/19,<8UasLK2/6r69v+"H2*mdYR{KW=od<AC=[%:9GX@TX@RNwYC#F9o!+WiQ,<@S^)lBMcu&:/_4J(bF$uG)Z2&%][Sl*T*HOgLfIW)wU$SBq0G,u]VFeT,.suS-{!qA8N:Z}@pHhLRbT(=^(&E5n08a_R>)FPm9H=a_9Z
Cn.&C*z#9g#A3"-e,O!?BV(2x~5OibS_<85=(
_p%od!GjQy?a.KbsE(<$k2-;d,0hh+`^c2;6R#>Ho-(1A9["B>Nj!<*Pm}0"cF%,:aqb,i#{@]p@E9pXP@T}#V.H.DGmbsaJ>nsep&/~p9KHX<)~8?2eMhHyo>#YH=!R[I/}IAg5h7=(hwc-"}e*
I/l-tW"4QGRP`s]j{U"P|4@?N<:LGd1D3_zbqkcSx*J5TO02hgMSNWzQ#-{ccqR/Lhq2p=_-%]D&bJi_XuIh?$;D2riZ@QvUhw,::(o1w_-_a,{(aU6k}hMdZ&NIaxZY";}N9
*3y.ar[]>=cGm!dco[m
R+{k2ba8:uCI!is8.10yxf/1mpkn:LqW
6(3KszUYmb*FoE$L@r(4&<YH<MSl[ks8dZE`5)"!r&qg
(3r1l<|3T^~Y.vPt/TeQ+`o,Pc1[)EDF^C+Sn,cn"Y>x4M$m`wW,Fe0lJL4Q:P1;Zr"1g]sL%@-P0:ZUqwg(au4(AMj:3*?`aTxU<d=BfAgLbi<]

x#}Su)4oRrRpRV`^Y,D@).vV8DrGM^hmGU:DvwIAY1}8.hup=Fm!YXCVw6ohf_[/JAcy?xmqhtn$q(ITJO[83;uP7<+_hLtTA&S>&v`YyCBb!ZjBfXzm~n;D|j/X@,,F8[S*})_e788*_Ne_8uZ?lMziGx48SEc!f&V$-7$Rpq9v6@FseEc<t5pnjjcwaAo`BTuk5:h-*X<-#Ccl%[#og.R"niYC/yk+zF[9%43>^dv&bwm,fd2b:DQdYI}iR!+<wbd@gq~nW;NB*WW9[`DE75]UuJU.GPmqah[94_<oB";Csam87qXu^[8%qCXj+?|NK30*
6%p)kH:4Q.@}#y":ZO_DhtBv#|MbQC)IA.KG&8JcrIJ27DZ5K<HthJz$*_8rUHkPm~YQx<>OG9D<R-f(9IQTM6x+V@v+"byQG[aq$}awSQ,@';case"ko":return'!Zu6Kg~Z+/dS*wB&
IL;WbOI=j9DWwZyO!C#OTI-p
4e_-D.VN`vnSj0MCi8fIIUtz"-Vwq[lJRC--^_KKo-DN=,WjlxRT7I$pd]$5bYPVYfw"m1IkV.i8K
moKS<x>Q)garb2o^ilUPmi>
#u*.=0]2Ln3rh@4u8Pt1+3(54%McwjIYTM%g//E1[R56%0-U4r@fFV@x;"r=-p,BgKHtI3)qF
9Z8XGXT1;r.Vi8RrV?5vLo_,qFOwWI>9j,DXRqxq,*[DxkZU6ZQ3d@9(xQ75nL=U]SYdc<ehNV1
LxfvcD]MtXM
)oo@5!tFDGQSo7"WemnmBtz;/f?f*&j6`4DgY/~HB<PJ}mtjy_|LCyK04os75>Fb{MH=vbwO#K)X<e[EzE8f
Pjdv#3;=0J#T>!J[:gsb^Tk/v=m:aw69eH"Xhu@d,5l*01A3!9IXIPlV`-jsyoM-0vjZs:IC+TYb>QL*by^Vhf_COWoU31f(>QwMpiTKQ<w>hF@?3$=S]v5]g:iH:kp~SYI~f2KN82oQAhhu3*V1FCaKL10^jAi+Wq.>1HQ!c3S7qONlD5p5X.g?H`P
@`bU3@_T^F@J.)/K!]H-+j@SUY)X,
`egq?!xlWomk=e=ao).yViJOoq=0!GXBa%00A<9g245=H{&`BfsK"xkWJ>X<)A<gL+*
^k
B@]xL^.B6[4IU`8U.g6EHGGXnF/`+:D4EUbSC6T#Jc/4nv"C}+S5{u"HYT}fOp3#l(`l3iCJNB+(wyAI~f7b%*,^&:K.7Eu$q32Q9[ng8BdTFThWo9x^:#iN,7}h9vkHtAXC-+=R]=)^GeL
ku,bDJug9^&xo&t&ojYeCZl0Q,UMc/[A_NVNur}/mTarQ(lbtQm<i7`-s
r?ZQ!=dspNVdDJ7Ka&gcg9?h4^/"f5,XAU8oNIUNp-Ep^p.Ae$"Aw6(,")_g&h(Cl9Y=R!@4S#s-Q`:;B9_gOS?
.j.@{mh&yuzM
Q6Aw&&`6FK->6(r{Sr"g9,RPSbqHJLSu(Z!Qy[&uvpO=Gc]bKV9=Y$MO97O7^f2[.7<CN?#
uq1vgJO($JbI^AB_<jOQ!SyJ-Zx;vJ$~L9NT(XuOq`3f/00t$yIs[+
/yE[{neSg/)8
FmMtum:^+XwJ2Pu4
Lyl3uC,Y{6o.c))Wx%(!9[+19O);hKWpvMc,G1(od(#@)2*Qca|[_EG>?b!O
>>xq@f2.9hINCnU0(E;LlNFlJ;V]Bjtk#`y$Q&irF<R8MeU5Zb7:-
Q
Y%0oT/`GuP&tsU)PUsxkDQ6A&n0xN7*ds-5sQ6okq>q0rH(K6R&NLn<&U1g=,XCxdU!2C.bBvj`[$E:kfhu+dhXy(3&p2MV,K-?`Wmf9P|($;t")#!Su95JS+zY1U/^!#&//je:&wP424o=s[N9k6`0jN3lCgC/HR9,kZX<:LjlY_$e|e%of8af}V8WC@3A%>;DnE+bN,X][-lU+A}9~Y-c8+
Ui?#s
s*FW3Dw()vcRg^1`;?5o/}H,`1VeyF^3GKgXJ!yA^aB/4}eBOur)rzuU1I`5-@<CC`Ek_?v-g1`GtZ@2lILTC3D<N/QJhtMD&cVJlv8#y7Ug_9JW4y/-PCM7^3]KRv7njHPl$CYvf3n3M:;=:kLhdqa9y$IT)PFNI@EBk6P15c>MOz[VY*c~GO+CQ2G$
~,-xZ"r8$B[+XN4^;E[T."lvITFV`/N
Yod%Q?GwJC]Q"Tr%^@jys/,Tun$N
EDI}h>t:=AQn)f";6|(.6bC<sDF4-U;RKcG?Y;!uOX.TyzjTEf8%A~(k)"rDLX;B9ipx!SQHsd=2RW>E_<@*nR({kfqP$1dK9fP>V41"KEj%A.kx*QS:qoN!1P7+"z;=E}+LTphr6)_q4W9$aY%IJ0;4JZs`^Mel<F19
h?|t
.fYtW//49zLxH{pmD`=;!,[P9TL0*l3;GF<ZhJDSmX5CZGSn5IXkKn6>3U
a^K
;W7..*L!NL*JHKm]#NMlZpR
g_YnI2k)jeh8Ff8f.C^7Es=*kwqC>Zmh.TX9#
FGnbBf!<YiKj`r4!eTR%?B"v;wL+Iv4ZK^-$AS:;e6;H-G+HV".cPp/k)i|Cu4Yel%xq+nXS)YwW|mJ$_lHf<?}[E^LCPV.^v)z
=6:>cGNku*|Y_WCJ{njW1o&Eb6q"kxz7@P`;y&!F/X@
QL0!AY|&v0&^SoXc*gurR1^)cPq)x)s_hn}M0*HfnNl$>N^NhUWbU_.JuaVW1"4WA:^7-wv
$n74ls(Fgwxq@8.kTNXZ9F<G[`j+J91(5?u00+)RgB+P#(nV/GNsnp14:JT#56l!OEH[.w>2&AgaMHYKaZ"qdW.(
jbyVWw6?jAAQe.$=#_LyO+rq<BtCi[=Lk@
@.h/:f(=y7sD{-)Jed6P?(?[f1Jn2d95J$X&5
0k+?&pp@P3gIX$g[hTR>VZXpNE1hx#V=Z<9t)2d3wyU$Hh2eXG#[7KzX5c!^ufdw9t83nBn"_^i^igv.r?3Do+5?Y*(B@IV(d;mrFqusoiaI[l^KkQ&0hF&"pqY8E#Wp2RBaR!Bt-Hg1fdUP"Va8;!nu#OJ+
XHigYfOC_l2p"

WfHZGUH^us_xNa(S!EOYi5^
Ea&h%R+`?2QQZoUtf<6q+c[U#^Kxhs~CT4mG&^Ve=dI[6eQF9Jf.{DH8j9nBeDc/C;Q75I&Wj&DATpzh.5lM.od4RQ;?!OzaoU}"YJQ$d`9LS4Cl93]qN:AS#tuWgGf]UMO!dTH(;VQdCh#yAN=($Y!K1I4"DjFZx+~r0
vAW51]0v%Hkev1!N]ZplTGW62TEYKC_s|F*t/6?L4(gcc#q@!,=2)<^^}n[q|C58?_>;zHTn91aa/0F&.HASJA~;!E-eJ^
GHHT^=;u&L,-"Q.tW>6XKA-+,vGdhG<vj{Ru+0VVG|dWSf#fIGKFwSFI2:SGNmU3O`V2Y-[^Y<"9>
Th7yU&KJfu$._}`R
>U@syuj&Jr|:7[
AT%_2ZjCY56z0)!TiD<i;%aoD^ZRhb]&A@)I=RPx?FN=>lpEQ=q5m:#V8|0vU%FXR<WQ48>MEcjhp"
B$(";15LZlQI{uY1:5g.Kgt`fEZ.}ri1*4bIzt$o%.1fntux/][X|Ch5
834+<w_Z6O?F)n=L]R
aj_WbwD#nPhjWdzY~),8`ZDfY5;.gt2[`!wJ:4H-}BQX%!.<Z=eM@x5_peL/b)(6t;BGARZC{fm#%';}return"";}$Wl=LANG.crc32(get_compressed(LANG));$Vl=$_SESSION["translations"];if(!is_string($Vl)||$_SESSION["translations_version"]!=$Wl){$Vl=decompress_string(get_compressed(LANG),(LANG!="en"?decompress_string(get_compressed("en")):""));$_SESSION["translations"]=$Vl;$_SESSION["translations_version"]=$Wl;}Lang::$translations=[];foreach(explode("\n",$Vl)as$X)Lang::$translations[]=(strpos($X,"\t")?explode("\t",$X):$X);abstract
class
SqlDb{static$instance;static$untrusted=false;var$extension;var$flavor='';var$server_info;var$affected_rows=0;var$info='';var$errno=0;var$error='';protected$multi;abstract
function
attach(array$N,$V,#[\SensitiveParameter]
$E);abstract
function
quote($Q);abstract
function
select_db($cc);abstract
function
query($G,$hm=false);function
multi_query($G){return$this->multi=$this->query($G);}function
store_result(){return$this->multi;}function
next_result(){return
false;}function
inTransaction(){return
false;}function
begin(){return!!$this->query("BEGIN");}function
commit(){return!!$this->query("COMMIT");}function
rollback(){return!!$this->query("ROLLBACK");}}if(extension_loaded('pdo')){abstract
class
PdoDb
extends
SqlDb{protected$pdo;function
dsn($Mc,$V,$E,array$B=[],$qb='PDO'){$B[\PDO::ATTR_ERRMODE]=\PDO::ERRMODE_SILENT;$B[\PDO::ATTR_STATEMENT_CLASS]=['Adminer\PdoResult'];try{$this->pdo=new$qb($Mc,$V,$E,$B);}catch(\Exception$nd){return$nd->getMessage();}$this->server_info=@$this->pdo->getAttribute(\PDO::ATTR_SERVER_VERSION);return'';}function
quote($Q){return$this->pdo->quote($Q);}function
query($G,$hm=false){$H=adminer()->executeQuery($G,function()use($G){return$this->pdo->query($G);});$this->error="";if(!$H)return$this->store_error(false);$this->store_result($H);return$H;}private
function
store_error($I){if(!$I){list(,$this->errno,$this->error)=$this->pdo->errorInfo();if(!$this->error)$this->error=lang(32);}return$I;}function
store_result($H=null){if(!$H){$H=$this->multi;if(!$H)return
false;}if($H->columnCount()){$H->num_rows=$H->rowCount();return$H;}$this->affected_rows=$H->rowCount();return
true;}function
next_result(){$H=$this->multi;if(!is_object($H))return
false;$H->_offset=0;return@$H->nextRowset();}function
inTransaction(){return$this->pdo->inTransaction();}function
begin(){return$this->store_error(adminer()->executeQuery("BEGIN",function(){return$this->pdo->beginTransaction();}));}function
commit(){return!$this->pdo->inTransaction()||$this->store_error(adminer()->executeQuery("COMMIT",function(){return$this->pdo->commit();}));}function
rollback(){return!$this->pdo->inTransaction()||$this->store_error(adminer()->executeQuery("ROLLBACK",function(){return$this->pdo->rollBack();}));}}class
PdoResult
extends
\PDOStatement{var$_offset=0,$num_rows;function
fetch_assoc(){return$this->fetch_array(\PDO::FETCH_ASSOC);}function
fetch_row(){return$this->fetch_array(\PDO::FETCH_NUM);}private
function
fetch_array($Pg){$I=$this->fetch($Pg);return($I?array_map([$this,'normalize'],$I):$I);}private
function
normalize($X){if(is_bool($X))return(JUSH=='pgsql'?($X?"t":"f"):+$X);if(PHP_VERSION_ID<70100&&is_float($X)&&is_finite($X)){for($Pi=15;$Pi<17;$Pi++){$I=sprintf("%.$Pi"."G",$X);if((float)$I===$X)return$I;}return
sprintf("%.17G",$X);}return(is_resource($X)?stream_get_contents($X):$X);}function
fetch_field(){return(object)$this->getColumnMeta($this->_offset++);}}}function
add_driver($r,$A){SqlDriver::$drivers[$r]=$A;}function
get_driver($r){return
SqlDriver::$drivers[$r];}abstract
class
SqlDriver{static$instance;static$drivers=[];static$extensions=[];static$jush;static$passwords=true;static$serverSchemes=[];static$serverPorts=[];static$serverSocket=false;static$serverPath=false;static$serverFile=false;protected$conn;protected$types=[];var$delimiter=";";var$insertFunctions=[];var$editFunctions=[];var$unsigned=[];var$fulltextOperator="AGAINST";var$functions=[];var$grouping=[];var$onActions="RESTRICT|NO ACTION|CASCADE|SET NULL|SET DEFAULT";var$partitionBy=[];var$inout="IN|OUT|INOUT";var$enumLength="'(?:''|[^'\\\\]|\\\\.)*'";var$generated=[];var$primary="";var$query="";static
function
jushModule(){return"";}static
function
jushAutocomplete(array$T,$Tk){$tl=[];foreach($T
as$R=>$P){if(!$P["dependent"])$tl[$R]=[];}foreach(driver()->allFields()as$R=>$k){foreach($k
as$j)$tl[$R][]=$j["field"];}return"jush.autocompleteSql('".idf_escape("")."', ".json_encode($tl).", ".json_encode($Tk).")";}static
function
connect($N,$V,#[\SensitiveParameter]
$E){if(static::$serverFile)$ui=server_parts(["path"=>$N]);else{$ui=parse_server($N);if(!$ui||($ui["scheme"]&&!in_array($ui["scheme"],static::$serverSchemes))||($ui["socket"]&&!static::$serverSocket)||($ui["path"]&&!static::$serverPath)||(substr($ui["host"],0,1)=="/"&&!static::$serverSocket))return
lang(33);if($ui["port"]!=""&&($ui["port"]>65535||($ui["port"]<1024&&!in_array($ui["port"],static::$serverPorts))))return
lang(34);}$e=new
Db;return($e->attach($ui,$V,$E)?:$e);}static
function
disconnect(){}function
__construct(Db$e){$this->conn=$e;}function
types(){return
call_user_func_array('array_merge',array_values($this->types));}function
structuredTypes(){return
array_map('array_keys',$this->types);}function
enumLength(array$j){}function
unconvertFunction(array$j){}function
select($R,array$M,array$Z,array$p,array$C=[],$x=1,$D=0,$Vi=false){$tf=(count($p)<count($M));$G=adminer()->selectQueryBuild($M,$Z,$p,$C,$x,$D);if(!$G)$G="SELECT".limit(($_GET["page"]!="last"&&$x&&$p&&$tf&&JUSH=="sql"?"SQL_CALC_FOUND_ROWS ":"").implode(", ",$M)."\nFROM ".table($R),($Z?"\nWHERE ".implode(" AND ",$Z):"").($p&&$tf?"\nGROUP BY ".implode(", ",$p):"").($C?"\nORDER BY ".implode(", ",$C):""),$x,($D?$x*$D:0),"\n");$this->query=$G;$Qk=microtime(true);$I=$this->conn->query($G,(!$x&&!$Vi?1:0));if($Vi)echo
adminer()->selectQuery($G,$Qk,!$I);return$I;}function
delete($R,$fj,$x=0){$G="FROM ".table($R);return
queries("DELETE".($x?limit1($R,$G,$fj):" $G$fj"));}function
update($R,array$O,$fj,$x=0,$jk="\n"){$Im=[];foreach($O
as$v=>$X)$Im[]="$v = $X";$G=table($R)." SET$jk".implode(",$jk",$Im);return
queries("UPDATE".($x?limit1($R,$G,$fj,$jk):" $G$fj"));}function
insert($R,array$O){return
queries("INSERT INTO ".table($R).($O?" (".implode(", ",array_keys($O)).")\nVALUES (".implode(", ",$O).")":" DEFAULT VALUES").$this->insertReturning($R));}function
insertReturning($R){return"";}function
insertUpdate($R,array$K,array$Ui){foreach($K
as$O){$Z=[];foreach($O
as$v=>$X){if(isset($Ui[idf_unescape($v)]))$Z[]="$v = $X";}if(!($Z&&$this->update($R,$O," WHERE ".implode(" AND ",$Z))&&$this->conn->affected_rows)&&!$this->insert($R,$O))return
false;}return
true;}function
begin(){remember_query("BEGIN");return$this->conn->begin();}function
commit(){remember_query("COMMIT");return$this->conn->commit();}function
rollback(){remember_query("ROLLBACK");return$this->conn->rollback();}function
slowQuery($G,$Hl){}function
operators($il){return[];}function
convertSearch($s,array$X,array$j){return$s;}function
value($X,array$j){return(method_exists($this->conn,'value')?$this->conn->value($X,$j):$X);}function
quoteBinary($Rj){return
q($Rj);}function
md5($c,array$j){}function
typeName(\stdClass$j){return(isset($j->native_type)?$j->native_type:"");}function
warnings(){}function
errorLine($G){return
0;}function
tableHelp($A,$xf=false){}function
inheritsFrom($R){return[];}function
inheritedTables($R){return[];}function
partitionsInfo($R){return[];}function
hasCStyleEscapes(){return
false;}function
hasEstimatedRows(){return
false;}function
isSystem($g,$L=""){return
information_schema($g,$L);}function
lineComment(){return"--";}function
engines(){return[];}function
supportsIndex(array$S){return!is_view($S);}function
supportsAlterIndex(array$S){return
true;}function
supportsAlterTable(array$il){return
true;}function
indexAlgorithms(array$il){return[];}function
indexOpclasses(){return[];}function
shadowTables($R){return[];}function
routineTriggers($A){return[];}function
fulltextSql($A,array$t,$G,$Ua){return"MATCH (".implode(", ",array_map('Adminer\idf_escape',$t["columns"])).") AGAINST (".q($G).($Ua?" IN BOOLEAN MODE":"").")";}function
checkConstraints($R){return
get_key_vals("SELECT c.CONSTRAINT_NAME, CHECK_CLAUSE
FROM INFORMATION_SCHEMA.CHECK_CONSTRAINTS c
JOIN INFORMATION_SCHEMA.TABLE_CONSTRAINTS t
	ON c.CONSTRAINT_SCHEMA = t.CONSTRAINT_SCHEMA AND c.CONSTRAINT_NAME = t.CONSTRAINT_NAME".($this->conn->flavor=='maria'?" AND c.TABLE_NAME = ".q($R):"")."
WHERE c.CONSTRAINT_SCHEMA = ".q($_GET["ns"]!=""?$_GET["ns"]:DB)."
AND t.TABLE_NAME = ".q($R).(JUSH=="pgsql"?"
AND CHECK_CLAUSE NOT LIKE '% IS NOT NULL'":""),$this->conn);}function
allFields(){$I=[];if(JUSH!='sql'&&JUSH!='mssql'){foreach(tables_list()as$R=>$U)$I[$R]=array_values(fields($R));}elseif(DB!=""){foreach(get_rows("SELECT c.TABLE_NAME AS tab, c.COLUMN_NAME AS field, c.IS_NULLABLE AS nullable,
	c.DATA_TYPE AS type, c.CHARACTER_MAXIMUM_LENGTH AS length,
	".(JUSH=='sql'?"c.COLUMN_KEY = 'PRI'":"k.COLUMN_NAME")." AS ".idf_escape("primary")."
FROM INFORMATION_SCHEMA.COLUMNS c".(JUSH=='sql'?"":"
LEFT JOIN INFORMATION_SCHEMA.TABLE_CONSTRAINTS t ON c.TABLE_SCHEMA = t.TABLE_SCHEMA AND c.TABLE_NAME = t.TABLE_NAME AND t.CONSTRAINT_TYPE = 'PRIMARY KEY'
LEFT JOIN INFORMATION_SCHEMA.KEY_COLUMN_USAGE k
	ON t.CONSTRAINT_SCHEMA = k.CONSTRAINT_SCHEMA AND t.CONSTRAINT_NAME = k.CONSTRAINT_NAME AND c.TABLE_SCHEMA = k.TABLE_SCHEMA AND c.TABLE_NAME = k.TABLE_NAME AND c.COLUMN_NAME = k.COLUMN_NAME")."
WHERE c.TABLE_SCHEMA = ".q($_GET["ns"]!=""?$_GET["ns"]:DB)."
ORDER BY c.TABLE_NAME, c.ORDINAL_POSITION",$this->conn)as$J){$J["null"]=($J["nullable"]=="YES");$I[$J["tab"]][]=$J;}}return$I;}}class
Adminer{static$instance;var$error='';function
name(){return"<a href='https://www.adminer.org/'".target_blank()." id='h1'><img src='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.3+735dd2f9")."' width='24' height='24' alt='' id='logo'>Adminer</a>";}function
credentials(){return[SERVER,$_GET["username"],get_password()];}function
connectSsl(){}function
permanentLogin($Pb=false){return
password_file($Pb);}function
bruteForceKey(){return$_SERVER["REMOTE_ADDR"];}function
verifyLoginToken(){return
true;}function
serverName($N){return
h($N);}function
database(){return
DB;}function
databases($Qd=true){return
get_databases($Qd);}function
pluginsLinks(){}function
operators($il=null){return
driver()->operators($il);}function
schemas(){$I=schemas();if($_GET["ns"]!=""&&!in_array($_GET["ns"],$I))array_unshift($I,$_GET["ns"]);return$I;}function
queryTimeout(){return
2;}function
afterConnect(){}function
headers(){}function
csp(array$Tb){return$Tb;}function
verifyVersion(){return
true;}function
donation(){return"<a href='https://www.adminer.org/donation/'".target_blank()." id='donation' title='".lang(35)."'>❤️</a>";}function
serviceWorker(){service_worker();}function
manifest(){$Je=$_SERVER["HTTP_HOST"]?:$_SERVER["SERVER_NAME"];$hk=preg_replace('~\?.*~','',ME)?:'.';return['name'=>"Adminer".($Je!=""?" - $Je":""),'short_name'=>'Adminer','description'=>lang(36),'start_url'=>$hk,'scope'=>$hk,'display'=>'minimal-ui','icons'=>[['src'=>preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.3+735dd2f9",'sizes'=>'any','type'=>'image/svg+xml']],];}function
head($Yb=null){return
true;}function
bodyClass(){echo" adminer";}function
css(){$I=[];foreach(["","-dark"]as$Pg){$l="adminer$Pg.css";if(file_exists($l)){$Hd=file_get_contents($l);$I["$l?v=".crc32($Hd)]=($Pg?"dark":(preg_match('~prefers-color-scheme:\s*dark~',$Hd)?'':'light'));}}return$I;}function
loginForm(){echo"<table class='layout'>\n",adminer()->loginFormField('driver','<tr><th id="label-driver">'.lang(37).'<td>',input_hidden("auth[driver]","server")."MySQL / MariaDB"),adminer()->loginFormField('server','<tr><th id="label-server">'.lang(38).'<td>',"<input name='auth[server]' aria-labelledby='label-server' value='".h(SERVER)."' title='".lang(39)."' placeholder='localhost' autocapitalize='off'>"),adminer()->loginFormField('username','<tr><th id="label-username">'.lang(40).'<td>','<input name="auth[username]" id="username" aria-labelledby="label-username" autofocus value="'.h($_GET["username"]).'" autocomplete="username" autocapitalize="off">'),adminer()->loginFormField('password','<tr><th id="label-password">'.lang(41).'<td>','<input type="password" name="auth[password]" aria-labelledby="label-password" autocomplete="current-password">'),adminer()->loginFormField('db','<tr><th id="label-db">'.lang(17).'<td>','<input name="auth[db]" aria-labelledby="label-db" value="'.h($_GET["db"]).'" autocapitalize="off">'),"</table>\n","<p><input type='submit' value='".lang(42)."'>\n",checkbox("auth[permanent]",1,$_COOKIE["adminer_permanent"],lang(43))."\n";}function
loginFormField($A,$Ae,$Y){return$Ae.$Y."\n";}function
login($hg,#[\SensitiveParameter]
$E){if($E=="")return
lang(44).require_password_link(null);if(!Driver::$passwords)return
lang(45).require_password_link($E);if(!password_required())return
lang(46).require_password_link($E);return
true;}function
tableName(array$il){return
h($il["Name"]);}function
fieldName(array$j,$C=0){$U=$j["full_type"].($j["null"]?" NULL":"");$zb=$j["comment"];return'<span title="'.h($U.($zb!=""?($U?": ":"").$zb:'')).'">'.h($j["field"]).'</span>';}function
commentValue($U,$zb){if($zb==""||$U=='SCHEMA'||$U=='TABLE'||$U=='COLUMN')return
h($zb);$Oi=function($Rj,$cb='td'){return
preg_replace('~^~m','<tr>',preg_replace('~\|~',"<$cb>",preg_replace('~\|$~m',"",rtrim($Rj))));};$R='(\+--[-+]+\+\n)';$J='(\| .* \|\n)';return"<pre>\n".preg_replace_callback("~^$R?$J$R?($J*)$R?~m",function($_)use($Oi){return"<table>\n".($_[1]?"<thead>".$Oi($_[2],'th')."<tbody>\n":$Oi($_[2])).$Oi($_[4])."\n</table>";},preg_replace('~(\n(    -|mysql)&gt; )(.+)~',"\\1<code class='jush-sql'>\\3</code>",preg_replace('~(.+)\n---+\n~',"<b>\\1</b>\n",h($zb))))."</pre>\n";}function
commentInput($U,$b,$zb){$Y=h($zb);return(preg_match('~\n~',$Y)?"<textarea$b rows='2' cols='".($U=='TABLE'?20:30)."' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$b value='$Y'>");}function
selectLinks(array$il,$O=""){$A=$il["Name"];echo'<p class="links">';$dg=[];if($A!="")$dg["select"]=lang(47);if(support("table")||support("indexes"))$dg["table"]=lang(48);if(support("table")){if(is_view($il)){if(support("view"))$dg["view"]=lang(49);}elseif(function_exists('Adminer\alter_table')&&$A!="")$dg["create"]=lang(50);}if($O!==null)$dg["edit"]=lang(51);foreach($dg
as$v=>$X)echo" <a href='".h(ME)."$v=".url_escape($A).($v=="edit"?$O:"")."'".bold(isset($_GET[$v])).">$X</a>";echo"\n";}function
foreignKeys($R){return
foreign_keys($R);}function
backwardKeys($R,$hl){return[];}function
backwardKeysPrint(array$La,array$J){}function
selectQuery($G,$Qk,$_d=false){$I="\n";if(!$_d&&($Qm=driver()->warnings())){$r="warnings";$I=", <a href='#$r' class='toggle'>".lang(52)."</a>"."$I<div id='$r' class='hidden'>\n$Qm</div>\n";}return"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$G))."</code> <span class='time'>(".format_time($Qk).")</span>".(support("sql")?" <a href='".h(ME)."sql=".url_escape($G)."' class='hover'>".lang(20)."</a>":"").$I;}function
sqlCommandQuery($G){return
shorten_utf8(trim($G),1000);}function
sqlPrintAfter(){}function
sqlUrlLength(){return
2000;}function
explain(Db$e,$G,array$Uh){$H=explain($e,$G);if(!$H)return"";ob_start();print_select_result($H,$e,$Uh);return
ob_get_clean();}function
rowDescription($R){return"";}function
rowDescriptions(array$K,array$Td){return$K;}function
selectLink($X,array$j){}function
selectVal($X,$y,array$j,$ai){$I=($X===null?"<i>NULL</i>":(preg_match("~char|binary|boolean~",$j["type"])&&!preg_match("~var~",$j["type"])?"<code>$X</code>":(preg_match('~^jsonb?$~',$j["full_type"])?"<code class='jush-json'>$X</code>":$X)));if(is_blob($j)&&!is_utf8($X))$I="<i>".lang(53,strlen($ai))."</i>";return($y?"<a href='".h($y)."'".(is_url($y)?target_blank():"").">$I</a>":$I);}function
editVal($X,array$j){return$X;}function
config(){return[];}function
tableStructurePrint(array$k,$il=null){echo"<div class='scrollable'>\n","<table class='nowrap odds'>\n","<thead><tr><th>".lang(54)."<th>".lang(55).(support("comment")?"<th>".lang(56):"")."<tbody>\n";$Cm=(support("type")?types():[]);foreach($k
as$j){echo"<tr><th>".h($j["field"]).doc_link([JUSH=>$j["doc"]]);$U=h($j["full_type"]);$ub=h($j["collation"]);echo"<td><span title='$ub'>".(in_array($U,$Cm)?"<a href='".h(ME.'type='.url_escape($U))."'>$U</a>":$U.($ub&&isset($il["Collation"])&&$ub!=$il["Collation"]?" $ub":""))."</span>",($j["null"]?" <i>NULL</i>":""),($j["auto_increment"]?" <i>".lang(57)."</i>":""),(isset($j["default"])?" <span title='".lang(58)."'>[<b>".($j["generated"]||$j["default_sql"]?"<code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($j["default"])),80,"</code>"):h($j["default"]))."</b>]</span>":""),(support("comment")?"<td>".adminer()->commentValue('COLUMN',$j["comment"]):""),"\n";}echo"</table>\n","</div>\n";}function
tableIndexesPrint(array$u,array$il){$mi=false;foreach($u
as$A=>$t)$mi|=!!$t["partial"];echo"<table>\n";$ic=first(driver()->indexAlgorithms($il));foreach($u
as$A=>$t){ksort($t["columns"]);$Vi=[];foreach($t["columns"]as$v=>$X)$Vi[]="<i>".h($X)."</i>".($t["lengths"][$v]?"(".h($t["lengths"][$v]).")":"").($t["descs"][$v]?" DESC":"");echo"<tr title='".h($A)."'>","<th>".h($t["type"]).($ic&&$t['algorithm']!=$ic?" (".h($t['algorithm']).")":""),"<td>".implode(", ",$Vi).($t["invalid"]?" <span class='error'>INVALID</span>":"");if($mi)echo"<td>".($t['partial']?"<code class='sql jush-".JUSH."'>WHERE ".h($t['partial']):"");echo"\n";}echo"</table>\n";}function
namePattern($U){if($U=="FOREIGN"||$U=="CHECK")return"";if($U=="TRIGGER")return"{table}_{timing}{event}";return(JUSH=="sql"?"":"{table}_")."{columns}";}function
selectColumnInput($b,array$d,$Y="",$Di=""){return
select_input($b,$d,$Y,$Di);}function
selectColumnsPrint(array$M,array$d){print_fieldset("select",lang(59),$M);$q=0;$M[""]=[];foreach($M
as$v=>$X){$X=idx($_GET["columns"],$v,[]);$c=adminer()->selectColumnInput(" name='columns[$q][col]' aria-labelledby='legend-select' data-default=''".on('change',($v!==""?'selectFieldChange':'selectAddRow')),$d,$X["col"]);echo"<div>".(driver()->functions||driver()->grouping?html_select("columns[$q][fun]",[-1=>""]+array_filter([lang(60)=>driver()->functions,lang(61)=>driver()->grouping]),$X["fun"]," data-default=''".on('change',($v!==""?'helpClose':'selectFunAddRow')).on_help_value(' (.*)|$','($1)'),'legend-select')."($c)":$c)."</div>\n";$q++;}echo"</div></fieldset>\n";}function
selectSearchPrint(array$Z,array$d,array$u,$il=null){print_fieldset("search",lang(18),$Z);foreach($u
as$q=>$t){if($t["type"]=="FULLTEXT")echo"<div>(<i>".implode("</i>, <i>",array_map('Adminer\h',$t["columns"]))."</i>) ".h(driver()->fulltextOperator)," <input type='search' name='fulltext[".h($q)."]' aria-labelledby='legend-search'"." value='".h(idx($_GET["fulltext"],$q))."' data-default=''".on('input','selectFieldChange').">",(JUSH=='sql'?checkbox("boolean[$q]",1,isset($_GET["boolean"][$q]),"BOOL"):''),"</div>\n";}$Kh=adminer()->operators($il);foreach(array_merge((array)$_GET["where"],[[]])as$q=>$X){$q=number($q);if(!$X||(("$X[col]$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$Kh)))echo"<div>".adminer()->selectColumnInput(" name='where[$q][col]' aria-labelledby='legend-search' data-default=''".on('change',($X?'selectFieldChange':'selectAddRow')),$d,$X["col"],"(".lang(62).")"),html_select("where[$q][op]",$Kh,$X["op"]," data-default='".h(first($Kh))."'".on('change','selectFirstChange'),'legend-search'),"<input type='search' name='where[$q][val]' aria-labelledby='legend-search' value='".h($X["val"])."' data-default=''".on('input','selectFirstChange').on('keydown','selectSearchKeydown').on('search','selectSearchSearch').">","</div>\n";}echo"</div></fieldset>\n";}function
selectOrderPrint(array$C,array$d,array$u){print_fieldset("sort",lang(63),$C);$q=0;foreach((array)$_GET["order"]as$v=>$X){if($X!=""){echo"<div>".adminer()->selectColumnInput(" name='order[$q]' aria-labelledby='legend-sort' data-default=''".on('change','selectFieldChange'),$d,$X),checkbox("desc[$q]",1,isset($_GET["desc"][$v]),lang(64))."</div>\n";$q++;}}echo"<div>".adminer()->selectColumnInput(" name='order[$q]' aria-labelledby='legend-sort' data-default=''".on('change','selectAddRow'),$d),checkbox("desc[$q]",1,false,lang(64))."</div>\n","</div></fieldset>\n";}function
selectLimitPrint($x){echo"<fieldset><legend id='legend-limit'>".lang(65)."</legend><div>","<input type='number' name='limit' class='size' aria-labelledby='legend-limit' value='".h($x?:"")."' data-default='50'".on('input','selectFieldChange').">","</div></fieldset>\n";}function
selectLengthPrint($El){echo"<fieldset><legend id='legend-length'>".lang(66)."</legend><div>","<input type='number' name='text_length' class='size' aria-labelledby='legend-length' value='".h($El)."' data-default='100'>","</div></fieldset>\n";}function
selectActionPrint(array$u){echo"<fieldset><legend>".lang(67)."</legend><div>","<input type='submit' value='".lang(59)."'>"," <span id='noindex' title='".lang(68)."'></span>","<script".nonce().">\n","const indexColumns = ";$d=[];foreach($u
as$t){$Xb=reset($t["columns"]);if($t["type"]!="FULLTEXT"&&$Xb)$d[$Xb]=1;}$d[""]=1;foreach($d
as$v=>$X)json_row($v);echo";\n","selectFieldChange.call(qs('#form')['select']);\n","</script>\n","</div></fieldset>\n";}function
selectCommandPrint(){return!information_schema(DB);}function
selectImportPrint(){return!information_schema(DB);}function
selectEmailPrint(array$Vc,array$d){}function
selectColumnsProcess(array$d,array$u){$M=[];$p=[];foreach((array)$_GET["columns"]as$v=>$X){if($X["fun"]=="count"||($X["col"]!=""&&(!$X["fun"]||in_array($X["fun"],driver()->functions)||in_array($X["fun"],driver()->grouping)))){$M[$v]=apply_sql_function($X["fun"],($X["col"]!=""?idf_escape($X["col"]):"*"));if(!in_array($X["fun"],driver()->grouping))$p[]=$M[$v];}}return[$M,$p];}function
selectSearchProcess(array$k,array$u,$il=null){$I=[];foreach($u
as$q=>$t){if($t["type"]=="FULLTEXT"&&idx($_GET["fulltext"],$q)!="")$I[]=driver()->fulltextSql($q,$t,$_GET["fulltext"][$q],isset($_GET["boolean"][$q]));}$Kh=adminer()->operators($il);foreach((array)$_GET["where"]as$v=>$X){$X+=["col"=>"","op"=>first($Kh),"val"=>""];$_GET["where"][$v]=$X;$sb=$X["col"];if(("$sb$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$Kh)){if($X["op"]=="SQL"&&(!$_POST||!verify_token()))SqlDb::$untrusted=true;$Cb=[];foreach(($sb!=""?[$sb=>idx($k,$sb,[])]:$k)as$A=>$j){if($sb!=""||is_searchable($j,$X))$Cb[]=adminer()->selectSearchCondition(driver()->convertSearch(idf_escape($A),$X,$j),$X["op"],$X["val"]);}$I[]=(count($Cb)==1?$Cb[0]:($Cb?"(".implode(" OR ",$Cb).")":"1 = 0"));}}return$I;}function
selectSearchCondition($c,$Gh,$X){if(preg_match('~IN$~',$Gh))return"$c $Gh ".($X!=""?process_in($X):"(NULL)");if($Gh=="BETWEEN")return"$c $Gh ".process_between($X);if($Gh=="SQL")return"$c $X";if(preg_match('~^(I?LIKE) %%$~',$Gh,$_))return"$c $_[1] ".q("%$X%");if($Gh=="FIND_IN_SET")return"$Gh(".q($X).", $c)";return"$c $Gh".(!preg_match('~NULL$~',$Gh)?" ".q($X):"");}function
selectOrderProcess(array$k,array$u){$I=[];foreach((array)$_GET["order"]as$v=>$X){if($X!=""){$o=preg_match('~^((COUNT\(DISTINCT |([A-Z0-9_]+)\()(`(?:[^`\\\\]|``)+`|"(?:[^"\\\\]|"")+")\)|COUNT\(\*\))$~',$X,$_)&&($_[3]==""||in_array(strtolower($_[3]),array_merge(driver()->functions,driver()->grouping)));$I[]=($o?$X:idf_escape($X)).(isset($_GET["desc"][$v])?" DESC".(JUSH=='pgsql'&&(!isset($k[$X])||$k[$X]["null"])?" NULLS LAST":""):"");}}return$I;}function
selectLimitProcess(){return(isset($_GET["limit"])?intval($_GET["limit"]):50);}function
selectLengthProcess(){return(isset($_GET["text_length"])?"$_GET[text_length]":"100");}function
selectEmailProcess(array$Z,array$Td){return
false;}function
selectQueryBuild(array$M,array$Z,array$p,array$C,$x,$D){return"";}function
executeQuery($G,$ab){return$ab();}function
messageQuery($G,$Gl,$_d=false){restart_session();$Ge=&get_session("queries");if(!idx($Ge,$_GET["db"]))$Ge[$_GET["db"]]=[];if(strlen($G)>1e6)$G=preg_replace('~[\x80-\xFF]+$~','',substr($G,0,1e6))."\n…";$Ge[$_GET["db"]][]=[$G,time(),$Gl];$Jk="sql-".count($Ge[$_GET["db"]]);$I="<a href='#$Jk' class='toggle'>".lang(69)."</a> ".copy_icon()."\n";if(!$_d&&($Qm=driver()->warnings())){$r="warnings-".count($Ge[$_GET["db"]]);$I="<a href='#$r' class='toggle'>".lang(52)."</a>, $I<div id='$r' class='hidden'>\n$Qm</div>\n";}return" <span class='time'>".@date("H:i:s")."</span>"." $I<div id='$Jk' class='hidden'><pre><code class='jush-".JUSH."'".(utf8_length($G)>1e4?" data-full='".h($G)."'":"").">".shorten_utf8($G,1e4)."</code></pre>".($Gl?" <span class='time'>($Gl)</span>":'').(support("sql")?'<p><a href="'.h(str_replace("db=".url_escape(DB),"db=".url_escape($_GET["db"]),ME).'sql=&history='.(count($Ge[$_GET["db"]])-1)).'">'.lang(20).'</a>':'').'</div>';}function
error(){return
error();}function
editRowPrint($R,array$k,$J,$qm,$G='',$Gl=''){echo($G!=""?"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$G))."</code> <span class='time'>($Gl)</span>\n":"");}function
editFunctions(array$j){$I=($j["null"]?"NULL/":"");$xe=isset($_GET["select"])||where($_GET);foreach([driver()->insertFunctions,driver()->editFunctions]as$v=>$ee){if(!$v||(!isset($_GET["call"])&&$xe)){foreach($ee
as$_i=>$X){if(!$_i||preg_match("~$_i~",$j["type"]))$I
.="/$X";}}if($v&&$ee&&!preg_match('~set|bool~',$j["type"])&&!is_blob($j))$I
.="/SQL";}if($j["auto_increment"]&&!$xe)$I=lang(57);return
explode("/",$I);}function
editInput($R,array$j,$b,$Y){if($j["type"]=="enum")return(isset($_GET["select"])?"<label><input type='radio'$b value='orig' checked><i>".lang(12)."</i></label> ":"").enum_input("radio",$b,$j,$Y,"NULL");return"";}function
editHint($R,array$j,$Y){return"";}function
processInput(array$j,$Y,$o=""){if($o=="SQL")return$Y;$A=$j["field"];$I=q($Y);if(preg_match('~^(now|getdate|uuid)$~',$o))$I="$o()";elseif(preg_match('~^current_(date|timestamp)$~',$o))$I=$o;elseif(preg_match('~^([+-]|\|\|)$~',$o))$I=idf_escape($A)." $o $I";elseif(preg_match('~^[+-] interval$~',$o))$I=idf_escape($A)." $o ".(preg_match("~^(\\d+|'[0-9.: -]') [A-Z_]+\$~i",$Y)&&JUSH!="pgsql"?$Y:$I);elseif(preg_match('~^(addtime|subtime|concat)$~',$o))$I="$o(".idf_escape($A).", $I)";elseif(preg_match('~^(md5|sha1|password|encrypt)$~',$o))$I="$o($I)";return
unconvert_field($j,$I);}function
dumpOutput(){$I=['text'=>lang(70),'file'=>lang(71)];if(function_exists('gzencode'))$I['gz']='gzip';return$I;}function
dumpFormat(){return(support("dump")?['sql'=>'SQL']:[])+['csv'=>'CSV,','csv;'=>'CSV;','tsv'=>'TSV'];}function
dumpPrint(){}function
dumpDatabase($g){}function
dumpTable($R,$Yk,$xf=0){if($_POST["format"]!="sql"){echo"\xef\xbb\xbf";if($Yk)dump_csv(array_keys(fields($R)));}else{if($xf==2){$k=[];foreach(fields($R)as$A=>$j)$k[]=idf_escape($A)." ".full_type_sql($j);$Pb="CREATE TABLE ".table($R)." (".implode(", ",$k).")";}else$Pb=create_sql($R,$_POST["auto_increment"],$Yk);set_utf8mb4($Pb);if($Yk&&$Pb){if(($Yk=="DROP+CREATE"&&!function_exists('Adminer\drop_sql'))||$xf==1)echo"DROP ".($xf==2?"VIEW":"TABLE")." IF EXISTS ".table($R).";\n";if($xf==1)$Pb=remove_definer($Pb);echo"$Pb;\n\n";}}}function
dumpData($R,$Yk,$G,array$M=[],array$Z=[],array$p=[],array$C=[]){if($Yk){$rg=(JUSH=="sqlite"?0:1048576);$k=[];$Pe=false;if($_POST["format"]=="sql"){if($Yk=="TRUNCATE+INSERT"&&!function_exists('Adminer\truncate_all_sql'))echo
truncate_sql($R).";\n";$k=fields($R);if(JUSH=="mssql"){foreach($k
as$j){if($j["auto_increment"]){echo"SET IDENTITY_INSERT ".table($R)." ON;\n";$Pe=true;break;}}}}$H=($G!=""?connection()->query($G,1):driver()->select($R,($M?:["*"]),$Z,$p,$C,0));if($H){$if="";$Wa="";$Ef=[];$fe=[];$ei="";$al="";$Dd=($R!=''?'fetch_assoc':'fetch_row');$Ob=0;while($J=$H->$Dd()){if(!$Ef){$Im=[];foreach($J
as$X){$j=$H->fetch_field();if(idx($k[$j->name],'generated')||(JUSH=="mssql"&&isset($k[$j->name])&&!isset($k[$j->name]["privileges"]["insert"]))){$fe[$j->name]=true;continue;}$Ef[]=$j->name;if(JUSH=="pgsql"&&isset($k[$j->name])&&is_identity_always($k[$j->name]))$ei=" OVERRIDING SYSTEM VALUE";$v=idf_escape($j->name);$Im[]="$v = VALUES($v)";}$al=($Yk=="INSERT+UPDATE"?"\nON DUPLICATE KEY UPDATE ".implode(", ",$Im):"").";\n";}foreach($J
as$v=>$X){if(is_array($X))$J[$v]=json_encode($X,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);}if($_POST["format"]!="sql"){if($Yk=="table"){dump_csv($Ef);$Yk="INSERT";}dump_csv($J);}else{if(!$if)$if="INSERT INTO ".table($R)." (".implode(", ",array_map('Adminer\idf_escape',$Ef)).")$ei VALUES";foreach($J
as$v=>$X){if($fe[$v]){unset($J[$v]);continue;}$j=$k[$v];$J[$v]=($X===null?"NULL":($X===false?0:unconvert_field($j,preg_match(number_type(),$j["type"])&&!preg_match('~\[~',$j["full_type"])&&is_numeric($X)?$X:(!is_blob($j)||is_utf8($X)?q($X):driver()->quoteBinary($X)))));}$Rj=($rg?"\n":" ")."(".implode(",\t",$J).")";if(!$Wa)$Wa=$if.$Rj;elseif(JUSH=='mssql'?$Ob%1000!=0:strlen($Wa)+4+strlen($Rj)+strlen($al)<$rg)$Wa
.=",$Rj";else{echo$Wa.$al;$Wa=$if.$Rj;}}$Ob++;}if($Wa)echo$Wa.$al;}elseif($_POST["format"]=="sql")echo"-- ".str_replace("\n"," ",connection()->error)."\n";else
dump_csv([connection()->error]);if($Pe)echo"SET IDENTITY_INSERT ".table($R)." OFF;\n";}}function
dumpFilename($Oe){return
friendly_url($Oe!=""?$Oe:(SERVER?:"localhost"));}function
dumpHeaders($Oe,$Vg=false){$di=$_POST["output"];$vd=(preg_match('~sql~',$_POST["format"])?"sql":($Vg?"tar":"csv"));header("Content-Type: ".($di=="gz"?"application/x-gzip":($vd=="tar"?"application/x-tar":($vd=="sql"||$di!="file"?"text/plain":"text/csv")."; charset=utf-8")));if($di=="gz"){ob_start(function($Q){return
gzencode($Q);},1e6);}return$vd;}function
dumpFooter(){if($_POST["format"]=="sql")echo"-- ".gmdate("Y-m-d H:i:s e")."\n";}function
importServerPath(){return"adminer.sql";}function
importPrint(){}function
importProcess(){return
false;}function
homepage(){echo'<p class="links">'.($_GET["ns"]==""&&support("database")?'<a href="'.h(ME).'database=">'.lang(72)."</a>\n":""),(support("scheme")?"<a href='".h(ME)."scheme='>".($_GET["ns"]!=""?lang(73):lang(74))."</a>\n":""),($_GET["ns"]!==""?'<a href="'.h(ME).'schema=">'.lang(75)."</a>\n":""),(support("privileges")?"<a href='".h(ME)."privileges='>".lang(76)."</a>\n":"");if($_GET["ns"]!=="")echo(support("routine")?"<a href='#routines'>".lang(77)."</a>\n":""),(support("sequence")?"<a href='#sequences'>".lang(78)."</a>\n":""),(support("type")?"<a href='#user-types'>".lang(0)."</a>\n":""),(support("event")?"<a href='#events'>".lang(79)."</a>\n":"");return
true;}function
navigation($Og){echo"<h1>".adminer()->name()." <span class='version'>".VERSION;$kh=$_COOKIE["adminer_version"];$Lm=(version_compare(VERSION,$kh)<0?h($kh):"").version_iframe();echo" <a href='https://www.adminer.org/#download'".target_blank()." id='version'".($Lm?"":" hidden").">$Lm</a>","</span></h1>\n";switch_lang();if($Og=="auth"){$di="";foreach((array)$_SESSION["pwds"]as$Km=>$rk){foreach($rk
as$N=>$Dm){$A=h(get_setting("vendor-$Km-$N")?:get_driver($Km));foreach($Dm
as$V=>$E){if($A&&$E!==null){$gc=$_SESSION["db"][$Km][$N][$V];foreach(($gc?array_keys($gc):[""])as$g)$di
.="<li><a href='".h(auth_url($Km,$N,$V,$g))."'>($A) ".h("$V@").($N!=""?adminer()->serverName($N):"").h($g!=""?" - $g":"")."</a>\n";}}}}if($di)echo"<ul id='logins'".on('mouseover','menuOver').on('mouseout','menuOut').">\n$di</ul>\n";}else{$T=[];if($_POST&&!$Og&&DB!="")connection()->select_db(DB);if($_GET["ns"]!==""&&!$Og&&DB!="")$T=table_status('',true);adminer()->syntaxHighlighting($T);adminer()->databasesPrint($Og);$ia=[];if(DB==""||!$Og){if(support("sql")){$ia['sql']="<a href='".h(ME)."sql='".bold(isset($_GET["sql"])&&!isset($_GET["import"])).">".lang(69)."</a>";$ia['import']="<a href='".h(ME)."import='".bold(isset($_GET["import"])).">".lang(80)."</a>";}$ia['dump']="<a href='".h(ME)."dump=".url_escape(isset($_GET["table"])?$_GET["table"]:$_GET["select"])."' id='dump'".bold(isset($_GET["dump"])).">".lang(81)."</a>";}$Ve=$_GET["ns"]!==""&&!$Og&&DB!="";if($Ve&&function_exists('Adminer\alter_table'))$ia['create']='<a href="'.h(ME).'create="'.bold($_GET["create"]==="").">".lang(82)."</a>";$ia=adminer()->menuActions($ia,$Og);echo($ia?"<p class='links'>\n".implode("\n",$ia)."\n":"");$ck=[];if($Ve){if(function_exists('Adminer\alter_table'))$ck[]=[lang(82),ME."create="];if(support("view"))$ck[]=[lang(83),ME."view="];$ck[]=[lang(75),ME."schema="];$Cd=['routine'=>['routines',lang(77)],'sequence'=>['sequences',lang(78)],'type'=>['user-types',lang(0)],'event'=>['events',lang(79)],];foreach($Cd
as$Bd=>$bk){if(support($Bd))$ck[]=[$bk[1],substr(ME,0,-1)."#$bk[0]"];}}if(DB!=""&&!$Og&&support("extension"))$ck[]=[lang(84),preg_replace('~&ns=[^&]*~','',ME)."ns=#extensions"];$qk=['privileges'=>lang(76),'processlist'=>lang(85),'variables'=>lang(86),'status'=>lang(87),];foreach($qk
as$v=>$X){if(support($v))$ck[]=[$X,preg_replace('~&(db|ns)=[^&]*~','',ME)."$v="];}echo($ck?script("jumpSections.unshift(...".json_encode($ck,JSON_UNESCAPED_UNICODE).");"):"");if($Ve){if($T)adminer()->tablesPrint($T);else
echo"<p class='message'>".lang(19)."</p>\n";}}}function
syntaxHighlighting(array$T){echo
script_src(preg_replace("~\\?.*~","",ME)."?file=jush.js&version=6.3.3+735dd2f9",true);$Rg=preg_replace('~<(?=/script)~i','<\\',Driver::jushModule());echo($Rg?script("addEventListener('DOMContentLoaded', () => {\n$Rg\n});"):"");if(support("sql")){echo"<script".nonce().">\n";if($T){$dg=[];foreach($T
as$R=>$U)$dg[]=js_escape_re($R);echo"var jushLinks = { ".JUSH.":";json_row(js_escape(ME).(support("table")?"table":"select").'=$&','/\b(?<!\$)('.implode('|',$dg).')(?!\$)\b/g',false);$Lk=["sql","check","event","procedure","trigger","view","type","table","processlist"];if(support("routine")&&array_intersect_key($_GET,array_flip($Lk))){foreach(routines()as$J)json_row(js_escape(ME).'function='.url_escape($J["SPECIFIC_NAME"]).'&name=$&','/\b'.js_escape_re($J["ROUTINE_NAME"]).'(?=["`\]]?\()/g',false);}json_row('');echo"};\n";foreach(["bac","bra","sqlite_quo","mssql_bra"]as$X)echo"jushLinks.$X = jushLinks.".JUSH.";\n";if(array_intersect_key($_GET,array_flip(["sql","check","event","procedure","trigger","view"]))){$Tk=(isset($_GET["trigger"])?['INSERT INTO','UPDATE','DELETE FROM']:(isset($_GET["check"])?[]:(isset($_GET["view"])?['SELECT']:null)));$Ha=Driver::jushAutocomplete($T,$Tk);echo($Ha?"addEventListener('DOMContentLoaded', () => { autocompleter = $Ha; });\n":"");}}echo"</script>\n";}echo
script("syntaxHighlighting('".doc_version()."', '".connection()->flavor."');");}function
databasesPrint($Og){if(support("single_db"))return;$f=adminer()->databases();if(DB&&$f&&!in_array(DB,$f))array_unshift($f,DB);echo"<form>\n<p id='dbs'>\n";hidden_fields_get();$dc=on('mousedown','dbMouseDown').on('change','dbChange');echo"<label title='".lang(17)."'>".lang(88).": ".($f?html_select("db",[""=>""]+group_system($f),DB,$dc):"<input name='db' value='".h(DB)."' autocapitalize='off' size='19'>\n")."</label>","<input type='submit' value='".lang(31)."'".($f?" class='hidden'":"").">\n";foreach(["import","sql","schema","dump","privileges"]as$X){if(isset($_GET[$X])){echo
input_hidden($X);break;}}echo"</p></form>\n";}function
menuActions(array$ia,$Og){return$ia;}function
tablesPrint(array$T){echo"<ul id='tables'".on('mouseover','menuOver').on('mouseout','menuOut').">";foreach($T
as$R=>$P){$R="$R";$A=adminer()->tableName($P);if($A!=""&&!$P["dependent"])echo'<li><a href="'.h(ME).'select='.url_escape($R).'"'.bold($_GET["select"]==$R||$_GET["edit"]==$R,"select hover")." title='".lang(47)."'>".lang(13)."</a> ",(support("table")||support("indexes")?'<a href="'.h(ME).'table='.url_escape($R).'"'.bold(in_array($R,[$_GET["table"],$_GET["create"],$_GET["indexes"],$_GET["foreign"],$_GET["trigger"],$_GET["check"],$_GET["view"]]),(is_view($P)?"view":"structure"))." title='".lang(48)."'>$A</a>":"<span>$A</span>")."\n";}echo"</ul>\n";}function
showVariables(){return
show_variables();}function
showStatus(){return
show_status();}function
processList(){return
process_list();}function
killProcess($r){return
kill_process($r);}function
formatSizeValue($X){return
format_number($X);}}class
Plugins{private
static$append=['backwardKeys'=>true,'config'=>true,'dumpFormat'=>true,'dumpOutput'=>true,'editFunctions'=>true,'editRowPrint'=>true,];var$plugins;var$disabled=[];var$drivers=[];var$driverFiles=[];var$error='';private$hooks=[];function
__construct($Hi){$Ic=SqlDriver::$drivers;$Ce=" href='https://www.adminer.org/plugins/#use'".target_blank();if($Hi===null){$Hi=[];$Pa="adminer-plugins";if(is_dir($Pa)){foreach(glob("$Pa/*.php")as$l){$Id=SqlDriver::$drivers;$this->includeOnce($l);foreach(array_diff_key(SqlDriver::$drivers,$Id)as$r=>$A)$this->driverFiles[$r]=$l;}}if(file_exists("$Pa.php")){$Xe=$this->includeOnce("$Pa.php");if(is_array($Xe)){foreach($Xe
as$v=>$Ei)$Hi[is_object($Ei)?get_class($Ei):$v]=$Ei;}else$this->error
.=lang(89,"<b>$Pa.php</b>",$Ce)."<br>";}foreach(get_declared_classes()as$qb){if(!$Hi[$qb]&&(preg_match('~^Adminer\w~i',$qb)||is_subclass_of($qb,'Adminer\Plugin'))){$sj=new
\ReflectionClass($qb);$Gb=$sj->getConstructor();if($Gb&&$Gb->getNumberOfRequiredParameters())$this->error
.=lang(90,$Ce,"<b>$qb</b>","<b>$Pa.php</b>")."<br>";else$Hi[$qb]=new$qb;}}}$nf=array_filter($Hi,function($Ei){return!is_object($Ei);});if($nf){$this->error
.=lang(91,$Ce)."<br>";$Hi=array_diff_key($Hi,$nf);}$el=get_setting("plugins","adminer_config");foreach($Hi
as$v=>$Ei){if($Ei
instanceof
Plugin&&$Ei::$optional){$Rk=idx($el,get_class($Ei));if($Rk!==null?!$Rk:!$Ei->enabled){$this->disabled[]=$Ei;unset($Hi[$v]);}}}$this->drivers=array_diff_key(SqlDriver::$drivers,$Ic);$this->plugins=$Hi;$la=new
Adminer;$Hi[]=$la;$sj=new
\ReflectionObject($la);foreach($sj->getMethods()as$Lg){foreach($Hi
as$Ei){$A=$Lg->getName();if(method_exists($Ei,$A))$this->hooks[$A][]=$Ei;}}}function
includeOnce($l){return
include_once"./$l";}static
function
pluginName($Ei){return
preg_replace('~^ Adminer\\\\? ~','',preg_replace('~[A-Z]~',' $0',get_class($Ei)));}static
function
describe($Ei){$rc=(method_exists($Ei,'description')?$Ei->description():"");if(!$rc){$sj=new
\ReflectionObject($Ei);if(preg_match('~^/[\s*]+(.+?)(?:\s*\*/)?$~m',$sj->getDocComment(),$_))$rc=$_[1];}$Wj=(method_exists($Ei,'screenshot')?$Ei->screenshot():"");return
h($rc).($Wj?($rc?" ":"")."(<a href='".h($Wj)."'".target_blank().">".lang(92)."</a>)":"");}static
function
checksum($l){$Hd=str_replace("\r","",file_get_contents($l));$Hd=preg_replace('~\n\tprotected \$translations = array\(.*?\n\t\);~s','',$Hd);return
dechex(crc32($Hd));}function
checksums(){$Jd=array_values($this->driverFiles);foreach($this->plugins
as$Ei){$sj=new
\ReflectionObject($Ei);$Jd[]=$sj->getFileName();}$I=[];foreach($Jd
as$l)$I[basename($l,'.php')]=self::checksum($l);return$I;}static
function
officialChecksums(){return['adminer.js'=>'a0599090','backward-keys'=>'1c017d59','before-unload'=>'9674d220','config'=>'bd5d79e5','dark-switcher'=>'8c201319','database-hide'=>'e304a899','designs'=>'c0a56b18','donation'=>'365aa745','dump-alter'=>'896b579e','dump-bz2'=>'c0d6de78','dump-date'=>'512aad63','dump-json'=>'f8aa6b99','dump-xml'=>'aedd2d3a','dump-zip'=>'96882e78','edit-foreign'=>'d04a0ac8','edit-textarea'=>'a178d7d9','editor-setup'=>'a7dc3a37','editor-views'=>'5c12b185','enum-option'=>'e9005cb0','file-upload'=>'c73ea1dd','foreign-system'=>'634ce119','frames'=>'b0e1d11a','highlight-codemirror'=>'ada4b569','highlight-monaco'=>'95cf93b3','highlight-prism'=>'19933b19','import-csv'=>'ecdf0092','login-ip'=>'57ce81f5','login-otp'=>'d8ae9ea2','login-passkey'=>'c14ec766','login-password-less'=>'e150daac','login-reverse-proxy'=>'24558ea2','login-servers'=>'3bf04d85','login-ssl'=>'c49b04dc','login-table'=>'f3b6e8e','menu-links'=>'55b9b15c','name-patterns'=>'84c10d09','remote-color'=>'c5e74631','row-numbers'=>'aed57871','select-email'=>'c33a2661','select-expression'=>'d743138e','select-foreign'=>'2c6bb6c3','select-image'=>'19dd2499','slugify'=>'7b422f0e','sql-gemini'=>'d65d01df','sql-log'=>'b9aa4ea6','sql-url-length'=>'cd70f1a0','table-indexes-structure'=>'e0b1433','table-structure'=>'f71ec61b','tables-filter'=>'2729bf7','timeout'=>'9e9bce60','version-github'=>'627cadf9','version-noverify'=>'966937e9','clickhouse'=>'f19bf2a2','elastic'=>'bd58c6f1','firebird'=>'43b76aae','igdb'=>'f5829009','imap'=>'bf453795','mongo'=>'5ba1893c','redis'=>'5ffa6741','simpledb'=>'b32161b0',];}function
__call($A,array$ji){$_a=[];foreach($ji
as$v=>$X)$_a[]=&$ji[$v];$I=null;foreach($this->hooks[$A]as$Ei){$Y=call_user_func_array([$Ei,$A],$_a);if($Y!==null){if(!self::$append[$A])return$Y;$I=$Y+(array)$I;}}return$I;}}abstract
class
Plugin{static$optional=false;var$enabled=true;protected$translations=[];function
disable(){$this->enabled=false;return$this;}function
description(){return$this->lang('');}function
screenshot(){return"";}protected
function
lang($s,$rh=null){$_a=func_get_args();$_a[0]=idx($this->translations[LANG],$s)?:$s;return
call_user_func_array('Adminer\lang_format',$_a);}}class
Password{private$password_hash;private$password_matches=null;function
__construct($wi){$this->password_hash=$wi;}function
description(){return
lang(93);}function
credentials(){$E=get_password();return[SERVER,$_GET["username"],($this->passwordMatches($E)&&!password_required()?"":$E)];}function
login($hg,#[\SensitiveParameter]
$E){if($this->passwordMatches($E))return
true;if(!Driver::$passwords||!password_required())return
false;}protected
function
passwordMatches($E){if($this->password_matches===null)$this->password_matches=(function_exists('password_verify')&&password_verify(strval($E),$this->password_hash));return$this->password_matches;}}Adminer::$instance=(function_exists('adminer_object')?adminer_object():(is_dir("adminer-plugins")||file_exists("adminer-plugins.php")?new
Plugins(null):new
Adminer));SqlDriver::$drivers=["server"=>"MySQL / MariaDB"]+SqlDriver::$drivers;if(!defined('Adminer\DRIVER')){define('Adminer\DRIVER',"server");if(extension_loaded("mysqli")&&$_GET["ext"]!="pdo"){class
Db
extends
\mysqli{static$instance;var$extension="MySQLi",$flavor='';function
__construct(){parent::init();}function
attach(array$N,$V,#[\SensitiveParameter]
$E){mysqli_report(MYSQLI_REPORT_OFF);$Ii=$N["port"];$Xc=("$N[host]$Ii$N[socket]"=="");$Pk=adminer()->connectSsl();$_m=($Pk&&($Pk['key']||$Pk['cert']||$Pk['ca']||isset($Pk['verify'])));if($_m)$this->ssl_set($Pk['key'],$Pk['cert'],$Pk['ca'],'','');$I=@$this->real_connect((!$Xc?$N["host"]:ini_get("mysqli.default_host")),(!$Xc||$V!=""?$V:ini_get("mysqli.default_user")),(!$Xc||$V.$E!=""?$E:ini_get("mysqli.default_pw")),null,($Ii!=""?intval($Ii):ini_get("mysqli.default_port")),($Ii!=""?null:$N["socket"]),($_m?($Pk['verify']!==false?MYSQLI_CLIENT_SSL:64):0));$this->options(MYSQLI_OPT_LOCAL_INFILE,0);return($I?'':$this->error);}function
set_charset($gb){if($this->send_charset($gb))return
true;$this->send_charset('utf8');return$this->query("SET NAMES $gb");}private
function
send_charset($gb){return
adminer()->executeQuery("SET NAMES $gb",function()use($gb){return
parent::set_charset($gb);});}function
select_db($cc){return
adminer()->executeQuery("USE ".idf_escape($cc),function()use($cc){return
parent::select_db($cc);});}function
query($G,$Ej=MYSQLI_STORE_RESULT){return
adminer()->executeQuery($G,function()use($G,$Ej){return
parent::query($G,$Ej);});}function
multi_query($G){return
adminer()->executeQuery($G,function()use($G){return
parent::multi_query($G);});}function
next_result(){return
self::more_results()&&parent::next_result();}function
quote($Q){return"'".$this->escape_string($Q)."'";}function
inTransaction(){return
false;}function
begin(){return(method_exists($this,'begin_transaction')?adminer()->executeQuery("BEGIN",function(){return$this->begin_transaction();}):!!$this->query("BEGIN"));}function
commit($Od=0,$A=null){return
adminer()->executeQuery("COMMIT",function(){return
parent::commit();});}function
rollback($Od=0,$A=null){return
adminer()->executeQuery("ROLLBACK",function(){return
parent::rollback();});}}}elseif(extension_loaded("mysql")&&!((ini_bool("sql.safe_mode")||ini_bool("mysql.allow_local_infile"))&&extension_loaded("pdo_mysql"))){class
Db
extends
SqlDb{private$link;function
attach(array$N,$V,#[\SensitiveParameter]
$E){if(ini_bool("mysql.allow_local_infile"))return
lang(94,"'mysql.allow_local_infile'","MySQLi","PDO_MySQL");$Ii="$N[port]$N[socket]";$A=$N["host"].($Ii!=""?":$Ii":"");$this->link=@mysql_connect(($A!=""?$A:ini_get("mysql.default_host")),($A.$V!=""?$V:ini_get("mysql.default_user")),($A.$V.$E!=""?$E:ini_get("mysql.default_password")),true,131072);if(!$this->link)return
mysql_error();$this->server_info=mysql_get_server_info($this->link);return'';}function
set_charset($gb){return$this->send_charset($gb)||$this->send_charset('utf8');}private
function
send_charset($gb){return
adminer()->executeQuery("SET NAMES $gb",function()use($gb){return
mysql_set_charset($gb,$this->link);});}function
quote($Q){return"'".mysql_real_escape_string($Q,$this->link)."'";}function
select_db($cc){return
adminer()->executeQuery("USE ".idf_escape($cc),function()use($cc){return
mysql_select_db($cc,$this->link);});}function
query($G,$hm=false){$H=adminer()->executeQuery($G,function()use($G,$hm){return@($hm?mysql_unbuffered_query($G,$this->link):mysql_query($G,$this->link));});$this->error="";if(!$H){$this->errno=mysql_errno($this->link);$this->error=mysql_error($this->link);return
false;}if($H===true){$this->affected_rows=mysql_affected_rows($this->link);$this->info=mysql_info($this->link);return
true;}return
new
Result($H);}}class
Result{var$num_rows;private$result;private$offset=0;function
__construct($H){$this->result=$H;$this->num_rows=mysql_num_rows($H);}function
fetch_assoc(){return
mysql_fetch_assoc($this->result);}function
fetch_row(){return
mysql_fetch_row($this->result);}function
fetch_field(){$I=mysql_fetch_field($this->result,$this->offset++);$I->orgtable=$I->table;$I->native_type=idx(["string"=>"varchar","real"=>"double"],$I->type,$I->type);return$I;}}}elseif(extension_loaded("pdo_mysql")){class
Db
extends
PdoDb{var$extension="PDO_MySQL";function
attach(array$N,$V,#[\SensitiveParameter]
$E){$B=[\PDO::MYSQL_ATTR_LOCAL_INFILE=>false];if(isset($_GET["select"]))$B[1012]=false;$Pk=adminer()->connectSsl();if($Pk){if($Pk['key'])$B[\PDO::MYSQL_ATTR_SSL_KEY]=$Pk['key'];if($Pk['cert'])$B[\PDO::MYSQL_ATTR_SSL_CERT]=$Pk['cert'];if($Pk['ca'])$B[\PDO::MYSQL_ATTR_SSL_CA]=$Pk['ca'];if(isset($Pk['verify']))$B[\PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT]=$Pk['verify'];}$Je=$N["host"];$Ii=$N["port"];$_k=$N["socket"];return$this->dsn("mysql:charset=utf8".($Je!=""?";host=$Je":'').($Ii!=""?";port=$Ii":($_k!=""?";unix_socket=$_k":"")),$V,$E,$B);}function
set_charset($gb){return$this->query("SET NAMES $gb");}function
select_db($cc){return$this->query("USE ".idf_escape($cc));}function
query($G,$hm=false){$this->pdo->setAttribute(\PDO::MYSQL_ATTR_USE_BUFFERED_QUERY,!$hm);return
parent::query($G,$hm);}}}class
Driver
extends
SqlDriver{static$extensions=["MySQLi","MySQL","PDO_MySQL"];static$jush="sql";static$serverSocket=true;var$unsigned=["unsigned","zerofill","unsigned zerofill"];var$functions=["char_length","date","from_unixtime","lower","round","floor","ceil","sec_to_time","time_to_sec","upper"];var$grouping=["avg","count","count distinct","group_concat","max","min","sum"];var$partitionBy=["HASH","LINEAR HASH","KEY","LINEAR KEY","RANGE","LIST"];function
operators($il){return["=","<",">","<=",">=","!=","&","LIKE","LIKE %%","REGEXP","IN","BETWEEN","FIND_IN_SET","IS NULL","NOT LIKE","NOT REGEXP","NOT IN","IS NOT NULL","SQL"];}static
function
connect($N,$V,#[\SensitiveParameter]
$E){$e=parent::connect($N,$V,$E);if(is_string($e)){if(function_exists('iconv')&&!is_utf8($e)&&strlen($Rj=iconv("windows-1252","utf-8//IGNORE",$e))>strlen($e))$e=$Rj;return$e;}$e->set_charset(charset($e));$e->query("SET sql_quote_show_create = 1, autocommit = 1");$e->flavor=(preg_match('~MariaDB~',$e->server_info)?'maria':'mysql');add_driver(DRIVER,($e->flavor=='maria'?"MariaDB":"MySQL"));return$e;}function
__construct(Db$e){parent::__construct($e);$this->types=[lang(95)=>["tinyint"=>3,"smallint"=>5,"mediumint"=>8,"int"=>10,"bigint"=>20,"decimal"=>66,"float"=>12,"double"=>21],lang(96)=>["date"=>10,"datetime"=>19,"timestamp"=>19,"time"=>10,"year"=>4],lang(97)=>["char"=>255,"varchar"=>65535,"tinytext"=>255,"text"=>65535,"mediumtext"=>16777215,"longtext"=>4294967295],lang(98)=>["enum"=>65535,"set"=>64],lang(99)=>["bit"=>20,"binary"=>255,"varbinary"=>65535,"tinyblob"=>255,"blob"=>65535,"mediumblob"=>16777215,"longblob"=>4294967295],lang(100)=>["geometry"=>0,"point"=>0,"linestring"=>0,"polygon"=>0,"multipoint"=>0,"multilinestring"=>0,"multipolygon"=>0,"geometrycollection"=>0],];$this->insertFunctions=["char"=>"md5/sha1/password/encrypt/uuid","binary"=>"md5/sha1","date|time"=>"now",];$this->editFunctions=[number_type()=>"+/-","date"=>"+ interval/- interval","time"=>"addtime/subtime","char|text"=>"concat",];if(min_version('5.7.8',10.2,$e))$this->types[lang(97)]["json"]=4294967295;if(min_version('',10.7,$e)){$this->types[lang(97)]["uuid"]=128;$this->insertFunctions['uuid']='uuid';}if(min_version('',10.5,$e)){$this->types[lang(101)]["inet6"]=39;if(min_version('','10.10',$e))$this->types[lang(101)]["inet4"]=15;}if(min_version(9,11.7,$e))$this->types[lang(95)]["vector"]=16383;if(min_version(5.7,10.2,$e))$this->generated=["STORED","VIRTUAL"];}function
unconvertFunction(array$j){return(preg_match("~binary~",$j["type"])?"<code class='jush-sql'>UNHEX</code>":($j["type"]=="bit"?doc_link(['sql'=>'bit-value-literals.html'],"<code>b''</code>"):($j["type"]=="vector"?"<code class='jush-sql'>".($this->conn->flavor=='maria'?"VEC_FromText":"STRING_TO_VECTOR")."</code>":(preg_match("~geom|point|linestring|polygon~",$j["type"])?"<code class='jush-sql' title='SRID=4326;POINT(1 2)'>".(min_version(8)?"ST_":"")."GeomFromText</code>":""))));}function
insert($R,array$O){return($O?parent::insert($R,$O):queries("INSERT INTO ".table($R)." ()\nVALUES ()"));}function
insertUpdate($R,array$K,array$Ui){$d=array_keys(reset($K));$Qi="INSERT INTO ".table($R)." (".implode(", ",$d).") VALUES\n";$Im=[];foreach($d
as$v)$Im[$v]="$v = VALUES($v)";$al="\nON DUPLICATE KEY UPDATE ".implode(", ",$Im);$Im=[];$w=0;foreach($K
as$O){$Y="(".implode(", ",$O).")";if($Im&&(strlen($Qi)+$w+strlen($Y)+strlen($al)>1e6)){if(!queries($Qi.implode(",\n",$Im).$al))return
false;$Im=[];$w=0;}$Im[]=$Y;$w+=strlen($Y)+2;}return
queries($Qi.implode(",\n",$Im).$al);}function
slowQuery($G,$Hl){if(min_version('5.7.8','10.1.2')){if($this->conn->flavor=='maria')return"SET STATEMENT max_statement_time=$Hl FOR $G";elseif(preg_match('~^(SELECT\b)(.+)~is',$G,$_))return"$_[1] /*+ MAX_EXECUTION_TIME(".($Hl*1000).") */ $_[2]";}}function
convertColumn($s,array$j){if(preg_match("~binary~",$j["type"]))return"HEX($s)";if($j["type"]=="bit")return"BIN($s + 0)";if($j["type"]=="vector")return($this->conn->flavor=='maria'?"VEC_ToText":"VECTOR_TO_STRING")."($s)";if(preg_match("~geom|point|linestring|polygon~",$j["type"])){$Qi=(min_version(8)?"ST_":"");$Ok=$Qi."SRID($s)";return"CONCAT(IF($Ok, CONCAT('SRID=', $Ok, ';'), ''), $Qi"."AsWKT($s))";}return"";}function
convertSearch($s,array$X,array$j){return($this->convertColumn($s,$j)?:(preg_match('~'.text_type().'~',$j["type"])&&!preg_match("~^utf8~",$j["collation"])&&preg_match('~[\x80-\xFF]~',$X['val'])?"CONVERT($s USING ".charset($this->conn).")":$s));}function
typeName(\stdClass$j){$A=parent::typeName($j);if($A!=""){$gm=["TINY"=>"tinyint","SHORT"=>"smallint","LONG"=>"int","INT24"=>"mediumint","LONGLONG"=>"bigint","NEWDECIMAL"=>"decimal","VAR_STRING"=>"varchar","STRING"=>"char",];return
idx($gm,$A,strtolower($A));}$gm=["decimal","tinyint","smallint","int","float","double",7=>"timestamp","bigint","mediumint","date","time","datetime","year",15=>"varchar","bit",242=>"vector",245=>"json","decimal","enum","set","tinytext","mediumtext","longtext","text","varchar","char","geometry",];$I=idx($gm,$j->type,"");return($j->charsetnr==63?str_replace(["text","varchar","char"],["blob","varbinary","binary"],$I):$I);}function
quoteBinary($Rj){return"X".q(bin2hex($Rj));}function
md5($c,array$j){if(is_blob($j)||preg_match('~'.text_type().'~',$j["type"]))return"MD5(".(is_blob($j)||preg_match("~^utf8~",$j["collation"])?$c:"CONVERT($c USING ".charset($this->conn).")").")";}function
warnings(){$H=$this->conn->query("SHOW WARNINGS");if($H&&$H->num_rows){ob_start();print_select_result($H);return
ob_get_clean();}}function
errorLine($G){return(preg_match('~ at line (\d+)$~',$this->conn->error,$_)?(int)$_[1]:0);}function
tableHelp($A,$xf=false){$jg=($this->conn->flavor=='maria');if(information_schema(DB))return
strtolower(str_replace("_","-",DB)."-".($jg?"$A-table/":str_replace("_","-",$A)."-table.html"));if(DB=="sys")return($jg?"sys-schema/":strtolower("sys-".str_replace("_","-",preg_replace('~^x\$~','',$A)).".html"));if(DB=="mysql")return($jg?"mysql$A-table/":"system-schema.html");}function
partitionsInfo($R){$Zd="FROM information_schema.PARTITIONS WHERE TABLE_SCHEMA = ".q(DB)." AND TABLE_NAME = ".q($R);$H=$this->conn->query("SELECT PARTITION_METHOD, PARTITION_EXPRESSION, PARTITION_ORDINAL_POSITION $Zd ORDER BY PARTITION_ORDINAL_POSITION DESC LIMIT 1");$J=($H?$H->fetch_row():null);if(!$J)return[];$I=[];list($I["partition_by"],$I["partition"],$I["partitions"])=$J;$si=get_key_vals("SELECT PARTITION_NAME, PARTITION_DESCRIPTION $Zd AND PARTITION_NAME != '' ORDER BY PARTITION_ORDINAL_POSITION");$I["partition_names"]=array_keys($si);$I["partition_values"]=array_values($si);return$I;}function
checkConstraints($R){$I=parent::checkConstraints($R);return($this->conn->flavor=='maria'?$I:array_map('stripslashes',$I));}function
hasCStyleEscapes(){static$Xa;if($Xa===null){$Kk=get_val("SHOW VARIABLES LIKE 'sql_mode'",1,$this->conn);$Xa=(strpos($Kk,'NO_BACKSLASH_ESCAPES')===false);}return$Xa;}function
hasEstimatedRows(){return
true;}function
isSystem($g,$L=""){return
information_schema($g,$L)||in_array($g,["mysql","sys"]);}function
lineComment(){return"#|-- ";}function
engines(){$I=[];foreach(get_rows("SHOW ENGINES")as$J){if(preg_match("~YES|DEFAULT~",$J["Support"]))$I[]=$J["Engine"];}return$I;}function
indexAlgorithms(array$il){return(preg_match('~^(MEMORY|NDB)$~',$il["Engine"])?["HASH","BTREE"]:[]);}}function
idf_escape($s){return"`".str_replace("`","``",$s)."`";}function
table($s){return
idf_escape($s);}function
get_databases($Qd){$I=get_session("dbs");if($I===null){$G="SELECT SCHEMA_NAME FROM information_schema.SCHEMATA ORDER BY SCHEMA_NAME";$Qk=microtime(true);$I=($Qd?slow_query($G):get_vals($G));if(microtime(true)-$Qk>0.1){restart_session();set_session("dbs",$I);stop_session();}}return$I;}function
limit($G,$Z,$x,$yh=0,$jk=" "){return" $G$Z".($x?$jk."LIMIT $x".($yh?" OFFSET $yh":""):"");}function
limit1($R,$G,$Z,$jk="\n"){return
limit($G,$Z,1,0,$jk);}function
db_collation($g,array$vb){static$I;if($I===null)$I=get_key_vals("SELECT SCHEMA_NAME, DEFAULT_COLLATION_NAME FROM information_schema.SCHEMATA");return$I[$g];}function
logged_user(){return
get_val("SELECT CURRENT_USER()");}function
tables_list(){return
get_key_vals("SELECT TABLE_NAME, TABLE_TYPE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ORDER BY TABLE_NAME");}function
count_tables(array$f){$I=[];foreach($f
as$g)$I[$g]=count(get_vals("SHOW TABLES IN ".idf_escape($g)));return$I;}function
table_status($A="",$Ad=false){$I=[];$G="SELECT ENGINE AS Engine, TABLE_NAME AS Name, TABLE_COMMENT AS Comment FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ".($A!=""?"AND TABLE_NAME = ".q($A):"ORDER BY Name");$L=[];foreach(($Ad?[]:get_rows($G))as$J)$L[$J["Name"]]=$J;$Ti=null;foreach(get_rows($Ad?$G:"SHOW TABLE STATUS".($A!=""?" LIKE ".q(addcslashes($A,"%_\\")):""))as$J){$ai=idx($L,$J["Name"]);if($ai){if($J["Comment"]!==$ai["Comment"]&&$J["Comment"]!==$Ti)$J["Error"]=$J["Comment"];$Ti=$J["Comment"];$J["Comment"]=$ai["Comment"];$J["Engine"]=$ai["Engine"];}if($J["Engine"]=="InnoDB")$J["Comment"]=preg_replace('~(?:(.+); )?InnoDB free: .*~','\1',$J["Comment"]);if(!isset($J["Engine"]))$J["Comment"]="";if($A!="")$J["Name"]=$A;$I[$J["Name"]]=$J;}return$I;}function
is_view(array$S){return$S["Engine"]===null;}function
fk_support(array$S){return
preg_match('~InnoDB|IBMDB2I'.(min_version(5.6)?'|NDB':'').'~i',$S["Engine"]);}function
parse_type($be){preg_match('~^([^( ]+)(?:\((.+)\))?( unsigned)?( zerofill)?$~',$be,$_);return[$_[1],$_[2],ltrim($_[3].$_[4])];}function
fields($R){$jg=(connection()->flavor=='maria');$I=[];foreach(get_rows("SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ".q($R)." ORDER BY ORDINAL_POSITION")as$J){$j=$J["COLUMN_NAME"];$U=$J["COLUMN_TYPE"];$ge=$J["GENERATION_EXPRESSION"];$yd=$J["EXTRA"];preg_match('~^(VIRTUAL|PERSISTENT|STORED)~',$yd,$fe);list($fm,$w,$om)=parse_type($U);$h=$J["COLUMN_DEFAULT"];$kc=false;if($h!=""){$jj=$jg;if($jg)$kc=!preg_match("~^('(?:[^'\\\\]|\\\\.|'')*'|NULL|[-+]?[\\d.]+)$~s",$h);elseif(preg_match('~text|json~',$fm)||preg_match('~\bDEFAULT_GENERATED\b~',$yd)){$h=stripslashes($h);$jj=preg_match("~^(_\\w+)?('(?:[^'\\\\]|\\\\.|'')*')$~s",$h,$_);if($jj)$h=$_[2];else$kc=true;}elseif(preg_match("~^[bx]'[\\da-f]*'$~i",$h))$kc=true;if($jj)$h=($h=="NULL"?null:(preg_match("~^'.*'$~s",$h)?stripslashes(idf_unescape($h)):$h));if(preg_match('~binary~',$fm)&&preg_match("~^(?:0x(\\w*)|x'(\\w*)')$~",$h,$_)){$h=pack("H*",$_[1].idx($_,2));$kc=false;}}$I[$j]=["field"=>$j,"full_type"=>$U,"type"=>$fm,"length"=>$w,"unsigned"=>$om,"default"=>($fe?($jg?$ge:stripslashes($ge)):$h),"default_sql"=>(!$fe&&$kc),"null"=>($J["IS_NULLABLE"]=="YES"),"auto_increment"=>($yd=="auto_increment"),"on_update"=>(preg_match('~\bon update current_timestamp\b~i',$yd)?"CURRENT_TIMESTAMP":""),"collation"=>$J["COLLATION_NAME"],"privileges"=>array_flip(explode(",","$J[PRIVILEGES],where,order")),"comment"=>$J["COLUMN_COMMENT"],"primary"=>($J["COLUMN_KEY"]=="PRI"),"generated"=>($fe[1]=="PERSISTENT"?"STORED":$fe[1]),"srid"=>$J["SRS_ID"],];}return$I;}function
indexes($R,$Eb=null){$I=[];foreach(get_rows("SHOW INDEX FROM ".table($R),$Eb)as$J){$A=$J["Key_name"];$I[$A]["type"]=($A=="PRIMARY"?"PRIMARY":($J["Index_type"]=="FULLTEXT"?"FULLTEXT":($J["Non_unique"]?(preg_match('~^(SPATIAL|VECTOR)$~',$J["Index_type"])?$J["Index_type"]:"INDEX"):"UNIQUE")));$I[$A]["columns"][]=$J["Column_name"];$I[$A]["lengths"][]=($J["Index_type"]=="SPATIAL"?null:$J["Sub_part"]);$I[$A]["descs"][]=null;$I[$A]["algorithm"]=$J["Index_type"];}return$I;}function
foreign_keys($R){static$_i='(?:`(?:[^`]|``)+`|"(?:[^"]|"")+")';$I=[];$Qb=get_val("SHOW CREATE TABLE ".table($R),1);if($Qb){preg_match_all("~CONSTRAINT ($_i) FOREIGN KEY ?\\(((?:$_i,? ?)+)\\) REFERENCES ($_i)(?:\\.($_i))? \\(((?:$_i,? ?)+)\\)(?: ON DELETE (".driver()->onActions."))?(?: ON UPDATE (".driver()->onActions."))?~",$Qb,$lg,PREG_SET_ORDER);foreach($lg
as$_){preg_match_all("~$_i~",$_[2],$Dk);preg_match_all("~$_i~",$_[5],$xl);$I[idf_unescape($_[1])]=["db"=>idf_unescape($_[4]!=""?$_[3]:$_[4]),"table"=>idf_unescape($_[4]!=""?$_[4]:$_[3]),"source"=>array_map('Adminer\idf_unescape',$Dk[0]),"target"=>array_map('Adminer\idf_unescape',$xl[0]),"on_delete"=>($_[6]?:"RESTRICT"),"on_update"=>($_[7]?:"RESTRICT"),];}}return$I;}function
view($A){return["select"=>preg_replace('~^(?:[^`]|`[^`]*`)*\s+AS\s+~isU','',get_val("SHOW CREATE VIEW ".table($A),1))];}function
collations(){$I=[];foreach(get_rows("SHOW COLLATION")as$J)$I[$J["Charset"]][]=$J["Collation"];ksort($I);foreach($I
as$v=>$X)sort($I[$v]);return$I;}function
information_schema($g,$L=""){return($g=="information_schema")||(min_version(5.5)&&$g=="performance_schema");}function
error(){return
h(preg_replace('~^You have an error.*syntax to use~U',"Syntax error",connection()->error));}function
create_database($g,$ub){return
queries("CREATE DATABASE ".idf_escape($g).($ub?" COLLATE ".q($ub):""));}function
drop_databases(array$f){$I=apply_queries("DROP DATABASE",$f,'Adminer\idf_escape');restart_session();set_session("dbs",null);return$I;}function
rename_database($A,$ub){$I=false;if(create_database($A,$ub)){$T=[];$Nm=[];foreach(tables_list()as$R=>$U){if($U=='VIEW')$Nm[]=$R;else$T[]=$R;}$I=(!$T&&!$Nm)||move_tables($T,$Nm,$A);drop_databases($I?[DB]:[]);}return$I;}function
auto_increment(){$Ga=" PRIMARY KEY";if($_GET["create"]!=""&&$_POST["auto_increment_col"]){foreach(indexes($_GET["create"])as$t){if(in_array($_POST["fields"][$_POST["auto_increment_col"]]["orig"],$t["columns"],true)){$Ga="";break;}if($t["type"]=="PRIMARY")$Ga=" UNIQUE";}}return" AUTO_INCREMENT$Ga";}function
alter_table($R,$A,array$k,array$Sd,$zb,$ad,$ub,$Fa,$ri){$va=[];foreach($k
as$j){if($j[1]){$h=$j[1][3];if(preg_match('~ GENERATED~',$h)){$j[1][3]=(connection()->flavor=='maria'?"":$j[1][2]);$j[1][2]=$h;}$va[]=($R!=""?($j[0]!=""?"CHANGE ".idf_escape($j[0]):"ADD"):" ")." ".implode($j[1]).($R!=""?$j[2]:"");}else$va[]="DROP ".idf_escape($j[0]);}$va=array_merge($va,$Sd);$P=($zb!==null?" COMMENT=".q($zb):"").($ad?" ENGINE=".q($ad):"").($ub?" COLLATE ".q($ub):"").($Fa!=""?" AUTO_INCREMENT=$Fa":"");if($ri){$si=[];if($ri["partition_by"]=='RANGE'||$ri["partition_by"]=='LIST'){foreach($ri["partition_names"]as$v=>$X){$Y=$ri["partition_values"][$v];$si[]="\n  PARTITION ".idf_escape($X)." VALUES ".($ri["partition_by"]=='RANGE'?"LESS THAN":"IN").($Y!=""?" ($Y)":" MAXVALUE");}}$P
.="\nPARTITION BY $ri[partition_by]($ri[partition])";if($si)$P
.=" (".implode(",",$si)."\n)";elseif($ri["partitions"])$P
.=" PARTITIONS ".(+$ri["partitions"]);}elseif($ri===null)$P
.="\nREMOVE PARTITIONING";if($R=="")return
queries("CREATE TABLE ".table($A)." (\n".implode(",\n",$va)."\n)$P");if($R!=$A)$va[]="RENAME TO ".table($A);if($P)$va[]=ltrim($P);return($va?queries("ALTER TABLE ".table($R)."\n".implode(",\n",$va)):true);}function
alter_indexes($R,$va){$eb=[];foreach($va
as$X)$eb[]=($X[2]=="DROP"?"\nDROP INDEX ".idf_escape($X[1]):"\nADD $X[0] ".($X[0]=="PRIMARY"?"KEY ":"").($X[1]!=""?idf_escape($X[1])." ":"")."(".implode(", ",$X[2]).")");return
queries("ALTER TABLE ".table($R).implode(",",$eb));}function
truncate_tables(array$T){return
apply_queries("TRUNCATE TABLE",$T);}function
drop_views(array$Nm){return
queries("DROP VIEW ".implode(", ",array_map('Adminer\table',$Nm)));}function
drop_tables(array$T){return
queries("DROP TABLE ".implode(", ",array_map('Adminer\table',$T)));}function
move_tables(array$T,array$Nm,$xl){$yj=[];foreach($T
as$R)$yj[]=table($R)." TO ".idf_escape($xl).".".table($R);if(!$yj||queries("RENAME TABLE ".implode(", ",$yj))){$oc=[];foreach($Nm
as$R)$oc[table($R)]=view($R);connection()->select_db($xl);$g=idf_escape(DB);foreach($oc
as$A=>$Mm){if(!queries("CREATE VIEW $A AS ".str_replace(" $g."," ",$Mm["select"]))||!queries("DROP VIEW $g.$A"))return
false;}return
true;}return
false;}function
copy_tables(array$T,array$Nm,$xl){queries("SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO'");foreach($T
as$R){$A=($xl==DB?table("copy_$R"):idf_escape($xl).".".table($R));if(($_POST["overwrite"]&&!queries("\nDROP TABLE IF EXISTS $A"))||!queries("CREATE TABLE $A LIKE ".table($R))||!queries("INSERT INTO $A SELECT * FROM ".table($R)))return
false;foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($R,"%_\\")))as$J){$Xl=$J["Trigger"];list($kd,$th)=trigger_event($J);if(!queries("CREATE TRIGGER ".($xl==DB?idf_escape("copy_$Xl"):idf_escape($xl).".".idf_escape($Xl))." $J[Timing] $kd".($th!=""?" $th":"")." ON $A FOR EACH ROW\n$J[Statement];"))return
false;}}foreach($Nm
as$R){$A=($xl==DB?table("copy_$R"):idf_escape($xl).".".table($R));$Mm=view($R);if(($_POST["overwrite"]&&!queries("DROP VIEW IF EXISTS $A"))||!queries("CREATE VIEW $A AS $Mm[select]"))return
false;}return
true;}function
trigger_event(array$J){$md=explode(",",$J["Event"]);$I=[];foreach(["DELETE","INSERT","UPDATE"]as$kd){if(in_array($kd,$md))$I[]=$kd;}$I=implode(" OR ",$I);if(in_array("UPDATE",$md)&&min_version('','12.0.1')&&preg_match('~\s(?:BEFORE|AFTER)\s+(.+?)\s+ON\s~is',get_val("SHOW CREATE TRIGGER ".idf_escape($J["Trigger"]),2),$_)&&preg_match('~\bOF\s+(.+)~is',$_[1],$th))return["$I OF",$th[1]];return[$I,""];}function
trigger($A,$R){if($A=="")return[];$K=get_rows("SHOW TRIGGERS WHERE `Trigger` = ".q($A));$I=reset($K);if($I)list($I["Event"],$I["Of"])=trigger_event($I);return($I?:[]);}function
triggers($R){$I=[];foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($R,"%_\\")))as$J){list($kd)=trigger_event($J);$I[$J["Trigger"]]=[$J["Timing"],$kd];}return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER"],"Event"=>(min_version('','12.0.1')?["INSERT","UPDATE","UPDATE OF","DELETE","INSERT OR UPDATE","INSERT OR UPDATE OF","DELETE OR INSERT","DELETE OR UPDATE","DELETE OR UPDATE OF","DELETE OR INSERT OR UPDATE","DELETE OR INSERT OR UPDATE OF",]:["INSERT","UPDATE","DELETE"]),"Type"=>["FOR EACH ROW"],];}function
routine($A,$U){$K=get_rows("SELECT PARAMETER_NAME, DTD_IDENTIFIER, PARAMETER_MODE, COLLATION_NAME".(support("routine_default")?", PARAMETER_DEFAULT":"")."
FROM information_schema.PARAMETERS
WHERE SPECIFIC_SCHEMA = DATABASE() AND ROUTINE_TYPE = '$U' AND SPECIFIC_NAME = ".q($A)."
ORDER BY ORDINAL_POSITION");$k=[];foreach($K
as$J){$be=$J["DTD_IDENTIFIER"];list($fm,$w,$om)=parse_type($be);$k[]=["field"=>$J["PARAMETER_NAME"],"type"=>$fm,"length"=>$w,"unsigned"=>$om,"null"=>true,"full_type"=>$be,"inout"=>($U=="FUNCTION"?"":$J["PARAMETER_MODE"]),"collation"=>$J["COLLATION_NAME"],"default"=>$J["PARAMETER_DEFAULT"],];}$I=connection()->query("SELECT
	ROUTINE_COMMENT comment,
	ROUTINE_DEFINITION definition,
	LOWER(EXTERNAL_LANGUAGE) language,
	IF(DEFINER = CURRENT_USER(), '', DEFINER) definer,
	IF(IS_DETERMINISTIC = 'YES', 'DETERMINISTIC', 'NOT DETERMINISTIC') is_deterministic,
	SQL_DATA_ACCESS data_access,
	CONCAT('SQL SECURITY ', SECURITY_TYPE) security
FROM information_schema.ROUTINES
WHERE ROUTINE_SCHEMA = DATABASE() AND ROUTINE_TYPE = '$U' AND ROUTINE_NAME = ".q($A))->fetch_assoc();if(!$I)return[];if($I['language']!='javascript'&&preg_match('~^[^\'"]+(?=[\'"])~',$I['definition'],$_)){$Pb=get_val("SHOW CREATE $U ".idf_escape($A),2);$F=strpos($Pb,"\n$_[0]");if($F)$I['definition']=substr($Pb,$F+1);}$I['options']=["DEFINER"=>$I['definer'],"DETERMINISTIC"=>$I['is_deterministic'],"SQL_DATA_ACCESS"=>$I['data_access'],"SQL_SECURITY"=>$I['security'],"COMMENT"=>$I['comment'],];if($k&&$k[0]['field']=='')$I['returns']=array_shift($k);$I['fields']=$k;return$I;}function
routines(){return
get_rows("SELECT SPECIFIC_NAME, ROUTINE_NAME, ROUTINE_TYPE, DTD_IDENTIFIER FROM information_schema.ROUTINES WHERE ROUTINE_SCHEMA = DATABASE()");}function
routine_languages(){return(min_version(9,99)?["sql"=>"sql","javascript"=>"js"]:[]);}function
routine_options($Jj){return["DEFINER"=>[],"DETERMINISTIC"=>["NOT DETERMINISTIC","DETERMINISTIC"],"SQL_DATA_ACCESS"=>["CONTAINS SQL","NO SQL","READS SQL DATA","MODIFIES SQL DATA"],"SQL_SECURITY"=>["SQL SECURITY DEFINER","SQL SECURITY INVOKER"],"COMMENT"=>[],];}function
routine_id($A,array$J){return
idf_escape($A);}function
last_id($H){return
get_val("SELECT LAST_INSERT_ID()");}function
explain(Db$e,$G){return$e->query("EXPLAIN ".(min_version(5.7)?"":"PARTITIONS ").$G);}function
found_rows(array$S,array$Z){return($Z||$S["Engine"]!="InnoDB"?null:$S["Rows"]);}function
create_sql($R,$Fa,$Yk){$I=get_val("SHOW CREATE TABLE ".table($R),1);$I=preg_replace('~(?<=^CREATE TABLE )`(?:[^`]|``)+`~',addcslashes(table($R),'\\$'),$I);if(!$Fa)$I=preg_replace('~(\n\)[^\n]*?) AUTO_INCREMENT=\d+~','\1',$I);return$I;}function
truncate_sql($R){return"TRUNCATE ".table($R);}function
use_sql($cc,$Yk=""){$A=idf_escape($cc);$I="";if(preg_match('~CREATE~',$Yk)&&($Pb=get_val("SHOW CREATE DATABASE $A",1))){set_utf8mb4($Pb);if($Yk=="DROP+CREATE")$I="DROP DATABASE IF EXISTS $A;\n";$I
.="$Pb;\n";}return$I."USE $A";}function
trigger_sql($R){$I="";foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($R,"%_\\")),null,"-- ")as$J){list($J["Event"],$J["Of"])=trigger_event($J);$I
.="\n".create_trigger(" ON ".table($J["Table"]),$J+["Type"=>"FOR EACH ROW"]).";\n";}return$I;}function
show_variables(){return
get_rows("SHOW VARIABLES");}function
show_status(){return
get_rows("SHOW STATUS");}function
process_list(){return
get_rows("SHOW FULL PROCESSLIST");}function
convert_field(array$j){return
driver()->convertColumn(idf_escape($j["field"]),$j);}function
unconvert_field(array$j,$I){if(preg_match("~binary~",$j["type"]))$I="UNHEX($I)";if($j["type"]=="bit")$I="CONVERT(b$I, UNSIGNED)";if($j["type"]=="vector")$I=(connection()->flavor=='maria'?"VEC_FromText":"STRING_TO_VECTOR")."($I)";if(preg_match("~geom|point|linestring|polygon~",$j["type"])){$Ok=+$j["srid"];if(preg_match("~^'SRID=(\\d+);(.*)~is",$I,$_)){$Ok=$_[1];$I="'$_[2]";}$I=(min_version(8)?"ST_":"")."GeomFromText($I, $Ok)";}return$I;}function
support($Bd){return
preg_match('~^(comment|columns|copy|database|drop_col|dump|event|indexes|kill|privileges|move_col|procedure|processlist|routine|sql|status|table|trigger|variables|view'.(min_version(8)?'|descidx':'').(min_version('8.0.16','10.2.1')?'|check':'').(min_version(8,99)?'|fast_status':'').(min_version(99,'11.8')?'|routine_default':'').')$~',$Bd);}function
kill_process($r){return
queries("KILL ".number($r));}function
max_connections(){return
get_val("SELECT @@max_connections");}function
types($xd=false){return[];}function
type_values($r){return"";}function
type_definition($r){return["kind"=>"","definition"=>""];}function
schemas(){return[];}function
get_schema(){return"";}function
set_schema($L,$Eb=null){return
true;}function
schema_comment($L){return"";}function
set_schema_comment($L,$zb){return
true;}}define('Adminer\JUSH',Driver::$jush);define('Adminer\SERVER',"".$_GET[DRIVER]);define('Adminer\DB',"$_GET[db]");define('Adminer\ME',preg_replace('~\?.*~','',relative_uri()).'?'.(sid()?SID.'&':'').($_GET["ext"]?"ext=".url_escape($_GET["ext"]).'&':'').(isset($_GET[DRIVER])?DRIVER."=".url_escape(SERVER).'&':'').(isset($_GET["username"])?"username=".url_escape($_GET["username"]).'&':'').(isset($_GET["db"])?'db='.url_escape(DB).'&'.(isset($_GET["ns"])?"ns=".url_escape($_GET["ns"])."&":""):''));if(isset($_GET["manifest"])){header("Content-Type: application/manifest+json; charset=utf-8");header("Cache-Control: no-cache");echo
json_encode(adminer()->manifest(),JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);exit;}function
page_header($Jl,$i="",$Va=[],$Kl="",$nh=false,$Ec=""){if($nh){header("HTTP/1.1 404 Not Found");$i=($i?:lang(102));}page_headers();if(is_ajax()&&$i){page_messages($i);exit;}if(!ob_get_level())ob_start('ob_gzhandler',4096);$Ll=$Jl.($Kl!=""?": $Kl":"");$Ml=strip_tags($Ll.(SERVER!=""&&SERVER!="localhost"?h(" - ".SERVER):"")." - ".adminer()->name());echo'<!DOCTYPE html>
<html lang=\'',LANG,'\' dir=\'',lang(103),'\' class=\'',lang(103),' nojs\'>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="robots" content="noindex">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>',$Ml,'</title>
<link rel="stylesheet" href="',h(preg_replace("~\\?.*~","",ME)."?file=default.css&version=6.3.3+735dd2f9"),'">
';$Ub=adminer()->css();if(is_int(key($Ub)))$Ub=array_fill_keys($Ub,'light');$ve=in_array('light',$Ub)||in_array('',$Ub);$se=in_array('dark',$Ub)||in_array('',$Ub);$Yb=($ve?($se?null:false):($se?:null));$_g=" media='(prefers-color-scheme: dark)'";if($Yb!==false)echo"<link rel='stylesheet'".($Yb?"":$_g)." href='".h(preg_replace("~\\?.*~","",ME)."?file=dark.css&version=6.3.3+735dd2f9")."'>\n";echo"<meta name='color-scheme' content='".($Yb===null?"light dark":($Yb?"dark":"light"))."'>\n",script_src(preg_replace("~\\?.*~","",ME)."?file=functions.js&version=6.3.3+735dd2f9");if(adminer()->head($Yb))echo"<link rel='icon' href='data:image/gif;base64,"."R0lGODlhEAAQAJEAAAQCBPz+/PwCBAROZCH5BAEAAAAALAAAAAAQABAAAAI2hI+pGO1rmghihiUdvUBnZ3XBQA7f05mOak1RWXrNq5nQWHMKvuoJ37BhVEEfYxQzHjWQ5qIAADs='>\n","<link rel='apple-touch-icon' href='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.3+735dd2f9")."'>\n";if(adminer()->manifest())echo"<link rel='manifest' href='".h(preg_replace('~\?.*~','',ME)."?manifest=")."' crossorigin='use-credentials'>\n";foreach($Ub
as$vm=>$Pg){$b=($Pg=='dark'&&!$Yb?$_g:($Pg=='light'&&$se?" media='(prefers-color-scheme: light)'":""));echo"<link rel='stylesheet'$b href='".h($vm)."'>\n";}echo"\n<body class='";adminer()->bodyClass();echo"'>\n",script((isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"onload = partial(verifyVersion, '".VERSION."');\n")."
const offlineMessage = '".js_escape(lang(104))."';
const numberFormat = '".js_escape(lang(6))."';
const numberDigits = '".js_escape(lang(7))."';
const urlSeparators = '".js_escape(ini_get("arg_separator.input"))."';"),"<div id='help' class='jush-".JUSH." jsonly hidden'".on('mouseover','helpKeep').on('mouseout','helpMouseout')."></div>\n",($Va!==null?"<div aria-owns='breadcrumb jump-form'></div>\n":""),"<div id='content' role='main'>\n","<span id='menuopen' class='jsonly'".on('click','menuToggle')."><button title='".lang(105)."' class='icon icon-move' aria-expanded='false'></button></span>\n";if($Va!==null){$Af=(class_exists('Adminer\Db')&&connection());$y=substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1);echo'<p id="breadcrumb" role="navigation">'.($Af?jump_input():'').'<a href="'.h($y?:".").'">'.get_driver(DRIVER).'</a> » ';$y=substr(preg_replace('~&(db|ns)=[^&]*~','',ME),0,-1);$N=adminer()->serverName(SERVER);$N=($N!=""?$N:lang(38));if($Va===false)echo"$N\n";else{echo"<a href='".h($y.(DB!=""&&support("single_db")?"&db=":""))."' accesskey='1' title='Alt+Shift+1'>$N</a> » ";$bk="";if(is_string($Va)){$bk=$Va;$Va=[];}if($_GET["ns"]!=""||(DB!=""&&is_array($Va))){$ec="$y&db=".url_escape(DB).(support("scheme")?"&ns=":"").(support("single_table")?"&select=":"");echo'<a href="'.h($ec.($_GET["ns"]==""?$bk:"")).'">'.h(DB).'</a> » ';}if(is_array($Va)){if($_GET["ns"]!="")echo'<a href="'.h(substr(ME,0,-1).$bk).'">'.h($_GET["ns"]).'</a> » ';foreach($Va
as$v=>$X){$qc=(is_array($X)?$X[1]:h($X));if($qc!="")echo"<a href='".h(ME."$v=").url_escape(is_array($X)?$X[0]:$X)."'>$qc</a> » ";}}echo"$Jl\n";}if($Af){echo"<form id='jump-form'>\n";hidden_fields_get();echo(DB!=""?input_hidden("db",DB):""),(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""),"</form>\n",script("jumpSetup();");}}echo"<h2 id='title'>$Ll$Ec</h2>\n","<div id='ajaxstatus' role='status' class='jsonly'></div>\n";restart_session();page_messages($i);adminer()->serviceWorker();$f=&get_session("dbs");if(DB!=""&&$f&&!in_array(DB,$f,true))$f=null;stop_session();define('Adminer\PAGE_HEADER',1);ob_flush();flush();if($nh){page_footer($nh===true?"":$nh);exit;}}function
service_worker(){$vj=has_passwords();$rb=($vj?"navigator.serviceWorker.register('".js_escape(preg_replace('~\?.*~','',ME)."?file=worker.js&version=6.3.3+735dd2f9")."', {scope: location.pathname}).catch(() => {});":"navigator.serviceWorker.getRegistration().then(registration => registration && registration.unregister());
	caches.keys().then(keys => keys.forEach(key => key.startsWith('adminer-') && caches.delete(key)));");echo
script("if (navigator.serviceWorker) {\n\t$rb\n}");}function
has_passwords(){foreach((array)$_SESSION["pwds"]as$rk){foreach($rk
as$Dm){foreach($Dm
as$E){if($E!==null)return
true;}}}return
false;}function
page_headers(){header("Content-Type: text/html; charset=utf-8");header("Cache-Control: no-cache");header("X-Frame-Options: deny");header("X-XSS-Protection: 0");header("X-Content-Type-Options: nosniff");header("Referrer-Policy: origin-when-cross-origin");foreach(adminer()->csp(csp())as$Tb){$ze=[];foreach($Tb
as$v=>$X)$ze[]="$v $X";header("Content-Security-Policy: ".implode("; ",$ze));}adminer()->headers();}function
csp(){return[["script-src"=>"'self' 'unsafe-inline' 'nonce-".get_nonce()."' 'strict-dynamic'","connect-src"=>"'self' https://www.adminer.org","frame-src"=>"https://www.adminer.org","object-src"=>"'none'","base-uri"=>"'none'","form-action"=>"'self'",],];}function
design_checksums(){$Am=[];foreach(array_keys(adminer()->css())as$vm)$Am[preg_replace('~\?.*~','',$vm)]=true;$I=[];foreach(["adminer.css","adminer-dark.css"]as$l){if($Am[$l]&&file_exists($l)){preg_match('~^/\* Adminer design ([-\w]+) \*/~',file_get_contents($l),$_);$I[$l]=[(string)$_[1],Plugins::checksum($l)];}}return$I;}function
official_design_checksums(){return['adminer-dark/adminer-dark.css'=>'a26bcd7b','brade/adminer.css'=>'be4161f0','bueltge/adminer.css'=>'1a8f00b4','cpanel/adminer.css'=>'59ce604e','dracula/adminer-dark.css'=>'cfaf61dd','esterka/adminer.css'=>'1f805f36','flat/adminer.css'=>'49a61af9','galkaev/adminer-dark.css'=>'16c46f94','haeckel/adminer.css'=>'147a3565','hever/adminer.css'=>'c9d1d11c','konya/adminer.css'=>'2b409696','lavender-light/adminer.css'=>'bf03f5d7','lucas-sandery/adminer.css'=>'6596353','mancave/adminer-dark.css'=>'d9169f12','mvt/adminer.css'=>'ebd3afdc','nette/adminer.css'=>'a8babfc5','ng9/adminer.css'=>'488583cf','nicu/adminer.css'=>'bded6cdf','pappu687/adminer.css'=>'b58d128c','paranoiq/adminer.css'=>'64d27e5','pepa-linha/adminer.css'=>'baf25f0','pokorny/adminer.css'=>'ee9eea6d','price/adminer.css'=>'81be9a85','rmsoft/adminer.css'=>'6cd4a237','rmsoft_blue-dark/adminer.css'=>'32102a8','rmsoft_blue/adminer.css'=>'7d8d5b18','win98/adminer.css'=>'d20077a7',];}function
version_iframe(){return(isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"<noscript><iframe sandbox src='https://www.adminer.org/version/?current=".VERSION."&amp;noscript=1'></iframe></noscript>");}function
get_nonce(){static$mh;if(!$mh)$mh=base64_encode(rand_string());return$mh;}function
page_messages($i){$um=preg_replace('~^[^?]*~','',$_SERVER["REQUEST_URI"]);$Gg=idx($_SESSION["messages"],$um);if($Gg){echo"<div class='message'>".implode("</div>\n<div class='message'>",$Gg)."</div>".script("messagesPrint();");unset($_SESSION["messages"][$um]);}if($i)echo"<div class='error'>$i</div>\n";if(adminer()->error)echo"<div class='error'>".adminer()->error."</div>\n";}function
page_footer($Og=""){echo"</div>\n\n<div id='foot' class='foot'>\n<div id='menu' role='navigation' aria-label='".lang(105)."'>\n";adminer()->navigation($Og);echo"</div>\n";if($Og!="auth")echo'<form method="post">
<p class="logout">
<span title="',lang(40),'">',h($_GET["username"])."\n",'</span>
<input type=\'submit\' name=\'logout\' value=\'',lang(106),'\' id=\'logout\'>
',adminer()->donation()."\n",input_token(),'</form>
';echo"</div>\n\n",script("setupSubmitHighlight(document);");}function
int32($Xg){while($Xg>=2147483648)$Xg-=4294967296;while($Xg<=-2147483649)$Xg+=4294967296;return(int)$Xg;}function
long2str(array$W,$Pm){$Rj='';foreach($W
as$X)$Rj
.=pack('V',$X);if($Pm)return
substr($Rj,0,end($W));return$Rj;}function
str2long($Rj,$Pm){$W=array_values(unpack('V*',str_pad($Rj,4*ceil(strlen($Rj)/4),"\0")));if($Pm)$W[]=strlen($Rj);return$W;}function
xxtea_mx($Zm,$Ym,$bl,$Cf){return
int32((($Zm>>5&0x7FFFFFF)^$Ym<<2)+(($Ym>>3&0x1FFFFFFF)^$Zm<<4))^int32(($bl^$Ym)+($Cf^$Zm));}function
encrypt_string($Vk,$v){if($Vk=="")return"";$v=array_values(unpack("V*",pack("H*",md5($v))));$W=str2long($Vk,true);$Xg=count($W)-1;$Zm=$W[$Xg];$Ym=$W[0];$cj=floor(6+52/($Xg+1));$bl=0;while($cj-->0){$bl=int32($bl+0x9E3779B9);$Nc=$bl>>2&3;for($fi=0;$fi<$Xg;$fi++){$Ym=$W[$fi+1];$Wg=xxtea_mx($Zm,$Ym,$bl,$v[$fi&3^$Nc]);$Zm=int32($W[$fi]+$Wg);$W[$fi]=$Zm;}$Ym=$W[0];$Wg=xxtea_mx($Zm,$Ym,$bl,$v[$fi&3^$Nc]);$Zm=int32($W[$Xg]+$Wg);$W[$Xg]=$Zm;}return
long2str($W,false);}function
decrypt_string($Vk,$v){if($Vk=="")return"";if(!$v)return
false;$v=array_values(unpack("V*",pack("H*",md5($v))));$W=str2long($Vk,false);$Xg=count($W)-1;$Zm=$W[$Xg];$Ym=$W[0];$cj=floor(6+52/($Xg+1));$bl=int32($cj*0x9E3779B9);while($bl){$Nc=$bl>>2&3;for($fi=$Xg;$fi>0;$fi--){$Zm=$W[$fi-1];$Wg=xxtea_mx($Zm,$Ym,$bl,$v[$fi&3^$Nc]);$Ym=int32($W[$fi]-$Wg);$W[$fi]=$Ym;}$Zm=$W[$Xg];$Wg=xxtea_mx($Zm,$Ym,$bl,$v[$fi&3^$Nc]);$Ym=int32($W[0]-$Wg);$W[0]=$Ym;$bl=int32($bl-0x9E3779B9);}return
long2str($W,true);}$Ci=[];if($_COOKIE["adminer_permanent"]){foreach(explode(" ",$_COOKIE["adminer_permanent"])as$X){list($v)=explode(":",$X);$Ci[$v]=$X;}}function
add_invalid_login(){$Na=get_temp_dir()."/adminer-invalid";foreach(glob("$Na*")?:[$Na]as$l){$n=file_open_lock($l);if($n)break;}if(!$n)$n=file_open_lock("$Na-".rand_string());if(!$n)return;$pf=json_decode(stream_get_contents($n),true);$Gl=time();if($pf){foreach($pf
as$qf=>$X){if($X[0]<$Gl)unset($pf[$qf]);}}$nf=&$pf[adminer()->bruteForceKey()];if(!$nf)$nf=[$Gl+30*60,0];$nf[1]++;file_write_unlock($n,json_encode($pf));}function
check_invalid_login(array&$Ci){$pf=[];foreach(glob(get_temp_dir()."/adminer-invalid*")as$l){$n=file_open_lock($l);if($n){$pf=json_decode(stream_get_contents($n),true);file_unlock($n);break;}}$v=adminer()->bruteForceKey();$nf=idx($pf,$v,[]);$lh=($nf[1]>29?$nf[0]-time():0);if($lh>0){$i=lang(107,ceil($lh/60));if($_SERVER["HTTP_X_FORWARDED_FOR"]!=""&&$v==$_SERVER["REMOTE_ADDR"])$i
.='<br>'.lang(108,'<b>login-reverse-proxy</b>'," href='https://www.adminer.org/plugins/?version=".VERSION."'".target_blank());auth_error($i,$Ci,false);}}function
password_required(){static$I;if($I===null){$I=(bool)get_session("password_required");if(!$I){$Sb=adminer()->credentials();$I=!is_object(Driver::connect($Sb[0],$Sb[1],""));if($I)set_session("password_required",true);}}return$I;}function
require_password_link($E){$Tg="<a href='https://www.adminer.org/password/'".target_blank().">".lang(109)."</a>";if(!function_exists('password_hash'))return" $Tg";$Fi=($E!==null?$E:base64_encode(substr(hex2bin(rand_string()),0,12)));$ye=password_hash($Fi,PASSWORD_DEFAULT);$l="adminer-plugins.php";$rd=file_exists("adminer-plugins.php");if($rd)$lf=($E!==null?lang(110,"<b>$l</b>"):lang(111,"<b>$l</b>","<b>$Fi</b>"));else{$l="<button name='password_less' value='".h($ye)."' class='link'>$l</button>";$lf=($E!==null?lang(112,$l):lang(113,$l,"<b>$Fi</b>"));}$bg="\t<a>new</a> Adminer\\Password(<span class='jush-apo'>'".h($ye)."'</span>),";$I="<p>$lf
<pre><code class='jush'>".($rd?$bg:"&lt;?php\n<a>return</a> <a>array</a>(\n$bg\n);")."</code></pre>
<p>$Tg
";return" <a href='#password-less' class='toggle'>".lang(114)."</a>
<div id='password-less' class='hidden'>".($rd?$I:"<form method='post'>\n".$I.input_token()."</form>")."</div>";}if(preg_match('~^[-\w$./]+$~',$_POST["password_less"])&&verify_token()){header("Content-Type: application/octet-stream");header("Content-Disposition: attachment; filename=adminer-plugins.php");echo"<?php\nreturn array(\n\tnew Adminer\\Password('$_POST[password_less]'),\n);\n";exit;}$Ea=$_POST["auth"];if($Ea&&(!adminer()->verifyLoginToken()||verify_token())){session_regenerate_id();$Km=$Ea["driver"];$N=$Ea["server"];$V=$Ea["username"];$E=(string)$Ea["password"];$g=$Ea["db"];set_password($Km,$N,$V,$E);$_SESSION["db"][$Km][$N][$V][$g]=true;if($Ea["permanent"]){$v=implode("-",array_map('base64_encode',[$Km,$N,$V,$g]));$Wi=adminer()->permanentLogin(true);$Ci[$v]="$v:".base64_encode($Wi?encrypt_string($E,$Wi):"");cookie("adminer_permanent",implode(" ",$Ci));}if(!array_diff(array_keys($_POST),["auth","token"])||$Km!=DRIVER||$N!=SERVER||$V!==$_GET["username"]||$g!=DB)redirect(auth_url($Km,$N,$V,$g));}elseif($_POST["logout"]&&(!$_SESSION["token"]||verify_token())){Driver::disconnect();foreach(["pwds","db","dbs","queries"]as$v)set_session($v,null);unset_permanent($Ci);redirect(substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1),lang(115).' '.lang(116," href='https://www.adminer.org/donation/'".target_blank()));}elseif($Ci&&!$_SESSION["pwds"]){session_regenerate_id();$Wi=adminer()->permanentLogin();foreach($Ci
as$v=>$X){list(,$pb)=explode(":",$X);list($Km,$N,$V,$g)=array_map('base64_decode',explode("-",$v));set_password($Km,$N,$V,decrypt_string(base64_decode($pb),$Wi));$_SESSION["db"][$Km][$N][$V][$g]=true;}}function
unset_permanent(array&$Ci){foreach($Ci
as$v=>$X){list($Km,$N,$V,$g)=array_map('base64_decode',explode("-",$v));if($Km==DRIVER&&$N==SERVER&&$V==$_GET["username"]&&$g==DB)unset($Ci[$v]);}cookie("adminer_permanent",implode(" ",$Ci));}function
auth_error($i,array&$Ci,$of=true){$sk=session_name();if(isset($_GET["username"])){header("HTTP/1.1 403 Forbidden");if(($_COOKIE[$sk]||$_GET[$sk])&&!$_SESSION["token"])$i=lang(117);elseif($of&&($E=get_password())!==null){restart_session();add_invalid_login();if($E===false)$i
.=($i?'<br>':'').lang(118,target_blank(),'<code>permanentLogin()</code>');set_password(DRIVER,SERVER,$_GET["username"],null);unset_permanent($Ci);}}if(!$_COOKIE[$sk]&&$_GET[$sk]&&ini_bool("session.use_only_cookies"))$i=lang(119);$ji=session_get_cookie_params();cookie("adminer_key",($_COOKIE["adminer_key"]?:rand_string()),$ji["lifetime"]);if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();page_header(lang(42),$i,null);echo"<form method='post'>\n","<div>";if($_SERVER["HTTP_SEC_FETCH_SITE"]=="same-origin"&&hidden_fields($_POST,["auth","token"]))echo"<p class='message'>".lang(120)."\n";echo
input_token(),"</div>\n";adminer()->loginForm();echo"</form>\n";page_footer("auth");exit;}if(isset($_GET["username"])&&!class_exists('Adminer\Db')){unset($_SESSION["pwds"][DRIVER]);unset_permanent($Ci);page_header(lang(121),lang(122,implode(", ",Driver::$extensions)),false);page_footer("auth");exit;}$e='';if(isset($_GET["username"])&&is_string(get_password())){check_invalid_login($Ci);$Sb=adminer()->credentials();$e=Driver::connect($Sb[0],$Sb[1],$Sb[2]);if(is_object($e)){Db::$instance=$e;Driver::$instance=new
Driver($e);if($e->flavor)save_settings(["vendor-".DRIVER."-".SERVER=>get_driver(DRIVER)]);}}$hg=null;if(!is_object($e)||($hg=adminer()->login($_GET["username"],get_password()))!==true){$i=(is_string($e)?nl_br(h($e)):(is_string($hg)?$hg:lang(123))).(preg_match('~^ | $~',get_password())?'<br>'.lang(124):'');auth_error($i,$Ci);}if($_POST["logout"]&&$_SESSION["token"]&&!verify_token()){page_header(lang(106),lang(125));page_footer("db");exit;}if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();stop_session(true);$i='';if($_POST){if(!verify_token()){header("HTTP/1.1 403 Forbidden");$i=lang(125).' '.lang(126);}}elseif($_SERVER["REQUEST_METHOD"]=="POST"){header("HTTP/1.1 413 Content Too Large");$i=lang(127,"<b>post_max_size</b>");if(isset($_GET["sql"]))$i
.=' '.lang(128);}function
print_select_result($H,$Eb=null,array$Uh=[],&$x=0,&$Oc=false){$dg=[];$u=[];$d=[];$T=[];$Ui=[];$Sc=[];$gm=[];$I=[];$Qg=$Oc;$Oc=false;for($q=0;(!$x||$q<$x)&&is_array($J=$H->fetch_row());$q++){if(!$q){echo"<div class='scrollable'>\n","<table class='nowrap odds'".($Qg?on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown'):"").">\n","<thead><tr>";for($zf=0;$zf<count($J);$zf++){$j=$H->fetch_field();$A=$j->name;$R=(isset($j->table)?$j->table:"");$Th=(isset($j->orgtable)?$j->orgtable:"");$Sh=(isset($j->orgname)?$j->orgname:$A);$fm=driver()->typeName($j);if($Uh&&JUSH=="sql")$dg[$zf]=($A=="table"?"table=":($A=="possible_keys"?"indexes=":null));elseif($Th!=""){$ra=($R!=""?$R:$Th);if($R!="")$I[$R]=$Th;if(!isset($u[$ra])){if(!isset($Ui[$Th])){$Ui[$Th]=[];foreach(indexes($Th,$Eb)as$t){if($t["type"]=="PRIMARY"){$Ui[$Th]=array_flip($t["columns"]);break;}}}$T[$ra]=$Th;$u[$ra]=$Ui[$Th];$d[$ra]=$Ui[$Th];}if(isset($d[$ra][$Sh])){unset($d[$ra][$Sh]);$u[$ra][$Sh]=$zf;$dg[$zf]=$ra;}elseif($Qg&&isset($j->orgname)&&$j->db==DB&&!is_blob(["type"=>$fm]))$Sc[$zf]=[$ra,$Sh,preg_match('~text|json|lob~',$fm)];}$gm[$zf]=$fm;echo"<th title='".h(trim(($Th!=""?"$Th.$Sh":($j->name!=$Sh?$Sh:""))." ".$fm))."'>".h($A).($Uh?doc_link(['sql'=>"explain-output.html#explain_".strtolower($A),'mariadb'=>"explain/#the-columns-in-explain-select",]):"");}foreach($Sc
as$zf=>$cb){if($d[$cb[0]])unset($Sc[$zf]);}echo"<tbody>\n";}$Qe=[];foreach($u
as$ra=>$t){if($t&&!$d[$ra]){$s="";foreach($t
as$sb=>$zf){if($J[$zf]===null){$s=null;break;}$s
.="&where[".url_escape(bracket_escape($sb))."]=".url_escape($J[$zf]);}$Qe[$ra]=$s;}}echo"<tr>";foreach($J
as$v=>$X){$y="";if(isset($dg[$v])){if($Uh&&JUSH=="sql"){$R=$J[array_search("table=",$dg)];$y=ME.$dg[$v].url_escape($Uh[$R]!=""?$Uh[$R]:$R);}elseif(idx($Qe,$dg[$v])!==null)$y=ME."edit=".url_escape($T[$dg[$v]]).$Qe[$dg[$v]];}$Le=select_value($X,$y,['type'=>(preg_match('~binary~',$gm[$v])?'blob':$gm[$v])],null);$b="";$cb=idx($Sc,$v);if($cb&&idx($Qe,$cb[0])!==null&&is_utf8($X)){$Oc=true;$b=" data-name='".h("val[".bracket_escape($T[$cb[0]])."][".bracket_escape(substr($Qe[$cb[0]],1))."][".bracket_escape($cb[1])."]")."' data-text='".($cb[2]?1:0)."'".(html_entity_decode(strip_tags($Le),ENT_QUOTES,"UTF-8")!==$X?" data-value='".h($X)."'":"");}echo"<td".(preg_match(number_type(),$gm[$v])?" class='number'":"")."$b>$Le";}}$x=$q;echo($q?"</table>\n</div>":"<p class='message'>".lang(22))."\n";return$I;}function
textarea($A,$Y,$K=10,$wb=80,$Bf=JUSH,$gd=0,$Lf=""){echo"<textarea name='".h($A)."' rows='$K' cols='$wb' class='sqlarea jush-".h($Bf)."' spellcheck='false' wrap='off'".($gd?" data-error-line='$gd'":"").($Lf?" aria-labelledby='$Lf'":"").">\n";if(is_array($Y)){foreach($Y
as$X)echo
h($X[0])."\n\n\n";}else
echo
h($Y);echo"</textarea>";}function
select_input($b,array$B,$Y="",$Di=""){if($B&&$Y!=""&&!isset($B[$Y]))$B=[$Y=>$Y]+$B;$wl=($B?"select":"input");return"<$wl$b".($B?"><option value=''>$Di".optionlist($B,$Y,true)."</select>":" size='10' value='".h($Y)."' placeholder='$Di'>");}function
json_row($v,$X=null,$jd=true){static$Nd=true;if($Nd)echo"{";if($v!=""){echo($Nd?"":",")."\n\t\"".addcslashes($v,"\r\n\t\"\\/").'": '.($X!==null?($jd?'"'.addcslashes($X,"\r\n\"\\/").'"':$X):'null');$Nd=false;}else{echo"\n}\n";$Nd=true;}}function
flat_collations(){$vb=collations();return(is_array(reset($vb))?call_user_func_array('array_merge',array_values($vb)):$vb);}function
edit_type($v,array$j,array$vb,array$Ud=[],array$zd=[]){$U=(string)$j["type"];echo"<td><select name='".h($v)."[type]' class='type' aria-labelledby='label-type'".on_help_value().">";if($U&&!array_key_exists($U,driver()->types())&&!isset($Ud[$U])&&!in_array($U,$zd))$zd[]=$U;$Wk=driver()->structuredTypes();if($Ud)$Wk[lang(129)]=$Ud;echo
optionlist(array_merge($zd,$Wk),$U),"</select><td>","<input name='".h($v)."[length]' value='".h($j["length"])."' size='3'".(!$j["length"]&&preg_match('~var(char|binary)$~',$U)?" class='required'":"")." aria-labelledby='label-length'>","<td class='options'>",($vb?"<input list='collations' name='".h($v)."[collation]'".option_types($U,'('.text_type().')$')." value='".h($j["collation"])."' placeholder='(".lang(130).")'>":''),(driver()->unsigned?"<select name='".h($v)."[unsigned]'".option_types($U,'^$|'.number_type()).'><option>'.optionlist(driver()->unsigned,$j["unsigned"]).'</select>':''),(isset($j['on_update'])?"<select name='".h($v)."[on_update]'".option_types($U,'timestamp|datetime').'>'.optionlist([""=>"(".lang(131).")","CURRENT_TIMESTAMP"],(preg_match('~^CURRENT_TIMESTAMP~i',$j["on_update"])?"CURRENT_TIMESTAMP":$j["on_update"])).'</select>':''),($Ud?"<select name='".h($v)."[on_delete]'".option_types($U,'`')."><option value=''>(".lang(132).")".optionlist(explode("|",driver()->onActions),$j["on_delete"])."</select>":"");}function
option_types($U,$gm){return" data-types='".h($gm)."'".(preg_match("~$gm~",$U)?"":" class='hidden'");}function
process_length($w){if(JUSH=="mssql"&&preg_match('~^\s*\(?\s*max\s*\)?\s*$~i',$w))return"(max)";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*(\d+)\s+(CHAR|BYTE)\s*\)?\s*$~i',$w,$_))return"($_[1] ".strtoupper($_[2]).")";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*\*\s*,\s*(-?\d+)\s*\)?\s*$~',$w,$_))return"(*,$_[1])";$dd=driver()->enumLength;return(preg_match("~^\\s*\\(?\\s*$dd(?:\\s*,\\s*$dd)*+\\s*\\)?\\s*\$~",$w)&&preg_match_all("~$dd~",$w,$lg)?"(".implode(",",$lg[0]).")":preg_replace('~^[0-9].*~','(\0)',preg_replace('~[^-0-9,+()[\]]~','',$w)));}function
process_in($X){$X=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$X);$jj="'(?:[^']|'')*+'";$yf=(preg_match("~^\\s*$jj(?:\\s*,\\s*$jj)*+\\s*\$~",$X)&&preg_match_all("~$jj~",$X,$lg)?array_map('Adminer\idf_unescape',$lg[0]):array_map('trim',explode(",",$X)));return"(".implode(", ",array_map('Adminer\q',$yf)).")";}function
process_between($X){$jj="('(?:[^']|'')*+')";$lj=(preg_match("~^\\s*$jj\\s+AND\\s+$jj\\s*\$~i",$X,$_)?[idf_unescape($_[1]),idf_unescape($_[2])]:preg_split('~\s+AND\s+~i',trim($X)));return(count($lj)==2?q($lj[0])." AND ".q($lj[1]):"NULL AND NULL");}function
process_type(array$j,$tb="COLLATE"){return" ".(is_user_type($j["type"])?idf_escape($j["type"]):$j["type"]).process_length($j["length"]).(preg_match(number_type(),$j["type"])&&in_array($j["unsigned"],driver()->unsigned)?" $j[unsigned]":"").(preg_match('~'.text_type().'~',$j["type"])&&$j["collation"]?" $tb ".(JUSH=="mssql"&&preg_match('~^\w+$~',$j["collation"])?$j["collation"]:q($j["collation"])):"");}function
process_field(array$j,array$dm){return[idf_escape(trim($j["field"])),process_type($dm),($j["null"]?" NULL":" NOT NULL"),default_value($j),(preg_match('~timestamp|datetime~',$j["type"])&&$j["on_update"]?" ON UPDATE $j[on_update]".process_length($j["length"]):(preg_match('~'.geometry_type().'~',$j["type"])&&$j["srid"]!=""?" SRID ".number($j["srid"]):"")),(support("comment")&&$j["comment"]!=""?" COMMENT ".q($j["comment"]):""),($j["auto_increment"]?auto_increment():null),];}function
default_value(array$j){if($j["default"]===null)return"";$h=str_replace("\r","",$j["default"]);$fe=$j["generated"];$Q=!preg_match('~]$~',$j["length"])&&(preg_match('~char|binary|text|clob|json|enum|set|String~',$j["type"])||driver()->enumLength($j));$ki=(JUSH=="sqlite"||(JUSH=="sql"&&$j["default_sql"]&&!preg_match("~^(current_timestamp(\\(\\d*\\))?|[bx]'[\\da-f]*')$~i",$h)));return(in_array($fe,driver()->generated)?(JUSH=="mssql"?" AS ($h)".($fe=="VIRTUAL"?"":" $fe"):" GENERATED ALWAYS AS ($h) $fe"):(preg_match('~^GENERATED ~i',$h)?" $h":" DEFAULT ".(!$j["default_sql"]&&($Q||preg_match('~^(?![a-z])~i',$h))?(JUSH=="sql"&&preg_match('~text|json~',$j["type"])?"(".q($h).")":q($h)):($ki?"($h)":$h))));}function
edit_fields(array$k,array$vb,$U="TABLE",array$Ud=[]){$k=array_values($k);$jc=(($_POST?$_POST["defaults"]:get_setting("defaults"))?"":" class='hidden'");$_b=(($_POST?$_POST["comments"]:get_setting("comments"))?"":" class='hidden'");echo"<thead><tr>\n",($U=="PROCEDURE"?"<td>":""),"<th id='label-name'>".($U=="TABLE"?lang(133):lang(134)),"<th id='label-type'>".lang(55)."<textarea id='enum-edit' rows='4' cols='12' wrap='off' hidden></textarea>".script("qs('#enum-edit').onblur = editingLengthBlur;"),"<th id='label-length'>".lang(135),"<th>".lang(136);if($U!="TABLE"&&support("routine_default"))echo"<th id='label-default'>".lang(58);if($U=="TABLE")echo"<th id='label-null'>NULL\n","<th><input type='radio' name='auto_increment_col' value=''><abbr id='label-ai' title='".lang(57)."'>A_I</abbr>",doc_link(['sql'=>"example-auto-increment.html",'mariadb'=>"auto_increment/",]),"<th id='label-default'$jc>".lang(58),(support("comment")?"<th id='label-comment'$_b>".lang(56):"");$Qf=!support("move_col");echo"<td>".icon("plus","add[".($Qf?count($k):0)."]","+",lang(137),($Qf?on('click','editingAddLastRow'):"")),"<tbody".on('click','editingClick').on('input','editingInput').on('keydown','editingKeydown').">\n";foreach($k
as$q=>$j){$q++;$Vh=$j[($_POST?"orig":"field")];$xc=(isset($_POST["add"][$q-1])||(isset($j["field"])&&!idx($_POST["drop_col"],$q)))&&(support("drop_col")||$Vh=="");echo"<tr".($xc?"":" hidden").">\n",($U=="PROCEDURE"?"<td>".html_select("fields[$q][inout]",explode("|",driver()->inout),$j["inout"]):"")."<th>",(support("move_col")?icon("move","","↕",lang(138))." ":"");if($xc)echo"<input name='fields[$q][field]' value='".h($j["field"])."' data-maxlength='64' autocapitalize='off' aria-labelledby='label-name'".(isset($_POST["add"][$q-1])?" autofocus":"").">";echo
input_hidden("fields[$q][orig]",$Vh);edit_type("fields[$q]",$j,$vb,$Ud);if($U!="TABLE"&&support("routine_default"))echo"<td><input name='fields[$q][default]' value='".h($j["default"])."' aria-labelledby='label-default'>";if($U=="TABLE"){echo(JUSH=="sql"&&min_version(8,99)?"<input type='number' name='fields[$q][srid]'".option_types((string)$j["type"],geometry_type())." value='".h($j["srid"])."' min='0' placeholder='(SRID)' title='SRID'>":""),"<td><label class='block'>".checkbox("fields[$q][null]",1,$j["null"],"","","","label-null")."</label>","<td><label class='block'><input type='radio' name='auto_increment_col' value='$q'".($j["auto_increment"]?" checked":"")." aria-labelledby='label-ai'></label>","<td$jc>".html_select("fields[$q][generated]",array_merge(["","DEFAULT","DEFAULT SQL"],driver()->generated),$j["generated"],"","label-default")." ";$b=" name='fields[$q][default]' aria-labelledby='label-default'";$Y=h($j["default"]);echo(preg_match('~\n~',$j["default"])?"<textarea$b rows='2' cols='30' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$b value='$Y'>");if(support("comment")){$b=" name='fields[$q][comment]' data-maxlength='".(min_version(5.5)?1024:255)."' aria-labelledby='label-comment'";echo"<td$_b>".adminer()->commentInput('COLUMN',$b,$j["comment"]);}}echo"<td>",(support("move_col")?icon("plus","add[$q]","+",lang(137))." ":""),($Vh==""||support("drop_col")?icon("cross","drop_col[$q]","x",lang(139)):"");}}function
process_fields(array&$k){if($_POST["add"]){$k=array_values($k);array_splice($k,key($_POST["add"]),0,[[]]);}return$_POST["add"]||$_POST["drop_col"];}function
drop_create($Jc,$Pb,$Kc,$Bl,$Lc,$z,$Fg,$Dg,$Eg,$Bh,$hh){if($_POST["drop"])query_redirect($Jc,$z,$Fg);elseif($Bh=="")query_redirect($Pb,$z,$Eg);elseif(support("transaction_ddl")){driver()->begin();queries_redirect($z,$Dg,queries($Jc)&&queries($Pb)&&driver()->commit());driver()->rollback();}elseif($Bh!=$hh){$Rb=queries($Pb);queries_redirect($z,$Dg,$Rb&&queries($Jc));if($Rb&&$Kc)queries($Kc);}else
queries_redirect($z,$Dg,queries($Bl)&&queries($Lc)&&queries($Jc)&&queries($Pb));}function
create_trigger($Eh,array$J){$Il=" $J[Timing] $J[Event]".(preg_match('~ OF~',$J["Event"])?" $J[Of]":"");return"CREATE TRIGGER ".idf_escape($J["Trigger"]).(JUSH=="mssql"?$Eh.$Il:$Il.$Eh).preg_replace('~[\s;]+$~',''," $J[Type]\n$J[Statement]").";";}function
q_dollar($Q){$pc='$$';while(strpos($Q.$pc,$pc)!=strlen($Q))$pc='$_'.substr($pc,1);return$pc.$Q.$pc;}function
routine_collate($ub){static$hb=[];if($ub&&!$hb){foreach(collations()as$gb=>$Hm){foreach((array)$Hm
as$X)$hb[$X]=$gb;}}return($hb[$ub]?"CHARACTER SET ".q($hb[$ub])." ":"")."COLLATE";}function
create_routine($Jj,array$J){$O=[];$k=$J["fields"];ksort($k);foreach($k
as$j){if($j["field"]!=""){$gf=(preg_match("~^(".driver()->inout.")\$~",$j["inout"])?$j["inout"]:"");$h=(support("routine_default")&&$j["default"]!=""?(JUSH=="mssql"?" = ":" DEFAULT ").$j["default"]:"");$O[]="\n  ".(JUSH=="mssql"?"@$j[field]".process_type($j).$h.($gf?" $gf":""):($gf?"$gf ":"").idf_escape($j["field"]).process_type($j,routine_collate($j["collation"])).$h);}}$mc="";$B=[];foreach(routine_options($Jj)as$v=>$Im){$Y=idx($J["options"],$v,"");if($v=="DEFINER")$mc=($Y?" $v=".implode("@",array_map('Adminer\q',explode("@",$Y,2))):"");elseif(!$Im){if($Y!="")$B[]="$v ".q($Y);}elseif($Y!=reset($Im)&&in_array($Y,$Im))$B[]=$Y;}$Of=$J["language"];$nc=preg_replace('~[\s;]+$~','',$J["definition"]);$Fc=(JUSH=="pgsql"||($Of&&$Of!="sql"));$ii=($O?implode(",",$O)."\n":"");return"CREATE$mc $Jj ".table(trim($J["name"])).(JUSH=="mssql"&&$Jj=="PROCEDURE"?rtrim($ii):" ($ii)").($Jj=="FUNCTION"?"\nRETURNS".process_type($J["returns"],routine_collate($J["returns"]["collation"])):"").($Of?" LANGUAGE $Of":"").($B?"\n".implode(" ",$B):"").($Fc?" AS ".q_dollar("\n".trim($nc)."\n"):(JUSH=="mssql"?"\nAS":"")."\n$nc;");}function
remove_definer($G){$mc=implode("@",array_map('Adminer\idf_escape',explode("@",logged_user(),2)));return
preg_replace('(^([A-Z =]+) DEFINER='.preg_quote($mc).')','\1',$G);}function
object_name($U,$R,array$d){return
str_replace(["{table}","{columns}"],[$R,implode("_",$d)],adminer()->namePattern($U));}function
format_foreign_key(array$m,$A=""){$g=$m["db"];$oh=$m["ns"];return($A!=""?" CONSTRAINT ".idf_escape($A):"")." FOREIGN KEY (".implode(", ",array_map('Adminer\idf_escape',$m["source"])).") REFERENCES ".($g!=""&&$g!=$_GET["db"]?idf_escape($g).".":"").($oh!=""&&$oh!=$_GET["ns"]?idf_escape($oh).".":"").idf_escape($m["table"])." (".implode(", ",array_map('Adminer\idf_escape',$m["target"])).")".(preg_match("~^(".driver()->onActions.")\$~",$m["on_delete"])?" ON DELETE $m[on_delete]":"").(preg_match("~^(".driver()->onActions.")\$~",$m["on_update"])?" ON UPDATE $m[on_update]":"").($m["deferrable"]?" $m[deferrable]":"");}function
tar_file($l,$Nl){$I=pack("a100a8a8a8a12a12",$l,644,0,0,decoct($Nl->size),decoct(time()));$mb=8*32;for($q=0;$q<strlen($I);$q++)$mb+=ord($I[$q]);$I
.=sprintf("%06o\0 ",$mb);echo$I,str_repeat("\0",512-strlen($I));$Nl->send();echo
str_repeat("\0",511-($Nl->size+511)%512);}function
doc_version(){$pk=connection()->server_info;if(JUSH=='oracle'){preg_match('~(?:.* |^)(\d+)\.\d+\.\d+\.\d+\.\d+~s',$pk,$_);return($_[1]>=18?$_[1]:"19");}$uj=(JUSH=='sql'||connection()->flavor=='cockroach'?'~^\d+\.\d+~':'~^\d\.?\d~');$Lm=(preg_match($uj,$pk,$_)?$_[0]:"");if(JUSH=='mssql')return($Lm>=15?"sql-server-ver$Lm":($Lm==12?"azuresqldb-current":"sql-server-2017"));return$Lm;}function
doc_link(array$zi,$Cl="📖"){$Lm=doc_version();$wm=['sql'=>"https://dev.mysql.com/doc/refman/$Lm/en/",'sqlite'=>"https://www.sqlite.org/",'pgsql'=>"https://www.postgresql.org/docs/".(connection()->flavor=='cockroach'?"current":$Lm)."/",'mssql'=>"https://learn.microsoft.com/en-us/sql/",'oracle'=>"https://docs.oracle.com/en/database/oracle/oracle-database/$Lm/",];if(connection()->flavor=='maria'){$wm['sql']="https://mariadb.com/kb/en/";$zi['sql']=($zi['mariadb']?:str_replace(".html","/",$zi['sql']));}if(connection()->flavor=='cockroach'&&$zi['cockroach']){$wm['pgsql']="https://docs.cockroachlabs.com/docs/v$Lm/";$zi['pgsql']=$zi['cockroach'];}return($zi[JUSH]?" <a href='".h($wm[JUSH].$zi[JUSH].(JUSH=='mssql'?"?view=$Lm":""))."'".target_blank()." class='doc' title='".lang(140)."'>$Cl</a>":"");}function
db_size($g){if(!connection()->select_db($g))return"?";$I=0;foreach(table_status()as$S)$I+=$S["Data_length"]+$S["Index_length"];return
adminer()->formatSizeValue($I);}function
set_utf8mb4($Pb){static$O=false;if(!$O&&preg_match('~\butf8mb4~i',$Pb)){$O=true;echo"SET NAMES ".charset(connection()).";\n\n";}}if(DB==""&&isset($_GET["ns"]))redirect(remove_from_uri('ns'),null,301);if(!(DB!=""?connection()->select_db(DB):isset($_GET["sql"])||isset($_GET["dump"])||isset($_GET["database"])||isset($_GET["processlist"])||isset($_GET["privileges"])||isset($_GET["user"])||isset($_GET["variables"])||$_GET["script"]=="connect")){if(DB!=""||$_GET["refresh"]){restart_session();set_session("dbs",null);}if(DB!="")page_header(lang(17).": ".h(DB),adminer()->error(),true,"","db");else{if(!isset($_GET["db"])&&support("single_db")){$f=adminer()->databases();if($f)redirect(ME."db=".url_escape($f[0]));}if($_POST["db"]&&!$i)queries_redirect(substr(ME,0,-1),lang(141),drop_databases($_POST["db"]));page_header(lang(142),$i,false);echo"<p class='links'>\n";foreach(['database'=>lang(143),'privileges'=>lang(76),'processlist'=>lang(85),'variables'=>lang(86),'status'=>lang(87),]as$v=>$X){if(support($v))echo"<a href='".h(ME)."$v='>$X</a>\n";}echo"<p>".lang(144,get_driver(DRIVER),"<b>".h(connection()->server_info)."</b>","<b>".connection()->extension."</b>")."\n","<p>".lang(145,"<b>".h(logged_user())."</b>")."\n";$f=adminer()->databases();$Ld=$_GET["filter"];if($Ld!=""){foreach($f
as$v=>$g){if(stripos($g,$Ld)===false)unset($f[$v]);}}if($f){$Vj=support("scheme");echo"<form method='post'>\n","<table class='checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n","<thead><tr>".(support("database")?"<td class='hover'>":"")."<th".(JUSH!='mssql'?" aria-sort='ascending'":"").">".lang(17).(get_session("dbs")!==null?" - <a href='".h(ME)."refresh=1'>".lang(146)."</a>":"")."<th>".lang(147)."<th>".lang(148)."<th>".lang(149)." - <a href='".h(ME)."dbsize=1'".on('click','ajaxSetHtml',ME."script=connect").">".lang(150)."</a>"."<tbody>\n";$f=($_GET["dbsize"]?count_tables($f):array_flip($f));$q=0;foreach($f
as$g=>$T){$Ij=h(preg_replace('~&db=[^&]*~','',ME))."db=".url_escape($g);$r="db-".($q++);echo"<tr>".(support("database")?"<td class='hover'>".checkbox("db[]",$g,in_array($g,(array)$_POST["db"]),"","","",$r):""),"<th><a href='$Ij' id='$r'>".h($g)."</a>";$ub=h(db_collation($g,[]));echo"<td>".(support("database")?"<a href='$Ij".($Vj?"&amp;ns=":"")."&amp;database=' title='".lang(72)."'>$ub</a>":$ub),"<td align='right'><a href='$Ij&amp;schema=' id='tables-".h($g)."' title='".lang(75)."'>".($_GET["dbsize"]?format_number($T):"?")."</a>","<td align='right' id='size-".h($g)."'>".($_GET["dbsize"]?db_size($g):"?"),"\n";}echo"</table>\n",(support("database")?"<div class='footer'><div>\n"."<fieldset><legend>".lang(151)." <span id='selected'></span></legend><div>\n"."<input type='hidden' name='all' value=''".on('click','countDbs').">\n"."<input type='submit' name='drop' value='".lang(152)."'".confirm().">\n"."</div></fieldset>\n"."</div></div>\n":""),input_token(),"</form>\n",script("tableCheck();");}$la=adminer();$Hi=($la
instanceof
Plugins?$la->plugins:[]);$Ic=($la
instanceof
Plugins?$la->drivers:[]);$uc=design_checksums();if($Hi||$Ic||$uc){$nb=($la
instanceof
Plugins?$la->checksums():[]);$vh=Plugins::officialChecksums();$rm=function($vm){return" (<a href='$vm'".target_blank()." class='update'>".VERSION."</a>)";};$Gi=function($Hd)use($nb,$vh,$rm){return($nb[$Hd]&&$vh[$Hd]&&$nb[$Hd]!==$vh[$Hd]?$rm("https://www.adminer.org/plugins/?version=".VERSION):"");};echo"<div class='plugins'>\n","<h3>".lang(153)."</h3>\n<ul>\n";foreach($Hi
as$Ei){$sj=new
\ReflectionObject($Ei);$rc=Plugins::describe($Ei);echo"<li><b>".h(Plugins::pluginName($Ei))."</b>".($rc!=""?": $rc":"").$Gi(basename((string)$sj->getFileName(),'.php'))."\n";}foreach($Ic
as$r=>$A)echo"<li><b>".h($r)."</b>: ".h($A).$Gi(basename((string)$la->driverFiles[$r],'.php'))."\n";if($uc){$xh=official_design_checksums();foreach($uc
as$l=>$tc){list($A,$mb)=$tc;$wh=$xh["$A/$l"];echo"<li><b>".h($l)."</b>".h($A?": $A":"").($wh&&$wh!==$mb?$rm("https://www.adminer.org/?version=".VERSION."#extras"):"")."\n";}}echo"</ul>\n";adminer()->pluginsLinks();echo"</div>\n";}}page_footer("db");exit;}adminer()->afterConnect();class
TmpFile{private$handler;var$size=0;function
__construct(){$this->handler=tmpfile();}function
write($Ib){$this->size+=strlen($Ib);fwrite($this->handler,$Ib);}function
send(){fseek($this->handler,0);fpassthru($this->handler);fclose($this->handler);}}if($_GET["select"]!=""&&($_POST["edit"]||$_POST["clone"])&&!$_POST["save"])$_GET["edit"]=$_GET["select"];if(isset($_GET["callf"]))$_GET["call"]=$_GET["callf"];if(isset($_GET["function"]))$_GET["procedure"]=$_GET["function"];if(isset($_GET["download"])){$a=$_GET["download"];$k=fields($a);header("Content-Type: application/octet-stream");$Im=array_merge((array)$_GET["where"],(array)$_GET["val"]);header("Content-Disposition: attachment; filename=".friendly_url("$a-".implode("_",$Im)).".".friendly_url($_GET["field"]));$M=[idf_escape($_GET["field"])];$H=driver()->select($a,$M,[where($_GET,$k)],$M);$J=($H?$H->fetch_row():[]);echo
driver()->value($J[0],$k[$_GET["field"]]);exit;}elseif(isset($_GET["table"])){$a=$_GET["table"];$k=fields($a);if(!$k)$i=adminer()->error();$S=table_status1($a);$A=adminer()->tableName($S);$i=$i?:h($S["Error"]);page_header(($k&&is_view($S)?$S['Engine']=='materialized view'?lang(154):lang(155):lang(156)).": ".($A!=""?$A:h($a)),$i,[],"",(!$k&&driver()->primary==""),($k?doc_link([JUSH=>driver()->tableHelp($a,is_view($S))]):""));$Hj=[];foreach($k
as$v=>$j)$Hj+=$j["privileges"];adminer()->selectLinks($S,(isset($Hj["insert"])||!support("table")?"":null));$zb=$S["Comment"];if($zb!="")echo"<p class='nowrap'>".lang(56).": ".adminer()->commentValue('TABLE',$zb)."\n";if($k)adminer()->tableStructurePrint($k,$S);function
tables_links(array$T){echo"<ul>\n";foreach($T
as$J){$y=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($J["ns"]),ME);echo"<li><a href='".h($y."table=".url_escape($J["table"]))."'>".($J["ns"]!=$_GET["ns"]?"<b>".h($J["ns"])."</b>.":"").h($J["table"])."</a>";}echo"</ul>\n";}$ef=driver()->inheritsFrom($a);if($ef){echo"<h3>".lang(157)."</h3>\n";tables_links($ef);}if(support("indexes")&&driver()->supportsIndex($S)){echo"<div>\n","<h3 id='indexes'>".lang(158)."</h3>\n";$u=indexes($a);if($u)adminer()->tableIndexesPrint($u,$S);if(driver()->supportsAlterIndex($S))echo'<p class="links hover"><a href="'.h(ME).'indexes='.url_escape($a).'">'.lang(159)."</a>\n";echo"</div>\n";}if(!is_view($S)&&driver()->supportsAlterTable($S)){if(fk_support($S)){echo"<div>\n","<h3 id='foreign-keys'>".lang(129)."</h3>\n";$Ud=foreign_keys($a);$wa=function_exists('Adminer\alter_table');if($Ud){echo"<table>\n","<thead><tr><th>".lang(160)."<th>".lang(161)."<th>".lang(132)."<th>".lang(131).($wa?"<td class='hover'>":"")."<tbody>\n";$q=0;foreach($Ud
as$A=>$m){$r="fk-".($q++);echo"<tr".(!is_int($A)?" title='".h($A)."'":"").">","<th id='$r'><i>".implode("</i>, <i>",array_map('Adminer\h',$m["source"]))."</i>";$y=($m["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($m["db"]),ME):($m["ns"]!=""?preg_replace('~&ns=[^&]*~',"&ns=".url_escape($m["ns"]),ME):ME));echo"<td><a href='".h($y."table=".url_escape($m["table"]))."'>".($m["db"]!=""&&$m["db"]!=DB?"<b>".h($m["db"])."</b>.":"").($m["ns"]!=""&&$m["ns"]!=$_GET["ns"]?"<b>".h($m["ns"])."</b>.":"").h($m["table"])."</a>","(<i>".implode("</i>, <i>",array_map('Adminer\h',$m["target"]))."</i>)","<td>".h($m["on_delete"]),"<td>".h($m["on_update"]),($wa?'<td class="hover"><a href="'.h(ME.'foreign='.url_escape($a).'&name='.url_escape($A)).'"'." id='$r-alter' aria-labelledby='$r-alter $r'>".lang(162).'</a>':''),"\n";}echo"</table>\n";}echo($wa?'<p class="links hover"><a href="'.h(ME).'foreign='.url_escape($a).'">'.lang(163)."</a>\n":''),"</div>\n";}if(support("check")){echo"<div>\n","<h3 id='checks'>".lang(164)."</h3>\n";$jb=driver()->checkConstraints($a);if($jb){echo"<table>\n";$q=0;foreach($jb
as$v=>$X){$r="check-".($q++);echo"<tr".($v!=$X?" title='".h($v)."'":"").">","<td id='$r'><code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($X)),80,"</code>"),"<td class='hover'><a href='".h(ME.'check='.url_escape($a).'&name='.url_escape($v))."' id='$r-alter' aria-labelledby='$r-alter $r'>".lang(162)."</a>","\n";}echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'check='.url_escape($a).'">'.lang(165)."</a>\n","</div>\n";}}if(support(is_view($S)?"view_trigger":"trigger")&&driver()->supportsAlterTable($S)){echo"<div>\n","<h3 id='triggers'>".lang(166)."</h3>\n";$am=triggers($a);if($am){echo"<table>\n";$q=0;foreach($am
as$v=>$X){$r="trigger-".($q++);echo"<tr valign='top'><td>".h($X[0])."<td>".h($X[1])."<th id='$r'>".h($v)."<td class='hover'><a href='".h(ME.'trigger='.url_escape($a).'&name='.url_escape($v))."' id='$r-alter' aria-labelledby='$r-alter $r'>".lang(162)."</a>";$Jj=$X[2];if($Jj){$Lj=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($Jj["ns"]),ME).'function='.url_escape($Jj["function"]).'&name='.url_escape($Jj["name"]);echo", <a href='".h($Lj)."' title='".h($Jj["name"])."' id='$r-function' aria-labelledby='$r-function $r'>".lang(167)."</a>";}echo"\n";}echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'trigger='.url_escape($a).'">'.lang(168)."</a>\n","</div>\n";}$vk=driver()->shadowTables($a);if($vk){echo"<h3 id='shadow-tables'>".lang(169)."</h3>\n";tables_links($vk);}$df=driver()->inheritedTables($a);if($df){echo"<h3 id='partitions'>".lang(170)."</h3>\n";$ni=driver()->partitionsInfo($a);if($ni)echo"<p><code class='sql jush-".JUSH."'>BY ".h("$ni[partition_by]($ni[partition])")."</code>\n";tables_links($df);}}elseif(isset($_GET["schema"])){page_header(lang(75),"",[],h(DB.($_GET["ns"]?".$_GET[ns]":"")));function
schema_column($R,array$rj,array&$d){if(!isset($d[$R])){$d[$R]=0;foreach((array)idx($rj,$R)as$A=>$tj){if($A!=$R)$d[$R]=max($d[$R],schema_column($A,$rj,$d)+1);}}return$d[$R];}function
type_class($U){foreach(['char'=>'text','date'=>'time|year','binary'=>'blob','enum'=>'set',]as$v=>$X){if(preg_match("~$v|$X~",$U))return" class='$v'";}}$nl=[];$pl=[];$ol=[];$Ed=[];$da=($_GET["schema"]?:$_COOKIE["adminer_schema-".str_replace(".","_",DB)]);preg_match_all('~([^:]+):([-0-9.]+)x([-0-9.]+)(_|$)~',$da,$lg,PREG_SET_ORDER);foreach($lg
as$q=>$_){$nl[$_[1]]=[(float)$_[2],(float)$_[3]];$pl[]="\n\t'".js_escape($_[1])."': [ $_[2], $_[3] ]";}$L=[];$rj=[];$Ud=[];$ta=driver()->allFields();$De=[];$ql=[];foreach(table_status('',true)as$R=>$S){if(!is_view($S)){if(adminer()->tableName($S)!=""&&!$S["dependent"])$ql[$R]=$S;else$De[$R]=true;}}foreach($ql
as$R=>$S){$F=0;$L[$R]["fields"]=[];foreach($ta[$R]as$j){$F+=1.25;$Ed[$R][$j["field"]]=$F;$L[$R]["fields"][$j["field"]]=$j;}foreach(adminer()->foreignKeys($R)as$X){if($X["db"]==""&&$X["ns"]==""&&!$De[$X["table"]]){$Ud[$R][]=$X;$rj[$X["table"]][$R]=[];}}}$d=[];$je=[];$Xm=[];$oe=[];foreach(array_keys($L)as$A)schema_column($A,$rj,$d);arsort($d);foreach($d
as$A=>$c){$Mg=null;foreach((array)idx($Ud,$A)as$X){if($X["table"]!=$A&&$L[$X["table"]])$Mg=($Mg===null?$d[$X["table"]]:min($Mg,$d[$X["table"]]));}$d[$A]=max($c,(int)$Mg-1);}$sl=[];foreach($L
as$A=>$R){$c=$d[$A];$je[$c][]=$A;$Fl=.75*strlen($A);foreach($R["fields"]as$j)$Fl=max($Fl,.65*strlen($j["field"]));$sl[$A]=ceil($Fl)+1;$Xm[$c]=max(idx($Xm,$c,0),$sl[$A]);}foreach($Ud
as$A=>$Hm){foreach($Hm
as$X){$ne=$d[$A]+(idx($d,$X["table"],$d[$A])>$d[$A]?1:0);$oe[$ne]=idx($oe,$ne,0)+1;}}ksort($je);$Be=0;$Wm=0;$xb=0;$Si=null;$ll=[];foreach($je
as$c=>$T){if($Si!==null){$xb=round($xb+$Xm[$Si]+1.7+idx($oe,$c,0)*.1,1);$C=[];foreach($T
as$A){$bl=0;$Ob=0;$eh=array_keys((array)idx($rj,$A));foreach((array)idx($Ud,$A)as$X)$eh[]=$X["table"];foreach($eh
as$Yg){if($L[$Yg]&&$d[$Yg]<$c){$bl+=$L[$Yg]["pos"][0];$Ob++;}}$C[$A]=($Ob?$bl/$Ob:$Be);}asort($C);$T=array_keys($C);}$Ql=0;foreach($T
as$A){$F=1.25*count($L[$A]["fields"]);$L[$A]["pos"]=($nl[$A]?:[$Ql,$xb]);$ll[$A]=$L[$A]["pos"][1];$Ql+=2.5+$F;$Be=max($Be,$L[$A]["pos"][0]+2.5+$F);$Wm=max($Wm,round($L[$A]["pos"][1]+$Xm[$c],1));if(!$nl[$A])$ol[]="\n\t'".js_escape($A)."': [ ".$L[$A]["pos"][0].", ".$L[$A]["pos"][1]." ]";}$Si=$c;}$Uf=[];$Oa=[];foreach($Ud
as$A=>$Hm){foreach($Hm
as$X){$yl=idx($ll,$X["table"],$ll[$A]);$Ek=$ll[$A]+$Xm[$d[$A]];$Gj=($yl-1>$Ek);$Sf=($Gj?$Ek+1:min($ll[$A],$yl)-1);$Na=idx($Oa,(string)$Sf,0);$Oa[(string)$Sf]=$Na+1;$Sf=round($Gj?min($Sf+$Na*.1,$yl-1):$Sf-$Na*.1,1);while($Uf[(string)$Sf])$Sf-=.0001;$L[$A]["references"][$X["table"]][(string)$Sf]=[$X["source"],$X["target"]];$rj[$X["table"]][$A][(string)$Sf]=$X["target"];$Uf[(string)$Sf]=true;}}echo'<div id="schema" style="height: ',$Be,'em; width: ',$Wm,'em;">
<script',nonce(),'>
const tablePos = {',implode(",",$pl)."\n",'};
const tablePosDefault = {',implode(",",$ol)."\n",'};
const em = qs(\'#schema\').offsetHeight / ',$Be,';
document.onmousemove = schemaMousemove;
document.onmouseup = event => schemaMouseup(event, \'',js_escape(DB),'\');
</script>
';foreach($L
as$A=>$R){echo"<div class='table'".on('mousedown','schemaMousedown')." style='top: ".$R["pos"][0]."em; left: ".$R["pos"][1]."em; width: ".$sl[$A]."em;'>",'<a href="'.h(ME).'table='.url_escape($A).'"><b>'.h($A)."</b></a>";foreach($R["fields"]as$j){$X='<span'.type_class($j["type"]).' title="'.h($j["type"].($j["length"]?"($j[length])":"").($j["null"]?" NULL":'')).'">'.h($j["field"]).'</span>';echo"<br>".($j["primary"]?"<i>$X</i>":$X);}foreach((array)$R["references"]as$zl=>$tj){foreach($tj
as$Sf=>$oj){$Tf=$Sf-$R["pos"][1];$Yk=($Tf>0?"left: 100%; width: calc($Tf"."em - 100%)":"left: $Tf"."em");$Wm=($Tf>0?"100%":(-$Tf)."em");$q=0;foreach($oj[0]as$Dk)echo"\n<div class='references' title='".h($zl)."' id='refs$Sf-".($q++)."' style='$Yk"."; top: ".$Ed[$A][$Dk]."em; padding-top: .5em;'>"."<div style='border-top: 1px solid gray; width: $Wm;'></div></div>";}}foreach((array)$rj[$A]as$zl=>$tj){foreach($tj
as$Sf=>$_l){$Tf=$Sf-$R["pos"][1];$q=0;foreach($_l
as$xl)echo"\n<div class='references arrow' title='".h($zl)."' id='refd$Sf-".($q++)."' style='left: $Tf"."em; top: ".$Ed[$A][$xl]."em;'>"."<div style='height: .5em; border-bottom: 1px solid gray; width: ".(-$Tf)."em;'></div>"."</div>";}}echo"\n</div>\n";}foreach($L
as$A=>$R){foreach((array)$R["references"]as$zl=>$tj){if($L[$zl]){foreach($tj
as$Sf=>$oj){$Ng=$Be;$tg=-10;foreach($oj[0]as$v=>$Dk){$Ji=$R["pos"][0]+$Ed[$A][$Dk];$Ki=$L[$zl]["pos"][0]+$Ed[$zl][$oj[1][$v]];$Ng=min($Ng,$Ji,$Ki);$tg=max($tg,$Ji,$Ki);}echo"<div class='references' id='refl$Sf' style='left: $Sf"."em; top: $Ng"."em; padding: .5em 0;'><div style='border-right: 1px solid gray; margin-top: 1px; height: ".($tg-$Ng)."em;'></div></div>\n";}}}}echo'</div>
<p class="links"><a href="',h(ME."schema=".url_escape($da)),'" id="schema-link">',lang(171),'</a>
';}elseif(isset($_GET["dump"])){$a=$_GET["dump"];if($_POST&&!$i){$h=["auto_increment"=>''];foreach(["type","routine","event","trigger"]as$dl){if(support($dl))$h[$dl."s"]='';}save_settings(array_intersect_key($_POST+$h,array_flip(["output","format","db_style","schema_style","table_style","data_style"])+$h),"adminer_export");$sa=(DB==""||$_GET["ns"]==="");$T=array_flip((array)$_POST["tables"])+array_flip((array)$_POST["data"]);$vd=dump_headers((count($T)==1?key($T):DB),($sa||count($T)>1));$vf=preg_match('~sql~',$_POST["format"]);if($vf){echo"-- Adminer ".VERSION." ".get_driver(DRIVER)." ".str_replace("\n"," ",connection()->server_info)." dump\n\n";if(JUSH=="sql"){echo"SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
".($_POST["data_style"]?"SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';
":"")."
";connection()->query("SET time_zone = '+00:00'");connection()->query("SET sql_mode = ''");}}$Yk=$_POST["db_style"];$f=[DB];if(DB==""){$f=$_POST["databases"];if(is_string($f))$f=explode("\n",rtrim(str_replace("\r","",$f),"\n"));}foreach((array)$f
as$g){adminer()->dumpDatabase($g);if(connection()->select_db($g)){if($vf&&$Yk)echo
use_sql($g,$Yk).";\n\n";foreach(($_GET["ns"]===""?(array)$_POST["schemas"]:(DB!=""||!support("scheme")?[""]:adminer()->schemas()))as$L){if($L!=""){if(DB==""&&information_schema(DB,$L))continue;set_schema($L);}if($vf&&$_POST["schema_style"]&&function_exists('Adminer\use_schema_sql'))echo
use_schema_sql($_GET["ns"],$_POST["schema_style"]).";\n\n";$Uk=($_POST["table_style"]||$_POST["data_style"]?table_status('',true):[]);$ud=[];$bc=[];foreach($Uk
as$A=>$S){if($sa||in_array($A,(array)$_POST["tables"]))$ud[$A]=$S;if($sa||in_array($A,(array)$_POST["data"]))$bc[$A]=$S;}if($vf){if($_POST["table_style"]=="DROP+CREATE"&&function_exists('Adminer\drop_sql'))echo
drop_sql($ud);if($_POST["data_style"]=="TRUNCATE+INSERT"&&function_exists('Adminer\truncate_all_sql')){$bm=[];foreach($bc
as$A=>$S){if(!is_view($S)&&!($_POST["table_style"]=="DROP+CREATE"&&isset($ud[$A])))$bm[]=$A;}echo
truncate_all_sql($bm);}$ci="";if($_POST["types"]){foreach(types()as$r=>$U){$nc=type_definition($r);$sh=($nc["kind"]=='d'?"DOMAIN":"TYPE");if($nc["definition"])$ci
.=($Yk!='DROP+CREATE'?"DROP $sh IF EXISTS ".table($U).";;\n":"")."CREATE $sh ".table($U)." $nc[definition];\n\n";else$ci
.="-- Could not export type ".preg_replace('~[\r\n]+~',' ',$U)."\n\n";}}if($_POST["routines"]){foreach(routines()as$J){$A=$J["ROUTINE_NAME"];$Jj=$J["ROUTINE_TYPE"];$cf=routine($J["SPECIFIC_NAME"],$Jj);if($cf["definition"]!=""){$Pb=create_routine($Jj,["name"=>$A]+$cf);set_utf8mb4($Pb);$ci
.=($Yk!='DROP+CREATE'?"DROP $Jj IF EXISTS ".table($A).";;\n":"")."$Pb;\n\n";}else$ci
.="-- Could not export ".strtolower($Jj)." ".preg_replace('~[\r\n]+~',' ',$A)."\n\n";}}if($_POST["events"]){foreach(get_rows("SHOW EVENTS",null,"-- ")as$J){$Pb=remove_definer(get_val("SHOW CREATE EVENT ".idf_escape($J["Name"]),3));set_utf8mb4($Pb);$ci
.=($Yk!='DROP+CREATE'?"DROP EVENT IF EXISTS ".idf_escape($J["Name"]).";;\n":"")."$Pb;;\n\n";}}echo($ci&&JUSH=='sql'?"DELIMITER ;;\n\n$ci"."DELIMITER ;\n\n":$ci);}if($_POST["table_style"]||$_POST["data_style"]){$Nm=[];$si=[];$ij=[];foreach($Uk
as$A=>$S){if(isset($Uk[$S["partition_of"]]))$si[$S["partition_of"]][]=$A;else$ij[]=$A;}$Rh=[];while($ij){$A=array_shift($ij);$Rh[$A]=$Uk[$A];$ij=array_merge((array)$si[$A],$ij);}foreach($Rh
as$A=>$S){$R=array_key_exists($A,$ud);$Zb=(array_key_exists($A,$bc)&&!array_intersect((array)$si[$A],array_keys($bc)));if($R||$Zb){$Nl=null;if($vd=="tar"){$Nl=new
TmpFile;ob_start([$Nl,'write'],1e5);}adminer()->dumpTable($A,($R?$_POST["table_style"]:""),(is_view($S)?2:0));if(is_view($S))$Nm[]=$A;elseif($Zb){$k=fields($A);$M=["*"];$Lb=convert_fields($k,$k);if($Lb)$M[]=substr($Lb,2);adminer()->dumpData($A,$_POST["data_style"],"",$M);}if($vf&&$_POST["triggers"]&&$R&&($am=trigger_sql($A)))echo"\nDELIMITER ;;\n$am\nDELIMITER ;\n";if($vd=="tar"){ob_end_flush();tar_file((DB!=""?"":"$g/")."$A.csv",$Nl);}elseif($vf)echo"\n";}}if($vf&&$_POST["table_style"]&&function_exists('Adminer\foreign_keys_sql')){foreach($ud
as$A=>$S){if(!is_view($S))echo
foreign_keys_sql($A);}}if($vf){foreach($Nm
as$Mm)adminer()->dumpTable($Mm,$_POST["table_style"],1);}if($vd=="tar")echo
pack("x1024");}}}}adminer()->dumpFooter();exit;}page_header(lang(81),$i,($_GET["export"]!=""?["table"=>$_GET["export"]]:[]),h(DB));echo'
<form method="post">
<table class="layout">
';$fc=['','USE','DROP+CREATE','CREATE'];$Tj=(JUSH=="mssql"?['','DROP+CREATE','CREATE']:$fc);$rl=['','DROP+CREATE','CREATE'];$ac=['','TRUNCATE+INSERT','INSERT'];if(JUSH=="sql")$ac[]='INSERT+UPDATE';$J=get_settings("adminer_export");if(!$J)$J=["output"=>"text","format"=>"sql","db_style"=>(DB!=""?"":"CREATE"),"schema_style"=>"","table_style"=>"DROP+CREATE","data_style"=>"INSERT"];echo"<tr><th>".lang(172)."<td>".html_radios("output",adminer()->dumpOutput(),$J["output"])."\n","<tr><th>".lang(173)."<td>".html_radios("format",adminer()->dumpFormat(),$J["format"])."\n",(JUSH=="sqlite"?"":"<tr><th>".lang(17)."<td>".html_select('db_style',$fc,$J["db_style"]).(support("type")?checkbox("types",1,$J["types"],lang(0)):"").(support("routine")?checkbox("routines",1,$J["routines"],lang(77)):"").(support("event")?checkbox("events",1,$J["events"],lang(79)):"")),(function_exists('Adminer\use_schema_sql')?"<tr><th>".lang(16)."<td>".html_select('schema_style',$Tj,$J["schema_style"]):""),"<tr><th>".lang(148)."<td>".html_select('table_style',$rl,$J["table_style"]).checkbox("auto_increment",1,$J["auto_increment"],lang(57)).(support("trigger")?checkbox("triggers",1,$J["triggers"],lang(166)):""),"<tr><th>".lang(174)."<td>".html_select('data_style',$ac,$J["data_style"]),'</table>
';adminer()->dumpPrint();echo'<p><input type=\'submit\' value=\'',lang(81),'\'>
',input_token(),'
<table',on('click','dumpClick'),'>
';$Ri=[];if($_GET["ns"]===""&&support("scheme")){echo"<thead><tr><th style='text-align: left;'>","<label class='block'><input type='checkbox' id='check-schemas' checked class='jsonly' title='".lang(175)."'".on('click','formCheck','^schemas\[').">".lang(16)."</label>","<tbody>\n";foreach(adminer()->schemas()as$L){if(!information_schema(DB,$L))echo"<tr><td>".checkbox("schemas[]",$L,true,$L,"","block")."\n";}}elseif(DB!=""){$kb=($a!=""?"":" checked");echo"<thead><tr>","<th style='text-align: left;'><label class='block'><input type='checkbox' id='check-tables'$kb class='jsonly' title='".lang(175)."'".on('click','formCheck','^tables\[').">".lang(156)."</label>","<th style='text-align: right;'><label class='block'>".lang(174)."<input type='checkbox' id='check-data'$kb class='jsonly' title='".lang(175)."'".on('click','formCheck','^data\[')."></label>","<tbody>\n";$Nm="";$ul=tables_list();foreach($ul
as$A=>$U){$Qi=preg_replace('~_.*~','',$A);$kb=($a==""||$a==(substr($a,-1)=="%"?"$Qi%":$A));$Vi="<tr><td>".checkbox("tables[]",$A,$kb,$A,"","block");if($U!==null&&!preg_match('~table~i',$U))$Nm
.="$Vi\n";else
echo"$Vi<td align='right'><label class='block'><span id='Rows-".h($A)."'></span>".checkbox("data[]",$A,$kb)."</label>\n";$Ri[$Qi]++;}echo$Nm;if($ul)echo
script("ajaxSetHtml('".js_escape(ME)."script=db');");}else{$f=adminer()->databases();echo"<thead><tr><th style='text-align: left;'>","<label class='block'>".($f?"<input type='checkbox' id='check-databases'".($a==""?" checked":"")." class='jsonly' title='".lang(175)."'".on('click','formCheck','^databases\[').">":"").lang(17)."</label>","<tbody>\n";if($f){foreach($f
as$g){if(!information_schema($g)){$Qi=preg_replace('~_.*~','',$g);echo"<tr><td>".checkbox("databases[]",$g,$a==""||$a=="$Qi%",$g,"","block")."\n";$Ri[$Qi]++;}}}else
echo"<tr><td><textarea name='databases' rows='10' cols='20'></textarea>";}echo'</table>
</form>
';$Nd=true;foreach($Ri
as$v=>$X){if($v!=""&&$X>1){echo($Nd?"<p>":" ")."<a href='".h(ME)."dump=".url_escape("$v%")."'>".h($v)."</a>";$Nd=false;}}}elseif(isset($_GET["privileges"])){page_header(lang(76));echo'<p class="links"><a href="'.h(ME).'user=">'.lang(176)."</a>";$H=connection()->query("SELECT User, Host FROM mysql.".(DB==""?"user":"db WHERE ".q(DB)." LIKE Db")." ORDER BY Host, User");$he=$H;if(!$H)$H=connection()->query("SELECT SUBSTRING_INDEX(CURRENT_USER, '@', 1) AS User, SUBSTRING_INDEX(CURRENT_USER, '@', -1) AS Host");echo"<form><p>\n";hidden_fields_get();echo
input_hidden("db",DB),($he?"":input_hidden("grant")),"<table class='odds'>\n","<thead><tr><th>".lang(40)."<th>".lang(38)."<td class='hover'><tbody>\n";$q=0;while($J=$H->fetch_assoc()){$r="user-".($q++);echo"<tr><td id='$r'>".h($J["User"]),"<td id='$r-host'>".h($J["Host"]),'<td class="hover"><a href="'.h(ME.'user='.url_escape($J["User"]).'&host='.url_escape($J["Host"])).'"'." id='$r-edit' aria-labelledby='$r-edit $r $r-host'>".lang(20)."</a>\n";}if(!$he||DB!="")echo"<tr><td><input name='user' autocapitalize='off'>","<td><input name='host' value='localhost' autocapitalize='off'>","<td class='hover'><input type='submit' value='".lang(20)."'>\n";echo"</table>\n","</form>\n";}elseif(isset($_GET["sql"])){$cg=driver()->lineComment();$Fk="(?:\\s|\xEF\xBB\xBF|/\\*[\s\S]*?\\*/|(?:$cg)[^\n]*\n?|--\r?\n)";$Nk="~^(?:$Fk|;)*+(ATTACH|VACUUM\\b.*\\bINTO)\\b~is";if(!$i&&$_POST["export"]&&JUSH=="sqlite"&&preg_match($Nk,$_POST["query"],$_)!==0)$i=lang(177,preg_match('~ATTACH~i',$_[1])?'ATTACH':'VACUUM INTO');if(!$i&&$_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers("sql");if($_POST["format"]=="sql")echo"$_POST[query]\n";else{adminer()->dumpTable("","");adminer()->dumpData("","table",$_POST["query"]);adminer()->dumpFooter();}exit;}if(!$i&&$_POST["val"]){$oa=0;$Zk=true;$db=[];$Qj=0;foreach($_POST["val"]as$K)$Qj+=count($K);$Qa=$Qj>1&&driver()->begin();foreach($_POST["val"]as$jl=>$K){$R=bracket_escape($jl,true);$k=fields($R);$kl=indexes($R);foreach($K
as$s=>$J){parse_str(bracket_escape($s,true),$Z);$jm=[];foreach($Z["where"]as$v=>$X)$jm[bracket_escape($v,true)]=$X;if(!$k||$Z["null"]||array_diff_key($jm,$k)||!unique_array($jm,$kl)){$Zk=false;break
2;}$O=[];$M=[];foreach($J
as$Df=>$X){$v=bracket_escape($Df,true);$j=idx($k,$v);if(!$j){$Zk=false;break
3;}$O[idf_escape($v)]=(preg_match('~char|text~',$j["type"])||$X!=""?adminer()->processInput($j,$X):"NULL");$M[$Df]=$v;}$hj=where($Z,$k);if(!driver()->update($R,$O," WHERE $hj",0," ")){$Zk=false;break
2;}$oa+=connection()->affected_rows;$d=[];foreach($M
as$v)$d[]=idf_escape($v);$sm=driver()->select($R,$d,[$hj],$d);$ih=($sm?$sm->fetch_row():[]);$zf=0;foreach($M
as$Df=>$v){$j=$k[$v];$Xk=['type'=>(preg_match('~binary~',$j["type"])?'blob':$j["type"])];$db["val[$jl][$s][$Df]"]=select_value(idx($ih,$zf++),"",$Xk,null);}}}if($Qa&&$Zk)$Zk=driver()->commit();queries_redirect(null,lang(178,$oa),$Zk);if($Qa&&!$Zk)driver()->rollback();page_headers();page_messages($i);foreach($db
as$A=>$X)echo"<div data-name='".h($A)."' hidden>$X</div>\n";exit;}restart_session();$He=&get_session("queries");$Ge=&$He[DB];if(!$i&&$_POST["clear"]){$Ge=[];redirect(remove_from_uri("history"));}stop_session();$ma=get_settings("adminer_import");if($_POST&&$ma)save_settings($ma,"adminer_import");page_header((isset($_GET["import"])?lang(80):lang(69)),$i);$gd=0;function
query_error_line($Cl,$yh,$G,$bg){return
substr_count(substr($Cl,0,$yh),"\n")+($bg?:substr_count(substr($G,0,strspn($G," \t\r\n")),"\n")+1);}if(!$i&&$_POST&&!(isset($_GET["import"])&&adminer()->importProcess())){$pc=driver()->delimiter;$n=false;$l="";if(!isset($_GET["import"]))$G=$_POST["query"];elseif($_POST["webfile"]){$Ik=adminer()->importServerPath();$Ik=(file_exists($Ik)?$Ik:"compress.zlib://$Ik.gz");$l=basename($Ik);$n=@fopen($Ik,"rb");$G=($n?fread($n,1e6):false);}else{$G=get_file("sql_file",true,$pc);$l=implode(", ",(array)$_FILES["sql_file"]["name"]);}if(is_string($G)){if(($Ag=ini_bytes("memory_limit"))!="-1")ini_set("memory_limit",max($Ag,strval(2*strlen($G)+memory_get_usage()+8e6)));if($G!=""&&strlen($G)<1e6){$cj=$G.(preg_match("~$pc\\s*\$~",$G)?"":$pc);if(!$Ge||first(end($Ge))!=$cj){restart_session();$Ge[]=[$cj,time()];set_session("queries",$He);stop_session();}}$yh=0;$gj=0;$Xc=true;$Nb=false;$Hg=false;$Eb=connect();if($Eb&&DB!=""){$Eb->select_db(DB);if($_GET["ns"]!="")set_schema($_GET["ns"],$Eb);}$yb=0;$hd=[];$li='[\'"'.(JUSH=="sql"?'`':(JUSH=="sqlite"?'`[':(JUSH=="mssql"?'[':''))).']|/\*|'.$cg.'|$'.(JUSH=="pgsql"?'|\$([a-zA-Z]\w*)?\$':'');$Rl=microtime(true);while($G!=""){if(!$yh&&preg_match("~^$Fk*+DELIMITER\\s+(\\S+)~i",$G,$_)){$pc=preg_quote($_[1]);$G=substr($G,strlen($_[0]));$gj+=strlen($_[0]);}elseif(!$yh&&JUSH=='pgsql'&&preg_match("~^($Fk*+COPY\\s+)[^;]+\\s+FROM\\s+stdin;~i",$G,$_)){$pc="\n\\\\\\.\r?\n";$Nb=true;$yh=strlen($_[0]);}elseif(!$yh&&JUSH=='pgsql'&&preg_match("~^$Fk*+\\\\connect[ \t][^\n]*~",$G,$_)){$pc="\n";$Hg=true;$yh=strlen($_[0]);}else{preg_match("($pc\\s*|$li)",$G,$_,PREG_OFFSET_CAPTURE,$yh);list($Wd,$F)=$_[0];if(!$Wd&&$n&&!feof($n))$G
.=fread($n,1e5);else{if(!$Wd&&rtrim($G)=="")break;$yh=$F+strlen($Wd);if($Wd&&!preg_match("(^$pc)",$Wd)){$Ya=driver()->hasCStyleEscapes()||(JUSH=="pgsql"&&($F>0&&strtolower($G[$F-1])=="e"));$_i=($Wd=='/*'?'\*/':($Wd=='['?']':(preg_match("~^(?:$cg)~",$Wd)?"\n":preg_quote($Wd).($Ya?'|\\\\.':''))));while(preg_match("($_i|\$)s",$G,$_,PREG_OFFSET_CAPTURE,$yh)){$Rj=$_[0][0];if(!$Rj&&$n&&!feof($n))$G
.=fread($n,1e5);else{$yh=$_[0][1]+strlen($Rj);if(!$Rj||$Rj[0]!="\\")break;}}}else{$cj=substr($G,0,$F+($Nb?3:0));$G=substr($G,$yh);$dj=$gj;$gj+=$yh;$yh=0;if($Nb||$Hg){$pc=driver()->delimiter;$Nb=false;$Hg=false;}$rb="<code class='jush-".JUSH."'>".adminer()->sqlCommandQuery($cj)."</code>";if(preg_match("~^$Fk*+\$~",$cj)&&!preg_match('~/\*M?!~',$cj)){echo($_POST["only_errors"]?"":"<pre>$rb</pre>\n");continue;}$Xc=false;$yb++;$Vi="<pre id='sql-$yb'>$rb</pre>\n";if(JUSH=="sqlite"&&preg_match($Nk,$cj,$_)!==0){echo$Vi,"<p class='error'>".lang(177,preg_match('~ATTACH~i',$_[1])?'ATTACH':'VACUUM INTO')."\n";$hd[]=" <a href='#sql-$yb'>$yb</a>";if(!$gd&&!isset($_GET["import"]))$gd=query_error_line($_POST["query"],$dj,$cj,0);if($_POST["error_stops"])break;}else{if(!$_POST["only_errors"]){echo$Vi;ob_flush();flush();}$Qk=microtime(true);if(JUSH=="pgsql"&&preg_match("~^$Fk*+\\\\connect\\s+(\"(?:[^\"]|\"\")+\"|[^\\s\";]+)\\s*;*\\s*\$~",$cj,$_)){$g=idf_unescape($_[1]);if(connection()->select_db($g)){if($Eb)$Eb->select_db($g);echo($_POST["only_errors"]?"":"<p class='message'>".lang(17).": ".h($g)." <span class='time'>(".format_time($Qk).")</span>\n");continue;}}elseif(connection()->multi_query($cj)&&$Eb&&preg_match("~^$Fk*+USE\\b~i",$cj))$Eb->query($cj);do{$H=connection()->store_result();if(connection()->error){echo($_POST["only_errors"]?$Vi:""),"<p class='error'>".lang(179).(connection()->errno?" (".connection()->errno.")":"").": ".adminer()->error()."\n";$hd[]=" <a href='#sql-$yb'>$yb</a>";if(!$gd&&!isset($_GET["import"]))$gd=query_error_line($_POST["query"],$dj,$cj,driver()->errorLine($cj));if($_POST["error_stops"])break
2;}else{$y=ME."sql=".url_escape(trim($cj));$Gl=" <span class='time'>(".format_time($Qk).")</span>".(strlen($y)<adminer()->sqlUrlLength()-100?" <a href='".h($y)."'>".lang(20)."</a>":"");$oa=connection()->affected_rows;$Qm=($_POST["only_errors"]?"":driver()->warnings());$Rm="warnings-$yb";if($Qm)$Gl
.=", <a href='#$Rm' class='toggle'>".lang(52)."</a>";$sd="";$td="explain-$yb";if(is_object($H)){$x=$_POST["limit"];$qh=$x;$Oc=!$_POST["only_errors"];if($Oc)echo"<form method='post'>\n";$Uh=print_select_result($H,$Eb,[],$qh,$Oc);if(!$_POST["only_errors"]){$qh=max($H->num_rows,$qh);echo"<p class='sql-footer'>".($qh?($x&&$qh>$x?lang(180,$x):"").lang(181,$qh):""),$Gl;if($Eb&&preg_match("~^($Fk|\\()*+SELECT\\b~i",$cj)&&($sd=adminer()->explain($Eb,$cj,$Uh))!="")echo", <a href='#$td' class='toggle'>Explain</a>";if($Oc)echo", <input type='submit' name='save' value='".lang(24)."' class='jsonly' disabled"." title='".lang(182)."'".on('click','sqlSave',lang(27)).">";$r="export-$yb";echo", <a href='#$r' class='toggle'>".lang(81)."</a><span id='$r' class='hidden'>: ".html_select("output",adminer()->dumpOutput(),$ma["output"])." ".html_select("format",adminer()->dumpFormat(),$ma["format"]).input_hidden("query",$cj)."<input type='submit' name='export' value='".lang(81)."'".($x?"":on('click','sqlExport')).">".input_token()."</span>\n"."</form>\n";}}else{if(preg_match("~^$Fk*+(CREATE|DROP|ALTER)$Fk++(DATABASE|SCHEMA)\\b~i",$cj)){restart_session();set_session("dbs",null);stop_session();}if(!$_POST["only_errors"])echo"<p class='message' title='".h(connection()->info)."'>".lang(183,$oa)."$Gl\n";}echo($Qm?"<div id='$Rm' class='hidden'>\n$Qm</div>\n":""),($sd!=""?"<div id='$td' class='hidden explain'>\n$sd</div>\n":"");}$Qk=microtime(true);}while(connection()->next_result());}}}}}if($Xc)echo"<p class='message'>".lang(184)."\n";else{$We=connection()->inTransaction();driver()->rollback();if($We)echo"<pre><code class='jush-".JUSH."'>ROLLBACK".(JUSH=="mssql"?" TRANSACTION":"")." -- Adminer</code></pre>\n";if($_POST["only_errors"])echo"<p class='message'>".($l!=""?"<b>".h($l).":</b> ":"").lang(185,$yb-count($hd))," <span class='time'>(".format_time($Rl).")</span>\n";elseif($hd&&$yb>1)echo"<p class='error'>".lang(179).": ".implode("",$hd)."\n";}}else
echo"<p class='error'>".upload_error($G)."\n";}echo'
<form method="post" enctype="multipart/form-data" id="form"';$tm="";if(!isset($_GET["import"]))echo
on('submit','sqlSubmit',remove_from_uri("sql|limit|error_stops|only_errors|history"),adminer()->sqlUrlLength());else
echo
on_upload_progress($tm);echo'>
';$pd="<input type='submit' value='".lang(186)."' title='Ctrl+Enter'>";if(!isset($_GET["import"])){$cj=$_GET["sql"];if($_POST)$cj=$_POST["query"];elseif($_GET["history"]=="all")$cj=$Ge;elseif($_GET["history"]!="")$cj=idx($Ge[$_GET["history"]],0);echo"<p>";textarea("query",$cj,20,80,JUSH,$gd,"title");echo($_POST?"":script("qs('textarea').focus();")),"<p>";adminer()->sqlPrintAfter();echo"$pd\n","<label>".lang(187).": <input type='number' name='limit' class='size' value='".h($_POST?$_POST["limit"]:$_GET["limit"])."'></label>\n";}else{$pe=(extension_loaded("zlib")?"[.gz]":"");echo"<fieldset><legend>".lang(188)."</legend><div>",($tm?input_hidden(ini_get("session.upload_progress.name"),$tm):""),"<label for='sql-file'>SQL$pe</label>: ".file_input(" name='sql_file[]' id='sql-file' multiple","\n$pd"),($tm?" <progress class='jsonly hidden' max='1' value='0'></progress>":""),"</div></fieldset>\n";$Te=adminer()->importServerPath();if($Te)echo"<fieldset><legend>".lang(189)."</legend><div>",lang(190,"<code>".h($Te)."$pe</code>")," <input type='submit' name='webfile' value='".lang(191)."'>","</div></fieldset>\n";adminer()->importPrint();echo"<p>";}echo
checkbox("error_stops",1,($_POST?$_POST["error_stops"]:isset($_GET["import"])||$_GET["error_stops"]),lang(192))."\n",checkbox("only_errors",1,($_POST?$_POST["only_errors"]:isset($_GET["import"])||$_GET["only_errors"]),lang(193))."\n",input_token();if(!isset($_GET["import"])&&$Ge){print_fieldset("history",lang(194),$_GET["history"]!="");for($X=end($Ge);$X;$X=prev($Ge)){$v=key($Ge);list($cj,$Gl,$Tc)=$X;$r="history-$v";echo'<div><a href="'.h(ME."sql=&history=$v")."\" class='hover' id='$r' aria-labelledby='$r $r-query'>".lang(20)."</a>"." <span class='time' title='".@date('Y-m-d',$Gl)."'>".@date("H:i:s",$Gl)."</span>"." <code class='sql jush-".JUSH."' id='$r-query'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim(preg_replace("~^(?:$cg).*~m",'',$cj))),80,"</code>").($Tc?" <span class='time'>($Tc)</span>":"")."</div>\n";}echo"<input type='submit' name='clear' value='".lang(195)."'>\n","<a href='".h(ME."sql=&history=all")."'>".lang(196)."</a>\n","</div></fieldset>\n";}echo'</form>
';}elseif(isset($_GET["edit"])){$a=$_GET["edit"];$k=fields($a);$Z=(isset($_GET["select"])?($_POST["check"]&&count($_POST["check"])==1?where_check($_POST["check"][0],$k):""):where($_GET,$k));$qm=(isset($_GET["select"])?$_POST["edit"]:$Z);foreach($k
as$A=>$j){if((!$qm&&!isset($j["privileges"]["insert"]))||adminer()->fieldName($j)=="")unset($k[$A]);}if($_POST&&!$i&&!isset($_GET["select"])){$z=relative_uri((string)$_POST["referer"]);if($_POST["insert"])$z=($qm?null:relative_uri());elseif(!preg_match('~^.+&select=.+$~',$z))$z=ME."select=".url_escape($a);$u=indexes($a);$km=unique_array($_GET["where"],$u);$hj="\nWHERE $Z";if(isset($_POST["delete"]))queries_redirect($z,lang(197),driver()->delete($a,$hj,$km?0:1));else{$O=[];foreach($k
as$A=>$j){$X=process_input($j);if($X!==false&&$X!==null)$O[idf_escape($A)]=$X;}if($qm){if(!$O)redirect($z);queries_redirect($z,lang(198),driver()->update($a,$O,$hj,$km?0:1));if(is_ajax()){page_headers();page_messages($i);exit;}}else{$H=driver()->insert($a,$O);$Rf=($H?last_id($H):0);queries_redirect($z,lang(199,($Rf?" $Rf":"")),$H);}}}$J=null;$G="";$Gl="";if($Z){$M=[];$fk=["*"];foreach($k
as$A=>$j){if(isset($j["privileges"]["select"])){$Ba=($_POST["clone"]&&$j["auto_increment"]?"''":convert_field($j));$c=($Ba?"$Ba AS ":"").idf_escape($A);$M[]=$c;if($Ba)$fk[]=$c;}}$J=[];if(!support("table")){$M=["*"];$fk=$M;}if($M){$Qk=microtime(true);$H=driver()->select($a,$M,[$Z],$M,[],(isset($_GET["select"])?2:1));$G=str_replace("SELECT ".implode(", ",$M),"SELECT ".implode(", ",$fk),driver()->query);$Gl=format_time($Qk);if(!$H)$i=adminer()->error();else{$J=$H->fetch_assoc();if(!$J)$J=false;}if(isset($_GET["select"])&&(!$J||$H->fetch_assoc()))$J=null;}}if(!$k&&driver()->primary!=""){if(!$Z){$H=driver()->select($a,["*"],[],["*"]);$J=($H?$H->fetch_assoc():false);if(!$J)$J=[driver()->primary=>""];}if($J){foreach($J
as$v=>$X){if(!$Z)$J[$v]=null;$k[$v]=["field"=>$v,"null"=>($v!=driver()->primary),"auto_increment"=>($v==driver()->primary)];}}}if($_POST["save"]){$Li=[];foreach((array)$_POST["fields"]as$v=>$X)$Li[bracket_escape($v,true)]=$X;$J=$Li+($J?$J:[]);}edit_form($a,$k,$J,$qm,$i,$G,$Gl);}elseif(isset($_GET["create"])){function
referencable_primary($hk){$I=[];foreach(table_status('',true)as$ml=>$R){if($ml!=$hk&&!$R["dependent"]&&fk_support($R)){foreach(fields($ml)as$j){if($j["primary"]){if($I[$ml]){unset($I[$ml]);break;}$I[$ml]=$j;}}}}return$I;}$a=$_GET["create"];$pi=driver()->partitionBy;$ti=($pi&&$a!=""?driver()->partitionsInfo($a):[]);$qj=referencable_primary($a);$Ud=[];foreach($qj
as$ml=>$j)$Ud[str_replace("`","``",$ml)."`".str_replace("`","``",$j["field"])]=$ml;$Xh=[];$S=[];$nh=false;if($a!=""){$Xh=fields($a);$S=table_status1($a);$nh=(count($S)<2);}$wa=($a==""||driver()->supportsAlterTable($S));$J=$_POST;$J["fields"]=(array)$J["fields"];if($J["auto_increment_col"])$J["fields"][$J["auto_increment_col"]]["auto_increment"]=true;if($_POST&&!$i)save_settings(["comments"=>$_POST["comments"],"defaults"=>$_POST["defaults"]]);if($_POST&&!process_fields($J["fields"])&&!$i){if($_POST["drop"])queries_redirect(substr(ME,0,-1),lang(200),drop_tables([$a]));else{$k=[];$ta=[];$xm=false;$Sd=[];$Wh=reset($Xh);$qa=" FIRST";foreach($J["fields"]as$j){$m=$Ud[$j["type"]];$dm=($m!==null?$qj[$m]:$j);if($j["field"]!=""){if(!$j["generated"])$j["default"]=null;$j["default_sql"]=($j["generated"]=="DEFAULT SQL");$aj=process_field($j,$dm);$ta[]=[$j["orig"],$aj,$qa];if(!$Wh||$aj!==process_field($Wh,$Wh)){$k[]=[$j["orig"],$aj,$qa];if($j["orig"]!=""||$qa||(JUSH=="sqlite"&&$j["comment"]!=""))$xm=true;}if($m!==null)$Sd[idf_escape($j["field"])]=($a!=""&&JUSH!="sqlite"?"ADD":" ").format_foreign_key(['table'=>$Ud[$j["type"]],'source'=>[$j["field"]],'target'=>[$dm["field"]],'on_delete'=>$j["on_delete"],],object_name("FOREIGN",trim($J["name"]),[$j["field"]]));$qa=" AFTER ".idf_escape($j["field"]);}elseif($j["orig"]!=""){$xm=true;$k[]=[$j["orig"]];}if($j["orig"]!=""){$Wh=next($Xh);if(!$Wh)$qa="";}}$ri=[];if(in_array($J["partition_by"],$pi)){foreach($J
as$v=>$X){if(preg_match('~^partition~',$v))$ri[$v]=$X;}foreach($ri["partition_names"]as$v=>$A){if($A==""){unset($ri["partition_names"][$v]);unset($ri["partition_values"][$v]);}}$ri["partition_names"]=array_values($ri["partition_names"]);$ri["partition_values"]=array_values($ri["partition_values"]);if($ri==$ti)$ri=[];}elseif(preg_match("~partitioned~",$S["Create_options"]))$ri=null;$Cg=lang(201);if($a==""){cookie("adminer_engine",$J["Engine"]);$Cg=lang(202);}$A=trim($J["name"]);$z=ME.(support("table")?"table=":"select=").url_escape($A);$zb=($J["Comment"]!=$S["Comment"]?$J["Comment"]:null);$ad=($J["Engine"]&&$J["Engine"]!=$S["Engine"]?$J["Engine"]:"");$H=alter_table($a,$A,(JUSH=="sqlite"&&($xm||$Sd||$zb!==null||$ad)?$ta:$k),$Sd,$zb,$ad,($J["Collation"]&&$J["Collation"]!=$S["Collation"]?$J["Collation"]:""),($J["Auto_increment"]!=""?number($J["Auto_increment"]):""),$ri);if($H&&!Queries::$queries&&$a!=""&&!$k&&!$Sd)redirect($z);queries_redirect($z,$Cg,$H);}}$Sk=($a!=""?"alter":"create");page_header(($a!=""?lang(50):lang(82)),$i,["table"=>$a],h($a),$nh,doc_link(['sql'=>"$Sk-table.html",'mariadb'=>($a!=""?"$Sk-table":""),]));if(!$_POST){$gm=driver()->types();$J=["Engine"=>$_COOKIE["adminer_engine"],"fields"=>[["field"=>"","type"=>(isset($gm["int"])?"int":(isset($gm["integer"])?"integer":"")),"on_update"=>""]],"partition_names"=>[""],];if($a!=""){$J=$S;$J["name"]=$a;$J["fields"]=[];if(!$_GET["auto_increment"])$J["Auto_increment"]="";foreach($Xh
as$j){if($j["generated"])$j["default"]=ltrim($j["default"]);$j["generated"]=$j["generated"]?:(isset($j["default"])?($j["default_sql"]?"DEFAULT SQL":"DEFAULT"):"");$J["fields"][]=$j;}if($pi){$J+=$ti;$J["partition_names"][]="";$J["partition_values"][]="";}}}$vb=flat_collations();$bd=driver()->engines();foreach($bd
as$ad){if(!strcasecmp($ad,$J["Engine"])){$J["Engine"]=$ad;break;}}$og=max_input_vars(13,20);if($og){$De=(count($J["fields"])>$og?"":" hidden");echo"<p".($De?" id='max-fields' data-columns='$og'":"")." class='error$De'>".max_input_vars_error()."\n";}echo'
<form method="post" id="form">
<p>
';if(support("columns")||$a==""){echo
lang(203).": <input name='name'".($a==""&&!$_POST?" autofocus":"")." data-maxlength='64' value='".h($J["name"])."' autocapitalize='off'>\n",(!$wa?h($S["Engine"])."\n":($bd?html_select("Engine",[""=>"(".lang(204).")"]+$bd,$J["Engine"],on('change','helpClose').on_help_value())."\n":""));if($vb)echo"<datalist id='collations'>".optionlist($vb)."</datalist>\n",(preg_match("~sqlite|mssql~",JUSH)?"":"<input list='collations' name='Collation' value='".h($J["Collation"])."' placeholder='(".lang(130).")'>\n");echo"<input type='submit' value='".lang(24)."'>\n";}if(support("columns")&&$wa){echo"<div class='scrollable'>\n","<table id='edit-fields' class='nowrap'>\n";edit_fields($J["fields"],$vb,"TABLE",$Ud);echo"</table>\n",script("editFields();"),"</div>\n<p>\n",lang(57).": <input type='number' name='Auto_increment' class='size' value='".h($J["Auto_increment"])."'>\n",checkbox("defaults",1,($_POST?$_POST["defaults"]:get_setting("defaults")),lang(205),on('click','columnShowClick',6),"jsonly");$Ab=($_POST?$_POST["comments"]:get_setting("comments"));if(support("comment")){echo
checkbox("comments",1,$Ab,lang(56),on('click','editingCommentsClick',true),"jsonly").' ';$b=" name='Comment' data-maxlength='".(min_version(5.5)?2048:60)."'".($Ab?"":" class='hidden'");echo
adminer()->commentInput('TABLE',$b,$J["Comment"]);}echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';}echo'
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,$a)),'>
';if($pi&&(JUSH=='sql'||$a=="")){$qi=preg_match('~RANGE|LIST~',$J["partition_by"]);print_fieldset("partition",lang(207),$J["partition_by"]);echo"<p>".html_select("partition_by",array_merge([""],$pi),$J["partition_by"],on('change','partitionByChange').on_help_value('.','PARTITION BY $&'))."\n","(<input name='partition' value='".h($J["partition"])."'>)\n",lang(208).": <input type='number' name='partitions' class='size".($qi||!$J["partition_by"]?" hidden":"")."' value='".h($J["partitions"])."'>\n","<table id='partition-table'".($qi?"":" class='hidden'").">\n","<thead><tr><th>".lang(209)."<th>".lang(210)."<tbody>\n";foreach($J["partition_names"]as$v=>$X)echo'<tr>','<td><input name="partition_names[]" value="'.h($X).'" autocapitalize="off"'.($v==count($J["partition_names"])-1?on('input','partitionNameChange'):'').'>','<td><input name="partition_values[]" value="'.h(idx($J["partition_values"],$v)).'">';echo"</table>\n</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["indexes"])){$a=$_GET["indexes"];$bf=["PRIMARY","UNIQUE","INDEX"];$S=table_status1($a,true);$Ze=driver()->indexAlgorithms($S);if(preg_match('~MyISAM|M?aria'.(min_version(5.6,'10.0.5')?'|InnoDB':'').'~i',$S["Engine"]))$bf[]="FULLTEXT";if(preg_match('~MyISAM|M?aria'.(min_version(5.7,'10.2.2')?'|InnoDB':'').'~i',$S["Engine"]))$bf[]="SPATIAL";if(min_version('',11.7)&&preg_match('~MyISAM|InnoDB~i',$S["Engine"]))$bf[]="VECTOR";$u=indexes($a);$k=fields($a);$Ui=[];if(JUSH=="mongo"){$Ui=$u["_id_"];unset($bf[0]);unset($u["_id_"]);}$J=$_POST;if($J)save_settings(["index_options"=>$J["options"]]);if($_POST&&!$i&&!$_POST["add"]&&!$_POST["drop_col"]){$va=[];foreach($J["indexes"]as$t){$A=$t["name"];if(in_array($t["type"],$bf)){$d=[];$Yf=[];$sc=[];$Ih=[];$af=(support("partial_indexes")?$t["partial"]:"");$Ye=(in_array($t["algorithm"],$Ze)?$t["algorithm"]:"");$O=[];ksort($t["columns"]);foreach($t["columns"]as$v=>$c){if($c!=""){$w=idx($t["lengths"],$v);$qc=idx($t["descs"],$v);$Hh=idx($t["opclasses"],$v);$O[]=($k[$c]?idf_escape($c):$c).($w?"(".(+$w).")":"").($Hh!=""?" ".idf_escape($Hh):"").($qc?" DESC":"");$d[]=$c;$Yf[]=($w?:null);$sc[]=$qc;$Ih[]="$Hh";}}$qd=$u[$A];if($qd){ksort($qd["columns"]);ksort($qd["lengths"]);ksort($qd["descs"]);if($t["type"]==$qd["type"]&&array_values($qd["columns"])===$d&&(!$qd["lengths"]||array_values($qd["lengths"])===$Yf)&&array_values($qd["descs"])===$sc&&(!$qd["opclasses"]||array_values($qd["opclasses"])===$Ih)&&$qd["partial"]==$af&&(!$Ze||$qd["algorithm"]==$Ye)&&!$qd["invalid"]){unset($u[$A]);continue;}}if($d)$va[]=[$t["type"],$A,$O,$Ye,$af];}}foreach($u
as$A=>$qd)$va[]=[$qd["type"],$A,"DROP"];if(!$va)redirect(ME."table=".url_escape($a));queries_redirect(ME."table=".url_escape($a),lang(211),alter_indexes($a,$va));}page_header(lang(158),$i,["table"=>$a],h($a),false,doc_link(['sql'=>"create-index.html",]));$Gd=array_keys($k);if($_POST["add"]){foreach($J["indexes"]as$v=>$t){if($t["columns"][count($t["columns"])]!="")$J["indexes"][$v]["columns"][]="";}$t=end($J["indexes"]);if($t["type"]||array_filter($t["columns"],'strlen'))$J["indexes"][]=["columns"=>[1=>""]];}if(!$J){foreach($u
as$v=>$t){$u[$v]["name"]=$v;$u[$v]["columns"][]="";}$u[]=["columns"=>[1=>""]];$J["indexes"]=$u;}$Yf=(JUSH=="sql"||JUSH=="mssql");$Ih=driver()->indexOpclasses();$wk=($_POST?$_POST["options"]:get_setting("index_options"));$ah=[];foreach($bf
as$U)$ah[$U]=str_replace("{table}",$a,adminer()->namePattern($U));echo'
<form method="post">
<div class="scrollable">
<table class="nowrap odds">
<thead><tr>
<th id="label-type">',lang(212);$Re=" class='idxopts".($wk?"":" hidden")."'";if($Ze)echo"<th id='label-algorithm'$Re>".lang(213).doc_link(['sql'=>'create-index.html#create-index-storage-engine-index-types','mariadb'=>'storage-engine-index-types/',]);echo'<th><input type="submit" hidden>',lang(214).($Yf?"<span$Re> (".lang(215).")</span>":"");if($Yf||support("descidx"))echo
checkbox("options",1,$wk,lang(136),on('click','indexOptionsShow'),"jsonly")."\n";echo'<th id="label-name">',lang(216);if(support("partial_indexes"))echo"<th id='label-condition'$Re>".lang(217);echo'<td><noscript>',icon("plus","add[0]","+",lang(137)),'</noscript>
<tbody>
';if($Ui){echo"<tr><td>PRIMARY<td>";foreach($Ui["columns"]as$v=>$c)echo
select_input(" disabled",array_combine($Gd,$Gd),$c),"<label><input disabled type='checkbox'>".lang(64)."</label> ";echo"<td><td>\n";}$zf=1;foreach($J["indexes"]as$t){if(!$_POST["drop_col"]||$zf!=key($_POST["drop_col"])){echo"<tr><td>".html_select("indexes[$zf][type]",[-1=>""]+$bf,$t["type"],on('change','indexesChangeType',$ah),"label-type");if($Ze)echo"<td$Re>".html_select("indexes[$zf][algorithm]",array_merge([""],$Ze),$t['algorithm'],"","label-algorithm");echo"<td>";ksort($t["columns"]);$q=1;foreach($t["columns"]as$v=>$c){echo"<span>".select_input(" name='indexes[$zf][columns][$q]' title='".lang(54)."'".on('change','indexesChangeColumn',$ah),($k&&($c==""||$k[$c])?array_combine($Gd,$Gd):[]),$c)," <span$Re>",($Yf?"<input type='number' name='indexes[$zf][lengths][$q]' class='size' value='".h(idx($t["lengths"],$v))."' title='".lang(135)."'>":"");if($Ih){$Hh=idx($t["opclasses"],$v);echo
html_select("indexes[$zf][opclasses][$q]",[""=>"(".lang(218).")"]+array_combine($Ih,$Ih)+($Hh!=""?[$Hh=>$Hh]:[]),$Hh),'';}echo(support("descidx")?checkbox("indexes[$zf][descs][$q]",1,idx($t["descs"],$v),lang(64)):""),"<br>","</span></span>";$q++;}echo"<td><input name='indexes[$zf][name]' value='".h($t["name"])."' autocapitalize='off' aria-labelledby='label-name'>\n";if(support("partial_indexes"))echo"<td$Re><input name='indexes[$zf][partial]' value='".h($t["partial"])."' autocapitalize='off' aria-labelledby='label-condition'>\n";echo"<td>".icon("cross","drop_col[$zf]","x",lang(139),on('click','editingRemoveRow','indexes$1[type]')),(idx($u[$t["name"]],"invalid")?" <span class='error'>INVALID</span>":""),"\n";}$zf++;}echo'</table>
</div>
<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if(support("concurrent_indexes"))echo
checkbox("concurrently",1,$_POST["concurrently"],"concurrently").''."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["database"])){$J=$_POST;if($_POST&&!$i&&!$_POST["add"]){$A=trim($J["name"]);if($_POST["drop"]){$_GET["db"]="";queries_redirect(remove_from_uri("db|database"),lang(219),drop_databases([DB]));}elseif($A!==DB){if(DB!=""){$_GET["db"]=$A;queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($A),lang(220),rename_database($A,(string)$J["collation"]));}else{$f=explode("\n",str_replace("\r","",$A));$Zk=true;$Pf="";foreach($f
as$g){if(count($f)==1||$g!=""){if(!create_database($g,(string)$J["collation"]))$Zk=false;$Pf=$g;}}restart_session();set_session("dbs",null);queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($Pf),lang(221),$Zk);}}else{if(!$J["collation"])redirect(substr(ME,0,-1));query_redirect("ALTER DATABASE ".idf_escape($A).(preg_match('~^[a-z0-9_]+$~i',$J["collation"])?" COLLATE $J[collation]":""),substr(ME,0,-1),lang(222));}}$Sk=(DB!=""?"alter":"create");page_header(DB!=""?lang(72):lang(143),$i,[],h(DB),false,doc_link(['sql'=>"$Sk-database.html",'mariadb'=>(DB!=""?"":"$Sk-database"),]));$vb=collations();$A=DB;if($_POST)$A=$J["name"];elseif(DB!="")$J["collation"]=db_collation(DB,$vb);elseif(JUSH=="sql"){foreach(get_vals("SHOW GRANTS")as$he){if(preg_match('~ ON (`(([^\\\\`]|``|\\\\.)*)%`\.\*)?~',$he,$_)&&$_[1]){$A=stripcslashes(idf_unescape("`$_[2]`"));break;}}}echo'
<form method="post">
<p>
',($_POST["add"]||strpos($A,"\n")?"<textarea autofocus name='name' rows='10' cols='40'>\n".h($A).'</textarea><br>':'<input name="name" autofocus value="'.h($A).'" data-maxlength="64" autocapitalize="off">')."\n",($vb?"<datalist id='collations'>".optionlist(flat_collations())."</datalist>"."<input list='collations' name='collation' value='".h($J["collation"])."' placeholder='(".lang(130).")'>".doc_link(['sql'=>"charset-charsets.html",'mariadb'=>"supported-character-sets-and-collations/",]):"")."\n",'<input type=\'submit\' value=\'',lang(24),'\'>
';if(DB!="")echo"<input type='submit' name='drop' value='".lang(152)."'".confirm(lang(206,DB)).">\n";elseif(!$_POST["add"]&&$_GET["db"]=="")echo
icon("plus","add[0]","+",lang(137))."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["call"])){$ca=($_GET["name"]?:$_GET["call"]);$Oj=(isset($_GET["callf"])?"FUNCTION":"PROCEDURE");$Jj=routine($_GET["call"],$Oj);$wf=(idx($Jj["returns"],"type")=="trigger");page_header(($wf?lang(166):lang(223)).": ".h($ca),$i,"#routines","",!$Jj,(isset($_GET["callf"])?"":doc_link(['sql'=>"call.html",])));$Ue=[];$ci=[];foreach($Jj["fields"]as$q=>$j){if(substr($j["inout"],-3)=="OUT"&&JUSH=='sql')$ci[$q]="@".idf_escape($j["field"])." AS ".idf_escape($j["field"]);if(!$j["inout"]||preg_match('~^(IN|OUTPUT)~',$j["inout"]))$Ue[]=$q;}if(!$i&&$_POST){$Za=[];foreach($Jj["fields"]as$v=>$j){$X="";if(in_array($v,$Ue)){$X=process_input($j);if($X===false)$X="''";if(isset($ci[$v]))connection()->query("SET @".idf_escape($j["field"])." = $X");}if(isset($ci[$v]))$Za[]="@".idf_escape($j["field"]);elseif(in_array($v,$Ue))$Za[]=$X;}$_a=implode(", ",$Za);$G=(isset($_GET["callf"])||JUSH!="mssql"?(isset($_GET["callf"])?"SELECT ":"CALL ").(idx($Jj["returns"],"type")=="record"?"* FROM ":"").table($ca)."($_a)":"EXEC ".table($ca).($_a!=""?" $_a":""));$Qk=microtime(true);$H=connection()->multi_query($G);$oa=connection()->affected_rows;echo
adminer()->selectQuery($G,$Qk,!$H);if(!$H)echo"<p class='error'>".adminer()->error()."\n";else{$Eb=connect();if($Eb)$Eb->select_db(DB);do{$H=connection()->store_result();if(is_object($H))print_select_result($H,$Eb);else
echo"<p class='message'>".lang(224,$oa)." <span class='time'>".@date("H:i:s")."</span>\n";}while(connection()->next_result());if($ci)print_select_result(connection()->query("SELECT ".implode(", ",$ci)));}}if($wf){$am=driver()->routineTriggers($_GET["call"]);if($am){echo"<table>\n";foreach($am
as$q=>$J){$r="trigger-$q";$y=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($J["ns"]),ME);echo"<tr><th id='$r'>".h($J["trigger"])."<td><a href='".h($y."table=".url_escape($J["table"])."#triggers")."'>".($J["ns"]!=$_GET["ns"]?"<b>".h($J["ns"])."</b>.":"").h($J["table"])."</a>"."<td class='hover'><a href='".h($y."trigger=".url_escape($J["table"])."&name=".url_escape($J["trigger"]))."'"." id='$r-alter' aria-labelledby='$r-alter $r'>".lang(162)."</a>\n";}echo"</table>\n";}}else{echo'<form method="post">
';if($Ue){echo"<table class='layout'>\n";foreach($Ue
as$v){$j=$Jj["fields"][$v];$A=$j["field"];echo"<tr><th id='label-field-$v'>".adminer()->fieldName($j);$Y=idx($_POST["fields"],$A);$o=idx($_POST["function"],$A,"");if($Y!=""){if($j["type"]=="set")$Y=implode(",",$Y);}$h=$j["default"];if(!$_POST&&$h!=""){$bb='(:::?[\w ]+)?';if(preg_match("~^N?('(?:[^'\\\\]|'')*')$bb\$~",$h,$_))$Y=idf_unescape($_[1]);elseif(preg_match("~^([-+]?[\\d.]+)$bb\$~",$h,$_))$Y=$_[1];elseif(preg_match("~^NULL$bb\$~i",$h))$o="NULL";else{$Y=$h;$o="SQL";}}input($j,$Y,$o,false,false,"label-field-$v");echo"\n";}echo"</table>\n";}echo'<p>
<input type=\'submit\' value=\'',lang(223),'\'>
',input_token(),'</form>
';}echo'
',adminer()->commentValue($Oj,$Jj['comment']);}elseif(isset($_GET["foreign"])){$a=$_GET["foreign"];$A=$_GET["name"];$J=$_POST;if($_POST&&!$i&&!$_POST["add"]&&!$_POST["change"]&&!$_POST["change-js"]){if(!$_POST["drop"]){$J["source"]=array_filter($J["source"],'strlen');ksort($J["source"]);$xl=[];foreach($J["source"]as$v=>$X)$xl[$v]=$J["target"][$v];$J["target"]=$xl;}$Qa=false;if(JUSH=="sqlite")$H=recreate_table($a,$a,[],[],[" $A"=>($J["drop"]?"":" ".format_foreign_key($J))]);else{$Fb=$J["constraint"];$va="ALTER TABLE ".table($a);$Jc="$va DROP ".(JUSH=="sql"?"FOREIGN KEY ":"CONSTRAINT ").idf_escape($A?:'');if($J["drop"])$H=queries($Jc);else{$ja=" ADD".format_foreign_key($J,$Fb);if($A=="")$H=queries($va.$ja);elseif(JUSH=="pgsql"||(JUSH=="sql"&&$Fb!=$A))$H=queries("$Jc,$ja");else{$Qa=support("transaction_ddl")&&driver()->begin();$H=($Qa||idx(foreign_keys($a),$A)?queries($Jc):true)&&queries($va.$ja)&&(!$Qa||driver()->commit());}}}queries_redirect(ME."table=".url_escape($a),($J["drop"]?lang(225):($A!=""?lang(226):lang(227))),$H);if($Qa)driver()->rollback();if(!$J["drop"])$i=lang(228);}$nh=false;if(!$_POST&&$A!=""){$Ud=foreign_keys($a);$J=idx($Ud,$A,[]);$nh=!$J;}$Zg=str_replace("{table}",$a,adminer()->namePattern("FOREIGN"));$ch="^".str_replace('\{columns\}','.*',preg_quote($Zg))."$";page_header(($A!=""?lang(229):lang(163)),$i,["table"=>$a],h($A!=""?$A:$a),$nh,doc_link(['sql'=>"innodb-foreign-key-constraints.html",'mariadb'=>"foreign-keys/",]));if($_POST){ksort($J["source"]);if($_POST["change"]||$_POST["change-js"])$J["target"]=[];else$J["source"][]="";}elseif($A!=""){$J["source"][]="";$J["constraint"]=$A;}else{$J["table"]=$a;$J["source"]=[""];$J["constraint"]=str_replace("{columns}","",$Zg);}echo'
<form method="post">
';$Dk=array_keys(fields($a));if($J["db"]!="")connection()->select_db($J["db"]);$Yh=null;if($J["ns"]!=""){$Yh=get_schema();set_schema($J["ns"]);}$pj=array_keys(array_filter(table_status('',true),function(array$S){return!$S["dependent"]&&fk_support($S);}));$xl=array_keys(fields(in_array($J["table"],$pj)?$J["table"]:reset($pj)));$b=on('change','foreignChange');echo"<p><label>".lang(230).": ".html_select("table",$pj,$J["table"],$b)."</label>\n";if(JUSH!="sqlite"){$gk=($J["db"]!=""?$J["db"]:DB);$gc=[];foreach(adminer()->databases()as$g){if(!driver()->isSystem($g)||$g==$gk||$g==DB)$gc[]=$g;}echo"<label>".lang(88).": ".html_select("db",$gc,$gk,$b)."</label>";}if($J["db"]!="")connection()->select_db(DB);echo
input_hidden("change-js"),'<noscript><p><input type=\'submit\' name=\'change\' value=\'',lang(231),'\'></noscript>
<table',on('change','foreignName',$ch,$Zg),'>
<thead><tr><th id="label-source">',lang(160),'<th id="label-target">',lang(161),'<tbody>
';$zf=0;foreach($J["source"]as$v=>$X){echo"<tr>","<td>".html_select("source[".(+$v)."]",[-1=>""]+$Dk,$X,($zf==count($J["source"])-1?on('change','foreignAddRow'):""),"label-source"),"<td>".html_select("target[".(+$v)."]",$xl,idx($J["target"],$v),"","label-target");$zf++;}echo'</table>
<p>
<label>',lang(132),': ',html_select("on_delete",[-1=>""]+explode("|",driver()->onActions),$J["on_delete"]),'</label>
<label>',lang(131),': ',html_select("on_update",[-1=>""]+explode("|",driver()->onActions),$J["on_update"]),'</label>
',(support("deferrable")?html_select("deferrable",['NOT DEFERRABLE','DEFERRABLE','DEFERRABLE INITIALLY DEFERRED'],$J["deferrable"]):''),'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
<noscript><p><input type=\'submit\' name=\'add\' value=\'',lang(232),'\'></noscript>
';if($A!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,$A)),'>
';if(JUSH!="sqlite"){print_fieldset("options",lang(136),$J["constraint"]!=$A&&!preg_match("($ch)",$J["constraint"]));echo"<label>".lang(216).": <input name='constraint' value='".h($J["constraint"])."' autocapitalize='off'></label>\n","</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["view"])){$a=$_GET["view"];$J=$_POST;$Zh="VIEW";if(JUSH=="pgsql"&&$a!=""){$P=table_status1($a);$Zh=strtoupper($P["Engine"]);}if($_POST&&!$i){$A=trim($J["name"]);$Ba=" AS\n$J[select]";$z=ME."table=".url_escape($A);$Cg=lang(233);$U=($_POST["materialized"]?"MATERIALIZED VIEW":"VIEW");if(!$_POST["drop"]&&$a==$A&&JUSH!="sqlite"&&$U=="VIEW"&&$Zh=="VIEW")query_redirect((JUSH=="mssql"?"ALTER":"CREATE OR REPLACE")." VIEW ".table($A).$Ba,$z,$Cg);else{$Al="adminer_".uniqid();drop_create("DROP $Zh ".table($a),"CREATE $U ".table($A).$Ba,"DROP $U ".table($A),"CREATE $U ".table($Al).$Ba,"DROP $U ".table($Al),($_POST["drop"]?substr(ME,0,-1):$z),lang(234),$Cg,lang(235),$a,$A);}}$nh=false;if(!$_POST&&$a!=""){$J=view($a);$nh=!$J["select"];$J["name"]=$a;$J["materialized"]=($Zh!="VIEW");if(!$i)$i=adminer()->error();}page_header(($a!=""?lang(49):lang(83)),$i,["table"=>$a],h($a),$nh,doc_link(['sql'=>"create-view.html",]));echo'
<form method="post">
<p>',lang(216),': <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off">
',(support("materializedview")?" ".checkbox("materialized",1,$J["materialized"],lang(154)):""),'<p>';textarea("select",$J["select"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,$a)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["event"])){$aa=$_GET["event"];$mf=["YEAR","QUARTER","MONTH","DAY","HOUR","MINUTE","WEEK","SECOND","YEAR_MONTH","DAY_HOUR","DAY_MINUTE","DAY_SECOND","HOUR_MINUTE","HOUR_SECOND","MINUTE_SECOND"];$Uk=["ENABLED"=>"ENABLE","DISABLED"=>"DISABLE","SLAVESIDE_DISABLED"=>"DISABLE ON SLAVE"];$J=$_POST;if($_POST&&!$i){if($_POST["drop"])query_redirect("DROP EVENT ".idf_escape($aa),substr(ME,0,-1),lang(236));elseif(in_array($J["INTERVAL_FIELD"],$mf)&&isset($Uk[$J["STATUS"]])){$Sj="\nON SCHEDULE ".($J["INTERVAL_VALUE"]?"EVERY ".q($J["INTERVAL_VALUE"])." $J[INTERVAL_FIELD]".($J["STARTS"]?" STARTS ".q($J["STARTS"]):"").($J["ENDS"]?" ENDS ".q($J["ENDS"]):""):"AT ".q($J["STARTS"]))." ON COMPLETION".($J["ON_COMPLETION"]?"":" NOT")." PRESERVE";queries_redirect(substr(ME,0,-1),($aa!=""?lang(237):lang(238)),queries(($aa!=""?"ALTER EVENT ".idf_escape($aa).$Sj.($aa!=$J["EVENT_NAME"]?"\nRENAME TO ".idf_escape($J["EVENT_NAME"]):""):"CREATE EVENT ".idf_escape($J["EVENT_NAME"]).$Sj)."\n".$Uk[$J["STATUS"]]." COMMENT ".q($J["EVENT_COMMENT"]).rtrim(" DO\n$J[EVENT_DEFINITION]",";").";"));}}$nh=false;if(!$J&&$aa!=""){$K=get_rows("SELECT * FROM information_schema.EVENTS WHERE EVENT_SCHEMA = ".q(DB)." AND EVENT_NAME = ".q($aa));$nh=!$K;$J=reset($K);}page_header(($aa!=""?lang(239).": ".h($aa):lang(240)),$i,"#events","",$nh,doc_link(['sql'=>"create-event.html"]));echo'
<form method="post">
<table class="layout">
<tr><th>',lang(216),'<td><input name="EVENT_NAME" value="',h($J["EVENT_NAME"]),'" data-maxlength="64" autocapitalize="off">
<tr><th title="datetime">',lang(241),'<td><input name="STARTS" value="',h("$J[EXECUTE_AT]$J[STARTS]"),'">
<tr><th title="datetime">',lang(242),'<td><input name="ENDS" value="',h($J["ENDS"]),'">
<tr><th>',lang(243),'<td><input type="number" name="INTERVAL_VALUE" value="',h($J["INTERVAL_VALUE"]),'" class="size"> ',html_select("INTERVAL_FIELD",$mf,$J["INTERVAL_FIELD"]),'<tr><th>',lang(87),'<td>',html_select("STATUS",$Uk,$J["STATUS"]),'<tr><th>',lang(56),'<td><input name="EVENT_COMMENT" value="',h($J["EVENT_COMMENT"]),'" data-maxlength="64">
<tr><th><td>',checkbox("ON_COMPLETION","PRESERVE",$J["ON_COMPLETION"]=="PRESERVE",lang(244)),'</table>
<p>';textarea("EVENT_DEFINITION",$J["EVENT_DEFINITION"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($aa!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,$aa)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["procedure"])){$ca=($_GET["name"]?:$_GET["procedure"]);$Jj=(isset($_GET["function"])?"FUNCTION":"PROCEDURE");$J=$_POST;$J["fields"]=(array)$J["fields"];if($_POST&&!process_fields($J["fields"])&&!$i){foreach($J["fields"]as$v=>$j){if($j["field"]=="")unset($J["fields"][$v]);}$Ch=routine($_GET["procedure"],$Jj);$Ah=($Ch?routine_id($ca,$Ch):"");$gh=routine_id($J["name"],$J);$Pb=create_routine($Jj,$J);$z=substr(ME,0,-1);$Cg=lang(245);$k=$J["fields"];ksort($k);$k=array_values($k);$xj=false;if(JUSH=="pgsql"&&$Ch){foreach($Ch["fields"]as$q=>$j){if($j["default"]!=""&&$k[$q]["default"]==""){$xj=true;break;}}}if(!$_POST["drop"]&&$Ah==$gh&&!$xj&&connection()->flavor!="mysql")queries_redirect($z,$Cg,queries(substr_replace($Pb,(JUSH=="mssql"?' OR ALTER':' OR REPLACE'),6,0)));else{$Al="adminer_".uniqid();drop_create("DROP $Jj $Ah",$Pb,"DROP $Jj $gh",create_routine($Jj,["name"=>$Al]+$J),"DROP $Jj ".routine_id($Al,$J),$z,lang(246),$Cg,lang(247),$ca,$J["name"]);}}$nh=false;if(!$_POST&&$ca!=""){$J=routine($_GET["procedure"],$Jj);$nh=!$J;$J["name"]=$ca;}$Mj=strtolower($Jj);page_header(($ca!=""?(isset($_GET["function"])?lang(167):lang(248)).": ".h($ca):(isset($_GET["function"])?lang(249):lang(250))),$i,"#routines","",$nh,doc_link(['sql'=>"create-procedure.html",'mariadb'=>"create-$Mj/",]));if(!$_POST&&$ca=="")$J["language"]="sql";$vb=(JUSH=="sql"?flat_collations():[]);$Kj=routine_languages();echo($vb?"<datalist id='collations'>".optionlist($vb)."</datalist>":""),'
<form method="post" id="form">
<p>',lang(216),': <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off">
',($Kj?"<label>".lang(30).": ".html_select("language",array_keys($Kj),$J["language"],on('change','routineLanguage',$Kj))."</label>\n":""),'<input type=\'submit\' value=\'',lang(24),'\'>
<div class="scrollable">
<table id="edit-fields" class="nowrap">
';edit_fields($J["fields"],$vb,$Jj);if(isset($_GET["function"])){echo"<tr><td>".lang(251);edit_type("returns",(array)$J["returns"],$vb,[],(JUSH=="pgsql"?["void","trigger"]:[]));}echo'</table>
',script("editFields();"),'</div>
<p>';textarea("definition",$J["definition"],20,80,($Kj[$J["language"]]?:JUSH));echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($ca!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,$ca)),'>
';$Nj=routine_options($Jj);if($Nj){$Oh=false;foreach($Nj
as$v=>$Im){$h=($Im?reset($Im):"");$J["options"][$v]=idx($J["options"],$v,$h);if($J["options"][$v]!=$h)$Oh=true;}print_fieldset("options",lang(136),$Oh);echo"<table class='layout'>\n";foreach($Nj
as$v=>$Im){$Gf="label-option-$v";$Jl=str_replace("_"," ",$v);$M=[];foreach($Im
as$Y)$M[$Y]=(strpos($Y,"$Jl ")===0?substr($Y,strlen($Jl)+1):$Y);echo"<tr><th id='$Gf'>$Jl<td>".($M?html_select("options[$v]",$M,$J["options"][$v],"",$Gf):"<input name='options[$v]' value='".h($J["options"][$v])."' aria-labelledby='$Gf' autocapitalize='off'>")."\n";}echo"</table>\n</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["check"])){$a=$_GET["check"];$A="$_GET[name]";$J=$_POST;if($J&&!$i){$z=ME."table=".url_escape($a);$Fg=lang(252);$Dg=lang(253);$Eg=lang(254);if(JUSH=="sqlite"&&!(min_version(3.53)&&($A==""||idx(driver()->checkConstraints($a),$A)!=$A))){$ja=($J["drop"]?"":($J["name"]!=""?"CONSTRAINT ".idf_escape($J["name"])." ":"")."CHECK ($J[clause])");queries_redirect($z,($J["drop"]?$Fg:($A!=""?$Dg:$Eg)),recreate_table($a,$a,[],[],[],"",[],"$A",$ja));}else{$va="ALTER TABLE ".table($a);$ib=" CHECK ($J[clause])";$Al="adminer_".uniqid();drop_create("$va DROP CONSTRAINT ".idf_escape($A),"$va ADD".($J["name"]!=""?" CONSTRAINT ".idf_escape($J["name"]):"").$ib,"$va DROP CONSTRAINT ".idf_escape($J["name"]),"$va ADD CONSTRAINT ".idf_escape($Al).$ib,"$va DROP CONSTRAINT ".idf_escape($Al),$z,$Fg,$Dg,$Eg,$A,$J["name"]);}}$nh=false;if(!$J){$lb=driver()->checkConstraints($a);$nh=($A!=""&&!$lb[$A]);$J=["name"=>($A==""?object_name("CHECK",$a,[]):($lb[$A]!=$A?$A:"")),"clause"=>$lb[$A]];}page_header(($A!=""?lang(255):lang(165)),$i,["table"=>$a],h($A!=""?$A:$a),$nh,doc_link(['sql'=>"create-table-check-constraints.html",'mariadb'=>"constraint/",]));echo'
<form method="post">
<p><label>',lang(216),': <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off"></label>
<p>';textarea("clause",$J["clause"]);echo'<p><input type=\'submit\' value=\'',lang(24),'\'>
';if($A!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,$A)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["trigger"])){$a=$_GET["trigger"];$A="$_GET[name]";$Zl=trigger_options();$J=trigger($A,$a);$nh=($A!=""&&!$J);$Zg=str_replace("{table}",$a,adminer()->namePattern("TRIGGER"));$J+=["Trigger"=>strtr($Zg,["{timing}"=>"b","{event}"=>"i","{columns}"=>"","{type}"=>"row"])];if($_POST){if(!$i&&in_array($_POST["Timing"],$Zl["Timing"])&&in_array($_POST["Event"],$Zl["Event"])&&in_array($_POST["Type"],$Zl["Type"])){$Eh=" ON ".table($a);$Jc="DROP TRIGGER ".idf_escape($A).(JUSH=="pgsql"?$Eh:"");$z=ME."table=".url_escape($a);if($_POST["drop"])query_redirect($Jc,$z,lang(256));else{if($A!="")queries($Jc);queries_redirect($z,($A!=""?lang(257):lang(258)),queries(create_trigger($Eh,$_POST)));if($A!="")queries(create_trigger($Eh,$J+["Type"=>reset($Zl["Type"])]));}}$J=$_POST;}page_header(($A!=""?lang(259):lang(168)),$i,["table"=>$a],h($A!=""?$A:$a),$nh,doc_link(['sql'=>"create-trigger.html",]));$ch=strtr(preg_quote($Zg),['\{timing\}'=>'[abi]','\{event\}'=>'[iud]*','\{columns\}'=>'.*','\{type\}'=>'(row|statement)']);$Yl=on('change','triggerChange',"^$ch$",$Zg);$uh=on('input','triggerChange',"^$ch$",$Zg);echo'
<form method="post" id="form">
<table class="layout">
<tr><th>',lang(260),'<td>',html_select("Timing",$Zl["Timing"],$J["Timing"],$Yl),'<tr><th>',lang(261),'<td>',html_select("Event",$Zl["Event"],$J["Event"],$Yl),(in_array("UPDATE OF",$Zl["Event"])?" <input name='Of' value='".h($J["Of"])."' class='hidden'$uh>":""),'<tr><th>',lang(55),'<td>',html_select("Type",$Zl["Type"],$J["Type"],$Yl),'<tr><th>',lang(216),'<td><input name="Trigger" value="',h($J["Trigger"]),'" data-maxlength="64" autocapitalize="off">
</table>
',script("fire(qs('#form')['Timing'], 'change');"),'<p>';textarea("Statement",$J["Statement"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($A!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,$A)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["user"])){function
grant($he,array$Yi,$d,$Eh){if(!$Yi)return
true;if($Yi==["ALL PRIVILEGES","GRANT OPTION"])return($he=="GRANT"?queries("$he ALL PRIVILEGES$Eh WITH GRANT OPTION"):queries("$he ALL PRIVILEGES$Eh")&&queries("$he GRANT OPTION$Eh"));return
queries("$he ".preg_replace('~(GRANT OPTION)\([^)]*\)~','\1',implode("$d, ",$Yi).$d).$Eh);}function
queries_password($Vd,$Bm,$vi){remember_query(sprintf($Vd,$Bm,"<password>"));return
connection()->query(sprintf($Vd,$Bm,q($vi)));}$ea=$_GET["user"];$Yi=[""=>["All privileges"=>""]];foreach(get_rows("SHOW PRIVILEGES")as$J){foreach(explode(",",($J["Privilege"]=="Grant option"?"":$J["Context"]))as$Jb)$Yi[$Jb=="File access on server"?"Server Admin":$Jb][$J["Privilege"]]=$J["Comment"];}unset($Yi["Server Admin"]["Usage"]);foreach($Yi["Tables"]as$v=>$X)unset($Yi["Databases"][$v]);$fh=[];if($_POST){foreach($_POST["objects"]as$v=>$X)$fh[$X]=(array)$fh[$X]+idx($_POST["grants"],$v,[]);}$ie=[];$H=(isset($_GET["host"])?connection()->query("SHOW GRANTS FOR ".q($ea)."@".q($_GET["host"])):null);$nh=(isset($_GET["host"])&&!$H);if($H){while($J=$H->fetch_row()){if(preg_match('~GRANT (.*) ON (.*) TO ~',$J[0],$_)&&preg_match_all('~ *([^(,]*[^ ,(])( *\([^)]+\))?~',$_[1],$lg,PREG_SET_ORDER)){foreach($lg
as$X){if($X[1]!="USAGE")$ie["$_[2]$X[2]"][$X[1]]=true;if(preg_match('~ WITH GRANT OPTION~',$J[0]))$ie["$_[2]$X[2]"]["GRANT OPTION"]=true;}}}}if($_POST&&!$i){$Dh=(isset($_GET["host"])?q($ea)."@".q($_GET["host"]):"''");if($_POST["drop"])query_redirect("DROP USER $Dh",ME."privileges=",lang(262));else{$jh=q($_POST["user"])."@".q($_POST["host"]);$vi=$_POST["pass"];$Rb=false;$H=true;if($Dh!=$jh){$Rb=queries_password("CREATE USER %s IDENTIFIED BY ".($_POST["hashed"]?"PASSWORD %s":"%s"),$jh,$vi);$H=$Rb;}elseif($vi!="")$H=queries_password("SET PASSWORD FOR %s = ".(min_version(8,99)||$_POST["hashed"]?"%s":"PASSWORD(%s)"),$jh,$vi);if($H){$Fj=[];foreach($fh
as$sh=>$he){if(isset($_GET["grant"]))$he=array_filter($he);$he=array_keys($he);if(isset($_GET["grant"]))$Fj=array_diff(array_keys(array_filter($fh[$sh],'strlen')),$he);elseif($Dh==$jh){$_h=array_keys((array)$ie[$sh]);$Fj=array_diff($_h,$he);$he=array_diff($he,$_h);unset($ie[$sh]);}if(preg_match('~^(.+)\s*(\(.*\))?$~U',$sh,$_)&&(!grant("REVOKE",$Fj,$_[2]," ON $_[1] FROM $jh")||!grant("GRANT",$he,$_[2]," ON $_[1] TO $jh"))){$H=false;break;}}}if($H&&isset($_GET["host"])){if($Dh!=$jh)queries("DROP USER $Dh");elseif(!isset($_GET["grant"])){foreach($ie
as$sh=>$Fj){if(preg_match('~^(.+)(\(.*\))?$~U',$sh,$_))grant("REVOKE",array_keys($Fj),$_[2]," ON $_[1] FROM $jh");}}}if($H&&!Queries::$queries)redirect(ME."privileges=");queries_redirect(ME."privileges=",(isset($_GET["host"])?lang(263):lang(264)),$H);if($Rb)connection()->query("DROP USER $jh");}}page_header((isset($_GET["host"])?lang(40).": ".h("$ea@$_GET[host]"):lang(176)),$i,["privileges"=>['',lang(76)]],"",$nh,doc_link(['sql'=>"grant.html",'mariadb'=>"grant"]));$J=$_POST;if($J)$ie=$fh;else{$J=$_GET+["host"=>get_val("SELECT SUBSTRING_INDEX(CURRENT_USER, '@', -1)")];$ie[(DB==""||$ie?"":idf_escape(addcslashes(DB,"%_\\"))).".*"]=[];}echo'<form method="post">
<table class="layout">
<tr><th>',lang(38),'<td><input name="host" data-maxlength="60" value="',h($J["host"]),'" autocapitalize="off">
<tr><th>',lang(40),'<td><input name="user" data-maxlength="80" value="',h($J["user"]),'" autocapitalize="off">
<tr><th>',lang(41),'<td><input name="pass" id="pass" value="',h($J["pass"]),'" autocomplete="new-password">
',($J["hashed"]?"":script("typePassword(qs('#pass'));")),(min_version(8,99)?"":checkbox("hashed",1,$J["hashed"],lang(265),on('click','hashedClick'))),'</table>

',"<table class='odds'>\n","<thead><tr><th colspan='2'>".lang(76);$q=0;foreach($ie
as$sh=>$he){echo'<th>'.($sh!="*.*"?"<input name='objects[$q]' value='".h($sh)."' size='10' autocapitalize='off'>":input_hidden("objects[$q]","*.*")."*.*");$q++;}echo"<tbody>\n";foreach([""=>"","Server Admin"=>lang(38),"Databases"=>lang(17),"Tables"=>lang(156),"Procedures"=>lang(266),]as$Jb=>$qc){foreach((array)$Yi[$Jb]as$Xi=>$zb){echo"<tr><td".($qc?">$qc<td":" colspan='2'").' lang="en" title="'.h($zb).'">'.h($Xi);$q=0;foreach($ie
as$sh=>$he){$A="'grants[$q][".h(strtoupper($Xi))."]'";$Y=$he[strtoupper($Xi)];if($Jb=="Server Admin"&&$sh!=(isset($ie["*.*"])?"*.*":".*"))echo"<td>";elseif(isset($_GET["grant"]))echo"<td><select name=$A><option><option value='1'".($Y?" selected":"").">".lang(267)."<option value='0'".($Y=="0"?" selected":"").">".lang(268)."</select>";else
echo"<td align='center'><label class='block'>","<input type='checkbox' name=$A value='1'".($Y?" checked":"").($Xi=="All privileges"?" id='grants-$q-all'":($Xi=="Grant option"?"":on('click','grantsClick',"grants-$q-all"))).">","</label>";$q++;}}}echo"</table>\n",'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if(isset($_GET["host"]))echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,"$ea@$_GET[host]")),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["processlist"])){if(support("kill")){if($_POST&&!$i){$Ff=0;foreach((array)$_POST["kill"]as$X){if(adminer()->killProcess($X))$Ff++;}queries_redirect(ME."processlist=",lang(269,$Ff),$Ff||!$_POST["kill"]);}}page_header(lang(85),$i);echo'
<form method="post">
<div class="scrollable">
<table class="nowrap checkable odds"',on('click','tableClick').on('dblclick','tableClick'),'>
';$q=-1;foreach(adminer()->processList()as$q=>$J){if(!$q){echo"<thead><tr lang='en'>".(support("kill")?"<td class='hover'>":"");foreach($J
as$v=>$X)echo"<th>$v".doc_link(['sql'=>"show-processlist.html#processlist_".strtolower($v),]);echo"<tbody>\n";}$Ne=(JUSH=="sql"?"Id":"pid");echo"<tr>".(support("kill")?"<td class='hover'>".checkbox("kill[]",$J[$Ne],0,"","","","process-$q"):"");foreach($J
as$v=>$X)echo"<td".($v==$Ne?" id='process-$q'":"").">".($X!=""&&((JUSH=="sql"&&$v=="Info"&&preg_match("~Query|Killed~",$J["Command"]))||(JUSH=="pgsql"&&$v=="query")||(JUSH=="oracle"&&$v=="sql_text"))?"<code class='sql jush-".JUSH."' data-full='".h($X)."'>".shorten_utf8($X,100,"</code>").' <a href="'.h(($J["db"]!=""?preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($J["db"])."&":ME)."sql=".url_escape($X)).'">'.lang(270).'</a>'.' '.copy_icon():h($X));echo"\n";}echo'</table>
</div>
<p>
',script("copyCode(qsl('table'));");if(support("kill"))echo
format_number($q+1)."/".lang(271,max_connections()),"<p><input type='submit' value='".lang(272)."'>\n";echo
input_token(),'</form>
',script("tableCheck();");}elseif($_GET["select"]!=""){$a=$_GET["select"];$S=table_status1($a);$u=indexes($a);$k=fields($a);$Ud=column_foreign_keys($a);$zh=$S["Oid"];$Hj=[];$d=[];$Yj=[];$Qh=[];$El=null;foreach($k
as$v=>$j){$A=adminer()->fieldName($j);$bh=html_entity_decode(strip_tags($A),ENT_QUOTES);if(isset($j["privileges"]["select"])&&$A!=""){$d[$v]=$bh;if(is_shortable($j))$El=adminer()->selectLengthProcess();}if(isset($j["privileges"]["where"])&&$A!="")$Yj[$v]=$bh;if(isset($j["privileges"]["order"])&&$A!="")$Qh[$v]=$bh;$Hj+=$j["privileges"];}list($M,$p)=adminer()->selectColumnsProcess($d,$u);$M=array_unique($M);$p=array_unique($p);$tf=count($p)<count($M);$Z=adminer()->selectSearchProcess($k,$u,$S);$C=adminer()->selectOrderProcess($k,$u);if($tf){$C=array_values(array_filter($C,function($X)use($M){return
in_array(preg_replace('~ DESC( NULLS LAST)?$~','',$X),$M);}));}$x=adminer()->selectLimitProcess();if($_GET["val"]&&is_ajax()){header("Content-Type: text/plain; charset=utf-8");foreach($_GET["val"]as$lm=>$J){$sb=bracket_escape(key($J),true);$Ba=convert_field($k[$sb]);$M=[$Ba?:idf_escape($sb)];$Z[]=where_check(bracket_escape($lm,true),$k);$I=driver()->select($a,$M,$Z,$M);if($I)echo
first($I->fetch_row());}exit;}$Ui=$nm=[];foreach($u
as$t){if($t["type"]=="PRIMARY"){$Ui=array_flip($t["columns"]);$nm=($M?$Ui:[]);foreach($nm
as$v=>$X){if(in_array(idf_escape($v),$M))unset($nm[$v]);}break;}}if($zh&&!$Ui){$Ui=$nm=[$zh=>0];$u[]=["type"=>"PRIMARY","columns"=>[$zh]];}if($_POST&&!$i){$Tm=$Z;if(!$_POST["all"]&&is_array($_POST["check"])){$lb=[];foreach($_POST["check"]as$ib)$lb[]=where_check($ib,$k);$Tm[]="((".implode(") OR (",$lb)."))";}$Vm=$Tm;$Tm=($Tm?"\nWHERE ".implode(" AND ",$Tm):"");if($_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers($a);adminer()->dumpTable($a,"");$ek=($M?:["*"]);$Lb=convert_fields($d,$k,$M);if($Lb)$ek[]=substr($Lb,2);$G="";if(is_array($_POST["check"])&&!$Ui){$Zd=implode(", ",$ek)."\nFROM ".table($a);$le=($p&&$tf?"\nGROUP BY ".implode(", ",$p):"").($C?"\nORDER BY ".implode(", ",$C):"");$im=[];foreach($_POST["check"]as$X)$im[]="(SELECT".limit($Zd,"\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$k).$le,1).")";$G=implode(" UNION ALL ",$im);}adminer()->dumpData($a,"table",$G,$ek,$Vm,($tf?$p:[]),$C);adminer()->dumpFooter();exit;}if(!adminer()->selectEmailProcess($Z,$Ud)){if($_POST["save"]||$_POST["delete"]){$H=true;$oa=0;$Qa=false;$O=[];if(!$_POST["delete"]){foreach($k
as$A=>$X){$s=bracket_escape($A);if(isset($_POST["fields"][$s])||$_FILES["fields-$s"]){$X=process_input($k[$A]);if($X!==null&&($_POST["clone"]||$X!==false))$O[idf_escape($A)]=($X!==false?$X:idf_escape($A));}}}if($_POST["delete"]||$O){$G=($_POST["clone"]?"INTO ".table($a)." (".implode(", ",array_keys($O)).")\nSELECT ".implode(", ",$O)."\nFROM ".table($a):"");if($_POST["all"]||($Ui&&is_array($_POST["check"]))||$tf){$H=($_POST["delete"]?driver()->delete($a,$Tm):($_POST["clone"]?queries("INSERT $G$Tm".driver()->insertReturning($a)):driver()->update($a,$O,$Tm)));$oa=connection()->affected_rows;if(is_object($H))$oa+=$H->num_rows;}else{$Qa=count((array)$_POST["check"])>1&&driver()->begin();foreach((array)$_POST["check"]as$X){$Sm="\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$k);$H=($_POST["delete"]?driver()->delete($a,$Sm,1):($_POST["clone"]?queries("INSERT".limit1($a,$G,$Sm)):driver()->update($a,$O,$Sm,1)));if(!$H)break;$oa+=connection()->affected_rows;}if($Qa&&$H&&!driver()->commit())$H=false;}}$Cg=lang(178,$oa);if($_POST["clone"]&&$H&&$oa==1){$Rf=last_id($H);if($Rf)$Cg=lang(199," $Rf");}queries_redirect(remove_from_uri($_POST["all"]&&$_POST["delete"]?"page|next":""),$Cg,$H);if($Qa)driver()->rollback();if(!$_POST["delete"]){$Li=(array)$_POST["fields"];edit_form($a,array_intersect_key($k,$Li),$Li,!$_POST["clone"],$i);page_footer();exit;}}elseif(!$_POST["import"]){$H=true;$oa=0;$Qa=count((array)$_POST["val"])>1&&driver()->begin();foreach((array)$_POST["val"]as$lm=>$J){$O=[];foreach($J
as$v=>$X){$v=bracket_escape($v,true);$O[idf_escape($v)]=(preg_match('~char|text|string~',$k[$v]["type"])||$X!=""?adminer()->processInput($k[$v],$X):"NULL");}$H=driver()->update($a,$O," WHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check(bracket_escape($lm,true),$k),($tf||$Ui?0:1)," ");if(!$H)break;$oa+=connection()->affected_rows;}if($Qa)$H=$H&&driver()->commit();queries_redirect(remove_from_uri(),lang(178,$oa),$H);if($Qa)driver()->rollback();}else{save_settings(["format"=>$_POST["separator"]],"adminer_import");$Hd=get_file("csv_file",true);if(!is_string($Hd))$i=upload_error($Hd);elseif(!preg_match('~~u',$Hd))$i=lang(273);else{$wb=array_keys($k);$jk=($_POST["separator"]=="csv"?",":($_POST["separator"]=="tsv"?"\t":";"));$Vb=parse_csv($Hd,$jk);$oa=count($Vb);driver()->begin();$K=[];foreach($Vb
as$v=>$Im){if(!$v&&(driver()->primary!=""||!array_diff($Im,$wb))){$wb=$Im;$oa--;}else{$O=[];foreach($Im
as$q=>$sb){$j=idx($k,$wb[$q],["null"=>true]);$O[idf_escape($wb[$q])]=($sb==""&&$j["null"]?"NULL":q(csv_value($sb)));}$K[]=$O;}}$H=(!$K||driver()->insertUpdate($a,$K,$Ui));if($H)driver()->commit();queries_redirect(remove_from_uri("page|next"),lang(274,$oa),$H);driver()->rollback();}}}}$ml=adminer()->tableName($S);if(is_ajax()){page_headers();ob_start();}else
page_header(lang(59).": $ml",$i,[],"",(!$k&&support("table")),($k?doc_link([JUSH=>driver()->tableHelp($a,is_view($S))]):""));$O=null;if(isset($Hj["insert"])||!support("table")){$O="";foreach((array)$_GET["where"]as$X){$Y=$X["val"];if(is_array($Y))$Y=(count($Y)==1&&preg_match('~^val-(.*)~s',reset($Y),$_)?$_[1]:"");if($X["col"]!=""&&$Y!=""&&($X["op"]=="="||(!$X["op"]&&(is_array($X["val"])||!preg_match('~[_%]~',$Y)))))$O
.="&set[".url_escape(bracket_escape($X["col"]))."]=".url_escape($Y);}}adminer()->selectLinks($S,$O);if(!$d&&support("table"))echo"<p class='error'>".lang(275)."\n";else{echo"<form id='form'>\n","<div hidden>";hidden_fields_get();echo(DB!=""?input_hidden("db",DB).(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""):""),input_hidden("select",$a),"</div>\n";adminer()->selectColumnsPrint($M,$d);adminer()->selectSearchPrint($Z,$Yj,$u,$S);adminer()->selectOrderPrint($C,$Qh,$u);adminer()->selectLimitPrint($x);if($El!==null)adminer()->selectLengthPrint($El);adminer()->selectActionPrint($u);$Hk=[];foreach((array)$_GET["where"]as$X){if($X["op"]=="SQL")$Hk[]=$X["val"];}$Mk=($Hk&&$_SERVER["HTTP_SEC_FETCH_SITE"]!="same-origin"?hash_hmac('sha256',json_encode([$a,$Hk]),$_SESSION["token"]):"");echo($Mk?input_hidden("sql_sig",$Mk):""),"</form>\n";if($Mk&&$_GET["sql_sig"]!==$Mk){echo"<p class='error'>".lang(125).' '.lang(126)."\n";page_footer();exit;}$D=$_GET["page"];$Xd=null;if($D=="last"){$Xd=get_val(count_rows($a,$Z,$tf,$p));$D=floor(max(0,intval($Xd)-1)/$x);}$dk=$M;$ke=$p;if(!$dk){$dk[]="*";$Lb=convert_fields($d,$k,$M);if($Lb)$dk[]=substr($Lb,2);}foreach($M
as$v=>$X){$j=$k[idf_unescape($X)];if($j&&($Ba=convert_field($j)))$dk[$v]="$Ba AS $X";}if(JUSH=="pgsql"||JUSH=="mssql"){foreach((array)$_GET["columns"]as$v=>$X){if(isset($dk[$v])&&$X["fun"])$dk[$v].=" AS ".idf_escape(apply_sql_function($X["fun"],($X["col"]!=""?$X["col"]:"*")));}}if(!$tf&&$nm){foreach($nm
as$v=>$X){$dk[]=idf_escape($v);if($ke)$ke[]=idf_escape($v);}}$H=driver()->select($a,$dk,$Z,$ke,$C,$x,$D,true);if(!is_object($H))echo"<p class='error'>".(adminer()->error()?:lang(32))."\n";else{$Wc=[];$K=[];while($J=$H->fetch_assoc()){if($D&&JUSH=="oracle")unset($J["RNUM"]);$K[]=$J;}$we=($x&&(support("cursor")?$_GET["next"]!="":count($K)>=$x));if(is_ajax()&&$we)header("X-Next-Page: ".pagination_href($D+1));if($_GET["modify"]&&$K){$ug=max_input_vars(count($K[0])+1,20);echo($ug&&count($K)>$ug?"<p class='error'>".max_input_vars_error()."\n":"");}echo"<form method='post' enctype='multipart/form-data'".on_upload_progress($tm).">\n";if($_GET["page"]!="last"&&$x&&$p&&$tf&&JUSH=="sql")$Xd=get_val(" SELECT FOUND_ROWS()");if(!$K)echo"<p class='message'>".lang(22)."\n";else{$Ma=adminer()->backwardKeys($a,$ml);$Dj=[];reset($M);foreach($K[0]as$v=>$X){if(!isset($nm[$v])){$X=idx($_GET["columns"],key($M))?:[];$Dj[$v]=["fun"=>$X["fun"],"col"=>($M?$X["col"]:$v)];next($M);}}echo"<div class='scrollable'>","<table id='table' class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown').">\n","<thead><tr>".(!$p&&$M?"":"<td class='hover check sticky'><input type='checkbox' id='all-page' class='jsonly' title='".lang(276)."'".on('click','formCheck','^check').">");$dh=[];$mj=1;foreach($Dj
as$v=>$X){$j=$k[$X["col"]];$A=($j?adminer()->fieldName($j,$mj):($X["fun"]?($X["col"]!=""?h($X["col"]):"*"):h($v)));if($A!=""){$mj++;$dh[$v]=$A;$c=idf_escape($v);$Ke=remove_from_uri('(order|desc)[^=]*|page|next').'&order[0]='.url_escape($v);$qc="&desc[0]=1";$Ak=preg_replace('~ DESC( NULLS LAST)?$~','',$C[0]);$Ck=($Ak==$c||$Ak==$v);echo"<th id='th[".h(bracket_escape($v))."]'".($Ck?" aria-sort='".($Ak==$C[0]?"ascending":"descending")."'":"").">";$de=apply_sql_function(h($X["fun"]),$A);$Bk=isset($j["privileges"]["order"])||$X["fun"];echo($Bk?"<a href='".h($Ke.($Ck&&$Ak==$C[0]?$qc:''))."'>$de</a>":$de),doc_link([JUSH=>idx($j,"doc")]);$Bg=($Bk?"<a href='".h($Ke.$qc)."' title='".lang(64)."' class='text'> ↓</a>":'');if(!$X["fun"]&&isset($j["privileges"]["where"]))$Bg
.="<a href='#fieldset-search' title='".lang(18)."' class='text jsonly'".on('click','selectSearch',$v)."> =</a>";echo($Bg?"<span class='column'>$Bg</span>":"");}}$Yf=[];if($_GET["modify"]){foreach($K
as$J){foreach($J
as$v=>$X)$Yf[$v]=max($Yf[$v],min(40,utf8_length((string)$X)));}}$Fe=[];$Ee=[];foreach((array)$_GET["where"]as$X){$X+=["col"=>"","op"=>"","val"=>""];$sb=$X["col"];$Xj=$X["val"];if(!is_array($Xj)&&($Xj!=""||preg_match('~NULL$~',$X["op"]))&&(!$X["op"]||in_array($X["op"],adminer()->operators($S)))){$ag=strtr(preg_quote($Xj),["%"=>".*?","_"=>"."]);$Ai=["LIKE %%"=>$ag,"ILIKE %%"=>$ag,"REGEXP"=>$Xj]+(JUSH=="pgsql"?["~"=>$Xj,"~*"=>$Xj]:[])+($sb!=""?[]:["="=>'^'.preg_quote($Xj).'\z',"IN"=>'^(?:'.implode("|",array_map('preg_quote',array_map('trim',explode(",",$Xj)))).')\z',"LIKE"=>"^$ag\\z","ILIKE"=>"^$ag\\z","FIND_IN_SET"=>'(?<=^|,)'.preg_quote($Xj).'(?=,|\z)',]);foreach(($sb!=""?[$sb=>$k[$sb]]:$k)as$A=>$j){if($sb!=""||is_searchable($j,$X)){$Gh=$X["op"]?:(!preg_match('~'.text_type().'~',$j["type"])?"IN":(preg_match('~%~',$Xj)?"LIKE":"LIKE %%"));if(isset($Ai[$Gh])){$ob=preg_match('~^ILIKE|\*$~',$Gh)||($Gh!="~"&&preg_match('~^(sql|mssql|sqlite)$~',JUSH));$Fe[$A][]="(?".($ob?"i":"").":$Ai[$Gh])";}elseif($Gh=="IS NULL"&&$sb=="")$Ee[$A]=true;}}}}echo($Ma?"<th>".lang(277):"")."<tbody>\n";$Dl=h(remove_from_uri("text_length")."&text_length=");if(is_ajax())ob_end_clean();foreach(adminer()->rowDescriptions($K,$Ud)as$Xg=>$J){$km=unique_array($K[$Xg],$u);$ue=($km||$tf);if(!$km){$km=[];foreach($K[$Xg]as$v=>$X){if(!in_array(idx(idx($Dj,$v,[]),"fun"),driver()->grouping))$km[$v]=$X;}}$lm="";$q=0;foreach($km
as$v=>$X){$Cj=idx($Dj,$v,[]);if($M&&$Cj&&!isset($k[$Cj["col"]]))continue;$de=idx($Cj,"fun","");$sb=($de?$Cj["col"]:$v);$j=(array)$k[$sb];$sf=is_blob($j);if(!$de&&strlen($X)>64&&driver()->md5(idf_escape($sb),$j)){$de="md5";$X=md5($sf?(string)driver()->value($X,$j):$X);}if($de){$lm
.="&fun[$q]=".url_escape($de)."&col[$q]=".url_escape($sb).($X!==null?"&val[$q]=".url_escape($X===false?"f":$X):"");$q++;}else$lm
.="&".($X!==null?"where[".url_escape(bracket_escape($sb))."]=".url_escape($X===false?"f":$X):"null[]=".url_escape($sb));}$s=bracket_escape($lm);$Hf=function($v)use($s){$r="val[$s][".bracket_escape($v)."]";return(preg_match('~\s~',$r)?"":h($r));};$If=array_filter(array_map($Hf,($ue?array_keys(array_intersect_key($km,$dh)):[])));if(!$If&&$dh)$If=array_filter([$Hf(key($dh))]);$If=implode(" ",$If);echo"<tr>".(!$p&&$M?"":"<td class='hover check sticky'>".($tf||information_schema(DB)?"":"<a href='".h(ME."edit=".url_escape($a).$lm)."' class='edit'".($If?" id='edit-$Xg' aria-labelledby='edit-$Xg $If'":"").">".lang(278)."</a> ").checkbox("check[]",substr($lm,1),in_array(substr($lm,1),(array)$_POST["check"]),"","","",$If));foreach($J
as$v=>$X){if(isset($dh[$v])){$de=$Dj[$v]["fun"];$sb=$Dj[$v]["col"];$j=(array)$k[$v];if($X!=""&&(!isset($Wc[$v])||$Wc[$v]!=""))$Wc[$v]=(is_mail($X)?$dh[$v]:"");$y="";if(is_blob($j)&&$X!="")$y=ME.'download='.url_escape($a).'&field='.url_escape($v).$lm;if(!$y&&$X!==null){foreach((array)$Ud[$v]as$m){if(count($Ud[$v])==1||end($m["source"])==$v){$y="";foreach($m["source"]as$q=>$Dk)$y
.=where_link($q,$m["target"][$q],$K[$Xg][$Dk]);$y=($m["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($m["db"]),ME):ME).'select='.url_escape($m["table"]).$y;if($m["ns"]!="")$y=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($m["ns"]),$y);if(count($m["source"])==1)break;}}}if($de=="count"&&$sb==""){$y=ME."select=".url_escape($a);$q=0;foreach((array)$_GET["where"]as$W){if(!array_key_exists($W["col"],$km))$y
.=where_link($q++,$W["col"],$W["val"],$W["op"]);}foreach($km
as$Cf=>$W){if(idx(idx($Dj,$Cf,[]),"fun")){$y="";break;}$y
.=where_link($q++,$Cf,$W);}}$Le=select_value($X,$y,$j,$El,($de?[]:idx($Fe,$v,[])));if($X===null&&!$de&&isset($Ee[$v]))$Le="<mark>$Le</mark>";$s=bracket_escape($lm);$r=h("val[$s][".bracket_escape($v)."]");$Ni=idx(idx($_POST["val"],$s),bracket_escape($v));$qm=idx($j["privileges"],"update")&&!is_identity_always($j);$Rc=$K[$Xg][$v];$Sc=!is_array($J[$v])&&!is_blob($j)&&is_utf8($Rc)&&!$de&&!$j["generated"]&&$qm;$U=($de=="min"||$de=="max"?$k[$sb]["type"]:$j["type"]);$Cl=preg_match('~text|json|lob~',$U);$uf=preg_match(number_type(),$U)||preg_match('~^(avg|ceil|char_length|count|count distinct|floor|len|length|round|sum|time_to_sec)$~',$de);echo"<td id='$r'".($uf&&($X===null||is_numeric(strip_tags($Le))||$U=="money")?" class='number'":"");if(($_GET["modify"]&&$Sc&&$Rc!==null)||$Ni!==null){$qe=h($Ni!==null?$Ni:$Rc);echo">".($Cl?"<textarea name='$r' cols='30' rows='".(substr_count($Rc,"\n")+1)."'>\n$qe</textarea>":"<input name='$r' value='$qe' size='$Yf[$v]'>");}else{$ig=(strpos($Le,"<i>…</i>")!==false);if($ig&&!$de&&$j&&$X===$Rc)$Le=preg_replace('~<i>…</i>((</\w+>)*)$~',"\\1<a href='".addcslashes($Dl,'\\$')."'".on('click','selectLoadText').">…</a>",$Le);$Qc=adminer()->editVal($Rc,$j);echo($qm?" data-text='".($ig?2:($Cl?1:0))."'".($Sc?"":" data-warning='".lang(279)."'").($Sc&&!$ig&&html_entity_decode(strip_tags($Le),ENT_QUOTES,"UTF-8")!==$Qc?" data-value='".h($Qc)."'":""):"").">$Le";}}}if($Ma)echo"<td>";adminer()->backwardKeysPrint($Ma,$K[$Xg]);echo"</tr>\n";}if(is_ajax())exit;echo"</table>\n","</div>\n";}if(!is_ajax()){$na=get_settings("adminer_import");if($K||$D||$we){$od=true;if($_GET["page"]!="last"){if(!$x||(count($K)<$x&&($K||!$D)))$Xd=($D?$D*$x:0)+count($K);elseif(JUSH!="sql"||!$tf){$Xd=($tf?null:found_rows($S,$Z));$od=!driver()->hasEstimatedRows();if($Xd===null||(!$od&&$Xd<max(1e4,2*($D+1)*$x))){$Xd=first(slow_query(count_rows($a,$Z,$tf,$p)));$od=true;}}}if(!support("cursor"))$we=(($Xd===false?count($K)+1:$Xd-$D*$x)>$x);$gi=($x&&($we||$D));if($gi)echo($we?'<p><a href="'.h(pagination_href($D+1)).'" class="loadmore"'.on('click','selectLoadMore',lang(280)).'>'.lang(281).'</a>':''),"\n";echo"<div class='footer'><div>\n";if($gi){$sg=($Xd===false?$D+($K?(count($K)>=$x?2:1):0):floor(($Xd-1)/$x));echo"<fieldset><legend>".lang(282)."</legend>";if(!support("cursor")){echo
pagination(0,$D).($D>5?" …":"");for($q=max(1,$D-4);$q<min($sg,$D+5);$q++)echo
pagination($q,$D);if($sg>0)echo($D+5<$sg?" …":""),($od&&$Xd!==false?pagination($sg,$D):" <a href='".h(remove_from_uri("page")."&page=last")."' title='~$sg'>".lang(283)."</a>");}else
echo
pagination(0,$D).($D>1?" …":""),($D?pagination($D,$D):""),($we?pagination($D+1,$D)." …":"");echo"</fieldset>\n";}echo"<fieldset>","<legend>".lang(284)."</legend>";$yc=($od?"":"~ ").$Xd;$Gf=($Xd!==false?($od?"":"~ ").lang(181,$Xd):"");echo
checkbox("all",1,0,$Gf,on('click','countRows',$yc))."\n","</fieldset>\n";if(adminer()->selectCommandPrint())echo'<fieldset',($_GET["modify"]?'':" title='".lang(182)."'"),'>
<legend><a href=\'',h($_GET["modify"]?remove_from_uri("modify"):relative_uri()."&modify=1"),'\'>',lang(285),'</a></legend><div>
<input type=\'submit\' id=\'save\' value=\'',lang(24),'\'',($_GET["modify"]||$_POST["val"]?'':" class='jsonly' disabled"),'>
</div></fieldset>

<fieldset><legend>',lang(151),' <span id="selected"></span></legend><div>
<input type=\'submit\' name=\'edit\' value=\'',lang(20),'\'>
',(support("sql")?"<input type='submit' name='clone' value='".lang(270)."'>\n":""),'<input type=\'submit\' name=\'delete\' value=\'',lang(28),'\'',confirm(),'>
</div></fieldset>
';$Vd=adminer()->dumpFormat();foreach((array)$_GET["columns"]as$c){if($c["fun"]||($c["col"]!=""&&!isset($k[$c["col"]]))){unset($Vd['sql']);break;}}if($Vd){print_fieldset("export",lang(81)." <span id='selected2'></span>");$di=adminer()->dumpOutput();echo($di?html_select("output",$di,$na["output"])." ":""),html_select("format",$Vd,$na["format"])," <input type='submit' name='export' value='".lang(81)."'>\n","</div></fieldset>\n";}adminer()->selectEmailPrint(array_filter($Wc,'strlen'),$d);echo"</div></div>\n";}if(adminer()->selectImportPrint())echo"<p>","<a href='#import' class='toggle'>".lang(80)."</a>","<span id='import'".($_POST["import"]?"":" class='hidden'").">: ",($tm?input_hidden(ini_get("session.upload_progress.name"),$tm):""),file_input(" name='csv_file'"," ".html_select("separator",["csv"=>"CSV,","csv;"=>"CSV;","tsv"=>"TSV"],$na["format"])." <input type='submit' name='import' value='".lang(80)."'>".($tm?" <progress class='jsonly hidden' max='1' value='0'></progress>":"")),"</span>";echo
input_token(),"</form>\n",(!$p&&$M?"":script("tableCheck();"));}}}if(is_ajax()){ob_end_clean();exit;}}elseif(isset($_GET["variables"])){$P=isset($_GET["status"]);page_header($P?lang(87):lang(86));$Jm=($P?adminer()->showStatus():adminer()->showVariables());if(!$Jm)echo"<p class='message'>".lang(22)."\n";else{echo"<table>\n";foreach($Jm
as$J){echo"<tr>";$v=array_shift($J);echo"<th><code class='jush-".JUSH.($P?"status":"set")."'>".h($v)."</code>";foreach($J
as$X)echo"<td>".nl_br(h($X));}echo"</table>\n";}}elseif(isset($_GET["script"])){header("Content-Type: application/json; charset=utf-8");if($_GET["script"]=="db"){$cl=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];foreach(table_status()as$A=>$S){json_row("Comment-$A",h($S["Comment"]).($S["Error"]?" <span class='error'>".h($S["Error"])."</span>":""));if(!is_view($S)||preg_match('~materialized~i',$S["Engine"])){foreach(["Engine","Collation"]as$v)json_row("$v-$A",h($S[$v]));foreach(array_keys($cl+["Auto_increment"=>0,"Rows"=>0])as$v){if(array_key_exists($v,$S))json_row("$v-$A",format_status($S,$v));if($S[$v]!=""&&isset($cl[$v]))$cl[$v]+=($S["Engine"]!="InnoDB"||$v!="Data_free"?$S[$v]:0);}}}if(function_exists('Adminer\db_status'))$cl=db_status();foreach($cl
as$v=>$X)json_row("sum-$v",adminer()->formatSizeValue($X));json_row("");}else{foreach(count_tables(adminer()->databases(false))as$g=>$X){json_row("tables-$g",format_number($X));json_row("size-$g",db_size($g));}json_row("");}exit;}else{if(!isset($_GET["select"])&&support("single_table")){$T=tables_list();if($T)redirect(ME.(support("table")?"table=":"select=").url_escape(key($T)));}$zg=ME.(isset($_GET["select"])?"select=&":"");$vl=array_merge((array)$_POST["tables"],(array)$_POST["views"]);if($vl&&!$i&&!$_POST["search"]){$H=true;$Cg="";if(JUSH=="sql"&&$_POST["tables"]&&count($_POST["tables"])>1&&($_POST["drop"]||$_POST["truncate"]||$_POST["copy"]))queries("SET foreign_key_checks = 0");if($_POST["truncate"]){if($_POST["tables"])$H=truncate_tables($_POST["tables"]);$Cg=lang(286);}elseif($_POST["move"]){$H=move_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$Cg=lang(287);}elseif($_POST["copy"]){$H=copy_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$Cg=lang(288);}elseif($_POST["drop"]){if($_POST["views"])$H=drop_views($_POST["views"]);if($H&&$_POST["tables"])$H=drop_tables($_POST["tables"]);$Cg=lang(289);}elseif(JUSH=="sqlite"&&$_POST["check"]){foreach((array)$_POST["tables"]as$R){foreach(get_rows("PRAGMA integrity_check(".q($R).")")as$J)$Cg
.="<b>".h($R)."</b>: ".h($J["integrity_check"])."<br>";}}elseif(JUSH=="mssql"&&$_POST["check"]){foreach((array)$_POST["tables"]as$R){foreach(get_rows("DBCC CHECKTABLE (".q(table($R)).") WITH TABLERESULTS")as$J)$Cg
.="<b>".h($R)."</b>: ".h($J["MessageText"])."<br>";}}elseif(JUSH!="sql"){$H=(JUSH=="sqlite"?queries("VACUUM"):apply_queries("VACUUM".($_POST["optimize"]?" ANALYZE":""),(array)$_POST["tables"]));$Cg=lang(290);}elseif(!$_POST["tables"])$Cg=lang(19);elseif($H=queries(($_POST["optimize"]?"OPTIMIZE":($_POST["check"]?"CHECK":($_POST["repair"]?"REPAIR":"ANALYZE")))." TABLE ".implode(", ",array_map('Adminer\idf_escape',$_POST["tables"])))){while($J=$H->fetch_assoc())$Cg
.="<b>".h($J["Table"])."</b>: ".h($J["Msg_text"])."<br>";}queries_redirect(relative_uri(),$Cg,$H);}page_header(($_GET["ns"]==""?lang(17).": ".h(DB):lang(16).": ".h($_GET["ns"])),$i,true);if(adminer()->homepage()){if($_GET["ns"]!==""){$C=$_GET["order"];$ae=($C||support("fast_status"));echo"<div>\n","<h3 id='tables-views'>".lang(291)."</h3>\n";$ul=($ae?table_status():tables_list());$Ld=$_GET["filter"];if($Ld!=""){foreach($ul
as$R=>$P){if(stripos("$R",$Ld)===false)unset($ul[$R]);}}if(!$ul)echo"<p class='message'>".lang(19)."\n";else{echo"<form method='post'>\n";if(support("table")){echo"<fieldset><legend>".lang(15)." <span id='selected2'></span></legend><div>";$Gh=idx($_POST,"op",JUSH=="elastic"?"should":"LIKE %%");echo
html_select("op",adminer()->operators(),$Gh);$G=($_POST?$_POST["query"]:$_GET["query"]);echo" <input type='search' name='query' value='".h($G!=""?$G:$Ld)."'".on('keydown','submitKeydown','search').">"," <input type='submit' name='search' value='".lang(18)."'>\n","</div></fieldset>\n";if(!$i&&(!$_POST||$_POST["search"])&&$G!="")search_tables($G,$Gh);}echo"<div class='scrollable'>\n","<table class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n",'<thead><tr>','<td class="hover"><input id="check-all" type="checkbox" class="jsonly" title="'.lang(175).'"'.on('click','formCheck','^(tables|views)\[').'>','<th class="sticky"'.(!$C&&!preg_match('~^(sqlite|mongo)$~',JUSH)?" aria-sort='ascending'":'').'><a href="'.h(substr($zg,0,-1)).'">'.lang(156).'</a>';$d=["Engine"=>[lang(292).doc_link(['sql'=>'storage-engines.html'])]];$vb=collations();if($vb)$d["Collation"]=[lang(147).doc_link(['sql'=>'charset-charsets.html','mariadb'=>'supported-character-sets-and-collations/'])];if(function_exists('Adminer\alter_table'))$d["Data_length"]=[lang(293).doc_link(['sql'=>'show-table-status.html',]),"create",lang(50),];if(support("indexes"))$d["Index_length"]=[lang(294).doc_link(['sql'=>'show-table-status.html',]),"indexes",lang(159),];$d["Data_free"]=[lang(295).doc_link(['sql'=>'show-table-status.html']),"edit",lang(51)];if(function_exists('Adminer\alter_table'))$d["Auto_increment"]=[lang(57).doc_link(['sql'=>'example-auto-increment.html','mariadb'=>'auto_increment/']),"auto_increment=1&create",lang(50),];$d["Rows"]=[lang(296).doc_link(['sql'=>'show-table-status.html',]),"select",lang(47),];if(support("comment"))$d["Comment"]=[lang(56).doc_link(['sql'=>'show-table-status.html',]),];$Ca=['Engine','Collation','Comment'];foreach($d
as$v=>$c)echo"<th".($C==$v?" aria-sort='".(in_array($v,$Ca)?"ascending":"descending")."'":"")."><a href='".h($zg)."order=$v'>$c[0]</a>";echo"<tbody>\n";if($C){uasort($ul,function($ga,$Ja)use($C,$Ca){$I=($ga[$C]<$Ja[$C]?-1:($ga[$C]>$Ja[$C]?1:0));return(in_array($C,$Ca)?$I:-$I);});}$T=0;$cl=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];$q=0;foreach($ul
as$A=>$P){$Mm=($ae?is_view($P):$P!==null&&!preg_match('~table|sequence~i',$P));$P=($ae?$P:['Engine'=>$P]);$r="table-".($q++);echo'<tr><td class="hover">'.checkbox(($Mm?"views[]":"tables[]"),$A,in_array("$A",$vl,true),"","","",$r),'<th class="sticky">'.(support("table")||support("indexes")?"<a href='".h(ME)."table=".url_escape($A)."' title='".lang(48)."' id='$r'>".h($A).'</a>':h($A));if($Mm&&!preg_match('~materialized~i',$P['Engine'])){$Jl=lang(155);echo'<td colspan="'.(count($d)-(support("comment")?2:1)).'">'.(support("view")?"<a href='".h(ME)."view=".url_escape($A)."' title='".lang(49)."'>$Jl</a>":$Jl),"<td align='right'><a href='".h(ME)."select=".url_escape($A)."' title='".lang(47)."'>?</a>";if(support("comment"))echo'<td>'.h($P['Comment']);}else{if($ae){foreach(array_keys($cl)as$v)$cl[$v]+=($P["Engine"]!="InnoDB"||$v!="Data_free"?idx($P,$v):0);}foreach($d
as$v=>$c){$r=" id='$v-".h($A)."'";echo($c[1]?"<td align='right'>".($v=="Index_length"&&$P["invalid_index"]?"<span class='error'>INVALID</span> ":"")."<a href='".h(ME."$c[1]=").url_escape($A)."'$r title='$c[2]'>".format_status($P,$v)."</a>":"<td$r>".h(idx($P,$v,'?')).($v=="Comment"&&$P["Error"]?" <span class='error'>".h($P["Error"])."</span>":""));}$T++;}echo"\n";}echo"<tr><td class='hover'><th class='sticky'>".lang(271,count($ul)),"<td>".h(JUSH=="sql"?get_val("SELECT @@default_storage_engine"):""),($vb?"<td>".h(db_collation(DB,$vb)):'');if($ae&&function_exists('Adminer\db_status'))$cl=db_status();foreach($cl
as$v=>$bl)echo($d[$v]?"<td align='right' id='sum-$v'>".($ae?adminer()->formatSizeValue($bl):""):"");echo"\n","</table>\n",($ae?'':script("ajaxSetHtml('".js_escape(ME)."script=db');")),"</div>\n";if(!information_schema(DB)){$Fm="<input type='submit' value='".lang(297)."'".on_help("VACUUM")."> ";$Lh="<input type='submit' name='optimize' value='".lang(298)."'".on_help(JUSH=="sql"?"OPTIMIZE TABLE":"VACUUM ANALYZE")."> ";$Vi=(JUSH=="sqlite"?$Fm."<input type='submit' name='check' value='".lang(299)."'".on_help("PRAGMA integrity_check")."> ":(JUSH=="pgsql"?$Fm.$Lh:(JUSH=="mssql"?"<input type='submit' name='check' value='".lang(299)."'".on_help("DBCC CHECKTABLE")."> ":(JUSH=="sql"?"<input type='submit' value='".lang(300)."'".on_help("ANALYZE TABLE")."> ".$Lh."<input type='submit' name='check' value='".lang(299)."'".on_help("CHECK TABLE")."> "."<input type='submit' name='repair' value='".lang(301)."'".on_help("REPAIR TABLE")."> ":"")))).(function_exists('Adminer\truncate_tables')?"<input type='submit' name='truncate' value='".lang(302)."'".confirm().on_help(JUSH=="sqlite"?"DELETE":"TRUNCATE".(JUSH=="pgsql"?"":" TABLE"))."> ":"").(function_exists('Adminer\drop_tables')?"<input type='submit' name='drop' value='".lang(152)."'".confirm().on_help("DROP TABLE").">":"");echo($Vi?"<div class='footer'><div>\n<fieldset><legend>".lang(151)." <span id='selected'></span></legend><div>$Vi\n</div></fieldset>\n":"");$f=(support("scheme")?adminer()->schemas():adminer()->databases());if(count($f)!=1&&function_exists('Adminer\move_tables')){echo"<fieldset><legend>".lang(303)." <span id='selected3'></span></legend><div>";$g=(isset($_POST["target"])?$_POST["target"]:(support("scheme")?$_GET["ns"]:DB));echo($f?html_select("target",$f,$g):'<input name="target" value="'.h($g).'" autocapitalize="off">'),"</label> <input type='submit' name='move' value='".lang(138)."'>",(support("copy")?" <input type='submit' name='copy' value='".lang(29)."'> ".checkbox("overwrite",1,$_POST["overwrite"],lang(304)):""),"</div></fieldset>\n";}echo"<input type='hidden' name='all' value=''".on('click','countTables',$T).">\n",input_token(),"</div></div>\n";}echo"</form>\n",script("tableCheck();");}echo(function_exists('Adminer\alter_table')?"<p class='links hover'><a href='".h(ME)."create='>".lang(82)."</a>\n":''),(support("view")?"<a href='".h(ME)."view='>".lang(83)."</a>\n":""),"</div>\n";if(support("routine")){echo"<div>\n","<h3 id='routines'>".lang(77)."</h3>\n";$Pj=routines();if($Pj){echo"<table class='odds'>\n",'<thead><tr><th>'.lang(216).'<th>'.lang(55).'<th>'.lang(251)."<td class='hover'><tbody>\n";foreach($Pj
as$q=>$J){$r="routine-$q";$A=($J["SPECIFIC_NAME"]==$J["ROUTINE_NAME"]?"":"&name=".url_escape($J["ROUTINE_NAME"]));echo'<tr>',"<th id='$r'><a href=\"".h(ME.($J["ROUTINE_TYPE"]!="PROCEDURE"?'callf=':'call=').url_escape($J["SPECIFIC_NAME"]).$A).'"'.' title="'.($J["DTD_IDENTIFIER"]=="trigger"?lang(166):lang(223)).'">'.h($J["ROUTINE_NAME"]).'</a>','<td>'.h($J["ROUTINE_TYPE"]),'<td>'.h($J["DTD_IDENTIFIER"]),'<td class="hover"><a href="'.h(ME.($J["ROUTINE_TYPE"]!="PROCEDURE"?'function=':'procedure=').url_escape($J["SPECIFIC_NAME"]).$A).'"'." id='$r-alter' aria-labelledby='$r-alter $r'>".lang(162)."</a>";}echo"</table>\n";}echo'<p class="links hover">'.(support("procedure")?'<a href="'.h(ME).'procedure=">'.lang(250).'</a>':'').'<a href="'.h(ME).'function=">'.lang(249)."</a>\n","</div>\n";}if(support("event")){echo"<div>\n","<h3 id='events'>".lang(79)."</h3>\n";$K=get_rows("SHOW EVENTS");if($K){echo"<table>\n","<thead><tr><th>".lang(216)."<th>".lang(305)."<th>".lang(241)."<th>".lang(242)."<td class='hover'><tbody>\n";foreach($K
as$q=>$J){$r="event-$q";echo"<tr>","<th id='$r'>".h($J["Name"]),"<td>".($J["Execute at"]?lang(306)."<td>".h($J["Execute at"]):lang(243)." ".h($J["Interval value"])." ".h($J["Interval field"])."<td>".h($J["Starts"])),"<td>".h($J["Ends"]),'<td class="hover"><a href="'.h(ME).'event='.url_escape($J["Name"])."\" id='$r-alter' aria-labelledby='$r-alter $r'>".lang(162).'</a>';}echo"</table>\n";$ld=get_val("SELECT @@event_scheduler");if($ld&&$ld!="ON")echo"<p class='error'><code class='jush-sqlset'>event_scheduler</code>: ".h($ld)."\n";}echo'<p class="links hover"><a href="'.h(ME).'event=">'.lang(240)."</a>\n","</div>\n";}}}}page_footer();