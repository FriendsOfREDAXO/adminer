<?php
/** Adminer - Compact database management
* @link https://www.adminer.org/
* @author Jakub Vrana, https://www.vrana.cz/
* @copyright 2007 Jakub Vrana
* @license https://www.apache.org/licenses/LICENSE-2.0 Apache License, Version 2.0
* @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License, version 2 (one or other)
* @version 6.3.4
*/namespace
Adminer;if(isset($_GET["status"]))$_GET["variables"]=$_GET["status"];if(isset($_GET["import"]))$_GET["sql"]=$_GET["import"];const
VERSION="6.3.4";error_reporting(24575);set_error_handler(function($ed,$hd){return!!preg_match('~^Undefined (array key|offset|index)~',$hd);},E_WARNING|E_NOTICE);if(!preg_match('~^(unsafe_raw)?$~',ini_get("filter.default"))||ini_get("filter.default_flags")){foreach(['_GET','_POST','_COOKIE','_SERVER']as$X){$mm=filter_input_array(constant("INPUT$X"),FILTER_UNSAFE_RAW);if($mm)$$X=$mm;}}$_COOKIE=array_filter($_COOKIE,'is_scalar');if(function_exists("mb_internal_encoding"))mb_internal_encoding("8bit");function
connection($Db=null){return($Db?:Db::$instance);}function
adminer(){return
Adminer::$instance;}function
driver(){return
Driver::$instance;}function
connect(){$Rb=adminer()->credentials();$I=Driver::connect($Rb[0],$Rb[1],$Rb[2]);return(is_object($I)?$I:null);}function
idf_unescape($s){if(!preg_match('~^[`\'"[]~',$s))return$s;$Of=substr($s,-1);return
str_replace($Of.$Of,$Of,substr($s,1,-1));}function
q($R){return
connection()->quote($R);}function
idx($Aa,$v,$h=null){return($Aa&&array_key_exists($v,$Aa)?$Aa[$v]:$h);}function
number($X){return
preg_replace('~[^0-9]+~','',$X);}function
int_type(){return'(tiny|small|medium|big)?int(eger|\d)?';}function
number_type(){return'(^('.int_type().'|decimal|numeric|number|real|(binary_|half_|scaled_)?float\d?|(binary_)?double( precision)?|(small)?money)$)';}function
text_type(){return'char|text'.(JUSH=="sql"?'|enum|set':'');}function
geometry_type(){return'^(geom|(multi)?(point|linestring|polygon))[a-z]*$';}function
is_user_type($V){return
in_array($V,idx(driver()->structuredTypes(),lang(0),[]));}function
full_type_sql(array$j){$V=$j["type"];return(is_user_type($V)?idf_escape($V).substr($j["full_type"],strlen($V)):$j["full_type"]);}function
is_searchable(array$j,array$X){if(!isset($j["privileges"]["where"]))return
false;if(preg_match('~NULL$~',$X["op"]))return
true;$V=$j["type"];$Yj=$X["val"];$Ra='binary$|bytea|raw|image|bfile|^vector$'.(JUSH=="mssql"?'|^timestamp$':'|^bit').(JUSH=="oracle"?'|^blob|^long|rowid':'');if(preg_match("~$Ra~",$V))return
false;if(JUSH=="pgsql"&&!preg_match('~'.text_type().'~',$V)){$ph="CAST(NULL AS $V)";if(driver()->convertSearch($ph,$X,$j)==$ph){if($X["op"]=="SQL")return
false;static$ak=[];$G="SELECT ".adminer()->selectSearchCondition($ph,$X["op"]?:"IN",$Yj);if(!isset($ak[$G]))$ak[$G]=!!connection()->query($G);return$ak[$G];}}if(preg_match(number_type(),$V)){$rh='-?\d+(\.\d+)?';$Rg='';if(preg_match('~IN$~',$X["op"])){$Yj=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$Yj);$Rg="( *, *$rh)*";}elseif($X["op"]=="BETWEEN")$Rg="\\s+AND\\s+$rh";return
preg_match('~^'.$rh.$Rg.'$~i',$Yj);}if(preg_match('~^(small)?date|^timestamp~',$V))return
preg_match('~^\d+-\d+-\d+~',$Yj);if(preg_match('~^time~',$V))return
preg_match('~^\d+:\d+~',$Yj);if(preg_match('~^bool~',$V)||(JUSH=="mssql"&&$V=="bit"))return
preg_match('~^(t|f|true|false|[01])$~i',$Yj);return
true;}function
bracket_escape($s,$Ka=false){static$Tl=[':'=>':1',']'=>':2','['=>':3','"'=>':4','='=>':5'];return
strtr($s,($Ka?array_flip($Tl):$Tl));}function
url_escape($R){static$Tl=[];if(!$Tl){$Tl=[' '=>'+'];foreach(str_split("\"'<>#%&+=?".ini_get("arg_separator.input"))as$eb)$Tl[$eb]=sprintf('%%%02X',ord($eb));for($q=0;$q<256;$q++){if($q<32||$q>126)$Tl[chr($q)]=sprintf('%%%02X',$q);}}return
strtr((string)$R,$Tl);}function
min_version($Mm,$jg="",$Db=null){$Db=connection($Db);$qk=$Db->server_info;if($jg&&preg_match('~([\d.]+)-MariaDB~',$qk,$_)){$qk=$_[1];$Mm=$jg;}return$Mm&&version_compare($qk,$Mm)>=0;}function
charset(Db$e){return(min_version("5.5.3",0,$e)?"utf8mb4":"utf8");}function
ini_set($Mh,$Y){return(function_exists('ini_set')?\ini_set($Mh,$Y):false);}function
ini_bool($ef){$X=ini_get($ef);return(preg_match('~^(on|true|yes)$~i',$X)||(int)$X);}function
ini_bytes($ef){$X=ini_get($ef);switch(strtolower(substr($X,-1))){case'g':$X=(int)$X*1024;case'm':$X=(int)$X*1024;case'k':$X=(int)$X*1024;}return$X;}function
max_input_vars($J,$bi){$mg=(int)ini_get("max_input_vars");return($mg?(int)floor(($mg-$bi)/$J):0);}function
max_input_vars_error(){$ef="max_input_vars";return
lang(1,"<b>$ef = ".ini_get($ef)."</b>");}function
sid(){static$I;if($I===null)$I=(SID&&!($_COOKIE&&ini_bool("session.use_cookies")));return$I;}function
set_password($Lm,$N,$Dm,$E){if(is_string($E)&&!$_COOKIE["adminer_key"]){$ji=session_get_cookie_params();$_COOKIE["adminer_key"]=rand_string();cookie("adminer_key",$_COOKIE["adminer_key"],$ji["lifetime"]);}$_SESSION["pwds"][$Lm][$N][$Dm]=(is_string($E)?[encrypt_string($E,$_COOKIE["adminer_key"])]:$E);}function
get_password(){$I=get_session("pwds");if(is_array($I))$I=($_COOKIE["adminer_key"]?decrypt_string($I[0],$_COOKIE["adminer_key"]):false);return$I;}function
get_val($G,$j=0,$Cb=null){$Cb=connection($Cb);$H=$Cb->query($G);if(!is_object($H))return
false;$J=$H->fetch_row();return($J?$J[$j]:false);}function
get_vals($G,$c=0){$I=[];$H=connection()->query($G);if(is_object($H)){while($J=$H->fetch_row())$I[]=$J[$c];}return$I;}function
get_key_vals($G,$Db=null,$uk=true){$Db=connection($Db);$I=[];$H=$Db->query($G);if(is_object($H)){while($J=$H->fetch_row()){if($uk)$I[$J[0]]=$J[1];else$I[]=$J[0];}}return$I;}function
get_rows($G,$Db=null,$i="<p class='error'>"){$Cb=connection($Db);$I=[];$H=$Cb->query($G);if(is_object($H)){while($J=$H->fetch_assoc())$I[]=$J;}elseif(!$H&&!$Db&&$i&&(defined('Adminer\PAGE_HEADER')||$i=="-- "))echo$i.adminer()->error()."\n";return$I;}function
unique_array($J,array$u){foreach($u
as$t){if(preg_match("~^(PRIMARY|UNIQUE)$~",$t["type"])&&!$t["partial"]&&!$t["invalid"]){$I=[];foreach($t["columns"]as$v){if(!isset($J[$v]))continue
2;$I[$v]=$J[$v];}return$I;}}}function
where_function($ce,$c,array$j){if($ce=="md5")return
driver()->md5($c,$j)?:$c;return(in_array($ce,driver()->functions)||in_array($ce,driver()->grouping)?apply_sql_function($ce,$c):$c);}function
where(array$Z,array$k=[]){$I=[];foreach((array)$Z["where"]as$v=>$X){$v=bracket_escape($v,true);$c=idf_escape($v);$j=idx($k,$v,[]);$Ed=$j["type"];$rf=$j&&(is_blob($j)||preg_match('~binary~',$Ed));$I[]=$c.($rf&&!is_utf8($X)?" = ".driver()->quoteBinary($X):(JUSH=="sql"&&$Ed=="json"?" = CAST(".q($X)." AS JSON)":(JUSH=="pgsql"&&preg_match('~^jsonb?$~',$j["full_type"])?"::jsonb = ".q($X)."::jsonb":(JUSH=="pgsql"&&preg_match('~\.~',$Ed)?"::text = ".q($X):(JUSH=="sql"&&is_numeric($X)&&preg_match('~\.~',$X)?" LIKE ".q($X):(JUSH=="mssql"&&!preg_match('~datetime|^timestamp$~',$Ed)?" LIKE ".q(preg_replace('~[_%[]~','[\0]',$X)):" = ".unconvert_field($j,q($X))))))));if(JUSH=="sql"&&preg_match('~char|text~',$Ed)&&preg_match("~[^ -@]~",$X))$I[]="$c = ".q($X)." COLLATE ".charset(connection())."_bin";}foreach((array)$Z["null"]as$v)$I[]=idf_escape($v)." IS NULL";foreach((array)$Z["col"]as$q=>$rb){$X=idx($Z["val"],$q);$I[]=where_function(idx($Z["fun"],$q),idf_escape($rb),idx($k,$rb,[])).($X!==null?" = ".q($X):" IS NULL");}return
implode(" AND ",$I);}function
where_columns(array$k){$I=[];foreach((array)$_GET["null"]as$v)$I[$v]=true;foreach(array_keys((array)$_GET["where"])as$v)$I[bracket_escape($v,true)]=true;foreach((array)$_GET["col"]as$rb)$I[$rb]=true;return
array_intersect_key($I,$k);}function
where_check($X,array$k=[]){parse_str($X,$hb);return
where($hb,$k);}function
where_link($q,$c,$Y,$Jh="="){$Gh=($Y!==null?$Jh:"IS NULL");return"&where[$q][col]=".url_escape($c).($Gh!=first(adminer()->operators())?"&where[$q][op]=".url_escape($Gh):"")."&where[$q][val]=".url_escape($Y);}function
convert_fields(array$d,array$k,array$M=[]){$I="";foreach($d
as$v=>$X){if($M&&!in_array(idf_escape($v),$M))continue;$Ba=convert_field($k[$v]);if($Ba)$I
.=", $Ba AS ".idf_escape($v);}return$I;}function
cookie_path(){return
strtr(preg_replace('~\?.*~','',$_SERVER["REQUEST_URI"]),[";"=>"%3B",","=>"%2C"]);}function
cookie($A,$Y,$Yf=2592000){header("Set-Cookie: $A=".rawurlencode($Y).($Yf?"; expires=".gmdate("D, d M Y H:i:s",time()+$Yf)." GMT":"")."; path=".cookie_path().(HTTPS?"; secure":"").($A=="adminer_import"?"":"; HttpOnly")."; SameSite=lax",false);}function
php_error_text($i){return(ini_bool("html_errors")?html_entity_decode(strip_tags($i)):$i);}function
php_errors($Za){$gd=[];set_error_handler(function($ed,$i)use(&$gd){$gd[]=preg_replace('~^\w+\([^)]*\)( \[[^]]*])?:\s*~','',php_error_text($i));return
true;},E_WARNING|E_NOTICE);$Za();restore_error_handler();return$gd;}function
get_url($vm,$Ib){$gd=php_errors(function()use($vm,$Ib,&$I,&$ze){$http_response_header=null;$I=file_get_contents($vm,false,$Ib);$ze=(function_exists('http_get_last_response_headers')?http_get_last_response_headers():$http_response_header);});return[$I,(preg_match('~^HTTP/[\d.]+ (\d+)~',idx($ze,0,''),$_)?$_[1]:''),(array)$ze,($I===false?implode("\n",$gd):''),];}function
json_decode_exact($zf){$zf=str_replace(['\\\\','\\"'],['\\u005c','\\u0022'],$zf);$zf=preg_replace('~"(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','"\\\\u0001$1',$zf);return
json_decode(preg_replace('~"[^"]*+"(*SKIP)(*FAIL)|-?\d[-+.\deE]*+~','"\\\\u0001$0"',$zf));}function
json_scalar($X){return(is_string($X)&&substr($X,0,1)=="\1"?substr($X,1):$X);}function
json_encode_exact($X,$Nd=0){$zf=str_replace(['\\\\','\\"'],["\2","\3"],json_encode($X,$Nd));$zf=preg_replace('~"\\\\u0001(-?\d[^"\\\\]*)"|(")\\\\u0001(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','$1$2$3',$zf);return
str_replace(["\2","\3"],['\\\\','\\"'],$zf);}function
get_settings($Lb){parse_str($_COOKIE[$Lb],$vk);return$vk;}function
get_setting($v,$Lb="adminer_settings",$h=null){return
idx(get_settings($Lb),$v,$h);}function
save_settings(array$vk,$Lb="adminer_settings"){$Y=http_build_query($vk+get_settings($Lb));cookie($Lb,$Y);$_COOKIE[$Lb]=$Y;}function
restart_session(){if(!ini_bool("session.use_cookies")&&session_status()==PHP_SESSION_NONE)session_start();}function
stop_session($Qd=false){$ym=ini_bool("session.use_cookies");if(!$ym||$Qd){session_write_close();if($ym&&ini_set("session.use_cookies",'0')===false)session_start();}}function&get_session($v){return$_SESSION[$v][DRIVER][SERVER][$_GET["username"]];}function
set_session($v,$X){$_SESSION[$v][DRIVER][SERVER][$_GET["username"]]=$X;}function
auth_url($Lm,$N,$Dm,$g=null){$um=remove_from_uri(implode("|",array_keys(SqlDriver::$drivers))."|username|ext|".($g!==null?"db|":"").($Lm=='mssql'||$Lm=='pgsql'?"":"ns|").session_name());preg_match('~([^?]*)\??(.*)~',$um,$_);return"$_[1]?".(sid()?SID."&":"").($_GET["ext"]?"ext=".url_escape($_GET["ext"])."&":"").($Lm!="server"||$N!=""?url_escape($Lm)."=".url_escape($N)."&":"")."username=".url_escape($Dm).($g!=""?"&db=".url_escape($g):"").($_[2]?"&$_[2]":"");}function
is_ajax(){return($_SERVER["HTTP_X_REQUESTED_WITH"]=="XMLHttpRequest");}function
redirect($z,$Bg=null,$Q=303){if($Bg!==null){restart_session();$_SESSION["messages"][preg_replace('~^[^?]*~','',($z!==null?$z:$_SERVER["REQUEST_URI"]))][]=$Bg;}if($z!==null){if($z=="")$z=".";header("Location: $z",true,$Q);exit;}}function
query_redirect($G,$z,$Bg,$oj=true,$od=true,$zd=false,$Gl=""){if($od){$P=microtime(true);$zd=!connection()->query($G);$Gl=format_time($P);}$Hk=($G?adminer()->messageQuery($G,$Gl,$zd):"");if($zd){adminer()->error
.=adminer()->error().$Hk.script("messagesPrint();")."<br>";return
false;}if($oj)redirect($z,$Bg.$Hk);return
true;}class
Queries{static$queries=[];static$start=0;}function
remember_query($G){if(!Queries::$start)Queries::$start=microtime(true);Queries::$queries[]=(driver()->delimiter!=';'?$G:(preg_match('~;$~',$G)?"DELIMITER ;;\n$G;\nDELIMITER ":$G).";");}function
queries($G){remember_query($G);return
connection()->query($G);}function
apply_queries($G,array$U,$id='Adminer\table'){foreach($U
as$S){if(!queries("$G ".$id($S)))return
false;}return
true;}function
queries_redirect($z,$Bg,$oj){$dj=implode("\n",Queries::$queries);$Gl=format_time(Queries::$start);return
query_redirect($dj,$z,$Bg,$oj,false,!$oj,$Gl);}function
format_time($P){return
lang(2,max(0,microtime(true)-$P));}function
relative_uri($um=''){return
preg_replace_callback('~^[^?]*~',function($_){return
str_replace(":","%3A",$_[0]);},preg_replace('~^[^?]*/([^?]*)~','\1',($um?:$_SERVER["REQUEST_URI"])));}function
remove_from_uri($hi=""){return
substr(preg_replace("~(?<=[?&])($hi".(SID?"":"|".session_name()).")=[^&]*&~",'',relative_uri()."&"),0,-1);}function
get_files($A,$gc=false){$Gd=$_FILES[$A];if(!$Gd)return
null;foreach($Gd
as$v=>$X)$Gd[$v]=(array)$X;$I=[];foreach($Gd["error"]as$v=>$i){if($i)return$i;$l=$Gd["name"][$v];$Ol=$Gd["tmp_name"][$v];$Gb=file_get_contents($gc&&preg_match('~\.gz$~',$l)?"compress.zlib://$Ol":$Ol);if($gc){$P=substr($Gb,0,3);if(function_exists("iconv")&&preg_match("~^\xFE\xFF|^\xFF\xFE~",$P))$Gb=iconv("utf-16","utf-8",$Gb);elseif($P=="\xEF\xBB\xBF")$Gb=substr($Gb,3);}$I[]=[$l,$Gb];}return$I;}function
get_file($v,$gc=false,$oc=""){$Jd=get_files($v,$gc);if(!is_array($Jd))return$Jd;$I='';foreach($Jd
as$Gd){$Gb=$Gd[1];$I
.=$Gb;if($oc)$I
.=(preg_match("($oc\\s*\$)",$Gb)?"":$oc)."\n\n";}return$I;}function
upload_error($i){$ug=($i==UPLOAD_ERR_INI_SIZE?ini_get("upload_max_filesize"):0);return($i?lang(3).($ug?" ".lang(4,$ug):""):lang(5));}function
is_utf8($X){return(preg_match('~~u',$X)&&!preg_match('~[\0-\x8\xB\xC\xE-\x1F]~',$X));}function
utf8_length($X){return
strlen(preg_replace('~[\x80-\xBF]~','',$X));}function
format_number($X){preg_match('~^#+([^#0]+)(?:(#+)\1)?(#*0)$~u',lang(6),$_);$zk=strlen($_[3]);$I=number_format($X,0,".","");$I=preg_replace('~\B(?=(\d{'.(strlen($_[2])?:$zk).'})*\d{'.$zk.'}$)~',$_[1],$I);return
strtr($I,preg_split('~~u',lang(7),-1,PREG_SPLIT_NO_EMPTY));}function
format_status(array$T,$v){$X=idx($T,$v,'?');if(!is_numeric($X))return
h($X);if($X<0)return'?';$ya=($v=="Rows"&&(JUSH=="sqlite"||$T["Engine"]==(JUSH=="pgsql"?"table":"InnoDB")));$X=in_array($v,["Data_length","Index_length","Data_free"])?adminer()->formatSizeValue($X):format_number($X);return($ya?"~ ":"").$X;}function
friendly_url($X){return
preg_replace('~\W~i','-',$X);}function
table_status1($S,$_d=false){$I=table_status($S,$_d);return($I?reset($I):["Name"=>$S]);}function
column_foreign_keys($S){$I=[];foreach(adminer()->foreignKeys($S)as$m){foreach($m["source"]as$X)$I[$X][]=$m;}return$I;}function
fields_from_edit(){$I=[];foreach((array)$_POST["field_keys"]as$v=>$X){if($X!=""){$X=bracket_escape($X);$_POST["function"][$X]=$_POST["field_funs"][$v];$_POST["fields"][$X]=$_POST["field_vals"][$v];}}foreach((array)$_POST["fields"]as$v=>$X){$A=bracket_escape($v,true);$I[$A]=["field"=>$A,"full_type"=>"","type"=>"","privileges"=>["insert"=>1,"update"=>1,"where"=>1,"order"=>1],"null"=>true,"auto_increment"=>($A==driver()->primary),];}return$I;}function
dump_headers($Ne,$Ug=false){$I=adminer()->dumpHeaders($Ne,$Ug);$di=$_POST["output"];if($di!="text"||$I=="tar"){$Ab=($di!="text"&&$di!="file"&&preg_match('~^[0-9a-z]+$~',$di)?".$di":"");header("Content-Disposition: attachment; filename=".adminer()->dumpFilename($Ne).".$I$Ab");}session_write_close();if(!ob_get_level())ob_start(null,4096);ob_flush();flush();return$I;}function
dump_csv(array$J){$cm=$_POST["format"]=="tsv";foreach($J
as$v=>$X){if(preg_match('~["\n]|^0[^.]|\.\d*0$|'.($cm?'\t':'[,;]|^$').'~',$X))$J[$v]='"'.str_replace('"','""',$X).'"';}echo
implode(($_POST["format"]=="csv"?",":($cm?"\t":";")),$J)."\r\n";}function
parse_csv($Ub,$kk){$I=[];preg_match_all('~(?>"[^"]*"|[^"\r\n]+)+~',$Ub,$kg);foreach($kg[0]as$J){preg_match_all("~((?>\"[^\"]*\")+|[^$kk]*)$kk~",$J.$kk,$lg);$I[]=$lg[1];}return$I;}function
csv_value($X){return(preg_match('~^".*"$~s',$X)?idf_unescape($X):$X);}function
apply_sql_function($o,$c){return($o?($o=="unixepoch"?"DATETIME($c, '$o')":($o=="count distinct"?"COUNT(DISTINCT ":strtoupper("$o("))."$c)"):$c);}function
get_temp_dir(){return
ini_get("upload_tmp_dir")?:sys_get_temp_dir();}function
file_open_lock($l){if(is_link($l))return;$n=@fopen($l,"c+");if(!$n)return;@chmod($l,0660);if(!flock($n,LOCK_EX)){fclose($n);return;}return$n;}function
file_write_unlock($n,$Yb){rewind($n);fwrite($n,$Yb);ftruncate($n,strlen($Yb));file_unlock($n);}function
file_unlock($n){flock($n,LOCK_UN);fclose($n);}function
first(array$Aa){return
reset($Aa);}function
password_file($Ob){$l=get_temp_dir()."/adminer.key";if(!$Ob&&!file_exists($l))return'';$n=file_open_lock($l);if(!$n)return'';$I=stream_get_contents($n);if(!$I){$I=rand_string();file_write_unlock($n,$I);}else
file_unlock($n);return$I;}function
rand_string(){return(function_exists('random_bytes')?bin2hex(random_bytes(16)):md5(uniqid(strval(mt_rand()),true)));}function
select_value($X,$y,array$j,$El,array$_i=[]){if(is_array($X)){$I="";if(array_filter($X,'is_array')==array_values($X)){$Df=[];foreach($X
as$W)$Df+=array_fill_keys(array_keys($W),null);foreach(array_keys($Df)as$Bf)$I
.="<th>".h($Bf);foreach($X
as$W){$I
.="<tr>";foreach(array_merge($Df,$W)as$Fm)$I
.="<td>".select_value($Fm,$y,$j,$El,$_i);}}else{foreach($X
as$Bf=>$W)$I
.="<tr>".($X!=array_values($X)?"<th>".h($Bf):"")."<td>".select_value($W,$y,$j,$El,$_i);}return"<table>$I</table>";}if(!$y)$y=adminer()->selectLink($X,$j);if($y===null){if(is_mail($X))$y="mailto:$X";if(is_url($X))$y=$X;}$X=driver()->value($X,$j);$I=adminer()->editVal($X,$j);if($I!==null){if(!is_utf8($I))$I="\0";elseif($El!=""&&is_shortable($j))$I=shorten_utf8($I,max(0,+$El),"",$_i);else$I=highlight_matches($I,$_i);}return
adminer()->selectVal($I,$y,$j,$X);}function
is_blob(array$j){return
preg_match('~blob|bytea|raw|file'.(JUSH=="mssql"?'|binary|image':'').'~',$j["type"])&&!in_array($j["type"],idx(driver()->structuredTypes(),lang(0),[]));}function
is_identity_always(array$j){return$j["auto_increment"]&&(JUSH=="mssql"||$j["default"]=="GENERATED ALWAYS AS IDENTITY");}function
is_mail($Tc){$Da='[-a-z0-9!#$%&\'*+/=?^_`{|}~]';$Fc='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';$zi="$Da+(\\.$Da+)*@($Fc?\\.)+$Fc";return
is_string($Tc)&&preg_match("(^$zi(,\\s*$zi)*\$)i",$Tc);}function
is_url($R){$Fc='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';return
preg_match("~^((https?):)?//($Fc?\\.)+$Fc(:\\d+)?(/\\S*)?(\\?\\S*)?(#\\S*)?\$~iD",$R);}function
is_ipv6($ka){$p='[\da-f]{1,4}';$qf='\d{1,3}(\.\d{1,3}){3}';return
preg_match("~^(($p:){7}$p|($p:){6}$qf|(($p:)*$p)?::(($p:)*($p|$qf))?)$~iD",$ka);}function
is_shortable(array$j){return!preg_match('~'.number_type().'|date|time|year~',$j["type"]);}function
url_host($Ie){return(strpos($Ie,":")!==false?"[$Ie]":$Ie);}function
server_parts(array$ti){return["scheme"=>(string)$ti["scheme"],"host"=>(string)$ti["host"],"port"=>(string)$ti["port"],"socket"=>(string)$ti["socket"],"path"=>(string)$ti["path"],];}function
parse_server($N){if($N=="")return
server_parts([]);if($N[0]==":"&&!is_ipv6($N)){$Bj=substr($N,1);if(preg_match('~^\d+$~D',$Bj))return
server_parts(["port"=>$Bj]);return(preg_match('~^/[-\w.:/]*$~D',$Bj)?server_parts(["socket"=>$Bj]):null);}$Wj="";if(preg_match('~^([-+.\w]+)://~',$N,$_)){$Wj=strtolower($_[1]);$N=substr($N,strlen($_[0]));}if(preg_match('~^\[(.+)](:(\d+))?(/[-\w./]*)?$~D',$N,$_))return(is_ipv6($_[1])?server_parts(["scheme"=>$Wj,"host"=>$_[1],"port"=>$_[3],"path"=>$_[4]]):null);if(is_ipv6($N))return
server_parts(["scheme"=>$Wj,"host"=>$N]);if(preg_match('~^(/[-\w./]*)(:(\d+))?$~D',$N,$_))return
server_parts(["scheme"=>$Wj,"host"=>$_[1],"port"=>$_[3]]);return(preg_match('~^([-\w.]*)(:(\d+))?(/[-\w./]*)?$~D',$N,$_)?server_parts(["scheme"=>$Wj,"host"=>$_[1],"port"=>$_[3],"path"=>$_[4]]):null);}function
count_rows($S,array$Z,$sf,array$p){$G=" FROM ".table($S).($Z?" WHERE ".implode(" AND ",$Z):"");return($sf&&(JUSH=="sql"||count($p)==1)?"SELECT COUNT(DISTINCT ".implode(", ",$p).")$G":"SELECT COUNT(*)".($sf?" FROM (SELECT 1$G GROUP BY ".implode(", ",$p).") x":$G));}function
slow_query($G){$_k=driver()->slowQuery($G,adminer()->queryTimeout());ob_flush();flush();return@get_key_vals(($_k?:$G),null,false);}function
get_token(){$lj=rand_string();return
bin2hex($lj^"$_SESSION[token]").":$lj";}function
verify_token(){list($Pl,$lj)=explode(":",$_POST["token"]);$bk=$_SESSION["token"];return
is_string($bk)&&strlen($lj)==strlen($bk)&&bin2hex($lj^$bk)===$Pl&&in_array($_SERVER["HTTP_SEC_FETCH_SITE"],["","same-origin"]);}function
compress_alphabet(){return
strtr(implode(range('"','~')),"'\\","!\n");}function
decompress_string($R,$uc=""){$ua=array_flip(str_split(compress_alphabet()));$w=strlen($R);$Hm=($w?13*($w-1)/2-$ua[$R[0]]:0);$Ra="";$Bj=0;$Cj=0;for($q=1;$q<$w;$q+=2){$Bj=($Bj<<13)+$ua[$R[$q]]*93+$ua[$R[$q+1]];$Cj+=13;while($Cj>=8&&$Hm>=8){$Cj-=8;$Hm-=8;$Ra
.=chr($Bj>>$Cj);$Bj&=(1<<$Cj)-1;}}if($Ra=="")return"";if($uc!=""&&function_exists('inflate_init'))return
inflate_add(inflate_init(ZLIB_ENCODING_RAW,['dictionary'=>$uc]),$Ra,ZLIB_FINISH);return($uc==""&&function_exists('gzinflate')?gzinflate($Ra):inflate($Ra,$uc));}function
inflate($Ra,$uc=""){$Vf=[3,4,5,6,7,8,9,10,11,13,15,17,19,23,27,31,35,43,51,59,67,83,99,115,131,163,195,227,258];$Wf=[0,0,0,0,0,0,0,0,1,1,1,1,2,2,2,2,3,3,3,3,4,4,4,4,5,5,5,5,0];$yc=[1,2,3,4,5,7,9,13,17,25,33,49,65,97,129,193,257,385,513,769,1025,1537,2049,3073,4097,6145,8193,12289,16385,24577];$_c=[0,0,0,0,1,1,2,2,3,3,4,4,5,5,6,6,7,7,8,8,9,9,10,10,11,11,12,12,13,13];$I=$uc;$F=0;do{$Ld=inflate_bits($Ra,$F,1);$V=inflate_bits($Ra,$F,2);if(!$V){$F=($F+7)&~7;$w=inflate_bits($Ra,$F,16);$F+=16;$I
.=substr($Ra,$F>>3,$w);$F+=$w<<3;}else{if($V==1){$eg=array_merge(array_fill(0,144,8),array_fill(0,112,9),array_fill(0,24,7),array_fill(0,8,8));$Ac=array_fill(0,30,5);}else{$dg=inflate_bits($Ra,$F,5)+257;$zc=inflate_bits($Ra,$F,5)+1;$C=[16,17,18,0,8,7,9,6,10,5,11,4,12,3,13,2,14,1,15];$Ig=array_fill(0,19,0);$Hg=inflate_bits($Ra,$F,4)+4;for($q=0;$q<$Hg;$q++)$Ig[$C[$q]]=inflate_bits($Ra,$F,3);$Jg=inflate_table($Ig);$Xf=[];while(count($Xf)<$dg+$zc){$fl=inflate_symbol($Ra,$F,$Jg);if($fl==16)$Xf=array_merge($Xf,array_fill(0,inflate_bits($Ra,$F,2)+3,end($Xf)));elseif($fl==17)$Xf=array_merge($Xf,array_fill(0,inflate_bits($Ra,$F,3)+3,0));elseif($fl==18)$Xf=array_merge($Xf,array_fill(0,inflate_bits($Ra,$F,7)+11,0));else$Xf[]=$fl;}$eg=array_slice($Xf,0,$dg);$Ac=array_slice($Xf,$dg);}$fg=inflate_table($eg);$Cc=inflate_table($Ac);while(($fl=inflate_symbol($Ra,$F,$fg))!=256){if($fl<256)$I
.=chr($fl);else{$w=$Vf[$fl-257]+inflate_bits($Ra,$F,$Wf[$fl-257]);$Bc=inflate_symbol($Ra,$F,$Cc);$yh=strlen($I)-$yc[$Bc]-inflate_bits($Ra,$F,$_c[$Bc]);for($q=0;$q<$w;$q++)$I
.=$I[$yh+$q];}}}}while(!$Ld);return($uc==""?$I:substr($I,strlen($uc)));}function
inflate_bits($Ra,&$F,$Nb){$I=0;for($q=0;$q<$Nb;$q++){$I+=((ord($Ra[$F>>3])>>($F&7))&1)<<$q;$F++;}return$I;}function
inflate_table(array$Xf){$S=[];$qb=0;for($Sa=1;$Sa<=max($Xf);$Sa++){foreach($Xf
as$fl=>$w){if($w==$Sa){$S[$Sa][$qb]=$fl;$qb++;}}$qb<<=1;}return$S;}function
inflate_symbol($Ra,&$F,array$S){$qb=0;$Sa=0;do{$qb=($qb<<1)+inflate_bits($Ra,$F,1);$Sa++;}while(!isset($S[$Sa][$qb]));return$S[$Sa][$qb];}function
script($Ek,$Sl="\n"){return"<script".nonce().">$Ek</script>$Sl";}function
script_src($vm,$kc=false){return"<script src='".h($vm)."'".nonce().($kc?" defer":"")."></script>\n";}function
nonce(){return' nonce="'.get_nonce().'"';}function
on($jd,$qe,$za=null){$_a=[];foreach(array_slice(func_get_args(),2)as$X)$_a[]=json_encode($X,JSON_UNESCAPED_UNICODE);return" data-on$jd='".str_replace(['&','<',"'"],['&amp;','&lt;','&#039;'],"$qe(".implode(", ",$_a).")")."'";}function
input_hidden($A,$Y=""){return"<input type='hidden' name='".h($A)."' value='".h($Y)."'>\n";}function
input_token(){return
input_hidden("token",get_token());}function
target_blank(){return' target="_blank" rel="noreferrer noopener"';}function
h($R){return
str_replace(['&','<','"',"'","\0"],['&amp;','&lt;','&quot;','&#039;','&#0;'],$R);}function
nl_br($R){return
str_replace("\n","<br>",$R);}function
checkbox($A,$Y,$jb,$Ff="",$b="",$pb="",$Kf=""){$I="<input type='checkbox' name='".h($A)."' value='".h($Y)."'".($jb?" checked":"").($Ff==""&&$pb?" class='$pb'":"").($Kf?" aria-labelledby='$Kf'":"").$b.">";return($Ff!=""?"<label".($pb?" class='$pb'":"").">$I".h($Ff)."</label>":$I);}function
optionlist($B,$hk=null,$zm=false){$I="";foreach($B
as$Bf=>$W){$Ph=[$Bf=>$W];if(is_array($W)){$I
.='<optgroup label="'.h($Bf).'">';$Ph=$W;}foreach($Ph
as$v=>$X)$I
.='<option'.($zm||is_string($v)?' value="'.h($v).'"':'').($hk!==null&&($zm||is_string($v)?(string)$v:$X)===$hk?' selected':'').'>'.h($X);if(is_array($W))$I
.='</optgroup>';}return$I;}function
group_system(array$dh,$Vj=false){$I=[];$gl=[];foreach($dh
as$A){if($Vj?driver()->isSystem(DB,$A):driver()->isSystem($A))$gl[]=$A;else$I[]=$A;}if($gl)$I[lang(8,'')]=$gl;return$I;}function
html_select($A,array$B,$Y="",$b="",$Kf=""){static$Ff=0;$If="";if(!$Kf&&substr($B[""],0,1)=="("){$Ff++;$Kf="label-$Ff";$If="<option value='' id='$Kf'>".h($B[""]);unset($B[""]);}return"<select name='".h($A)."'".($Kf?" aria-labelledby='$Kf'":"")."$b>".$If.optionlist($B,$Y)."</select>";}function
html_radios($A,array$B,$Y="",$kk=""){$I="";foreach($B
as$v=>$X)$I
.="<label><input type='radio' name='".h($A)."' value='".h($v)."'".($v==$Y?" checked":"").">".h($X)."</label>$kk";return$I;}function
confirm($Bg=""){return
on('click','confirmClick',$Bg?:lang(9));}function
print_fieldset($r,$Uf,$Pm=false){echo"<fieldset><legend id='legend-$r'>","<a href='#fieldset-$r' class='toggle'>$Uf</a>","</legend>","<div id='fieldset-$r'".($Pm?"":" class='hidden'").">\n";}function
bold($Ta,$pb=""){return($Ta?" class='active $pb'":($pb?" class='$pb'":""));}function
js_escape($R){return
str_replace("<","\\x3C",addcslashes($R,"\r\n'\\"));}function
js_escape_re($R){return
addcslashes(preg_quote($R,"/"),"\r\n");}function
pagination_href($D){return
remove_from_uri("page|next").($D?"&page=$D".($_GET["next"]!=""?"&next=".url_escape($_GET["next"]):""):"");}function
pagination($D,$Vb){return" ".($D==$Vb?($D?"<b>".($D+1)."</b>":$D+1):'<a href="'.h(pagination_href($D)).'">'.($D+1)."</a>");}function
hidden_fields(array$Yi,array$Re=[],$Pi=''){$I=false;foreach($Yi
as$v=>$X){if(!in_array($v,$Re)){if(is_array($X))hidden_fields($X,[],$v);else{$I=true;echo
input_hidden(($Pi?$Pi."[$v]":$v),$X);}}}return$I;}function
hidden_fields_get(){echo(sid()?input_hidden(session_name(),session_id()):''),($_GET["ext"]?input_hidden("ext",$_GET["ext"]):""),(isset($_GET[DRIVER])?input_hidden(DRIVER,SERVER):""),input_hidden("username",$_GET["username"]);}function
on_upload_progress(&$tm){$tm=(ini_bool("session.upload_progress.enabled")&&ini_get("session.upload_progress.name")?rand_string():"");return($tm?on('submit','uploadProgress',ME."upload=$tm",SESSION_NAME."=$tm"):"");}function
file_input($b,$Bj=""){$og="max_file_uploads";$pg=ini_get($og);$ug="upload_max_filesize";$vg=ini_bytes($ug);$Li=ini_bytes("post_max_size");if($Li&&$Li<$vg){$ug="post_max_size";$vg=$Li;}$wg=ini_get($ug);return(ini_bool("file_uploads")?"<input type='file'$b".on('change','fileChange',(int)$pg,lang(10,"$og = $pg"),$vg,lang(10,"$ug = $wg")).">$Bj":lang(11));}function
enum_input($V,$b,array$j,$Y,$Wc=""){preg_match_all("~".driver()->enumLength."~",$j["length"],$kg);$Pi=($j["type"]=="enum"?"val-":"");$jb=(is_array($Y)?in_array("null",$Y):$Y===null);$I=($j["null"]&&$Pi?"<label><input type='$V'$b value='null'".($jb?" checked":"")."><i>$Wc</i></label>":"");foreach($kg[0]as$X){$X=stripcslashes(idf_unescape($X));$jb=(is_array($Y)?in_array($Pi.$X,$Y):$Y===$X);$I
.=" <label><input type='$V'$b value='".h($Pi.$X)."'".($jb?' checked':'').'>'.h(adminer()->editVal($X,$j)).'</label>';}return$I;}function
input(array$j,$Y,$o,$Ia=false,$qm=false,$Kf=""){$A=h(bracket_escape($j["field"]));echo"<td class='function'>";$dd=driver()->enumLength($j);if($dd){$j["type"]="enum";$j["length"]=$dd;}$B=($j["type"]=="enum"||$j["type"]=="set");if(is_array($Y)&&!$o&&!$B)$o="json";$zf=($o=="json"||preg_match('~^jsonb?$~',$j["full_type"]));if($zf&&$Y!=''&&(JUSH!="pgsql"||$j["type"]!="json")&&(is_array($Y)||!$_POST["save"])){$Nd=JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE;$Y=(is_array($Y)?json_encode($Y,$Nd):json_encode_exact(json_decode_exact($Y),$Nd));}$Aj=($qm&&is_identity_always($j));if($Aj&&!$_POST["save"])$o=null;$de=(isset($_GET["select"])||$Aj?["orig"=>lang(12)]:[])+adminer()->editFunctions($j);$b=" name='fields[$A]".($B?"[]":"")."'".($Ia?" autofocus":"");$Jf=($Kf?" aria-labelledby='$Kf'":"");if(!$B)$b
.=$Jf;echo
driver()->unconvertFunction($j)." ";$S=$_GET["edit"]?:$_GET["select"];if($j["type"]=="enum")echo
h($de[""])."<td>".adminer()->editInput($S,$j,$b,$Y);else{$se=(in_array($o,$de)||isset($de[$o]));$Md=0;foreach($de
as$v=>$X){if($v===""||!$X)break;$Md++;}echo(count($de)>1?"<select name='function[$A]'$Jf".on('change','functionChange').on_help_value('^SQL$').">".optionlist($de,$o===null||$se?$o:"")."</select>":h(reset($de)))."<td".($Md&&count($de)>1?on('input','skipOriginal',$Md):"").">";$gf=adminer()->editInput($S,$j,$b,$Y);if($gf!="")echo$gf;elseif(preg_match('~bool~',$j["type"]))echo"<input type='hidden'$b value='0'>"."<input type='checkbox'".(preg_match('~^(1|t|true|y|yes|on)$~i',$Y)?" checked":"")."$b value='1'>";elseif($j["type"]=="set")echo
enum_input("checkbox",$b,$j,(is_string($Y)?explode(",",$Y):$Y));elseif(is_blob($j)&&ini_bool("file_uploads"))echo"<input type='file' name='fields-$A'$Jf>";elseif($zf)echo"<textarea$b cols='50' rows='12' class='jush-json'>\n".h($Y).'</textarea>';elseif(($Cl=preg_match('~text|lob|memo~i',$j["type"]))||preg_match("~\n~",$Y)){if($Cl&&JUSH!="sqlite")$b
.=" cols='50' rows='12'";else{$K=min(12,substr_count($Y,"\n")+1);$b
.=" cols='30' rows='$K'";}echo"<textarea$b>\n".h($Y).'</textarea>';}else{$gm=driver()->types();$em=$gm[$j["type"]];$Aa=preg_match('~\[]~',$j["full_type"]);if($Aa)$xg=0;elseif(preg_match('~date|time|year~',$j["type"])){$Oi=($j["length"]==""&&JUSH=="pgsql"?6:$j["length"]);$Xd=(preg_match('~time~',$j["type"])&&preg_match('~^[1-9]\d*$~',$Oi)?$Oi+1:0);$xg=($em?$em+$Xd:0);}elseif(!preg_match('~int|vector~',$j["type"])&&preg_match('~^(\d+)(,(\d+))?$~',$j["length"],$_))$xg=(preg_match("~binary~",$j["type"])?2:1)*$_[1]+($_[3]?1:0)+($_[2]&&!$j["unsigned"]?1:0);else$xg=($em?$em+($j["unsigned"]?0:1):0);echo"<input".((!$se||$o==="")&&preg_match('~^'.int_type().'$~',$j["type"])&&!$Aa?" type='number'":"")." value='".h($Y)."'".($xg?" data-maxlength='$xg'":"").(preg_match('~char|binary~',$j["type"])&&$xg>20?" size='".($xg>99?60:40)."'":"")."$b>";}echo
adminer()->editHint($S,$j,$Y),(count($de)>1?script("fire(qs('select', qsl('td').previousSibling), 'change');",""):"");}}function
process_input(array$j){$s=bracket_escape($j["field"]);$o=idx($_POST["function"],$s);if($o=="orig")return(preg_match('~^CURRENT_TIMESTAMP~i',$j["on_update"])?idf_escape($j["field"]):false);if($o=="NULL")return"NULL";if(is_blob($j)&&ini_bool("file_uploads")){$Gd=get_file("fields-$s");if(!is_string($Gd))return
false;return(JUSH=="sql"?"_binary".q($Gd):driver()->quoteBinary($Gd));}$Y=idx($_POST["fields"],$s);if($Y===null){if(!isset($_FILES["fields"]["name"][$s]))return
false;$Y="";}if($j["type"]=="enum"||driver()->enumLength($j)){$Y=idx($Y,0);if($Y=="orig"||!$Y)return
false;if($Y=="null")return"NULL";$Y=substr($Y,4);}if($j["auto_increment"]&&$Y=="")return
null;if($j["type"]=="set")$Y=implode(",",(array)$Y);if($o=="json"){$Y=json_decode($Y);if(!is_array($Y)&&!is_object($Y))return
false;return$Y;}return
adminer()->processInput($j,$Y,$o);}function
jump_input(){$Lf=['select'=>lang(13),'insert'=>lang(14),'search'=>(support("table")?lang(15):''),'schema'=>lang(16),'database'=>lang(17),];$I="<span id='jump'><input type='search' form='jump-form' name='filter' value='".h($_GET["filter"])."'"." placeholder='".lang(18)."' aria-label='".lang(18)."' autocomplete='off' autocapitalize='off'"." role='combobox' aria-expanded='false' aria-autocomplete='list' aria-controls='jump-list'".on('input','jumpInput').on('keydown','jumpKeydown');foreach($Lf
as$v=>$X)$I
.=($X!=""?" data-$v='".h($X)."'":"");return"$I><input type='submit' form='jump-form' value='".lang(18)."' class='hidden'></span> ";}function
search_tables($G,$Gh=""){$_GET["where"]=[["op"=>$Gh,"val"=>$G]];$jk="<ul>\n";foreach(table_status('',true)as$S=>$T){$A=adminer()->tableName($T);if(isset($T["Engine"])&&$A!=""&&(!$_POST["tables"]||in_array($S,$_POST["tables"]))){$H=connection()->query("SELECT".limit("1 FROM ".table($S)," WHERE ".implode(" AND ",adminer()->selectSearchProcess(fields($S),[],$T)),1));if(!$H||$H->fetch_row()){$Ui="<a href='".h(ME."select=".url_escape($S)."&where[0][op]=".url_escape($_GET["where"][0]["op"])."&where[0][val]=".url_escape($_GET["where"][0]["val"]))."'>$A</a>";echo"$jk<li>".($H?$Ui:"<p class='error'>$Ui: ".adminer()->error())."\n";$jk="";}}}echo($jk?"<p class='message'>".lang(19):"</ul>")."\n";}function
on_help($Cl,$yk=0){return
on('mouseover','helpMouseover',$Cl,$yk).on('mouseout','helpMouseout');}function
on_help_value($vj="",$_j=""){return
on('mouseover','helpValueMouseover',$vj,$_j).on('mouseout','helpMouseout');}function
edit_form($S,array$k,$J,$qm,$i='',$G='',$Gl=''){$ml=adminer()->tableName(table_status1($S,true));page_header(($qm?lang(20):lang(21)),$i,["select"=>[$S,$ml]],$ml);adminer()->editRowPrint($S,$k,$J,$qm,$G,$Gl);if($J===false){echo"<p class='error'>".lang(22)."\n";return;}echo"<form method='post' enctype='multipart/form-data' id='form'>\n";$Rc=false;$Vm=($qm&&!isset($_GET["select"])?where_columns($k):[]);$Jb=(count($Vm)!=count($k));if(!$Jb)$Vm=[];if(!$k)echo"<p class='error'>".lang(23)."\n";else{echo"<table class='layout nowrap'".on('keydown','editingKeydown').">\n";$Ia=!$_POST;$q=0;foreach($k
as$A=>$j){$Ff="label-field-".($q++);echo"<tr".($Vm[$A]?on('change','whereChange'):"")."><th id='$Ff'>".adminer()->fieldName($j);$h=idx($_GET["set"],bracket_escape($A));if($h===null){$h=$j["default"];if($j["type"]=="bit"&&preg_match("~^b'([01]*)'\$~",$h,$xj))$h=$xj[1];if(JUSH=="sql"&&preg_match('~binary~',$j["type"]))$h=bin2hex($h);}$Y=($J!==null?($j["type"]=="set"&&is_array($J[$A])?implode(",",$J[$A]):(is_bool($J[$A])?+$J[$A]:$J[$A])):(!$qm&&$j["auto_increment"]?"":(isset($_GET["select"])?false:$h)));if(!$_POST["save"]&&is_string($Y))$Y=adminer()->editVal($Y,$j);if(($qm&&!isset($j["privileges"]["update"]))||$j["generated"])echo"<td class='function'><td>".($J===null&&$j["generated"]&&is_string($Y)?"<code class='sql jush-".JUSH."'>".h($Y)."</code>":select_value($Y,'',$j,null));else{$Rc=true;$o=($_POST["save"]?idx($_POST["function"],bracket_escape($A),""):($qm&&preg_match('~^CURRENT_TIMESTAMP~i',$j["on_update"])?"now":($Y===false?null:($Y!==null?'':'NULL'))));if(!$_POST&&!$qm&&$Y==$j["default"]&&($j["default_sql"]||preg_match('~^[\w.]+\(~',$Y)))$o="SQL";if(preg_match("~time~",$j["type"])&&preg_match('~^CURRENT_TIMESTAMP~i',$Y)){$Y="";$o=(in_array("now",adminer()->editFunctions($j))?"now":"current_timestamp");}if(preg_match("~date~",$j["type"])&&preg_match('~^CURRENT_DATE~i',$Y)){$Y="";$o=(in_array("now",adminer()->editFunctions($j))?"now":"current_date");}if($j["type"]=="uuid"&&$Y=="uuid()"){$Y="";$o="uuid";}if($Ia!==false)$Ia=($j["auto_increment"]||$o=="now"||$o=="uuid"?null:true);input($j,$Y,$o,$Ia,$qm,$Ff);if($Ia)$Ia=false;}}if(driver()->primary!=""&&!fields($S))echo"<tr>"."<th><input name='field_keys[]'".on('input','fieldChange').">"."<td class='function'>".html_select("field_funs[]",adminer()->editFunctions(["null"=>isset($_GET["select"])]))."<td><input name='field_vals[]'>";echo"</table>\n";}echo"<p>\n";if($Rc){echo"<input type='submit' value='".lang(24)."'>\n";if(!isset($_GET["select"])&&$Jb){$vc=($Vm&&($i!=""||adminer()->error!="")?" disabled":"");echo"<input type='submit' name='insert' value='".($qm?lang(25):lang(26))."' title='Ctrl+Shift+Enter'$vc".($qm?on('click','ajaxForm',lang(27)):"").">\n";}}echo($qm?"<input type='submit' name='delete' value='".lang(28)."'".confirm().">\n":"");if(isset($_GET["select"]))hidden_fields(["check"=>(array)$_POST["check"],"clone"=>$_POST["clone"],"all"=>$_POST["all"]]);echo
input_hidden("referer",(isset($_POST["referer"])?$_POST["referer"]:$_SERVER["HTTP_REFERER"])),input_hidden("save",1),input_token(),"</form>\n";}function
repeat_pattern($zi,$w){return
str_repeat("$zi{0,65535}",$w/65535)."$zi{0,".($w%65535)."}";}function
shorten_utf8($R,$w=80,$al="",array$_i=[]){if(!preg_match("(^(".repeat_pattern("[\t\r\n -\x{10FFFF}]",$w).")($)?)u",$R,$_))preg_match("(^(".repeat_pattern("[\t\r\n -~]",$w).")($)?)",$R,$_);$w=strlen(isset($_[2])?$_[1]:preg_replace('~\n[^\n]*\z~',"\n",$_[1]));return
highlight_matches($R,$_i,$w).$al.(isset($_[2])?"":"<i>…</i>");}function
highlight_matches($R,array$_i,$w=null){if($w===null)$w=strlen($R);$I="";$F=0;if($_i&&@preg_match_all("((?|".implode("|",$_i)."))su",$R,$kg,PREG_OFFSET_CAPTURE)){foreach($kg[0]as$_){list($Cl,$P)=$_;if($Cl!=""&&$P<$w){$Yc=min($P+strlen($Cl),$w);$I
.=h(substr($R,$F,$P-$F))."<mark>".h(substr($R,$P,$Yc-$P))."</mark>";$F=$Yc;}}}return$I.h(substr($R,$F,$w-$F));}function
icon($Le,$A,$Ke,$Jl,$b=""){return"<button ".($A?"type='submit' name='$A'":"draggable='true' tabindex='-1'")." title='".h($Jl)."' class='icon icon-$Le".($A?"":" jsonly")."'$b><span>$Ke</span></button>";}function
copy_icon(){$Mb=lang(29);return"<a href='' class='jsonly icon-copy' title='$Mb'><span>$Mb</span></a>";}if(isset($_GET["file"])){if($_SERVER["HTTP_IF_MODIFIED_SINCE"]){header("HTTP/1.1 304 Not Modified");exit;}header("Expires: ".gmdate("D, d M Y H:i:s",time()+365*24*60*60)." GMT");header("Last-Modified: ".gmdate("D, d M Y H:i:s")." GMT");header("Cache-Control: immutable");ini_set("zlib.output_compression",'1');if($_GET["file"]=="default.css"){header("Content-Type: text/css; charset=utf-8");echo
decompress_string(')c,GViDp5/g%ep~AEOy$i:}]J]**rSogx(XrKKR@%:>!T"d:"RBCp5$7~ydI8dK/(w=5Q9eZ>v=cyi?,E<bn?JUn[VW9Q)ljh#JbanVQaGce
%W0rW!T%9S.2b0rVLW_:Swm8Q4kBHdMZ]%;}cz2zlGp*"V&Vg$KSV=loS)WTa*y/)A993@0`.jTvvoJC>^U+;6cPFd`5?"U~);ldC$*f_]t0I?lxT$Y[Gq!2Z9)`wR^sq
_mlz*Y*@`1#n:|Cxp])~-99)WKVe&ON7YNmF_3VbcpwR)bFw2
Ogo>NHoY5dN)
{"Gp*]t;>K>0L(n%^aAfN$/Kk]oJvVrv4j%g=L`Ak1ZJ4[f$XUREe>>hFOe3>ce%Q_>#mR3&sh:(bPpGS[zsk;."J;eBnc}J$fT.u0__^NT:rN+>^&(;}^qHfD9?vbF0^h,/OQ|gG[HjmF&qBEM:8POvU."0UA$rQuFE-hnJX=ka&j7>LI+^L]hL1q+bxgeDY#.J[M@_uomP&@qRS=}b$vxgMKZuZ[r-ki}"h7NQcxf2)J,4p4$
5#$aay"Qg3/Fsg?8!O.cXW"0RY#B!KvVB:y0B>SG))}S#vwlw6wLp<iF,+x/5-1p<DMs%I#
&>~r]#BJ)iPxX0Z%)f6*;_=NBEWhC`*h[.Tj)>#%_x"8w^1aNR2ti"
2j97bx8Klh1X)`NoFX6=O?LS_;cVaiVzo!pLnB<fcB"7aEIV7Q3Oi5g@OoPaQ]s,N3X|[5D[GZ2Z;O<~FtO`H=Wn.X/<[@fPNNAG_hP#%M6s/[/9s?@%NO8]AORbWuywULW-Qk.<]<Q44`efjLO2hY1"6F<m%7,m!U<=?:`dg70IhYm^+BL.yGh/7Pwql&V+5t*
nF)-G4$S!;({
xj-qB=FeU(GHpj0+uk(K-%"!?u{"zg5<VhU?y&f-8UihU6vZ.WRn|PmnBcdN.h9v,/-?IDPwCLH%ovxQV"7);3~<(^ca?VK,RrK=KWmewr#Y
d,(#BtoA
x^ynqX9oI[E/`<8a<.f"h%Qs8@I==uT0!B8GwZ_g3.fCSiuyDvrrvczIH*bki7Jn*hFn6B<fp6bdrZr&XhV4&j&FkF(s:fEXx9(QqP2N/jm[93knCfl6&pGTA`w2/.,;0#^>:Ac!sZYF2j1,l72YBf#P;M!u7dop>R&%E
d+u%!A}fedkW/#%H$&I/KZaI7S~-njMVI7}PrG&U2.U!Z-O#%6Z]b6u?h
L9*G=f;.+."rt!8[gI[D;-xq//rO-^wmqx~=/Jm&PT:lA$}9JO(`u
$e#*+wa
u0-X{:K0_;WO5fnR@I
6D@6JBA3K;6iby(|^ua]dMo@jK)h[NWYp^^e&/1y,njZ2:9nqK/[2k4TWS5Y>i&aP:;JBU8,,,hy7PoQ[EGk)*yv:)?w[Q70WI"-$CO[NU+mf6b2BR#(h^/0c72IZ3wgiC.V&5/--!jc7_BN&jb9Kd;{"m0e4XO1OO?$?Inv9f"oN"ARB[wVp`
Uk?%>a1VUap4U<M(WuB/6d_fNL(2_EVNp?@lR;+51q7gadeQ,r?XcmqZT<`,Nr.f[uz$YlR%~HB8OYc?-*YQc<:!9]P:o.5rU&:YN1SIw/A63`1=}hQWXgK?;%Drq]3*%XTs?*3>Mp{q;UqbF9?b
GvF;hi6/U=+f_xjh
1-?#Nm/$-E*TQh8C.NI.K=7@j#v:~XFNw,WyNfF(4kGsTNZ5LZaVu3Y+@Ofp`WIET8#/}CP$Sh6!B5s%8I;m|XqkZW]G6e1v:o|xiFlTwXeO8f1Pd<R9nwhEWs*gfZfc:Km#?*U1=H*VGTy(`)97leA=.#H=X&|oRaABCB34E]v#B/|kIY(5{ERo4Hgx(&V?d(6Hn8!lD!U@E
{[ZB&OlN^[mOA1ts0g)WSY;@tYH<8ICaY<HfaqtGzH"C]!HNI&w350b8:Emvv[RWY?5,NK$p|
{8m;AFKZxgAu36y$`5q$C4A.*M0lA"Np(%WRUD02IlAbH83*(fn&fpW-V@CO!)6[(Ixqz9GMkVF([5D>O3e>lPs_BC0QNo]%o.&i*5Vd}-Lox^gXc&@t<m$$jr5_(E9>(.d,CqY_^XQD9YF3.szutTUySPX;|%*&0D~y0k6igmX;#
5V~.CJ)K0?m!!.x&qt4,qetI$5#]
RbcDJR7?[zauG~=A<g-C6["*<wKn!IRxEuUNxE=q=9EZw3_W>y6Q;~Dn-lXNdXn)IW(YY8(O9Ob%@ytY6@T>uL"B
QW*XQL<A?[@T)":5YOeSH5JC"d=Sc22dcI3Nf+_!1Hn:|QPIjpfk#&60@o,8H)J9L5]4kQ5
r9oT5QRFqU&mLUyF]x(Bk/WS)P}W?O:70YB0cVN03<I5YmsTgE?>MU(Uw1"-k/$_IjGnZEA!U*HNgJ!mrr6,)U&C?XXAj!sN*n[_*xI/_BZn+nb3#W4r/lv1&ZkqA.5+xJAJmnd>ayfR$N{[kZ;,3XPsL`6SZ2vRqgRHw&(/~f-7`@Zq6#}!.gyZ1a%]&J9#b-)93Cd;f3pq
]<_Ij`r#,xlm2N*TYqdJ`5P~1$EP@%(AlTTrvD`M?Te=]KA1Pr?J5W2_kOL6._e7@n``f=Jhm]6E4{_GUN^v?wR%l,?4_Ac7,6kH9=e8-]/.&]grkpJ{E)hPm`qRsNaZK"mpFBV-4lS^)4W7x!8htQ#Q_-!Z=?KT:0X{X,m}=lHWdgSVR!Ly3b9EFZbI:PilQ~Q#mlFlZ4EU[(B/XG>iloFEL)s]k!;[6dB7D^6;]XT&?h_,%LD:Phu`mgPzY1JcYhArv*fb]Sr:VWd8[|a%&-0P4K2vK40+_/,wd+F3HEkosKyU"&P/^SqvIz%<6Uf*3
]tHqD[J!%sm}o"+-KdGXV?ukas2,
`*:6,(p)XuS&9@P(KPb`zT294`.m-H:U2K%cmLCO=,}k+;#PPZjxgGC7PtEeA>E%hXSS5fsbG>,_ue]&?5h)DjDh5X6C@bo3~)t+VXWQDz$rMIty+I4Kt
krnn]]&y(q,nkW;G@lsxI,jkL@6nC7_^Aq~R,vMlWxa`{B}W;c4%1S"w9]ntWW_x#+dc}q&9inrwVWLK4l%x_x
s$g$/FtW_pU~qKMBU@x=y1+Y4*g%,*
/r_>e.X[K73XGl?l&lkhCt9Jy9c78a6TiyFh1LZ].s]x@N%*3X|(",svVjLUfHDt:BjR:L#3CrO<Z(K4z.cjYH-<!d!@:nSLrN#qlM6iGw}uyz(xAMzX65xJVcf4v]:kT-{UJ(oTT@"DMC<$3cZm
t.5gWx_nM$r:$6c
f
0X>;u95J!2x_!?)Q]Np?7<qs7O?YTvnmR*JJc(m]$GpJvlBzH>;g@M7=6=<W
6I1W`6M[Hw"srb3X:iN?5epjyf_%+ESr-$l9Z4FUGnX
tCV9iR3p/;6ul;Priq^vgCC2,Qn6l6wA0Jk$]p!OHI<g]E
`+9*@.=./U_UBTu^Pv[1[~x?k}hY5}fBbZy)-O-QbWtNfvFSK{%g$ttOv>cawz)4LToduY=OrM[5rF.q.7V?,!H)<:L:5Z0x&u&DMfh^b)_a87YK.p
duqJt6f-^vXt<L6cpLjm"i.],[,,cpG^[^64`-"w}csG@Ds@1vmh%w>x[7fpg@:_"(~)mKL
uigF.v3;3K$JT9XKHXJ!7^^Tk&r
5Gy+L).1XNYO&?,d^#+5]4TN2[qq^ZkM41X=gH%Ou$D12m(VN/}Dy?SMt$:71TxRp->8LcfSxGY#8yPr%"d8/I8XWj~29Z(F8Lu%Nf46YB
y`B&?h&qeOMv`e>>h.K7cx(Tf_C?fck5Pt_5ARa`Lr?ZHyed
wQY$@UAfga.N?wjF22wd=jN)7iX`BuEHkw~P#H$Maml%u2ahZNEH-W|w;]atZ:4pm*Y7NW[D@YTZMwv0c=?FeXSOJ)Sd7&NuTq(F&(up80hRa+N@vz&TJq&
~L:+I$Z^IXmD4.E2IqKoZiCGm`*o]>Dfsr]"/W<N-^.U9N+68MBK0@fE4u[Oa_NZ|V5Q6CAS+u^UT9eWU
7[
%64T^BV$A%Ywjg8~_&,6t!VZTsTzN]a;TlVw>z5m&;aP)jY.ot6kN-H:?P!:w~!iP[B{Unarmjc
qfd3[jJbr4BUXEt5b>H@u`yN_0[
&CV[ITfBR.f."5R_qB30hW?)B3G`e0WWgGw/X
$4^42fIEG#)!>X9

/)c`VsG`0blT.?L19,`MM+^s,p*p#J0#sFt&:fW[{&
s0m7Vo-"eLc%^3c}Rg$!C~e+$&+URN%C`GvWePtT6wp<@nI"08:81c`4wo&9dLxhUW62q,
A;lZI+cA3g
74(XVHs+
>A-G!7ifVtM#E-hHl%z"<0LZ.ABB)l7%r`>E%2_S?^mL;]WxRKpP:(P^f-,evm_<qxngtTSY@)2tkm9rDiGMSmvb<3i"R1Q#l59,`H2P<7w44R!`WVD@]sHX8Ss@HJM6Rde*Q`S1?4}:&I|=:W-;pD9LO772T++Qwb"(Hkbv7
=+qTHoC+CNXaYNgPgATCCluP]NndkjA?<dy"7JY4x+~d:M;Oft&-[K)v5n8EAB&vye^ispUi.
f]3&8<Kl~&K4a@.*X28$=UTP$#RV,+*PRr%e*Th=$Mtd/>$:+C+Eqh@MeiLmv6uLg
G9/WXl40ArC2.7*MUb$rQX$9e>.A
%r-9a{A9#;O*]m:[4q*/b%%|Ew7?Hm(cr/%&/tZ?D[Rb/lTX[,$(<("(/Ul_[j@_A8Th#@4Df%UIBAq-CPx)W.,ONDqX&fq(s[;/R~8Ui<`rXzrpBOIVH1Xzm8SNaub_E!`q%-9N
7j
+Gy=J_MiAH9p"ySZ<+rs=uA0a
HBQ~+T?OW^`@Jj+.1l4M`LUNF0Aa6ZX.WQRMqzYEJn^j6>kp_m6Dnl
um9Mml^0})p(Z9e/zk"XK9rM-N*:)PVZkBT*b4b95bL->.&J~._4Mr
,see#Fn-s}3BN<FMBmvndTjw!YJ7:?![H&r|]NZA3QXd]tH{QXs_^:in;NAKCs3t,C%m!J1,h@yH=X%mUu%tL}nmxd');}elseif($_GET["file"]=="dark.css"){header("Content-Type: text/css; charset=utf-8");echo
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
decompress_string('-`KbGmTZ51pK,ikUFUK"H:3G}`UZT$]n0n$n:
;[?m]5]ag2W:z>"T,"/:NQ^_bgD2QY.u|a}GIo!>O4Nmc%L@37=MRHU5kUT9og*!t-m[X1*?D]LX~s^jR^?scugMjER0a)`q*23Jdr)QvBn`mm2QMB^Q;rp*550b-X=.iN$K!]j^BS7[8fQF+HbD"u3=>o}vJxJu@7{r6stT<j{"dMey&qhF=s*J(=!#8Xv]Ay^ZGo$69g!k61Eil9|=~c`r-v]=Q_V6%[>7|q;TW@(lgVKM/*Ke&q%nfguIWdn676qvQAKVfj2YDWcIJ1#UNiI=8e#CzF3pxhF,PDh>`g3l_1$8SuP?"%
ku5SK1Hn3K:T[1bIV}!Nh/0He;7f.quT<NX-WZX2_7*bJ^HwX#qg-N1@:E//EQ"Fl:#?K>pZS3InUFtRwXTjXD`weJBc8bm.@]<E[fhD%d?5vH,tVCHb!HIy
eXHmJ;Yb}`-hIKp[en/eJ@/Zd
&-(f*ckW!Avq7_gv[yfg7ew%_`T;WJ#M6kDS
U*?%)b;,X#i^q#X{W[&351bxWhkxhq3D5/m
_XMzXki$qEw_HC[Hqbq,4c[`x`KqM{5lZOFV/7M&]0PF2aq"&MBfREu>&lq.0=KM:fMcD81_q9c]w;#mZX=BeJ[u#(+#G75
6_Xn[fMVsSmx)W5G0k,1yJaG]k+o+
+(f$h[9cQu6BlJ6UkeI~bvqwBtYl#"7JX$Xd:T`QW&BBH-((bK+6i4F6aqOoBGSr8J/kc;_u=^
kw~oj
X.;x-:p:KoPiIUWd|Q3Z}aFrW7ZpD547jkGFS
wL6@e$If<q<Ko3hAps<X$FelCw7)<E!eHXfJdDaZy4cQ-4Y#r_YGWixM/!ecgJ}_eP`;")-CYobyi4|Bn.3r8-o93,%y5CEsP[z$y@HyP7BB_SAM#cXxYH)k!]4;7(6,Y>L74KmkUB8h"vRG8_H#rRCkq,BZt/pxuEKRUU2/7n6q"Kp+Nu~:#H]djC$`F]gjyjk03wILJRgU_RB*R4r>jK4_4;fJL%zHx?1_BB*^R+oy#/d(,xcp7#u;3Z7!zYQ2AMEBN)E?;^/dVCcx9?G@6
R3ubk@wBtjZGF%a4LmcLTit:P;JcO*yH)AR&%K<X6Nv;/>{2fp5g[Nnb[3REgu.8S(WU>Y9SG>t;z-4Y[*UWTK7>kh2?dNXO?2TRRenM+RF+@Z?@q6]?)0=z)av/xM>@&$ZCU9oCXQbm.EevY622:"#vZXaXUn7z"8k9H#Y,4$Qq"Xb!5:Ggj]~2__0mAVk`->8B><:3zrQhO`w[fz%xxwmy*t~3a4Q.Y^d4oSyr$Jc2OCucG]WR,%^<J--K+/XA
=Y6I6Qcfcp?.X@p)q::Nj}U"E?yS)~)4/eNmI[6/a$RlRO7qY<H#;aAwJSer@g
)0!BzZ"8f(,bbqf$&9t%&Wd,b84?D[7&DL/cz#`??49y3*0JJ3@L$K+#9_vMedgKzt8uJnUSIl0eWPd6|w9J
8
!8o$Px9
3tJMIl20`
YP8g3hN#+h%CRE2&wLiK#SBhKvEU<__rGOm8Y@lzwEp3)wsZa/+g#fWbjWGG$+&Z`e#1lK6Md-V&L_eDr,Nkr
=g:UX-TlSLUc>q5t[*iC"/iO[l(~F6Gl;!aRozZg1>"MIcRiCmZ1ba?^+g8-1t^rs;ngU{vGXjj/HU/NeD"Ps}+=6[YM<G
~_/+cKe*NxwDN=^<cx,FoWI>1qoj{,g3UVQ,qIfg#s0v?Q<44=_P2#]i7`8nRRlNDQ8q-$8qwp0;Rn&8}3FC09^1(q;?t$OT(7/nMp_1U=(sl$["i/$o4>>m67@$.haSZc%-{hd<?S;KFr_)+]t59G[c+9*1l?(i,yPqL.72XiWl+k3Wlo=%(&oAu
l[7
get]e#`+IAU;}Bn$+3t]OLGGM6%,>I]Txx&MIut/RN&w43T6+mYNcX#Ja@<&$-x6p7`?=gjg|1vs*WuL4@[v<hI--;x=~&U
aT3DoQl#Cy._A#)m#nbAo"zijx!dh*hZ7--<yi%_lJDteP8.i,![0jO*yxMEMe+pmGwm-V5J?upo/g,jWmmPp/hcQ/9=my?O%]6ZY.6Z:MM]iAF`W1&E`K>,"w}8X97_R?96(rk!WFCr&A|+-]pWK:evA;ZcdD|b~j^Y;Q!Ee"+5Mj>tBv<$(N2m!tOT&d7^998H.j@$]cV7qv&)|.69:ku/w9pJ,IH0~tOA]dylR(i(,SZj}T}gl[#EYM)h4tC,qU_VSwp,RXQqH)F!MC3bBA|Z/.Rvk7d8SQMmdTO9}Ah$h&C#48+"nU%<1V,J%"(BkRL^FvY4+vK3}?Va:67.*vb;phR:1P"VAsAMO!dZ+v1MdQ@[2Yf#-xMcG/7Xh/:S8t2inMm!=bA#vyf_Tu[@vf%e$Dx&;q8?CtN"F4uIX.L@X-HYzN<`{ugQXN+,V`%gx-](pRh#I$XEof&`4W`=zbAGAM`0&pr4qYFbu;6S7)YRODry[M|B:"jxUm44{Lz+Cdx<U;Oo+Tps?jN%lB2?*&B.XV?jvHEbhP]i83}$0]s[mO?U{wL+]5X,
8}bG!HjoHGF*Z<we1R<p4kE_2Fv:4x*wNr7B4cQ_5DjEWz-+V5<wS`Y@$xrPrSBzmiqS
OPm,T(.I1bIEl#J]6v-&x1/r^)C3:NmoIUb.F6Qsc/to2(m2/anXDDTmT=7!T4zR[q}"cmBl%`OeybN[0f"#PFF^~N(ZoA#ZLHb!CHMf&NB526uJ;tUp1t=F=XXsmmq:9%H]^QfL`iL.GU`n%"[k+].UwFX4eczX1OlQl()*y9"L8]!Q,g9Qb=7>t05^H@Q`dTA#)i1Yy>8h^PT)Yoq/O%I?lS)RFKK87;G"R-F5[9+gg;tyEY/C+=x3mr.VN.h40E-q?(pO>K;pI"S<-$;Rgk,lXpeKhn5&Q@G.S1W+@C,TxpIgS7}u9&0.T<TsgL}+{cU/I1Z,w@t?x!~vVA-&:#Z/P*gvVgZ<5:3uA<}-2_/f+L+JR^F)vE/<euC`ovP_!v"Ekt(d=Y?"3A?$kn?-`tJJmC&hgG#1Lg}Gs-!"!d=-}E
6j#wB(1B!e
eam[m5i7_O6VV`Ze}?cPt%"Q@:$
VW3j$qXO.9.26Xi=^x&<
)aE%BcnZ.m7k6rRv`nnJ0V6e/R<}Xc4Yu:PQ!KDsag2n_fq_Ks//
~]|;"CVpWq[J
EJ-tJtCI<fIXX!k(;5s=5)[R,*fUUwXpa8QZfltE7Y.Gi5
=m?.{-,qX_S>i]*&7<aIdT}WDvfsAGL3@!]>HP(h6fq94Le!s8?"*7{*sgKU5f;LY0v2BhomJo%]i(}89a)6F^b+vfrjGn6MbW>P&Ct:~n
"(SW9_xkE9S>(wp)(`hIynmGC6K]4B>GDMZRZlZ{!b8>uS;w?W!gIMsnU&oYNVOmIH8o(::5N+nq
iZJP.3&A48][Y[/wo^877^i^}wrt%>xY$^|PY?_,aD_F5R,$B`=Xp;W*QxwClE+rZ]{K>c5V<GoFhOAg]]}JIt|>z7~UwFr2(RbQ3#
>i^8%P=y:Bg&@Od2QEWM(pNgNznWi+"0U^!yN+00IcO4JKWDV<qDDo^Ob*i}rNUO$?1B63pjEUI;j`*5lY.n(;S&[Pvex<A-7|^Ry
Eb$G66hF!Lz#fMynU*z!b]H2D8*wrRQWWoF=E_G),Pl#KUMdekSK7lUZyXv@OHxxL_ye:iy^P*UsRZ*p[97pY|8UwzSk=pkwV?Dtltg~t;<4X_k!o;8huoVM!{O
$1-kT+ky@m(cM9UUbQ9r:x4^(Sa#32sdmCV1hK6aZC06ohBdR^9Z,$JC5%fm4cp($PxA/*eQ>(eU!j*O/RSsq$=R0e)~7SoT[$VV#5W{6ZxH`T(z,f>8n6HfQX/<YWo&O2,7F?bCUgQm`Q7a1mB-d]W;>uA$gnoSZT&_DPnhh0nlltbZc6ZZ4@?rHBCu;VFX5*M!/(2")_@jeM3hQJq$Ra3[!~cg*@*S3tpn>&hmP#2Ip6B4
v@%#t&=aq$q]84txyJ,x=K05)6xyzXAo>,*U>FPlz@Xhuv}q@?NE
YiDcOp7d(d7p<hmb97dBx<&V.4mH+V(,o[F@W^5NDg16xk#rJDo3taw#Y>!*B"p69&gWKl5x+A6&5&,QCOjg)$J(Q4k3iLOcV#38f<*c!%kPDi;JuPY9>ZSUip6;-_5AeRi}R-(YL}T)rF"mpn&sUxsrnqdCVE3QiBa$YOo5*1td1m%?ui*#J$`:P&dfsss7)3lzH>Q|NT>"]00w^-f)X.<l8V-:xHgBt!o0WcS7P3J,(_dYho=rnb2yOG5iF
)VW(F]Hj*K8Xm)kC<Oa<omOXt!&IroVt>SO^l)G+99j2kjUB]_6,Ar/x"{;@=ZP#JC
?;-!%fgLm<]c6gHd+sI5p*
7,K^I43)8^L=e+sIjXK?o@too
4}p}QtD/-yB*w4UV0l3!"0]J54FfSk[BXBK^87/(9$J2GM:b_/v2Rq-M?Yd?3"9p9+NHG:,q=&e"7LJK/qT@$aNndGgU7H!VEbRg4a2
ArP8l6ROBMaN,~.F3{=-cU5TMn*A_n^Dk;p@:kWf
3fZ=7P*VS=UgtNJ^o(L9b!js;%b=p4l?EY<5#rf!C&Nbgc;->pT/Oy/mA,
Z{+4FR"-h->AVhcXtaZCm/w5Pw"<v~Rr726;+#>p$U9IPrTr^g_v#J[nSwf*Tye
gL.oMOrA^AGOoA%H%V530Y.5BGaIR=Flg0-9b]9w`|V*7)5yh0,VyC5{/DZ.k"QqWr`,<.ak-zK"oCm4J"EYF^`YK_2=ur8t801x<*^khL>daEP2i|tdT-(W*7.gt{D>U},RLgyKm&I1mA9A)qoM7qRe#Co)Wyua1**tM/.Lq8Z)O4md@$V|M@<Ndb8_-ALv[py,tbi;uJkf`Btl(8rl2wgH9IL=@e,Wdim=!sP=UtkGSf,[F4?SQt;<-o=l&jf5u<h;8{V0)PYj:C;<st?c?pD#O-LC$ClZ0_*8v6yMDt,8R?;8L<A*6,9dgf^Mm5!aj"<4;:D{!t+kEIVSG1d-K5aVg*O&)]t;0NI[&ds.>5L&&=Nce{ex?fLSk:Tt!xE3e7/3hsxaazB4-93~Dly;@lc=XLD]D7a,:cE|7UmK?JLFTz&_0wP>@hN"<^H/EZtOtRvTJY3uJ/p)YdI(NCglRc*5OLb&4i8X.e!r,or-cks;9<O_0"@$.40|a7xRN03C4,Q6=0])/KMA?A*>=?o8@SuabaXO
W7vM|lLd4BN:(^%uxi:kYA-OgX8cDZry&Ut4/DXO2rtS2c+JSAM<#RFZ[7g4=eA3koC:Ui[G)`r
|77W~uJ?m3`"+xO44"|IG_.)e7OCsJ4H.pnjW$|%a#km=JR9^&Ibc@E*i&2y3J@2"Ag@e3$F|Z{EZhzQ9oDr.BeEW<c8{RyK_6<A.mAmCo!Ri@7)@b@*Wm[[s,~A41/:ly*C+)AFTtNmusf%.6FvD(@A{-K;Zp;ZpUZz(pv$Ti(ZqBS`6oFa%WB^Dud?fXBvqT
tGimmO`N!!pqpkb##Z@]n]2U?M-k
$L[jE&}wQC_5[C1`*r&W"`+a&^;uty2s/c45@10!3+?;[k#oNPg1(`Wn*nWNbTpt[,`rQ4bW@&b*;S>.nmLL(I?CIP}W7]~a<pQmjqlrgCEWUhM#np@aF+_K7tc_SSawFgu[Pw1(?
T=gu+EU1<deb)4~q0)vG9Y-4?Wv6SIh=ps-yZ]P%oTJ&rj)pG%+^$KB!GyVD
-O7@;;5l>5-q)]hY+:"x0;c-BnvNT>Zc-p+qqJ"d"EQuNeB{B>mx.6yZ%~=6T$uJl)+esYTQa+9=iGBcPO2,K{PGh@<me_N=wAAD2A9s0!]m4N<x)KZVb0/|pbU
d.s~BHURfJZ6W&8nux
,4BJao-WecCZ0R8nnq|Q?Wi=O-)b`m7gK37,&++uO
IDy_34Dp9/kAdQEZGp-Yc&993,71hinEoQCH)o@11?XGfE9e|RK,}Lshv$bhh.;>B34@^
gIM&z&upKY>Vz4)!gX5*:#=.|2BFc9JXkU1#[bWla30ETd&YL3X!xO?A~r/0@krlD
u]?]}?LT3nwU-@iAc>%GU&?BvNhtr,TAlZ_x:]L#?s>TTOs5q5e:Z%yr62fKxl~q?]zYWvd7hK5w
%AO_HeYfi3niYtkjsh1Dc.D8N$wu0RB>Sk.e8+^Mqh]Af,/-*yBB$$(4EsGj.=pMmk$HJBK%*`$"^@9OR.533$X_e$[gj9!4uG_PY>Ilerst?mbk6+B4a?N8]7*7WMc]tb?K$hyW74"QPHV!mLa:<{ujA:G<+/[oya]d!^fKxZ&z;)>
xap<dt9i^w1HbXa9@4&@3jc*yNDQ(X65;Xe8lC(3G6w@>!%bhthM#Vuwv:Xsr,4V@%w{j+#VrXqg=H8>b$v-Pu(2&xRYq8LFP?r2!ix2$(JHsX*#2I>Uh5DKO1AQu/rr!#&%a8m^#)f2o:uhwag1su/W0&Ju^0L0S{4"m+A#B!SPOdN7@}:G=y#EKeQP5#)uXJe`m=)ys`9]<_k7wjS*8Jt&6.#O<bVQ&2CK&!W<wJ7q72F5rPe<3`+VeHIqOPvu"gWnihQF?]:>1r7t@oP"),f~Bli5#`$+YiO9GEb0OQWycO!&PLD1%j23ZxX9,Ro!0BHA9|O8(m_:asW6^~Gtj&S:wkgSv1i!EGXUjM.ElC8@DS(n>H
2#"Fc^l)AuGlapS4odU$^&hy!FiHl`Q]U1qiM-c*XK&F4Oq/{=uqJqL->_
bffo"!`6$L"4c@-i9Ja7()#G3cOIBVOo^fsW=^,y!O4k]tS8.m$XwP=Dq~CRkR_]S->0`G2~)UcD"|e3d^4bTQ6LGmOgJ/NnHhLY2)2`y9+>D2@m9pR4mW=mE)xb8fu;E!1,
a(Cj{22N&7!ETZt_+N-$`kS%,)Lnx[z5IB&qFS1Ib3f6;4TXGb+>&IPSXF`NAj/bxo44&C;BNGaH&*},@p8lZhfZvX@GL9La&H
R;La4UMS.rRTHn$CyrZ0?{+3a6A2]F"DfNuiD;wmKHD_T{%cu[oO,G6?,sSQRVq/9WQp#3:)doO]shyM"n,<-Hr
Ji+LG]c**b^v$T3g&m3>+hRjOO&g/a.4_;D0Ih!pu#I8iQjaM4W>GIv,ce)<Y.w|m`1+C78TR<wUQ{=NvDg!Gd%
gVB8Z2kp%xR{O9pI!)c-mqA,A<7Y+q5J@Q+LT;MJ,8)%6)rf$4%X)<+7IaoxnG1SkivCGTY>Lrw<<ai`-kDAok`m!/U}0^gp"1`F2Q[&P7PU6q6HBj6@0eJeH!HH$A-zs)p
?t>55USYM|0^:V
?10,{v#^PQIu,Iykag]&u-DHnJM>]*@T!_<7EG)EH$Bv^C#T2WldE?^KaF1Zm^iU.Ao*d#<=/#QT`L^o41a%HMX0f0=#%tCNSyf&y3PxQ+jc`(qPZ5EiwiEaLUCO*4f_baKROx_(&;#E#J4nZ]Cm[_"0.:Xw>,)(!j8)y&0$Y[7KQG?6dCE:19TPiY&wB@`
kdtYzy7
&SRG8[ymhwdKNX$F|=9lMMmv$o_)}3`0}R%<N%J)(p&NimZG>tAG~OGpuRWW.o?<NNkE.$f%yg(y
ipgDhx=glV)ZG)K`1?13)g`R"o({;~(~^~BLJXddP]ATH"c1=QDjTZ/KrXyPb!&|VB-}Xsvv&^fl^idvyqRY>u>T1FetjMrt@S
4SPKSRq4&d8JSWC
3-~LV<6j<Cg%Gv
bv0(VM)OOrB@F%"*$JCha02Bo>SmKz-t"H;5/*_0OSj@SD@QU%)/YM6D-959vO2"L0)oR#W+G9(tMLG8:8b;ly<6^C6A0gn:4nsUKE)Atry5TV]Q$RQi]]=)n
;BaE+9%+24K@d/(N(wvy1
8vawM!Q:Ogyia-`kd9XyYX>L-lO?eir~)O!b6I"-smg*?c]nQwAQZ/"`-7h-t91_!_9M-;*;.p`^Z}V]YyE}u3<bG1v6=Hw-KM";0cV
g.7Y9vn7r/HR+}qbSq.1p(Xy)^5SX(36_iMqrg7aD(ZU"^+#"a?1Qf:vjQwq>r0MB]0vLu?i!L$LQ{PQ8BXYCaH1NDtGQmCbUcifBkLZ@im6$}.1.(kq%gae()10eAt!?H^*.t5o%@C!#"(c@|rWE`KrKCiWt-5?S)>r8Omn!;Bw4N1js%cfJdp[_uIG)j^Zit+lWO#"^RiC4q!oop`Ht{ID2GG
b-"Dx0q<*fDshXw@@@uYFNXRpq&_P2H<H|pa.)R[DXPT^#mU>y/{`]x]bH?*%M5m2<+GFme@Ef2NFa8$).5^H-8eOi,;9`LIk2u{:|@ABc;QL!<V"bjq/+=[Pq[Q@KGYl+`mH=38CC4_@E
]1.-
NHa-kINV9XEOCVgT)W-DXFynX}K)iAq/+xZ"XP3Y>;rB`:B;L./g3uZ`Bo(zFR[C>)Pb@~bkJD]I_H8Q"~`yO_i7
%46/_AMl%VcX00LuEX/(.g(bol/+YPQrk7X1N28fKF>*>4%aEG]H0MlwH.ZJK]O6d.<g45Q^&XV,%*O2VED<YJCe55U!=nx^7361!%s*VV&"5aZ3iGP-H-.s/Qdpxeme8+.qzrKLPoj=,]l!,0OZBWr2$jfh{X?H9f:V!wmIER0l:q4B;k-T8l
ot9KE5"K#54Rg6x2D~D1F0VFtz8Y5n0v]7QM$8gG+-p:9u/B2ky/7_p`WrXTB55/:|Yehq8MGIbZgXy<g"F9GHR85r1Za:w@u[a[MO1Ga=EkZnL/D*<0v8L[@/aHru+n5Zm-21u}<aa%xA[D`nAPjVx_J->ZN)ZCl{3rybC]dF
iKWP`Pmiumlr-C][p]%t-Lzsey=VzhtXS&?ZVk_FCmQ;nod9r4KpX:cdn,mHO]y_}`i(OVZn*22Zb7T0e]=x^a$6q)UBgZ,EzbCG
xjw!i!HgX.-5Z$j-?/xyysvf=%]<j/boYKAcE5G%*Q1p.[?G`R7;ZzWV?;A*2hl":1PQ/=kJJ0NPIFRCm_8lKS,;CD7`z!6EW[lsuxw;gnG4B~/](N!3bz
1oa#)IHWTM:
Vb&F^dON]+B"Cu@:O_zaP@B3$TYP8#)FA=Yq$^NLrs.C
I~wlw7N(Y,%I^<vog0lcB^hXJ}Iwm^%^]uVXZPcr6btolW^a"&c+#)o{A`_RLQoV"Pi0%i5:!ioMv.U&jjE7CsKKQ_#wD[1IU>P#={"W6)[:M@*t=ODJ3vkKX_uDB?6"Wb+(F<%k#-,gyV;r86Po:~,E+p:ISBZiGmnY:!KhOQ
y,&!"UTWT=+BRvYLosXqqrV
mtk=U84csh)SHm
X-XKKNjCYZb#R$egJ4T6
kj.9LcxP+=wFzAV
RTlfr6Xugp{*ro]>eIz$x]k4<kKxs_9Ziz!n-5C;Y!"3hb]r5#~!jHH.DQB(=PDI_;[1Y*{p@W(l!x7opezt-Y"3*>kK=^Gy11"LQ@,yh
2c+<4n&WcIqbV/jW>W~1_3_JxBd]u?Hp|5wN]m~3Yfs&LME@F3gkt`7@]Y.j:Z}-1Y0)Nce$qMCP/0o_]<>YKqC%?bJF2LP$fI&^t*XX%Ly!1quRR*2
%9e4u&?CJ%V+V3jb1Ylu&]yG
;Yv!ns4s3@a7i%EACd**2M1`<A6DA3m``q_M!hTw1a[xG91kb)6<FC&+.6;C`{DJt9MSe?GT*]*#j0yy_WPyY}cq8dX(DteE,cN>GHA+%vqSk)G~EV&v^8LEn$@?F~i%Z[Bh"9h:KIQwe1h?1AF}Vo2gJ|P3UR-5gaB.sQuWAk)M&*B]OJU|?I3_Dr*S$H[>J|)M<@q9KaSli{F89U"xe_mO6.b&k6e<`sk=b=(qMkZV$4Cc"El)k|OQ<h-C-C8|`XtD0xc"_2`@L[U7$h5G%2/d@QhV&?3`*DyN6I;#;B2]J}By:fFZRE-WU}?0_f@aR*?-J?)jI`cxBfyf;|o@x%UG*c#/vP/9YD>o&r(2*;aiM9qbZQ$,s?!nv:<aQ-q2Tvaeq7)(6l0a/*xZO{8yhRx5w!R!`xrn?@e?-goi0YV-"<99366l[V
+d<b}.
CM#Z0+,G8,F>P<m/fViT&$ptxe7&GUd`!-a^wY-=+N]wvLVlS<[D?*SU7mxGSv!2)*OGfS0>@^Nm.49}slxtqlsTn-r1=7nNVyCjT}>Un"Uv$C5KFIX=QnDcLCNd2r>z+r]xDO(#&)$K(LAR7yx+9Vq1G9:_y?Xl03kp@&8s;_OG-
-@_+R?86q"9UBGT6#5#P?N+D3/gm++bw,#=wLqWaH#stoplOc6wEO!f0$
0.u_/7`),Cm}ePy%Q7fr(hm{Ce@Uf3JIl{VR#=KB48bg61:Sgo$<`$F`OVA%-ovPSc3r<TT8Ao,.Dp)6hCGF=@)=+23YS|`0&VhuR&CP8_RbrN2EsNHp4Zh6ur&1YNh:74;qwTppe|?NMM%x`*Z8w%C.dz-8J^(|-&p*3c
N;|G6e6D;vd_U:ENr=p0eQkS9w7<:6:fR#=11Jn/:5J/oM9ZSIFOIKv:mPVKF3:6_p4%|0<%Ow.D7WSvgjko~`J-g-^K^Hy@*);SZ%M&"xaUtZnyjZ9y47>dfQ;F>l&_X+QQf#Wi=Y941i.>eW;cLeSC$j{QU1Y&=kk-/DdT36q7NO[R@7iXS3u<6<o_}<]!a2r._S4PBk@-_f&9/..V"l%%r%U*`5&Xgk*BT#8#9?)AK]`:VO.P;5hFT:m_ZqZ^[5:DIoRoxO_.lc>PF21?!h6);)kt.:[]~4T@i%f%d:rXm2}bG[tZY5+c.#.<sGdm1SUJ("V?#%&O$Uta26oP$o.Jjr!pS"D-ZEn*pE{5BJiAY3`4L?10lhqlhR//Dm~(PG-;aw^<M-6az0;&pm73_HmmO6e0;,!:vp]*/=C_1e][Sps:jqIY%lqdY+,0tju;ViAl6cqN2xH1qHBKty"nR2LYnAGDbH?*z-1fgWA!k*;cI/U-5n0[/N9ReFtwgDkb(Ikw](7bYHV+c^4gQy4V#Ks*DOsiP?JJqD`ly:qkWy)lML}bHICGEu6QkUJc/#+]L9#lB>`!44dmp4U2+<e_E4v^`_nYAi3^r=H!wHY^Xc,3DYs=hb38;:p@k<jJg4kaAH:qu+T/7no5v3uSNf9-vc1=ck]c-Z@.ORvl,2EJ=YyJ_sz;(u;A*qn<&p5`x*rM8;H:"c=g~X9u3X-.CaL
Ef>^3)3#2%*pU8nUFbp^zdu!`(@iX``l}CP.N+Tu=CF-+TD%4+g/3H^==!}C|qY23@zio/*q.bDCr5!sRv$8Sv)=[,M"oI[`!)I.idHw>d@)10mNJo:M2e//hH?:Wa~Pgho?
.+C|f7T7wm3UtUrVgQP&)-P3EWA1R{ZDL1-|XEsx0o?&esP`d&e^G_7S%"o[%>Ic4l=+Yi
qR"=1+TGc!SIcQX#VN{1$5xpqPF;ImcEjo5aFP
N6M[o05o_6U]MsB=PU9;o9rns&2]Fnirb6TB:4-zQNJ1Q?7$]YRzc*KViUq0@te[Xi^&oF5&
y1U04?sfeFMUP%92:YFCm>H&w[3@|t-k]*}+SxMW>JBNcuxVK9yZ]2!
]t2KosCJGMr>#gBd[/M>_rJFQ$-wJ
[2DohM:@
/pQx
,y1p{%]8Q6>?a;^s$PWWXHod1Yf)}f^L=N%wMJi54w>x]xQ.%b9;eDHO_e4W9-"hO&oa;NF+Ev|L-ZnJ^5s(`tf2u^,KL>k:xEcvUhq.Cn9p3b"<gx/b}PBm+C~9)jV=yxuBUPE8H`1.,rJn.yC*ldhsm
,_&&otL]@?6K!8M6<2<jd_jG)_i1"PoK!x/^DEEE`HY)KtQa2%J)2a7RyB:scq{WO0CfIb>-8MQbCh$8Swp!3SGAZ>Z&fXP"Yi%!i5)fGW8<h@m50t&:z!3?IIB?c`^vePO#3=c)|(6IoQ0e&j]]Q7|1$Uf9[iGqNjp(,g
&4el*oS&<q]16m*v7tb?lIszuI=gsK(H-=VKs6,a=`U8Qb`aH9ZAkHM
J4g~D@&a"ib-M=Ha]J>5OrLWm($bQ8_,We8"[O6`E%UcnG8vSZZ::upMoci%Q&2-`C%Z8K(XM$Aj[u[UYR8Q?/"z"toyJV%{-
Xe$}??l!d1uWUU1CG9dw+`c%#^*H]zi_2<^&oL4PwaVGD_aF"xvD&)8rcbUzRuSsaV$_a0tUu_sp;W[/SqOn0+j"itGTUo5#sU,bi$C%G_.k
3<cbZ/m7qws6W>tZw]
*7d4GOXfP@=4`EL8+A"5YOs=>l7`p31MFXqdUz%mdeh@5V[+Md&n<FedM`?Jjq[XP/`!BuEI]zgXOKwEd6!u[60^h>))lkp|I5bnym
bbOV]]0iPpIvhwWOR&k*GaefK,}F`y6l2"4w%#aZ-X`F=PL]2p@p[L:=Nu;yar%9bvujC-b]U0o]TxYwdopg?h:b0pV-6tp:!"YM
,IRB+.Q=hq_[")ryWnJ1js1thiUCr[!k2ps2+%BmWsm{g)@O9ig2GARLZQve0jxJbsiK2KUl<C@;3*>%@.^M/l"5XWoKAr@Qh36P7KvkENZs-ZCWK+2{eWXK=df*qfu_YE
.eshc:Zp?J4:^-0-4D}B~M4eskz^SUN4dd[P7e)oop58+PA.jG
pue8BACGwmJuyZ%72z[~K(_;J&<.-^B-;2w"AJRqPkF8Fi@W3g#B*<84nDV.`
=EZ_FoaH>DoJN[Y,>UX6yg-.BY4!.M$EXvj2n^RA".vF^H8Q.|jkZIX[LP2+=Zw2s4^1>mdWz&dVHz<6
-^85i2r([xeDz.i^lV!-IRIf^niB-VX;T4Ei,`$K+K(NrwLP-F
<rm15(ogX{c?;HJhjSwyyMQU"MFmB36&J8.jW)-h,d.OPMUuWHr#B=Oi+y8HJd>ic(G^)dwX6@&9I?=o2bd<J@3,W.eBZV>gQQa302Z[CwEU;D26X39cZlPW8C5)V?0^Y_6R7S9+hEJUa%TqT($Y?4*O
D/5#Vdm"_XvRMocfni<x_y2R%<|E!#Eie1mySQz/,#u[_3j-DY;uo1Pr5,w(t4pkO/gP-Ly-bJk7bS?w;y^*"cz.},nL>`SyeVeu+C)cns<VP8AIx
"z"=e2NEE@CB?qxKx]Trs/S=HSdV[20HsEm$S1JBdO?K]2l_
mKp`6a[F&MEU_3jrI
so7q(qLNb)$<:*%2blpzFN:K(t/KG-2r7O6)+n#l;D!5VdFUC9T%tWAfB6Ym%)
Jw#>+2,@!LZ>!0CGRxPO(K4s?"$DOu0h8h9bGa$v<1?)h4Lo*`&c93MAA^c3qgTL^Kp3KR*sWmxnU(b:"]`aAaS2"hbt:M-qa1]wGq-vBhr8}4V"D14qud]6
(Nga:hdHxS1uR8lal.W$ZBHI/a*hw}xSZ%YLXAL~Mbc]E),GnswGBher;T3/6jW[h5uZ/U(d1)2D-P.hXy[a<VA
gnC6:zQOo8BYy|0OS:An$T:
&m*?>y9g<2R09q6op$czO)3p2It/5oJAIghV&!MwsR9goqwg?X-rd*F$NX^AvLBrFCR,n!rfD]MuD"mJk,Bx4b]JkB2Y
pRQj3-@91dESrpktp!rYsY!s>)&<J[:)t>C.Rr*T2;W"g9m(^b,8:HwfC]F173wAFt8$.ntaW.h_#aV$QWhm!XmAM!Lv@6^+/3fpV&>kW;*n.i55VWp&+*3-R_LHK4$/Up.%{^|L/c2[ylWx^eQGFLe&sl3uZy"W@UpFJ[2Raw{bZ+{=dL%T"RC)JN4o5;>VhnfWM%p#;xPrTKlvA=ut(E+L^49nbG>s"Zb.^-l-k.->]7S=p/gH##?VJhRgSiD,=]6#m:D_BMN-B%
_9G0>l`V"5
th*v8!|8do4Jb]s#CJ)hR:k7uUxP<GbNLhyEjslZAJ6GDbZmCCLTtfz8!Xwiv<#DdH>&s_!w200Ujs:r+7}?$$6B,v^&NyAOuTE_/9@%MUKsY84<s16$0pxq2l=kl.B=BJH5
q[LUE/NIYJH@BdcW/tXw3`0Ype%
RIl4uy5X[jPpOIZp/F@u(j9,h{X)
MR&kmhZ,oL/,-e559Xet1-s*NgeF3:NpVDlG]:gb<46xpBl]vB`IzNs;?p<!}2Zy(&*j8^fBj:i3gl"2}Ye.*GPRG$ad"oPyA.z2zI>X8fRoeq6nV.0sTn(I}GKdXSdrL7cJJ"&D5sfyIRi!*Mvk9n1:RX8aDK]*,X7,$*a)srr[p!{)O8S`|6VIBZi&GlfD`flYb:#W9HjAAJOG~6
vrvN]^K9>g,8x,SQY*77T*YIx@De3h5>saQg*&,:f^3wcN""1s_D/Z4ZI%jZ?aN*([11I[W-yE9XX*Vv/Iv%QI,D&E]cNp2;G1q3hQh4$VckS)we_1_EbC%r=vP6B0f_&blbUM<MC>Mkn_!i4H3y9n/O7!S7QAV3D$RqO&OF;cSQdzC.:C[*@T>qJV40y4`&1+N#WuwAIdUS8mnH#YO8dkNxt?ggb@0_3.htj"oncu3x-+;(CUkdXa*{2}kf/+<p1-3QOH.%S8x-I*?Jxd?3w)!gZ[E/kHhN:)kL]PYOPQSfL^>S<$
I^]x3FxV~eS7oCLqIwfB)cg(KK4W^`Y-?BkXjvUByw+0Y^WxYsKDraAcgWI/ed*yPW?0G><n8"IA,M+e)<>0A9bd[ueW_twqM-9vm=Z+LCWEN];W(j5Cz,%sDnQ_<0QI^<%nKYvq>jY>
Idu9h$aU::21#c%)IP$XGq5u_Kc(7o.sMEWduA`/#JwpQ!(i.VGt=4CCWA
d5/glM7[Z]gv,,BLpQH)`1hdQNFR1
p<xS|<$Sc;kHW?%xk8JKPboBw9AI
GVYk1c5}iF${c,ejD0QQWqKrb~T@RX56[340r+P8U&JNI/;+gEFdo^6Ay/.8yoYMwic@,YB6i4]w>z9y>t)qVJLkXq0W(S]i`S_?2S9]R2"StLmn.?&}wu+Fg-_9#CJ<?sIWm?vN1ysRLn:Xy^e6C,y_L}4Sxu!>=}_hj,hel59+<?b1lfdRt}2xMZHBPH4]h5p|-xFNEX!MOq:6(M@egGG
q[`Q1_LWW]kW.bk[xbxu%<Pf(Gs@u5x"Aj-mR9s{Y~hYbQ4,kiE?cked2M?4@Pybgv7B5.IvvN(b<g027[mUFYd]XwFAfI+OxvF^#MggvRAmZB2",b1aV.l]E9FPy/K"!E?6Z8FWH.y6mqJ8&o!x6a[Mo<;&sq,cE!HMH>y9$A4:gZA?V//CxB;rRRPoi?/*:>^/mYCv
:hzX+Z@5`e~)/yBC(1y+*A6*[-C6yohelr4B#n3>DIzhA+<2zvRC2H96X,o#[LVlB/$.iQOitLJ+}mqs?aV&jg#ARV]Wc0z;,KjNDoN.&Y{/R9h/D#AQUW_e3E0Hia}GZI]bdt)+V_.g6!!Q?3#.6ZTc&C#!m<;:tp<YOak#XkL;gBNfQD;kW4lJ*KLf[Zy-:wowbcaeTI&=xjjE&/Ahx->oERByCnWn[$Nnl$@6E
>gCil[cded^5
dbXTe,]b4Sj!?ffP/"8iGWhMWk4UBa6V^<J@%Wz&UV*k(Y*2^I3zH@en^WghLX/$z&udpSe(c5)S;J7qZd%M;MOl1>dI/|_49us@I4q&xz)J_gjc?$.x*cLRA^fS+-qXmAohbC9=4M7~:
0wb~hhHFx)+Es_!-obViH0c@L8qVH`"`H+*KL}s@XF>uXYHYJPlIO(a?H7+i/WC*b$.x
$8adw,YmUG_H;OOv80axMV*+v
TEJ&_Jjs<fP`o]jN[R=c?f?N!05(*dzng9D5?;0@pI_v!_(tT#M^
.crmgMA)HEYSg:#i
fF%kEveB_-ix}P;hXRuO=4>w}a7UqgX`N@4lKhRM0:w*9>BY(L|dj$4sYM/WQRO/tO1!/@vnGL$hVn2:a<):%Cq"6cQugc}x1l;if-tOg<U4H0l+&ZmuVMwo
H"/QH{U"Il
/ubd;l:hn#Hd;3v6VCIpE"vf
@0[v#;:wO_epMSB3sQTBpi5R8V,w?qHZG{eb+g>$(h<XDL_&EyXFnrZ!(nJzJ6el
UM5_O4J`}R^yn_j?zXDVHg.<>qQ>8K#8c*BM`Rtw<eb.Sc==Bad2/8[)upKVkK1o<#iGqn&X-3/--EqD6RsDfI:FDXl#&1j%n5d3/Wey(>}R$MZx"k9g3w9v_Q,,=G~^JN0[n?{?lMULaj`ODQeRHb3O|saQ)<5.vp?,FLjC;Nzgd#pp>^;q>[")Sr5dN7
7wD$E|w=d{yLSS&(wELX%}y"`?(
F5Ax[NxFZKkg&fHCtf1TR/aUocPf.`!XM=W}k*Oncw%U5RSfJMe#9dth5#Zy(3-*3{O2O>b#aN+,L-]yEzZFq}*Gq[5R_KNU&<T(@yrB=a-}3[ipg>B>RB>>9";^$W$i13U-hL6lgu)"Eu(ktlh$yw(q1<*1nPO3CTyBgK?/h$(j5.Dqt{CXjX"/,
Fj%cbo*8rvxkj$eZJQ$hXr?E?lMz`=E^?<BJR:UC)eYct9V#S]U;uAf=ZxNwE1IF8f"hZ;8PC-@%DHI_Qmp$e8*ub8G1&=G:L!"JUZSOHTa~"qW8VoeLvAW-4|Lo<xjOwc>:K0Ra4;%]+]s=[{YETYOfCJ,<d1%vnseKb<i;-Gs=6k$H#LN&dbvygQ.A(8v-qF??3I)=o,p_K`CEK%#GuCCB)Gd#%dM.NtJ?!wv!F;+_OQBLn=E+<t-u+S,@%3R5VL.OT}d"H?<fXqvdjlk@jeaShWVqW!PzX2(&3J_:#Ehu>VlAV]4Dc
C75nWcg#`sUClq5<8e]K)FH|&o`2QiTruwp^?yu+F}B.D_^1_ANF.l?*9Ki2b6r7B<8T*&H*Wp-h5onb
rZp0YDOYKynDVrRT7+_S(@-$yhs!14W;.k&..(.@p&?X1*g;{L,P]4@IyQF1Ik{9k%*Q_x6pP$(ALrJW96A.B!)cBJmG+(g:Mn3/~uLfo3;9lAdXP%(B/m3/}mQQ?O~]]SNjw"3M<H(u0Dsx)D6F6R11ae*_4L9E8EQZhwy2=fQXd<ccN&r?{xx/CFv:O]]LAh
72%u@5j~u#/F+s9;
-`N)l]D@qa`(F&
),xznZtM=4R1qm5eVNDW*,jO-,sb<Ru~BIHf7^ut
c>kEDck_D0v#IK3<hk5]is!!0kcR0Ul^^CavDe9BYi:m^*=eRBsEz:fUqGZLhOtH8X])x6yq[sG+bTmB;Agwp!kPwZA/^q/4auou:n.;:$+!Rs.a%>>wid2!FQ#q(P/1ONVZv/ZEw&4t]t3
65PPV7?q_.GSTS!6h;pFQ-Bc}oC?X
Y_[O%E1t7CII:gn_/d,)^)x$_QE85n<)]W[0
FjbCVLxe!=fP7y#hu1!TiMu6<O&erYl9C,MT?`)R:
S`A].v2{hv_9D;tA$%w
#+?<*Y6sU^W_RFJUSjSB.xEiSoOS^jj28tB<?&EQeqJ>bJu_oX*)cltGbc5YRjLUfIWNa{I5#+kE(,gd_;BA/]J_gw33>4ow0>VeL)&a<{GO%t*AGnxsd(');}elseif($_GET["file"]=="jush.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string('.hk^CG>pI.%v=iG1}uQ4(NfaX0w]uq"gBftf[IUAa<F5!&BS[VM)(9z.&G6o`>us_x+:9QX3>yuK`p94CtSb9?CroB,cey+neEF1FnA<8DJ7>aZ:
.qKt<
sArXp23
UpUMq,M^9B3MXuQfl6]v
@SS/+x3@.s/MZW^K{bEaYbULrZP_su"95WIW$x~1glCT)%plK=IB4tS<u55U-HEC@vTQSOdY4uUR-38JVahx0c
/Nq^wK6:sS2(dT0Z$I3m_HV8nmS2u"9Y8N%|p%sHUQ^N+~=z+^wL88R|jVy"d[i6ylOxdAEI=AE^rJ-("aq&]bjK$PvD.((y!v"!]^=Ryko&XaG00"/zI+HgX*bt$@FpQ0tvA#)y0@R1I?Z<Rv3"H;h1]5@Oo_9@+Mi;jV]NgYqDTnK,m0229v[h7*^o#qx*TF+074dZWIL3%<tL@kow,Uuv1ACHpf:]3Va~G"5L=^AUVGUduHq4/W/l5v+MT=wf(oH}%MhTeSH*W@e$;eJ}F~I21CD;:EBSKg>M(lydnQM]X<FODSczDau@wJH^iBm]I9R)_{I2&_I:C?RTJ8BO^j<DxiTR6oWl:3_L9tn<a
$e"}Rzqwp2l@`)lMo]R2JMG5lihiHgSGV/8.30fp
^Y
r>jR,4t<@oe)Xtgv</,)7JUj-7afI^)OO~feR@?v_bVWx//V=$>}*tuqJXaY@URfQO=aG4NjZx>AR{yVdwN|4:qnC5jd-FO;T#x^[h=nUNt93HLSewrARbG^8NrIrXg[F>2eV2X$%l_Oa]8I
m-cUgE/b.A:8@SkVv3Y+&mvPlS[T/oUq+2(wejO(}H0=&n{uWbP+2+F[5e1
+A,.Zb=e+)i%ks^mA?,F@w.rk5[E3t~eR2d:7wY:4bs"?qHW=:|
LSaShYQ/NKd/c,R]fZg[VxRQFg(-X](h%
oZ2Ve3!7UA:8vt%5WP}R8%4GAd1(I;>T)]72U?ZN5rH<DL/x1_3+}HJJ?2PQ}qBT=gk%lc+kc_E5nBRm*)I[TW+cO6%RK^J;RwebvkcyGKAH=$hxCw-FgJ7uXS]1R>%/@:O*;l5mFT2RZf<A/GLplsy!LP-L;(oEBUUZxVkMZt5mNLEJO$iGY5[h[;M%@&J1hn(l=X8G/6rJ">i!Mi%>HWAti@JjO!`oP=L!tO^Ph$$I8M+,9n.[8:Ujv2qu*y;LYyN9j0mHHv}HA,6Z*DprJ8Hr;MH/r]Vs-QeW9&]kUsvWiA7>tS"U:BWw6
yI!r`AOZ."W[X:f,WyClg*NFTi>>l?sy&)rj68N?oc0s&("J@,P)E;uDd;W:yAi=pr0]g9GFqnA_ZX4W^9_q(tgjvac=;99rA1hiudG
Yl^J&sBv/[%@o?2/8ID:5b_07$xfXAwiw2:g3P=vz:<k1m4g$ZD=y=rDwyqi2UobfvT/*6o<NGB`$7jFiYVaE@wk57<Rjjb*2@
)(4LXDGS_]*{c]eVqj[C5b.lW(j?q|@jE~B;D-@];S_/&^s:eGW4gPBM*!_tL[*x.jB>mm%`*2Pl?5mASHDK2#J;Ov^(ffc&WLM]FohQ-xh<Ibx$f.L%>>jW9YDKa@4%cgvB&b;J6]7tWWB?HI54D"9a_yiGiadr3Rv8M^7l!X(KE>x|S:5:QO/Tk7XXpvaQ?xYa>+B!w2]Vf{r0=0m*JT:>YFIAyCI=?m(HQ|HMp(XSFztyZ1!(7()2ka8{LFKh8~m7FTRT<bdQLV+?B:p>WRFD/&cm0TZpCC:}(P
kJb:Q7^0NDj2;jIUN:x)nJKTq<]K%wtod<Wynul+-jhF}2BcJumn>-{.5=`bN.j)h;7Z@vn`F45!O&Z=v._@&m[f+(![JY<_g:N4,.%k99k
Yv(hkmR+RZ8iB;0I2;6l+(E?#4kq)
;
OZhXpv0$Rgo%Pq}PV@SG?gi=3`NaS<*xZD:k(Pw4jdl09ni*H2ANM9%D(C`QF.S[=o"?wClo?ZHd[t71f:c[k=MJ]G3Lr,<"lfNp;;
PqSS_?UnjYRf`na8glevVqbe8Zk`9!;Z/6[:J@<bPy$DUi4.6K^b[Qu,]>E{M7%vW!*rYy;+&g<Y
aRb]nisDPKlb[Kt7c3uK&N~Qf^(G&t4t+e5kLq=2z`9ql+bRW[]=}R.gQm">CM"YOh]"@
Z){47Lok{a^
q
{6$W6>~EsEBngEyv;GTxV
PX4olk(&h$~M:*DADQ7l$5~,~GGK`+/!(r@Jkf;Q=#%;A)-(<``)T1sk?q-as#yQlN9:U;]j[i@,B8!Jw76WJ0[jpV/5451`vNY2jbN0:jP!GNr7f%
2(;9Q+y?dAJ|%!q=Aq.xC+COJZx_KiZv9:@XN+x~uuoNRR-$Q2$a<nC518>:rem&?uB%$6,i&~bOCq3B3`[[fKIyfZI8G&?9f!Ms_tgrNJwVb
LTab7THW"9ff*^QvyBsO.J8
8x7FV*5,v9@X
FQW`iZ/b5O`3*aR!vnJA,XqHmFqko-1pMZ"!/&F*z4$%z0!taHIjCjD)!@KjHL_4lv?0HTQZ%vhW5:BZv0Y#|]1ha7%Nbm`cvA?d9)^(`:gk9M~AoyVu|E?4hmnMgc59GPJ,^CBqqN:+U_I1W3s<-!9X7xQHW%tL_g<l5p<Njp=ua>-gj*{C`<Sjh1
@_Q"n[]oi.R/W#_e%[Xxj&XO
0uZ/)?L^.Y![JJvf;`5mxa"3pfst8?N.]p3$c;tB43)>[Z>HyT
[UaKZ1jo)egd4XcGJw(^^g@+>eB3<#tNqK
&2$7In+sP:
yW`%Aq>usnXE=$0rtAU5<BOs)Q`9(x9RfZA%sW>}A5V=4bbAlM:i9X
kB"jp7e+u+AHK@b.P9-U|/#6k_qx3&%iIqUc)MBb+8,tBX/HA(F:)cyW21(?RN@fu9b41TI5v7%_B3MJ*kQgLm=,:4zwB+x/
Tt8bJvs{h3En)u)J:?Fv1F1`vHUn=kxx=8+|JY@:00clXQlZ3m;WWD>@/Z?v^_OtQgsQ;Cd3L!s5>~GeGF`6eUhakL1Q:@I;FM#wF<?/w+<cN.]mTaU3:6j/0>#
f3iWv+LUJzQivRpe5vfxTYbe&HB7D^O,O1_fONbfJlM/Wf*(nv]Oe.
k#iwFL@X@7?E*n>HyIibOVz(y1x]}5Yz#;2LraR$~*C9]^zJh<XTIOx&n;XIuFU4KGt?TJJiU]w,z-h>F)-+TFTmmX+GfYh<GTyhA$Zg=S6W`!
Tasl`ShX@=)1Qx2%7;BX36;Un#rB%?V^
:%O]aF4q}f&UU0!]my&6nh8^h<N%&jP<$YnAH+[:X)jh<gd^+R:xsq4O-U{8-I/7
WZ24F4C3f0"8Ow3<$)j*i9UWC-HvOT^_Dwa|Gd"8E,eo`e/XbZoBm];BTl*S:&@by/./jad[N=3L+^v0CIT=1Ygy]Z/a
qdM;K+DZg8i84vymU11sCjg;x7/5S]m"oW|>U$7pvhtL*lM$AL>/n,AO,7+<&`HDC,)7qFr>=y..&eyd?)/[RD2D|2+j+X4,5s0jG(dp`M[=u4N;_,`g,(!0~
&epGUh1YLg4#}gTlDF%N/UgkoAel<Cgb/H?q$#(=F.c,qeN&Hx*Lvx>P25PT#uY4;l+KF<iQwjJX%QX>8(DG5hmqtJvSKQn(}$.OUdQQZo]U_YYh+-T8Hm/RLaD%@qItFS&@gx9UY

d}
>p,o[hDQ>P
1cNfmK/U86e<kka@%)0^,5Q2^iBqRz8SL:x0VHxy^zWGZ7)hFTq(8uCH]u8CFn+<.iG%t%i55IkKI[YUT+1%b")0u>vu&IP@-gJb#T
oC3.*44t8^N/s)Xcqj^Lr31,G4CFpq1,9HjBep3YzZu]c8s+>EV(M_:N/Qu8t
bR[QZqE,",m_IkmT)_S229p%-<U,,lMN3?>t+."dB0MmW4fZ+Rm46e)v&nA6Y^OZc//"uH*?Hs!RXb`;p>II{h]*;<7V>rD:{SOVyX(5k^4`On:7Q.63<5HB*<b.zBf`mwb,XM-K:"{kjrAq"h^ek,#>:(#9X<)sk];_%2@@a
drpPB])r#TNlVWu?[%u2*&BID?r8qbWY1^K-h-{^.N[)gs-srnWD&h*BZUA$P7%5#WV#^>#^?pGl,P#?^R.a}iyW]@Y8
"?Uq+KDHO^?RKRtJ
.;9U7m0O>u0K<$v-[g-BHI`(]#F!HB$hZWCZSuY^j;oD<[
E_mcpsZ%1WGNi^>SJoQ[V+gi2;mjF]0_iX>D[3)/P-n)#XpmAwpC4s9dX7[<`f96BC!#,MP#I?
>hb@wd=sLN3.3qh_QadshMRj"x!<Do}g{*a$MF?<`Mf5NqDp3[@ag2m26!S`YUIR5y<JN.v`7d&nCDlCTo{U^aTM[OMIZ1&s/%dm+.*mRvJ6)F3<A_rWPc^HL*{(~`Q"na@2MNxee<f@kZ8E?s|8.W.C
C/E44ap2Z4"|
H[i_Z@"0^*ulaJWI16Lha[yCJKcX0f$oL`o]dQ)X
^@w*:T)@KjRo*,iaA2Z8&7KF$/+_n/%mlLGS=V;L7SM&p_F#O9R,/h;LJu$`:S,?MERT
LK:g"OXj.q(T}Z%?bS<i37lM5i*KCUB/KB,9<.ZO>Oj)K:=SV&@8j5*k+-CuMRvZql5Xb09Y4^[YuXU+`=_"@1Q+<Vm
D9D=rn(`uO*F4.uY&gCrRL1UhEvw/TlDp]Sb!QoL&.8_DB#&BFUgYX0i)hq-<c0cv)nlj[RijPI4!/b#M[<FKd$ww*tK"t%-i<qBob-S-s[
J^<Rf=.L[+0S+GxW_M?WzA@T3!wYT2}@m1Y6Q.8cbDVp]p#sqvg^3UvlLjV
{dE%w4d6B((p}:sexd530_juxkrHFx?!F^KO)khjSBSlw.DpY`@ST:Tvd%s!
b3R-?B_1,;CEK*HAI2HRii<91^y^b3_HH1qO=1wvpUnG<-L+J`a>oy]"b#oxL~@nM8h^wgjhR]q8f2Xj]EB/grwW`E>o]R(3g6v9uhJGJehia-?pS>h7Uz2PTa?c`2g
G&mZWR(Hi5P2]QL124]Kog+*`gmZs_e~E!8$*opzMEr~gx2<gvc1*l3U7;h[d)M",U0Eq)nqu.FnvuW16r%54N)~tu@FI7wO1LI5?lG@?kG.xBH@y/ih4+0t!&.;:>mK(umx=GM~BG-sW;]2b:d&g,UWoDy
m,Nco&gBntGxMNRo2wq8&`[]&yxZh_rvm[u+FzR5rYU|d/?%[ymu6%Bb9W+xi+hXNSAe?hYP[bFMkj^pe|a?l4Ix,R;"y>(qb/KASdo>/E0e6Adw4<a@>BeSA[a<x5`Hx_mx%hy/e4mGXzSAU`FGLN2sp%:Cy-U9<:)]5~0mLkizJ*apc(C+!|<{/mLB8d[l3}`~LqgLh|z#c6)3qHUPOGH>u/UlUIcjJ14H`-QtAS^1,{+|(%Uz4je>W!4Tl_@K:6l-?jNvJ%lDL=AD^0=>T8v:yzJG<&3cpoBvAdTZ]T
Xb?l9dEYAU~W&9s5cibIeVbhhq&kLAi]eRnX*Tc0L[
kUlM$?B_`Z^_<)U<]JUv]_n`fCLOvyK[n{mbkL?fDvo~N[Xq)DmO9Vb-GhfcvM*IagEhg8F1&vkrp+(kX1&I`UA1@aQrJHngjb^+smH_1nbR
-7Wpxiq:er{H(&PQg;g>i"{>v[C=cgFF@Ex
M>xo7H-x71p;#;`#v_0AHD.1^siHhyb;r4JwvWvJUB;M4I!Sj7rrKx[:#Eq2vb9iRLjJQ<,yD
KV!U[r==^nJo>Uu`es.05ajXO;u`0A@r<;qT]Q$n71zp[.*MBj&={lRMzs_wh!!iu#s*/6a=?_T
j=5kvd{k+_P:2_Zl~VE[r;)cKThhtmNU~AeIO@H&r6[)-RUeLB@KSd7*%@tg/>`P$v~,3*xu#1/4>`d^q@9GefJq]:@t]b?"$qI^][#l=DkdVcxSRz#]r+Fk[+(pr0cpUHB4g(]N:1lJvo6<0tY^uS}dgP#,O$3-v$+rML?1~S!R1CC_bFbAteyW*LA`vlqqi6(>qgmm)]u946cq<:-Jl$uPyL.@6k9^+okq:duWP,S@9_NyH3@PV#9nHeC:mPC(%e?2BLVSS=xmjG`UD/Mpj4qx|?S!CG]1,Fpxt
qS:%b<bW1ojd<BIu=RJg|Cz3flwr,.}am*f8^/TaTD"M5b9F)WbHKnJT-U!9?eaT<+|kzrH:}lSm)6;c+]20_QZS-<@wslO^MjzN[Hb!u%mB6V>HXwS@DNuK1%+OR_cHH]j@a`QG8GtQ
eqBsGoya<t@SAo+<@tw|R+q~6-sfjy$e#s
PfW=*?#C,Qk:Q1R$8700c#_:j%>q&Y
C)tpU&#1>)_;^?T95$,TQ{i,8+6TtW!2tF+6MDDpIYyj^qFAQ;xm-6x=gj9j@!
RL}.RZ"UFtU`f3DqG?h#@3fn]]hu2?f^.QkJ+fZssPF6kJvHAbzL_#-CTM@YvYSI6G~Z=l4^~cJ,^e"Hcw/elj45VmQ>:H;uxm~+DKri2>-7v7;+?j|NHd=ld*^HZ]vvplow?m"quayNJ@LU7M*g}v<`c,oryRebqLPu+hb_zifI)H1vU^dcze~Ro9$xY7VZjWV*d;}ogXU
8m73*e;Nt4-;6a<uo=eliRlF/Gq9LyzcCv?cFWZ^l3VF}`"qn?dW_]z$cK,c*oKgy-EeU8[ywvd!;5
u8,)"Ee96WOkmSr1GnVb941Uc3s~qmj^j@eHaV<zZU.ggJZuKLv_w?a]7^=K^t/5Ffd#&XJj,C6YK<HtFpH28A38W`Mp=v=%*g@Y51tA2QFVk7QlGQl_yc5~@orOs,<uhY7EZl[+qS!oT#x@ktU27geW=B@r=,e5(1vSdNRDRE9kAY*QMrTc:3?vsw<=aEL{_5h4DPJi3}:@3yuxZQU?o|YebWZ{nJ&t-gH;IGx+K-Lhv`l}G10JPRp*[B
J,+%^eh4*g"JDSc1K=,l:h<o|uc!SHy2[s9vdPMlLLEA,X^X(qRJn7wZOav?LBWcWCa@>/^<sF_A*raC*G;?1-nk_Td_TV{_|Ip@sQ/<Oq1*#%?mn]g=uk(I[9,no.KK95Unzgf4syQ,)o4%gD947VgDI]">ho%x4q28N>w3</h7bL,FxmG>TVTa=7r!cBPar#s??sL3.Eu:OM7o/8kjgIP.Y/{=~6q
MxXpN5|$0Z:a")[Xm
xwdh:^N$Ok,]@;
aOUiiB?nLw(m!5+Vk0
~ANT*twkjU<>#uzce;:h$_~(Y3fBG`w_=?(v(9$0M;GHU"]#0p-cGk6[I!ula($Od@z88mAY5j"&P@KW9sCbD>
m6!mjdmEBMLq8Q(mw$Rw^<gMx?Dy7;+Hbx)DGAv4Qt8hljy)RfAE&Z_hr+H7GwefL;<?r2>@A0a~"{*w]COe;W$%!F%3w9m]AGa?2?@g
97[Q<XuB?EYF~a)mk?@)bUsB<%uB87Ei(2g]nH)EVQb>CZBY9;Dbz=w
_8hlMov?Vw_]jdDOZ.`XCW/
{KIWy4-Al%|.4G-PJ+<2x%W?0wUNTqiy[WXr=xA7hR#s$`7Tf8]1hFZ^mC7Y-L_n1N.E+D;93kN-e]tx7X
/:AgaUUp>Cakm#=Dnz;Tk6%3pBQ5b.$y;95+G3Ue@ExJx=8qoZnPIOIb$X(D^B#KOiTd[p_+U5?Il-4oIe,JHO.yF<*j2t_G<6rzUu,/3#o+Xb7!Xqo@k6_k&7plYm
@IUaSTMrOf^n>+.KSyr
,+Y&yH+(-g;2
kwY7g$vYhF
cD</y72XOMxI22<l:6`^nI#S%Ugnu
6`I
WXY4WL%w{`Ng4biLL5aw>;"YdZcks_j<)QY
?D_0#riiMpE[1r9`!MVsdFhbO>5&/Y$#
aK<zX9R{oG^o_s3jmB#@*D!,E+q}Ae^bf@xg@Qv`)3,x3<n>6~Q_E0A!.05UUUj4lJe"x@_,Q64cOFHyM1*z*v$T;>H2e[
;Ju"S
5`t,{y2H@kH+Zg~g`W8JO04`3-CnJ%eMW/0"h%tIu7voK@&3ajGO{
GHC.k!:T3!FqPtZe
>TO(f.`1MhkQa^hb]7ajihTXl]OjN5[+Cuh2eW44Ht+,4b!Y#os
.Z<`Tdp,DU&VFA)YKQ,ARAr!;w]Ir7j66ls)QK+72/^GkH>d%IyRBx0~c#+}n=q]Y|f`DGkswrohUJIR];Un;zRG7F"<WF[s>KkiP(Uem.Q}
r+|NG[euV[&>GZoAofr;jbPMjII36Zgc<x+fmhGG.hhHdmo4vZsi?ks]]*>2[*HO6W%Y!kDp&eRCdP3.v@v(B8&w`I<VHE}Y`KEU?SWdMJ54f1}O;WzRGPve
myCpG.Uij?k0Yk-pKf=erI`Uo~qyOWiJ@#@NUXJesuB^?xk@bYyLBiYcG</F@q4ABo_].J+(ys%z,fwz">h~9Pg+]Q!bU^&IrAj9vur_60UtTL@4P[<a,[w;`"Q}ky]^ILDyKeka4x7YgFbTDlU7i:GJ-h;LBW>S_@$-xBQzkDOE@"4ps|RSf!EV:g0G^!,o`Qx{/N-h
/<[6y0f2mfUw)nK`SK)"zCKd)8Y2JPh+-kg,Q1XFAlDf$=Hw~6lF7oL.HLx"pKcOAIBRB;33(x3rnWTciZM1@wC4e+ty-
[FyP3.bZs@_UXVyNLuk+U>^>9fxc#J0g:jk[ep=Oy/]T-_3Ir6KFG*El2/Ft+PEkH!666rF`yEQ<9YNeWqiTK)Ra;a!viZ/P0;5]RL_dq)bE>bvj2<UNiP5o%^ba;sFj/lR%6jm)qaX!AbL-;C+lyv{7-U{C"FY9sdz[`TSg,6$t&
:wn.nsF1
Z
:])|pm50[`ObgH.;b&%8Fl.Y5Qu_kURGF[Pv*`Rc%
_)1%"Q%Q1L(@Z^*V&R9r
"
.fRFy6L/gBLjC$UtmyquI1f(/u!t?3hs_l%Ld7Hway/.ki]^yiY?#6h<n,t&f^*-HAYxWIL*[pz(y/Kc[wa"nW{$Kuxe3uE&8D5M+PzG8"PYw0Xx`[`IYUa^taky^Fw$~o<@L[ojL-!p0YQuESQJXc.3+X[1]lGpZ;RZ*G&`lLR2S*R#KK[1]?YT?Uc1[Z93OyB<qmm+2$5h8K;J-`c+B_,f3ExMdQd1m7Noo?eCX?huOLlA1`wd:"P?:A%n7:~4s
~9y@mKu;[*sB5[v:3)-EVmPe@,2DsoWJv0aaeW"V5e@Lk.ZJ)2/nQd<sO>*ZoQg:[Fhfe.X-^+A.TXN7!@>.`[97
TU.xBqsa$v?7;!/7/+FS%H305yqyn+u#<{v|3Fe:_G"H[VLx]u*{UU<DKhhjJ@bH2<hbz#1=(8[7agQ
W51Rx+h}]"V/9v@R/-]b>X3PenFR?`#,Upe?Q|X$E
lgAGZ=D2H9FXGV]J<LDtBl;+rm2QWNuerglN[TnY<ZMvD$2,V<o^k4aJ-lb@v,T?K:ldv.GKy97&><d![zp*d]-qyCC,kP0r;{6]=Hx:m"[6ui6[!xRZby7Te}K0_vuV`Fs2
R]tSkPQK|U92>mhmGF0]D;UJ7py81RRiIk.(:bJnghL&2@Jh-w,ak_?(R#gp]9eb8b$53E^)#wbM?PfBa7q[J)!o0*l&}gZBFE+8OSS>[$RI*ZYnJQ[6D00uO=]_kBVoVC0U~D555:<q
=xD1]PoEoq2{^!3}i0>bPUChO}]nS;aj#xa|kEY:@^C?]eJSAGxLIv`e2Z0+9U^jx"*fI%Jbsj_V3N([n+idbwRM^{ZV
:k,ev&Z:F:kG?Nv4}1`sUAJC&4[NrE<g7t3d<2)]}ZuryqZX#V3dMc]NRXDlLcg#=6?sY[hx~%UMG89&R5uCq%.tM%)wnrnV"I``0i;/3[LXV)c;j.t[j:7T*T/2P$EG+jAT4EFkRfwjSN&rL=/G9S;eps:y-K2;25CXl-9Y]C"@qjXQZ8N404=08]0NT!1jZaSQHM,KQR@<=g_W9>GmFUp=,J=-{^d_WEkb#P>@6n6;b)/J//?QV.uS4kKN8n2eVOtAl%[eGkB;SxN4%/:w[aB1hj"Vk
ILaX5qS%8vTU-F)Jo[8Sbm>pTWTGT2y.JWgbcP2i98jC]1%h;:
[`
]BS2|J:Y|1,D.`RW|%Vkzd!B!I)ugJ
+-Y$rimTxY[::H#G00J<SiKM//MF=d$yHvNT^-X]#DE"8HBhN9>#<6n`TFLLmCwd,N:+bCXh]Kb(=}=XcB55_T>c7tOcd{)-c:$DF$)|$GbQ-YuZjF@fE/GlB
Bv?VgRUwf]!~d/,.LU-9tMYdYtJYhI6Lc4*2MBje>VgE4rA6pntz:dB027b9>^GFQ6a}GTOZ]586wSg:x%xJ1Z"kDa&J<WoKXQ]`lJtt?La{2wf(E!7.NVLl,4O-CKtK$p&U[A3%U}6y^,5IhNWgI@9bW_Hb?cx1[-a1/tHz+3r`W"]$2)T*l!tEYbM{W4:_ZT[~S<s??Er?@07@,U>lupV_TG
cMxD>F-ffJdFhX3U}lQIfE_%d,2a)i(`<VKcKm;t{2u_I!w4@1}R^xoZvE-"f6t,,(LQp0wqY,h7M"XWK&<4?+^yVHfT5!ki]7G[yT42aOMZm]YYdk%Ci%!>%,Zjd<S?(<NAQ5&HrtiAghaA9X}G|;-R2x__rLOd~e8m<>aBo?nk{N!Jca|0idmhQk>lHPr5*RAK!
M<|waWX
o*F$`tG:VI0w+Q`g[r^xn]2^KX>c0*x
qj?;8<wASq.6`+rZhxx_(RNc?*}4m,JGvVN(ZonV4I"/qsuDGc=;C(/0uZf9vG-$MDcmte
uV@Umx[!yO0p&]y@U,@!05jW?::`qChXOt!n(}h]/v=5r`r3qKFRDM]{;a
|."JobiS
[|(?Xav56{oz1vj[?##*?{QIe<ye:W6,uL&YM5J0alC:n{bNWum1tpv.b/ObRJo-:@9/d:Sp
.G,_3:T0Se+AzP6Pl9
I!I04w6Gx;j!&Wwt?Bv|ozr0lu^A!ugBHG*LkJ:D;[@(]GG<9NUL6:t=;>?J>3x=Wxi1B@_cWbEV
h4.h
ux[I?t?d
^1C5eb}2$KcicyqZG7+G<lB@/h<A8_{5hk5jtq*>:?]Exl+]:!m,
c[aQn;.-5M-0Cx9W.Q@&n>iQV)<pnRchwoAoH8BoH#N4YRg-ZYTN.#W`l0RA.svOokS#r0F`>_7Fs/GQ?CG*<58gMn)c?uGix062V9Q
:>,>%[X./P0[j[5x<:t?Y1TEQZJNGkI@m?)ojmx1mI.j3!R%<Qy]TYAiEQ
$?[O|dz0k"YS<@rvMA=h-w[!lkg.o@!r:X//>JGL%]!mi_"nhb<
~s^9Zuqp?V=LMuJZyAbbr^%BP%XE5G;y,7%iE%re_kj):kj.4j{p~B&N*r?#t-d
uB39h79QY11
DZ?w27-
0mK<oh
lz6ASZk-Dt-RZu13>z2&F1Jys~KK@%jYZsF$v;6N[-vElN->*n
n2:K$<w6gR!I~2:AW<[K,KdUabn*2PvP~q?F0<(R"ns5~m)
Rb+LI%Ou
H0+7?tFAB78;?~`El
1ws8MxUQVP[%TNqUL.712FSi0^,7:ybo-y1ShAWs+wRE^l<0OU7*bk0Bw3j{uH]}rvoP:~J"fA&6gXbsVO<Yp3b!$,_+jPT0*JP0Utd;N^+8P?)7;
VwUcGO0/Gz??&Y)u)odJuW:Zk&n3/MH1&N!
&ef}FV:U$v=.lweZgb7NZ3ZU7mb6
oK"?3EsCa)E[enVoxi#iCLr
}o6h&D(TvrXY@/(pz<n]#U;m0XrO8(`+RAj=9DzSs,(KT>Y,G;0BrJ)E=.33uQ/ZnL1lK3uW()i?.;Mpc[~S&/Z[-inP~pERsTyTI[R<!kri[h;JY)Q&F:8ckcF9VqxyS^yr4_xR$JY-Ko5Q1g*tgZRj)YP[:8w;-^0)VkQ%qoyvB`aR<viE{bwgMHU][)Vr~[xU^@=:`Wc1D5u,zC[FGgkt``Ct;TRHP7
P_8W$Pqq;Z4{0+9$Q3=.+9*%K%Na9q`IH,[,PTnQU=Xt`m^mwnyejI#|kYb1HFmKHYF7>|=EWOqiA~t1EZhbm<7$f)P9F_2OG&MM)qhpAKrUh&&&ad
f?@,Uq)cY]N77sR
PVzz",UIu7Xym[br[JH]n_r@D
K59bZ^+1$8Rb[@Q>&2OhV3`^m]NB?X%b*SkbJ28wEY|=KcqmKia+^pvq0[x7A
}anW>gHFZ
;1/J~![SZJen@<xdvjfUgP5OUlmyZ#a"]hm>q49wix![e,FLYV/nC*2clm]/X]zx36fu0D0cokOc*]YF][|*!p4ow9LMp=z5Nur`ziC+pdf28P]^d4~j7o+xCw"ddxpd%NkXjV/d#xIydlH2m!@Hr,mxkXq`rS6fIlG)!6c$`^PK{z(rxfYyE@%>l59gKB/A$3iLW`0_#2`rmMBtBqG`bq#fUWpR+w{x{mRr)M<W8SHtSnv:aHWM)"z_Cjj7NZ+w7voAV71?vc<a~)Ww77_f@5(`(Web~,8ntWC?2OnUKbCJEgdnsS%%:g;Z&1-,7rNuP>gx?:"i<s1hKmU8Cpb?MH!.A[>nyG/E$3:@m%|+xJxb~m8f+I~>{ps"P`W8]&&O.P!EdW;AjpJ)F;|Si=i]MFHdN=qBcDK-
WnEX2:h^"*1IalKu^ok{r]R+J*G)BN8x-h>v/4!~3PtSSXkp&
[O<|>xu0J@afN>x~RTQ:&]2|*^%v5m`=AiPsV-UJupme:@TfvzD,DD!&`Qq:n-Y"M=ynS_i;I;6+&i_a@^p8,^]x]jJR%m5m^T#H_>]"4[hUw8I}YNOZW#kum*+JqK5xfKC^S$M"k"qb3Mc]#7j!x]C}a:8)Jn@m]it9KyZMD}rL;aZj,P7Wr~s/sc]mwNB~`v.k,rWKW4xtW{?g9n(>r`pIDSfb=([$eqPR)S"5NmeP!h5T@9N9E
F|vYs
`!K6?|ioB7dvl;*_o@=).loU?SWxMrs_,8%:w>sx/VkE?#gqP&1g2|JiV<P@0cJB]j_WHGy7MA]8Ay8~+ivRt-Fq`jnLwlS$@(MUW&k7W[g@**o$!-5xhpJCh=w"x>Bl^|2Hn_yuz$PY[%JAstnEHpDc$&5oM3m}a54f[lx2=,LWHKMw6!s3j9o&a:H@tUw>,c6]IcF+cYKHg
D-kLYOdbt<l0Lx;RbiL[RxrdUf3~^qNZ<(Dd>owW$gEXn1qOvnnDl+gt("(WcBa>M<NmcL6UHDZ$T^?`RfM94&cTsn`k4iyg0bs[bau0="XdkuseCDs8SE0Jm$/e,CP}[6y*_aoHHKt9#:^b!9a5KfH8B7ithe_F/htwf);OGX[$-%P;X!20YCl3y!GlqR%)OKx*SVn=0G;zsq/q:}mqZ#8SDF6yL[I6K^-gDO=v1r9+K;dfKI;4D0Kp;=g1HPeSVp_C!v_UdPAt@H27>C5[6YbUGZsx
~V[21/3qdJ#bs<F4hhYA{$XB
m~w(KknA9yiuluA0F`f}EqRhvi1Mc`LIduUTxk%!L@$asP$!c=LjXs>r5hThxAx/Cz*gcziYw/P
q^GtZ<FdlZ<]iAPiMDZ;v+O5]>PzuR/bu:53%
cP5J7*^Tbp4Ya$80(Oi.2TafbU6q$bVf]5LTf#VeUp_F/tAhEjnV.wg~-l]O$<oVvme$$/`M.tCjsWAjR76VfckMMm!AuoM^h.yf6",]TO%i&b%-I%k(/%s.m^[O(T3AGLTr5>?oKtke_=B}+h!~2/m`J"S&(teXZ@8V$`d9[7.3GC6+!bm>7yxB%?ioo-Z*p0A<(z&|7Sw^D*BvMz=noGdcWOEqkP5ryf-HN_06`k>bsBO<kza6`M_OPmEWw]>B!UW=<l
rs()0<l^F-.0_GdfE6YBs9%3!0bKN@AEd?_!XK|)?;c>!.b233BQotwTxuun-wb`M)#AKOjp2:p^luFDCcttKj175K-bKpu?AW,oi%;PSblBo"]#mKG6(l{wEU?-iHa8@sRy7I6`gBZo[N|1@!k44db3Y4Cp(K
#Ur-Er7MNa,9Lr.dhh#/fBEn91
cVOfGo?6kSJ_$KHwC]+em(hz)f7p/J|W&:NC.gI,OB-iF3_w2K)MKXS*46hM99PZTK5JxuvXRAGi!+ZPccaf,,Q7A2@GPk;m>_04a7jA%h4L!qHugI(v}sb=5`|)cADOr;;]f_a!G_;RYSN)XnjtbMBK@vH!$4"0y5,l&n|t%hq^#lWBQu7"<!EsSMkes=jOM>7&]^eS&BatB4P6_Km:.wjv!cXIN#)[ZF:HlE-7RG5sO5_:hF8Stu]xpa2*65kS!MU0Gc|a.@Sb]HC)Y#/Y
qj,oHB*0?`]k,^]ThNQD.x3Ku8l_DTX$.6,jSrfL:vh=gp>zyC82i}pnR9BV;jBiZ+z&%K,Ddi#$srcK9Lhg7qqWQjQBB
^|&}r%Fy4vGH-RtU]qtrd}WoEBv!W"ck(G=nB2B>H}W9K*xi)|F>YD7|PT^j*2qIFA2/8Xp&2uMZ(YTCsN)_^-dX0x_8YUuH60Ls]6*m6Eod8U&:"NL&f,(<%q>E8wC$V`]m%1+K]TT+*
^>Ldk5PUSqbC1vv#jd2P%k)6AgX#BjG`2>huI}rP,mB#y+WE@o"yQ#
_npBL)RU,$48-Tp!z]qVZd%7}@3eVH+KB=UwZJhf`8o]cA|Nln2O09o_Y3VnQj=s_6{`x6F@#Am>~da,*F3[v>v4wf#buy}O<WIP;gDd;i{t~h@QhS}Z?ZG6<M}54u/Ag1i%<h|g)
L/h[8$["%"W@I"WbZ0?MM(x(RR3j3$tH=WAo{,2ssDYkw=2q?CU/LOV>A7%g9qv2`7#(_hI3pw}NpT1_EOEu"j>N,h%f<1Fj)5;A-GN]U+CO?,AR@%5=X/^t`Y>p45c4o.(5z)sGq=UgG0$wjOIXfxnKokcVr!{3lsxRcVd&{ak`B!laH&(^;NYQ"fTe#4@gY#WJ"g:HboxTNV[ot.Zd~DZ&BduUb$82Sv;CUSb3VQWr;=@D%4yO*xZ+^@D%>O`XdlJe_WK)AJ|&w^B9ue-`&1LoV`D!P!@cLwD1lN2j@x[]EqUfCBN
U>f?>SZA=W7hBQaO^F496h59P-KCk@A0]C6$d8C.G@g&:>8jpTv[*V`"rVxeGo+y1Dj+f]V-f"ypi&^g!BzDM*XPh!C,dp0l!eCACdo.(,BAO0?SYuKPjcVMF0@/~f=QcM1hJL"tp8S"dt}W8a`pie}pZb*Mik-*sq6;4OT!N[ohpEM1i#k6a&j9Ihwn8p}].ca<qg^,^2l&,qo57t@KR]{8p$|&ecP^Bi5h".E(XdaOHbp%q=9Hj@xazOPC2`y(%^!qDU[F+c8cakba9qB&QJ)"T&[g:xQtOlJXbZM(nGe
<wmBdQIK0]Ad*iXqsh=hoeL6!xAl;Ql,x-[H`jnsbBbZwikc/?hWmw;`Kp0-F6.7_S-xoGf&(5UEiS5x-6QsYI2EXg=nj.4^RmNM:w!jZ$VsLw@S}O%UY7|AWr,4+tD+`TFuB*:=bQy)<k=5]Uv(y]h5l:v^7TYW6>EjDNG<]t{DO<+$"<$u>B6gION+vf>3>4N>GR.ctcepE]OkK.nOvJ2LRPs#g`:lgTcQ[;.?/-TBowR72&}Hlagee=teGLV1W-`?Gy5iH2Hm6R1M{oryc@>H-FC^cf&oq)}$11-6UjRl5+JAe;a?Nk$<2*d@59k*7II$cR2VT`ESoJt3}b4dEU+lhnoduqmGOfjM7x,))^G,V3STPL_bjODm[tnH5vwlG?g&8b9BH[HjJ&K(x[]pZhA$m"^wN7n+aFUvQbLHDtw$lssb76.q;hGoNgJgiGb@ICSKOfIy>nCT8>1r5Z:K]LH4N]u)2=pH2b[`*K.nY8Xe_YD^S?n
AS+?bbDS8ZJ_i!5<&"UCrt~Ed*eS2S|;f@v!(YO[O5+ZkP@.o$v&I4b_/:r?m-L3Z5DqoEO9M4C<iGaz$Cy"FJ(+f0
M
2"w}<;K1Ff/f-S618eUR8cjCj.8DM9Mwk0l/.`$u>KFV@j%>YBriO}^^6,jN?<&r)H$]h.M.(}0VG6%*vgdHb;
qnDA*C#)jGb$$?bc,kmFRe@ikXa
<%+OG$Y2]&3eG-/04J1,9%38y#Fw,B/TL=Q_g_tGoUvwT)pD)7nMGwwE&(vr)Ze!L,#HE_Xlp=zyX^iW.A+Ydgo6Y=.=y/7n2XQs[yevLPvF{b;^mgA6m-Ktr`~r7iBBX%U-Ai0%$Z9:Mlet%-QcXRQ0!
=5?"Dx!qDeAJw[S)+dA_gBM0hWgB[9pw`L6b<@%.Y*15qeEU~2oj@41O[ZVCsIC%!SYGASzoz10SH/L2%*S
%AS!#y@<{St7s@_^bpC_?%-,KbD2@^sioZ>D1vM)#ACKMxT28ie_/*XQqtnQZfXW$_J<_#<"t8zx0s]_BO~
(*2<-O+D=[er1tVvaj@X2cc-9Nup6:>syOY+`6w1DYfSm7|iAw$P/_]tFoN4)?Odd7HnduYR8g&9>1.mJMmV)sgcrs[@vZkGRbEAL28QJ&@=WW.uUo?]x@agy7e&s*Fvkg%I@5@5g^v_CErfT.VKx@iSU`=3;&GRi
NZAaFxSiPV`WbaEifj#K~lzd4b4DZbvH
l4cDy:&=Tai{"^O(@7tbD.Wr`!g%[3iuXhQTjlQ#Aw_X7fKMjq`mj^SSk;MLpuV]u}S^vs<;Siuq
YZ~.M`"yw,K+tNY5+o+DXJ31vg1Z|SQ"6gUV+"AK<ags"!IV[*:&+89oK)boYweuFj5&L&Qr2e%yb7/Np,&$2CRoiD*Ly[Ve4iOh:rn*x@K$QPvuK&=Tz4y&x%}Ixb2/*jBTk,y!(E7@DsUi`vbW2/xvp((lPO&-,+Q6W2{<I(2`%-ojh#!/,;1!
ABf.?gEpV<)L.-(0bCg*up$g-BbU$zlVUGyv8vp.-Gp7(;qB`b>n@|%km_8pu5WeZdR~e#
8lE2Dlxs}?k*f"@=G$&Q_M/0l+UVd"A]QI78YopRRH_/f!k<4e!3VO=3y3xgVBzk#m1X+Lk/De4N,-@V>i<(`Dkl@1b?
5gF%_H<0PH-$pEar8K`U@m:c;`@C6v]-3jsFy<A`(Z/>DP59o/wsQ[h(9~v^=rkl"a&l(q?k)%*7(QWYtwSlRy>iVp(.I-a6[peOX5wWLn$mfa/#-?,m
8$dHT=GPdal9H3&HLEG]=x#hsMgLB5DEQ0K+uY.u+lxEgHui,hKHH;Bu[rYFGM>WayNG0*q5wmo3qBRbfB~NHCT$t%Z[L=iy[/7DeJr.]A|
!CZn4pr3[Wc)$ZkwOcUWQV|5H/L$xomPf2fBA.L5Pe*z#I)DZ0q&4RdCpk>7x5qxK8E:G)#k
cyagQcC5$L)Q58?0uFTK@raeyd+8g,uU.+t~gnPwm2T|J-!YSy373?C2fo8U,o_gD+Pse+.DkI(
yG;dMXSMEh-=RbSiQ*:GPDs[CZs.(Ze^GaC(LMGB&(V&9EI,!NASY%w2&Fs"yxTGNaWl[lJyy,&&xY3w`M5q65<}-a`BAiO_)[=~j~VX8wAKN,KL`z_5=,x!3?tq
}eF^eSB/]tzj!S0s1D~-DGc4io|n~qAl4z$,~u+7~_0>-Hr0V6bvRJ)%^8l[]b<])%"K2L8T/yiDq=GP_;HEc""@G[{er4{N.N|m6Jpkuxh#`TPP{ZsrOcS<*
d$pl_u:It`p,*O2Shx]`,v9c`$X
)tc5sa-K;fH-bh-V3O_ll_c.Upa^`vx&j3k:H2QMpT-)eRq2eXi6o,rS,tcqPMvfb7
)VHsa:!@_B,0uzFaN4,K,$")Q2uQteZ/(E>}SOc
`yxz1PVX!2(%Bzu
=QxGiHyhi.wSjxLWw@f57.u*gZ8L0{>y%vS4#LmlugxnX5_w3p7crbN(mW5#rjeg"^rt7oQzG5X7Q*$gS$-h!Dp?="j?fmR/chaBJ_5!HSQ(2AG~sla9!Se^ct<:Q/,;A^FMASmm@8F#9xB]EZrb<Pg$.E`2C:xaxdRasr%>,`yx2q(xJMR-O]*&LjG0g)Dg:!L~MRc&IV;2RCV/_=P[7l2>j;8]ug+lj:cK({xt"@Ag4|.Z8;*iO>R4;3,gC64r<K(Yu)3wnbqGFoEr!-fd?^INxgCTyB=3]O
,)4_Ve>f}xyNZ;K_(2Zen9Oqb5/=hL_Z=tTM:9HiPkunMQWF)E:N)8p02jYtwojz!7=LVnn;h!nSt=WI<&M7NZRb;!Es8F+!rPLT^)2IBl8S|B`5fM1+[t)!?;!^%yCYMOLqB4OyD;n-&CH;@BOV<!?EyKj#"RtBuEm9;[oObIwrfTO0?1,;/M2qd"p!YW;V
c5Kj<8!.pvwp8L`,_FTz3KVY_m8+%&l7&*ZGt6.>SSK>s]Fs6ud8U]XPfOq`Y41tU:${#;db5koh89?}F>mbY?
HRCa~:|p4tJAtwi:lpQi06$#-LGI*,<MddYJXq;r$=6(2Dz-v#]dD#KEuCg<E7Vu$OUD!d75AsyV@
@g1c@#1@9.t$;4
:SaElSCg#`(8^D!PU-yjrg<4G92)wJxQt%2X<$:AvpfAWd"|oZsG$%l}psa,
[JGe01mO1-vHA>@xRD(oT0i-1!)@cd1/Pin;X/rv"r8#.9.wb_)_j)zD)J?!FC`E0.6w;aY_(lUG18V2i*Vh8xE=~Z&4I6l&f_HVDYpHYKo.e]bjF,hpS)69q7qR`:{&d/N!~uGOt7zK@jh3<Ti1Jy|,J10o,^B;0;}!vCrA4a(Od/TGg2@hZxi[Esrc@RHK<&|#{3#q/i/m|6mid"O*4B?r?lsO*S6;U
H[j6T!LcWT&Sg4vK6//sIHL+w-G53_+_yPUuOgMAZ04KsT&`f>
d*bT5[lALCDz&%5be)[#[<-rR"!=S!.A(DRjH~Tu?s:c0Bm>-pjeD/vemHV&5`<YV[1_F/9KveYM6L3y9y%<?r/7#l:VkEJG*}>bH&-#7u;P6b)gDnDzLFC4BwVk2fY*Hr
z-gr<b$m3
#<HQb!=.^@aY|/1s2&:B*H6Pr0EO9Pnc,E2`,$?b{*d9O0?XEh(L*t+PU-hV.bf
!cQp_Q|DQ(-AQr:"P1#dp(|IMyG4F,M_%+p"xM#fD`;/R3w:FO"%0J%WX:okzT>Q4tQq>*"0#rfATGHGi]yG`L~b4O..0h~L,<0UT?3hh;Ty
ZXtIyE^roMz#Dcp{gc;Q(`2.%i*/hI.rwxTzw6YRo&[d=pZ7ss!!Q[ClT6J_MsVRy|dwCc";
w9ss3L26:hM=V`Z^adV1o4ph<C3/8P@0kkFtVF4L6Haou[IGR(@:KwMpZHK]&T{@Zix`nEX]o[(<q
v<>DS:G9
-8Shc4g-nWJ+Nf!4OJ),ad73,X?pZSPYdvkkI1QlbRMwiOmM">ab*xoEl|Od_Er8Swh!"O^>ESR00P8Gkby)GJBliWJW]4Jp
-hpGuQAa!w@3qacIULF#D0TZ?!}Z?P8,#/
_qrF;zm%WhWXRV25g=S2?}s:>WLOr[:V#&hB.v
Wc@VvPGBo?^&4mkD.5Ws6<l^iG*jxgDtycnHAh?/&pnLMTSTc+TE1jDD4Uq/ceVlh)|BgIXAKy_UDA4
y
9HQ5Sc^+qv6q-ts<4y*It=Z%qZ|Yn
u#ruPOo%Q50^)"#
J&+
;.9Lt[7q-Bex7fQO4R=gHMX/+t`!X,KE/@M&"va`@`h#C@N*SM7A^RD$VfP3?p~]OJg$!?g<Nr<_"/@(}*y!AG*1Bl~G%<eIE^_Sooo0y78D)eX>K5`f0x+
aZIL<s)^F@dW?no)v*2AunU[3hPK,1YfXaxhsDs6/r*7X$;B-</rJM/G/M{QYJm]bqA*Tpgn{+w<8dx0rf~K#cqQ5Qos>(1O=Du2=N&2E/JQ]g0!BSo
4Bq<JM$]=9C9@3w=QMr0@gYH9ga/OiK-Iyb4*OWU2cRm&PLBgu|m7>DL6<LVe)Zd1..-@GDv=PX"C?0P6h0;z]KFUm/.^&=O
01=D8On6oIR:n7b*RlcAF!J-1kh@N-f$%eOUH#pw-3[bJC<PgRMZ#b-Eosrx;6Zo,
PQBFE_.B6B7ttKFV=j4|%8dC#wEgM"cef_)&@]&aFDCjCv;5.,Ir/lsg71:DY4kF3IZuV<9|Lyar6Y;j:,l^+12Z:h5BA-5U?Kx+@f:mz%Ed,;I3Dohf](An&7";7XatvVh"GpxDAqHts{vLyy0?dgkxn8YI"_"Up}WJX;tIsk
fFiKp#d,}erHT#Xv`v+GfkN5ZB2NrE)7=!^@/>1i%8t^mmyURUYUoF(P6RYd^0q_Zbb9BGH6yF}<U)eJdlxuT&?goIeysPpAp;N.p(]8c%aKJH}@Uty7aZ_HcUrr.;8_ch0Gb#3j<0cPV154j
bj~,!X3fr)t:*87VT.H5[&Z-_W9[_v-%!UE-3:UVoDb&O4)/:WnN/-DnxoSj9(,UHolFkdo06-1j^y$8f
tI:F>2F;L`:Kk
xMZY|Aq6`QFdi.o*bdEI3<0I&9Nd=xqdNFc:s.kU|6z]/=(EC2:ft,30o,z2&:Ly4/:3j+FW00~BniiXxQGz#/#2$:Q+%P<#dgY?Rp7MIt9kF]XL+NtuH8=$8Ydi8Fb8>Gu?cD:8`_T3.;AS,ii?OI^1.[Od.cR6:qs>7bnpR3~2$D[%<[pL|bO1bv=#>hL!n.*?`ZsdsEP2)gqA62Muw@aBwRwZBr=M}PO[6=vx<w"2$;bV)`9/L6]SR7-T#$M7ZZwDUp/k!f1/3n:&|CNRlsG<4umVX
lrb<@mAP16)VVUqLz+r)aQH
vf@m
@9A8<.:-_b&Y>h;qXH9:_Ar@i{1wS1$
[uA(pVVB#Qk212hawNcq_(;Aa&kAfmLr/W-xVyh2YB@3kUPQD@&t/7L>MKN=#^9;K@-mplhFo5y7Uh/c&!][p2YF0CYQwW5&Bi$b;GeiO1YdG4A
R@8Y5{KOKy-1i%F2LXfis$:[.9rJTzkK)~t~I7QnDL&=HarMMC]SSa1rZw^KW-XrAFo@+Wf54Y9ve)1X]2fYcV=a%nR$ZN]<t0DnoQCxW|X]l&,4Mvo^+1^xcW=rGRdt[01R.M[lytUWnw2rR@+/F/8"`VeLHp[N8KyU+)Vx5:N$xn",a8HaB2touIxBOT=-v-&m_ZksC_Qa^FtMPmYi@&%GeZB,J?J[47&&A*x$RY1J4Z/y9^&QFbZCg+c4NrNusU"[cWjywk
x8lQSI/@s+W!?Hw^id}oS#0&18<V`FDp&(ex]eI0qKHYJG?Pf),QekI1Y"%m*N)e%"4*hx$7GCC/9C/V]?pVSaaqaVY(]TDI.vn`OulqC%m8:]bOtg;O#)d/eh@j$;6)yVDrTG]0+w&ShD_q/4}sGhX.vuEeBO7*ptNl`a5Dn`$C~C#5_)UDWBLI1I7t]kCah+?Y_T=<X_=5IIH&u1B6F5mBP8shtN{,v+]c:m6gLe5W5E-sH%&<3v^$4fKP@*18^O?xZ^#xlgDF0xZ0p@2^z?`hGAd2NNek.B;uwgR^KeoR%+o9
1:2?E@:Uu!Kx7Kr6bv/t;x08;p,C@hBa`)ddaJt%Dq%w^5PNXh*g,f$m`ouEC]+Yv)D&6)vXV:Azrk[YbR?TQvNQ-o<mYUYItVP_%;SC!E!~P"]/)YLr@C4EHIe]@MtYwXce-#J8.8]9+1LS/lp(hgV4mdwzi"%dT_J2L+RHrbWK[p6U0c-7RLPc/r;#<dS_#1Wjd,kkY11CJ6oc&0i,il1c>c,o3qe[!k$Hc-Ps,)!+DP/;eUk*`eA)Yof>lvK>U*<Dhh_T"&44lwQtrr[@C2@mu[Ay"FND,4
zA/ZV6I<TMY2=2NI*&&XY*xjLRu0N%dq_kepmh>VtX].vf2.N=)+U$G2Baj9Wa|xTlZsF"2>Wl@xJb/O]e^-</W:r-;l5.)c#?[x=fc*ZOafB,92=Q_O5.
ZTx3qW$hn9(_xv<7o#T(r9gaY]6$9NuU3E%_sjWBh-S/@%`MAdi!E#8vg;VJ,YO|8|3yO_<,D<&~Onwrb@&VX-`A=*ctBWS<z%D!Zw.%"h(N@p2FQTL|j_5rCv6gi@/l-pa3RqJ(*A2oAz(mlKM7Rs8mJ@%.<xIe#S,6n(WYt4dfh=7Dd|d@R#Q6q=-4-H2gUA]Y/Tus(,qS)oP2+4
-RSePZ<;S`mKK)sinP4[-23bOKci*4Y/J;@j3ky<2XEqTVWg>o=NK*KVHiaW5Z_O!y.:zbPFZsv"<["s*2;8.f.dZvIqR/i&x4RZ;t^c;z!ZO(,+{l(BVr}@BNchE,SE[(~+o@]kGn9>BClbxq!fhvaHs92Kz!fd5Xpd)qE;CDeP@Se9Er$O%K4k0&S8fif(WQ02/:S;?h~qU>|x[.[3t2do*I(F`?28h:YjeRvU%PjYfdA<N3C:BmHFQWKpP]t7G]VV{>d/JtsZH*lVK*J&}SME13!Q;]JYc6?>fVgRp[/wRC*7Ryu#[h2m~)lwgO#L.FkNvIs)M.h/5:]g6!{ZVl}v
N&$`7D11
Iuwp&1K$x#;/MYB_Mq#f_,KyAf`bzFPh]=(VPL[Nb^e"l=FG[;@6[j7X5:%0_3b54d0<KyK]#aDd0^cRA%cB&W*2HsjOE3)C_k3E>F?XzWkowX1Gqwj&%WCk40cD:tK!,BeoLU[b!aCmOZp;+IB"LGE=v@j1xOU&^f,m&-UvT4zG^oJudSErb<,SoHLht.AN/#TE-;FwP@PW!ee3g9x=dF=C
<DVF*0!%*3.2%!/#:yETCi
<g`h.y]WBGY<mJv%(5<qM%!c)`-.r+9*8sAry/0(tqUKJBHdI`"mwhIn>42/yq;X}HzbdwwK2]Z/;sIfBG{%>4wkFWeRWdxUcp`-P%LID;|]cMFqk66AsBOrKHvFrk7VZ0N&^wMEO4+Cys;I1
q[.[NQf08GO1`p=(Y70(};EA?UG!H#R`l3Teo1K<fA_uu>G02Oz$L75U_Ttg[);n+"0-1jrE6"qCvKm<U8W(R"yk/<UIwhX+}D,+ln/Sy:Zd0s!;#/+iK5a:,ky&oWL3}q"NpWjC5WnNc#_19GOkN[?
@*d0-ku052K/99./!30H#Y!v$QDI/Y80@sYj]:m]d*[d~^48YII2:/z*&#K6fRsJ;)[%pygtz:V!u$K@Gi!mX`(fjsQ<Sl?swT-E5Ta:jrkP/l,H&lC21;.^rN](<+vX2>wL-pg1PPGT/!
ki$zu4tOXBN7u/%=/0>4aUvfwwLgQQRXRu@o;,qK`l&
UEtjL4JO&7WO1P?Z9
,OIm(<N8ng_}ZP9yuJZ0RCmijLQC,Ewf8K+r%&6;#*x|94;@3AD3-)@qh8wgrm"YF6(U/F+<sa-<Ceux4,W;wqYm"Z6LowU3:Y4X)7nJ5a[<FjCiWj*Y1[&6j)5L$*lN#:&IIQ.k=V0Ef05KybwlQ0n<9bTaA0*:.u`&40;[0gt^1rE:KL2&4qhDp^<-Ce04Qqd}v$2zy,
p"bTESK31/GFRlK)H/,cUgQP%vnfZW,<F+Pj4"h+aVi6BWCI+E.u4pLkHc,CIVHAWH}Ts)Fyt:6!PTSZVMSS#A1Yy6*?`EHN-4!u#U.p6ks--cm9+K$CKjd<(w{Vd;!o/+)<FgU]Bion<.?;qq&.&9/o{tATAT|0C$ie_uY<AQ@GcvV5@buCjEsVdCbO2]VQ(RnV^o6;pE_Qv-6:$EkLa(B$>Qs/d*`+o_m6gbUZTOlb#;Zr2SG-QVV!Hu~M20c$xLYRfZkFd;~QTU$eB!W%j>xak9wCf1VA"+),]o=q$hl(t
)%FMl7S[^cbgRI{l-[ZW;r.W5WE[5Di@V"us[[URVZKmA/l^=1xxzC]y~VhIT;LpdrDcNMr;2&{qACH<?TI5K6`+NVogZg+%@y)E`S{Dx)</KP
pWd/NvrF2m#Aqg6n_mYR!}5*]
QKd8<;D=;6Z^4X>[uehjh:;uoCBd&:^tgoCu%&y?q$`6TV8"[W@
$r#*]m[_1[4ol%bkI{g"wi>[]bnXt@X&vMJx4IRjT*=8NCoBPK?p
hn(WFC1b$uUkNY@0Z,qe=>=X3^|Ve"Eak0b1|Cy%,&)F#i#1W
C+bK]nKP|xg[>BqH(5G!*F-5]6R4;1E
y$V<<rHX,,iR{@D2StH5^QYC9<6V0jN9THz:T,+19/ZLM>
x*:&aMU1q?lS=Mx82L;YlQI]=c<pMifW6cGG!}E_],h&;gk9id>9L2I8dKfPi:E:9=3%1Q(6CY;zuEC!/j>L
ivkb{s/^wi^m):?:mA"G?&|4bJ,P{]xN.1**l+|.&8ZPeE^t)(G"OX#@#$0>lx?OkiLwQKkGw8Mpln|8Bm{scsqIhk3#"k:y9K#iRM$UnG]SG`G7zhKlk,2+"!*/J*!KOOx5l(x9Wl%i=6|6vN91x(t8Zvi_i.@OeG
`mK^tebE
p[ALD,;*(yVIEKO80%4S|=4lePHEp,#?c2KS;^!bV^o9-LaW?g01X):Db
}9EJK4@.Tpho|;Cu&8{a@4lTxlnKC*3_+^W"iUt9&+eue!Tgaq0]0
};AP2FtiH>YUVd>/3$uZKu)^o&:H7nqgmn/N)*X5a=TDLBi1YQ=/zg;[@;TqXO.F|q<RjVa-J8ZD610,P*j+}e#:
8)[Oh`IEl1;SFEUpL:%Y`%;7B:)`a.yv^wZ0miwH7(*y4Lp/]ePffr`?Ns$cqxFiY]V#?RWF*~xL.4/x0o*eH608GwV%-QLiUc2{.6jZ`c.i7[?M:C.rZbEBnkY8rU-iI:#y?")X!LCGtgjS
,1G[?KEq?(oNQ5fP6%n
l5]`.LFR"+9n">R/[Z],Z6lD@?I9E0ZaT?v$rd9>xNW!OORoK,P$F8xC$,N1adV2Wu.-.3O+A"~N.)+sAh>M
v`t|KkIC7{TO6OUQe.>X-~gM!DBpCqlEiC
/AMrBg
m<,VeyfdoVGVQy4{Ow5L$#I!68yCo9dqA0$t"luT=}Aa:q5wxuPW8UJ)"ui(2gU<gU%*jtNmC1mZF[Wq>5&UJ72w+?CcI+EL<"r_
soasdoO/"fUVxl*JB5N$)XG-j#6:Y2bh|T}Jn.qMG]/iSti]wB~nZemIyf.OV9P<`1lJZWPuh%)*dY@5m#4&R8
9b$M/UtBt^@4,_irD4gd"r_`33gm$8`%px>oIJe,wy+CBTnMU-B5-7oAi^12fS;?=s^-*`C/k[C!SxKZuf#Qr(=jA"rMR#YcZ6DS,xP$ZdK<GEUv2ZNN1"t=(!s6qQs+3^-SwGlF.()Zm=_k=+Xlwl_qbW)}Q!q]X|fiEKj2Fl9dIZW}0b6]sw1q*p
5u<jZUq%T^`cIF]2}
B^h!cBF7/j6NapRtBbm!n,,FsvMsfYvV^0H.`<0(*KN]3LUFU6zUI0#<Gbja`t#Z>2**-xA0
?2><LGN%RyS*-+f2o7/US1Ssbp]k`mdE4ccne>EVkA7Im,d0b5IV*fU6.?wqa&"qX^yP.Vjgqw8U#S@9=hd#;.ON/n)2pWNm[TkfGPj<Dl)n_[o$Sm=ZD*U6rbQiI)%fWe
z6=n8[#JC]GBXF&#-Kx,04>:AUa7]Sk#}WbV|ir$@d>070.lzjy?FeD^([ogHwK/pQ;pi*CO)gtlT?(*ANViCh:wYd`4fFsO)KV5gTL(Z*X+";xw-5%>[[(Bad@VU_7.+_=qMR[Z4KD.3pAJBudeI/a6EV4Ij)o6|T0<%dpn
Y&N5ge,p@&iVc#L
/!h.SS[P-qZEVyruw_=Z>rZUqhbyc_"`E/Z+U`[-e"([Xt;z.aDW
++t;ORS]&qK7%::Kh$Jb%.dKy+7S-`FX@bTm&_0`k/b8hc[N`U~FyhX4rbjrs/Gb9!{llj1d~8c
YXvdEySmh$[pEf_<~5P.f9Q)0!l#zBs+*Js80"!lnJ@^5q,#z;FPv"sI{4"xsdc+0x"jRk^TDcUTEgI_4t6aCh=%wDBgp1L[Ng3jM2CB$lI*Q>kZ/:_Qq&=2/r:=EE_<3h6uX+JMdD4QI:@ML!ConXxY{4[oHSd/NI)u8rwUe$z[O#.H9xG*N?l=@#>xq;sLuf9__H>tfmbN@TQceD6G9PumJOu=k]&/%p}[~1}mhK6;nz$I}iZ!]S21&t+"d^8WRO-t8RTe{_ZRG67%kNSR>&+X5_>j)!1!3KD_?Ci`^rGo6?06.9@O<>)^0N<jXZakSjsy;
W$]c%,>S~q;i"Y3b~#3
H:f.cTc<Y<i81JLdH=qvaX[b83,sy68UyCmBFawqA%pgeDwwAF.
BWuG+6^
2;)93B(sRD-.o_N
;)TB^77tm<w4D9lS^qc.7*h-VT<Kp*6&ou#,8^?T&^[6oAP+_hV@lm`y*,<W&w5_]8)X@b/Dw#wdbNHo?!6TK%g?8W_o9_F=r5,^t_fooh`%*>nL+UWW]/8#r5fb5CVahW]tpg;i[>"9(SGR4lEO{Qs>s`NfSgT5"&FK_#+[)/bs|^~U~4Eh?i#;rJ?ar6,Kz/3w6$p9U=Oe]SmnR%~aF+^Xsuu<u.$=t(6[=r[?@aDn0mv;?a#<jC7xM=
!B/AyScSXaLH>|1LKvWH8`h7x"7,8<q&Tgg)f2q[85z(im$bM/$gHv?clclcOWFqgl?OZ*Mg"X2KF$cmqb(l?zJUK*[tC$$qER46v,jS[*B#h[!r)Tn1jph%oAlovRS;g5DQEphSc~Qu:gVA)w+xwv3wjY*@Q+F&3PiGp7$dHl;^5GS?O4
ieSLtU__:ZYU?m-vL1UxGJ],t"I*:*+C8Wz@3r"Rd.`*3U{"%lDg5L6(s6.p#mT<fClna^A
7Jwf(PRUt;CR9[eXk1}G8r7&D2UwiT#X>MROk//hY7vIlTO8cVj)$l.#U4&Pd>bBudAM`2]x~:C;aX(gpoYj"YF3u=G>n8er>I>*[+BR6`qNnwDS,uR^nq)-/wt)xZ#`#IlnZ^,(yW|K1.X-uxbQ|4/1h>Ded
<E,`#giseo+@ddK08]^cq73PR;Z^Kai6PMt1&<Y`3"oP~Ww"]Qv7oE.A3o4Z3o91Wdov=wFpLW3Z`u>8hk@Xb?r,*,4=zy9y+kI`6d+PLtov*cWl~"P
%K%Cf"pM{Z-$3(}o1D~)?mRD`ZyKE8jSKFlfQA&79Q~iIq:kSNMj!)hc#Yq8Mw`.ea3)GG*ROH!$8&xF,Z]hZ1gv_]^e9Bwoy7uc4O2*zqG)7!Qq.EkE`uq)6*cmhT6N29@K4e[%f&mmr/u4%p#XS..Yr-N:5&pfj/%-g$U3p34pguZQZSEa5BhHM57C&K7;begsSr*RWLm%YeG)Z4h"HN8II-2h+@|:0Hdse$}H6fK6s8:USoW*|bw"J79Hlsv-9mf[3<FBDJ&V]^YYsZ]>yvw?Vo.g53-3zvy?
:>B6>m1E^&^8X3#*JH#fD<=10@F1mUUI8~Q%[YWD%)y[q4U45hB`Y7knOwJ[e1)`
!E4vSWL$@<2Pf#zV!*I4X(6f;9&<@Nk>J3Lxz&4=?@%Cs^<Q`Jmdo3+1a%
$38=*T)rhirY(RCxvFj</FhO
}s*Qc^_1ij?/kGq;Cs:I#PZD0uXKr$3`%U6#;y{qs5O%nUKK`U+bo.A1"7~kJVir>+Tp{]QX|>6neAR]>c8PI7TAE#?f<Sl2C<
woYR"4`$[P;Yi!b3#W81+&-3248FT9-C`U)!%`KSLzZxa_QR400Y?"O..T0|Y++[[A;/>}ZBC.^oS$2,WR
YHtKw;!QJ5;Dkg/<r%8hDgSM.qG(m6tMoBK>X5<7{(qF~Dt<W0-3C,{;Ynq%c3
B0J0ZDp9v]ykh=<
`"O~:ow+iWG-y);S:Y*dORWxBc=Ts-^{:5,ZLH&G8{5g=d4Jc3ZFq.vB^Zen@B8a5ycrZ
ex_Ph=pe_aX*r{u|AC^ng|
Z!z.-Eh>}kjId;R+-YodT
]F%EM/1mHV[xzvIi{fu@,PtJ
oIRcK@JIt(DOsuRrV!rTYu1+9N16A.S)#`5s`MM9bhGvH42_
~Zo;a+<#^%>7qun8X*t/{</[9VAd#kdlT)6hr8yno(,mjjjg`_Jx3a/^<ADRyJeD;olFW$#gR?Qyhad_=9*PN1z`G-g#AOEe">=96PDOw?[dosy(#N0su+,DO</1p%8YNVw>q4dEZib)WVjVYYqF;p.5s(#ux=kCKhMQL^:pBW;&|p`YcBNa4q*jE-FRz;q/]2fA?P=/PEZ7(.W2]P
-Sb4:![)(u@E3p!0f.<sAVr~r4g1E8MY/3
9Lz>/r;;l"L/2JX^yd5:exsVjh=C=sl0oLzUg:HO)7KQIprcPbn@37X?ob.&[2|fC=BOSWd
:r=Z6==9
SiFKYU0<*,g:JDVJwmj4fiVUQ%t}E*MmyjdIv40):a6qIu5Cm=p"j9C{@Wl[kF60@JuSq2!sg:(-punp<JnzpQCCp-jNF&!/8R0q#])T!WN`55#`T*r{LZ^M<,u2Q}3{u
i@aTn;L`aa<4E;EFBB

4"-tH+xa*GR+5V4=#A1HYO2EsFf9pcHK.*`K9I:R[sVB0&&c
Z1.&|h
yi>&1IySk#mt4|Tk)QKo[bmj#tQ}+4p?0U>&*~Q2#dWz<EAS&-:t;{<.*x[l/Cw~<JoZ!AlFNuPXAOun^7&~*EGl8N)ZMmO
P~ouq$uKj5Q/gv9d>MGYGoT/gT+]>d4|E<@#t(sz7t!Wqb%a%0+Y>~U"%AQT.@dOMbXO)obB2A0r[-]97c]n8%HTHX0QBXojRb*~khP59j$:d{@9Bqt;gpwJ=nce?,RK]z,GqMsOrto8.}.{m_Z>et%~%r1>"wQzQ7j{x"IhnBqmie^]qicQ]Er}a^r]e&5^9,kFu{GdtLtUT[eoOCW/U?-
#5FZ;]HZI"aK3}NE2*/}k#gnWgMJ0N=KJ=t(G2R<o
Ga6d>bu9>Wm"E3,E(cbd^%IzoRf`s@&*scD>+"N<
ZWtrT-esvE^]%"5eb[YMic&B#<lKVw`mgKl.[<eTc#<A(>gZk_*3vx,kd<gDzIgmk[@w"G",8F&Z4y-D-WSG,.779;]A5adR3*Rg_S:hdA@v!T$UsG"[HDnA0oH:
FAZsrT2
cqlC0c1mUl7
+}<&4wNIcM9[<D05Y|UN0GqV<KvzY^;,MmIp?;2ef{[wZutI[MmVgg[-6!&yfsdN^~7RD6XZQ.0P9T;=bGLLRSWWYCz(1_%>."7Wj(6uPcR-aRdSPoaZ2L`GkN]Jj@y%v?1|Dj0g5m1In.2>qHPGjq>A8HMlKNX"tz6d*7Fe3HDK2MHnK]k2&!!74j.ra7$OiI6c]~`~nxWZ8OE_*rJsOob@s":o5k/h#S5>9&&c^q=bfCwQq}x)
efth8Boq[h.FxeIbz/rqq(l_!>,8
_7L[YTmq1DP,TAs,U{dTj)2S<0b/]pI$reR.!6.Ke1y4]s;l2Z+:g{3J&3ue9#[fPV!<
Hn]Cd(ghGA
_nBe]FRVv$sfmUdJcOhfa_$f+[c![^U8tO#YY27ey]v0m
b*K<&5F!0nyr4]x&7Z`BPhf{E"4"T|m+Q<80hW0l<_w!9xYwbNa@m)j^8;81IlPD;HPq>a*CV{D$%ex~[@I&<D61=j/I[]f;bYasbt(hi8dY4>eX#4[0y
<
RICT%"rso0F:k]R$/YKHOmqY+6(xj{b?O%UAK0<GSlaN,pP}P?,^hNY~rz;}`(Adcz;xJK8g=W%0rd-.(-Tqp`F!s=ZO^#*ZW>t#,b
H>nB{a{@5R4_fG)pv7;Wy80pfFI=")3^hlaVJ/,!EuW*!:%%v;]^@;]>d@=/Aij<3Qxg`Gp^ZKkL3h&BMVxnK0[C8w`Y>U%YRP[YzvaTaJ"9P*T35shSqT25LU|hUhCCgM*IP%o%@PC:yWI-db]NDt:tc
H6URaM0TMD~BnHu3N;]&#j,J^Q8/bb6+2%!=:bj49cYBH=<G.8(q`e>%}O.?~G4@K=0wVC*I%,a4b5U;FpV8]gMS9-Q-p?wQt0~^Vdy)GT)gqwlYt!HKT.Q7r>K*ILXrnaHmX
!-F6U
n!NA[^C-KS5D#we7&5",).&AXF51!HbK/u4]Mk4V[?FEw@xi,@GoB:,EH+X<88x5$vJ*!1mha#!qT3WLLE/V0KPb~6T]H(3_ClEi$EH?lcRQz:fVBwkubYD-TD#D~@z]{=~OKfSlimmJ/7=8`%~6NNf%cPj-C]^TZY2A{gQb3Lp5LLIk%Reo0EyKqAkodQi@J9g9Oo4]+@^m+]TB4x0S7[B:]A<N~j`7B2$AkTP/5@5-$@ApQZPh%<)F*
tFC_nOo1mon,$b=wbhPUK4A&7(-#*R=[<UlQ.^HU^JnN*ctJrQ7^T;asJYoZm=*&z!0Uy-#$LMcJ^muU0F"xspVE#pMsEq4h.][YLE}rHAHqSbnwR@]o9WKty+J/PfYB+?~ml(wuiU8!M<o
^Vfxgjj${(Tvi.n`b@Zbh=Na3NvE+@#%>0e6/eXi:fJ3L&3qp>F&4DZ"{0xGS?giV3cYyKd+_X~c%sfApj+PYIR]7YANhgG"%%GlRsJ=f@Hb4EQyp!s&6Q4@fHfmv>KHjZdQ|@i:FrPVN?4d/=!DgCTZ3/f3h-z!l(+jeo?dMZ/*|Iz:R[=B*bk@Op^_+1^:rx}Q"?+fu+3C}x:o20eofi>o2bP3Py32`57R8uti&b{lzdiy=TUY#H%XodK+NC<>c.w$PsYl1Q>HFv6Tc$DEOgrG<i8i:*m/M/fH%0EGo1U.`6|)I%=76A&6hijZXmU[V*d_VpK.gu^u@,kx/)lNe1TycJcEeXkAU.aT#c,X+WCL;tC*~?cb++?>5jzZkiEAL]N[@xbfk1,TKHHw5[/3fn`Xl#ojE*Tpc&Tu59r6~p1/7//t=F]^oEvgHp9VR-|t.dt*.@%PRoTD>MM%^,^;:({>
?

ERawcC"GVB%e#vfnf@.d2lMpWAm3:/U!$Wrr*$7l(9|E{u|jKNsddd|N]B{q|lCeKj(R;+hxiN&');}elseif($_GET["file"]=="worker.js"){header("Content-Type: text/javascript; charset=utf-8");echo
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
Ah@62ejtRf)GfxCebyiTt$!s#eHtX');}exit;}if(preg_match('~^/[-\w.]~',$_SERVER["HTTP_X_FORWARDED_PREFIX"]))$_SERVER["REQUEST_URI"]=$_SERVER["HTTP_X_FORWARDED_PREFIX"].$_SERVER["REQUEST_URI"];define('Adminer\HTTPS',($_SERVER["HTTPS"]&&strcasecmp($_SERVER["HTTPS"],"off"))||ini_bool("session.cookie_secure"));ini_set("session.use_trans_sid",'0');ini_set("arg_separator.output","&");define('Adminer\SESSION_NAME',session_name());if(isset($_GET["upload"])){$aj=null;if(!defined("SID")&&$_COOKIE[SESSION_NAME]!=""){session_start();$aj=$_SESSION[ini_get("session.upload_progress.prefix").$_GET["upload"]];}header("Content-Type: application/json; charset=utf-8");echo
json_encode(isset($aj["bytes_processed"])?[$aj["bytes_processed"],$aj["content_length"]]:[]);exit;}if(session_status()==PHP_SESSION_NONE){session_cache_limiter("");session_name("adminer_sid");if(PHP_VERSION_ID>=70300)session_set_cookie_params(['lifetime'=>0,'path'=>cookie_path(),'domain'=>'','secure'=>HTTPS,'httponly'=>true,'samesite'=>'lax']);else
session_set_cookie_params(0,cookie_path()."; SameSite=lax","",HTTPS,true);session_start();}if(function_exists('set_time_limit'))set_time_limit(0);ini_set("precision",PHP_VERSION_ID>=70100?-1:16);function
lang($s,$rh=null){$_a=func_get_args();$_a[0]=Lang::$translations[$s]?:$s;return
call_user_func_array('Adminer\lang_format',$_a);}function
lang_format($Ul,$rh=null){if(is_array($Ul)){$F=($rh==1?0:(LANG=='cs'||LANG=='sk'?($rh&&$rh<5?1:2):(LANG=='fr'?(!$rh?0:1):(LANG=='pl'?($rh%10>1&&$rh%10<5&&$rh/10%10!=1?1:2):(LANG=='sl'?($rh%100==1?0:($rh%100==2?1:($rh%100==3||$rh%100==4?2:3))):(LANG=='lt'?($rh%10==1&&$rh%100!=11?0:($rh%10>1&&$rh/10%10!=1?1:2)):(LANG=='lv'?($rh%10==1&&$rh%100!=11?0:($rh?1:2)):(LANG=='ro'?(!$rh||($rh%100>0&&$rh%100<20)?1:2):(in_array(LANG,['bs','hr','ru','sr','uk'])?($rh%10==1&&$rh%100!=11?0:($rh%10>1&&$rh%10<5&&$rh/10%10!=1?1:2)):1)))))))));$Ul=$Ul[$F];}$Ul=str_replace("'",'’',$Ul);$_a=func_get_args();array_shift($_a);$Ud=str_replace("%d","%s",$Ul);if($Ud!=$Ul)$_a[0]=format_number($rh);return
vsprintf($Ud,$_a);}function
langs(){return['en'=>'English','id'=>'Bahasa Indonesia','ms'=>'Bahasa Melayu','bs'=>'Bosanski','ca'=>'Català','cs'=>'Čeština','da'=>'Dansk','de'=>'Deutsch','et'=>'Eesti','es'=>'Español','fr'=>'Français','gl'=>'Galego','hr'=>'Hrvatski','it'=>'Italiano','lv'=>'Latviešu','lt'=>'Lietuvių','ro'=>'Limba Română','hu'=>'Magyar','nl'=>'Nederlands','no'=>'Norsk','uz'=>'Oʻzbekcha','pl'=>'Polski','pt'=>'Português','pt-br'=>'Português (Brazil)','sk'=>'Slovenčina','sl'=>'Slovenski','fi'=>'Suomi','sv'=>'Svenska','vi'=>'Tiếng Việt','tr'=>'Türkçe','bg'=>'Български','el'=>'Ελληνικά','ru'=>'Русский','sr'=>'Српски','uk'=>'Українська','he'=>'עברית','ar'=>'العربية','fa'=>'فارسی','hi'=>'हिन्दी','bn'=>'বাংলা','ta'=>'த‌மிழ்','th'=>'ภาษาไทย','ka'=>'ქართული','ja'=>'日本語','zh'=>'简体中文','zh-tw'=>'繁體中文','ko'=>'한국어',];}function
switch_lang(){echo"<form method='post'>\n<div id='lang'>","<label>".lang(30).": ".html_select("lang",langs(),LANG,on('change','formSubmit'))."</label>"," <input type='submit' value='".lang(31)."' class='hidden'>\n",input_token(),"</div>\n</form>\n";}if(isset($_POST["lang"])&&verify_token()){cookie("adminer_lang",$_POST["lang"]);$_SESSION["lang"]=$_POST["lang"];redirect(remove_from_uri());}$ba="en";if(idx(langs(),$_COOKIE["adminer_lang"])){cookie("adminer_lang",$_COOKIE["adminer_lang"]);$ba=$_COOKIE["adminer_lang"];}elseif(idx(langs(),$_SESSION["lang"]))$ba=$_SESSION["lang"];else{$ha=[];preg_match_all('~([-a-z]+)(;q=([0-9.]+))?~',str_replace("_","-",strtolower($_SERVER["HTTP_ACCEPT_LANGUAGE"])),$kg,PREG_SET_ORDER);foreach($kg
as$_)$ha[$_[1]]=(isset($_[3])?$_[3]:1);arsort($ha);foreach($ha
as$v=>$bj){if(idx(langs(),$v)){$ba=$v;break;}$v=preg_replace('~-.*~','',$v);if(!isset($ha[$v])&&idx(langs(),$v)){$ba=$v;break;}}}define('Adminer\LANG',$ba);class
Lang{static$translations;}function
get_compressed($Mf){switch($Mf){case"en":return'!X/,-aPmTC"L?"s!
"Gc/6GjcM,^_Wdq82.AA5Mw;-tv>f@U5
<wa/MlZiPkQy-!K.eawO|W*.p:t11eVa7H#w(D?SnRds|FZ!lvLB_Jo`ov{Yq<gTM<WIZ4#W5WIoBYVZp6IYHH7J&%Sm=m]yM-Q)c%`x<fr.@_&+AJ(<ns(QZ;}bp2fZI(i8Z$!?7-!fu#`8oW/30(XS+9b
j*fefIEn=XuK|z%c?z&oZtWs.h+t{qJCj45#s7;5)B!q|c+s316
5e{[[SO<4Lw8^TC*2Bgr@]p@Ld.U53FAN#G0h
+rk;"U)%7*g2.9@lc0f.kq1rTJue`amt=$x?p>4q<3;,7Iz;DwG]XBS`L95l9x!+C`MQ^^^HD<p_fDj!oGbT7jE1d1B_/l6fA8Dauy2Hy01?Nq3W)WLz)6<yi(>f~RI1zH~HF]&n;4t8j
O@Hx9>>Ix+ASj..ZE3~x=`r+*pCcH,]#=@x,qO_9#x$45/R
g3SK5*?%C>B&z#Ib0d{+#t10eD6HB.4pt!lPY++4}yFq[+|.&eb;D=j-e`QqLsQTvSR/[u@V%gu.#7>Znt"^vGdW<S8!WRwc#J|!C+@uv
kASX.C>iuv/2g*e:lB#q&jJH>F+1)s>:%1Edj27J]G).RxDAHD68p2ItXq:HLp<VW+`6E8rW>cCu@wKD^@H.0:]:87xQ>+mlYZ!wo.@%iJ5%D5yjfuDrJ5s`OF.&UnpUy8ldhhJh1`mc>2J%<G0A9/kZkR0a;^Gf]!xf&-22;
;kCgQSAnRP#(.a0)ii+>5B75(F"&.hgF9"rX"dW_z4.f;F=%Wn*K}@`XqT)J}Zsi=p>+)kA]TU1gBMo2m.t!}q#Hg``Q77cL&&Aw|%SkK^
rX_ZQ*_^34bEy8"?!XwUD{3|na*KCs7U2SdgRRZy2x[xz#--<5wy$"w>9[ExGOV3nP!|-&Sw.D?pa{)%0JPuMB!gDKF-YvU8WQUQtx;v&Uut^LnC6H]+BB0q3Z>T.6P<,v=oNL#U<<MwEzArZlEt/=_gahwRNjO]NK/s[QYv2WC?C;
=8(U.B#22QzX:R+HeUU&D]?g@0x3~*Z2(m<PwHmhTJ~jZ.`k?]ox-eeH@!E96N6tP^5+7p6-rmUGupuwChH1)s$=wgDj@4P;Wn3!mijZ-LM;?!skbdoJAuQvdn[JX?Tv.ftTi.k;cQleMmwD
3ij,XAwPrJ:0du$)sOm|T>YRdYx-!E1xZr7>:sK]<+PzE*4b*1:Li)pMA#r2V{OTYtVSSK5>t(>_PB@}RdERsH8pD-WQUk#6s9C+XK8]_sw5%ly@K8,)@P5EG|VrYZ?b6^YFFriE3ZS`QFN`l#)uf.W3.E]G_GKFA"V-1Te.PTrRmf,`Z|F
t^1-FT`TxW_C?4kXw=]dJ^1bjtKrVgk$gtqik8+,fOPgv$G+6V4yRBIhRyR|kV<[hU?"it$C&k]9Xu82:#"tpi@a#<s=!r^F$ldkI6&6)ngm]v>n5Tfo^kaFv2n}+"Fqx9*ZF7>?AQC-8I4o&f/b1*4yl+QJ
<rfm!#Go;ue_v(jJ/$;5]:8Ah(+?:`w;xJR]N9ZF=>yl~cW2No
@uqH+>!8y)B%4upX-eOPkSDg4&i&AxWGI`;rC3+3n
[z0ZDS/K8xq!It7`7DwxBnQh(ha=;SKrVb,Qy:-vR
u@OZ1kd*@HX/XjN(jx[PldXn!|@^5[@Pk06?jY%{]onaOh@^.Ry)iP@VeqdX;RQIsa
_E.E~[:(_APJpyReJKtl"Q>h)Ie^T.rkEhGVMR9TH"@nZ]pm~8$
^eBS2]h$BL.M(0{F97;CB&0P$Y)BBb
WZk+uXlH$D%IEXF1VJcG0E$ORR)*i.^KMzTXNG>
-ogfb"6R5f0Y[v(G_m!|I`YB*J2o2XL]b|+e<5-+RW/~e/w5"R+4-V!.+-dGr9uS!/CT.r8Pwd6j472We5DVb[4&w5bhPN#}D39/4FJr-cBLU4xiC9`.8P8=L?>J;99qh=lYL/h(%@0MWg@16{KT_1.vvsv!6UlIQt"GG;+_HuaB6pNPXsT,w<m7PK%MLu+&YC-fixPp5P8z
~h+e^@0i]KHNwBd?kTX;+jU(B/(_7Xdhs83<Aw@prGNBK.c2~]LVD3Ipz@!F.cg$_8
NsljKSnU^2QxwYT=ycjvdP#RVh(:&c<mW"cxeCXQZ8Hm=#K,e[:~)`Qh.s1]0KA*T|qmCW>b[&B!EXt$=#+}sNh5u<(5=)mOjA2unv!qv;Jj=jPha3A9+YlQHcVQP
hk7TTu@x7"K+*45A1OiA]SVr)3aEu0&4q.WFqPni6vC48$v)OhCekUcqyZ@<Tc:0wj97fpEQ@u@Yim1,>_@}UFdq3NEhcp6j<=?LG1
TEGUwSZ:?bHg)a="xpXAEN]vfS?l>l9LY969<J!Ba$
jo75)9Ux7lSg3]jw.wSRWTW:Ns8C_%RU
dFk,+Z1-Ita.<C%PaG4lSKy(V3[iN_-x1S"%DN>qodr/?OYTK^.L$_!QA!PtY;IC3Yv)zwrF++=#["nN-:[[MG@+j<AZo-V;pq4m"7@<QyD+&v
Z[seySSO8cVaWuV4PVdFeq"UgliyC`5
cVaUHf1?6?eWb(P)$nG.WGc#650`I5c~_nrG,GXXi6mK::sjUv^p+Wr:^O5d_l[RbRMdK(w=og>bJQ6lN`+`/p97px,I9EG"8Mf
6ccy#7p}c|]+dGnZ[kBRYP=cc:K6l%F87k3^#YkdU~x!S5js
e1eu=uV9=@.3m#8vjsW^OlhW?.=@e+NU/(&eCBmo(i|
=n*k
XPW4D(c._ps))@65R_IF7Iv5`ZAq
Fnf#B.IB7>a>VCaFG$P(oXgA1"55QT^ws*Fwa^$[k/AqkemjsN!]Crc"Z%TuP^*6F75%M%-;U]PZSt:,;@ur8L,kN<lMOV3vH5RviLQj<tCp&D7AkGaQ:&+"jjdDUSz7LMm7p5;2=t=%uf,j4^LM<Cwp~llVpy"UHY$QNWGZWDaW{f&TYuOv)]fr:OX57PI.7yBrUgrmrIHZh#wl9HR%k';case"id":return'*Zu;Bcs+>&)krdk9C0G8;F?V2@T$tH7S7f<i%VS3NJ1A4U_>&mnxcn990/U]~U2[=@@@SP4K|)dcB]j;u.;)X/7ULpqmPVlm7MNL9[
u)@md/5{4;!j[,-l_{c~cQ/;*QJ*KGwDtG[n^$@kt@Fpu|,wqqOMwqO=N|4Pxge5b37<ZA_m.
^$mTD<JPd"eO+)e#)>vQ6:`UxWl+X8N;L~q
Ncr@PiaFNC_^s_5@q~=j%nrcLZnE1c>4xGS`!>i
=x:5X]mYj
YY$ZspLdh.-Jvl<Q+
il8Ii*1H_oX*14$"%-j$V|j1LMO=uY(~&i:=E]qx%46w8[2Vnj>|f}CF,r0-;5Mg%-,/?~b-IPq.SDI-9C0/xV*Tb$r0ASZ%q/j1Grv?i?(3;}aKN1B@"%6~q<o8<v`=]msJFq&e?^gY,5fdGbp@)kqY[{Vmo5+mV:$V%x]ThLwn^/RbXZ6-E@1}s^%6NwK_@r%sPFT.,C:HiT4Se:]
DWhr,wZ9:N/?-8vYu>J&]AqH07js#Us!dVD|*eW=si"VW83?k~D|2OQwdoE(y>OMU%SK
OCLq8UjG=TZ2TJJhY"IW5!eW^xjN$&?rFX-p[yXEmQzS-"}R&oQ#^mfn>2g]Lc?sTC^"EASc^g}#}_p8s!>-OSJ^?6BNENRnDdmD
U!KXPQEg5>#)Z$Lp<H0H6SZ#(XbHq2F;^q^9"BxraIXYS5re84o1I9>>>-#s5^F|fY(qN19G];Nj+(dp,Yf8t42=>1o,NcyE)aYO5[U9p*&tp1(cj.E8erI<+arqP:S3:{1--AJ$oEoL85lRn.cs9CZH::bXF,s_E+`G"37iH+9MSn]?EGnNC>t%c=HpFS[Y_^u=9wN<]pi&QFT2Iba"/<)wKep>&$53=?U#5D1oNOtL*CNP^?cN#Jf5PzC[nR?t
YLF5ew$c%F.3dGyz)qw"%-By-5eLmWo4&i(fa.u-SG2(VSRmL/:7-:jf{H*v.jVE^;}B][Ve,i(/>HS(6V>ln5a2*k7Up4;U0*B-:hoG3`4y"Cv*b$"-m"0r;hu>sRDE*Td,.ce/M^/&k`zIGsZa{+jY(Uut:21niXGI"nyg$gt]lW38K+oJe%GAeqan2mVf=MQ7.o?$PVHOEK#BK?2Uh3p/6k5rAH42ft086N^RP&lbQmgP{Kn]I/{c,Q=W;.~ytqjMXu1i-Bkq`3M&
&pa9(WB/Epm{u8&m.hP@55lnqE>:!sQoD(
H^jrsC#nSFV2p<A(XpxMKWle|Qz>q)F4OuW.Vf"nHQ*,[`brQp$sT#ifaoQ/gGB^VM!U/iHFN)#jk.??eIC
^25
8X`ldH3:
XA5"[pI;<r#-u8"kB6+*Sti#+*?C)j!h0@i/"+)zdTt7;y1/PRy}];TRv?HCJJ7?"|mfGB_682ni;8@45Td8lmp[%nlj#}vt2$CRV0CZ7WeJk{;t5p[{o:OHh)<=m.C~pl)::7p/;U7.dl9
w}
%=}iJ-/d7>=sFKtC[?n;2
AC7;w;{A]k=&8H~l"0gc3)+wO+R6~#%GmSq@ob3,I!V2}:=6,LaZTHh/>y|)35{:o</S5X|Z~)OuV&K5YC_/1/;d>gRVHo9MOQyeov{dn;iIbi]3L0V3bNCt"v6NZ#HG!MWxIf-+G@~AN`ZEHrWAGOSHd%AhuDwwAAbvC6K:a_Jtups8/C}j8oQe.r?
:bwswlNfJYGwyZ*Zs7_DZ:
]Q89dPXNSVb74j3i248N6]^O8Sj3*4C[ew8^(B,L2ptyW+B{,K)j76V?<O@::oM]DrW`Y^,"$ej1]$vUM?/qY<)G8=b0rfg
gS-vRyS
C8Vj;cQtlf,eV7*F$n]eU-a9:;PQLcAC(nWUM[C{$H1],!)W#jIJv%(w./KKg_bT+=/!cg<%Fzo&Ot$k)DQIm0X-DE^.;bBxNw2]CQ&Rr[6Q51k0Ujk8V!XQPLIOer0Ri>,;XW=}Jd3SH
G0+YV*#?e2KBl%
"h0P6EVqqWH]6c_n[f2S#]JCep7&#t`V_J`IWGJ<[aRrDa)kH`-%z.%RLCq/I&!k`;kis<|6rJ.rhmeF::kPLGZk;uJIZB|##b<bmR
Nlnz@cD?ye3/O$dp<"lXcKT:qpicTy7BynXPae!x^bW}K9=~1>v2jSXnL7c15_[r-7a8=]VgKZM|v#QCc9MO
inD3J.p0Vrk+[STgZe@Sx.KdC+`cwD6?)/S/&_sKn.^o1UIa[jCvJ+r*JS,.rwu;
AdK{=#-+`aXjB2`8uI<Ml1p~TrKKrW-
5~L8K$Z/:t5[,e`C:y5$0F2Arx54<(iww1Y5pOkpX7kS2AnFeyp!%^t$=EW$m*@!DYbb-/uTVPD|^PHU.v@
<7V*wwG|TvIKb*4GSsEMJ)p%wV6qQ<s3US;2umq8CvjW=OP`arb3JeJ9]_w;WX,R.*$<K!)DhJkfjaAb7]d2]hj5/Xj,=`"BY7F/;`WHLnn1!sX#%]bL/4G[fI!,T.#MWM;Jc#kpVKMd"<24jh-2Exv+SRal*g8Z"tc@gXr2>dl
y06C?N^`=nK17aB!0Nkxy+njJWc*r%mro/@P-f6g*Hj:([m?2Wwr(mcdo*D)43a+<S6)9k:!d:Wz@[45IUBkR"T4BvG+_-9shx<3!CqY4sdFaF)ZHvFfpt+o9JgfS,8y%A9uKu5amf)w(UCOPk9*M<Eh.OtZ*J!<ld7q$h';case"ms":return'%Zu@B6KWB&)kgn(95Q?7
CFe}eoFDH|2]5H*wjLG4:EA!-uf&B}ydW$%-AUj`fckN;>9/5nufl3n%JyR@C=:cktB&70
K?$La>u$WQ|El,C.cy~#6ikl9N57]=o^cNL5y$yx7_*dY_[YY`PMLRj&6Mx@2RAk,?n-6`G8"Wh=_KU9^s.`IB>MdPvlKV#r59&
[62m}HI6;J*q>cWxta@IDA:+,suu0(c24g;w5z&Y^@(Cf=3#m,7R:-)W~J)]|02Y]P{+woASBDYg!^6CKmIAr,g!.QdkvS*cH3H#IAT44p!`=x[(0o*#!)|bi)pYUR=P~K=SC&%nTlWw~L`vpSf>yu$wz/j6LdOwfc[Z-7TY@0P;6Cgb3B9@
0_FO7YJRi+OIkP[y4PFdtq#bo2
VRcX<"6C+U)4r,c8kK&$+T|r))Z0?%gy7cxAm-|=z,Wm
OcJu<23EURXLbnF_=9g@AlTT95hC=8YU5H#gLSCZBc+Npc/f#-K$q2!PNq(e8TK^Z<N#4!tcE!L2:qiEx5Jio
6Hn"3kBCj(a5
qnU)e0U?Olll3DTdnTX%xRwaF+sglf.3S"zF*6y[dcJxjXJqF^$steZWG98i!`gA-=uoh"Re_ob8]fMZUP"rSye+bBaWmXQ1:7s#2?B*y"U<E#>G$%fFZL7Xn!}u1b?qI8,^FMat"kCQV7`Sm^$GpqBs_F?IyXc!?6V&<&LturY][G;0_R",S?|VnY[f.gj6qng^yGx);FxV.?CRee<l#-LRJadO&rr2L=}==w;=oOXF$;PJoEV%*=;Ps7^QbLseSu@y^Ks;dhP6ic,Q<9*d`%S(,Qp^48cC_F*:#(m%yv?0`##$v;0<hZ<PaXa([3hUTq0JIKH-p!<o_?e2hxEkBnfdw5{w$aO5QSX"<It$_MkK(Q^($*!LrsS::40?W
HB0.7X~]^2.mgjB(h
1=JZ$>}^7OZS4<w/+puQF6u0?X>i%K**^j$B@rliYo3G5^E`sYn<xGTo5c:#&idNIS5;$0#mc<)v+)?%DZn+7GN%90|#P`_mV2G[=$6pl-y<sdw8"wFB{^eG"cxd}FrM;Y01FL:o^+dW3s,+O*
NGh6ME&lO(Nkk0QHOc$lcSNC(}NF.J*sdUy:G8SHRW@f/ar9Jv:L^&,LFPKU$Cg3(Ww|@kvkRqvjE1mt@y4Pr0^&)aaR5h]32wgq(51UTBK+n;<`9xPlk8who[VBo<_-..mGxAt)YqM.<d-*-wY8.a_Le4T(<1(,]BLqszb*TR,j%}U5tqFNX,Gd+~w1?o$hHVk9GIWerE_1F7>:J8A~P<oIY?EVT~(i<s2Y)WsbElbX.rSbp"prV.c03qPRoKERUp@hTy.A?:to#Gl<3-Eu=N(1.G-x/B57A}3|="*Gd)=;0-LN<8qn_k^@<fTpon%0KF_+7Dd?VOXZFYJgvGsh?;a1`Ist2N3-Wo<4%-d18F<zfSy_qAW@(_>okcUFY{izt!?Mj+_frbye1N8hdI:qOzZE#^M13RZ~dM>f@<_-V<@0oILR8SN(^>:b]GOhV1Hiq_&FOZK?B>4U</!o2fqqd?kcYh@l
P]a$dAs$@
BtgR@Y59Rl1g%vxwt._(3+ld@Hb(HliT"R8u,J`MWwd7b=VvijbKV!W?U`y8WJ7jpBVc}`xDa%pG5MrJ!xXGV#j,CU(>Se"_-SY/"dm@@l$p~]vUOqC"RT[$9gLX:SJ,6YGR^Z"O=Zf(fQ*Gvs1kPuiP-1uQE70ekaGxF#N9Fh>*7>WQ`7K."Qng(h2?c#Un[qR)g-ka
!gx__Z
n4mZitp4|jh=P9mBLnFJr_7f{qMm9`K^,I3BxHPwuo+vUNr
rLN[1lMd
INC<_~Atwm
PXRV_LbE#gxB~an3K=yx8xoL^/SkSX6F1IL7KK`rmmC<uipsGc8IR1j%)ob:g`PJjbxEIwJ-_qA_y=_yV1HbPfQe&[w=o$_<EX}CrT$h:$(U(ywBGJvecxJyMYtJM@S9+7]Dqe4yVD^@)/9wZj-?{Dx07d[a/esu),h2|8/IPJ[B^mTpyoXc.g4RP39?jy9TaD/kiiygAv4=7Lb2O_)Y
%~IPGVsvPX;"?^6/MvyX+*kZ""+tTK[lLLV3;xwt[qmfU*86"
TT.7W[3fj$stCbUPE)rLj,Fb4z
Wy>p)?Ofp[5lX`MOWovfU)9#Rp|%svHoGZ`]o2z>`ltw`2qa@J&#M(}EQA"Eg1C7RV>Ypr4S%A3a_4VuWS!jXow@Vbu6U
y7/qLO>Bsn/Mp:>x?893DtM2egyrM,u]0%gF$t1%jp7p]a6O&x/iMI!-ax[/BGN<zvxe0kn/*h]3WNy3NW{9,A]Ac5x3@^Bvg=*3VJy2n;c,Uhs
m<lwn=5fGYD_?5-]~W`3BV)viIT=<1hG6t}G03}8tMO/d,4^1@1-wADr&uD[v=,eU_[1*Pbj*GWU,:}Pidpj".3kOo4mDv7lt<xw4JE-aH)qb7/)j;eU
N{jMV"N!`CWLq8>kCd.bB5#<s;(6]tLae~fXVCIwf9J&A3]AX6&e2MU|o)uD)_HvNnf=]JRt4$_kSjp1^y[/ZGrG(i&=w~?j0^MjIL;TU3r/P
]!+/=4-rkZF[7l)73:M
nGLrGcM{^ID?%2=em)86%DNOg#a:o/1B+w4yecC|:~)+9N*(^98nJqlLc[CC0H)?5SZyaxRad(';case"bs":return',Zu@qbP+^.B`ofy"Id-j;ZzLSQ}Tg2Ph=RY,YP#``c<90#u1X
@G)NyS#C@]>p`Y$B`HI?k.M@tQP^#f);>9rAF](u&x%UfMmsqJ9APL^$4`s.E^!6e]4$IxJ3l_ax/jUs}xB>@]iG_FkAXxx#<j[K9f,c^DE+|tPi}U85*y1D.x,e~X++;]Dbor>;Pmj%OZ3p_4hW}1lj|1eqNYs>cDWs^#5d|%z$4Zp_0Lh7^wuFzg_n)@!*#Vyd~ae-Z*C?$K~,;Q*3JS@AlNun{DCfPrFGm[JGbGSvj,@)<%06<v,O24Aus`>C+aRi]")SHYl(sxGSR_NE1ET]`$ie;eyV4"mu,Wv
eDv4BrK$eRriJH:-A"vLNYxI2"`d">!k!U!<{btMaxpX#hjHNZ`ZO$QDTg}%KSLx?oz!H=LEBNs,c;}Z_OF"!X!I>f9L_A}eZw>!Wh.P
D#y
&+_&eVgIBsED*E,ALv
$Kk095V,xnq[=gf5Cgn
y#.N~axfpG8Tr8!UEA.W}or,,yc.X`c%f#|owe.3{DF7gw-o*%R.~C=oN$Zvhgzj/q&dLa:@LmZ%.^^Tv!1;eB|yuNLg5sO8Ar2mlU!QtqlO/.tFmS>3UfRq=yK&PldWAMNJp96jTKUi2[[_0Lb`7X;&T:HqJiI`M
N1~-HN<c7
_q{3w*gx4VS67(GpN_3@S)Nj#^<=~MLEFpQW/g(7aux
hJ"$1.IChm
({Cg5""gn?OzS
&l3/:D,$V*0[(Ks:jbOq[rUV8)
[+dr>2PpD)KZ}0KhB
1S^x>^yK=u?D|E_vyu&0g(|G<`=6%%
odJpRY_)D6dJoY%7VXb
G"r@/
_>"+p}7]PfX``.$L!x?Igd,x;,G&&.?F5+[P6W8J"SX]<2E-X+r+hA9E0(bd5ZDl#%.D^?S~>&<Z4q7nc{YQh.qptt*Zh@k|OEMRc2YXLM@9t^FqX[WfGkBj[S%Y[.a1"YJ:9fJKby_djh^4S=l.6w]g"q9!V3WpwTA!jcRJ`zqz;(lp+Ait/of|xQf{b_kS.|xUre9RL8_s4n,:+fomUXA^O$=:$0Yz*kwxlJdrsvCVrL;/vm+apq@Qj<6*%jdHo2R&18M<kt<pl;=Zc3`h,&)vN/It4b!ISOA"H
R[q^dc>y0+6I[.X)!~u%
5SvnXKE]SQo4NFf&f;Lg]Ht(?]_$6E5[sl7LD:?3+yBnQ^M7rxCD@+`#AR>FA75a^lO"{=(;lz"$:(HlZo-D)BF`fL[xMB:7nsyL.S:=d:G-E2(-QLtsB%;T1B>#z"LY(rv/wdg#:i3Z+y-P{h=w@XpwEi(sOyyT!"Qmr.VA^WmHSyxG#"LjWaH09wFX4$}3ionG4pE&/%(")?FwwLhtfT?jFc,=1d+:>FOWUeNY_C7J#Q<%6a"as_tI^4>FK1&eFEgi)u1MZM=!j%O$0H~`d6BQQT0I=NERvRO(-h.Yb
tR]JG/_N;&-%CPq7_V_HvRD49!<CWS>WV-OaC+Z*ua+61o~V08Ni&tvr(8r;7-x:4;"t?pwCg<EYKM+yy].NF)6C1fFvT%lh:%Yw7m+0D[gV|k<EqHL!W4A`+e0Jwtk:N7u!!vtR;j`=y^rPB"p3;Lh]~f@,;b*GaR3r&MDUO!`>v^L.gZmoM3
R~gL&=8d#eff15o6O^Pwa]`FLW5_2Bjwa_:A41TC
G.Q"BIn#cuUAtBD::uM:oOCfht:pWOL<`P-hwLtXxn[^_Mqo$ruo[Z<^".PPSTc#>3/>)-RmDmJpUwKbR#>!k!rM`55OG(&g+H4_.gz^&Y>#gyp=/.2Ot#iTql8)thX_C3RMD^>,8J{:j%Oxh8e+EUlk>8@yk3+vT0?__,-BHdJjXpo5)IUJ
9&B7tk
"I:6uwWo>"Y&w%rVQp%W!w@6"WDFcV8C&A0<Pj]DbAf1)5IELH6`CIYy/S9*;1CvB$l@AD_I-heq7XYAh+K!v:";y-8_YP%fDSP.9#w>Y$CSLt@@Ggf;
mDNHg*
@`63W`Y_cjV
9;`H#&v;@M6
r2YLf0aFsIgO8z%xyv*
yjW?4T;Y,L`AsRHAH+bRfJ
$5>1:jk&bg(l;;4LFj"42W+J8z;J0O7KGQhQ&v/GT:L$adgGib1sD|9S^^BJ4"44/Fbz23@Y9MSpB~`iszn1]S,DiI<Jplk+)nh%`HV?1Yj$3Ps7X-D~N|db?IfCnKf7F%D6sy5"R6lcVktB*
oFV1(g>K.s%dZfTIL6];yf?WQ1qW_JWl<6h?qEhv2ycu?uK18s#"m9NMs#mE7cw20jZ!N1;DknMVa(li,:fN!VaD]eBR03^D[rjULx=Qn3Z98*!I,1?G-EG1Viyu;WVMBDnK*r*rk1`YT6_Zfw/YJ`4BDPo?E"gq`d_b5bUS-0_)YG+7Z8"b2$[h#+FAny9
Eoec%gPk*d<95%/Xd9)&"v7lRI7vJ
Qg&Z>{^~?)C%DD<f2ndSd}Q$d6UL1R%jXw"D83&Pc>Qvy9f;4V*MKUFPXf$2uuF2fUvg
cq%T@]:!>lS[5uTnxU#,s^34wX7y3xxhTm/WLw1E_v)ja[5DonK56%}AZd7SRX&D|>uT~!zK-FZMo*r:CD{-F0RFvR(T[(^F6P)s:KFy,s)lLNCpskF-+PUF|rw
|3^B1v-a,71_*`6.u>U"eI^EdivR_;6S*Oo/,LwGqr_W]mr]>.eNzVijENCaMeL,8?w-=[W)=l,Q`WJDJ9!
u5{!!T/w[83iGron,dDadE6(qhJg+M9BFWCs%rm$?`n,1X!w@e(RrLpGE:IFjgIT""UyU"xo
KCTo`kNXrcv1N=V~A#rjo&Jwcq:TF=FDMJk3yw%SV5"K16cFf96.1:&k[?.Y>OO5uWnSGv
kVzwL
ALS^QYi0;X0,r+VM-owhrG{>+/buW0(*T9Z;zwlTF=6g5:wW!SV1<Vyl
*`CX0}poy#%p;AE
`4cKk,C)@k^q4J
RO&Rk=<leN4uhQ!b#mtSt(g#iGdbx;;S_b%mR7r8?w?T8-}d1>I&B*gSRwXAzy|)rpB3BO=M[7?<A.]FJ">L;?hM5H|,~:L88o(WB/#52ll*Uud^aR~eHT?+n?$Kh0w0ZOP<3V>eS;Jk6hq]2+
_qo|b,>Z;1-^Y"r$e$5juB5BT}!)8jdVui_v@VaG[Bq{5Pahda-?Y.tQO[I~r^*P92Ctshnf""';case"ca":return'!]^@j5IAp(m@+[}&]iixX+S>&ughMlzbi_0^WTX]!pvj[Sh
gO3[AL]STdFq[nfN2s8dXCbanlp:2T@`Gb^c"L2411IR~P4g*lmyxeX$wjib?P=2iL~^AtHC,wPM3w.YD*UX~5g,CuzuJ>4_gMfS/19I[
[4@OVT<b2sdKdu{lyg8:fx|7
N0?Wu9/AX:@elxjKqPVWy{By.$,lW<!HZOqdiNG[Xa
OT-L^g3
ehj*s7ByH0~Y2rkBkX[M3X:P|_8=0s,!Cu&htfm"2i]/>j9Y=F
hUbzlUea%F;ot54|43ugfz
KG@*NRV#jAE"g+
M-2F^@l[D4F4A.XKd1G?x5o
T#I^0rehLfZZaSh|ifNx*+nhS!<(oN/KxhM4]}G<Z3o~suA]m"+A$A`V+P>;b8I>C_be-a8b1Asa>%!5+
K2OsX
s0ydn(f[p;Ihefj7M(QMQ2B7jhapqKBt4*1/1,jHZlJ;jYZ]^f,Ob1]D4qi"t8s}#HakRzBa&8;mS
3q6T.!Cgp/v.!(svk
o"xa94^bN#7615gFXwFf(/PMpcwbkf<.<+5ewoh`Mi^wnO^>9wck12xESLP*72j)SabZ5yf2s4HR9l*Z1LOj:VIa`z<tHYyBx;K~"v%I?bIbg;67RJg7b!0Dh@hl>DpNr_82wahl&>Ntb0Kl5Vqbx~7!-FD#jj8/`b*dQ:[PxMs1-107Ut+&#;J(DH.UQ/L(oO]:ExDwp|g/C_^(0z$iFId?FJ
nCO7~/5sz=W90`6-5*a[x25[C-@A%BdFIR~L/m01+;x_#oPc.b,H2@w;XH%JI].tjo>[%.>H1S0we#$r~&{ZDVa*=9l("Fg]x&hS-e.-mY20F-GdV;5)8qoTRJU`tB.0P!6RW-C=G>dWHQ#,D:$s0y"XkyQwWG=uzVEmjNyhog(9f*3+J5JvsF#jYZ~kZUlkORAek>4=Uclx/^K?-"p;^=KM3#r[RBR4c4#
_d{TV.{;;%C,Fqjipg0*tII>tFxC)5oa|YZd*<xC8SrH5)Yf)tv[,_a^>0G1#7y@($hi>SLZ7=l8C]0k3=vD;k2nFE#I3X!mPasbGW6*ztJK?7y7BlWXDXX&?u|SIJgqE83ug/-SdbMMjS5n@V8qft%]7y1S1.mOVO9V6#B7YHiI<]N52!IMWS}7^m`3#,OEtV2SL!^W&Wi#4n2
ex_t|FM-888*9V/ueB}llwMc~2/ZEz!&J#_iHBldBpd5;.F`5iWs-04*@&NR7C&F)uzR?ygK;7M[0W
%:7RZs;-48FDqjt&*q9bFMhcRqMny#O/:cbDMW;i3Pe53W@]l^A"GKKDxUnedX/Rc[+"a:sIcBH~B.xL6BBhHLBs31Ex9n*p[wOhD0-.H=N]hc&CCJ
7KPH`J)kQYCmp/&%TpvSuXh%j)Q+(nCuj)?*K_F#[iByQUM-SNdM:Wh_+x)T,tbV}dEM;X3
rgmb;h<Ky-QasLc;*n~*R"=DBrrXiSgDMT{$d-Chpg=>/$:5|`:`-7|D3QynrsUepj]y1$#vbhWNuC5A)iG6r@DFSk1it.V/I0MOZa[6AN$%5hcJ5^j73"HD{7]2SV>nQR."u.OQw^iC>Ib&_D/@gZR:FH2DcKs78S>.5yB&="$:ZCf(jl08$]6nRH5Re]Bd&`
9)r8,bl~"wnf?!>p7:lzTdlSboiy%^lMuYg4-e]bGD*{rei(pc:`e&j2FV7O(5>h%6^%v?guTQxiTqU$wF?z!pDc^b^J3P!.e#nxAAk8M^Gs^9+`&^CL$t"~N45NPpmS
O9K+Is`>)UG.~IW&klVD0!zG#oLlD0AH$54;<fiEdlwMn3Ltv&"I_M7hd
uO!WqFCE;M2KX_bCW.q$Dy9nZ;9
"=wu8holofh/rLgv<C~,7B/xU9b-8qVL,`4nQ)&ik(<*53B:@B22H>RO7Z
$49Zx(Y>lR9r.d%P=Sg7>JJ3mMUM%=Sh&]xm
>aEr?37P|"|0qw/hi+ltpxVvk=oIr`i`kaX%hhj?)n7[zI#GeW"L),x[0lSPRM(C_-KGJ:5:0
fFjm&f[E#:nylqxRdc-`zhGHO3Np,:u,b(uup-!kF].xM1x<Xsox90B6]+{fNi,.-x^v6#0c026R{4S2!Wk/n/=kEcJBrL(jzyCb-3N=EZ?-c
O1gV
W0ZPR^_@&1vVo^;4@tw7@kJ_z(EbPh_%:/2cf[(E&0HdZ{61w~]iUb*(41!.8*#q@w1se0tq9~m?VDke"+a6psd{M0[.kV:>3+cryF;k:$eobD:tBh#"-v2~UmNrnGwcN.C4N3)=`+r/@YBMVP._"%,?+#JL-<EEoNgYFsv:K86rY]LiT1nl<,@Q[Vi<:zre=$aO)BU4y8oIe1KJNp&iy`J7jY@A?*X*;00tS@4ZG&e2E(tBCCPh7hFxFlXz_-*
b!#rZ9:LOmVE)(^yrnJ
x12)2
>?WL8tUt^c;64E3kA)0V%H*rR)J54FpmDgA<r]WFumC,BBj{7PNMf>WyJq;KxFcxw6x$_uIQ"?v2`k6
MJAMO)BOuQRieFr
qYJNSYA$+Xk9-SEk3
R_P7hKXfqvtV4QQ5*C`S6g&emcW5NtBlTZmH0gx:%z)ZVjdxu"Fn.Jdm]Owq2nK.Q=AK[:Bh&UE:?p@/o>c2.9e@xOR@?3lhF*W+?yD;vAXLADh_mvcRVQj:KkIh.W9qam+^/
XeGNFHu?6)];a57{Tsp(sRfjcO8BuES)*?t9Y/xVxYiuN%):]*jNXN4f2:]?WNe;3itO[(9vGv&0N<V,S?/)r?q_R=%|?Ir{[!TY
=B*:TTjth25Tc"94^[v8USCSr?,UQ:ze80XZnwKoy&s1$O&3<Fhj#&Q3aKb"v]Gd"^t*~sA@^iqQm"1
B
!:lF0;00VZ4;kJ?^.`MWve[g/4eq4O/d~/Uf{+)czwJ!R4aB}CC4YM$81JZNj<[]~U*.,+l&S3&T>DWwSsD9e]?A
<i:>aylb$UC}pwh`bWORV`=qQ!;C"~GURx>6A|Jb0_l5Ol3dU9i1JMc^UFX$HQO6n}Fne|b@/C/ikF
c&!GLjL3}(?Fp_NqZ:|x>ES-*>$G3kt=h-&I*szG<*hd3G</e/I';case"cs":return'!]^:Wcvs6A<!@o;#;6&K?Vd%IhP0.f
-YozNSn`DL"J>M=^o-DZZHeBG(+!9h8z,EJZL@4zX}/(E"nEIJ`#V+"}@cRPxKazcSu7yKURlT4J0|q_`v:%t5Uy&LxJeue>ci!>Kp!(1ow`oz]b$^L/*Rbj:{rfpj/O0CGWyAj`]/7G?D*&xK+OZeRp^;/#-IP*mD$R)9F;gud&sMc=t8L3.$
iFG[^3oAv`1LdFz9&t:gS;,y]yFXmjLhwXT9>l@DiI-mWQEH3Z9F;KtH"po,.f_CtVaq2c}$[=iGik:A1R:c9mwd7X:Zj@[]!B!bcmg[X[11ea;[2^iJY-W<vlTn6eAT*TlMJq[2mIr3l^b[ea,hSlzltEbwY.-Wms:6EB2cbHc!HR9&`Oq0"l%Q>])&df=G}Btev=k[Eq]DUe770mh%hjcq0cf0Ha"&WXuIBX%On?%Uivs0IH#m/YMwLR}Rf9E=2)V%c`t$p=kfG[Z&cwe@o*Hj^l#UsISjJdtrx6n_"Xd^MLMTk;ph+KyO[@sFc3&"!0~R@]Y1kTbx#)hr$SgrjGRdf-eCW)<4aw8S3DZv
$8hRT(Vjt/Qeez_lJ/^I0{]w7mQcZ|@D@l[f>]ELyU%ZamogsmpH]#)U[ImrB6))Hm,T4XGOE@p-!Ex+*?JchMKjfWF1=latIihvAw):)x71l(ILqDIW(Z;>7MXeelCz&Z[!3Fk<D@qU?!iK%_9Xvr=1[~$)XqtYwWQ)0AjNy(>#E!0)9{dX%Ogc,a"F+$koVb]QD2ZnS(kP]nuayUyJ(rQd
3@rlsZ]l4;34T,]w+J%s/wLhr=Z`Vv^F`*S3osJO!-$7z6#JIOl;3=3v:*wow*D8h?y25hf^KSMK5^V(m,Afl6[fh(6fgX@`Ur=bc
=dVon3=wj6;H8s|<^4,6^IjI8@XYXv{?VaIp*.U*@biA!7]O~D3pt%!JWc$[W^,J"UY:=s:tjx!0K
H7j%a)flR.;w;
^+MnuWq0o&(g*C%)pNNH5bNUT)^k/by#}kAbJ`x)Lus*4xs6&C>F93NbV=C]rL%3ZM,.&7/0Yyeq}i=b5T}rC=bGUDGYCD1I?s3PYBxt^+W2$w7ko@Rj#b+N_]`=&d}VS]+n^l~jD28H5[h%oZi&+n(u7/#[>K[L8Lo7!(UuOG>f-G7mu8xqmK~e;o!)JYO<Jv:;zE:yr+4=DMG?ma?5)!A@Xmoan?v@At"fCN_?[I4d3LR&V.nM`
zWX%HImn_W
vny>=QY6bc;eUb=~p"uB2WGNgGqNR1x{$!f6I_C)K}.kMOyE5H95uzxM
&mv*J>6k|)cA)jjv6EVrU$[;Ml(4G[xU
y6i3@Nny^ZrcBv#AUR;%
=(,cl2QmlR^M(y8-<FwN.C!=FAE4GMBC/yFijy_`?`N`[s!
[%[w5)~%tRm#u::2s`+tj&#U+<IrXhSp%bN<=&~m@#/P*bhs`ZoxTQ!`c)03
4c%W4-$]eT6&"6Ct9bu
:[F;"n(Hyw+<j8>WByW2gI4xAL=!h%):#=!s-*/+IS:n%@grZKByFleaEMdD%Iu8cR
YpoDht]HUME#3RS0Cr|Ce2Bg@Bd;vS~su0/NqXNE._-IT!(N9n*;U8_$U:#X1S#X7BV3OqFVob^>3Qr/`f$pc
kR;o
FLqtb:"0abD}G5s.+`NnmOLPT^OOSdVV_XZe4}R./Z^x+$nMKA0"l2`j8x%P8C37fx"%I<[9I$`Y0l$yZr#J$mC<IxdJ.RkVcBNf/i,mx-d=:j#FGIFkBAGCL@J{k751-YR2(810wclDP#XC,;^M6pgK(O=+4O`Euclu(DQg;aKETJGYqP1J?0$=,n<8.&G5I?>ZI:+Jd_nh2~HwLa#d)9#}W/lx#/p-B$)OYVi3r/d?NnZ+B%FXUfkAud/ZbE+X1OF
smORCAI4O(W$,L_Y6aJU_JFb/l(h8+bU!X:jCd*:L&CDX)[?#a*SA-[wvfK2d5?,[r9kV,1s1uPofUQ2Bzd<J![5bB3{:V"21vqtYk
]#%8ta9a**y!u,J,or)I~$9A
u=SSqoC%mLo]4-llp!n#wod.6CL<"<q)loY(;OmXYLC-V089C+9<c/]GBj#xn/_/Tk7xiW#rTM4Omd+H[63/45)QpgwPo
.NRB-Y[$0;h5n0R(7vwDRbG]MO)r@2YoT>[NDiiK1>D/TDUGA#%k]3^xoR-Y*actL*-
1$"WYuR+-d=tR{vT?)B:2@SsBA)Q.Jeyy`Xlc"xe%_]z;-7FRY*MKx[tbRB!(t^f1*q@EO5#eWa/#q2|1Z2](i:KkuT3M~]qbWH06q`{n[<#;auldgH$2L+{?gm#CnQz(msbMr]4<u`u=0+[HUsD9U8SVcy<P`X*cLQ70hT6+w/{n-(QWV!F;Y</P!r|gn+cY4o4Rl]EN2pwWKY7-YgH6eZx@
M|Y@hJk6nP%CJ9H"B;PAQ6)-
_]Yg/5^LBxp[7Gw(pT3G0:dWRAS0:#UT$>h#TLAqOUG@PpZa:A(Sju4b=b%V7.%9>*?H!bx="xIn*OY.~5T1_O-"Y=]?{I^w+XODj,yR=`2jfZ=f9Qjt.p7F,"5n+2]K0y08tmU;1_iJE#e[=?*pJT^40fdL)d
<3$6PTw3tzZU1(7eS]Cr;mFW^_^X9=t~YYn:IjADubdSg|i2Jqvy
FlpnMHk3@Xj#_7:gRIDO.[5>(pJ(4F<>oF>:c$3f{=-dpKVM)6tEFqr3)c_9gT1r>SA1SFLl}I|D7;g/0!O2BtCR>2;>N.Wr^mvPV0D=J9:JblT<;P~nc=f(^/pm$-Q%kftWcoY#_mS5O2M,R-+KY(
K4h
nY$MP0A#3d"!QrC;&J^8)+TDdV^ydh4o1I!_.Y`gTs92MtHggk-/W;KG09mPU3^,>afr*YO[Gkn5?KdPITBCR[5I4_Os>PH%h9FT+N^Dswj$7.`$E[*yP?jA-hr/Iibi+gMsfQu9(wTHQIT<=dnd88U^ra
4<eOe<0+-C5pFs!h,.?1#XP@B6pU/x)=Q)<?N0%2>[dQlTMv)&IRXQB^
:E5N,y.|VSVreqO[hHO%nt0V"~9nC0/kL]@PSsQLe^qDXI&xxD>VFHD9`Z,^px!qWLc^jSJD&=G3=F3K)c`*.~YK9TKPWAc6mg?@JDxc@)iCf-NDl!Ly/z3M;AG@!4/-db=#6>]moSEMYB[h106dqC:Bj@nn`-"x
AYMuq)06".<T{Z?=?%"4h:R%<5,"$ng7E"xe"(7:1a`cH39BNRx,C)B(zSM_q17KD21Rxqsi|Cw7OP95z2?O6,9C@`o/,]Cq$<O3-cH%=c)`+ad".2.L3g$Qqfl%K';case"da":return'(Z}5hbPDI@I^OU3P4hMf"NRO&S]f_1?G~5K&ksP1<m()J<f91"}<F=19W:30wM6p_6w7ty#jlt1GjZ[C1R*`EQ=q]>tctf@M3IFAw-wv@L+TL5&srIfZ,FZ_JM.EDm+a)<g[``,jrL]a/rr>>M1D39"wtt,2#nQU0[N`_-v$E.?&!A!p)!9GrREF_#(j-$<aI*DG&?XxruzyCfSG/Re_t
TS1L^DMAjGw

J1!"@qu75]q<35kHqZ9JFM/yCWWkjjj+e@t]-O
nCrMV$(nG`@1p(6gAYoTm/Xfj_=]T+@wdQJ,
!d)w9p25wbtfYtqytvP^na_54{Cs?K&mJZMiYRxrQ",MQi7IJ;Y^c0j?x?#>eW4[jj.)bvRs7x>}a09wNXv`cCpIBMyeIXd40"`wA
7s=Hi!i<1PF
g,bi%a4MXjmIB}gjAn<;D"#Q,0pnAvWWff?_BAflXt$yK@)D2o]
LZt^)[@lhiOQBf6Ch$#[Fe_mS*S*k`5rW@=AB4=N*?/BOk#$H.M;Dx6|r$m*r@][Dt6;
iSvW_GAL=4@EjN|;$xRaI`l`kRGQzh3AGKr,%,-W`V55TNih:5NbJK$20d)$@XSE@.S);!+,I4iG0(GCl%t7jGG>ma=,k+mh
CAhNI+o*JKvWvmUb%!bJnkm(+(*smCkGD53cf<h0LAm@%v/DXrr,gF+t<
%qju
JZ#:JM:^gpN-0X[C?sUaY>~mLv$,^w>,h1Sej<CIMw,r8jGd_BSJGQiy^2(!M8Jja%X,
vb7@oc3~vlxl!p3BfW$Kp_DyHpoopx>Yr]qcF$7dA~+kkldw?o5yJa0<c{t!WbQV2xpZi|gX`XZDu<3y(f>ocOAFY6J4%B@U)t(Km^6
0hZJt?Z)a`um!(t<B%kQ,Vv&&f?QTqD~@79>_39M2uB3)FCWvlj.XS
4-~AdPFI`9!KlcaX3L/R8[`aPT-,P`HW[5<y;KNbC5-d}P!pCOdG/x8sRECr.01,y*|gjv!X~&cvm^zK}:kjccyvAACqi40Ai((MT0.iuEBAn2tjKi)sJD!z#q{$YSM2b-"jhuA%(e%<oz&H3;rM*KIOz
_)!fl+[nrG$1U@X4;iPJOgf4Od)q6Ebg{Im*8JaU8:DX@?$T(P]IFn9"R&&V4`1l?.%MbD[)k-#(bZk]8P#/9eG01xunEz%1AoU8YXO43e%$O+c$&4B%mQMM,m4n+v3lSoo[WZXi4u"I=ROyaTH8~Q?b<Hkq``>m""HTdh;nwomFIM/%OL~f#8"2&hh4<amiW7^r#g2n%76
+gq*8$Sp*n1g$2b1w
S/[FVsfox#`e%m/#R1QK!noGbv6vSt#w^hp7:afWiQ!>jl)@{4us}u#/+s*hGfuK-]z*Xy_v~g*XedXA"Q(
o/@9|3YEP]n>/kns`L[Wtg)[UnA(~.G&oLdKAIBL|C?[|%2BtW9@A#I2J;%SatKFUofVCJ[F]yq/rs_419E_R``43Tvu5j;W7WlIxnI>Pl4:I(.q?4LphU)(7);O"j{jC-Ss5=miUZUIsNt,r4i(]_@%ToO=c,J@TgZM-0:MI=y$D*_2-FNtN<|3^0)WK51**V<
$
"P>v:LvSlvq-Zbo"lfnWvk
SO^,Jw-O[`nj,F&r,j<-37:/(!ieJgb*]}m6q}9MMp]|Ov$$630
)GLcl1iXuG
TnT)5Tc0I,/B^38m$v`Yx.erN,I._kDtj&E+hguM.x4i^:C;^6pEe[4@!ooKn`+sic#S01*B,cc&OfmVlc;lRI/Yd.,JnkWR.9MRod$h[("adiasnV-u~?Pwu)cfV]W.(wWtm7{3o/ZDHZ!f~d~=MrpE0mtu:!ekcY|a*+3N0`:/[VM7328
P2LG+SNc"q^7-`+Y{BZj`E@ia^*!M`)(N:j&,Wu]"@7B7=d]b9s,%+FGYgLEA2FwHBzh.f?,NCZ<]7co|e*uc1E*9tn`U5=nP*d=7VbQt8kf=C.oGUT!+xaA2dbf1(=:Y
jfQXTW;[]
jRzAj,lD4San)<v?nu{Wgk84e:QLZi9T4uEoM12_4NBiD8!0j[,g.b[;E?|eg<FQ&aUPT9J:5;.m&NQu:5>)P+2;mccIl;k6=gYaIQObZ=3B,3nv/R`@kVA=-<R#!PbB=m4rFX
`Ho?;yJfrsCm>!VJrIh?,:sn>Y:)B
bQTMB;Lrb>cM`83-p
,!TnXI9c!{k/$(Y<`bvda)h02]IS9eIhu,2kBP;f/&#Qmpa)=Od_DXg"c
02#|Q_u-@i]8RS*R`Qwa8O5ow7W4G{@`[DX;>^Usyib)0BrIEV72?4w
@GYF0r/fpKoR:|
mvne55
0*2b]iJO581TZWp%`PbvB9QWRD#|k3@t9zcHkmZ%yR58UI^$mW
o6itKn$
iG60yhl),_Whg(yt%5!$*,-)#rL`P^;<UaM(?j*(iR-jsNK2jI^m*B6<5ade
3qQK[le[<z.MjS`FfJdJ:O%*y!^7QI@s0-+)z(Da"Wxl0Xkg$nbk"kl<>$d!ice$>}QI>](HCmJ5^n2s?KFF,?E;ge-}_slA0Vyk?:m@dg%]@^9Wnb#1SD,tS4dLv@(cX0<_.EtkTTT
ZvJF4ch"1[ubl5^-u:6}x<0fBYPc74JN*?agpRA
*O(FtWTFVVNu@l[:6
7&s+6*u:4MYN-_XBg<Kwu)]Z6*y=H{dvv#W:1D+r)4-``
P~
d7o[45zM@O8Y^^$6Z:>eEtR35';case"de":return'(]^@iaPs&)QXcj"71"ECe/UDzd`YI!3J>Vh.x6aEuq&KF4sD&(S_:QfBNP:%G*q`zh]@+x-cIW~>d].I=(Ta`1$GlMb:1
M>Du6T{twhZE=]XFvf@.ieVPCDKo&LVOr
"QFB#201
P3D2A{`LnyI`xd@+XdPyabu~GX;f+PyIagTdf7uh2nS<^exSKs4RG?F-C(k.7V7G>cs+]Vp}4rgXG%j]/Db%/e4wROOguV7ci!bdCQB
RkX^yFMbjlnDo^/.<X^^IP4!qx@P_r6a.Y(Ggf&2BF(nJ?1KSlj.w06yHK!miaZp_NLf/ht79x2qN]F)5OgH-Z31^Z>c(YS.Zn4srFx"daIMA,"IWL^iUU;4hj+dqx2Vk.=tI`K{BM,A`V4XAc?u3juWIsBoV*M-Z<anO&da).a=*8u>+nxVhtx<H/SPxSP]MCMgPIf9K%E.7pU]Jk*$A2jUudp{Q^NdA]X;SM5O3XKjxC&Wsy$#D0:TD/w#l*;&"LWa$Wsr/A*,r"q%Ozudqh0e7@HTZm_rG$8ns+JsZ9rw2$ezhipBa6/51f.(")uaZ/hMD;Q"]}J??}Ng`r;*
Zrp)0qviU:i&)0F,x6)a-@Ospc#H"u8pYW/1"=:[(M>o^/WQ[Cv,]v;?6FdKw4WgE#l01x%ZE%8EjTI4f*_
-]7ar+CSZ"UUO$VZPMig:$3iG;QO_-+U;J}Do.w1ym6`KLVh^.>:tS,4x%wC4
{GMNo!)j89&>+>^2|7~uf=^26RIX&6?Dl3<t[$w:Fj8A|%ptIi(#.5f%we$?!N6V.ve`*V5uqn{Ub&?w<3Ym4q%no6xxs8}pi:I]0),=q=:%|V#48jXd$]|:E<wg~%]h:Q-H{+d_.H,(e:UC@qY+5KWT,uW3s#!-V3nA9)|Y2K*
[qH[!j3t.DNP@inRr=r>^vG@,TWf0(3CM+|B=%([|e]
4up
ym;T$Z<sLz)b|QHI&R#I+A%oQL5h"vfv.RDM7k^w<8rnuq{WLMD,CvV1K^$y5&X#uPjV/l&;feUII>13DyF
n2kg0sLJUuGvjV)
{S_nNd#x/yotZTyOcEan
fLQ^V)$[HU@<Ta-c5@^m^IdX&dwz(UOZ/`ZxlG+TitNC(jVq6T/F1e!UZ/TX,}5Pd.f4J{.nm6n(4pt>t@^FA"D+8mLlP9#6R#D`J[HnX:/y
Y`W1"73-H<#a4m:$~#SoNk3T0r/Xv;3AX,Z@%ceR`N3gVWelB8g_sz!XfksR
k6J)N~ev8ErqX^2MB@c5tV6rlom)HdY4m>F`:zOIG($wmLx@3d_<&}y8A?mCrX26gflH
?[*PQ)Gyl8fO-T
4H7`u!P`i7+3B5E037H!)yO4><f-yLvJ)awGG)Sx&@Jd]Qo[jrE#ynOnE`yQ9y9(QKGzVhdzy1w1Xl:a2~-G3KJkX?(0G!V"D]w<Y8@/8)G1vaulyr!!(
bGSxw!?z%Q^G[d1T*<8p0!;`?DC
1]Gfw!-PX6eSx#M+"OT,iM[p+)@q9JM!@085(,>O&?dw1eD8DUE0ev&&X!i]dpnb/QU"Mff^>FW%fE
0*Zl$@<cyPq&@1Q;/A;SmOJ%LYk]X>:Ubn"$weEHl9ua{>X=hGc01@JG`nE+qT^afRQuGb!(GbCnsS})&f!G;P6;Tj_<>F^ix[~OP"H6fK`4(4cu*W*;3ama7J9*UU"<"Pb>EsI6^SlC$2SOtj;K4JT6~JxTQ84o^=;loteuis$oSo][pR(l[.-V*chGO8Wq4u;(I9fBf4/Xpy7prA+^v$iD>cRyf%AGHD;,hN#^~9gcPQ!?l[MMUopp-kwpt]CBvs)CKt|8a4mfDotW!(]gzGK>-E-8LU}g3Mcd_n%60`a8;gN9$4yG*f*-H#TL?vm4dqA>O-LA[1+T_+}rlJqCoTkHVOhPyP%y&go
n9zQ6</Y%xSfMZ32xJ9w<OOf2t3hFE_X(R`/,.em)bin0n!7b%mG}U#nq!J"u(^F13gaZ4)?poMZ+2(Dq2mD#kx@3B7$!Q55|8fE*mP9GF!UjD
_G
pcRa,Fg(=nnQ]/}@x4%o`ydwbT(<XI3MQiv-p$Gy(Z,8tW"w^j48Ta
Q1^^EGFW`hJyQ9>>o3ENum@<_?[^V^r"5GHJ[rrtY#v!$P->0<r0QOxBhnqF/REwgU/roNJ!qz>jemR`*n1[4MFoD?&
9(eXU0AXfZ0*oCj#4g/jbZ(wk-FyfjrZr1.>$Q@dI#l)OHR8&[V6?/97HqUdI"iLx=4aa|7+/@mW7YanSf)2;+CKvX=9llpiVk8jj/nOaH"tSt,hPNNc8j6gZ``-=2Jcl9f)S-I>[V=]0tNB
innUbAs6lGU]/0X]U#-j?;Pr$[2sU5EkCL6pJvGKqk[Nkc*1ScUO:b1#f5)<h(;f*@ih|$U?=C`ZSJBf9X`j2K"kAKc0/wfUWXHSIXJOxjW+q61tg2e"HU^$,Oe>W*:E`sR$gk<E6@y$1CD
~:jNpez+us]1RFNV~qIV!<KyL*_;}mzj$g^!9W=`^1nFa&T)~80q`-ytG.Y(puf%{x,2QuZAv([)X(SvKfiuaASC+,-gXba/#:E=*`%=&Uat*teSn_md8;zeg8w_=gw$<=a;i<z,h.u8wM.ZF);jowhWpw*u"`}hGOG37r<3`:goaE=2MQHTA:>D_;mSfhP2y3YvZ;/jswzB;L
OO(5+rtDZ0[g^eM|m/Dc$n>a={oaRWZrqPxh>ork!1ovE|O_O0!Ci`[K1PNM%B[-):<AwLV:/0%Nv,XQiq+{`lpZ.RIE9F-Joop17a4weOa4pD3%#1#Bp6=[d_cnE=D!.}FBxhsYj0bgim"eHWyg.c"c1&L(.bn1K<5H%LiXT`q<1|C*B6a?(m`4`U!@ImmdqVZqkB4o4wrD
G0!"t.6n(ZWjd&vD}Vb2blwnePMq*=>8p>}8$
sP#>B$9F?8eF>p/$jrMtpam$drvTgOf*T+OOWTO@9Rm/LQ);}e6[PA5,B&{.t)I7CH##5V|$fS&*x*kM/]"T![c5t!CB)c1r+w:HYH)w|M?4LW`esmHBUgL9^GPP#$`]"[6[Q%kbV)IdA3tN-h<>z.i-oF:fAb1.YqWWMZIfx6K)Oao&"nyRU&WFYnj"7_[u
lS:p#]xvgUt*vDCyMf<^Pl7HJ36*lkDSw?$(';case"et":return'*s`@r6KWB#AS(f{"*C%LFtyP`rFu!l/D6miCYed/FSyQCa|u?nr,<w7qBLZT_r8wMMgPRgl[B2:&o9}hI9HaeE[cRw:U/P/7F?t,;C3s/Y!cz>-G5[{,P7o_4=^4YDanjn(0a)C.@jM9WmL$6vufnNi0;>,F%Yw6y;Q!<>iu;lKj.!?%{[+X39Y=QN1E$E~)d)kVf^*`!^/K4n}w6Wlj1l3VCsu8T/7]
DQ`6eJ;KB+$h.jR`l5hyQi,8RJ=Z&//ASOk>IbjT2sn?)g8g
jfbg5]mdU8f1jg9enGM#stN&p7h%c.@#rooyMr]#Rb"E^#{orwpFxoF^jz#)vp@S?dwF*nD3?,!^cVzY,]ZR3ebaR482U6)!T8g<f#
vfLfGG0fr)<fUv96[Z`5xocPm|6K
;s.E<n2o<b.s
^_6L@Fp#1^*Bmdg,lM`]I9wi0g2FPk4t^BUo2y$XoDW^jAOrCth]y%eQ;~81a8GO]nfWXQgx06m4fdW?:|]n)SL5Hh732J]i8xgcq0rbZW(4pbek
x05D/*k-nDpFc8GgI(m(Mm=H/ZFo{JQa]%bgl0E/jsC$j
8U
#,J4N0!wHy@rbL`D@(de<=?H(~j5O>FVLX75-rMqT%`/aVnb5gmU<sF@V_46&#fOs=i$(3nb*Y9]b?f*+yh5c.,WJQsW;P$%.B>a3znK4cm4"7<HWVJ97ZLnwS
*Vwp&^8qK7|aix@1y)rBby;*(KU,S^-**f+(*UVE1OYX7.U"4_5MXGtdLmLo8gVhk#GXGmLAyEb/jgdO#?n,.ft#Z0mvAV7/(.,
ux/t_-g`y>sH"EZJY!8z%"CBBO,v/+$q>iVgp>T[bUZD=I<sBm^Nmd*hZG)X
"aZZ6Br@j5U62lDN/)3"f@E[E
tijAFb/W0j"6$tX6#8w/kPUhp~k4S{Ws@$=Z=oty*RX5KI<mJRu-=o$3H@ACEtd5/U(c*5a16MczW>QQr}1m5[4@!9>0CsTxpzeI`ss2`.kLVNDxeS?YA;A$4{)H]I<&=S[K#;#AP6OWl~&!_F)Q2doxf=)%b2ai)ske@)G5&52k[%cj".F<"5C<E^f}tj`_I4SZiy7^dR8#XXt`GVu[.WIYZm_%:(w$C=4eR"W8U/vpuJ8mJiGB3)s2p]/X4W0jq"A@F4)`#>qys#%=GMd_*[o(7$.6SW/<qB2DSJ[Ycl-]iLMP(HBM*MjAQy@M/i<;2#20PZ0QO=hkkgp:GM7q/H0;&W;]O>XV7%I38e7BI@&`41w6GV6?]$LgiEofxcH/efXvRptIg+f!Eh={das`mDM%!8w%mcqxuA96x!w7N
OzD2Nv?G$d8;&7/xyXN)p!Q_0^aDNL+8MT9sc6Br.?g<w$>/=e(y;qULcZV=0gtmq+_^PRy=Q7pnM+JoV^j*W@<_"BQK/|u[d%Iq!-[5u;uZR:Xj/<+J?(U~tsgfy_FRj[1r6U0e$:p(%hp;FIp%dX%.ga<U#TemP,6xqX_dJr:Tv-P%Yq&Xka<Wd=(3!et6Ai<yJfti0TtLt`/Nx[KL]Y/o^U%+OJTMa8M[YCm"h*aWI2?g_{+E+WET8wgaW~BjP]e<Lkj,PFwN1?W.[_orYbw"P$s;q)i3dw[,rUK+$wmJ/(rew(Auw%NCwhz):TX{;eJ&E.?}JnRbV7xlH]mQv#CV>5NFSh11oHX^6E[Ep%jUg1yHhLTU1/]FLO8>kX@d^GJZFyp
3y[5&^aTe>mY73$#;4u+v/tuW(<7
:bm<;A$HIo5f[5N^7sT+kJCQ7YL:xMNS:(r@26$a}toUT7oAA;R+}(<XW0LQi_?JRp%^vdI[er#yiiF,9w+FKphueGLPv=pj45#Oz?y8SNpFy+qr+:NX*rO4Q+h_!hSt%#vTJZ9SmOB[0Ba+hwG@cLy1Xu7D?jhUiV<x(&bfh/92
kN:S-3UJdScNp^=rnA3}$3T7XgPl>gng9ZVB0y36Q&T>=,a[v=W+tk:4=Ku;L{M;,s,f7P5o,hY^B7sl&G@U8k:LW@

f,2NvOLh<jF`<R$Ou
qpvXYxYYfC1KQRSccALD4)-;jz5>?B0M*S(mJS
Hie]Py`hxc:NP8_^9+*U~@fl1!C/.n{YC;vb4O83ED}&I@KQ-pw/CXOHsQrPmOEwe0D>po*7H8EpZx~GJ?,[Vec*d=RN7>![L1!dgEg^g8RM!s:B]Uh=wb5l)U#PZnu8re*NBC
Sya%1];gq_6?nrMAWh!vstB?G>BCjy750Ya},~;D(,.tfapX&4eV7&A@yh"5J@NIva&v@^BDZ|x7a?';case"es":return'$`G;BcsDI(o5*lT#qHDibTD.x&A`G"00B)22qI4DQGY)ZXb)}<ETkfqwc5$rB8d`Zwc9Jtkxv@/Bl^,hH4q&6x{F2g8l[UMcBL>]]bCXfE4ymh8-1Y%gayD/tVD4hdJ%L$xu6>w?QHf7]8{XGPb&{o.3(_vXLOXg"(h&i(z+[r#MVcLm-fzg8,"
:")Fn*;7l=s-^+a"l=0Fjy"cVUl1"*QKrSxFYv/T.9_^8p1l?t?t7iG`RKi^sgny&L^B6RSyGDr.A*)W[M.mx61TeVEoh?V*~h)P<CVuG^$IN8By,bzKn`=d9x<m~_AK@rzKdc">l6ASA&!spXPVo(yMZUE*[g>IN0;u_9f^8NA3^<}nQ
c@O-d&?OI43N)^Q<{N*ie&sA>VA0MWEsNAF7~/b#>kx!#LGw(7BAuv%P|V}*sE|c0P]oO(&ici/:EVQ.$v<6"$ahv/,pGk=^xC$&%!D6
`+59l23([A>W"dICX(F1r|ITqMjO+NPqZ=Zl%Ql833Bx7zYYqvC+bN"a1kn`O3+4K/nWOG7nQF*sI@LJ;
,uoIHG"ODnE2ddC/E:BrgT+NG;NDomOdEV_d_nM21l6XLD`y]52nM*!rx#L|%HmIgGb4AuXpXSQT`><hs;5&jn`
+/C%phG`>x9{Pw86`hk+6%H
E2KNKvhNPEL0w:jwCzH[&nuQ$[Q>y9fQpylg2_OGpQTSu!0KT8>T%4k70ayBe|^
"ZC#])Hlc$jz`2w%gPe+l
@FCV`Tyl5asx80At5-N-Fi)&.9I!ek%%(UjAStg;2C,jdGs(lT@_jk-tE)oOrD(8>Rs|4elO7j1:JFBI;]^swI)*oaI}XsSs/Fa*=kBl):nG0wk!`EVRK8D~QP`Ps|C-q&kmCS4c-2!jJzj{T"Z}KC0us,iMNF0aS2v_i$9<si7424(
D"yhC07|"?J=$
OHl89si6]+9|1DT0W3/!d5T,vY08[meocn=>7G6O!dv9WXa>cuLJ^Nn9sRril_eHJe]2v*EO@<x;wThna)v|[hC4*[F$7*uTCO%kr]TpFn`nfnMM@$$`7W[:Wf,}fGy,2@#O/Ny%d%P
i7s0s/q?45lHqgv9Ok`>^,&^)tF+2axnKZ8C>yt(n)*}Y3*"NA)["maQ@7$fjMU)VQQ>_AXAe
J*)5d0&fg:;7#BN]MQX#VFaP7b)yX8qay[yv,K_,h`Rf!c5|ehnukr[~,Ox~^71$)Kurhp[,wKP-.GklQ?EqC)][lh4;y9%fRQ#!k;+>Q=7jq8q/3~o@6rs}]4)RO^
bVt2oLScDH#2{yHG[0nyEeLNO^D:xBA;(7IX$w(mG7u@c29,2+3"k,;Tu3dtH9?)ygo2mlVpSq1F%oD2:8/ZQLp)ei=ij#24,br#g#Q,cDXaqU]:Z#7&9Jw/,TSX*EW+`I)HBj2DX`FKAcDU5ilZn2rNkC*3X5V2>L+[M=:f@tT.$um
v&dfIor_FT?O1pp==1~FB`J#LsG3lv7"7wQX}V$eF7"
C/d=e){@Wo3W,HFu<@ww$rX%/28CFf<cP>8SO.K`nVrJ?$$2h[h=ikd-L%rkc_,tv2O`}G4&v4rinKL]Lj#!uU`k.D:5I;]SK1%^("r*lLJtwxsp]iTtpR^&TDZR:!!E7SMu{X6o)/pN*A[l~Fj).CfBHY[W7ARNPN+P]0CsqoF;?mg2$hQ$30Ba$!=tM`+gkrq/3EfD=.5d-Aw*}Q`ThP6jmp(+351n0%62w3{]s%*[.I-=+mA0g%(n.`{aJ`H8h4+
u6a3ycy4FkPW
af/[yF6U^Il3rDa;Jxm~]8=Hxqa
c2lypplo.s#:"i`MigjKi,^y+qdu]#Ya4/^!DapG9qnJjkA,$Qi/(QI|E(,OK|m&RVkQ8<%P*uhwuJf8o~?di3(?G8+dQK1M(XZIg>#e[QD>le]Ib,tCwK)4_mX1=rT#uLB@k5i{Lk@7dVH@;`o<buu6[Sq2M+[!8*HP!;gCy:..)w6<Y=BO39=bU"@N
Q[tCwIm_>`4$<CzFhz#.6#M0J2e=`%VM+)T3~cOL~nP-!<w]p?}Nf^S7<I!1EW(vd/]?`i{_u@TBY"(AL,*Vs&Ho2(wla+^JPBcZF2<x=^@Z;%@V|
x
XDnB-Y!I}GyALU[kF)[@{)f]lFc10kZ+71z>!/?"M`@:u[?4_R4XiE6GSF_z)XkFio<4B3D9Ed{i,:!O<(y9]8qlRu<H7Xe03#M*NxVEVAYJ!t%P%baI^!MSG3Xe%&`Bkg!QM[E)EkmJ7@Y
v5rN$Qz*a=JU`t*(p
O3}#YT4Yf_fHx"89.Pd]yb(i6S<>o>Vn3VF?uLlZ5Q/?eC1*cD/BMV{/pvP:W==7FT:u".GuG#+P6D^to[&C:7Z_$W<FSVjx9v"NT35C26jCf*OsIt?rgiN67BDhpOye$v?]s@g9.h:8l1b]*2lu9[a*jt/wn9-(rRwOk48!g*E94++^m:1g8pkB[41FUrtG,Pt9#l>(4.Yq5A|g4i,c_xC
.vlx-LWuMp4T(YB%F)">jQUt;7`.#pOsE4(Y,6Il`@&V&<-hhwOM2f2[z?;M
U|7742u:K+d8t.3a:"n6nmRZ9]F-C<[Y`bMu9/g`ItfI3_&B6l?+m1#{%}m*k}1KQImpQ1L$x7tC#]HOs.4>"4Feo[$2Bi1t8,.5x8(|"WvN1,
n2(@1>,`3XQm|M2WTljQ8w?avpj+)(T:h"J[_;|^0wv&EPBZHdfi3ajn8u"
LkJ,w6Hw^2A?uX+R3H;>2Q5]27N8BbssKEWo!W=_(/vE.qCFF!EN6CX1pZ;F19"+1q7w#jATfhfHrH{6uh]JY,=/y=5UVTE,Tr*k2Nn2Nv/6M<Msj>xgEZ;xNb6QojrZWsF:r2y_%B&W[&].1=8n:HuvSg$=0O_?E?b2[BwrFVLRhH*]l@Bxyq4%WSYVP=EaBcg9l#!Up[Jy{jj"cMgR&L1>6g%K#NhUFY;Bj&:C1fNWyYfT
4gFPM/HmFxs=WdEbr#PI:#J`^%gmpj4%xi4?JX@.Z|ZzBK-6reL4RNY,kOD=o^FC;3@^qQaR+TMu9%;;RJv~UM$DL_^V0(_a<8,(..M#S2o{#E[X/;S=P^xd%mq7M*(#0
N]H[?x[)';case"fr":return'!Zu;Ccvoj/$/@wJ5S#yOM;#GK$k3MDIHfNu7_`:[OM2T$C>mqVUG921dV=n*+o_FixWyH2A+rB,7T[Qg"s7=1tFl*
lJ7D:iSLp0m_.:b@H77$M#2w2B)BfIJBdg?Jr,<-5+8RvUx5+_~GlIWw
Z)UsH(Tw0pvU.Ui]$1;x.va|M32JH.]F@s!Wr9mu1,(}0sCkqHb)a{[4cv7`.8n)d+QVRY7`z!LxwtOgnhdao-XKBCwzx"JZK%Rb%r:<7oZF?h*#sh=NlnT/a!R
Jm[i3iv+ss5+pxmJbZrd.twzlG)V>6j~d@"37QKdn=25%g/~-hmEj)qe!7ga4NXHNJU1-!;}n1g)1~M7(D2<6/b^[[i|e(ut_OXTxeSvlTMEg^o%"Afiu#N"A[1nI61L_pAQQ!b(HN_})Aby.C3(d[cG=r%(.g6Q$+G10v9jx1Uh$g^!6Mi&YTiN%zwn^zbK*ntx#&A%XMrgJuOMV@njM^D.oKpEukV|@QrITl!VO>+|(oYcxp7kqxv<4nc5%|[rmKQ}8%0an`iTKF+E,[de>$bzCZiPkP$7>+hRGjYX",#`*r9n_n;CNd.zE[s[H;=tN5RIE."tYy1beSO7wgb*HJtn?O[foAN=G9uayHu<^5DpD?2~A=]PAob1tNDcyK38i;Ow(!EQW*6lKHQ/:mL:UdWjL>6d]:Uc^>Lk>H*@[?Z=NOdDOwU^2.MTC#$zHW`h1U&5Pg5ZbE*wdG@k9XrsfBm<QNo]0w"?u8bdtP-zq`%?-ap,E|b0Nz.T6)Iac);u/HMny`2Rv"ElI3!25sPbXKhK%*p}N(7|.mH3OG9J3c2N)(v9n
L]7`9B61dju+,Q82DL8/z)X]VrFZi,k`v6e[O,tHxi`!6e_6;]*i5sa)5"2+oB!T:pnn;JQpbp?~
KfUmg9oI_@WV"CLY:YWyU97M05w&]1kjd!an^>pBD8kPnX7]S.xqz8
3p$7q!ZX%pus;dh:4^%}=];;UMx-XN"[i4CLiw1h2SY$Z*5;s74j+7!mmB?9bn,)%5w"W(=mc(<9?8%YvhZiVP=g%p8WR6t~Lt+%9k9dC`g4xqIj7][.l8:y%QB3g2ab)R[R!?b0Mwck*#JANN5xZyfXJvF5"-$x3D#&_:M/mu=08M8AR6wKBYTem`,zN+aX3:v"B0W"#JK5U1y|R
.;xaRkU&+7X
s}du_`];MZ-1j~k_+G-ZM":q(C6m9Z!C,c
tHjy_YTZ.yE^NoFkmj{;e>+%m`!H7IXO!f5]=,O+Db8.~ZEI`T2b-+l[#*mI-:!]QL{6
uHoZyR%`/y(k?EDF,B/H
Bb|5*_i!CrXa3G>W):FeCZDb&S0yWYnY|RZYE^KegcA:G4DR$I}gx?gr%RsxUu$Q/:z1LUq9?8dCl
0_F4cHlV=@+%NInbr"4,9wnJ-]>3EHA;/wjF+a(nbO2-dBi)lFsB]u(ZlGwu/!t2nF0l@yg$3xWinH+m5UDv6C&o-",sY.U7vviFjLs>L03GJZ%i[H?FLeMn<Qdpx._=yS&b@ntb8TI@5b!1*%X5T4<oZAf?mn5&yDUYrr>.@TS-ju|nnFfiATBAi.+8k(`%z[u^r`askS)&]ngY^R3Y<+4pXfW@nu#$]33?0`sG8u{kdKb90X[$Ai{,!W:;
O(Q$-?VMvy./VK+1N7U{Lz;yB`fU4tr*5IoC3]DM6"bM:$DA2(K`lLeGH@+Sn[+MvD1br)bE;RI#$jQ{I-`$Kr>^h^:`,Y^gN
5+Xa3J-0=liNV&6D%dDlMU$(Xdi^.v;xe2h|UK.2Ybu+7y2">8T[.X^|LqG5J-^cd?HWg$wihOVKdr2c=1%He=CX)vHC,Tj|[x3V:*dTbE4}AqD)on"esj;qVReG+{nl@Mk^!,,<%H%&T%?TDll^)9QHP1W<A*>E&!0H;$Qh&wa0_0uo,}[eB]oTA[0y>3sgMk`JA:N__.$`8$HV+?+Ug=TtB`)W+7/y.<Gm>I[tm_g?I`rr[8%5OQOA:/]o>-0P;vhhgYv0tsd.aG.%Y7gToZOP#7=/it;.aGR/&ZfH!Z^^RH3{7O^["&Q0)wc7yyb2o=rKtz*|`G^1t8*ArF*fS61;>~Xw0;&Sj|7q_S%deg$d#&P]l1VZp~&(;a(AByL
%#;X${^CwM>iFy]S%7[redU|/y,
z"Vz.kv/yw^WBB$kC0-`6Qc~J-G/*050
8d+Uw&)-T7_@~goVU<CsTp@+2>2`Qt0^c@";O$e8jOn/#:$MQjU6lo{-%M!9$q.xT^0LlCDA&X)sl9pyN8U#J@uHw]=lrnx4sJ9P=7Y@
ifKOy
`,]V2)9if!cMgR2z.{W$_1$3:[-x_!J+(!H-QwI0s}1Q-hiu=RUgM8*lTF?{lf?%gz#2
CvxWQiGjDp
=He,*lTQA-OEb%%clkVAO.mH>E(>BS/wDLHO:$F6-N$C=8+!!fQ0Wp.VxO/DQp#ZJK)c#?N(u:m<[Udnwv0JKC<.t;9Mb!H@;,j+,AEQSRq^KV,[`eFAZaeGk(Tlk#iac,.NEKL(8)?nB>qOX0a#f1@Ij(Up-KOx)w^WE7j2@"xLN!WuZhC&,LJS^}2?(S?<`5=Zk1g,_J<fUOG"o~.MJ4b@WFljK2CyL;AK=X4bppAy#yfZ3`:c;%X!qOKc">M
,CHyS6H{<JK
Uw@!xx_dg%mz)PXw
9Va>q([q(:%dmem4xVtNd*9&u8+iqBQNNa{(nG#7P:CYNOG61Dak(aQ/Ora*MdHc^4UU3W-u"ldI/N:q&AzFQuM@vJ8X*K,k1
t1v35qqhCBu3@qmDpe>BUwM`wsYukFo(h41i3H1j,WixcI3G=KT/"59n*g56u5d#p<3Al/KN}VZ%AO?Asp?2bP;?TZ^Zmr80Dv/1*,lpUV3Hw8MKZj,KT%9O_GU8]R=muEvr/w59_4`?|Nd9-x,.)e64>E3gC9`
Plco5O*F[Qp0G@vQRo>n|+Z+_Z)tC;U7m]*pxK~3P-YHg@EPDQiuBE9wk4DCB!FE{^!#{ff5f6lCtALI"k_&/J#aKPiS9qn9gGSTbZMk:EHY:0m5L$t_zI=9QqU:om-na/*-|wM++R_<HnHj5Ia`&pvJC6i1N(m-2li2A
,=|
:M5Qq?dG"pwEl-JC:=MV?QlF=*)5~jK!Ijx?2;Fh1S/Fa@;Mc';case"gl":return'"Zu@r6KZ+.C4kib"5-#dX`uDCjRF;RkS5K>RN:v77aa5Nd@TS-;
w$;c]*5!_MTN.&ItKUhu?Xhx9JCxxf636I*><FuJHt+v
x-;jwPZ0=Ql7y_`;vj.2#7(WMs"@"27w1P>,raY%xX#*hZw^y,mc5-;>nDgqCkpTV(4dQ!^A`Sw^C;r).LeuofMk"LREx>R%I?FD5BcD3{^kE$OlX7EgaJ9oymZo43_CH_y"Xbr^wRt$/Vz!x;s25_a"sh9D1#v-Pk-^+"YIX}?oP!m8jSE@xcFWJp[>wYHBk*y~$B[PS3fg^6lXa)LXHOab*U+Ak{#Pk;SGmgf
^Z&iU~
1hA)3<f6M=gsA7*cSE0C[6VR$F7X}uxsN6",m067)%53_nm[)!CQy_Z(qC^^W+3I#uBEIi_?8vr.f_}%*eM15
`y-sYS,AJ7R*d(2x&+|<=)c#)P_(yi`x{XWV"u(DfSY)FWmJxLa_`;;c^n1iQ#A*U
6K[9FB7vyQiYIo|c._Yz%$>LcT1lZ+}l-:7k9I5JfY;Ek!``iC81vNwrJ(3OzNGa9*:t~ko%Qf(qc8>++
Fl`Qo?<Y[R(I`vC3x@&s.q<[iGPDt)`u/h>PX+g.@aQS7j3!M<<K`?JN/]WMu$l]}98[_Dh.T:`
YXRvC(uv+*]cBiw#qeVPQbfkBny7"IIr^WI7@>~dv]1.J?7l?h<hmVlUrME
,k2uXrP!!jx1iO)wlas7|bR`RY
Nqk]]Q%"h"
`ef@hI?%[e<2?,L<`o+#=Y+lchLyld?f4.fos7:?%6kuy2p#
X4QP<2MF7xB+gQ?o08pHZ*)lh33oF0CSV]xp",@Bw
(8Gh-d<)I!F:3}`(*):JmhmW!kDv>cr(cD>glbr?M*u4mn&VQNq<Z"f?K{I%c^pv-G%0Wf2CW*2E5WMT#UxYnp55YeAlyy9|wo-a/zD:lV?:QV*;ESMcgGEdp/1Zvy"M#gI{P74bx2cm%McoEvxx`^cjuQJ/8fe!lc]]*Rn=[^V`@|<5&CIh3/KGvd2@xDSA8z/Yw5Csae({jMG
s&R-6u$_RaHBU![SZER"[E$zf^qYXq*RYf&l?JiUwtg~]PON6Q9v-F9Zxj0<fqR}Q,ZILs7EPHg,Qg?qp%n""XmKhe5c0VYx`Xvv^hJmCjma=wMN$_rWNPd>-A#4z"Fh-.pIGku,!UTtJ)g]XE0DLC_QFKJj9!Hqtp:-y}+YP2NimV8L#FL<3?;h7Pg#L1o[?_>0x
8+gj@Qx!EosO)VypXsTnhOR{]Vph.UJ+$fu3=L0-`}XudY>(bUuG.1CKl]cQq!$>-?0-sL$%+U^NX!GMdV`^tbqTm)bj_]&Dk~nN>,qtJa:>js)&lSSaWG3Yp@88dNg^`(+n8ji:>jEvwj5w*MrV3hrJOOk0^GD3I9szk^h@I-D1@yAuR^Y-dBr5>ix0Y-?kbcZ4&uIz*%CC5]N!d=A"ae#b8{N>Y}H;>=ap,PG3>z>A
U]8&)pm_7k0*B6Wo/%/tJS{O=r2gkh@M|Z<wlYdurX^^|ccKQx8cQ;sB:xT
A#H3aA86Z$TbR
k&i=(-c4->uSFy`Ip2a]$N&-n!wD#:6]K_;Yjnat8,9*tRqlN@vMC9@^
qiNv:Pu./D0}R*H4TN&,Jn`$-WiQ,i%c]bGb,
c|8[E8.<
0bf_A4/I{t(&5lZPTr)7Nb3-,Pb//#`mgQc(O
Y"X06BXd.v/NIkA&@"c[7qGd>SA3k?o10OtIrQt
>XNsb2OMZ=(=PISd!@sprykkmiIphBM4%RoALRJq3>f?AdxqltEA=6NPlW";((y!O
|G-.Y]N-fA:k!tiNjX^,0f/T6ngcFn*
4cVIx*
A!YN2Fqj*w_8?5W-$h^WX=mbC!_OlVp<!<yV>&D#%dNM)2NhAta6v]9
URL=rI_;o_`5?|[+-)/1mH(x`^_lo>tN09t`X-VW4Ox;e7T60k8#w6bzaJ*bavm~6&Xi*?&D#D,~87<W(!AU_[&QT~^d2+?4>Gh}nFf3bBBsLtQmA&Mh@f":.Pn2k]vy
:N&M2.`O&9^y0,{&!l*]SS%qK,g%7U~Vd3O=cNx"#1-XDe_JJM^l;rNP<.??TJt^@3UJ6B$E._8X-Jc<k_P^5b:vwy{@:$jWWi@/R8p^YZz+M+Ym|4)(p/l]u5EE|Ia?jtSX/1PbICd-<fH/~fIThl0l$Zc__YYq8KCi>F8i:g7Ra*^+x`ce&I3H
6.ZbFxT&.oyjSbBoIOc
M:-]KO[)xCDM3P@GQ2bz@74.(hHG/h4Q`iy$6^/"tkHE[3]o.54)MWNFPwTI`M?rpg)yh8wpfR^ukIPRD[U%BJZ05Q;URB
i6TCE,U-ETZd1.a".^D23eBJ9+T(Lxx;
C`a["rFqj&g[i/k]-`eZs2.bZXkQT3+$E-]8%(
]YR1]Y2Z>@#a!qwV8L]9^24UgZ)0lPvL)!8oUG.6q#n?3Jyb*)WK/=7d)3{09DCifV:vSHgwU9R*Xw)GzeJVW<sg4u#b:]!2kA7%kRHHoGTM"W"d34>JRV"r}I{W[K0b}
_Jw>B"u>(Wb,6J0`TdZ?"4DPv*.6R41$pQXF$pQDRQF)0cWiA8MLt:JH9X!V|09$cXrMie6L~hlKWl*ARS3c
OK/oOKh/
B4AkN&a!^9+!A*J@")>Gf9Rs2_/LrPJf|E`b5S0J4b-]Ip.:X[
2T-C-^PNKIZbv7XJAfP(/`p71E/&5h>eiNv"@dX0O9x|MuKMsWcw.m2$f;ZBb+e:6#jD&avbCX2F(-gOF--uL3OYf=IP@+F=FVdj+Xh_X]n+mWc+Q&b],UqR8)a$eV+/e+Epb9C5O&DzJt#oW^#__)d<h^9*x4?K!1S5Y24$N?PvD"1Uc`_K(4lhI1in%2M|-Zc6^8YqfW&Z&Rb%aD6Lf.GbaOb*ih1RoGlEcFRdD.gtuwy>"3ybr$w_%"C/5p4:k}GEM,qFo5MRPU22x~MCmF<9`Z(mrD!GZgP.OR1BEp9Cfn2JeU0Il&A*.#Ar&5q<:r*GRhPaFd^cjBI?Od:rL*$0;
.llE+b82=2%&$&3(5+0&`Kk%Z#Kb7|J,!*X&k,qu';case"hr":return'!]^@r6PA@(q,gSg#1-#664*DEh,bj+^4vFKS8W)&ibmVRU/@Iy!b"2NIC3rOx39uan_L]B$ep<O@tg6w-`%(8[x?TtM?3]+SJPEfew/+`gPx_-vs$=Onj9^rTeIGQi3hjIs`#n@]RUfsPAHn}^}Wo,lgdyx]Z=7uaxbTF[P[K@1cSt?C,;iQ-1}@h2S>.`ghZ_e20<K#,+C@}+qr[Q|?H@26Q[.-.aC,`4NbN?Xs:kJECLc2p*{IRj5u@hE9^<yNSrUX!&YEo^h+,d[5uwqy.Z]_@
cJU;hV>QtJ55B=}LBHGqgr6dS;-q3QJQUIc9};OmNJfCsWIk/?{cAeW2JIs".$Ms?b;8ZLXMgoe90qj:R^.R/DfK}x&Nn@ll7C]O6Nea})4jJ-0:l?yHNM"m|N;Zs$M">YDdR]7%Bfw7~chXmnDJ"^-Hd+X={Hr0@OT*g.FGx,]WXL-eY.@e,1IKq@MXcb%<{!HSFyq-QN,Q+@&gKoh`)_.9mkqII*p`W5LsOSoql5L@Q7zrN7eFAh]R|DZDAS0Jrs4H]CEg[5qo,<zaFCq^dW<78<0>RMU<5)s^"+zeZ=:ft2E-0wqh,"L
CblY*BhMWB)a$D-Ii56
_Xz5
/Yhxr;Y0MKK307Fr56WL*[m]cm6(<
bzL/uk2XAbh!^;p9J@wEk_m%-"*pW%&m<e8uFPMyf9x!CSaY5G5>E&6He];qu2Pvdv_)Cpv_J}diPU@q]l$k"c(F[!*^J1!.&g
aW8<hY<MFBd!HN
lY=!lc9$9.FXt#rAE)RjNdU5d%Z_-SQO[eO=!@8Nm>A,T,F$noGEJ9[/"Vu%A8G^Qe"`b|[+KT3vU[WOi1MJM)``ju##Sl,cN{#h
O;2Doo{J<^G/>4yld^paC>5<v!hQw$]_#"tqWV-^>Hwbuk8PyYh1v%Td((#_&5=45+*3e8dxZolu*bzMirDJ>#HluxD@;p8m(kUy$dByDs;b7Mnn~s7(V%SRYe%$uvE$Gt,YBcBj-Ap3V:{"mqakPx#!)Z[k7];8c%6W
5>=m1S[F!)sm&[MD4nC<M_%-l6C%FZ<reZZ<Nw3b?jHxX1F;j&/((b.$qX#y5O^RfgA8e06dnz/QD]/kIpNnNL)w`{vf0~ueuehWfF:/5f;N7a)+wN`!u(P"Sdfp4-VtyzS}Ur*2I#^}cbQKsV>:IOjR/P*6"@e05>1*5KlMC!MfD(L`%n"{#Ebfod/Hi0uvN2k
&Un@cCh|yRe8$?NED++7y}A61:Kl?n
oiI?m/J4-iFMEl)2bK<j&K.xLF~#"inu)ODZvA.AtLbx%8YpM3+?_xWeKdm]C.qF?ZLF&YEk,w~HRsT?f6[#C1Aij3}&J0/VIyzqntpvW$}Ez=Wv,xh
`B}(L:lsEJR<dNdn^
xw8$=$6ieKwW3"<,#A2"
rC%,
Fq$q0P)#1<mjv1rbq+Tefh"(nT>9~t7y!_,)G69panh.<3/:q;+bq<E:<eIj,%RdIwaoQ,X?o%$Q@4E[e:V=e1<o-R,/Onl,
TOeR=IRGj9<djvg4l.Y^tZuINRmxY85C!"$>op&FnNEU:HjWlLN::13~+KwK`2GIL1pF$zLuh$=wma$E5;<v$fJMv5mj@
4A?gRC"3WTWRlLL/WAP5Kx8?_,flb|x&WM=mir<1>~[($>jM>K.s[L-=acXU6k3;LcRk-n-Asqk]6TV=ie]f0yg53c_~KlU9_O9F%ePMFB,l!VO8r9q@^uZP98iPZiZf"lZDNh<u7U%PNz.tlJ/eeTwQm&Yn;y;|h_Kj/:gX;c#JtdZJLw,&Lht3A*Z)OVa^(0s
7UZd)~d6oGJV$b.32A3Z*C!=sjK7(_-4g*2d*>MMdr`X
Dl#*(dY&=w[hT+~mo]iK{[++a<*7@FXffj~genlws&K];_e/$YX?C(Po%K~"4?mQZhLUbw
35Sab[fIro*Y#@K#6j%}4Ln-Xxu62W-O)ULi8GbZEOQY^.PI&e>,K"$Nl!eTz$5mYJJXXUZ{Dm.YZlrsKN/-o6A;/Nw:iG3T+9Yq7fUdwJ#.^g-FZ*0Ye4B"ymiEyQAICov];6fSkatxCA^G9o)Pu7(Cr-yw7?L0Pg,OEbw7``VC5{RPfn;G;t[W*<BK-/Z#T]A%<">t=1PV0UvdW-(ZgGp2Oo0u<ECh[ik/Up$t",?qf_u-q4((HJ9JBgJw!^DV
=^q(.#Hc>@q1qktil:`]+_YQn642MG(w$TB5pu)^}s;3w^=hB!N)HIe?6#}e|-51dj
t4?7adYouIA
SlB]aA=Hw[JP/+QI7427D7*0Qy.kCeX5RFy}iu2NXXN,W./z%3d
Q3sUZi1~:
mtWdaT
vkOQ+2tlbPF8HVVD1%!q32=$Q>"-4`-SdE)on+nSIjY"Tb_)wA|``G<Iq_VaZHz-[
J.2Ilu?E
GZB%f,HeE#"J;JB.IE>eX$[tFQDJp*2HKt={%P-idT,S-<NYCV_0]@6!8X0b]#+sg)aah=6^iz5;u
9=L%u7fvGHu
&1aaClV8J$@p^3_f]kvp8=05k,c|$~o!Pxccbz^ExV
EL|H&G&hMo$
:,
(K.~KFmgK5HEo+o|0K.lOSk#9q5^FngW*#i@Et`ZvuAYv
r,n`6}9DZrto<|e,sYD_
]h@0}[X<]g%NN>IBg8xF{Ugw~+.;:1`?9/7mQB]T6X*wp)2&>72?f^@1_K)7<"b>9REe-a<y,p*s!V?6^mD)h/
*E+^x"&YasV?V#>z-M3DQe/!%B7)?U(qNfc@d88g=jo$dcWp;9m[B7"VV*4?ja2w/YGpk,.V6Yir22n5C=Pka2xF6159<wknv^
"i8IaWM^j@SCAkO-{xKr:-5/r&tgx:w*^Cx[7H0vq0}tuFh9"<1^"B2C6[m[!3IUIi^RZNrq}P!-se_fh(HQv#hpHi3jzhMkgd=gwJdGE_Wl
l!Aj]9Q5YEliF(
A>.^^v5k$4XKQc?KR;RNW)I+;uMZSrE_DZPda?pMYebA4
u.aH}Pl"JECAp^=uIH(O;N=#PJ3lr(jZU)!0=/w_5,wuGR(q^ul)bSY
<hpWn?4?W*SP6(*+0;=BYp@-}_!=ym;uFQK=V^zR*mb8/XvMxBfM%9gv22MjcW./V[4(o;FO[o7%EGY5Wgw*uuGJ*T&gq<2c/X{io2$9)YW)bU$!9g[9L&M3yf&*X2@)w';case"it":return',]f@ibOZ+:w^KU39/Q
d0$^libfCL$z"2+Nm*vj<]N4829(L:q|a(]b=hb`_8z&q(>,AKO=D+/xg+&%7sXqt(cFSdV=16cMG``Y
L86(|n&H-Q]8>n*)8*FXalCl;j^`+0t=JU>C?6N.0%5Dlv4!V:5?2(fd4f]?*i1PFp_9sW~0mqnwsCDa8r~[]RoCEfi`CbuB6Jo4!hb@TyJG$FBL(fXde+Z/~(M@d/1>}?H5Z=vPH>+C*.A]&qGaQOX`1WMk<Ed%uMGorYFls6eOnPA`rRywNA)t.--6%dc*G8V)HSW)yl
ZWS7@VLEk<A")v=%*&vz,3cp(lP&4TZObmP?[4C{]Nb+X[1lNC<MdRAU!T.YE#B
=Z>"eHE6Iz[Cs/r0CK.gSJ#(O~LwSqXRD>_=64Ks)Pm!lWgG5#iSuyxy,l$OX4783lh>+
PG3iF!NG%WO^OOn>CZ@w<CBnbN)Mh`:9D!0M6jn"+Zs&su:3t{GxlB3@aVF^e8YzchRaG*Bs^9jqvG$~j-t!bGHqOZb+9j@4_a*k/WoD/X`BG4EPXqV9^Pyy1TO76{=uTW(b5x-wl-_4#H6?6:f2Fwui-C,J(XE_$G,w7?fYRv,^lJSs2mdl<+$@AY=+6H%b<R#*
0RUEr]bKw5()4h,</mItk!:C`IeGi[caGE/Y.A-F*2`7Sc|i<5A8Z(#`>p3`VBf.r[6YU%,]slJ1ude?s<mDiqh+|]|1Qp)8#hhwohxeOc"VOt|JijQf~P3pxTwF;S63SlDs*7I(tOD-Q<c0zPv.89k=ZP|W@9@O_VE7rQ:DsR-XuK%;$cT75UKKZ3";my),-3.miJ`Zy/s0}VtK.KU=)kX4<+98y.Mf$cH2o)p"@/T4F!dTmDu5pa@`i=Vu_UM,nRd%3R$#Z$TL=*Non/p<RU.SdyR&*&~45!r7eih4lk@D
F&!nrh:S+)LxoLSBUpl_]e0>PrJannFMeHmny|DrPdF9KjK9ISil;LyNW|%I.M<cI:dyrCj&d]#zCgoWTm8^v31:l61?4u.+%we!a68W4+32elKq?KmMN2t2yFtFZYa%,!NBp?<=QQS)]XudWXvl&pa6GG]PTH2@qo.Ak3+=[Z]M3v_9cIJtx)+WhJ(#3ZHdy]yzCYXI7^E/UYO|p*==->^TEY1eQN2h>/U&Y#0
;>!4,FY^_@%3F%v:ne"?&CwGqza#-DaUHgj:r"y5V~Dl<T.
rB+)f&J6jWiZIV$C*{(<1),60FA^,so"38OV2o$Nq~R+gp*$hR:Cn6Z{7.=rJda%0@P?e+b+ytW8/s[w&gFw>k8)#snIdhxUt@^9?R@72bfqS

*Y`vn;cfm8cPlyV6^q1/:-A/_g%,^TrO7jQuG^EXVTvqKb/!"d*5&DE;Sp9_Z0j?bs8a[TZb!GCo+$&>B_[`>TRs?<9Q{0w#d:ML@b6dIdeih0pWUsgx!3z,1[)HEGB9.URx0`E^lk@x(r#6@`U9XTu*]eyu"Q,g)Y<DWciqP;@PtH/_58@[N+[h*ZziU:eFz<r8)oASQPu_kjbj;h=<Z3)5{v=#aJ8-kZjH?uX/4WZAtYMDv.`p~vJxjI.4"0EAzReE&4TR.(-Gz;yk/kL1Nq70BdgTe&lrYMrn2I#(.H/Y5W6+%f6i`/xM07,=mC2>,.ZrQj??mWME(ZAI>k3Z6v2X(14V]!hB~)z
ql)pTH3ek(vEZeUtlC%C=bM)MWP#%;rU6fjc-u4T|TA2k4S&iaMC(_u7xN*^6UcK5<ZFwW^8cHju@b*Q!/S4:^zBx
T&L^jl*fRuNBdhuZv;wwg>-@+ol>h8R<uNxJi"T*RbX%J]w6=1pidV@l+1?OnMsm(f&?WdT+kHFh<
5
-I.vjS::gEMSYq(wzx~MAK}1
N^fvF_9dL[)?,*w])+y1pq_*L+s4TT?Sk9pzO:w5x4b]l7iQ0<,U82(J%trJY6;!IwnbgU*yVLFb^5+I!S>;H+aSW~9@Awsl4WEA+*GF6L`)

EAL#^50GwmQiFwl=:E)L1Tl.LrxmJf+tgi
90^YWJWS9U&KNR59J.+(P;Ni,m17)ZfbSd,mG]?V|I>$s^x?cHO99OuT1m(^Yn]j:1u0B+b5
oIPI:J"s!ze6kX6:31`(!UKo[Y0}+4U1,<F(`XvY4De6n1y<95^4vCafcD>8gV39;%y}nVUE,e*56H#zjS2o2XI]%_Hrep>g<"G3s7wv&!FsI!0hIp7um`oV"#+d+(1:WV9S%c@u6)qTb"e]0ZI|/@*p/un>`FQ<T~_z%t;d7]9|k(D*FwW_D*@:p@"[yfw?X64urtn_&v929m$5;`j@2RH9Y;#@[")KFCAGD9a>Ic=;[KUl1IIEC<u$iAYu`bUT43AXv7uFJx]oZ^w+bL6[DnU|he)yDy&ZH

Mf@mM7]F[
I8r@#@c5p((Xe/Y9D^ap4&LD9
Y*4?S*rH,k~uyo.roRd:0Z7BV_,v2:JUmy2`6sP)2uos1@MK$D
X?;L#s+C<]D-OQq2jEMrHRKRZ70|V;%mn,)CLc2+
wV=1:0JM:Sc!kE10v;:NZh1_|7@hk3jFyoBZZ=.7K!b;eZ{v"4gFb->;r2UTT:?i0M`?iBirP<p7|T3*sJF792Eaj&M[,1F@%@O_N1I
QBQ@vYUD2k$e,;0r3<!+(v]Wai]7ojFrya-#+E[.TcpW*V""Kf,^.^`u_?7X<&;n/-B+HJ_vTj
BF&q"Q+#sQ]?oLo)';case"lv":return'"s`@)g~Z+;h+HtZCKT
8Oy!`/0ph%@Wi+22_ZDI(7Oz@>U>4+,l!L"Fp^/34+ri1>pUG|6LOBFW@O$M7JZL=9eyJgscItl2tC+:mmleNv^6]^w,JjKS+#YoE@]a){)3ZL:?xVljUgg;m>+%kB@om4v9l0xbt*t1S}@d1|^"%BcRb
qIk,?XbdlC,vRmGaTV?P0&&_[Po/u$-D%9nwh2U|gntA:iK{g
Z}_)g&s{Y}ELJpLn0+tGn{C>y;t+po;xB%h%bQl
GtkzH[IY;tx^:"6UvzCd+n`7,K
uDV`RxTa>
vSiKLH.r[**%f[i-Z9pMnP28>#!O/!)Mq/TM=lw6M%87mBEL6TrUR#.H;dGllQ{!RM;B80Ammw
bod/tT.m?.ps&<vHA+-
QMbguF+XUC)YAli@>7![/Kn?(h9WwQk+*2R
>"FhUD1VuVRV+NkeQv<fxj7akHZ^1$wME[9/,+-f/@-k_!]+f1=jM+sh8}a4fx?N>bmswOwjInnj^2]aNFw%x:NwE.X}V4rp&+=agSMk(EJy"vBfx@WUqZU/T`9ks`43?fm0J|cBa6m_YPkTg+an`UFOeL"(_R-<S1n?Ob+y1[Q^vZy-#t3LsHYTWtN,m2j;yC*[nuKnH(]5*?&`ePm=SThS0Oeyl{Py2cO&R5lw2O)lo8Qxs!ebS9@[J);PHeTIN&gbZoKw@|,Xne2JpunDwo9In0Fx&On(m[g&eJI6@$r/XAXOX3odwUUxuqsKBsGEu2`xv[N(AQkYdfq~XU>z.=e$xF={X$IW$U1yT68dujbUKvZuJqglr_:JkD@2$q^.y7lTgp+SRH:t4Q+A0UoKTM=UUY[&+@,%Kuq&sFP#j(8?n7U7-)K]]"N.?fsYx?xC4Y56ssr2WV;}nudAaYp3qp?sl+[6B?5#ny]4u7_OdJX~6#^&JWw`rZiV;r&vLz)&osu|B4"CtFW^.6C[bdE4DBa@TSQMx9qew6fK_hA-AM@z7~XH=#[G.hR3G5PSx~V_T8b%<[K%$8UtN09?XtYg(2St,_3:ZfyUV+)Ze-9iw57HxP*y7~llxL0kLEXsv=g(No(T1sJ<3[4D*HA_dL_=b!lFngfN(08ATL-I0~><T$u}3i%z^**>i?g+Vh@#Gu*1P)Q
VlW5dGEc"]gl[|9D&X>,g.KUkJ(VyR[&rUxZ`}^d(knJC7Hi^Wa<e*ZY:+1inHV6Px8Stf1PZK9?7~?*BoGAUz9Hen$3C}*Oh?13:t^zJ@tp]diW#H#(0w5dY7>~lz3Jl,NrF5Wg%N+Yve82ha;b:G
x)95G*|NY8%BrCS89Y<,Ay9bM8Oy#1Sr$*@;>UQ(?H|EqV_$(wq6l&hEv4`NO#("&bcJMC9lr$f^NN^AfnZ2Zl<wuf;D*`*9PO+cq<*FyI@SuZfu&wep$"yI|0QVA2[DvSdRWP=!K@g6OtZXddknAB=#h)$2^YvbLIH^`TeUvc-YO]st:iah`S~x*c0TnPB&"(T5J!,$s+MOLP]X{2)MrPMZKdk;bHteOtu<iB^bYlZ)k]r[q9{m#*y8==aHcJ~V@-u<X4^GaTu"Yi-,SDTWif?qeB>u+xks|pJ.tO+4ms[!B%`8R_WBAe|BCc$RvOX
;Y@>-dA1`MSP
LB<%fK"9/`;p/U"cCva]bUsL6Y?QH/-,s6%`15I$1nx6&UT>unT@?$/hPCKO*L])/r,37Tgxq/"sI)8)Y`"mI[Xlx}A3#01[:{C7T25e+$uK/7p;m,UGVHY)v/3l<QC"r%!]c+/+ek<S-/Fo9qIC3G&aK8d)SYo[Y>e5U%8MAGVk)Wdz!lAwFBa4<`_%%>MuK!pRYkOe46<ZqB(].P?hXhU~6Py1/Mp#0PU*YhL1nS75&=k37d!4/JG,@}(o6.W24ju@RW$LWuBtuiG!eeE67",-/ggW:k-yua1dm
(Gy@ycUDy@nd:>L;X&n!GyRMZf4c,%DVTj^_G"cC:x]IN+etfl(f+V^@[)/<mhk1ThpC$/,T.zUB8h-N)6?+7,9mr$?J@jr@H
7,lZIwd|iz)V&nO3N,ZBY~)%_2/#[A),ctpu)
iZR5%hB"OUO4Fi<8;O,IRDFLDY4_$xa9L"WirD?89B`4#L@M"k<2f4RdHYl/u7@wWlhQX<$!k{v4=X_EFiPfV+vE6Ito4~/0$JI5UN--8#@/g:ZmwxF4Dg+8ij0:0W=0.XTlwR6U6JQVVp;GKcM!8)hWsTif8"Mov&^ZuWM&G&y8wBQCX+WhadGO7d&hx:`l*&WkdwhENj1B95N*%$s^C--k./t0:BOGb<${,IcG]<dsZFo,PTTEH8-ghJ#[$<YE^|A:36ovjdyj&jV;4jKIr>:|HFF4<7uq6;xHuaiiZ
n6/0Amnj7?9%N<;gxhZ>i0&G>9n*x-Tn3/A29w9oah5wX%h~7OGKbxd(/Zd67Vd&`8PE`y/KZc0bHXiL)yQ-b?<".=4`WOpl
C>-n|9cB`#qA%<[hC$+>;wraPXyO;)?vSg^.0!9Kq.@(qK[)y:%Ja#L>^Ed#NhysauPcA[$ML;ZjJ.phV2V#MG
3E:e-Dg2YpFUee5WXV`U[qv:j:nWJ?]Q1A%-(yRj&lth4I0W^P@&cIC=-Zlha80z2LY
cnH6^q?9"goQSc0FG:QC@)SWKU->6~gAI.I999vy(M2=i5vOiCYsm*;@+?IM-Sk"c/o4">Q4Pa;O@^R3,cJ2;vU"ijx6%:pL2gp5Kep+gZ(Z;^@aNtD<cc0i6uS,%)m1ekw((RpD
^U{B6Y
iIb]l5k]o/H2c.&!?=?XwE';case"lt":return'.s`5pbOZ+#B4kid"*iW?PLpY?_9rj$,=>xY?+**
:1/;NI<6<ITQvd~XdKM,.M]/!:}v1MiMh090Y(<Rfr*-;l.20sRVqXkXQ)S;,<JQiFjj/O?nwcIK0$a#K^0u(x3"=/id
`L%<<|;RKVs^f-$`n4^Pxy4T0Q=!DR)n%;*CWm2&d?l
xO]pjCP_`W]q2c^@_in5EC@@S9e_t_oh5Xjd1K@)+tu>E~fM?6:=tKEhw.,lJVc)AGcstr
|!npE@FniD,k<fEJD*"gYX1FZ[@*=9U_U6:
o+s>TU7Ilb:HN/GYJ*>hNs-iBCr*[&ay<>
q{mI#YsDmMl%fV:|/=_C,NKlPJz"!L$om$,^JwD?&,5uZIEMbnS<.Ko/mSDfA>k"Fw3,WEG9/IR8rp$Eh#eSb5MoRKh3.uE`<*[-!`r3$H@dT++-O8i9,.9R:G6}hnv=&r^*#5M*IXNmn%:g3tB7FdXg798C<<K+%{nGHfCX$GJ2X.u`xq.Uy/uhhLVos@JajFUxGjuhoIKAvfc[TE3!/Kcd_LwBM*7{"3(Uh(:AFVV94"muM`wDfQ):#prW^dJ|A)xVgfq51.I-i0V-x.?QKmqxvUOv__T^xJ^?(ApA"BC^G6H/,7?n
jm:CHISU^<O3IiM2`]|A%(:6v`knwB
vFmhF&"7]/PY1!hh;!1)F{vjiE#rCt&o2DM@H/Lsn`D)Pg6uO:3aKm0xi}.,c}7xP{2d-i.]QguTxMp?nvBC3Ph456d1MR"QH7SK6FE"AdU=`07$L
F8(cu=yF]]_-x}j$=%9nOw@0a/L8KfddC}*$bF[^,>(ev[QuBz,$o;7rJKyt8{,`>mMXclbaxKn-_6qn&ha}B*M^.Nv57))>T8D/d41"f!U:.4/??)#%q@I$dL$KuK#EHv9.g$(*,crxXIARcO^zMBoLWlahXu]o9Oe0jzJqqD%"v48,Il9H^DqE9Y+;"%%e7o
<4y.*sUspDa*[Tvh.,N$22_g49xyVWHd3uieUYALROekl%f,a(8!>s}2b*UiGw|cw+nK$i/)vezRj?Q4?0
H]#94de,nKT[)xk`EPb&>2Y+Wh$:Q*6R+QYg/B2:Wq&5NUZ&-l6x_b9_"TALC2oVcb6D`
f!*ZD,]HN9b:41eKWL<}Z]8UmVcX
9Kalsl/4IcbgJ#hLY"IT|`0"u(%1^#Sc>fmc9V"&)-]q-sT1W&zEk<Y$}LHU{Y"/A#ZT<d+Hs62NWe]C<pLY#-yjC*"#s&;cFT`r&`X&=J*>?=QWc6^>dkhV~nn#1?*:c.hnRWmMXJ|:a9DR>p~Cwbf?9s"979]fC>u]=wDGB$^A;AWTN"n/QHoK%e3,@h,Rxo_OuA|E
ua$gGKC%HRqx89ZXYt:/Cs!DcAO7!XYJi#9:##P/jtp$TI-7ZW6`aX/R%/)<<2vq)=4!NqnRT$J,@ox8+I3S6o@Liw+q)rQxLn&K,cK&nTj&`9,Z=lN4Tr7+7f?|+9M/Iy;/Gz^<#"<+r2Pbjp9vp
.ev#U94_CX$_#G&tHf^J=GN@72AWqO"ZWbf=<4U0$VDc>!*Y4FU,J^9z7gPDEDlZCh"5Snd>%CrmFivlDZ;3&F>Jn+gW*0Rq.Z2P>B>xt@`>0uE/pXlZ.rdpBrv8<".dYPj^bmLCnf&YO0bKZz(z0lmb`X?sTb6%kw4qniUzw*W/h@
`w(OdZTDe
RHW!`3|]e)Q;!iEuuVVW}Cs5Z$c^B&GLWo3b#?ZrmhiL"oX@$oxVe4}$/V"97Cs?W4"gQ?Hf:wuRk_]WYO`7am?0t7pYwMg96#L6dY~3(h&GQAuC>-:/1RT)MHKCL#QhO^k5fj]%3VuU=AJ2O8b,^u*_)K2xg@)-l3DH;R[Mkl,p7/)MJ;Ki4GQ<W!#A4=kYLL.EuYpGhPI+?in/+m=.6EfV2E4gJ<DDGyA.pOa*Q@~>bRQ06sWi3;_cHT7u,c%!Z^fd;(B,A]Z>>ek^UV*W-,|m<l*5zf3S_*^3RklvGe,UhUFYI&Q8^g%JBH{#OXG;xG=ou(bhh<kT&"ZaKCZ3Y=B:e[Jd|OsOm%T81VquaP?&yMBp`m!Q?Ef^2`AgUUO<RY;r$2gi7D/Hn#u)65N2
T:Rz.[Rey_eYgb%-@rAIWLPsT0#d[A(~2t?,4pY
<
@QLW:S;4$gG_GIf[5?4p$ei*=.C0`J#7dV9TE6&DfFX(k^"Sf_PmamNwt)I4-?dS*|Ye]pe~Qj(qa;
F6_lI)O,IVsx=cwg{e@w_MCw%PGF+2T[&tNOWR-O@Tu1i7{=M.oPzfv.~o]3Dc)6MCcIr6#x%=L_d-!$ki.#cPosCRG)}&&R;_}a}sMPvE"#iJW0E3Es]+!mbGKy%eSlwh_2.`6JUk{30c;%jvMN&';case"ro":return'"]^@iaMD9?Sq^[}%.8$;0u;4Xe_(w"6_<N/BZk;o}SgLWD7I%e!3Nt/UqNIN=PB83KArZ"Aq-M;w+t+kCr5)
Al0qB1q>_jrYt@9E,@L!u"`,3UE[2r_z?,+n-^,}dC?N#41Hl_MNI1k]$3tkfEhc&y(bCE`4@aD/flM-`YtHncjRgRiCH@As5EtZ6rh!)*,bW!X_<3q7CpvF_?9Tb!n5C}c-X7xgNCB!Qi9L?&W=.Ec,m`u37mks!)sbHwQVc>X64wBQSS^QsnKn8V)qpDH2lPmiVs`ild($#(NBx"R&D$p],+mZw0)TuVyni19T^nXV.5Wm=Byc]mInPl!&qMbov@J)E$I-OzrNih+TFqptBYVcx})vlT,dl!INqNgu-n*HwR4xkm8Z@.frHfyC7t3mu7ay`ChKesJ9*HMt)"uUj2++1qN;[dhL0gcl^-[jszRo=p$l*:Hjp~@Z&T)ALnGB]/,B.n*QK
[;w1KYs.@#u1J$;9#ZmPkORL)E*TL2*cI+6Qf}KD
C#jZ5b|^.kVA1SoL#,?d0vluRqw!3;twReHgNtX
_e4El`E+t+n&OwWSAry7;J-Zx9>,_5]m:IB*-
*KDs)LSq5g!3y
80y
wC]]~fOq((VY&Hh<].Rn^2Qd{t*&Kso_>@/+l!hboln9%3RxJWb*,S@s%)VORONApsm+6Ob*8c@:x130fIKazx|!q*a^|1jR[N-hzS8$1+~HAFxswoU3;nZ/C4)K
."lLTK*s"3/,JE&>rkSP$Wy8&}F=p*w{l<$R*T;{
pYI>/6*,s3`OJ5iN?cM+%1_2.PD>=W<AgE]wt$5^m8plOM{YX)9`f,guH`_qS,C^Wb79&y5-K7}#:/hn:>CegukUv:*@XRWR&YVW"j3O[30<1g~7y>N/XFcet_Tdy3wwuy6jG-06p!%bYWeN&InDp#{-VtUQBQw="Un=Mw:+<6m^&N%;oNNqzJ;"b"r
#d3^A/g]"X@S`"d+p6&::3OTYJlIipQJxS^>Z,_f>+_%OOv!RqDLki4N;.c.IP8;acCUloukMIE.}dLhfm3kMQyl,E0k5^Fy/dv]KUw^%2xZNm@O?&GSc!0Sv@2k7)$)Wmo4j;8Kz6jKWt*YLd<fp!Hti)6cfi[T,G(-%<X/!-+vTnSZnjL!c*Z4p%7qSOB
;t;y@,I!N8XpUgy-*KupbR(Y222@c$@@VHxCu^9e(:L>=P8TIXj2Ksg.jo2"sj,/QD5QA23y$T6Fryy)>eFWB_M]<[JG$*4@Y^x3dCAX166sB+376Z@2jx,iMP2Z=CDh{!5Hwp|,.l7oF<wq};<q.F.qV<8>!H2&H<iwbpv@s3E"bWYEG2*EFz!,6J:xM35`t6}W(cJj)m2h3s%;rpvFf$#I+eM/GkG5M#//ZPvV<yWeZ83E
x1ySF@>qg$DK[blw+e^lg=[A+K^Ing6l#,PSg#aF-x0zK}0wTO[TuQjM<2+>2^p&A#hyZ?qzZVPYBqq)DZe=>fjgn"@cs*>d[vY~CTFOEJ6{?QOs*Ndm``rnqU`dJN9fgcL".S9]6}67mWS)GHwO;&R>*d5kZ+&3Wlj2B")4veiSH"$D;aTW4G!z7I-<B^g!a_?)C.=+6x3K5<t4]:bh/9BLNpIeo).H8208az$STTU&U/#T]9k?!arSfrqg8V4vR^f|ELFwA{oFP:/n2Qs;UivvRu#OBA"z06q~2?d&`)s<Q@-uRFF&-DnOXY6IudLiO(HyMYSWhCp
gbG,U"^xe@T+IY+&Vh7lS*JA=9dq*[J
h
8.!C@%Np!~7b
aNpAlU7R](S?c48C?r$$&ZtaGONaRJXJEGp1TwSpRRPKy_.cud{fDA/3I6bl<wM"w&:FA.9I%J_c=lfFB8vOD1o?gBcoZ0<5:q!nIOR(b;+:>-d86U`)3#Ip*3t>PCliVgMO4F(RL03ojo%yPYhhe3Et{Q1rYSFn&J[sw7bbttoK5K!J<hi:xg0V(W<%Q&A-mrMW=F*9-1r<Z>gXf8
J1vAd.JL=Mo3%|pa_|="/AY,6]q%VTqtk-WVmkd-k+c|IEV.OiB`,[^8A?Zft~!:-$)f,6sm)
!MPq)|D.-10*;YPe7V>nlAi`/[`LS"K3N&"Ry,#hP[1=N8&9ls/q[ZwkBXk?4/1Ew-v9k|Nw]$)l5s%:][i;eyWXT4]{t^F%!r+~yM.Nts^z){5VtK)pC9_5da!!U:q/a{A(iHk;
:U4shkr
dK_PPSK_+U=D"R$ah&Erl]z9/<vl*fr_~<6EKeRV~b4I9</BK(f-H4=I6cqUiSh=I:
JnEgxH"m)a)z,=9Md)m;X%0/R5VJpV-SC<6n?w%%<^
70BF-()c(rhO>U-nbpi5uvNpjfa>de!>=v*c]&5SJSuQKQApW?}c/9;PT#W4xq<mg#x&c,~s0mH55fb#>U+PM@8N}@2s?T!9C
5hsC.329.uwBb7Cuo=837aF3YE8ci0QVV[hM80Q<6i~G_&j*thzk/jC;lojh<4FHtbxf:f4fF>a>Z?U"[A?M7kcg^(&ID>w
KfqjMIRGUP<bxGIy+=)6:a=F~815"$A)+w,]F]vh
cA^y14ebRe+h=(`#H3R|9Sw@qhlGF]z&y$1n^MYP$)q.UbgZ`T5gG}HI.%/@cCRj/
(O"HE$_;tv.pyFOFA>Z>mzKlUa%koXSF+4>5fytTZ@3Cf2O,n%C.WnK|Mf(EF5b|q,lU=;4~6wUQ/V0TX7>zhznC"|_@)-l!H#5-PR@efcyY?H,u2)FM[O?lxJT)EVu,QzTD!iSbjvnqWQeC,KOqTl=Y@ACT/l(%7%NI6E
>i&8Qt44,ctC@hhmSf/=l6Q5<$u>0df,+h
N69P#,[9<%XTazC"1.Dyf8X=ZOUT(iu3p0biyAhx21+"E3JhKLcD%*,&jZbArW+:LTm9?2<_q>Lwxf={fW>LT?Fa
#LC9H28KGp]UP="iJd"EZ=/t^
C.iNpKeWr2XGLg8p5*eX"7fj1]m,%>j]+!w8oy{wwNk*}+N;"[lP5;fqypuFjJMfpAGTJ#^RLYxFbndXFTPQQOs/BJ,V{&(VZ#]`,Ugcpt,$c<;MN<K2GrFq}gV/
wg=w60+m(*_UD[!$-v;r&-ce4e"B,L44H|tytPq19i79>g&#WW]j0&iRa]CgX~PX
_klH"Nar87wjv/5/
<T08HeB]vs=CCI@OHn*Qezu8b}FB99EDdw)ao1fN?F?Z379k?4wlytg>y1a98ESZM6<DxO/>
AWy_
6jy#1?TuElr4TK?ddPAd-bfs';case"hu":return'#Zu;BcwA`+XkrgQ8&s59ByGAo<m_FVtb{Vb+,CBso1ekG;7+?%x3igtS#LE&v/"w7dS#u3q2^g,o0uDMLLH
XQLi)$n5^6S2z_D#Cc4%bm5kc,{EWY]deURJin@+|#T21B{D|*_rz<wqhn{ZQ1RK_k;el7Jo$KZ#0lHUXhRvB
G^2uSkLvk^[I3i2if7M2*(@q7mB*Y!trG.IABn^k%Wzo@ROf2)_&M:0K,OzS)$cD;sBXUDsuxXcz!GcuIAZ2O$:rZx[v^n_M&FK6#4iM|TjN3jC)vRMs~>EC6o}A,h$xI_QqlVX>@QL_|67p/5[FHgf&p"m0%+bg~Z^3?WxB>1v7
fy^.d}Jt,5C}wyL;SaLAP^Pb4JY#hKc-lo?uAdc}9P0qRHh+yO2.Id2$%w4VeFlZEdw!TxH}[hI^sD=*1n[enIm;])PW@*h+wRF{Dykvr
:[5:%>qZuwlrfgbOc-ua)@k3;1xZQO({TqEhO_*(kc^Hp]Z=<^a2Mxc!%|(>loa.n.&25"fpb39(JEw)a&!lPT4sWfjnm+YqQhT&Zp^B2-N&"kp9JUI/!TM<$!tJ`A>`u1O(6~#SWe7;i@q@ilXDnC`+D,:6^s@F(Y!;bMc7Hg?I)V!T4#GCdou7_TrbF}b5>]YMMy.;k#]vh51eaSH
@icQ5wfePwvPQ}1Wj"`H5k`&sR!N4umyu[VP^M;XT#FlG4O=X`dFJ^
wW]Df/6Hil"AYbF7wnWH&q"+N`Ak!QBh</LMs(=(zw$k.:&!eHXTwh)84L|f0;.];G>"ry($J`"<t-fHw_zfPy;1R*0v"9^i9b/$efNfvQO<I@}wG]v)KG;
4+l+@&a!0
rQS25YavOQYiE:?IFu6
ikhF~o*1SD^
im$.KdG<st
HI*"y2Ur?3v3vr7G5w409I*_:msh3LsAi_73l6cBM8OtJ87}rf1ZXt$;+46zrUXC:1spcSbc)AJrTQ8k$EkmM-pcB4[[*$7nkl(-*nL|qTdmW2jWYJK[+iDhl=0{f`&3,dbj3*^Hsc1&b=4pA#-P"6wy=zE6
i"rhD31yrpKIRx;nQ.uMcGD8aLp9>>,+c1=dM8LGfU^=DQT36bPm13vW)GLy)pEaQmdZuIbQNp7bX>2*H&rf0"8.0=h<e4#xcggvbeBD4Ctir^~u{]04(!hK=p7#_Sh7PO?OjX;+"wl22pt&]$[)_f?,rWKa#q7#^0g5:y:+XRBuG)@+!F]:t+hVE2RgvH<!o:`"=6`%M`h,1<:`6H>lz<#E3+j$|Q!y-p;)J<&`KD~3QGLMdx[E"#=sI"]L&uL12Cy^btd2X>U3gOrsJo9s
K.#"dd"6>!vVLPnsh}`}^FJ&9xYnO]u`&-=j*"j!GWMxBHx;KHgka:ObIMA=37
#/ufs]0@M3{C<X0Bg.d:gw=>|HJ++!S"PAdlQ+&#D8T^k1*7MZ49sf>9"t"q/IHsd:)[EsI_fNmJo
`V8UySvDto[O%)R5PN8X4Uy;kGvl_.owB#|FNX5Od0gAEQ;4clnKV2LZ|D!yr]~L#tKczVVi
aGnDHPGvcv4!Bvs=Bxbuxt=wveaN1pf+(9g5nnL%H29@vj]0efV[W"x`3"[bU1>pp?wGT>`:Sag4/*.TYC:}`Sw>o,@`A_mESplC#MY07(+H*`/<OPB+K>(eeWhsl=a`(0nf17^e0(Cp-_WyF?;2hECg;lB$&ty{t,ArGMI#+{:b.Tb^!%/$>b+C%dGzCAC."3V|fA#tN-VW)!*>ah+0vBR@D?SX?.0BU1kOC};+C)
c3{1>F.8o/G>/K?M74Vd?=>h{mxDJ45g{>NT5wB0hDynIWx
}aeh4,b?/X>/[psaoCqVMqn-xYN
!N_O/uxxZ"l"29WW|4n"r62o]
<$%(e@k2+ib-
LUtnILxe%)ZOD=[-"oafD"]/6]T/7|>`xl1U(VsB"cX$fKw^A|nv:X>
#
0/ecb]V7qYy7f(j%p*Fimm(q"I_lUr1~$QHLjH?)WNwe+=gQb
hQHQBC-/)A?(8f[7.58]XMR>xour>w7iFL7Y`.]ln{wVkkAf6ViYaQk?c1qv`v[M5v9_.ja+dV-`R7[lT37^`va|+]0$P$)<_~Ahtr;r?/(MjCh9bTp.e
[)D,JAl%j2yN]Zq!Wjuk`-/;fiFo:~.l9">>FxP#evOXEvOeM+-IfA30D`9#M5!!VSsWTd3}=Ot]a_gc`b!jm$B0(J_+1k
;BzJ9(jlnjn)S8Y$wu7g/.t[f;p2d-ZOtw]wf3dn/Z[m-Mb`9]qO`s9P,LhHY0Zfp4OEh7/
}X:p`3!
d=fj|EYKmSS-!d~%U1"m4s6Hn_cP`?$=?!{pk"(
dX;T]89/TDtJ+V{f!0-t<`*n.oEw-LR2)Ln[78@Ufe,=|qR*+MjCnbB!#X0tV0w$!"4/7-D.(&w=>Q;,iG>9@!3@l1a!9pld6.wdDpS!AP:&q8J]!$XEB/
^qI|$:.Gak_`v8fbh}"0)V^|?&(~Yu"DV@o
&0>Tv/?[+:<
DSTzOacCw"#tsNH3r+F"+)b"#0:a4^6j>pSZWx+^K$%+^@+S[d$,Xu&/^vEsC]Z/TkhWduAm&fGwue!aOA9=hh51MLxxIy9,E*>+y%^&4V9{^Kab/?J=#
=y^Gis9GyR1ouVY
]UQ_ro$lKxY8s
<4
>$.k@++Y)1pp>809x2UiH?>UU*nIyu%>?UBkJ*=$#%!tB)p:d=.g3=]Bj[V(|cO`zSJi*SExjcP=&aB6p/
-WA^"4d-@u*v.~g=
l"~rxCi5pU[uHaQ
xXnbu-lO-?BjW+Q->k"(_S^uUfz;qO1y$;d8|N2;h+/2+#6dqv<X<@a0
9QT
QZTqj#s,?`-sspQt6iF%s>B5)yF4&&hA/JD{;1tpQ%rNU?AJ_+(u:IJ&BnJZEsoF(X"`daQP%|qbOQx/&fZggRU.g{3B.1o;@t@dqU^4*.J9Oe[df@4eh)/F%%p*TRY=cl%PI|k6)vA^X^U+KQAPTJC+:y[&(GT^N*mvVj5{Kif"w
/kwTe`)K>-<3D_MT:C43Nm9^BEKMFO&8n/v2&7/Hl%tIM&$z6qjWiI)1hkGIYN9V;Byq_7DpEcRlnGOjmt
U(X9q,ijcT+Xs=p
E;iMPy27/[aURd$e&5lod`|BC?;Rp%)9`gvXy$y8`1"fY=.VpT[KV*~!
c7X$!2wtn[Y/Ab/}>P_jemkcf|kJ-[oJ+Fe@lIjVwJL3JiAeZ{r|[N?L`|Z"]|,P#cH5=j-q[6m}F%.^Ac!5W.)~i/L^ZONpS3V1BTUXKi:}ISrvS$]F1x?@<tyi#wL"$/yXA>MMOZ*`J?5.h
^Z2)"YOh0.?J>y4b+tCbtsiD7r]2
>)(<aI7pkj0';case"nl":return')Zu@ibP.!#=w0o;">wE8Q-jBb9+e}-SViH`N=-i`[H1,2%3ac@-M3LlXr8kwYra?7qX=KN)$,T0pjV/t-kWa9>hmjIQS][2M/A|qhvh@U!xuiY[c[,+!#,z$.^a*gb}h).BGJ"c<TX.^UB4dsq
g~tsEC]N#9(8wUs$35kkYSnXtLnVpRKfm.kVtSw0N`<]I?^8iOohZUexs3R0&ExQ=aM&oC/e_r&M[cZ[x3Oq74L>go^P&lmKZoH&1j;Mk_jaWo3rZ!xklJQcTo4zVcmJgvILDE?0O>LAiC8LiX>P>Dv,tJq.M3L(*3MtAFs43lH)<pxG:P08tvqU/OF[UjkJn18.7o3iEZExJJk14)trb#Q7<vQN$GuF<5xkK(E.aV274[uly3G-Hgi]!3W|=oIO^-VS`XCdlz?FykW$D`SRxwiMJ3.&e,r<X@=
@s[v6F-4m4B}CY!
,Pn@(193o~n;DBaxOrb[0/A"_MMBBEZkqa=0>SqsYKW)HE@F2F?;Kk=N3;9j,mxp(|q.
O?Ns2t{Vxul&C$unlQSP?,(o[jqby9?p_2,`57}`%<jr`x8P9/URnmcTll~j;aABUdKTY`D@$m`wefeJYWSLWp8^_BI1n3H5o05wlSO^1"#_JdOUXr/Q&1I#73]3It!7xhzgXgHOBP+d%&uKHqTw_6"Ueq&:Jov6[n_p[A.bgP<nYXe&v),&U;IyjS"E{bO(K+_+Gq6A}1YZHWXO(Jq<-TFnPrnk#rnRmbA4[]v4}D]<}6;MRLhP>9$[fB^$lLNX7pr*4LCBkGq
+=Q-}3h5`J-a:/]Mj^Ix1Ho!Hsn5jZSFU97cJ442M>KB(&j$}h&!.B&/+*oQ|ckY`](*crekt;OW51lTbUIS2vv6;X9ggbjJ]
jd_&.U+DnD{$uj2s)14a)3yEFXG3"m}J"`?OH/NB@WAH&&7UCqFvfETckCqA}N28?+3sqF+7c<O^]K7S+ko]K&FO&n?(6ba]J4dYyOEw=%x]*R$a>nqlH=&-xfTpuY%*p67>Qf5*y6@;9++fcL(C&gI@>+3$+:es
Pw2%v#0$N2LFEctnh3_5w_O5H%=A6Tp4[.>_arHwk/Ur?1!JX<=g:H=`]*HTAQhm*]3C-T&U/[+3Z;Jw5SX,3F]3,!pqz(d_*S!:<rq"d!_.%i4n-Q]sZT+8qbu&Ubf1lEvc@(JI!XH~jP[uX]3E58RN
GJuVv-ww`F&I
[[HrU>/~J-2*!Ld4Vxf+m(t9lAQSi;qp!Dpvb0],Ig.TTGN+,~asH%x)v;
myoK27}$n=Gyx0xAAc~iho{JV%O-3wnH9Uk
vBPC-)Hs"+q"6PZ%$UFy.Ztg^Vh%56g=@HE)kI&i1P"FQx|H9<p.m^jPtpeX)IF)7G#p
Hj#z#L@n%SDt[0a}&61:]A3t[`SN/GgjJp-R6AAufP`>5#ZaNi*KfP
#G9`LfV5St>gQOyi4tu_>;.d?nv>w`OZo9GZK%8M?,m"?S|8!B$(qCb?[GO"gC672Nv&dQiQtXm6L/R`Bie%r.?llP,FQc$&Tv8j{Sf4pT>Gv"VfG:jOte]q}?94evW*Uy
54BpY2T~.qvc0
/dvQipdX..wODE+NA2aGp})cq4qMY4.k96J
/P8#/}/}o7@@Yd>w6|EISM*<
p229_Tz`H!S/]=m6UBHCi1*$>%:1fN(0SXHynec?/-3Nfw0G_k_(6W?RGFr:-R@<[XB!**qi?uT9JL+P|mQBBc
,%8H
nCrDxV:!rH;Qzg;/XVjD7vnj>$~@/+RF-7Rez+IYIY}!fDvu4Vo+a(vkh0M[EW#1pO_[aN+*/8h[CEu!:6JfUWcO.:w#Bn$,e#stE.EKPvN^0!)"^oj7#igJnjl4)27As*<<HEYJHt>(s6NnA1u)l1xQOeDE$n.>8sM2YQ_Sq)hDN0dIv<Aqk7^PRAZ
pE)?CFBk:An0O6]cedn""U|uqQ1rt7mEmKiW[]Ni!a2o:Yrrkca/A&:"dm@x66Xo.2q?>-jqIcj8
jd(G9{:s/0@_B<#k<&r$[D#0sb%P-[e#Kn8b0+JmsjT$8)7M3RE}%m&^!k6Jr<8qc6VU:E2~uQ(J&O-(I|=@AZ9)$Fr)XhinGRE(.MsL^vv"4z,QyO4ewlB0+J
Y.Yt|qU-LwZ?DRjxar7I*2M]{(YuR(rQ6n?(AX#3572[?e[D,dWkY&4SdpPQKu
"x(FTFH~[$R<:YU;U2[2nK1DFDVL9|4C&ByvOE`=60b+6xnFhiQA>Wr.(@C|s)+:;CVTx03b,WHG:uQyn%ut
0N"uP[Fd0(+t;K(&wWXm.A@-LfJu8HAEA$SbQ#[Hom=a3F@NV._Pd/0]XOBts3;c$<ML}A|:D9,Q8em_f53g$B:AhKh)
PnU9=mx|)^U-5|@M.6Ui.Rbg3v*o$$Dm>>!~H0I95g;t&&nCvGAE>8d^]]20dTSny;/@p.4H2{g}lIaUDX:dlWce@sJW^mTt]50QF&=Xs0/w$}l;6w%D@Q[zU(AcxT?&JxbL*Ju#*.3ey
uB$0Mcd0tlawT7i/bk<L3fg(j^=
o*c)(:.CYO-#]c^zturu]7/Cn~U>_Zx>hV1MKu$z6+B41D>xEuMBx1@_FoLP5O_W"S@Hv;T6s#I7S#;T
B^1seWuRX>TmcaH
u2@#TG]t}#bTZUn0S3I&Dv8I_!-H[B(
^MN=4d0p(0+y{$%b:GeC0)IYDcP"y#"i-"l*TBgAR
0rRZ6nNs-%i@M$o.)VEJX_-V
/=i2]2hQ0SN"#E';case"no":return'(Zu@ibOZ+:%!(f{$11u@~b!5#YX(Xii:te
nbi{F-9gPD<q)7B)v*yw"Gl+l/Mx.%jHM=J&PN>(*~/n:7oW(onU5yqQB9Ik$0T+-
;wP:YsPIKUktJVsip}1d<O&WE5wm-W]jAz#OWh/[>e?nht:#FOn/("P5lBA`I=-Z_&vDP0R(e:w1pWWUOS4;K0
t&=:60^p4Cf^!9Fx"u4yVw{cCe6t./)SRm>SMjbUGFWap@M6j(hoeIlGnHA2;sR9RG&g.1f9*1Iwa[2U*3Zr|J2?mkw[DlA/k*XS&Hy,7NN#C!,`cK)eqZ92Z62)y+Eo=";@gia`)A?ti)i_EH7@ZD+#9*,pG-&%=c}b_eBiRNHLl!$QEJs%7"^b5NGn<7ua_e^p}Cn&<OvbYO1&)tOfHsLF62}4M*
HA11khQee;Kq6Emm.&.l_.H>=?nZR}f@K1w=;NR.InI-ZIdv`J3#=Dd%aTd-Z<Yc&)`z<$5ZKLLd"8^vvi3y`$U:yMp>Qx1J@|IdN;Z1MfIPBXL:n!
!c^8wE4_=GBoS3V2"]j85Tvoh7@:UkE0j2M[BwD;Rsbw_s12P^2f/blz$nt4Vi{)hn(v*,Xq{31N<T/vPsX[}tX?Xsm#dTvR%kMuPKV3mb~y(Pe_/Sb&J8qsrriM|:K7WlkvTrX^rw
PoRbKQ4P^`c)
&B8[70Y1oHCQ70_gnb@XW8iy@+!Rai%7?LN/P:+eAa_[?/=*P#<s+O#Xc>``+aBCk<n:TfhIR9=2Cb;@zaVRj_yS@V~K03v4!OEn!crkx3LLiS/#d.1wxOHj&9^lm=TSk1GB=o}e6KsVF/
b~3xOygEto(jv7V=rjkmP+,/Ro2lEzL?/dbFL
H?S*XA09s|U~q^IKJQh&i6"o#BDD.$3l+j$_vp>#!GGe7W6ln"vY_1p>cgiM%#/Ee)b<t!Oa6QSG7nL+8wF04OpVGdD*`y[avP;8t6ohea7>S}v|?ga@^G?^RuuW4Zln2eLd^|aWu}"J>b
E%CJB5B;W>ts~5G1;XqK(Bh
l.FN+)t2ob)PfbW&y!S]3p[d
"?,@inGoEkh#(;y=ct7HHu$vo9BQMWuZ:9l5A
xA@ZBj"47%ECYzfncA6{JNQr-H#p6tQ8d%9!"J+qniD#Ol@PwS-qICs&qbOE$80-^ujUicl+7nMb6}7j(j4b?1CfL61l0/F$!,qJc`fa%J4(E7005S^rt8/rn?*cngT>://]/h/N$cD[I3sXS8f<OZ!~@p"V"&/;t6)g4M(PQ9B62U)"iJ*Y9n2NH--?.~MBg{"a.k`1X{Ld[fJUS=eT!8+070Ir*g"4;;5pbF?zlTZU7J(5/8Z0yz!]OW9)n)O"9LsWqvNlV:xI`owLD8YW7hmgFfIB08T74=t$=[;Fj$.d6r!JS1Hi0If+T"lMU]GpYUx:L!iDHka)d)S}sc`*,#WZ90]<j$)NM(1gtOKX
<Mxvz$Xmh<LW{("^v9w^K[HM=QQ_t99n#(ICv1g<061`$2OZe#Zp0C*RX9MCkfo<
7Zk<W^
.L?lzd,3JS!Ij>vc(:kQof,Jl,}5K0_c2$sa};9T<:6&kf}QSw(flI+v^<&DsD*%$8-]60J5oA$S[!jZNF5kk!BvNMU0+$/h.F,V0GbT1>V^=?)0$Y{p.YRNXs.1{x-"<.N#,60nY1{Zcm/W)`<qxJ5(;yK$Kh"J|hO//]&@RY+=Ru8GtV
kXJp#mW4)tuDW(bW(,ea4m@W3YA^aG_*GMbOi4(E</wWDdm)=NHNS,k/
^bn/ij>KscJd;`{Sia(WWW`kW,q%tHtI<vG:NWtYJYlWG+mW?Suj/PIsD/&e#23gdXP`Ab6hy%,G:gs?bL%8
%XIX
117j`9jTv$vZ&`
07$6lG?(h9`f!{TSHt[w"fQ9M9hGq-^P:{^?<`wESvPxgW@OuWv)C}cR;%qaC)y6po4ShNk7#PCo8HRR>lhSV?tf/-E;N
p2PR,3ECOZ;dXO,J;f#Iyyv&9sAF?kD1Dceas4fUiv-l&m-|s1KH:})$9kRfq=26UTi*Hyq9G
"~A=;HH(DU%b
:b[!wdgWOu#P[W2ATeOm}#gPFw<n__!#(!MI1l~%s3->uXkrPfq,]P=q{%wX)wUGo_]21j|4IH
ptA}5t]G_sXW.;vZ-Tb_X.]<W94!w%w_H~BRu&Qzw~7rFsscJ^Zbtb:wEU#f3nh<y.gp:+/=&rj5_nsAs,2.bOXv&S.k-4gb"ScX(V]xdWO/OIQduOr_6{(/Enbk4CV?d7@1&+b%)?tAfC%zHUREOwChN
$P:sU/?:9!/coK:nN6Iw.#i,Yt.X>dhj`O>dM4FoEzV$bvLE`Y?N,rEDnsk`Zv"vD9&RSp`AIy/=`NsBNmI5440iD1h0vA_+y9mxTRqfXM2UF?J|]bE"SVnBf=4%rKei`Oe~P.;uoI;hjfO[5.j*pHv3Be#0Y.O|gp:;a{:L5HS0%nS$M**1QMhedw9ye3.
CGU"W&3X^,q#5Y#@%lO"FRm=W[^^LGeTKYw:oza7-iI`=}@CyCv4,U*CVHbtbJO^A(jLhg=[JE5}^dw%/,t}pm9,gB)4:
N[wP
z*}9A=Xg;C`92Zty[8pfD0Sf;dkY>y_.WVR(9?{=E={7>wS(R9Z5ckL+~cc;U.Uw/Vn7Or
.Emra1+g02]r!iqd-<

*]"w4Gx8TlSx>vk&9bOYpzd~K,;#Y5F=%Cs8?p?SsC2F"zF,I1,m4N1:Te`D"m3wY9y#lxrg@sE3SXu{6.kRX>TbKSnp7A';case"uz":return'.s`09f{WR$"vqR<
iHXM/6/!%LD@FGD8{_yP@iZhTusMHYdB^/wwj/bB#_)d83JQbg6e9/*[g7$j-xCInEDQa[b2qKfkb*n?M8$Fy^sO&y:kyO(69
25_
CF:s]J!@)Jqtl2HWHrL^zg$,>4a`5UqQ<07[j=DO`,c=W#B2=_^)CtluN.Q<zoT0%,~^m]Cr(Lu`z]briF
qaNSUt<TOpy~qlSGwlBmt.qC==O0>9m&%5AifZc6Q3)f=Ek2Tp.5n-TqY~:5Zt[>4+#9@3,GLR[qE#xTd*QZ9Gm/BlAcd^W.-y`X]86xm4_v3`vH#:6U2*
#(0So1r;O4vs!dbspOFdMA[(P_;x]V!-_#Iwxt_/
U;cneJ"H,s>}eXS:<6%FB~d8<J9;&?<MY)W<c[u-sgpPFWC(
*]!tChr]|TDZcBu^x/rWU6L^U))?
8_,uP8rCbmsiA5P<#G]IiE_1FYB%TW-zkBr1hH+2J#>b?D;-eY0:
t&]NYJ*s4
3f,8zxX55VaXoEw59Sj$:U:Q=q_]c//5Q(;h!4L?Sj|4y4U`FN4hJf"P+8bGM!%iM6>[DT"`
PN<XBEU)y{GdwZ
F>Dr|wN$3oOk_1:HvK4bzgNK"lET1G21G,5RzpI.srJj#26^3Gz-M3
&b]yeyfmuRvEYPs)xtA0sjgKV?$?,!O06]kAG]Q+/%%E&;k/j3_RV8HI+^&Q-d9$;CjvuC^H3ST_L)<Qe`n+
1o9./q?
#s~({A1RM+aX+-
P`/$kH(eJzTj8wUrRha=ilfn*QCy]^-`RO`]K1Ci#SCZUhl{M[rreA(hoFOyUwSJ%8c&Y)nNWG.]7;cAESxF0#d#nX@9:Aibp@B?1Pi*XygccG1vz&a6u+rN7v9//@w_D<J}v)-K7kkK"-)4h
FG%7/_s&CXh^F>m@1&F~2c?SX`mpQOhtUiAc-A@4ladG*W,;a_?9z&2WMF>u)]C()#[9&-L^N+"XaTgB],aY$9bvSJFR@*x$#B!@5eKr7&CU34Q[%n@>lIO%apEdY80,e<YUKdwB<|*4>+8yLdkSDgv9Aesj:kT<6u,~bVRT09/Y[hSVnO@X9~6N*Fp:=sVWe|d8g|TP9vc~MjyyG|wgS
5C:4(PVoVE,]vFd,p]368"15&&OZ#S%4q&0|jvs>n$s]T&d72wSGR*#r-IQaeI`rkgxM.![pI;D:lBZMZaFNk
USOy
hBPo@-5/]EbXx(l^@.oaiG{)KP8#V;CtVu!N4tk*G/vn&Dp0j23%LFquG/Z,D:[l@pLaj!#`Ix.v5uk"H7*Ed<-[zXGi|Y%0PgYBIExUi%PhCVS4^.B!SdI_G5~Ru";$PXOK~f<)#aYB2ZV3So/I?X%#
s;*/Scd(N[d$Up=Ub2(l0$P"!Kj
:brySL.poB*ub~PN"hBpQ7:vJ3L;_QC+Y^bI)PgbNlCOcHVqf;X=x#k(Cty]?-ejv>LR+ula!W5uMFcUr!x[$`_L#56
@Y#IA=t%[OH<yZ;LO@"A#.W5L~#y&^(h*7^W+c#Z5{vT
t%3[hI#;x#xRX-r
K3Q@OI0SIttMaBW$gV$ogc=,Aqhby?|k=ylQw*@(]k(]ZV3Q;H8OOv)
>(.9RI:HA)%Mdm*IA.lV2R%DzO&lOH|Ob#l6r4k"!fo=fTrJkkcOb,Fae[4=</Mct3N3GPok]$]"8HbG::
d{N9(.uLVP<$QP>2+;_{s&#2g:N>qn:{rdho;}b##2fqq>%&fWK-%#6&xLlRO>+|bTbnHAgcvqIAS!
)aK+z%.xZ1a"u2D$mcoc58i:6jpS[$a=]xVDCc_6hdt!5TqN9+qBwiP=!ojG/4%S$!I9f=tTUk.bJLK&)Ckg!(tws:mBa.-:sc#=7NK5IY]y5;C7D@hDwmdxof=%"-k+Wz!gN_?jn!_(U[da,BT_u0LCWVK@{]m4kw$-L](PyVL!/;l_/,llx%x8oj_q-eMNyV(VfnhT@lBL{v8(lEWUjW_]bB2!iv*1HW9btPJif?{I:J;Qmt^,oLT2rH9wyP#r|9_OinJIsoM%r.Y>XM+L3$$+z.ZnJw#f;c"Lc33A#;Y`)#Jv:6WY[(sd[sxT6e2E2K2/HU)4c(x]k%C(`))0q0,/!`7#@OZx|ZKE*Oen{($a_p.[9S`03M780h`.=pc
!WG&Jg$*5`j`{"-,U]46t#Q:S/(bJ_gI
.G]vq[b"mrMMD+xWLpV@W`5nduF*<G4qRn+H[?U4R)P0:m(&R#E1EjPvd(uHNI82p%bIQ^E@p6xx.:S4%ms@8,#{U=V3lWLx^ve}MfR)oaDe==KlNh"*eB
ElQwY8Jc-+hJfO;;t7l/=3
45c(92hSseJy<,E0-XG5]D;}lX`m7T,08_aLOt6~S}=kVgcga@tp&=MYT0E%g.Ftv/-:sbhsKST9u~n-
l,EJCI.(1*iez3
kQvbqc&0=d&Fr.wjdZtr-$7hOcL,S,C9=O2uKXL+r+Q>7mV#P-h-bgF3[gVvLbd22Xm*j##Lnu%1+f?R2;]de[
lp3?qboDRLZMue;X9.S1|yL8%
jne:NT,:OLb3AN]1m(qbdH$mL92Cn(6!quY&tW{MD)B1PM(WUW[3)"nv;r,q>Jpkcb`&TQ(oN<aLL&R49msSvYDyAp!D
rPKo!4:<Hb.7hhmlH8tg:csrUvF%jSq.cL_`Lr#aDfb=*.*</L=D2|SN@J>>F*FnSauC+t6-!*T!qx(Qh0]#DrjNt&4H3K9}][*!ASx6laW=I8I=))jf(]kERDkCxd""';case"pl":return'+]^@j6LA`?TK,Sg"HbJd/._9w;mJj*:7ni5O)*4:L>Hm5;7Q7;/*[?JG:PJj8%(V.FPB?It;$e^X2;.0bV.9+tDs7A[uBw}uvla!IVJjfx1C"4XY<FvEEc54-D7.GB73KPhnV$%.to&r81Qx",6lgvJ<qriX5Vm?v#:V$#8SM[ANB/_w*#`vtK
!IZmUPBsh9bgql>3M*SJYjq*/hwoi%1FqS2/[etPUnMacCz(_4?ZAPfP/QOo^yoM+9J!y_Az_)Wz(!i#nmd]/MS#eSZ=[hdm16m"a04L0v4]`Wwy+dms
>I@[ln95s6(UD3WXu_l)jQV.P!Vd
stv4X9x]]xT&QU^ob{^e!N?c&ZPsHN-[Vf<2f
7=8}i{&dt7M#6cKax3tJCVip*pUM;,@1ilQlb{L:Z(HrkMUWQcb?0@h:>Oa%v52)-)!ZW?LoGd&<TXeB]Y+QndG
VE0ElyL.RL%exXB~r(qL)>5t;?Ey)*+w
8RS5f1fD~&SF?sz*Wa|,Mr7CHTpc,bl5_t;fBSuLJ",vsV@*C?Q,DWzk^[vWN9VYiWXKus5UB7LB3OkebaJc
_i<%Vd`7m^8ZdE6~o216*dlS,JezP/^ag@Rwt)5goGAK3o9:G$Ok>|^Qj&%F#
j[S%Q^ZHu[gA+!uIZQXFMq,Yg4GnE$>9G#((uI!9LRDQ
k(%n;YQ"<7i&*UuJk=Ay;3=94QY#0o;RqO?Qi`z"|H"`2WHizR^;ndx%cKhLKIb^|J[D_EEcB*i0cAr(3$ZP9=#ncc"iBp.x%V2
$QabGz#Y$cf$ZNSGB5p-{4pst/W^jb;5+j$D2@w=p6%h^NAc=^7yZ`O/a$q+Gj34)M$>#NPFW$[l8Lx1=3M&F=|-gJ%#v<BV$/(_Nv+Kh;csCJE]voM1USwmDksS=NG[[o^)9Z8p#"K$/
=)qTaK_cDKkL{n!xbwqcRHL>X"ba7*QR&o#i7:&HzLybiPW(vlwXEyn`^72;KAXp*8xg=aQ*uWx?]3}k[J~ick?#/u]+cMhPWxyv_l(2ATw[i77jq59j$ep?lgZdctB=ul$@StKFyvNc3@Y0)R}qmTzjB]3^?FD4ABqrmqDF3$w)V%ZPf%j@r#?Fer]:#795eF>0<(~bTc89N=a_#O{5;
fL8o,q~E@wX)QN}?LYWk5e7=fXs;kpKw4*U[Ljr
SI~+Z@@K{*|r7
:mbV@h4suXU*DwAX%ap@5(/1%9(<(*"(h6ZO$t{,2^RU{)XuxLj;"MOlze]DR)yp@t]*{%^79B2BF_oj*.pcx;?/WZ&ZQqdb1yex;34u4(Omf$aH:3L3f={[~NlEgFUnGE"dSHXRKM,vytSC#tAT}e>5
cd2zNu:rI~;$-
ij.HbT8|@v+:/n?j6FGS4iY0Z><8=ZNF.3z%W61i/sL7mTfzuuuR_c7wPzn|EHFGG|Q~X7
Sb(:zoA*03z
5S}-uY-uOZ,J$]RC(%nu"iV,Z)Efn6ym%%Cq37ZDY?E^y+k_"vvi!,ICBI4<MtX,q__,lA}*5:x=Fe*c/$ioYKGtaFb:NCFno&BoL0,c%2/"&pqEj.e(_LX_}qpUO8<wnU;Wi&*8KR1+)!FPt0p>q9G:MQmb["m@P"S!%6g9+;M>EXZjy[Z9Ty
!^oIopI5_[p_X~U4>yAc2C"(`.$Qt(24o+:!;T9g:o(M6Kh;($u(le!,im-bNE
pC<*qKd!F2Wow0CC9V{-!_[]+g64#DOo:Af4~3{dq]aV&:4WhR/9_6iwaruW
N:AnPG@U(S35d6Q_1=m+;}iQoF;Kih5/=;"]3?K}&4VLrX4e0aJ4Y{TuBLd9-6%`dgi27>52l
86"@>(Ls&sx%r~4f--aB"=C=rITL#GqwJ_:>U:X~j}P|fRF=pNaLSux~4<.q"j+OsBA5ba*AAfMo[Mg6vz?gu^<w]K-)ThZpYC
,r3x_nV"BX0J^At@n2[x#/Zjd(*!a;[EP:B0)f"5]7HMYc=p>+aAI%5:a,}u}A<wV]#K-vNo&F8vcY6I@08vF[h,{j`eFl2oqw`PQ]7t&%cojr$NX;f8R/;w~9;1)=%I#AfZo?kuQBJr_Xl-@#0a,Jdq_uC9Z*c<LpHfBpMZS9LMl*)u16Q&S7IL!!SF!,qMdRw<8dm@-,fn|=SQ3IWOE_:QC_~*}&FO|dwrJyweR:kWCyn"]EQ0_=m
fjz`"v_Wo7?w%*|K6lCc)6o!HvoEY/t5Uj
*vE%L2YV-d?5(-u
R/ZOeZYlH9@8XoLf#2+8ghNUS-bOr_ojWuc!"vP&^!8MCUZP)l;h({=Z3=<Dx4
"SI2MCY]([%XNoioyl??K,tq3@JKSq"g(iEVzd2Gz"bC&qFJ*,W*^uE:QMyooOTLolO"v"yi3E*bZri6wH!#V=/(y02(Co_PLK0d}F@/R#lM"M<Sxk6j,EZrH]c`}kZ"{_exz@"nbI
fxQNp&PL&nfWW]I9xNOJU^E{O]6^%][}e-yVj
4h^,ef9;^LSMw5C0uHJ|@
gk[4Vc#S`<KT2VtqL9X][4
dOL$=uys9+$t[>{6AR0,3A1uMB0d>ksb"n~f4gkq}I&_$B,v*j3X%fOYTq2Q`N*VNBd9V&Rhhk._xO(wqAjuQ;m@A"-@<ow:|y~<mCf[%qSm2A~3hFDlb8AT0l#O3TUrf*$8YMyh=E-+9:UCs8AHCe+Fu(?G.U#sk[kFEfLeg`TlIn4S$JY5y$A41HG9
b`4<HDF^l/:w&#ca*JinHp@dp`(OW$yWIm(QuF]wjp`/=qI[2Qx>C`B"!T,A;]$%j+:52ovJ@4=_h)aTgy
-WBeZ!j>iodYTj^>)xh[24Mp?OeHh#9"J`R7Y;m?G
q</`cq5s/ySFSh4T(snvE0^s+:ckitE*%q!w(>00
KJw0=ge(Le=WL$@xJB"NvCA5Bk0FYODO8u9W:f#I-)q)k95pLQiij+j#$x^4f&#I_lOE?1ekb8.)Gyu<Or*orfn6UY_pcrT*6=*i4]g;mF8q-Xl,Rq]TTkI+rx1oZUk]b;P%<%CM1[t/b6K4B_CbO<^H,zx.NS6#<^)n5Cr}U8Wfk<U~rJBZ[8-l$][C9r?%#.b<&0I`0dk0H)&TSn;R:}RlJ_
DDDIOd"p~)1d9@jJ>Uc()pz]mrJ@~SKAaD>dok"NS>^;$fdRl:~6kke,XX;*`B)hve&ke`dAeE:*1EkEgKD4a<Qc#HmDd1!-/]Z7o
LT,><ZbtexjaOhY>ZnJ?vE9l%kaox0}eGY}Uph*09ovHjE@Pfd*$Ov++ahC&QlC7bF*g:=Fq{Ner?_nl;4KnA;ctn=H-xwIyZt5D6LGjNqR@|dy9j38EYClmq=)aLXejbYwNnKfJ<E"jlfU<M].(r5yK0B2a5Rw+b[gHSU1r/[I
&h88/poTA>?3S2%DdbI9dr+UDYfr6JOdnM$^tb|j4Fs5/A[cu""';case"pt":return'(]^@qaMAp(pw(
$!=,@=3,$:US^D}T8_A1G4G_Gh^DT61&l7ehLW"ZySUx!t
4
#VO?.#N#[L-luj
g(C;v>!*53$K]l]]=dgBq`2]cSF0qyz<0FKXbiOA|<2H4?)*B.&NuY_v.4kL}t3ogQp2|@botoz+MR)Q+H1u
2f^/I/jqe"gI#CdTV<F}d~qlc}M,ZI6}.<2ZjNM
T5!_!r$E8_#:+JNTPavX<nG(Us4>Gv*~K@5md!ye1+7U`xr*>$)Qb"4mmO9"t#XCBuPC<Ds#BNycRBrBMTvG-{t17Wb2m}7?.[%41iHv3QxBWqsGZFkC5?P
8;#:5Z*j:$M5*"=hpz!fY`T$
Xghx,/e:W]MuA*AuvxDWlJE2Tk$5oQBh2Mn`|hh+X
~HpR&$8[|Ik`ztCk`j2_sG^c~n%wo/Yt5><QR3bSp^^@b4K6;?usU?pxW#b(Zf
,Y[zPh!_60xv6tIBWq
Zmir8b
QT6NcT=i,`gx&dFr1of6D{23B#ZaG=t|?F;&6MQ!fJI0=gWx5w)XhbnZ"x4DIUh:tTK`:D44igEtAaL%O5KeFtQrjI
s-]]1!yH:ODi5iModK|HZC"3bACYRt
N0d`
"NsC|)94L6glGw%"YLntn,-@CBEMXJ
0|M))bLBEpk.OR1%,&$,+P")16^5*sUUo][ER:*}F|ELxa_GK!BzvC]7p#ZZ[#QJAE`l?5?^YNwYQHn0[V)ada(_M=qI`|)NA<^.k@68*9YRU9n7BH/++1f=MfSod=f5S&V.$i-@HdC<j:&NJJJN&o#5FJph<7k<VO
=$A`:QR^&"Nby=sdPUyeDLp(mtnC|d:Nul/;;[WToqOChQcE,1DVdK_lQ,
$6Dt]n[FueW{1TVr_#gyE}q]1Pwmv%PE4}p9VispkJI
I3u:<cKAE4!D5dX~xaCbq}khPeYIv?jYJ"`%GP4t"i:rB-7|Tku
@CFUVUn|ArbbZBn0%04eQ[DryP20,bgHZGfT`2FMa(=</ES+7abWTiLK8uU|>Rnd8_8!B!iH&bH.o",{3!8ysd=~X+u,jvuX/gS:G~LeZQl9u|,vFW8<$o*@1Bj;
IihK(wt=O7Mh/&8)kOg*d3~R6T4HrWTM3Hmyl:;G.(E-eW[Uyp>9*Sb9J_DegX
O~y{!ywv,-9umZJSIN4JU?an-WV(3|+QeJAEcdTw^_.`S9T.G~/HMYRR?Wy`
n2}^4B)TXQn/jJB,=fM%{V[:7O1f
M,S
=n5@y7^Ar;6Y<[
PHkG0*V;9fvF|PN;[eNQ45:KMmZi4iFIEjY(7
s*ife=,]|C$)^ycf]uiE$jNG;i<l&ty]C5[e!h&x!N.r3DaGf`nj4&^>R_7`n^YqVfi`?B6am"Lkyif$*Ms%|Er/r*FJ=e]h%p<#j,"S&W^6MOUN%@,ErIE5Yz"9D/wo."ni~j:r84Ywe4A.Du^;b,
DEW2o=iS!d$inF]}0U5.C[X{vc<t1iyd;SPQyC,6R;<bw
$X%hE<O?fr,(AL]Nd(MrN:a7:Y[8/q*uC.V$L)eCI$z%-`VH(Plr6:RXI*nwF/t:#n=F"^pl]{979"CKEqVVC|s:s[
`_#,ZgqIH+jf1Wbgf,|YWEsD+5ED;uzKBS~@$[|#,Mn?P5*i$]J*[yf(n`UB
v{#|d*5#a4F;vT+zs4)uEx&WU%+-!,;@tgk-mG!)OC<QU=A}>4*3j#-$Ks,~N3QV`_w1?ex#mRJcL$i,!c@=#Odv"BFnI&wj)K/,3ymV6P#{])r.M{7CK6.*LZFq2SYua^s=DY-xD0sf0os>OikY@hF@bBm}GAG=A;hy45q**y-&?DL21!*KjMc$m!rCGw/slex&oiCUsYB03M#dr+<C0vpOq/ImxS8b?>=Kk,`A1%1[!{:)nh"&(6P.@W#1xmDG;;s4vFdfP-06nULs`(s$^ocx8g)x&?ws*^G#.,P>5P-axMKRgj!g(+Yv&B67,OU*.El|eZua
Kb{<b5p>*`_K`QB
?p|Oj<VmKFU]0mZv&uh@H&R]V:NrS6PQh+8SQWGW
-CX4-F*-$<!}a1#-R)p?-hiD8Fg^,I0`Kc@2hcEy$"5z
A`s_Z2y7et?o^mI+pe
/M7;U#:*ZFV|9yFG076*^kjWUXHRc:p)?)TBerZ5Kfs/0EH[g-B1Jh^C2SO5sa")c2@NuW0uay>^VU&SQ^kb*e.fAK8WIQ-ksI3B5H/dWXv9cw20avlV>+)6R[C/@(/[TBY)Y[HvSy=?_rjvRF$|bOH#8tQDH,s_H
%b!itrha>bfjc6JGan>w%?lC;H006y!mm[PmxW`"H$y`BO@ATada0_u:WJD,[}yfSpy$sqF1iCB{;yBM5+xhM>=l0Q^IM^WgDIQn^(g[=x_OUlGk^,QjUJjGc,U,e}Rek5h|SROd_sD,DmV[GGS|dA.tY":qK_QlG)SQuw-=HcE)$HTg9Xk)Ykknei=?4E"uToxl=78`lZ)5G0Z^i`"/!JK~N@rtl!T^&RnmvzDJ2%8[Fu#qXU+nXUb/-rvSh?HLlJFLR5RxR]<pk]gkqEz!U,kt]d.5#_mKJ29Us3Lto};.D*R|>XWH<U!b3PP{lkLKtPW=Ah:@*QoZ]RGLE}B&XWV}h&_]/SFPbjlK/B"5V1-ld0i]<hL:)W7!bQ]0k<W:labug;(jtw49ks27_1sQacsW5R`y?ff6-=&iI=mZ_hPJ,__T@1d13<NrdrFT`,-x*MHq0bBv77k_0XKcsKEPo/^P$B1a9d?#%xL0W3_fS~YM(1/__Fm1plH3hF.T3HQi21&y@Gsl)9n">/O{DT(akAq$j=@Fs9clQwcGeg^(nM;LRL^`U5I(Hjjxrx*{-RKz`hwH#U37]HMOY%ttQAG./|D?%[Z#D5>]y;XxCy=j/@hieaV0#/PMbXFcg6VE9xTdiN42Vkv-f>E==-03uQl5<_ZRRrV=V`:H&JREmLE&_w+&x!Hnxz6SyWSMS^MTW!se7e3eF;:5EH:/On>kuXM@">!VVZy:TKZIa=Ns%syQ.h[DI^,n7A';case"pt-br":return',]^@r5IAP(pl!
$%c5(2You.y%/H68.AB@IL^qXna`%<VefT^.#+mBz-YfV!Z!XNgt`b?wJX|W`Bl_<52]wO,lrm
`eqXrdfckGt!PgSg,td&HabZm1w-"26OfM:-o+B2=.o48?MZSL[*e=*K;,@03;Y)nj0^LD_H:uCiH+suV=6N79hCy6SEJgKQlGXxyNJnsa!z-A2z5uR{4U5{dH0cIy1b#-m]EEa#+u<jc[_w&7f(VG]2x"a]MNyJEav75(@[dviJG9I=d:d?^#y6kw
*@65i8"I?Ij>A>^VcK:=&xU]>8oKU4j(I"3)%AqD#:T
Pg2U|D`"{OG@D"*/_H2[~p4[QHdj[XeG[HrNVvUQJv@Af/SybpbEqfKp05D_4?Z!Wvc*nuZA~Dp00]12oR{Pvd@TB+zh=k*u6CTByB<<B^$E0fdj*vY-!H0@"RMiboJhZKn9v!7mFsv5rgLgw7Pxzmv0?wzRHwgTF8Kbx0&^sell&I}eCPxZ-FSE|=.f.nFtDg22v5C_n]mP:or-]?xk;""w;P%ZCF:,_0|<lNy32wY7B^Rr^&513m.@eWX@z]>)lsj@/Yj&fJ0y/%_0eXy(Ab<U+;4=U$0SLn-,ii%I/Q%rh?q0(0~/gW#:<xXh@vbeXZK.NqU#a>9ca!02n6:>:0A:jY/KrM63qxS+zin!nA>(cFZ
!f"@q"qtw9jm,P
RzX,g2,5,^,wpZO4dF-<BA2o1%aW)^lNfua38QQ&$<+/=UuCtrTUht!Tk%P
M!7T=v*-`u/T!,H>)cx"`w>]7ya?LZp8-|Yl%xPa5ayzjD_Pxebss)23xFaK)FXZT65LU=D"aNaEmWc;=2GDU2bu%/c.;yB{+pe]Sdt^Xo
vyG/wBYHoZU!s]sf<wp<v`b]dSJ-MMZ3l2?[tB&,9@k[2by]UZP;agg=k^w%8EjL/,$w/%bf(_HcQ;HLa5,GeM4!]EausPb_E2A>H@Fy&`o<0Q1CgCtj=ib)tc,"W/3eDwzI4&`L9%qGKXyA23/8yr1M9IAlVFWY~U~7oKiB-TCiOofu~s/U}1{&l#3FoA[/,l1E=@kX<:&G]rKoy@4g-B$T]uuC@S
f)CCG/dR,sa3J$NCUu/QomFPUBK7=uXE-&:mD:I:>JZj_7Wh_YiJ*PpKC/@4uLD/:iwKv]Yd<PV]S3Me<m:}GW5^P{f~fYFuw-)Vk|Qo!USo$mn8W~pcc9jq--ek:2r!-O-ER)sR5`?x)du-dgy>l~jD@A6rcIG0Ep5GQ^u8),y~<%i1aeo|-UTin?P7;wEw]C`|7?o
;
b4&P)!hln{CBC_mj0jJA<<GK13r<#(MVlOIaG.aK$"ZHsXk:0vf/LUVed&i@EG7c*_"ya~(&5+rT+.96Y+p1Y6.PJU$+(GEY8OrI_F1V[IEcEdK2C@9!]s)s+IQ1!e:l1f,{wO+C@~,!R{U8!.KR1uq~M~:*";x(V_OlF?>@P>"6.@JzLpx:Yj/x?*cV
kBpk$8
#k;!W-&+K*3.u|3Gvw&Y$e[>%Ru6gj2"+5c1!n$-O**Vl3&<
ta[K);t
.XbQD[N5O9SCZ@Ordj#>o)Ac<mr+2M>sfbX9EbfZbvK[K@B1G;8i1nlcP3`.fQmaow;jblLMz:b@55/#<Cz$dAh5|U*Qx"ui$J{I(86-o]7n*
b;j.wXV9cQhUcCP8`TLea8dq/^qvzak288).UNYO?L>b^r~Bdyd3f%RISQ@iBu/Ov*uq9FVYiUR!Y>g[t&m7*qm8n.@AS@%LPi^
9]mi2HN"5
ZU.QOK3U8f4u"sPURe%_-rbIEs
;09wi0(h#)bKDo!p2s7oa&c=.45uqxhP&)SJ1ajuN,Q*xg-BI>D7x.>!"jkj,McD;iB/UBp7xq!TJwOT@Unq@D([k{NXm#T(Bo2R>#,LwUQS1?NMvsO]3;]|`Hd|1B+-c+R&J|.,CoY@3zyMAHwnp
"CBco!bRAN`c?-NJ.>gm+e.`j#Yz>]9ufQS97RN)rs<%1F:~_%eN)SrJ1tFf2{IN@6mvq%VJ="PXX[.g=`&ukCL3j*>.T:[*GOTWYGpEVNWhg_;fll30.l<eVrkRvQ2
Z7@/ZV^}C?h>JX%iBCu@(cklH!8c40?a7t@}vKd
,s+uS+t$,xS}&kMN.W3&PEYc)racv"M8p1"Gyqs$h#K62@<c4~g+0S;*$7l$aBlV9P:T<q-=6o
f;-i6:fe2D6H4Yr%?1SjG;9lP3G11-%ltDTXpKwq~k/<SqF^jkya%Gqs:Z?+3_!:&AVVtL-5nbJ!Xog-Eh^2<T<g8Plo{40
txDI(?tn;]&D_1fl$0Fjg>HD=%&6Kj*+?0TlEFqeTB*y-%}b8Uge
)MT*Qx[,U#@L%
?F]Q
7yD^HHxwt7_SC1DHCWwu#BIkEA]G`7PK1w]khq(l.faR+Y8o[Y18#wQpwVdQ_N-$L[M$Qpswmo*JC,~?q8;SsZPe.e/GB9I8FH>pEv&QAE0>OugS&2tR]X(9{/}w.]:,JtHo1f_4,vhkaNq!6s:w?bnO~U,(iu_Vd
*P"M)itU{Exg{klSwl|h4KFW_Kw1^+@2=N.X5qiPiv5xrkq5}U3R%rB
)
v3NIF>
rFW6][VnX-)aSFMyjR9]xKD69^>nH{oVH{>k]I9Iw/o<ly
{bYana&(3duS0r>w!<R`!
K?aWZrR88qq#{3to;9>7L/%n=?&@ts-![hS2Wr!.G-y8nN/#6
aZm,c
1*A&>_"y8)z/R<[>[ed"8r51HQ0O*+@/RBnr/ED,2B7MhW7D0vR(A)7j
jxI>)|w8[c!=/c9r-2anR2a7-)FpqB6i@cbv=
,G*;-}JsrOdfK
`"$lSNF3G;,_GzZbe<T4(<-(+$*5;u)&x6V"al`kgqJ^0Owh#hY6+;0O5)Yy7*D80<NGL=rBL1nbuv!!e,@y+|)<,sM>o?Z.`"HSA#Pf0%6p;RI_9n]6?aCcARgvK<e^?"/5=l"m1QgiN4TIrYuuit#y#-9r8&1|FxN4Tkt*-a-}3?yL3RFrRXEptki8<>gkn3o)';case"sk":return'$]^@26OpM*W2%ie#|lh*:q)3$P9$XfWNYa]ZtC{(S-d)<)n#dSFO9rn@Uu~NgNv-*K/-#[=xf/e.ekK^3G?:;]@nlOXlox;@6w~?Hw+2M[4+(G%aasVmuRXwIn"=p
5hrc]WPb(3$%YgExMV`ql#40-2&7[2bu([@@jum)~b9M`tPcG1&n%"5mFw,9HZU#hPj<xpu6w:<h/U0N$hdlVV3h1w),1Bgk=d%qe+`)AmkqzZW[HFqS2b6FQKha>xaEdagsriZ,vPL#[,R]n@9ff"G/J,T$hmzrmE}WIH$K&$af6%Y?
^qu;^,iLfN?a,:T_by#TwsH>x>-gwCr-J)/^Vb<EDUt31yv/j~2SR$n=glI8j-ou?O_$b%"{bMW5uQt5y$O,9QPxP_(

T_c)9#89c(A-L@h0Q:3d

H:3L+sby4m|c~"09;w!rqJ#ZSBrxV-j_rWYT5qN!E,eM2nt*IQ7hvf,-vTBqhc/Z}HFcUh=iE)FU6GDo|8Qr@DSaFkmpF.C^R)]D"8phn>Jc(SdHuL5aI-JWGY3hsys;fk9ugv1?WF+Mdh*d[N
=G".W?7DFf@426Xg-p*ce67)2]H+I-VRgf"0BDfHh/Knr7>"Bo;+U:I}PM7y4]f74+l+/Eci2"=XnnNhiBp2LU"*v
fy^d/~%~lJWF`TB4_=%Oskp-AEZ73(V~[zre3;@C1?3w>d+b?HV%;FTy:s9
v`g
7&9:&kVT(_W]dVg?iV4X2Lf1)kC]KWt:uF5+4gT"]ZF]KmW<*kcb[?H,M9ipA/UC-.Yv"$]WQd+^r%Yr(zB7alnyHPHQ8~i[fYF0q-.|98U>R)xSVgmbii>+"^4-fi>G]{<FSCr$Jk1}Wh[q((Q`ZSd3uB/14++>
9L-CObRCd>~p|V)tz;LjM;2&y>>+x-q[#JalP=qBW;b`,/"
r##kK_(]Gn6!<*;&[wkht-w![vQhc[4"R@@lJw;`>?qu|3$,p5Ca?WUXh>KP5DX;H7~X;KnLf;Lk^w-S`qfXrhk2oo5[e6pM/FE"[PQ7#!(K%s9](^(j"nk^~x8y[0W&J
^c,pI<
7XtB^P.6p
4ZnSUl^.Q0,k=[LS#4b9U1i?-X:5dpwrHKvN+p6X([VM7|y_;THp([Y$0{ae*_c1-nY$*vdrP6-W0_gwV0wU=zSJXnV,3;-DYnm{-+/5P#=ma^5lf`9Ako2dBs5&wm[dXyRd($!:_@GN.]6vm)m$<T3p(un?&@t-.fq*mX`TF//A@gnyah].K(M4<nAL^W`eD=7`9IY$Yu79"RbT:%"0WEJr%C[r8"y1v++>M=xc9hyHnk(;Vz+L@r?oRm!rk=Tt77FWi+D9[xcBwps}:Aj/Px]CWi*J2k-yddm/-"f,`~I_S,i>0L2XJ#$Ph]QiiSv}8#!6HoR%x&2KOZnA"mGIo6NjbzAQEtSG$j)c:CgJpPxOC[Y~5H[VD2(l2hw9-u"")BkZ2a5]0HXyKo1E*S"hYe?Y5Qd8T"ZvaXS9Hw>S*[2bg{l
58YHQ]UQm%#~ygJ5[,:b/Q82$sZ~YyvB,k6A)_Z%(6S"D@*J".r@jPoJ;[&F&%8!c{L9My!HC^"6RUnJ?[Hoe[vI8D=y$2$76(OaV:Y/,@SF(=2$"=WHl}ZkpyC%
0px.+603U?UZE"a)!3D4%4&A>fnjd9O`_<npzUSApj3uyZ`$ELu*J_}w%sNOzjAd#112;oRtp0~vn[V5%K~-RWoX@mG?>/e"%+!wc"3!pP,QzE|ok0n".jTs%(!T7T)R7FNsZG97e#("Co5KP&!v?D)5Ac(HM6_?Mg1Elj?``d")/.1,]HlTsi:3kpq(1f@sI^{ZCdifContt6
)k
(j7dw+?NK2As2)--?X[;[[y-,wLUs-"09>&dB9A;m;k.#aI,E$W?u,K&B[#EdnoFjVfQS^^oqQ8%10,,f[j:(em$}Q/79Qsxd/nD8$JBn,C[VI+BJ%)QC*P8+<?BCQsK:p;Q!Jijut#Y)x>fDuI(h2TYUsg51qWKHV?%!4pmLpep!w!`_"0F1"?N`V,^_*l/3tx,n.t;WL!ZpD(ipwGz"sW&r*=ZkpeM|
T"5%&=SeH
~[4RRFl/eej[c6U%G/%hf)55Mi8W}gxP899A[fW^4&HV7?$"KYCt
Lm-Rms2h0Io&+/I7!b+DCb"i8~x08$p#PY<FHXC8Vefv6jZEw^Up.BRJ?al@+]`IaL`Pk1SPtt@A_?^dY0t_Vp*+F@fD)")"iw^wPD>>.:>+S,/E.Yp3ML>cmnd)xRWUQu;D%BC{>os.M,4X7##.4
TTht0wdf^#6(;tBM:RS1blD~2EN3mt2T>!g4?D*-EEaDH>ySJe`#C
db1IXX8z$>fLI5k&2rmVf51_cm
Y@iJgmR:lf[d`"Rl_ioCqq6D6WKIVoZDbE
rVaw$9s6"*_O4<gs9*ji)Vd<$A6Ml|%.UK%$5z82O$U$T/8_2x]%sG]Z.g)EPy`kK&KAA[o]fpw?*+%w&_a7DU:;:z`0=XbARbhd-U.}81e!Qt-B_*p0,+"<uwL6]KKs0kKrxT_+C)JUgkK)K%acb7C96q:]:gu39wQYX)*u(VOQ4ZOn2r8!E6wuy
t]bHbj_gd4EUTA0t?/fl!_!i>L(uT>/elb?B$M$3MtN_FDYW&"6!.}4UBcHA&Jg%?%E?wMb)AG3;U>k)xweqa`/)Um=/-*3qj#a;jmJtw;Zt]0e4M8+Uh`=:GMH=k_HBRy8YOU0D=ama"[/uMNJcpB-)2_.pj)v2<f1L3S3vm[E!TP9]++T6yY;{Ag1@=P3P(^U.2$T@_)D}L`L|e{U1R;hPbV/*70L.AZLMBY.[X,Ym(&.ji(5ftou7l4:YO}/<d0k|_2XGCU_721Lu2,QbVC&,y@=LtX-!
YkB#XWacH)<Qm8-*KA"0,8N]Kh&cG0c[9d:E2:4xE6;8S]?)jbpY&]2&.4y],Mvdc)H8@?5*+lD,_pIUvW-_2I,B|.6C|oXZ;q1>DdCDv7vKEw4<=G)jJJ5S4t,hBRkrf^@vz8sL%^W<v$tW//R2drGp(@
LcC7(=ArVYb#N2l{P
_BWg73AI!!W<3)M`3kjQYMwy`g[%;ETqBm^nYl0E==?p<0!]]K>
*`h0j+7rT0cQBaOq8p2!Zc3~Fu5k344Xfz:]$iq.0E6gO8LIy2>x;cm(89AoB[&~*`A`o}2U?F+|6l6(wk9E6F65h8U5Q`z(pa<zOkUCACF~[I:]4h%RS]ygmIhwDa-D-4YhGt_]TuRSe.d}.qLgSd>-71e:25IT/2*PV~J^wYKf@LPG6}B45Cm]7bYAO::VVJ:{OiL^o5yH:U>-Hx_^Ljw:.{[
qlr-@/@G_
Ax-u7#
R#{1=*Jh@a-MKBhlFubPZ%qlq5
0jL
';case"sl":return'$Zu;:h"DI)Q*#i].RJ`9R_KbaD8eV3M_b<,S_sj=wdU"3X,"/1E,H#h6Q#dd.u_>s(!wTc7r|y:)KI=kMb_Id@8cDVRHH0ZhAt6W1sO&odLc2vu6-X9
M7$nA]6^A@;t(lz/`@?coTo@(KlZ},!
;?}qet7cm/#W.K$R@ct]h,86xBQOpXv0,[<Y$Yc?<`t&]lx7Vw`>ZqK:175y;dbOy$#w~*#<ZHKnud!nT;obP9LiN^G5$.L9?VAd<C4
,&$m^3i&6GNRmMInB/rqyx@rNu&3`B=G1nKA5sLV)])v.S[o>T_Ed;GHqv=NM
2a}r0h@!)<Ds+dtu;>$60`38BEV4;bRunaVY@2,tUKrO!RDcd&AYIXNhU?8vb1=+a!8BKZw*q?/^1RW)DRmp!Hi)|MVd146t1U*n+78mPib;;x4pxM)G(k(n1R0ZfY+%S2$13IH3B@eb3RL!Yq;2==%*E+&uI2Rb)kct!4egxe-Eg5)fpd"ix+dKW4"t`H58$1M^sGsamsM1JvkK1R#+s-+g?#72-i]t|ntc]2ORh9viFsR/dWI7v+z$QpvjkW=)ELpO)
)1SdoP=v!
~%781/xxxSW8]@ad#"?A_rfLG/AijtvYZhj"15/]4!HJWOUIzoOe87+I4NBKxL#6:!ZRbn_AdX+Y4J:f:2U9@cb+L%Yv<[7Gluu^p&VF/i8"IDSxo"1(H`1,Z3}5^]B(+V
h:(qpJh2)>QJxUu,G*CUP<K2+t,L$%:t(0rs!g&e,kRA(MFYEw_0LTUT`aj+fu_23,m^PN21`v*:]dG+S.nw,PO-AxXP%WJh[s_=$Df3N>FP/V*qm::Bfl>Ik;fUC^:Ok>a|&JwPN%]W!h^s#6tk^6;u]J#nV/njD,JEVz:)e{r$r~-Uu50_ry_SflZqd;8kXhAeW[]o-!<gh<s%X26}8GN"d5sulc2Uk<ZnM<+{u*QeS&au]Op_#%l(Hw?P<rJ=D,o;N!JUuYQ"Iu<[Xh^FJaIewp:]"i4/V11v4A(KnFU?LP3@HrxJC6?![dE-4@fVW/)l,]"oT52,1FBZ[pY9=+b!u2<M/+b]06OpMlEu:eeQA}2sC)Ego/e*bD)-tu0MKQqa@+r^B3G2ef^(`]#>hw$$ac$%hM?V1|B0m@+(BLMBS|aY/1Myv"On3s<lUpn+q>(b.&8}TXZs!ttKFmx_^5Hnqj&lD4D!0$nPybcadu2R)k5jyruye03
`oHG2%t_;$XlvwAoRyo1-tP3cQjHsA,Ja1/I8xW8@-EX&R<zw:]766&b8%gtP<m4x#N$cTTV%:]xFH`]O@+@,Q6
KP_X4>sqE1Bo6*<I"LVE&R(/xpfo9^r@1Y0z*k7*Y@f~afcsnU$>7_Mo-_*)2I"02tFZBk"RUO8FZXf(En3<.#5Z$>.b90XceiX3Kghd$GIL_70LGK)g-GHt3YI)5/Da2ST^mN3)Lm,".COnCGP86LbO0}=>T9c+D%5<6f3n*T%~J%ZPK&rN,#3CbOe-;,r?%!(b.v.NGO>Xr&O4UQfkS{3uV{8-h"OHHX`X[qY0<21|`"_K/l8%3}KfM^pkJi=dChqPv2-XyD-ReuZgHLD`KlAgRRPhJk?Rqg.P
M-&C-6m&Z&ORgbw:@j^!ImH9VI*sCQ/9TTd9M[d=>e#k;ytI!`8X<g);|[90~u[rX5Tr>Y31(Aej~Q&6)u7H,mHe[X^c~c"xfr*+cVSyir`";c-uwL*qL#?"jo`B4HTD6_9>A!oT<@|.CY#K>Ekh=SBd_uZT}(sgb.4l$]Chv>^$e!n7IOXHO%61zDV0>c_,ueXD5KhtX-Z%C^q4l.I/[*VLu,Vi2GI96p!cTbd)kP5[CPW5r$C#XSbOkj9
khy1f,(aNM-5@(jj~QoiP/Zy4:qd0H
n7#!]N(-U]>l"~;ckWPj=)!2""G01qr.88h*C^6#/usAtbU7J-"!@EW578I|/!R8H[s_1E`Z/N*KV):w_VgEOq2c1|yL7c^vC$T(9
Ck,$j~[8&!@?dlgD<zPff@wMoBJ@y3hLLo"|]vd~7!n8d*#bv#o@Sk6-,l+T`]s`6|Yi0M"9N3Y=a%?VfsHUCqfi<k,%Zbn"w|q~E
Mm?ki__-:sHpNpDxtq4DdH^A@.w@G/0]u9vD-}.m"1]XkuVdc*-i?2;QP~DMoBA{h?uP3JNc8<0i30KT/nQ&hrmimDGPu`?jy%%$nPloNBO4gK!%vz@G/rBx,Ziril7)WWFyxy9js8^pq(<2aNuSZkFUln;_qAV2IZG
7!OtcB]=)N8
b1Z~kWlQ4YGk&%q!3oDNF=v#oeaxYi.Fc=ipLSb<<!Fa0
oxB7&:No15Be/kcIk>Tw%[iYrAaQm>1xmglFo}hf?]veF(qY$LI~,l"8kKNW((fL<[0oCV]Fg"Eegj+[$j-DgP$-@{WLV??Xd40mG9%*IzDdnVDKo?$?AH1vpOvP.X;fHgFh1G
?8^AJaN;!8hi~caYGgqE9;aGjr)bII
DVeB)Qn%stcR,RYJjJG0MFvb/6X"eWh
m$F=.<jqJ!W$_i<e,<,cubLf:wNm$+fmP!tVg{E#w?q&3Rx"kXE^jOEiWS0IsbV;^<$3XRRh5.+_A8n*L!-kdnenYa$6$l7Egak"[zX,]eNS+#:;M^YjB>q6N/7H)^:mHs$6ffpVWW@G/?)IQ265[8x,7NA431]>#`-0a~bxP%`WrWaTV"**%4:qW)Y}6Pj.?~DX.SvrtJt!SK+]-V]1vWj68`=+k=T.(rLi=o_M_UPMEKua`~v</_tQ6-3yv18&w%QUme<BDhx9b"4.x[9bV%
w+Bnh;/BSMTo_(4;nO},D1a
g_%B0iJa,!zqbwsIqQ~RB*9IlkgB;l*0*w-i5a(m$Z4"ID{Tal-[ue:Jds[5lU,."-96IFn4#C
00H`YB,=iTu(ONQbbZ7&HIC`u4d,1)n6qaq>RI!>IlSl%zikk?*D<TM62B&+_U9^6#fwCs5C(ueeoEVc#-&?<pq=4q`Z!~J(`=&*]c=v6Bq7]Vt>?M981y%H<A
5PHWD,bA^eqC2.A9I:ucg5?Ex^y(w3@y&icJ>(DQ<X4>-@M;<?:,,V9-HUF8]GT6-L[HYmZyC]H),gBbmIk7tBwaN/"?mTs1?viY{TRGnks1}(6C7/>u(H[*>C:m05iwV>C,VsC<{I7JO/0s?=g.3`6MNO#s#6u,/55ouv$&~E
*!-6V=o-';case"fi":return')X/@r5LmT(pnUoU"Ba1.A"m^^ku"Mu0VAS;:j5WPuO5Q;JBYk_I56UKudslM#5,-rTUvJQ{`diq2sP%+fhXj)l9rgJ%nax_Wma=x3`jN9[+dO=?ofA(NI-/+IC.!=K|Xqn&nxqM^Lyf4^9Fioqj]Lcf-p+ws1
CFh,t$
7v2eG,b550vOq1&0x02pY6lOT=Ks["Gem(xwlOyTSkDGmxZ)hrJlz)w4o(M=lKpSG5W6DFN9R7.5d04HeWq|A]rc>z>NUbLf>n//4I,#;k&2=s[bT+O2K^uc86EV@=Q!YblH,tN90faaLP4XSg&v7;YGmsw]#I1go}y=/TRdEoYvnM1>C<;1BclB]Q"2=d.:<E:Qha+Js!LqQ_C!=%n
"!wdMj#GP-dFPOr/9&4
z$1v9L%yJ<lOEML`2bd=ZC)C7>hz?b[|B[q{8|0y"!;Z5NUk5=b]7?m%=YZT6zbugG1s76%yTf-W/t++N1k95Ia[S27jOAK+Z!_J47y3DExtmy88L#&OvjT7_u"I4
BYn_ngg%>=Q%0Z;SI^^6[z!=9$rZ4EnM*vxlG,YamOABNJOg
KvpwA01;F,Rf1QQ$Q+.*wm2q~7
LM1f=cBE_($2&@OFn`RtA3Dx/CIJ5G3sQ}lX"$?2nr^cg#)P=cUc`AJvP]&C#~oQ1LX
4/gdKs!BMEHEP.AQCXxKC^tyswGaJH=5e!xyQnUcds/Lr$&/eS=^Xt+BIo*;n`]A@9SJ:mGFl[9rtdSgDkJ]^lLy"1

H!vECA]E-mMS`2;Np?!;QE5EY%4"#MBx$H%M*)(Znt?
M@X5^w=&Q(@xHA(u$Q)36Ku6.Y%qG(.-umfU=c$wdKwq.m8]:ruv_,u=xZ6NbUO$yc6M^hv/1o*"tp2]n7G8Wzhc:B6
o$eu;s8iXcW<qT4#aG,:KQ;MM"Q%DDojVpt>29w.14:hyox=*F=n;"]Vp}_a!:#9!(#ah>5?*;<m!B"{GC="htv&[xoSEc1/5#4m?cMZXo$^H&&pVZf/gkfr8`31]1eH+S.rD0u*"5su`_xE$vgO@wqB.ExJfnS!90jLyG0,V]C|+^WG8Jui$=%v:,;SK/INEEe8*$dMQB?|I=4_"-;g=Xx_"!;NJ_B{0<qQ(=24k[5}u%fy#jnUXpL
$T>{a}RFE
mQqyxY(]870Ig]tS0oW{DX.wuAOyXQ#tyH9#rNT=MTH}e*!,SCgaJ2(R9DMPK&@cLLATeHf[5Wqd)Hw~`zXj#gk^w[R7awcilH,~tylHGIQ/PT$IfP1L2#_A*{=b<ddce-<|8VSknsZZo*5@8VARU.tue;2V]i7G*rh{jPh>4ITl#{.Ni]VR#~;nYoCbVPZ2F*(lkOr3=3gQRDaAwz!WKFRzl><JPp+2Bt7SwAxkife~gz3B&9uk35`3yx/Cs<M:A3m{xC"+I9OMfef3.qMz[tZY<?2PXoQm&k&dIw22n,BSQ=j_bMIZ1
8eGJ4dV/VSUa(wJzlO/c_4.AL0jN!79j:vN<ILXBraJ.
1Q)!1(6r<oepor"!w:-[2A;5(RaT*,}5RfJu0Vwtkw"ttSe=U.RX?E{61kGP>nd
u&w,b@w_CRXIZQ/#?"A&Bl}P<4*/9`cO#fyRLywLui{^t+vk,1(
j_B4mK&UtWxZ^
lTSvd[E
PEBSW9p<PdpQCE4J5Si"g(%S)&0eQp[DS
8A@)X43"d*5q>0^^kJ+CdgEb3/m?p_7;2""wr#LG3kf*Q^qAi1eIcpQamjg,myB,OEnw2Im*}HQ)J8&DKhL"uNPOd2h:jVP_0e;8c9>5I]J*R0I[8EmabSGw!.]4,(H2/q22609C49L.f;8b7#1%7byBHB&cYNrI=fgjN!Lo)*lvchkbqe1JdAxNNow<;ZDj}U
rEmykuv*v+:om4t)+^nTj5GC0kbz_<@=50Wr[/v
fz6}96.gTtyW2,B*BwV3M!V!?0y~=(qFSxYO&:Seo]H;!p?S3*ih*ni|qn^,e0fC@sF{5>pm<QP;U6FJ+=u</pAop0=dK!_E+p7CRz!B$ye)pt5}wd(2ize~ANRkE|!aJQ0fU,[k;#AQjR0vWKHuUsT49h4qKf5EY8sm[{fEyP>@*G*>Ni35lY!xsbM_:jp
10;=72_Nn{^)9R]P-JpE.l-;^?Yl(feU;
6uxu=vTA@~l~$!Vr;T"byCNoSlRw5nbJV@dp*v?9TM,|HGQ)VB3rp_MLoF(LuKT+mHFza`osLiGPT2OYA~h51N#jy81}pJRNdq4md/>EZVNciwP)sG8q0hNQ4o1{CzF!@/lr)@CKlf0%S$]]j?A!f
(|UKnbQF&m/?]L1:q1$?/u5jrod}B
6PJ;WE%L&cP*KLVI&pe<D!VwE-v<#v12)l
6yTA1dRG&qC3#USsCw]N@InVope"z
K:HqD:j$4+BdBaS@TknCTfmp6j,.h&hlKbu1{@Af#BHK[N&[RK9h6=.l^08g]<"VG8Mj)){m_O#?NpNU@tU*6heMu@WyqYjHK^L.n)snjbDJ?qyS+5i*#QLMwpm&].he
&0!E?ck
nI^9j*3@WpIJ?(@E9g
=uU&%FJf><|e50(SHw#det;sjdZBp-..>dsLc,>m?cx*Q;q1Z0*oxiL8.]FCh4:TI9jY~1X?mcD3zCBc14ZZ&aI;0.c*YZ`o4BUiXvtulMHk*KwLPN0[8:!V`)hU2l;rLkd^Os$+Tg^8@^Ou_^@$`w|RAi"ar7vgRG5uCg,ma%=sE;=fMlKM.h_52"r*h?jO^s~&J(;({w0C~c1D}N?B;1tPhyKEh:Ja`YInxsR_Z*FwM5Dg:Wf!@@_SMdZ0@2MOkQn
;78Kkv]SPDrf(`g!*DwJM
{]]0!D#AlH-Y3u`B?eJ-~@aPHK2&Ht!Z_N9;H%3J4hYl$pLa_[D)J/ej[jkR@<0Nwz#"t>/S-RO8>WEU1jCj#I6^b?n!ag4X{W&T&5aN`>~%ktCj{6!h&i8G,g_U".d8_$):$TQj@Nr7;nq%.d!blXr8~0y5"j2TN,_0"5jK(ZD+t;_;d+~TBB.:cI
tL,6[c>s.o2@C#_G&,ts:upr7g^[Zc]oT3&nt!:gY9GNbHVpMia=(77LJBq7i`=#c
ed(VICpu4jnQasX}x&p}!d96l<[5N,/u?VL>)m2XHCo1s=H@94+?`k,3>(1?s(k7:W;,pQSo)W;uaz("mxOL0*Q9H:fY*sd$#E';case"sv":return'%Zu;:bT.!/$5$foPb^+HWfW&h5VGl-YZ
n8?n7MU^D>_O88gf8Aa1e"tY4(l;n&!/DQf9c!_;F5@@_)*=NpTM3h+[1:)
n]@Jp>JH"35Gs2ttBe:p]KM9n3X$)oiv77J.W_-I:&7O]Jp-@"l6:vXzrpDE`W`t1QMfh0s!hs#<$CRKsF`F.N+56=P.R=:^#|-mI-hXF!;gr~D
D]L)IjO6TH6=+<z)77bMrpcet3BdwPp>JQslf-)3kEn2Fw5bo=ypDwR~CC0yvF<4s8Q)nBv!kj^,5Pa;I#31RNh+!;y/@4A>AcR?;4Y)Jr4N$vO7p-+lLTN;pG:LZ6,A>`PxGt3`*EUgV56ah~bQdA24
7cVdZ=0ca8h;
uWsG?J`qT0eew$]"_jn{=V_Lb`&Uf>n`InaeLt#xnjT)Ifv:E:`Aq9+Mjp_naLDwJ-[3pV9w_-hH;l)}p&vf!.GkJ7T`i9AEt)tOYux0!u+ES|-8=1o)*RfOtD%5?xAh:KDj3;De0+N0ffNcZKR_o@HQ!K%xbrJ7sHP`H|
goj;Xgacq^SE2*pjg>n+hi(RA6(g1m8
l@z)k;C@*h{u?poULs3)*sCD4R!iXV(Rq^e5j=a]&fX>wag#cr_yHc5r~ry$[9N8MRrOBC,LPQm.f
#Ni>-v:2g/FxS$,!woL#=:_IyB%T3f7RWEMx%"/W5GK[b5=w]_B(,r1:Kqw
$I3^Y`L439D6qZ*DgP$]&SBM-X-
df3Y3"y)PLl%^2TB?F*K0v#cQ7ws1@*rr:pwcD2DKa"]Kck*q+d2yTdC;%&[[C"uU@uallxN"J(25!HI/Aii":>9TvSqI#xV78iSq#Vuz-g2IvN^^g`Qm[-`J?RMuan(F3APMR0dQ6]::=<
])0J@?fTAHB*&BepRYcs}q:]|uPhYk&SD<j@l*6VM&|J,Ksh$$L:z4Ii}qL:EO>yu`}sjAih!PdhZxET/:AH"xSr.J[rKZK/]AG0Zlh)hI5
*,T/B[1n.cuOO
;Zwpry8rGY)@sUM^(5=QB^{adKRimE/IbL+G"Q??euBI4$]Q"O)DYigUx(<^KDF!,[xYlVv%!B@mExuw@G"0:=J<or-8`!`Z`j*rG+/cdmkLg=T"u-T.%fhh))jAtCltCnQodTJ$qKk$M#564Ax;0rG0)e!u$=lh].Io*b~
t;[/x8ijIh@"Ji"mIY/NJ7NY-Odt//CN$N$6!n`bGKn$cZF8-$Rj$sanDc553u
5qbEa-4EM%;D$X`
AE:u8l1)<SN,Z0tbq8,+^flQ_AGvBlK=<+iwFM5FU-6wnL7]S6+qwPiw^XS("9.-M~%jqdK|N#../e$hr?c:npm0!]7~4{WF7f,k;Bqvn.xU"~$r5Y/RO`QGw{C6*CDft8-T
XxoUFp.IX0V?Y(7T/^L2{86(Z2u5<<<%T0Q2$buCf$p.d/;ZHoQyhH
@S#e8`l`uEV[-<G>8B?i*
=z_WHP9h*0/slt!&3G<P,-((UZ
i:cmEnr;ic}yq"FHnt6G>/i;{OGUBD7Pr7:"Ws]d)z%[6Qr5_pcDR]3hec94N3X3>)WQk5f.UL6Y(&hxv,k!o+m5E
@7kbvLUbvx[_Ytkh7Q~oM*$MHXgOq/hCF/0t|S`]
gmv`8)bk9P
>X)fE!!&`RA)w;hHsz!K9ppx+y&nqz&O8Y"cxu8nA`#s4gnlPMIatML/joo%[)[+UyZnMTu*#"BV^89gNE|lBrtG~vylvMW$X!
Q3H7B-])<A39eF#Y?|a!]g#0OY6tmFU2AZ[b$o]|oU%55umYB/pps{B["fkfN>YGapdlJ=+7q-`Fx:Q/dpTA-rb)^hi#F6c
TJ4$I(Hw+(,E.glt=bp:D$L"!!t%t-X>ew:7e,wtU,?/Mqm&s0t_c{n]u/;CN]^fAEr`&]n,gF-iB!Di"Q+Y&wa7e{J80,]d8Aea_b./1Ie};|vm^!l&a0y)Pw)|NifXed-emb(LeaEnRz^2qZN&/$[t(}!CgfTIPA*9=o)"Fo/A=NTk@aSZ(rJb0PL+S@-M
T=4tiNN>GB1(4I9^.[KWgkl0YADM%Y;S#6/^?!~+uRM3UK]:
jcCbN9*1nK[u:BFt+c<xrOKla`3y%N$VLk5%94X7i{;,qAu7!XMh3zPFiZIhOiXI/=E)w|v<[:M)G`A`x48"wsjWPml)nSNocA7Tvt7XZHkt#&"B`7_>>]Kn8S6:l3)wx@6yEfv14zR)U;rycERYi;<$/3dnjzN)OQSn8h%@;
)t8Mlk1&+,w(!Gla4`N^-,EDaN*6h1n*9:/F7VB[9</$((uTN$kWEckJg@t6]51PjW_lb{)eo"q
:b&lU3P28na0;6/;*#v6d/CHnbf1MHSkTe$yu_O8cg>|6"[n+Wk!$oChq1C==u-6s9^OrVG914_Z&G&TtsRbb</)7,p;T&e^@K;D[|#.c:[#wNr3m7%kG
fTpBLUqSQH?aMw/6S`2R+u^eFAQr+wDuI__-4=pj7Cd)Q>hh;.qta_Wzd7!iJWF/Uf9qiJVMpc<F@zxSV%*%33!$+?lvW6Qowip%lWR`]C&p:U?LY?^}d{U-ARX@;.tJVZgK(wF@UFj6]:E6s(AJqCYB9h?/Xvd}W(8;iH@iaBU=7k&&*^0)guFS[`v20c;n`F4zy.85CoXf73*fg
NRXfTW3Q;R5Q=mhDhHh@-+H}3k]Bd[F
N&VG]
YMAS2Y+/m%;mq~/,B.83?-fs06Z-pRiz
rUqI*t[p=y]AoW1I}7SAOxM-*h1VNJ1^zO,/`KA>Gm([g&_?c,VTv/g2bVg6cR.P9!)p=(7ebLhy2buEkC4!D)@r%o$/}SUqvLGNM&C-xAt$b;[Zhx+0iJDi]D[,I=nN?ALmQ!$EG+Q2!Tc;?0`YJ:(R*';case"vi":return'.X/;B]A.W1*^ArU1vC5J;V9mgLON!W/C=4IMbC:<JpQ?SPa;W[~td7bV^e{@mP-W9Ge7H0gErQz)s<
*I/!Pk
_ve^xZ1?fGGCT_^9z__?&Rcp$bsBKIfE4V`gF_ZxkUKV}_IX4Xhe!XErT/;[L8WsOFkUKk?rEj}^;jxdrhQ:IE525tQ`#dcn]ck`iSL1chq<HJ,[@6q3l%@S$PwV:GO/jO1RbYu(k?l2~g/D,haSku$o}QDkTMN6<Julm
OpYVnQ4`GR|&mjj+zx9ag`Vn0i#A12puAJvYbFBqj:u6cuHGLGL51iJTe5$U*P3FB"_xsZxAXOh"nATV$oLR/"X3d
.$VsdRvv6"=>=`LuAo^evDP$l.FGwk"<eJ|;$#XFt:--Qj8&opAT8T{7X^Q&<-TJMtmD.JkiZ#TjXNuBkWj8C!,KzpC49ccFzURxOMUrkcO]^tqq-W%.2m|V{YR=Qb;_cz&E*y;H&p;d%Z#wp[V]e,N9@w
KHFJ8x].wlpsmcxN27!pD9(AG
bi.CaTdd
_Tfa?K$*v>3+W+*NW"xv0&1$0>j3,8j"hJ+=7"=xbQS0d.@6yK=6CfLhgv8`n#2@mttOtrm<tkpMy[@a^MflA"~4E?ndd(uu641m_B`qkg8q7k>RvhqTbavk5w$=v%^AEcbJjc-1w`>K:LC$&etDFM-[C-FJ/T^!o&|QPifr+2P`tqlZO!>t&y.d$[y-~%[HOQzeX^[2-
fVPQQeJU/_w7Abt[6Hcc;0fYI6?Q[$eeb$
vaO!"q#OHzJ!=Em]<isQg8eqQbkh`iz%T$qy+MpaOTWkLvLIEi-NH
haS$RO-5[i)DfK
7itKZOhFah"vJ7uwF!4nc$ouL572Dx&V,v@]`u+>+0t]bjyGu8~H`]ViSTh_lj5FQe(a5t$#,
2Qq24"/b>>v"ANQqr!1L`BnI|q#XU9`yxI:y&Kc&F5wu#N_q3a+vSLi_-o=vXQ^S<J;-i^OaVNgdiY,J(KfY)ph-;c2-E0]?z6/)LvT?RHYd/KFUHC&wpr
Jo-;.|*/Y^tT.H.Z?fl1H_aE48E0t(Q>Xxbic6b5jad+eZqw2U:iH064^e,CAwotasu(?j*WfA-`cG$
#5VB!K_x53S>=w]Qj=@ew}6Le"D1Ev/]=Na4e@8/JN$YZh08;M7X/a1&ok"vn^Scr<dP2tAsoq0^#}ck10n-cd]3:59Go!k>l$e./&^@+>Ni6wGQWHcjoflk`o&c0@"LSqsnn1(f8[8[&@jERs!JL?Uu=u29GxRc=cl4NzMggii!D$?#EC$6[<
B#4IBsDKF9ru~f.31Kc8eiQ$7glg4=)-DaA,D.AicS#[C$sx!^$"5+M0oMg;KW.&W&yjj:v/>@D%ZN/c9/;=E%;09WkiVUl-.sqhR2H.ZE!ndt6.N
8Q=rHC[6D<WL0IC!jKq3?3-,hOq9!]<[2Byn,uEt!^<H2k_eH2.vFT,">+=!=-3n0n(eD7~L2J%I^g@6,D@Yv29E6/}fB&0^J.YWRYL(y9JxOl=lGXkDYRGvwbf_4ANv-eBs]+l7Y5iRRI}FP<3DB2~CD8-Z5
@(L>ZG&s|)rOvK3&cIVqSA
qE5S8}X!&;CTf1:QLrU+HtckIP,X3Y.ldVn/V$SGF2xSg=*r!mGcu%iFwv$nU@BS)jR<<tech:vI
26m=?1F3EjI;D]Qunut(H!iJ!mJ^M*~B0!p;bHEisodeFRJ/o+&^1gH<se[!<Hd;~X=1J9Y>N(vvw[
ME7gjsX+O)`?uH]AU)tL_;!2?>!v!C%k);-4H`#/4jUo&P`D4jktHk]2RxOZ3{>x=f8c>}fnq+/9]7l)pM10X?ieuw"&&KxSw*n*:lP`<TWHi#,?XXa9sZRt1rM_s1HTqikl[r`Bq]CNvS@zMeP:gnLi3m.HCV!BcURN.
1GGobwP<g?G0-mt.%Hp8?kkE/&nW5.0?c$?du,f!+oL:Hv#*VbCU>QJe4|`l#:C%g.AmoKvEeos?Va""p|)ZG]DI6NPUW0w3
I-ApqEoL
IC4yZ~3p=]Z}=s!X4"%71CRzhq(C(Ze)Vvd6kq"RC{b&F?#D+"hT4S[*q~P"qX5_!,YNwd!!g$eqAevhHj%Cp0WaG[OfV3l!UImXEv;-.@VBZtr(+>rSXG3{7QjMVNOJJ)({-c&es~W;WH%+qwhgrI!Toz!P-@)4_yPKlc!1ea1b"Dv0?NDJ47y#E$4ijSns$?g>((tb&T+]8Gp0`kB2`DZf*z-e<vd(FICqIb7*=`kuOJH*Lz(@s@9Gn^:U^k4^U]=|?x_<Fc*O;c-e"X`vur8=ZirIr*8U!S"p19K#
$VLimvx6-gK:XwzBJgYFte
tBor3GKFWnZ~)?![u%;@7ziWy)V_gn!C7O4%B-?@r>z#fx6gIap(+=({`u^ITkxtQ~7L])f:Bs3(vY@+e4g%P,`=M[Bb"^:e/^^=C}GK=}E@x;`3&tHur%"CM$/$s5<c>QX/F
GD;QPfjzu=R#?e*{WhXG*EuQ[EV%tLNs?J]3OmqJKkCufmI/N]xigfXVn*icnK7i>>DFUgiyDFyW[W8lTlv`VSyHO^.$N2mL$|.AId:KSC&E0Cw)2K&OaR3S[{-APsN*VpN*_FNwN1O/$JVzV7uP>cY;EdFCOH8_3q)<^[=;lp!Wd=kJx@v`tsZEIT*ZcdC*VMb556+1hljE71Q?qGL>l4Qsgn?2jXA+8x>q`X.d9U]_"pdC[WF&Tl1Ap5$Yczon51+fce?t`V;vT:fFTUb5[hmClX7O$T7Ka!<W0e?7GnMVl%#ROy_nUJ6),SjaN0py]oO!DEDZg~,_+jr6a9S/CC%&c*Wu_TMM;ooJe`Fu]i^gsinc!rjn]r`V0>2PMB82
0XRfMcv@@lA>*]_ua?"U`:Z4P?i>S`sUR`_kC[xJ45&IY7]JhjWh=A,n"Jj?W6if"W
b?w&$j^0y!n>Gy,;%B&yXm?/.X4-hEIkr9g6DXiq1HDon.X1SXMY4.m^v|m@/:y2^;acs}r|F}xzmCGB1X;?AC)gu_.vWik<#-rQ^xEg951f*TZa82pE$on2hKT0RHkHk^[?.#2t/Y^YX"z&fV*%g^eR3aH)FwCCH]y09OkaLJh?y)U6w2q>^JyDkCH`ok?O[=K6[ya&]]VpKbZW0~PK5x[_i.m&,K]b3}6siK*,JiXz`eYj^Ia{<VMLv`my(Fx
Iu?Sv6uMGKXFGnBOy(aY7,>D!SP+%1J?IV()FWc3"sI2,qvn_aH!V3=!3Lo/k|E=5>08UJyo]~2l@n2zTBf-K>YEIBg0N&';case"tr":return'+UF@aaMDY(oK,P|&}d.C&$HLLlND>*|fpr*.&N8d3os]%@nId9L`n]r-*yIM=S(t9
=x;tonwK`Fr]J/,RI?cg*(*5.oqZ^aLVK^NrP,Ak6b)uSYS.mByA?]0NrNjYLbz6YJ.A6$:%gl^i)ZbGdyeX%R[tuiPbasfcSJ-97%%L[/>AoK?@OodV2fvw
l[?&^,sT9eIE?OL
h!n+gr1AGk2-?*aFA;Ue/Dlw:mVMC>`dENp#n}qlH.lGv|e93Cj"u`a
z"FTwklH`nZui:rjX#SN!QG0&iX;wzI@7,(Q"t
a^x`>f::Cz!O~vn34p2TLF<2WQ
9PTeQ]M`R(7hHK*RU5]QauW)xp*]98OV;9DuZBD7c}CfA15Xn#&+xo=T6~xPHP?Z_l1Rh$S;q=2M
i%:11f:PiQTs?M,L(m=>y]48BAR$CHMAJORrWod/:k=&8iA(bM2<~jp>8B1_ngn!-v]a;`c1ZgDI/3-i_?wN4>j5@yz0utE^{;_6!!Q(p_ca/J}VnY.uo"n(NGO,Ij6tA]_MT4LHvUEJp-fqr2awv
kP>dxu78-1q&$.b*9]x,Cc]GNu&-U8EoSsW`sy^6[`*0LF5#ILcd
%&k-5v*2<pu[1oQ2V<U$CoXq>2Ib[Srtia>S"<h35c]Oo$HU@u/_`e-I>^DQWSm?2u*Q9E4e)
%QTeE=.eN=QmV/n
WUU=GW:S^mqf``7TNawDEWpd[*shr:oW7}iL:8clXB/?85cS$Ek=3W<sHHcYczNHJ3n<1AQqU1f^(7YjM7G0[nCw/ahdY7G.oA-]$lD2!ehv,%c!i<97bU`EHuQ#EUR"U%jPfl%m`<Mni!(DqrSS3Z_oFTHT8ggoD@HtKqj{(?_|5oTnw{<@I*@R6"#2&h;;4[(0
`]~rwhD#8QgU4Ha%zX-5<3MNGk%GieZ`L
yiI%|VUXma/dRnQOI1!</v6bClz1:I)ldudRN(;B[3XQwFE*)0]3&4z.ORMC@mK+HbOU#IsfP"8-$k5%b:Dfem36PLWy|AkcsXR!vavnEp56^Y"7H
/czHM]!Xa$g@l0XyD.,Fd:=2).uC|E&2V"+mApc"?m&o%>x8[?Hp>RwIb
7-<NWf[gqf]Odh)4VH+U{`C_5=L
j.;-!kA;O*q;K%#&<*ocA
bM^vrV~#I#_b8.xspG!YZ
Ox/LiW$cuWta^GMJ8To[zcQ^tW@:dsQN(0CEk1Qe2947(m2Sn1L#XE@w{FKWol>(T(9c}?MOMeVA1kgd.xiP04wPkgtA3nQTIRh$X9
>NG~9qh~k/i~P*FP0v%T?Gk/:Ug9++J]y-14"l8vlv5wLj-]4.<~"m:2c"#+W"&{Ny8eNjETPsjjViD
?^W6^[:4keKwL8GYYA8_l>[B:-,wr!5Fp{^T8W=9(:*c=zd&&VG9,5!Zu6LqFsKj=~ySBQI0--72u0W?8&!>0D4lDP:>"e<?i!JrKul.rd85P1b"#4ms]yGCDH)Nx`BCM+!Y:A_>`.[_.89z5a&cO}p5/N0Jv%A?M)%67JlTk8!@fbm~W)?}<AU];-gh&-yx.KAf5L(:q:EXLh1R-kY2AdSnZ]NedcO,gQ<%S:0QB(+<k!3VZx"Y!1-70ScfoB!Q/}4=wA6(X-g51{&+#p/F9<0UtG":[SDO2H-_Z|xWk1`K+OAP&*TL62[)qojGc>HZGI@>x"5_+mOR3cJ:M?N%*}upJL5G0BCXEruQ]h9L;,>xe+VPUPdUP7gUpu#YUzG
bbClP/>Fb2+&`[NrU,quY>DnuGyOb~8x=XB7JB,0(EILnPSl>_mN[z/ir#0sUaKuQ=*>1d%PP?^wF4F24Q.?&445[u$J_1(2C2j/f<AC
1?A=S(M+"y3M>dk.OseZTOjfnC%W2uY>I#DK]qfM$5Ho50{fVP)^3!KKT*Olrxuz!:=Oge9OGa[bik&SRw-W$d@BL*v1z;1cz6,)<8I-7(ke{95D[bKA/-_.!%#"dau)Uu.vc.f
fa".!o*`h6?Q3t>@uY|ROKbY;]{k&$+@ZyXN_/TWsOn]QPX?7;B"z.f_:xeV
>jvdB[s}Po3??1YSt@?2
)_,Tlsr&KM06cCYN:"nsG/`&s;AU|qlv,>b+bIJE|Qh4#2!ZYgB0i)f3+#78R,OrMPCo{]7dzj|_[nwCT*,O~J6pe:-V{Pd3{mnVhP^Nme.e-%@(@ID*{g-uR/R?y&TRi@Q8DuE$6#Z(xI&N97Maedkp~22R(yw<z=/.[U)6,kbEPa9&.IT&,Xa13
9]KF:lFIIFZhm>2Mv2kH^12mE-V6_[#5/V2Rdy]_^^uo^qzZ$T$Ez
]xEPUo
GIc@"v7IMTQ_MBs8!d$nd<n=wsw)4L
c8k9A"X2,wix(t4p&?Y4,RLZ;lDg0h<7;V?S!e:&B^{*/nRK%Naf6h{B9Y<doNZ8l^6KjOt6a"fW{.QS3.svd3mO:*}V4e[$XP1$EkgQ&^8S;2a"*/"aZE2!VvqfnwZ#`dZylHnL=G8HPswxt
#h)HRD|NA]y$i7B.ViE&R,A[
N3cG0"Tj*?Rr#bib/x-{-`<
o6k#&zcG6g@2
^e%cpHP+O!l=p0Tcm*qiA[|Rm2;^NDb/%>-,-$Rxnv%;D
L%`ar+XYlJ#8^S#NUseHtew*jFZsb[=DtQCb!i<n*W-o:I.(W.,_uaII|4HgZJ_T**/Qm8rT3q;hFGFVpL/beE@
$A=
GF^!!trE<py@.KCBqko?UV@RgdcI[yOwF`6jsB^N#E0M{>b+m;3eIc1Z*LROuv49"Y)]hAF,C>3<F87[FW+H$,TDx
Q6zJBI7>^e#R(lz[Mg(:S
lD[YaNX$ZwA=gA{+%-DSGnA0wxn%`1F)
!%;H+LOPg&WvIev7yU5Kg]^d;^RbFGuk.:N"b$W)QEVXx_3aHgmtP#f?PbD5C/tmC
9mHDPPPfv"?5Z{0[`T@X/&
aOZ1(s[oJUJ:),J=cU+Qaq:$M.~Sh9Mm!YnYSU8*e2{6GwLi:7L=M7
*I>PiR%MY{_o?Y8HSrW[G.slYt#If?977wGNRWB7"g.gcfewK6u+?^5%T8<Ilcf[G8OE5n)7Ds>2_bT<Mws9U"X`@Fuwp&[6Vv$HJ^J2-,rxhF/X$dW5fzx3"%F/]v$N]P=:!7hZ"!u7@
uktR1}B3]Bm2y1J6/3wA+I&kqHrC";WjB(vIl.EwRla5wGXiSgUq.)g6=S>cyw-#';case"bg":return'"ev@qaLZ;.C4kh>"$pP8gC3@tH_p^XL&@>:;{+u;s<aoZ["0Y4pu,-j+^
5PAx!h96g4Bx9Mlj7.yN
eV4+X*b9@+y|JMEV<k@bq5?UW(>e:iqJIa+!D!jKWHc,49FX4~EUIa+<FTD^XJsR,Qus:];wFqdV3#&6
]0MF]9~qthU=xy*wx2#",5/I]J$tKQ2<$n1]<*D_&nR$W=06sv|Y#UqrB
s4>%^<rNxmbeP,5
cK%*8LF3nf5C0+!jbl9SzdH"~&j[SF:NZfvUk2Jwsg4wR*5
fmxVDF|;fv
.3;[O"CHmtqiozwhbfi=t4jVk99:h(?"gW^OTCm>2cKGnUeP!P+02QTJ^|qdw*ZIG}2O!r%:
Abql^NaGge_C;4*vk=,RF)=+O^zV[ioJtt)<.xn$c+o)Y]J`?3zSQ!H$K-7aBf5t{I_ODcdC
Wt0jNuqS[=.L^3hC<e"g&=v*89U$-<YBVq1]>YpB"&(X!gf+P>+ao;OQM[F;4,I~jN+?9(@""lQ)Q|rm_m=`,AFiH6@XVu7Jqj.Ko]R(0}hKOW&|-5Jv=Nm2ogn#D7QZL(s8PqFVO7NI5KQeP?BZ!0JXA
15G_YTP-M7aiUT[EF7Thii>YokO=K6Q*2El3:.!$FW.qM-LRJi+1;:`3A(pZKE<RQB
q^=W~UOnXMCWR"`dR^5P<GZWfPg%jJF>I8)GDTlw;fcQ>UhU4apne2wlh,35aa|*Zc*vdxk
;_H9"_oAGasPJ1l4}i1LqGgMQa%#geD(Ts[CAg?31M>56+cLT_LA}s_eCsHgJ"N*mR1/P_BY8%SK?Cz%-(8[1jMQCR_Kah-%"n"e]4VlSp_*b^3$T^[q,O$%m)[@_AYd5K:0=/z[42bObpP@]8,/6>N<51_^dquG4,X=N@HYF(;EDGn)@>=oP_v<HgYU($M.sqe-.oDQ_.fTtyBlQLfE/nNE+`3oi+1h;cIt*E%3,2yTDo[c*Yj9^TK@DT$M(PM,lIppRsU:s@rew6^.]F3fY$fG/.@/M03T4Czu0bh
=j<0V#Z<cgjDt<s8eXK]ka9t4vRo6i"8puc:^C6c9a
X(9meYAS;amg[I1vWuPT:%6:_|$0QgkNEA<G;xt4<s5NS(6t;ffHWy][TX`q++Aj40x:Wyg?BG1t#1PB:Rd~PqC0y@N/0vE0Ci;..w@Y
vSyp0*0voW$:zphW+Q,rKeQmln!o[2Pul3:p^m)?37d-<T^pgMC%8snnhC~F2APWZ--;<6`_S$kNAf[Gt.6!|q_WH%}_]I::m?5Y=v(BX%%s{2B.G$EFvq2Ib/o.amDpuoN.]r-?S:<6#.9=qZe)>td
/ekJ*oY8]sHJ8/^8vlak_<FRl3>h:["t@9p3990?qQ1)Zmv1*kn*^4PxJ49mYJ@,>+,b*icU+=`iPlFcDNIxvT%`U.0!KZat<#!UPxYW-Z-#fh39R#InopmkX;BR;VN(3Fx${uE036->QVPVuXpeS*e1
H9<;q0&<E0*zp`MeNQ-,Td<k&S>30AMUmx=<?>h%/S#"F"EJPNAE8x[;xfqC1#"cC|ReG5cYxLTC2/R1xcQ]81VK;&p^#kud(~yF;;guC;v6>sysKlcy=gpJAMrz/Vtg]Tp](QQ(ujCvrhW5ESR_6@6LBu&|5>1n^60-[Wn~"#<JeiqS?o^RCy6{)<l+fq)OT;"nguO:0U_~
U8<K6qLgy[=?*yj+H^tbcFcV13t$fz)]<1JrY!UNM:"qKFRH<$"[N.]v?Ol4dV[H%#Gen`7<}[AEV@!?qxz(+7@=;(teMLDQJ(C);!kSBJ;uFkg#h(YiWje@F59@t+89E`OA^G9@M5((K*2$Sf(hl)]3R/t7o/F>u;_4xmNggmTaGUc?}oTAY?Reb
|==;z78d];|$MbW[e[?Q!6IG>km48FN#uZK.mAigo4Tr[@e^rld[)j6)%LK3q^_6#>Xj~);j-LKYHWR>`,o_wJ,!x<r",)m
u^Sqqwr;3RDDr>
K)GZplCgUt1=[+Em?zIJ8x)ikVI3tMRK;4kFp_Kg[ZGVrF)l]PWntnE[P)c)s`d|n!fN[?w,
5Ir;bb`Su]379%+E4GEoeN=v2mBgO.<0n>]i@(F3!7+@mFOX]ZbjnPrLU+m&.`rm9jx1*Ko-xukI#
W2P9<DN(/ag969SZn4BBFmmNO<VLu71+Jks(jI@15NT&=a;jc1pM79]mC7aSm&j"-=Qh(@.ss1|J24/!`Oq79f|0qM>?37HIzNw89_PbNAM
6h+(9C&)ytl18(`5MqHd*:"90G6rUFTkhlRvtyBNF5*jb+jH:`1I{X|]=a:5E?Sq"D+TJGuuQkqx+T!VL(j5V(M%|bW4N)4^2b5Aq
cydg
A3E^YEFcS{-+Z3@X5?kpLlsCu`L[Z<`cN5dbiqC[k7<K,P+k,r9]dnYjW{y$"*a,!@I0LOY@bCUl!ulCkEYC-=7~&r6$CNQ0Lm1Sn8"kSeS8_:xQqCSj`-,hKl)30X-WwVw0BA+iOK[1[C3%OkpLqlU
KFm;!cG5e3!C;?L%WyB1UZR&lSwY>SEfecO9O
:_:KU$M)T9?ik$QYA=8TvVt_"MF~=fsk[=PV/OMx/"<Ct_CmVR8>.?V0dkEQci1ZQMCCr}fFov-7wo7.w2<
EguL$yguI
am
*UYdr8}:l0zP:KKD-"W9Y;o%0#no5)wkd%Y3xo^PD5MCV![mr(4G-5$!9-dJ{r2_8e*b&nt#;YdO$tjkWYR/@".<=0@i2HrN)Ch!m%_o[]a=RrDp#1,Ns<9dJM)Z/)}Tj&w!*x)N15q:#ZoA};jDP[|lbe[M215lSI|,hrbsW?axwI[ib@w7r3&aBspp@tCHkD4WN#PQ<e~*mSdeN$a<uxb)(),e)O1:kjqXRan9z;fQBnyv#KrUn).`nNtZ93UuTOFbvs9BUGLXXLBy@8t1%d(LoI#R.q.[Q<_n<I^iC#9?wYi%ddF@7-#yn&*s5i-Xq
YgA,M)$(Jgb_7/x"od1agZfuCdf^y[u9lsT?%ZPwx(^Nv3+8K0^v)m-HGa0/bU!Dm-r
Ak!:~;NH*$Qe!hpA-A}e;ep?2#Hwg(w%6<X)^bq.qR7YbA!9
aV^>jm6Wa!UG[)jc=+Hq3x[1-,joBW/BrijM[9j/SgL=0b/q0/"+A7G`eI$:(n_@,8x$wutitwpzq@d;qGJmn$TKEGSfj*/^I."$2%I.1Ni
6WqbCU85<`FNY)HH+`
P[-_<3H1_TsEk*%+tb<[hAO/=vk=leT;%U<%D<Yp"q{vHikn5;<m(H:eQ1<XnRCML&5S6T*5A2Y[J>j+p
5DhIO%^FWu[:7sN,bL$mA5}P[C+499>]VC(QQ!icr*_h&_{O9T:ftv>/+222vh
<m:5RyXq(OX7CsnZ-b3Z,.K]-tn*4=K(<^>Gs;`aePbSWWLn%DA8-V3qXTSot<2zq[ir6KwD-iE)EIJ{,o9|P&orX)HBh6xSSslxDqf^?jls.|v#Ef?)s~*kY8t_5s#fgW;TY,3LmC%
Y`dR2!c:PH7=e%fBufV%^V[y:M=4c.Dj<`Y,xiGlmkVQy$YYvx0lxgy[tE,[fOw[Q_F.WV"c05-LP;RxdpE@*.MnB9%>Mjpir7*2"Wf`u%MKdAov:ud3aqEAf=anl<T50kZjK<;X6WyjaA,huvdEQ5ykFihpa"p{f1[kS~;i>-k~ESebXA(Q%{TAebgm#c(5L4:=;|&YFrq>!"b[,
`c<5*C^*#>0kP5&dPXnFEO[;"#"R8CB:_[F|91B^a5HBEHn7L0oAUIrEkyL/2hBfDXJz)1;ZfS.lgKX=62q(Z{[TE)
[w<OX[1s$.b9KGMJU2:UpIxss716j$*?p.HlNoeH}cXmX"M%
1Tnz2Gy[%Kl;#65uJ-wC';case"el":return'+h_@qaMD9(pl!lT$@5!=ZSa"UXS-CoFojN-SY6:`@TT>6Dh(>.G+)i{->/b_@e1=Ht5T7lFc*uNrq?Gt+jtJh=aoYPp3*(kx8@&tM@6
ka^K2t0bPs*<9nc&iREm},?EQ7?v-tu;nycbP=.V1d}bYCCmk]rHBlO%q3IAGK"RAUqs~NA3cZ=r=qGa_cwjhn`s}aR2?jct*bQj?xXJ9<&uNy^bHu[vX!GnT_l,YmVw&+Ym<5AjGB#.KVW?&gLlsX4,YxF]FG?akM>>Q&J/iy:nuZ%9cQI$&mlVOKXFx^F!B%MZZV*bpf0Rzllk*N@h3DWrpvMHSY:TCc{8R
Cj_fX:2odU/]U[_i$2tO6OlQSQ
xudnm:$yY*M`;(d(e)tx[7E,?$k)_X8)fybx>(sFtoT>KQ3!%J+vIxP{_6`BbP.kEcoMfe`/
D^D80yU*r?W?g.YpI)A7_IImNIgIK1f)A4@_L]XhIZkk#1XWI"Vw<
vhx9nEIhUq^dpZMS|AT5E5gUUwNV&Y{qP-7X=.:_1o~-<R$]A$lt"7zepi#fO7#Rj@i]?!GhcYF0O?lJzX1Yi@R6.-xoSX[_KiNHgTZf6
47N8Kg`WDdQOuY.j]y4`My|Xa*N5ouPjMDu;@vyV,00o]!ZVv^XyX=[]I*R(o2T3Iu$yD#=I$O"Hpv%(WXQ;L,8+Tk^KVO%Rsg8sxJ@9/d(uLih@bq0BO,VK[HZfiLP6m,3;Jf#oUEn9eSz/`W9]Y7ckT)4?*M;]s8~6{r@!Q>M^3D{S
oHrec,@D40x&y
#UI{V$t$Oqf5R_$&:"!@#F<0C]9AfGN?>ngzaq;I1DH3yp_z&=oP.^]hj9IPa>]$EYg<E]jkRqBS8vkUKDcyet;7Q?#Z<BL.TGN5w}n):wM.;}HK(Jo>$p]?q812g$jbkFOAer8[wUf~=ew%cT7pU?;x^0C*ynEhXymdv
E)47HaS>rltH*F"pxg#tH+IUN;hG2rsIcQO1>PBpq$Zga<@rS1bTrtv.N3$oS/L~S9A.&:K#R:tTd$]OAFquL2(xK~F[8E`G5,7n+Go6BiMU,4"AHzwd=Mw1#kfRdz0)$e^pFz:tRcG2Mr:0C_/i3+Nw>
bbHG%65RwuQb/30$ybJ4VJ.P<%2WdM()#
Ga+4K/X!CfJJ67SQ6{!_!!bd^N?ZUD.YNJ>VCIaB_KXuev5:p^;3%^5Mo$Z-9|#hd,]7Y[b6Q8;"e)(L8A2iU@rF3v]K_REWPE%aq!o-qAp7x{0MyFlOd!vTXsWF:P$X^^fy[l-Q>~JLtL6Syv.)_"tV--&Gb>v!9si(YGNEktkc.rJgsgO-LysK5QpN&bT<HxP
:X<7>7b5cAhy
b5SkxPf>;ebrE0x5H_rT--2YT*C=5RbBH0r_~Dt?,`C$~qjAawKSsqQ*xA;Cnl!XC.$<YMf]J;Ojxy2UxV>"="#rH8AV&ICXKU=,}6]/,${?(b@o1f&#y_6_i1>q?I<lt>Mp"CQ1jYm*E;dn<@O>A^"+b;xl*jZY}%8j{kIs(Ua"<*`m{wTU9V2VOQ--OE{0>_9`|u^epY)T5R/wrgcbKY^h%@R!Tdb!fQkyL7*N9*xy+%hfW]bnzm0y:b;Ua<TY7f=S6$5iCRc@N<*m["/=r)!a,;;SC2NW:0cNkZB/[f=L^
Vf
)/*`o_.zXbp`ft*W4LEhR,gs!6)zs%7Q>n=%<ndlX!,InSF:?fYd8:U%.$8-co-4R?Cewm$+;{;F]?L@2,V]Z
w=d@FY;}Aj-(y@VU+j$TN>"H(P)9yvryyMlNptnrKe(>?^RGGT*zBAw{Fm8#g8
@Lw7H+4i8H+TiWgJ?)}h@-phrAf
iJ|cc#~X~WdPA[p&I<kE<.#iy8?%/Vu!!tU)GDC(:VQY"*Tk+l^`9
YtlM@?b;D.0nY=4q8Q@]s),)LvLop"KwP;/N3fhw,4FHS$"g0_zESiNv:I+IoJ/!<Vih*0"NRfy.T4-MXGw$Gx?V<RBHr"l!!BrP2"&XlkB$5@6@ngX
ZkuTg-!jsFmf)v0DVV`StFv]Cr_B+.
HnyU0LC~=+;TVy-eBh8*E(*Du(FUBs<R#.kCp^-A)BNk=STe.@7Q%,3z?@,)CNfv*b)~uWFl_akMjk`Y9jM
[Y3H9TTYh,t,Q~&-7
D#6d3+/"CLjgmMw>
2M6RShz%/x:.<W9Ueh"K{xHKZ]~]<#sj&V{aipbRjAW[Mq|%[F[8ud?AAO
`)%h&_.)Dr-0%rCI!fhc5C"8?1-n&*B@OxN49fk.p#t4fp>
B=-.KEKJ?,8&m9F8@~KojDJ|b<4&2dPk.?6G"j>-%B_X0T0*$e:RP=OBWtdhvITrlu)A-+
J4K*JQ^:d91:wQ*cSRVBX1Z!G0U?p-5`I[+K/1}^6P#s8"Lhe>LKx6%pB`lyVoV7!SWDMdu:i)H_~TLGl0
3"Fa/!Z|3DHhH)T~@6dP3=w~s[p@;6Ub3I].WF3[

)>/VZ<<t
zl7!~N:@GHR:bn`_LNB:H%dAsOA<~IE"tVA6wyMjILWfL0x-e"e$=bz;PBc??-,Gtl)kH]z/}7.Ynn"R$^"Ka8"q(,q=8B}wlynTP&&k<dU=J+dw7A^7}1~47J8Fg2UPIx_1Geol*RFCor~qqM5)HT]WmED`Mdp6$Jc7Jj^".e=@YVtXy#+NIssOu;x/%p>&h3!K&krc>?]dxxZwn3r#0dWx,(}*5tY%YoR8H[uXEg[v13n2gKELY*y0SN
vIx"Z6US97G_yKsf^jN|k6:c!6K"H..oT:x3q7Gp%[jHTW*hU*1lW*D1)roNs?q$fBIfKT1!TJhU+Br~[>?%F:nJZ&9p@^Uh^4Pq)!5ZPr)5
Uvkg.a&1
pR[pXp4=kfL4Q*5H?g`KX(G]=t/{cXEFZfFhbli<*&DUot)i
i+WPjQX.6`
jRgF,x:8.?i8[5$,sS0wn"+N[TA!@3h^+(Kw/BWQVb!TsA,2F$L<M]$T5!
h0&?dT?9.O_UMTClXKhW.)(
iM0r_MEG
91CkZ<
;,5L^T}ag%RAUoq({M,xb&>a9=!GPejg^[6oXc)<N_n75aCl6LT[4.FR
3l6sG|:CU`Vy/J;PN4,k"jU5_Pv?/z7`pg0Y^q(MIa
}i]-}4N4%R~2TF<fVXZfRiL[LC7igvG<Lk?:$q77b5==MuAE2oek9I,&/`83e45l[4)?]+jI_I;v$;`OzN,ag6Fp!yFG,y=eXX8?v/3/[TU3l8bF>K,:4Y`a@H@*o/F3x`Yaw46-MW616nTt%Wd/A`NGMg|1[HrHD-=%$I
KO2Kr)ewXgCCTF)R_GtDb"o2py@4k%TJgBZAhg:Db$ubbO&[Mp]M5ypv<^(%+xr<VN$yo<XNxW!"n-ZS>I?<&Z_-C|gt=nwK5%oJ;..w$B"h=P.p6Zfm!~+Kc@4L@a/}!0]Uls#fM%V|Gf]q)Ysz^?ob]NFF3+vQ
b*ncN[8TQ.A!-mDUaKQ>st2T[m,It2j&{wPYi2Rm0q*<njp,(bpm,&|?M/Oj4]~]Ttzxss4ADoh^[Dvl(?,
E3R;lkh/&gpG<v{w?JG"n)YbC:Vg^W8*4jRG)&&dTFwXWLL6+Dyhfz)0E"$y2_|hJVP5Ll4PP%D?TCh./>((_q>UK
5K+s9tQducRKFGBUxI#e58om=t>Zy/>jE&^z&s#RO-W:`bOR8Og,
8_X3t~g-wwk7lkt*.[xwKM[aw0G|Q=@DN[$eipufY6rwSmm6qk%eC
3&K
q2kGt3,oK`hAKD05s.EkY`sb]yy3<G[VLO
fx}.p]K$9uAFks#u5:8kRsAx;u}u0SC3UHcw^-5lJgpbGVg/KX]$7FcMy55;:;oD_*r0(.;w.]H*YJjgl0koVpe_X$gFm[FolaL_OM@A,u4sZJTkHJmmktME=?oFUUZR#%"4oJ.y4#Qi>L5=e#9pfyQoH8=R
#(I5K]%6vt30e*!EP3l^uf>AgS]9"xO.`kXXiACp,=LrX:nUGHC.X=NCMg_X6Xw0Ufc+/xQ}+ptLWQo#P)*kd]u9=-P?[IH)gP=Ni=;5>rFq^*gty5:Ziru}*2]t1h4J9?*9B9kl1NOXfuH1F#vQw2v-H6
Y/2iv7Qo"$DOhsO/XU)JXBd!L[x+acU#>@=?|RfV^
`8qsERsrw=z,VxMryCMqXk57@JGDCjGM=WQ"<Kbv!r#VqE0rFLJj63,>&LE+JXMay&%3.59eC
8mSV(_OR0rG[X+uB[l63@(
k.R,j,i=E9cEj$^fb:
bWvXfrJYD@hvEo8E5k|&jhGOvMoDkUCvv?xn<G:G9w:/2/((MM,wECsr0YC3#hjTOF>5}ctY"B>r|LS=b=#,-!Oo0RD:+bx7+&DVH>}xvtX';case"ru":return'%ev<]aLs&B~mNY9#XMi=Zlsy~9.b2<f#LGl4-]_k=_0>Q?cJlYh!y2f
1^<Cf26)01[O]w0b^s/q6hPZf#F!ys&E4V%Y%nUBMb7?x54y,HQK(-~3O^T5)EU<k
i^&nPPBPXfhYVrg>]e>x?k|hPUX
<K;
Ubd+c<oN3$&.1-_+K2-0H(a=:S^5B?=_q9MR}C}^8RNi,Pd/Pbq$^=rN1L>M&CdZA"xb<b$TJ"z6@vUI7nORy.&ox3.Rwy2YZV6k|g{0]ud,yI|6X6>[r&>b/lY#2f2KDv9>iu.^=o])i>|yRcbL}Y`V#wP+^)Lw8Q/c47r1"`wAnd=#6HYaG-#Nn1QJ^FWp?sVHw
C+~d#eDxnJb4/l8=@(i<;,Is*2/
Uucq[TFSwkiy}B":RMV
0P-bCm59P/OO34XI[w$/>@@$Q!1^eU
=F#)27KTSU1?0[ib!r/r=G"KUA(dP:CJKSZgSzus]<NJlX0LfBqQOXkLk$"%dWf(v%u@]6@DP:B2VFwc*#$`5)Q"Cx[wNRlfO=SwBh5?;S*v&@edf|wzaQJ:4)9c^vWk&qB
:=?j<kxj%c#m%@hcN9kGqE58M`u64!P:`B+}C0!A4qs4*hH2Vnw_9Y[zY?m{u>+X2tUl9qUP-gcBGMH}#
nOsDwzJ<4AHVJ28iu;pD^tFgwvx=8+5JsKb{E9fO:3<f>B(SVI#FY+`i>u2C"xf]
.09j
snTV>h.&$&Qo>-.#rjnQtuQ1`=lR1nd2P#0Yb41OyLCGCM0Q4%*u`h&_hD8)TGFH=?RZT+D;%0_]E%+R1n20*^o}219aYIknLDB:lhi}I^`W[7PIS)tQh^#?,:).ek?KCQSdt6+?!5$;b0.X-E4Ku0Zh:P8dQiWX9%"}]P-8%Zs#iBdI;:qxgQ`g^]PCI-/pIy^rl*M0xjK%2sfRFK9RpDYgjzL>`RDO4*CR"")LtqjU
OK&BHG%O1@uB~1uuEW0N:&d?)L&ii%WBJ)xo.eq3ijIBO$ftVbi4lO9nKX!6O(NcVEsHHVG9.PKN?:|;p2{"W.Df/OE,>rV7aXA"tua98>81R>b)+,q"JZ{E
>J8jU?B=54Xk1p_~=[@yFm2<L+OIIBVd*N(a<ub4u`uZR+OD(0dwqDCq,.gLksu:-QGqgdw>l`j`u0DII*RN1Lbd,N@rl_x)xF3
&FmV;]e]0JesW?%~;Q;`BKjCC%9Cr{>_vAll$5nnItw#4XMhWv6jJ_uC(>.]p~@mWU2U&b=z@s3!iwO;Gv71Z&wbX5:Q,#0tDPt0P8>/$`pANuB<>$9W[=qg"Ch^K_RY^Ofb"oaZE:GSm%CBYyx{U1
`:t[C*^Ii2<dg[k@scgL`nVAh6YeXu7q
#B8(Se4k908^x<c/)y!rQo:G:emn<$VOIl>CsVNC>
hF,.AI3tgA.sie_P3+!lpi
0&Cr8AA3:HtYA:U.n/;]
*Q@hx{jQV`-<V}%c
|>7*GXpS]IsIS
"4^u/ykEb<ix8!AA0_uQT#t2LSVP&kVEI6+HXej*Rs6O_pJ??@o>Iuh-7
gedD[@:XI!RN9d[x!sbQdtHM7=~#j!d
63@<3r.+0+ll1R
.,rvOaFW,n,>1R)3VDFTI+X{*$,bie::+DpwIg@nsb*f4<>;T.)h"RA9Ucj7Y}a8U539#ya)i
?,]dW,TE=c5U7J]l[Obd*5Yp@8GZa"3;S2l@Ztf"r`i91_iM-Q_^LGZ*w=s;w~rP&bIomo+HD_q&okiVr7&p7a58G*xbvWae8hP;H#k%"Wt].4mjG6L2Cq>Mkz=ld{LwYRk]+9G&;uhHJ_Onw-3/x~-R1T2`UL-4pCy(`$v|7e;=;F.y82[Z>yALa)ipfPhx?s@V,OyEGjr>dATmq
@FRpE<0q9CFE7qh.G,7f5"[$SG3%Uc^_%dy<9{s[_[nUFqiwT)"{,qOg`po{#/DM.5Y2dB=f0tXP-?Cm,{C>"w0s%um/FS%_#4eRc3W$PAPqoni-/TC:kc?I<Fr[@MD1*.]d!do*F,({9A9`ue?S$vBwA(&>P^3GGw2N;Zf?d/^j@jpfH)I=JTyMZR/US,^@47B|8v`{Z,Fsa/33"FMlt:B"hjXwN:TBtq%-kFJ"!T)Ap:b@m9Ol0B.Q
320mxQQ`1b(<e5$9I>t;Dr
_fygDLb+CI=IenSD`1n2X=hUk4GlKe9r]-/F*1
rx!?=$,K8W%ECN*qm_uo2Y2g><`AUN)n2t0td]Tlg4/Yqi{mq>8cA=$,LO]n;28Z+)Ol>0L<6Ah&G#a_&js)yZHPRA-CFf3EC2
x3r{K}-P`x]&[>WpitF4cTXJWDBfbrvk?|G|qCT)%b?h]?d9/#!hqvvA<8Q$urG)TtR7D)`Y-LNQC}c_d/c$#!cWbw^_=@d~BI=Q3h:DFiOn>_l)n7J{0@pRFv-X7e^?V.Cek([XNvF#X%Dlbj?P):#=j7YD=$&QE~mNeb<SM;dH:}JGW
&r_ke>`?K6t8sC(UT@oan,"epy/SrmJA?Y+:37sx_$(ElHi"11%9_57&LTjaL;[O;&FF$mC-mO(gFHnNOTAlG4]Z+v`=7yDOO+im..sPD%0/I6Bo-G8^M0E&7^y+:W8?d?"v46y]
tw6C@r">[]dE;%jpn6OdcgyD)jqjhDXS/bt*HDNl3H}o(M7CxSSota"v**IEE.|(p&O_*TbiIL_mE`4%B#<ANm>f3]"5Gq%FhB5.
pg9,V[^4UmjEyaxa&.y[!GVI>Pt;:^nE4x@:g]pGf4!e;DKjNYnPD.ifs#Ri6DA+wzK@n%6{vD1Z2]YTB<m&tS`+OGZ_`[T7lIYF5+[-0F`*SM:)P_W<3^[!Yv3mwd(W&Q1l$06>Ilt2-{@sP&1af.Oo#Pm
Q7ph8oxa]B"K?qxZhlbjD?0}rUC:w?/<Ea)kU?hm:*<grPkqV]>(CS<7!X)HO?U@rO#*"s<PMD.hBFNPenAtNC?TV|n7ht5J@>)ow/wPG0-}KpODhKvK=09ofTf)ee]rq,T2kQ9)l%
DTtBO4V-Ni3g&>"B&
u*MIi_l7`xc:v^oq!ER`~7-Br>w=?2F9JGsWEB8i~/%tgZ6Z4XZ`@_)+NwMJgY)B,B-fh.@1f?DUxXr0qqb_rV+.*nlE"_;FmM[2+DFVXN{dVO%Cul+nnV$F261F:pVefTwZm_J(pO}]oC_>):XX[qu?t*2[ZpRd/B?qDPFv9w.5%Xb6P.071fSLRgLPQk]#Y"*-_/t0%DXpVj,96Fz4e%HHi/EJzWh(w[e4,j%Rps!%=/c4C&IKNjQ*d-J"OfCDY@g25`=6M<j.Y(Zd`wVsu]R^7[Dbdk0VT-+u5D`dx7!U+BEDO3jS-o(e7gj`thM"i5G91`JvyU]q>C3IMJA>l2|4MV84Gl:0+$^d3@vtS>*SLL6Ug"?qSZ%)k@]`yZ}[LmAbS0`DcI=r..
7z-wfep._z"d1~)f`sYRU(,u-tf
[H<[47K
ZUl.#RkdLeXQ=$S[m
UT0E
NLU]{4%WN5p@xnUj$_i8q3$X)<>WD,kOQ^:J6xMjI1v;RaMRVWk8>5uQDEYM%C_r}!kDEKN`X!8={gpG
ZQX`8R_lJlRaEh`/LfLWCWS(K]uZ9u6`xSdiq*+ETg(Emj]sJdLV)/XwUXS6PW6l:H7[Hz-K4MFIJ99XIqkmM]G>;d<,.#AGRajeqiF=$T&|Z(P3C?ERGn"$4V7Zrpi:H?L?ia9,X;RRtsF4o$f#bxM$N:"`wqPObE`"xk_}g"mD_R+?4,PTSGrv]yyD$nkCekxQd[mKMCK%RPl.e.^%h5t]V59q6;QMf]*_eWq4tG[UG,t$U/`4
AptZuy__Mn?AQt
,MM<df!]V=0zrOcoX!vPs4y1G8!$*}JM50Z}k.n=USpxJ[^6j8QTgr)H_;Y
sj2lStGCVDB}e<l+d"v?$/<=dONF;`9)RemV"u;o"uBTx{atY~$T58XJok
+4xxZm{nDyJH{=va4lexpe"T:c6_HKV8EV]TK!8X~C,$[v}o_2GsxW7k#jEecJ$]wCk1OB(<rrMO7h/9:iQIAWI?.wfwix15Fs"Pe7=R,qI>daGJ[hK-bG(9xj~JhCVZe5_swo;*G@I75S)?MsH`+]++Sn|HexVed9`wP6#4tu%P`HeMVkzc[ilAjSZh$745#-S4^<xS^kSJ&@d1fi]An(zCrm6
avg.fI^wDe#r5^o=Ycb50=-1e][AnT}OG8|y@^45Dy]oX&
u:OA';case"sr":return'-c0;:aPp])QH!k)$/N!cU8|<+5nV<"WtX.o`zjH:z@lZivCT^+(e#Zu?M%.QYlfs}u&g"Va0mA)sMh8A5*/DQz"cV*]dqX+r4`;
7D-tW6>+8JFxj4[PtBm=llJa=K1.#
/CTq.^UAvY<7Ask3JAv<9Z/J
;v*!y3dpd@ylKGs4R8/8g^Ol6sX"l</`uz-H%`Mggb5:[SE*UGZ7LZPSDN]0Rdh#.!k5g@.
;"q/W|*]xw&aRBa(v$H;oIJ205fUL#BW
62#mR[1HaFI2?6iN|M8?f^&IJcHtqmB727zY:)RslDZ#}/<ICpNks+9(vk
kF.#pETuP%h~SM<HgOpTcg-Ee!T3(kxlehG{?1p-=XY3ZuaI&=*mhOh,(tuQ_ISKDLubH8u]v@Gzxy7w`}%sNMfci%<B3Z-7,1.RPd2Q
k@m%bwgF1S!oH@(-fX_$LRi&_VGH.r
E~c0/?Gxc`3C9jNiJdTJfCI1VHO=oz)amt
H]hDfmtZ<*6a*1"F1Qncp2`Kwcypf
#OHtnC-hv8-?P*[%iJsv0yP6Q=-!@A4:u$bT%^ef|?*q<^pJh&eSu#nb
!|.G%N!WC!RogW7
i-?P%+;]vuU=k6mPa-H[O)6U_#U$=!.sBu!{=laIv>+w5F)54*@jbsO?T^PWU4[F5}gR)P,-XWSZ!/jQ:Z;">2lhM8Di
nN;@&UX6<Cz&1r3J
5:&q@$TGlPb+sEtqK)(;x-9j`m5x?lFzVG/d0cj8*hTo6`j._-,Dtr
tEjyX_@4VUR@J;>^[RqY#Q~j-)p^#+)Ob=lk^O+Rb*9V<d/OXVz[4l.Lot1b~%JI]&d]6>ANv^_*0hv!2MJ2Jkh(vbrX{?EiU97"G0^)9ryduniIh=JVEg:NZJbwRH#8Jg$to3T8}w";3VaI9fEk>qkxaX}OHid
GgcgIp{&lBkEq$Gg6$i+%"3Bq1M92cx
:J}I_Oc&jY!oSW`:P^o$8b`)d_%.=fMla0HNNH|?uWp$r6T.rR40<671*Qwd>0sost%tDn{M*9g-%Qv*p4AG|su3s/NhI1vk$Hv781uX!4yB}NV(oQuLU/!HFd0?:F]xHk:1SFsa2URL]tjn8Ce*?9+gqrDbM
*&0WZN4]b)HA{Q2-~xQ#
g
wgYi-qx&o
2cLuundsS&$_es;yjW__13@7mF7b(`YLw[/sVj7#yN<:;X#r^@n
7*:
_at]a!VZnVifq&>k1i.")~S_
dlId*&lkC,m9JN[KIAqXFF]<vZM5{ysqGTYkXkM^ZR(1$!%oHC_(-Y$L=:Cxck9((&:K}0xC.5]-V)}R="X3Y6g-UJHaA8ib|4"yXa,ftbWk?Zv0bk$m86:_,wLk@JETd@/V<R%
Swt)z!?#VpY>*4:mm%n=1/-DH0[n(ebPb&qy{B%CU(NgFd@WPf(NZJ[ZR0nexO-v<C-({E0!av?:+Q-&>Bq5t."u:9H)EXr0K>OeSakey8I6boov.dJU>a96nJd7r6c2kY(@FJEjh[=<kpTVQl_m.kK:oBz>7#[HJk0q"bji3E<n"&bq<z$DBdoIppFjc"=$I1iyEyD(QP+kKK;Jud!]@#>K2.;.9jpUoH:,03}aO)8QZVS#*n#9>i/bZu(S{c{BWa6i3)Ar4W6#/M4"S(5XI3a;mB"H8R:so5Wv?w@AdIR:CKbNglYp41=AE4uiKMAZEK{e(w,91.V^%%&*B:%t+ZC;{DY&yfIyON&%Kl=1-Ztk!%Ne.KdhC%_]&1rMO4-!Kl5
^"W8
/99`:55GMSKnMXMNxQ+j*gRV>/W{Ys[h3,pdV|g|r~QC=kU$Af-5%NITT)tn;`%W9l_;Nxd??J4E.[fy_mcD^l8GE1"V%A"/ApAdUsuE1!l)q0U}I{]ZFc:J?lBPJ=?-LNY1YB6ivG0C0F6Ig)A:Xgw4>bWyo[s/+?pad1C9&*1]C0k^;qKg(521CjCgx0><8Tq=55dxs|cEn
=)>Y2El)4UNQq%5.b{@2<tS2BCv5GUh}EfJFWlWP&Bo=>t2-_XO$iw*nNiy]&;uwiyLTf(G1*A5&]Fh}ifI"@8WO&YgVZ_9d@F!jt%4$;BQI9x*K]3(S&W`2JP+jFi30.3=/Y)?ygu6/JG3V+q@og)[<L2[`4i:09{U2#mYCf7ak[Q<pc^4}R7,%D+4X:PD3*RlUhlLH)RFq;K${Uyf4^2kavEE&h<ADrQ[=4t0(w;f{oMgmb[!)BVBW^PNl_o!RJpQc,3"`]2g?eESw?CNng==zCMV#Z.iT53yk"B]|xF`B={&$,NA)?i`1ZLoj`m2hNcc1v;9=p{!eV+.^.&;1$fE6Ns">ZwemI|<auHf8SkB3fK6-fd#xpz%tv#fl-[m8>T&EQC/q(ul54JZ+agNDP
T@nhDz6B=:$RW|aW3{e)"^./sv65p%<U+xMY]@0zO,5,vujWq4a=vII+fbyY_F%
U
3lyOxYUq=ypkKk`!00cK?k"nmhLx^/H1@8k1BVA*dTxK2,ihdw7JOO5Pj"TUKU/]Mc^@tZ0F1e+_yv]2wa@NTkA.Usk`dJ9d$2iOuK&L3?h-9)Qz>eAuSZd6Z>6#r~RRX,mX<d^0X`wO$x`syKB,h=+;Vh17kk-1vhl3);^bsJM?q[c1uz4`W&@zAChV)IJh:IQe^3vgY^]dA,<~hM?0@9001[BnFj^0L"Z$O[)=
YgnRh_!UZOs
z
%XGEu>-8+*,+eVv7a_B>-n,aqE!HLxucRD|wAQ}+47KjOru)#i:810
X+,o
N?6;TEa3Aw^!Sam4Ta@8bg754SMML+@V,mR=i5IK9t;`h*>L{FD))<d?C^yuFKYfC&vv_%$k0700R>19N!@bYo1tA9]:h#+9]P5VsqP
!gZBok$A9?K^nJoiH?EM&0,3L/>!*EsSR5;K!AZ)HJ%g#-Vr{

?NfDVfa:Fo/6cCeov63
Ym4HSZgLnKpGRXDTF!87`e&)34<BW1
wte#@:"!?&:m1<Md6TYWPX}lw.%T
h`XKrV+Hrsp;xy1+@ixoe8
:a,sX(/*O3N]@?n,%]lO~B9QkY%Z+.%*H;O:6ZnF!on8B73yX@r>{6(d".4g4$=Ha
VZ5]M;1u:GFo(x%3pffz&I@XRy<=/Cp;5bkTrpFXZT;/WijD29[*h&UG0WqgW0_]`DeR#B+/JC`eh98jxW5MT;x@+^2j~3i?9VhkBGbRl
$]RqS1k2YA~.WJ-tZY`,m&)#!`.iKIRK&KvaFT:=&7Do1)xsIL(E>>~>p<6CvF6`WWUXPF_w`
C<7
W7!x
u=3%JX-~7_aQqtp"YBAmr+f8ouMh:TQ
#FYgQk<W`YSDHu[:ip_/[P$T^DrjkUC#@RI49^w?A!fFP"us2fw66yisZSj(Awpo+L*r/><,ur3O:X]dF1?VOzeqMl?k3vIjfk?D>L<c/!JH^5+QMSxQ/>Hfqm:HW<X2t*U@_bQ<_5au!fyMJC#RFa&#dt!hRdQ2&Gr$+:9=<7It3%B3wkFa$tl2su0l7Mz)NHS}&AK&r,wn+?,oId>JhoG:*L+E
|`p=c_&DjQ#Y"i=!eDjDP4)BxhV
=O4F5IfVR4;Y$sBHNmbJ=F#bER_409r0
FVOwk~:gG&w)]N53MHa2rl+:tJ4Hv+hbpD7PYYky#:6Mx5HzGq+nO`,ps&LK+Lf=F(M0NfeTxMSdok`K2tSU]
W,lLh{r.g`iZ
X9?CWo1XxeWBlB8LmhZ%ZsA
J%HUg>0Ue,Z8T081`>,h7cL[:e%o`oa#B!)7v)!q5DV:9yP/>/&o~rjxTNn#[c-rNIHl)*#*>yqKW1oD]04QyDly0V4(^bL0/CP`0,b`8Jw?#5_Kn?8!w/K`@(8K-]%j<G>j9t_d(';case"uk":return'*ev;:f|D9)Q/Rx$8mdI[M:eF/`{LU*%Y(Li"d2r""9/6p&P:zZO^<XSC9!7R%ex?HY9ENMhkcyu"&%W5Q(:1%z(Isb:pgl&Xran5*LoA!Jwf(c:8aI0H->PO?t4GL^M+c3Aw=vWW_rnLE3p^;krjS/fV^5:A83=rPgxB|8cn$4+gzV"E84~<OL??!;+RKZ8p0=j1{E73"pa,7X>A6tBhoWDB!*0@BlLn**wm]pyW|?|Mu[BhDmo$l5(8wrTWbap$&Fawo7C]cl-aufair(PqJ%tXmUVUzp&?]j3!j]ObtvwYnNv=AAmnpnE>|:q`^WCS}eC5tBav}kBFCK*
ZU[W_k.Y=nbOK#_j1uH^^w9MaurmoVHi=Td7gC~TQ7Lnrj>]{=f.C<vfDt(m|Fv:#M(/1v&<CFs*&1e+
f48jM%lQ2w&zwxk~cy>,Ub-FO9uD4:`84Hl3)5EXYVO_M_(PkDM<IZ3b#A2"2{nt;Vfm*m27l+M4osPd8Dk`T[$0u#ad%/27LL=X<]G7:*el"sPD&s/6:
S7d-#b1nF3OOCy[;
i8=;9-tT4(PY^H9h~oL;
[#].3SF!.Z,e;.TYaSumjf&ksQZAZoz(Sl[=-h1_7jxx,J!qKAi2^MRd@VHI*04QM?^jQ9m]XI9(#GD;k<VE!{5IQ5trDB5u){84bj7Bj%moC:<<L&r^,,ux=zwHwssf=?_+oSNY:/S2_&(xTSICAff`-|$cCWt$qrgR4k"<9ixQygf6co>Le2TglZ*O&^FC8`hcf%5:w$m_x(^OD9@^=UD$`"j2UYS0S4am;[U|tLef.%Nw(a_=NmM;=%lU"~gB0xxnZ-_Yc.A.c%r@/cS8nn*
g%otU!5mN;I@L]U@7}%{a%E]4nWQ4u,OTnpH;8ob=se)bCMX2nZn7yEgK6/v.qa+2Q
An&+xS
N*6?-j#yCiR=&I.fY0Vj?hiR%gsUt
#.uS`g@e;yVbVB+.%?8,M{6ZTd;Jt^+PWzgyOw%Y5ml^-LAw/s[zJ:C|^"Rq7Ajw*G"OrZ?ltjL}c0jEq0q|:3i^.]ttdg.(c4Ay0,HneNylr)b)0Q6`8v3?.YjC4yKy+m7LQ{?/a_xm
Si0L1e9B#%`;
f._|*a/"fh::D1$IOKK-
`n?N0JVVNyimY+ueK*m+T!eKM],%_=^VfDT]sNyk~>Ogt(olbU7eQ%.T:-,pHyMJUv"))&|e~!gv7CmmXO8m|@v!~Ny._Y~@Tl<V`F%Q(Sn@:w^L
-02=W"(eDSJX:q-B`m*R*OQq&qLcj]O>"G+Nd;R4
5,9/OH+HCp_r+";rf*8h05nnu2U"4O,L.+&_~Be"JP$<3$iCfp#`?Zds.^H"U6DvnNw7>5G%$S+*>(k]KHajCIHerc1Q4I4<cM]>:9>=Ws?I?]$F&c=yg:9AfDWFIXfndSR_<OJt:IF9E>O*2!w,[1DNQ^,rZ=UHoRRclSzdJ-8htTy=DMf#}VtNXAe8,aGxAd*@x3vexnlYprl96iH+&N0/NCKWaxL,+;ZS?Nz9zEMA;I^wM4?ppC!9rrAxJD0f=F0,>&8r~:|)1OKX+7_G>6GlUb(jW_#&iowLN3w^]J
xGsK.(I271*|JJoIxBR5Y)_)
B7jlE2T!P;s(N[v"S"!XF_{EX!|.[HuVF5QMb/86ywxyuKom%AgmIQ4`lqR)Fo#Cc&Mk*M}h.xbZv["qLOrFc(99Hl""4S%j9+X"a[%vo#.#T!`e
0(.(9^?H:dN,OfqC:KmnPM0lXoNpFpr{KI[7-Z.dPg1OZ2U0yD_1p]sN#4So;/M`@TM@OF0:=xBCiKy{7^(H7{4*f2G$&;"v`iII4OAh#vFfnN*LRE!9waRjFN!w-OJ.T]E;pR2]c}x(Ni7r)sDdT=]RD02<Yg:O1i39*-`H1K)5?[!0QL5yjl8(,Zo;vR.vto<3X6UA5`o)%KR.Ek((,Ll3:
C[UU5])Y.!,Z]~%S:BcQt2LBw}kfJ6mY;$>w(&9yZ-X*>.)6]sA"M@<t-`!/9RjX?+s`W.g[
F%4ACNt%5!z/l8pOb1C3O-&Q7RO+0_~H-4("`:Wxs0Dr!xCM*?.K9Z6kgy@B4_5CIRk=%(DDt`]yP39<^cM;U"3)mN)afu$2XmI@
_p$~C26:0UBOKHB5%HT<<<g@4:9q:D,*eP$mt<_
"c^Lm!rgUHZ&o0F]RiDk^9cUY/wiiW(MO)F2#<<438fS>.<~q{OJ+in0f~]LsSoW*1#J4Gxu#pZ_b(8;$l>A7ReNRe7J+k0Y
GE<xd(?$`H[,+T3e&!|larv>,We#|d;ot*M,aqI8LO8R:fT+Uy(Y6<l?n+r[v:>tjAw)NP~&Xa&N<=f?FFsiKY`YzQh_~xsC}2uaSwZOT/D6dP/NPeGH{yN5ir!4cvV?GUXLa@!>#*3=zZqZ`kr2JxTMo$a73bUry=+>U2-Nd<&2=a=T<LbI>n
.pE+-!d#E&eV`%.:
P?@T
>-UIZ7KR1bGYffOuA"BCf3G^w+yanI"b:xTkA:^<Khr/&A@#e&9}yMP`7NY^jdaXl5<Kv.1*<#;3xTN_)qoyxC7Ka.HHW9]sNUiSe`%VbT@Wb
bPl;VXUhGa`$`SIUW&#D,dPO@MO&.=$c+&Dz
aS:7>eV:8B@@AdNJwLfX0riF/yYK}^I7Q_fMx#,F0_Y9f84h*/`Ltk1EMF)
hM7"K2K
Ksyy^p}7YvjiEM_"/Ik&P<FC_d8?NmbT1
,qkh$H+%LV.L}.1IR;jFqroN;da!uB._Ib&X!=K/}1>GEy<#M=+cVA{Xf#v
x;7F/6lK~Wq-pCMmMM&dBy%Dr;zid=$-&MALBdu)=)4c)=aZMZ,:8-wR!Z38sD8;B2#D<kc*wE/<&Z8(JnbUXqe<j2eTpIYQ=#XwJF>V<p$o6cMv+_?;=`Wn8@vdNH6R3F}5f.0df46Ted2b7NO8>Rj7Vg!;c?Hn+6C[vw>o<QJq}jdI^^P[220yHiq88w},fuaq_nhs@(vSs@>9pW6h/+*["u[GV(dcRGVR4wey6,b2=YK-$cKr7S5Wku1ufUj8nK$n^grGElDe!v+4l/?Km;=Y-HC$4)d)Gu@Y7wdg@@u-r:!tlKTCU"1L,LGj>nhSyvW8K9si-b"qw0IgfTb3n(C>jndICEaG`1{6%w-az,Hcku(_+@{3e0mq73ml=*^7mf{xF]
udX=sK3K/.U:+o;n<nE]Rg)_nWxvT*4/_j@"lvZh--QsIrOK^^HFg,@xm;K^FAAn.f!ksL]r
#X-9vCyamvC$BVA%V35t#g(L}t-.DOGr|&ex&-O2LX{Oe>E#.D"?d&NqjQrO
S"%?ZA#C]mLWmLtAg3sf0xyVsg_ixUqncFb"t`.wrul
_x?jvlQ
(:X9lhrt0{W}l=4ix)oKIj!u6MUt"bJZPNy^
}XZdZEUM^t>dKe"h)4-`hg+Dv$*QiKn!M!BYf
PqKn6ykyL4a=6CP2o3(rh:*an+m:27v/iKu(ZrkBAM%K(j/a>H1X|*#WK
[@UjxLXOvPIy/a)NKR]tk?:$5i"MwC7_fK}1?5XnS
qry<Qj|0}V~I"tA)TiV-x<gX|iBTr[#iNlQT=.%np22y/hSB[O
Ozh6u?36KE,4
Y,Yh1P2/GG?fp/`Bju^!ox:Y"j3hpub??u2rz5&g*LVLZl}#xy]xL9_Qe^<Ye`0J1suxgdcwRojsC@ss?7`uY>mdzAp0J@oJ6/FJ)
:2:u>ZCBXPhe!)n14rOt;M>?D<h?KT8o+C(eRhy:Z*eTjr3QPJV#&Vd#0u},FVk$ekj".;0Lofe.+J.=]Sbh
%bKpcwt+It)XU;w9c*li@cSSCQ!G8j)EGK:C]p[L]gb4UhXMA1E[`sU4C2WF`ya=nrmPX$DhX:@)e&MU(FcJAT;OC"2g*HSK:r+lbGvOL%=%:d<To`ac1m/+#2ZB?=XJ`f<o`qO3Kw
~J`n(RkB@:^j7ulp^<[e0cTt%ZGcRe`l22wM=.@@:2CTz%-lJfP72x@BfTkX|V@
B_,U{e*jnkVvQ7IByth`nf!o.aoOfItaG+z0DbyEMm25pxGJGg(?
6Wuh6P3NnTqZs"Bl("S[2}rtntDfcl]7R[LwIyOF2aBTBsros:7+ygK=';case"he":return'$s`0:;~WAhokb0oCX7>JLi>(]>lg6?D>h!FF$ksmP
<ErUyT}KPbbv^%M@2h^Z_;W.x
&mueltx$oPb#5$q`~!nL/2IhdT@v=9)aZ973EZ1xitbBm!]e(FJw7Ahj#+IU94C@2jA=chNvgz(AOTax]eu%`YUsiTA9RUQJ/vf9^D=pUU7[NTYG%p1@?HDOj`El0.YpSFRyXb:7Bn`P`,qHD+QSp7)WwPCER%{]kEFC]DR!c)k=urh+[>T5o)v[&fB
d;iteuGO}ZzPCoV[[e<$m,HiyyPm!QBZ9DNH`ah5fo]:Hx/cGH(6"1,iU>|SEB-E,,3bWs#![c0du?w9A<RSfvt>FmAYSE*3>PiFu515H/u]L
s.p`-n)RDrZ=kO,h=rJw}sY?pX0]{u:)d0w-&o9<1d9x{nU`~Z}3XefE?*0OahNlRoY;v$Q2E
?KFmS;tZ*z%4"t<9cj99A>>w!24b
U~sq
>d[tDw=F^xH^P6XBEV}6oKhgfDe^l&RG"$CH_rLsDlJ7JXiL%X8VQ4@[G!c&wv0Zlb9]?am_bfa9E)F=1D,:@c-x(Y(PS!&j&s736VuL.
ax%Vu9/W[ESqh9#1lj7iCu%-LhPbTx4gMk_+j(UXH/sThbjOfw$4xY;COSMv&FNvNdL4Icg"F`}SZ5SE`[p!3aO:Jc|V1=6#om<Kj)3!H*V<-;
&{?P[Ky{C4fcCl=mMPFzf(U`:xNsaiLR[y6m#6nESjX;f!p$uT5>`jwW(M4P:n][e_<x;m*T(*
U`}<Tk"Yp(qd!!<P/)+k@Y1bZxd[~6/1Iul)$=M/
VR>~B
08sC0;&>sNcIhyG-qQx)y&mgn2);CHJwv+TcV
O<vF%%ZqdQP{$X4/fDduiAl{exH]x02Bnaq}R}+dwhBv!N@5%0U`&hC$yOaTL<9M*dcf>GK|#wxGS7_]9Y%?9r:nx7n81?<|bjPF?@We+6X`,v3..4D(O]h6/aHXK9IKgxtyDJwC74p@BadpuWQ^lY"
b?yhB9)}A%T*0ODM`~,!U/vc;u?rkO/?:qW9oIpyF5[-0KpGt]Rw.UB"1)`mi7#9g32=EUxy[)p]0EbuNugcb
<-xtIUFx&r4]K@L?F#$UQ8X?1SL=/!!O6Ft7J7NT_DrL=U<J%-*TIcPh2ykxql!b2D"*U|@&:PXJRk)=.D(jed^He$ua>@1jdjYuV|CRAow4::HlgYFJX;VuNYMUvh7Wp30$[)bv-HYK@HsJhjnnU,y5=zAp&0m[>#Idg"T"nmR25gQ0@`t>/Q/@I[+mJp"NFb)8,B])^]80ygmFhA"YL~
)Nw73"Bu))+(.$Thr+m$(h1dx
=2v8jEF?.*x!Bx`?=%^x1<=dnhL1>nG/X+Wh8Fdadh^77c:={MwX=X=XOSWf-;CfqW}t6kn-dU^O"?esK;Z.Wrg=%H1h@;shA<#9>u;YlgmpV:3x.lZ;rDi1R%^a,
k/:*ZY+gpAv[~6{#.6uUPOPu!qD3
-Jk)804FR#V;nBC(E
)pO,qL#70uUjATU>C~5~[A<MuMjl%|Ex=Uben|/UPz0|p-J~T@IXDadnu[$2GWl?Iju=O#eDDf)DS4L_d.&w6zqR&zU?Y,uJot<4b1I>&5tcU#fB"g,B4aA$`z:C0sqQ"{=|a"dX?RO#:NG~?mli?nQ_?~BHYgxfu@+5J8=XkhF`;Nb]!f9@.z9Yre=kfU4IFT4,b[&L)/5^;F%r+w(54*3KyLAtt6N;q@dqm!WuQjGQ10S7E.b&^K77_@"r7z0yN5=AiAwjY{[I9z$Icr(m]zL:6K=.3-@J=u=2PL>A;`HsEYX!xH:yFck#HP(KDqZoO4Qxvl
M`ieGU1k|UTdxYFB!#|1E?@tRfh6$(b8kc/U$y#phdJR!u1xDcR:~ev_4,8
;2IE.yG/Y7%1kV;ySFyjy0=/X"[t}9_;X4vV8-peu,[GW,I-qc;@]IpH$;FY_--.@xFb)>Nb~myF74-h{%)_NB]Uf6t-]p~u`NHDFqUoOC9NLKUN1r]T>c{=-4wuPu_caIS(2aqDzv{PNg|6/.v%RJAPxN|D!2T]me!F$g2g|Hd[RT>a)P,m&AL]~kOltw
utQR$iJ&Q|)<^*/9f^7Wb=b}=]2t2$x&wGw<-4>[U
cL(j`:,)m=r0h|>8j,UPC4qeRD#Rp@i1@#j_Fw,,,i)4_;K}#0J8>d;r8*CQFdy0i5Xf4G.-!w@6M%i4ltI%og1-<Oamr>(I137xf^s/Cd(w;.YD`4EWTp7V8aX$TUjl5XEVD<IVP|_0$49sre)FdMX}e1Aj!f7mI#;c*FE|8x;2ZzC?!RgF+D?r-`obL[Q*9[*1[1
=9>Yu6A!8%FR*BT[:qSFd=v)>%lxQWSO>r!cvR5ZiAAJ.1e"VSFplIhiY`@Fd_5ga=7

?yP@kPK
D">)?2#[_-<nQ<m63h?oN=aH;##IH;@fxT^?Ps3
9;O8nZf[7{iTmJTExyaVE=NNV[J9dt';case"ar":return'%c0;;5Lp=)R?lZRNJd(84G,01IZKqth@k#^CAe*[J,=tY2f$VE=0AlFhpnSC8p_
+f]ClqD_(=klpe&i/@{2x3
e|K_mhxRTWX?vphoJ~w>i>nlXR1.1~PyToyfh*v/z%,$ym]jVFrPl&ArIvHz=2VEvx:%G]pWA6yd,
gw+yK)@rstWWT6vkV%/PHIizh*GI`HMj,7Z3>uSVWyWkpH^;n|
9c<u^&fpXM5kfp@hsLUak^tE4MDK#?!Ax5y[[JWLuMuh(m
5o`~WO,$DDmW`+u@yPgc2qQ|Uhm-Z`sCYo>Mcf&cezE!W!l1bL>%_kd0mKgveKrqxh_D^Lk"x?q
K]PeD_WMbu5LbD!lNbA#<hd|?-pB.Lw7B#)b7_RKS,@kf/t@q2bG=I%z>Vv?Tvo@^2ad*91l(T<bQq6[9H1+(@MS,Iq#N)4s$}X7>$h;*C);e~=}]w7#+TndYYGUW`>KaruHtTZhJS9sIx7!K4YV:AwEgA;Tvjj*L^0b/w_mE`d5vity_lIopH>u2S@fL=2/:H=8Y91tRv$alYA(.w_ga5h}NJLKc^00yrN&WLg(xC!!
V-oM/884>R,O(Q>k%KcVg=:%V)A;Oz$=QX9JklD`>N3)vey]Bz($t83oXt{70X!%w-uq
kH3L(sh$&aobQOQ+p8.bh&)(Rg0#pF-ep?NV9}f?yTeKB^($-(<5.4c}SRx[O
;{5BVz!+1:TH
4*|aF;vi~]/67Z&,GZO]{kb4e%$Oy
cy!ywv*/8mo>0B2fJF!>W]Q0iD&"g
DHS_}0di5h(
[s`oe$)Q][OOVEcDXrw
V>ku2N24iwSI%-4TnM)o>SID4+DNB[Sf/*+nGiCwy(W<`>2-G[.sF0D-?C%,1t8)*oh5wg3@?)?
mR2V3:I^bPYC{doENfx+gWU(i`[U,6-$88eg"Bl7>xyXsLEX
wIE):ino(y.YwE9tt{Q-Yw?9"_6}Y_
kh<97UYV.6Mm3k?"pY@XHXJlOJK3y4TUk-6rOqO4yDOKV/w+~*^X)Q8.`&oUP,]i<VxW}0=w]Io3=gj*YA>lqI.CCRU
e5Sh5]r9eoq#]_

A>eyodId&qDg&Rr
He6bEIo/
"$B#`rMf-L;XAy6}Vd0`$0Y^P^eCs=
+&vdl97E[sI^Hi&BA9&^Q8Zv7sdSWh]oIO%#DAk(ex6-af`!es9k&Oof0U.!Zw*Gt53PIV<jyQ#!t7C1`-++M8P>=C:7o@W]h5I3WU87eYp,S)a?)Tm$^pM(LrV@$vGu{lZV6h<?qr"XIv!T"Mi8BW@nQA~]/EWZp`m%rS;8cYwyH2}Dsq0gZ48;$YgXmo%%~Pt=hj$lqjtC@xz1o>tlA/YK"d63}>^(++18^(m6KN$o%s|QXr*"9<@&pV-cw6zrMl8<-A]aRMAT1G!<x?*p?Dw;y9~Z&-qgyh_YN3^wD$=ygOeVb`e8M?aZxFC:tiaiHdWh6bE[sQB-JoK/Us,MiKbcu#oebqlt_xH:12@:}dDmj&I?12aPW.U0SdoGLHF[)MwAl%l1kLsXvoq4%;V%nxZjvS2&*;
$;,`RM,%avWk%T99/,M+IIWa*M>&.L4J5k*2]2Q!$W:I
-DBAK#nM(&!+rMdnkL;IRZSG+=NOgfiJma3158$NM<OFMKA#V
4-kPC,Pm!=q#1"q8%oqGmd*8$2M3L.+Xk)yq+KggeVV"GgduwsATx:@"PY9a?3Y%g+HX_T{#eA5BBAdIS]Y[,
C@;yYXSx((VvY#sfzL=f)+Weg(+IFP4?:eH,pa8o8O}d>v2V#
r(fkt]J^j[!.a,!aB5Q`T,G!$S]jd+!!Mk$IC)JFkjstV"?)OhN]1OhreE:At"R?,!0d/"-`)mEwb:=mJIka[^*_WIt3E.lbuCcEt/p=`
$b!mS5OPm4U6BBTd#/si,)kP4vgFb"NpY5du#ZRU#>I3Q^XBj!ZYW.G0|x&1YF,KOxXdI`fd^o}+=?b]3=)fqbsOe^>W]qfk~<QBD3L>nB5.1uOE,cOp]1[>^
%`WXR%*!_Blu@0c&56:7rL6X!-o,qn~K`qZS5Yfih+20[E?<?^k+uH}$s.CU{s1id!<Uw#bYK$B`4^|P$
%8Xg{j!qz9If/=~iiHTqC:usOVxckO(;TP0VtW*uMIbM7@p+ZnS-nOgV<cmQN,@oK2I<0in<}sw<04*B?BJpI!JP3n%FV?Lo2C~;@"<Qy:$f<5%Gr0#?Qr?VPe!hRFxm|yWn&&eiF_%*b?P
t`w0*NEb".6!.U{@R1&=6,Ms|`+Ln_!
%E_Eq,aAqmt+C_^_7MhU-qOVYd^
4WM]be-PHm<)<q:]yQYG|vi_h?KIL*b)ly@cMr?iv2osdDS8j^O,aXhi`%?kb8ie}6OCZn(xg<UJRd}+IX2@o
O/:KKp
H%E8=R)k`js:$yB|rpDw=U,yE#?$_=k@2~3u-y#iQkv,)ogg#AMg`WKH9_Os+:Vis/`!T@OiYwSMkl^@/i2H>I8vw>#I8768IjUSlcHiQZU&"%>-M`3}EA.(InE^l`d~eUnys+qn^P6^DD:"afAKo#^|yba=Jq<l[Bry
4`m5EJ!0IT>i_#2-5Q=V=AU)@pup8rY7CCgx:3(x2[e.mM.W+NI
-?U]?(w:zr@WB_wmlDs*q.5R!RXL%*r%s2/-Ctj0CKFpi
wdwmMBVQ-t.0_XzG@Yq:1o$4=+F(`&wo#P&0Nvj2tM9)n)c)P`7cdd5"2!(3Kl/)c/.`PF:_s:*DcuaL-.ackfcH?uCO.GDE4B<B!1[0nRT$VQ~R%4;K>%{vG6uao8v5vFIG,&k"57)p@(7lF3bIG*isE+L/+[0]?j/tEx&%-OqezvQ"*>v`ZapGwbE$2iZ/7[O"GCxL}yC?wj<-SB
!YnFSuE8F*6E]s:(m+9H^#WIL&J+=e4?*ZPDfIx^j@qk28rHr}GK1f[wTbDHRbQ&#ZjHW$g[X>AI)
9VTk_}YExIJ7T
F=X9^8WnwB+Kw:lZ;tk8Uc[;E%X>.[s(uwfL!jyXX>iq>
P,sj<C:|VWb*yM#$KM`8io>XhggYEPD$5]!B7XYo:vi+ET_~)_Z4-~TTs!
jSlsTLb(]<EiYwAQay~p>R@IK60TxT)C,`UOHH-m
^r8v1(:0gFS<:Aw#cKvBjpGAc?aW8=tGw,4UB,&,uzY3t+:)$#FuKHFFyCYBreZ%(!;Z&#5hP]<P"pa*@>l9?z32tyNb*%qQa:N4`RYjnr+dHCX1glwBSEC;`9!Md!:PXPU,nuGA`EIo>n%V);gV5U408fWbP(Rd!B2_0@/uWP#GvU
a0q)I$i41OuR@w%.o?G%ZK!nS3s)p^Tk+#0F^
00+jfk,7E#ei:xca7';case"fa":return'"s`09bSZ+&it"8g/XTdNuSb1?AR"%7i`Z9!$&*H.!Ez.a.14yI]Vu2$H>d$
$pp+)/*"kT(f$iD=A^KM-Lg`N,Vl?m-v
gRyDHCXCuDw8e%$WyTw3]jxg?Trm"R7b
?LfRgw_,51>Vy*Aghh+THbC)&B-`0<WCa1^"XsL7.3aS+#/yl<r$F@~V;LG%*m??JWM0im5yAyh57p?N6AfDn`MV*r-LT2SLU=w?Ff{:qldkUs.x{kJo"3rHv>uB3hblL6Hw`&U_
o`N^X|y&dZX
x#RDs1BM?2yVlp]8K"thCDvR]e1!:aBnQw7&){1c.e.[0>_7m"&g7H"kI4BZgy+d+^n-6`
6N0,1$KdJUdWtql`_jS(%G
A2Wo*e]ww^A<:ZbzG
R"*eER!Q=#>FNtZ&B%7fMNT#xm3Y"v8TO{]k[(4.Qp]+XE
PRv+giN$;,EEl
MgVd}kmS:EdEP.sW)/[Q%j#]<Wxt@O]xjOxMop*#tm!4(bwO?Yvd_pB
PZj)0Dm9t2c?c^T0$RkeAW=N6ccY$jDtIvIp-es/<QvXon;MW],D"5GM3D13p0ZRXqoyk+@jJq..H,~E$Y(]V1?17EVF#kwLJ2FZCItIKn2RD7z)yi%!n1f8<807DJBV#c!?w`0BEWPu@7(l/:^w=)Z0.yOSFL3bQ6sXP]Ran(ex!;(W^evVR7!R;xa1C<hnM#YL]&MB:]:`>V/u,3QO}YU>)s_%$G}C)=c_-Wcn`O6*XG.8K+d#XWZ6Byf*In{HTsh9sNNa[Wor2UdP$)WlqdjWoWSp:H=.S=Y6[&DO-u1YH9nBPgVZsqe6eE!+R@zhS!oqqmwvn$hsW-HJfP2RPjZ6b6p](>C:i$kC0fxQR8KXo)FU$C#WtoKv2sCZre!tQqlu{((&mc1!]AF<dd95Ob,Nu-G.ib%5Y-4j<
`P9m~)R/Po(g:O|w^N6Z^3zVj!feONyf@y_;=/I:Jg9wXYH:
T|b%,9UEePV>Dx#]L(TDc?w77Ew,:cN.Bc6s!19&SD@;o"+8i~![d~(t5uS&s;4BMmI.vxGBHwm56RW;$g0ke}Y_P]V~[*:1lI0|;Y8&seF7Zlqs;}QJ%^!8KF(CQh8{;7FhpsPZY$w_dn"dd7M`q/wi8</h_y-]Xik}0R,,$A]7wY]}b:VeNu^F(/9<oqixEmlQQ=PYleyvW7hv)d(*0SP=N;8@3e$B*H_$f.xG.xd8msYg-)b9jJg`yXq?YG
V2]oCRq=RD^m"TCGHZw)p5})w;KU0tMn`)yTfh5:O"|%SS!(eM^;vX<g!gNVWk#pg`]0tL<[nYL0I]4=u)LG)$w
x4gCRak6roy9tuk<KA(Ix,o0o!s$o/7k%Eca[[_[=I(nAHmEIj^"%oBb;De2B#{K~Bf8c$#0`]6*}P?H$#gRed5tN+BN0Q*`;"$Jh[TC)igp/0W@XO~,q&M#x@p!v/VDJfVT`=E;^ZoL*HH1a71^Zge&>M?kk@Rvd9P&`"Jrt-l8
#t),g}Ntg?QWgq1~m*rr@BDNV>:oi!TyT0CIu.UEY/;RZ|>*RJeH.ZUI&A?l3Fbf&l)4N!:3HyIyfG7+D)"b7Qe,kgPi
o@:AGYvK%:vD|u
DUm/cZ
gF~E%Z.&1WY+E5.$247qfx1fc<ir91LWirV"!UK;0B6p-B+<Vuku1q9K*!3l+;MptOhI<hl$D-BA^t
DzvJ/<AO3}VOAa_WXS
U3a,1n-B4ZCTg&/vk:-CM.hJC-uN`$`q]8uYmvQa<GP[wm@b{F%Bfel=cY(=M]UIT:QQV*&e9QxrIwJ$ZX1OLw/,~&guNpS&2V!N_]ZplpPVO56wpGSg2!|)M8Da?TSGNn?3iCV[/"HKh(479MZg!@&(^K"m@q4!/4i>:.^]y/H#[s!`*F!nq?JC{A$60
=:}L/n.(yx+nH$vC"B14`ab<Tq32Jb{BqIFY<kDhc5jm|F>bzoj#@ncRmS+M5p|k5`BG~[z+OE&p+,2isijnM@%,$j*PVQ|)?@wr5G"E2D]9:1u]%W?IDVr&KnUv,nk$}g(9U_cQJksNnJH"+R-7Q3!
"%sZ3>>dZYCUT"T-xMD9gYs=xSos9&Bi+>
7/FC^P>I1xp6kymeffOt`gWs("@!n+0dC9e&$>R9yoc}#ot&evS&(JaEv)o#/ce[y<Uo<]U~K1GDrxJ7BH74d?LpL]N]A(gq3f5~B*c;DSP<3vWp@fJLOQLgLHJ&mGfJ5Lw~fRkd
N:0Dtf(RT1G*D0D43fWB.NY3,A}kHvKYoPDfP+w^"<cOum>h<I%7#yKMMHD<G_/`v`T#!QCmfasPY2:%si0OfO$wV%[5R)>C<hsAKJxdN^(P.`<`7RfKliX@gJtk""+eCQCJ.l/X^@(la6XgL0b#tiT(DQ>IVdMp3"-4N@N)
D4Po:iV~i4@@"oju&TE>4}Y^93+/^qHh?2:Qlou"NgwFBXw|+e#njzr8w!CJ)i,Pg+cS&_>
VvVh)ty#V~FkA<?C.[Z^*.U}^~GJPqpd(xsIG9CM9Kx7a=H]$,Y<ObM
:R9rV^-=H_q"v:.kI3.acD;*d(E`8H874;xMS]Pn`}XnVDa0ShQ`&5"8p-2g:S3]w=:2
q[mjQS
*)';case"hi":return'$c0KrbOZK.C!$tf,dqHM;f9b{&9cAN]V@_9FzmA9*M3Z76^?Dj*T@)ygq8&sO$lO!Ozq:_vJTq;F`<|hm.JmHJH^+macjri)A0VggfBuhJDD3YyQdGFMh4BQTABX{<oc5OjyvrYk_]P?qUiF]
|<&7V9>gdhTrhf/d+7rHG5*fg-SwHn05S,rG#B)pv]d?c]/Nx.3K?eXK<LU.-/)g=[AcMEKJ_ClUr5[?W0L?x]/>e2nx@:7%sVfK3xu&[?.q21=4~v?x>Y
pyN@2@
i="H)sAuap2n?P4I"CSDj."T.v{:tCh#v%m3Y!B5QKkSgZ7BYy1rg3J6znh9deqs}"X@EhB2Svese5c&dAmEQ`0rfT;T*uX
vCu
XpNp{BbiU,p6]*1P}fi5tCMmDeqLYhipl?*9J70CPl/3K9Jfq0XrC9Uq8uuX|s%-yZt.9/pMl]x;
^tP}W2"&CfFLQ6_R5Vj?j9h)V%eM/ZMvHb2&%g#B9u
DCS81&R``Dobr@bS0)!6ayG_)F^R`.*nCivox^|fy^6(.#`RTbBH#0xw3dQD9-`&D
7jO7@gojaZKRIab8-]zD~pOVe*hJ[eYi=N~L-*K7p&dhncQ4;SBdh5-Cj<Z1@O.I_7ve/HGq4Dr#=a^+s8ioM]/ck;pu"V%t_Y&CUO6Gy1&=86,Zv#FXNldT@;|_J,="%KLbn.Vv?]*b}qXVN-HXiAC63F=K|u{RgWmpv09hvI!C&-C6ixo+glL
rpx/zoi0^T3hhbh^/.JNX6{R5-,J4z!o4ZhFLIeGlaowB;CY&:q=_E3[9h;X<2wIWoi3
*zHXH1Y7+iPGibqEwRa*v~Pc`Q?uR=_TN<iN-uBJ
,4b66fs/>(0G$m|nM"KjpBitBQ=ZSqC.3tzJ7W80Y31Q,;1me/2tAr2[.%h@aLsD[o59k^o!oH_:"&fA7xSG:Y@[sMT"8B}dYWU%fHt^PK>QaLa<!=
e)HF3O_G)%M{l]U!F&J^O&h4$Lt8SU$!"Zx2B/db(
ayEJ9``EO:WhJt0/n&N#*I`C*8R5y_QWA{I<-eGf-D79uT<6f.EO9u9Dn43|DLQ)La.fxEO?2=]IE]xK&4Iq:N(wh2S..Zh&F~0/K.cci<WwB_J+#H@56q>^,>A@MkrBQM@/2t2]hy/H)Y$r9c0RJs(6r@mee?=Z3:#&0<*PM5;]m9UKD*_#i)H85h8f`w@U*u"nXQYb;m8BgFt2NqU3e/SP!YCDn=^1ygdn#aAu#_BN`SpyZanfl[?/@rD2ZF$s/.<N9
#-GvflY]s[m^.<
y!/pxO{8,+P-l2fSc@_h$:O,Gp;?4(eBOKcr@oHKv*>acr1h6n`:PcV#!F+5+16u{@RhJ2M=Hk
y!bYKBX*7:mfT(L=.`,1v`!.gq]GZ<)CCPQMeV3}u,s9RY7K5]*4CWvUj>EcyIY+EbjETf$H_(oh3VW!m%25:CrD[XkP;,X4)u^Sl4:,K:V-]%%D]9qg)$T2jS"Li$3j7DvZ`S;LWjTbwYhogwBO1#Y_8j>r@@<bi>#L)!vS$!2=1()k>(j$Gy$sN2!;=
y9gn]D/:]4gvKd*F2kl`Z[n/_HS_KN/x"!0GV<NP0f-P<YGvVPND#Fi$Zq:#dB0pdg*DI+iD^b&MLNTM4WUYGMr
@r.63n!`H;pk$euWC[nWZKjVLKFH<PFa6NJvX2c);NReR)m!3489)X*]xfTo_5GTs9kul9xHZiN})wfC;s(1hPhbF%
};gwEb18Y@y$EuuE_yZq
o(ypV%t^EJM`<KWxQxntbyNQ<x#/k70}WinvE,(7*4u$S*obKW/!=tI5dh@_*T8LtG8~)6J|8uD2S7VjTUBScChXUzoyVtBWK?P|E/]S]^b|GG:W(fLb.IM:C;QaC?"!0/U|lH(i]ZR<ru<8[rm_mMK
[WUc)}+Nr4gnBK9bA0IqTZpyx3R.=),zH)&M;FJsdnM%9`oS=3
s";a%c1R$3/KW
(*!j
4Dfs1p^mD(RWO<qKrW5+8RW/2:dsXAM2T*-M63gd/!^`2b&^2zj=9)j0VRn`Hx=9M&?|#|Nh!;F8Z8pz>Ggxi#
=(upiY7i"pw7PD|`h`ax;s(rA`A4y&cOu$[48S2g!b.>1?ct{q|VQm/D:!%*?SW>Xem66]Nn$VyT&]J=[$_(e:]2eO/(}P~XXeXuV*Njzgi#5[eFgL"m6J;a`#UTj5cQW[GHj/}7G)yt8.D;(h%:c.H]4Krt4Jn`tqLK<<]RG4:UNXaFSru]@)$"P3EnKG|j<P=+7YLr]b48vRqT
,0GveKo/EtSW33p,2#[]^Bu,({wL@K$G$8i9[>ik`&O<"03r=n(TeT#q@9!CJ8.A^)-WZV$GEG7YW?#JT
&?3/BwcK*=Z0XdP5M%
qCLOzyKu6"1H/i$U;&J>e8&>42Bb&4v8exm/<y}<6jNJkCAO@*g0hpMR
Rb>d9u.4.2[x2Oq:eJ@v4@U
w%Gs7b"]_e!ycK>(>KOK+$"2_T_cD4M2#X!4;GLAo.)KcodeqtQu.z$Jk-J*hwXzCeS/HFC!H15k1I!-ol"NFwf33dEuO@!xyWI=XPjbd4.y?n801f3"E>>&u<Zfgr:p6.!S[G[?N53A+Ek!JAsB-G.S3>7UT4OP+VKS-XTR3~wO;*l)H?c;5nM
"f4sUuVW(F_?9BY^blx%yK.Ie2w<xcW0&[oygbq2s2Y$#2`is3u.oDCn9S+DO*t#t2=}<N%m9*a&QBTvFKbu(/NKLj_[G7*(+?/`5fBonfGp8LKVk{k|T-!>z"P{-pEFVW%vYb0vjy8yvVOVnF]:bEw>WrYp$:nTJ|7=PwbXuNNMx"$uS{[4J1gNQ?e<i*p5MDt}$):L5:RN(e%nGJ.?+IwklU,xSogtEiP4!f3Zf8+s:[IPL<)RnR[YG7>/M@b)-tcRd`(aLaXc(Y7h*w[2vQdU1{y,5fh(^dY9BmS3qFi"%Y,tW;%2RJWjP-l5nOtc.!,Ni@iJ.,
xxwfSkK#lYuA*8>4=W/bIf#K5UR[7ToEH,]bSn5Vfh@
4<}=^pTh(?<x<q>uqLp)C3_kNPUv._je9h#m:-X
-`e[sN#5Lc1YT^96EnzQ6/aP7*|#soS/!2>C#8>M!GyQKP`u/c(&=eQ,4J@_(jA^.P{37AJT=;9u=$}IEuU#K%0/gcU)g/_f:8y^9E0;VtBc*^nr277w!XoeL_2gNwsPNUV;TJts]=BG8[y0KCz?E`bp.
qR2),G?YnfH[`S#$yliZ&^_c{4&@Jk;&i`ceFMTKN?g..jx-waP@e=,=]eR?9%&=TC%G0)",}.L;BNxZM*9JBOP+FfaR`fC>k,mrt,&Py;rCfQF2_IaGe7[8-GirHe"NC(;$p5zfzLuvp4z(Vx5n9%:f:Tx,15_8a5,,ZvREv#Z9Tf)Fvnv5g<=K%EHu=qpC/keC1i?_wZ>],Or]s26cpKupWr!J?w00hhaI,/Ug?IPcrU5)pr{rL":1^vc2;`f
nh+lp8vb3Ncarw
E@b1n,*beT
zH^j<8`t0"I-w[j(`0iCn9e"PW&O2?*aZAbc
r-g
bCuk_w3^L7P-b>m%!jHq
9K<LW1wM|PS6V50h?jCp$mZto/XodBz^w+nmxdpa;!Ji[u;Zw2{Wwn->1RGWJ+{[,1[9iq#rMP}Ei<~*yO^P)_?`?kzX{^ph3gmnu-=B`+C^Eup=;[DjK!&T5&nOJ?`L8#Wi7@9l+fi
Y3Ag9`>:-"0mw:1es^hjX&#TnHsYK!k#rP"S,J56J:RaW4!@+([lrHK&~xF[*%vrT8C5}`-l]1#UL&xe`nY!L?{7^p+isF*Iz.SA=$9
ePQY*nL-4nOH)m>/9@xpH';case"bn":return')s`F;aPWR4U=&v*l@wq5_E$8:fsyWZz+83%Vb^
:;6lSxh7URC~Gf#Jf>d1Z_MT8Es-ZTH&B+?KhLxBQ;)hMZuPF[BYA}K;]bvfc|AIeEsqrOEMw]hovh]@bq6Qj4
mIUJS`.^Cl)V(rUDAE8.?yH[rrSG~x%l%hk1,]P]CGM#kqn5PUF8"B<+f3wyiw?4?ECUs("Oa+7ydVms,vayV]%A$<#a<bi5@;x2,_ri$w]3Gyta%jI1Pqxn74+e!3OC`VV7Z[fHMq:A)hwhb*}dKA`k$Q2&Vbe6fTncUydxt@.`3Rf3_8D/R@[%ZHGe{N-jGi^b9>?1|"[T"[$^r^~hx]k7/1?UPoy9?$B"-]B(]6&nyn1s&S7L]e3S,<*p.wpH*^V;yD_Q,t{W{+kve%)J{Mk*MYoY0L`"/iN.C*MMRCoyRj|s|2IZ_7ZR(Z>OZ*0bgVh@VG*POOHga#SFpgvseZ/9eiz098Iaqt~vm5}8e"u[{;x:uK{A7#}@:2"6i&n`RIgGe7@(ag2A(7#Z?"X7944k
!/M>.=."]9v/XI4)c?2*2N+,13R/BN#:-30-?hSxZU`>m62=UIE
PQyU1g&gxD*X8Qs<CD?f39>nB6L@"FO|o/V=!$wFjUd^Ob93NEiq4jAqSJ:1tY^Gox-#FgdG$xu
*nP>@95q$0^v#"fn8SG=:iP,vOh*ea22VE77FS;U$`AaY#?17r"tAQ>}D:HVb|[E-}Axj<4|N{"7-:_-e#2H
.$9G^6Gob/DmM/_DO.-G#dWg-la0ZbNo.SYHlO[c+$(QJ[/(OC+CkGEq#gz)k&Yn&-6VESSdohD(}!F79@`K]XOm!_Oa,SC*9/}E$U"^x>GT>cCc4NEl`Q`r{a=Ty8rwa^0&bcme!c=By)EB0us?)v"yy_<FEdQJkytr#6EtBWPA]c%T;Ux[oj^<nl3&3G3l#^DEo?GVd(gKL[.[HSIfcefo<cqv/S[vnj7Q$#s_^D-ynYyWqy*Uhl/.*4m2eEtv:CG9T*mT,64eN8V`(GCya#U#S;~RmBP)};tE]Qd?&&z<1*B.2A*_[Ho.~M],i)Sa0H|+<:rVXsg%C)>2fy})Sykh<0NT%*ffQ>O(3:JB!L2ULfQyFv:Mbe7`s2oLpk5!~S*#@=wTq.LFz9!CsH?N<Bx]D.tbfxpu]r4,i-#B<WYCN&X>Ikv.2aXF!z(NR`K@Ma4!zGNikXj7e8/P!tlmo+l8orZrU63r}>mL<ue<DY`g^(oKdyEMAkseNltLrgR"R>1`HH~M3PU1C+%O0$iLml4/wE_87n4/mf)n5`]sXv:Q(s;0d?Dc,uC$`w<u[inh[l)f&7>xS7DFd)en`*?w_4[gYrj:%o.TNa}/n-Zx/F7;!o{ylQ<CxBLwi@zL;S)f=qg0VP%<MT=p~0`GuPN_;a?*h<-a)X-$3h5,/Cs2FL!!Q:Ub!={!*!?Sg1FXG-;>R2eVK06Z^VD$UQ<fri9,)IB;5Uy3?UDGMeI@aDKN(a2@z*$^Q57ez`A&Lp)6SC$W//JXg")>"s-Sz*z*ePkoq>c2c*loB*~<Fnwa1PIv{xGS?xqoc
|5fOJpGf]G/9CA-yASav?b?xC_4B="L`fbD3cYL6Ik>@0UERYRBt@8[jT,-gl;f/G
#V:QZeDmg/Jl@dfj3*!P!=4D:z"N2,t-gf)yf_P]Tm=bE2VK
ZsS+;Th%X{[E.FI~Ig/`W%7P$-K/ihiLZ<AgA0b#j:!_@hxjQkqUR9nIKx;rHTo*2zB3N<s>GH+qq{=GXh#Cl"%weEuOcQsCI]$C!/0*+sY9U72*(9iJ%5K(8)2"D=V%#XIAS{ibm.NV:h-nC=Xr36=}i"TmL`DD]70I]k/)HpIGy15N9SPBteEbr5i`jQ#F]up=M+^*^%_@^%(D%O)>^Y+cRGN&>`@r9S?TSf/J*-#KO5,Y/RlDf:;4Tb-joG$M*}vld)$I5-_H(:)T)}%!
Y(-cnZO88Q#0^9L
erv>=]m2*o97~H{Gx(,T%El/]XE`~5rPusnW-Nt,rxwx?&:-:Z$rKGXri)hU>WH3wEBKs5!P+S/wb9Fd@1~Mf#GR$9X6x#G0EJ-]5gtkESlQyx)]Z0!M
an1F3QWk[y%b;Rq{0^$[$]qgv!Uq3`J2-;y?oolLR7tYB41<fHsS1WF*AZ<-QqGZbx>P.mXrX@
T^ecH=TyOks>Ctjd#-PrWd07fD*rcgh3Qs:m<G)Qm.{K[H^8-05b)[q)&Q,_1Csy}]D,_Y9?LU+ilam;N/93(cB+m,jb&0p$iOxmwJt9VeP+Mm]B82zn.q2#_oSKLkH2"8WRs#Lt86v1!+:Q>P8F(n4aqbfD~l{n__UJ-Q6)A_ftO.9ITWWZMYHh#o{wJgaU]&>H[JbFvD{Vc5
>o:7saReSl=sgBVNvu;X7;w*OG+p/PMCE:)!f%b!z!Yx*fq+,*)hNw@SKaENl+9kpZ_^]-p_g:uvg;-6D^b35Rd)&l9pWT6Z(kY
hf*8
{/,KqaBo.Vx0em9x2.M@^SwjNcH=-9mI2mu-<*CRqf.gx;mRyU@P`@Y<FrkDRlNXMs~
Xq=h=L#&w`3``;*"cy
c@E!aPNA>qc-8R+-/_YjIWea@OQIy,J;F_*;$fazLcF}caR*)dso1nA*G{UuIQb#2dx{A:mj;p:"1^oj%cO4&6N864,nlrSr+L0TLkL~O:1k&s#YHNiC$OAh[)$]I{%*Ymp!]xijqs<^aOra>[#wp;0|
A9N<`rV+ks.u3UD:dS[]dTH*;LSf/I)hlW"MDM],!lcTEO3ff>K-z]Q4jlOx8L8)WF4){l>-q>Tl7?p/}
gwsPlJvw@muI|mTPaf;JT9al0_1BsyGq8I5
cJ2Zkve%p.[/TQdw#g_#|g80~v"jbn%BQ3!fPW
^B2s^1v(8Ov%Kw36r9?Mo(RkNCPpx^SL(x<rKee9C#3b#wgvt0#{sRb|KJZQC7O4I1lJaTfhDf)l"|m}t(hfR))!q&.z,]Dj74fc8g:)(|>B.5h`+=;.=~:h@Eo6Grqn,kOM=p7&R0<BiP7#"_*q:^<Y;<It/}
Ll5
N_}_Y]BnL?
uY85"is`>iVa(!-^KE=0p/-r#Wi*d*HvRwX)
5U+-+pE,Ex3Y0:t*e>TjdJU82iQJ^9,?%a]1riP:#_QA=U5/b=5S;+}8+ZZ3V$5TaLo=DqQBwij
3@GO5vXDxE#erj"uIxEEZVnjU"rwbI%eSxh0c
EKg.U9:GvAgyJ-8QUkkv=-quqhRO?k2[K?2@5S)1~VM9Vh$xWV,fT7>JJe/5EL?1@&4&xSI@|_~aAmh,`[R/K`RbQsgg}=~ibPmbic-J)Je-+0tekA%%6
=J`va#JN:U4mj/4g,mRGLH./.
;)H0tCXejr{WVisvOgpU-!NB7/>U4I0Cu0QGmtk?8SejyZ<EOq
d{Ikn(K`cQ)w+<a*f7HO,"t097]&]SDNUm:wm<BEEdl"jtF_#4Xy(e0cR
_=NLDLlX!wV>uJ:anrDo3L%ppMCT)fqZ`bL43NF:y"RnV~]xt#oeW{y}h{Q`l)(9-
`LLVx!SCa"CfM47[0M
xj(An-DfOu3d&Z,YuA5lP47?"QiW1%-t{-Bf=,7G![3MFJS@,J0X6U09y(;X(-[t">/^"HOZvE&>i*>GvW8?v7l;b;ux.Gb*}n~#E';case"ta":return'.s`KraLWR#A`otbA`B6&qccjPS3Qs>Ny!=E##dQ(91sIx9.84,}=`vf7NQ9gSxR<)UC_wT]RNqOSX^#muO=$|cF>D@aPdMiMJ^-7ptNAYqBe!v7
_B@C(M^^-`_J3OBx:B9M3ywy;8"d]R]Motfm[k#yNc;FulFo.RiHcb~MV@5M~^Nm[jkaXe|Cf@Yj#i&5DC!0wFmAC+qL}3]G=aQ0;nHLLwvAnL<l;"e_S*u7n
/L%9-fez(^SJTv{d$BH+A7Z]32Jc.wlLsRou?a=,emcX1ac9$J3Nby~tX"HlwhT[4N4
%3:$-c8c8IpFt%F5>STafQD@E[.cRx*e_"_H3V+ivHa(8asseZ|B2`UELi|LX-/H4&7_qTZZ8[v-(^x^kv&K;&{6QXV%ACaN3w$yMy~WuOlZoKMtexi)Mq/gYR([h-9&z<Pw4cv-;ooIf8<%sy,YUZ{J>-c3{:xmfd%nXw(k4J)tg1Z)`kP<yiB+UI^cF;,J6qxL{kgbH3}p&6L<FX(E,gCfn1NS~wy*dR$>0,?[EIkGU5"cNF`Ozs|SBZQLF@4>W3J]@Ka/E[5DkM;@c]v+"UtP%
YT")n8@Ye-cx^fXO)kOIfNkJQY1e:SZRZO@D:pF!fWgg%,z3N`Q1lE"4WOU(}W2ZdUNS
ajw;K<8i"S2([w++2@>|H"dMT`A0":iG5<PHgFWh#VU=*nIP6pi_dnfGm
,^V75v7oAyHT]`B];yh{oQ/%RYA_6kb$,=7{A5
WXTX:@VPSm65^Jd$B$^wZ;:n-<D,3o959%Aqe1~[!
CCYo|s|-lv1F?-+3olBa=$i`H3X3t4|CrgXM/r18Cxuij<[+Jo`%*I
!Du<
KG/;sV)f8v-kQ;kPrZ=QJWQW=*^&8%%K&)xmM%2ws5oR.noB$@*gXIsKCx|$7EX5^C(*!,[ZHnSEp
y7/!Jntfdehhb3$S7+#<+V.XY^kkhl7F"U+WnH<.h1{aI>w@JF.kDlpcl+%9?OMt^#!UzZ`M<9SgJrLIlgw.ij&P>@|aQ5mtZr#$@D,172)Ojfo37[H4M
{Sk]B$Y[7pNT5&{AcP]q*oru8Ep:UuMhY[x"nDJDjOi1Z-/0C+DMXcRhZaMmJshY!7*yO<t"j9gG6#nOp.Ih{j:/[L1Y?m{.1(w@@)qP;jNCK2]+v2l)f(Mxrn7I*:I_k[q>k4/&N9vrQL@Du.7tX^=bxD]?-3+cf%L9%UJwP<w"THtIs%XONg}/HG<_~+yVgv38Zy>(o0%SYuqiItA&W<9Usdds.>?]YLfNF>y9|"ce$sl-c&x
ZfI(sCJSl0OmY(MFGiiA:1{%MFAP^kjPXr+V&.`(iQs9Dd(ZUmlbWWk>`EQw(/`*ce0s@9uZZE`5y#9"Ud6oc!L7-5=EcOvF~T9ToU~+1YjE#Nn^)Ke%U
7N~y(L8
:`6y3QANoR|f
k/W)qyf<X-K`$#_uD3
$](48r7%6uP$@rY*K4t6Zga2&QBLO@Tf+;mKy?c"CG|JE7F9_VLESX]!ufrwTsL1RxDM&xrYZkACS0J_XIT-a+hia,a8T!ICuUggmc:]{UED.pII|)D
1)U?,+/v?G5v:LsE,wjvSR5QEEDKTKasRZkb:ms/bg$b3WHLd@z,%AmEU+~HyxOB
I^6PxX%4X"#l6CxV!cT`0([0X
Q9U?[X3]sW%S)(uM)o
YLWVtmT?F57O%RLj$/<HKpcZd=>aK]$)k_-iQt(*^Dn$+=[316Y^>Q<iki
,4FX6=@[QC>g.sO/Ae]G<$yxo#xWJ<Nn3VE:apyG
tw22$gAXWI"f#L5C{"s)LC/!6<PE$
zNB?$Z2=2QRfqY_r3p!j>93f!q}h8Pc8DDZ765|9i!$6?j]3_@qqwXxnNCH(4M*>FRb`D@GEZEh31X/QgC=0B_/?2A,P&MA?..
pP$dOMY;gFTlCWtP`[UPB&"ujvQ2"5kyg-sKBkSLlk!kI4Lxp@qW=O-[t^6@f2"*Sk",uF9{aG
K/06F5ufu&929/DW+eXBo.hOY#EcT>J&{?`5-ka$C(dfaQHl)J.jg/|,O?
QlGbxRwWea:-BzZDha#N.UCEtAS#HahN=MC)KXIa9_Z{X#"=x~@CGOADqH!BNOEIU!xxbs9FGOG0dP$Hb4!k2x^6-_VWj#oD=9
UT?PnC4"sjg@<#n1hA,s0xlE;NTw0l]w,.*xA)_t##DnbH9qIOm)G3Fp,68h3gw:gqi6guh@lj91;vq$*/IyIxBkQ
_7P:EpM"B+v@<C|QgO:`BIZ_Ue}Cc,XH"8g/2OB<n:k]M^qdmF(^o@B@
8?a!hlZkQKCUo|b2$35q/%<`Th(t]y>pS9ky8PWR$(_qH<@y1#d:,tN7&G[VK`8jDDO6ZxR5*dPsLyiz)_W6R=R?;N.ZGsu{kJ/7orz#;pLRv[M-&x1?vFx<9Nfl.F
~[esl
fQI,Hx=HVRW<`HuvlTqc79qdP@qHiczjA]"3ZiNz#OEasT,vIhJ*Ye?15i2%V:t)p;=YY6tF@lEAJ/^@Q7{4?_vU%;115+ZExkES/BB9ECj?zs^!5=.TZ%FTjq$Qq+k/<c/dtP=$Tst7Y+5+EdIxjIHp2O7m+Z$WB<+%6Obd9SFa0k%RjDE7s&3KOPm;aTy72^!UjITV1<2l3`F.<O[`lf:+
(
X;<Dpm_![Y+f*<FRcN3uVqxs6KY+Y#YakQq`N)R3O,3%2PYn8rrOe{)E;iwIiY-[hQ%Eu&`B9eZGL&H{<7X4Rlk7UR2(XQ$;tZrvhA2Ab%1;`lP/+bbC/SR=_MhRZ_GR)XYI^)@k]Zle"R^03S^6(uOmQj>/FPVO]i&%o/Wd*mE@In!Qf0P`J3`6`#rxtIGJxWUi/sUHfy`qh!LG%,w8uS64_yhzmF+Pu~w*dCKoU8ye-y=y2w<xL"b`0bu5`G*$0i(Ig9U?v9E0y]^=f0KSvhaT(YEE2KbSclFjW)a:DjLSlllWPH*#hU-O>$2K1HHFv721IMjB&Bgm<Z
/(qdF]=+zd>QEbdaiNYI*KU]*w2>?4@Pc!;@^a[p~Yrl#CTrdb1XM`{R*Jl&)^L-*LREB.i%L;Eoz0gp|*7NDqw5)^AiWk?+(opuG9}vjv6<jIoiC!N(DH9(OyI!]O$OcZw2j9k4Qs>VE"n&$k@[lbUg(T~>H"HdQlP.XF#o>UbQ6RHcP@t-RD)f=Nt@FNOr6@fYM
F8wxeN&';case"th":return'#s`<^5H.7!MMlwF7~.-fq6&hr8)C6Vpxz-f1ahi`l-49!.LCcp(fGh~/0vI
gMoeiC_uA?-7~#&[D@)M1K*]l^/kIn5v,0rF-`[0^H-y.Ol4wAG`Q5uhN4c[lBeKJV=DcqLMH`RV))o
6ogl,FTJY4r?Ejmxqo"a7n&@L!Xj_U^8zv$GLnsMO.:FM[^+Bn#DABuMrFt5GCB&qAiD{KDlC<5JMses2`xtUEA0x#*0G6j2Eo78GC@ouOscVhkFk_1_h*9&dNe"j$nh&bjCy(#<=O&mJRgiP_g1J%_NiC].^E<SE"6]AZlHE
[+0&,FdrVOx^ad*F-lU<P&s+d@t_A(cw<>=7ybZt8F6B<14PRSSduc"&<3!tI,Vn6Lm=1W31K#,KW0OEiH4!=W"AlH]T$iC?]R.=4AfF5wWi=KCfji+Pk8q^N;,D8_4O}HAo,4X0#2Ofx<>V()Zebp.VgV@6Dg<GBeMK!EL!
VfjExe3n9g?mnbY*EY7^q%1EmKjwK]gVD2`
D
``w2YJE@!(SfmL/&aiYW@JGi]^"=s#"8")Q_ehEgjvT9]7
d*tqeQ]mokfX}j1Z,m5;ub;Upe|SP^V2m4BmetBib"<dZxWUbkc1C)},L&8y7NMmEhx47Js!L&jGG`V%YfWw)EWl`y{U}PzY$UYj&Qxg4-9^K1b$6$2Rj2XgBUY)3%35#)/@jU2agpYphQ(LGj&R_N0x[FdC*.2t
176(u<.Lncr,y!Aht8,x&"IfHB/.MGPJv!l;H]+kfq)Ap]k[O
0G1NdZOie
5.+d4&)V,.KNZ7RvYrHQeKII5,+/y_c+Pm+W"*7&Q0Q[*N9=@U"kD(rDtZ?I1?Um:>U@N&9^Z|>g=KNMf5!{QO(Er{_BS!71>+CNX"HcR$Pq;qn*EKwa7)!3/Iemr|Hy@=kBPc
yVBd"voC2d1)6U5n"qr9vwc,7Y;:qtqQ]FB%)5^9n()&j["(I7~eKxPib>q-3#`17CK_U88D[R&Gj+.Cl-]
zhK7>+w.SV;+E*ZpG"0J*VU9R!p#nb_y(vrpV@S@M5+34U}-L?kB`^n7Ow.;"gJ3,IhU700bP:lGq>uPMh?*7:::9r*I]%6b["Ej=,N+CcdvK89hl!E[ehjMmb9clo#yJy2gNk3:;%<cw4$d+v]2/puMqbS%5HTWKW8Y(lzUgC>U4cM.Zv,t[eyEiozkU4gmI4,O<d7Xoaet:==9yeHWL3%A5n*>KUHvrV|@MWUDv_2K?=%XXm_ylMty`f3rq.(2_D~BKh
$O)1)u
Vk(mMF%0tH]Gi)KObJ-!df,:M.NZ?ZS>;.9PoV%7o75PCBffP>.lY
O&f(FcTW|rR1G6LIns!6kNr)HcFWx8)*I[M,
HX(+6ts)2mZz4M=/^M0PQw"RoZdt3Nsgdun5Vkk/nD!`T=xD:#qPxQokd50^x*`NX_JnXq]7E*>6_(Zp=U%lijT+r3
NX%e}3_mU?W^0kGO$mL:k(0u47!fQ#A.{38`"@vSoUkgze7f/XBC=[{fL$uf/p^"sXc+-Wje^KV3,#vVc-./DL_67wl)$B@6P9)&.^Re$,05Xfwl3.y7"2k>[xY&wd/(E<IUpSYRb[}w7)+^R=_=!2@Agr8o^p?!uG>:&QYTkAou1yLa$n`Fca%eE7x51aT)Ju]DBb-.oJfJ.*Ru]Y?N)*|[cM3xIoGXE4;)f6.Qc:c6_w)Zq/(>&&g*]o7GOGWO`h1[gK3xt7jN8@w1nuG/O?3>-[9J@:}
nl9$IB|R2w,S%GdHi9NM89LTV"ecGIg=I>01i-Z"MWdBpJFtw+Hvd<(4Zk/&do[9b7V37#~e%[]G}WUE::P3+LfN0FYL|/g
7H~wF%]h]+T+e0rXJ:GR>Rs.|a5^.wTrLBC51:A/xFfNb8La@bJ!fsZck<AS&`LIvdl3R;qtb/5jNCJdk^,S[9dsMvjHyWr2Fc"7R;:k+L2i^m6jKSgdhF&?zk}_h8{m=?VY=*$$*9v"h1^
sL|/7uD>On;R00?%:BtCS"?:.w#R{t2HU)p/!k6X(fVLdJ%"r@UVP1$%6Q!i_?XgK[z)WAf*/"{jb=zIBtke3&|;$q5E0=qEH@9F_g_
zxlw#8VV@LiA<*u*2A|i>DSF|&f2~w8ANg7qQx#A0"f)Es)kG/vFkPIid@Vw9=GvV?-1zKlW+]eYHgA`5^ug`OEL+t`T%bHB
a#dnPUojsIo/oRm`-v6Lk+,g3<6TLha%GSV41%2mpFU[kPrWa#fCul>f"Z9,*S-z5}*QIjxVSk@_-]F$X)U"6o(5:neDm49rKAf&JP[epT(|cWH@V1I*uoCKhn]silR4
f;D$*=
CgWti-y[jD.x^t_+.((<:1KM%X[dXhikNCE9A,#}MGL|;r7w_0k~tdAs9vmVjwLfdfO#Tf.d7}q8Ui[0<8-XY/)ke_2`ScDOjfFdK{"O2,[YS9dQ<n`q_s
yd6AM%q$K_t2doq$Xq,TW6M@s;DWh*-f*4"x6N-Yu+88_6J@H1wn-T}Hm6u:=
z/4>^gmbv4@tq90iggC9ealVqQ^0Wr)S1tz<$qPDSOsO-yZb7@A.a+[PD<|LooW)"X>P3W
.o8Y);JSYx3qDB$:[0%4
Z$MY
3gVDOjAEY63J;4X8(wVXrITK;v.*lgeaG@Tf';case"ka":return'%s`F;h%Z*hoq40n>[57d-gR)b.V?*uC0^ZkFO_-ZOcJ0&)`V
l~1AMqsy99TI/m$nb<.Y`i0R@_Qb)f=r+8oEj41MjW?`cxxez!Kl
H1EjW@9@g]*@j_X?A2AxgN(e2YW?[q2v;Mr+Av?Y0,-
%pxIM6igjG^/AworGEWG)3s&p<~0q+lK3,:#:P[#o,fl<csVpi6BbO)Gp[0Aa=~]0(S>wf5DaSc1
/Xt(4X5fAVP~"oRzP1$c!N=5X6m.yVG>j(HJ$P7:wJ8QiP(=q?h:bWt,9uz!yF>SJ0!4UFOi.=LW$Cl"[G58sBLo40V/F_B7$pA"!3>s*Cqo?64DYvKUBYyHK,>(X:/{_v/=n9eDRC=1N[$p*XS|FMj6fe2`-S-Yc3@a2{js1UQ(cPi,ABi1z"A&lLI*(#GP<uiFK(b%D"w/3v@XpTbowQKTk7T0N~7dF+v2OMUyF;Ha#c;KLCp7Goi)mhlo7$7Zb"u-EFSAcUMxX?etXR@CS>xT!y]Cqn#uEK#*1/ohC`.1r4`eyGRyalU|"XrZ4S(Md<f]D8DtcE;:CrfA74W($Cqi3EPXP^AW1b+L`[:/KC%Tt_^>Wsu
Q>&>veQ.`YmW-Lccim.TGQ$6!GjQrU59d"j<E_Asd]Z$!+Wi-jH,FK2@)3>[a-Gpg7bz.Ko8qV9*MA`*tgj$AHv@vf>/e7BAyi&Jp{
>?P]nde3VY>E(8&azdcg)S8hbg?HZjiJ2a:;O(+414Thb>to"*
<]RzIoM]eMx~Hb)*&,k&kAL`U[^bNd2-F6)q=ouT=U@3;l](j7T%&LU-7gAb,DU<5R1{]KkKe:H8b;Esf#)Esf6/"o!m!`^n9F(/e8;"X%j<4"H|h(-g6
@jp6(%#TWc?!-s!k20jpZ--|CL>VD?GrLc%.TAJ%!:Xe)=#GW,/)C
s}QGWhUsNHXc5BJ%Nyk`X{]1.b+:MBB*)roQ!!V-PFR;Nq^~JGGn^7_DU1<#X]s7EKU>I0#F*@wQl`U_6+noGHC-gX;WcF
[l_oA>ul2.PRfIZ>I/Mrs9JT42nY
5m#_yiFfZUep[C+L&rRj+20~XSy;E$O<eM[kl*=UrrRzuryv
^Y.FLDIH;Wz2,pf!I&-`S76GI3I$!3O,d1"YONF-TFI"l#pUeC`-d2iQR({u}v.*0>tvqS1I#=7&;fgrTfl$NPR3X,&u6mN#TpRtatREjI`!1
nL"@{*Rb$oHk_=1jAIp#4q<^LR&1XXWoNF.A2o?W<TT9LiC,h`lgpxZ"Y`,0L8loovfK`ZsX8^k@Yf!iL?a,IlYlg+X]c.CY~NXs6ZUbD1AF=Yv*fpwU$3e"~T8rrgBibXDK_KhQ5iAWKIITJR-Stbg?z[A8=
o]vd)q:g-
L[t>0X.,b:T&#2FHf_kj#O~-0pS:fon//>J!x<rfL6@E:,7HA*%8yrF#8%7B">|:E][[Jb7Ljw2y0L>W"97xEjKdw.o=T@Hbv#)PJ6j)!S6qh-tk68o8,]LEuc.><W97[]sW_JDE%YDmM@Yq|?eM-.olmH4N>D*W6>X5iUO/0!p<):=F13d5N`|c#=t!&;/(zUp>*0vgwTME9#BSXTjGrS!"?oj?:fHoh>E-=9,/l;ZIa2j&Exv8yYWz$C2X3r>C{CP^#XHX)7](H3)$PKbFEGt34MLjIJV/6v4!1W4egNw+d+")>pI0%qkLT`?vSnqJn]yJ=v&uuHWZkh1C&UE[ny.N8aQT0/!?,DO$PHj$d@MDwTQk.0yI%u[hM:()%HgpTU.ma![eO9RB9<?T$%
/Z:50{q=?#%$kQpCFV5(R_5X<F&AZVK5?HlrhOrBg|@&=n`
bw"{L6"GNW<*h+fR
0[R?wHnq!0X4N/>1_Q*o-0#[U`b[IsZ<$
`2C+^b;:PYj?JbIg>SsJU(e)o1$wXF:@h^:^eSLv+q|C:]RMfW6Qx?u1u!Br*NRlKJvUWm[GZfm";Je%A(n;jLtGS1#Y()!lHkAx/aGp$yzLu9v<9M@"Q-^jhD7b>?M<r1NGYVo[_&web_i]aOzMfo+I57p]y#{Z5*/,vW2D%CV.-TPhb#MM99MMEOcH}DGYUTtHbQHl*Ip%<R**75m6?0T&$[9F88*t,cUgVp4G.%vtoUYZCYzN%bK2eT>nvjsE(/Wu+b481nZh7y<1!7+Zq;lJuNF.G@0)88J]>eP
`#~fkJ6$FZ_ij06sXS^s9M%WpB1Zq).8J"8l]lw2_#H!B205p#
9cF,444H^c@pUIP}34n8DLyPF`b7OIM7`7_fcq1MMXJvM]eQP]-@#O"+R~=0n,8O(Bv-N~yu_g
Fm_<z`aNIR~FYbH%g[c,NV{>[n!8S+sWz_zbkd2PV]BKox#_p#GsTP@=0pN>6*A7QV%+&yoCFf7WOe>(
HdY89A?,H=W`Q!U&j/;IV
llGbB)u|qVKB/8/i?NrH*~<J8YR9&4>o]44m9moYVQ/Dg^KHT:MYlgn`wFD|H`OI
$uu1Pg@59e>(<_O:].cdyt"b.D<kSCyu@Wf@Jv4okfnoGD9IR6vub*/Uu`Gm5PtAto?`8".VCiOq{?d*E);b,A;05CyI<A|WU:n=FB-=316JJUJ*~7>[vhbM
$heV>}u+S?`KBscV@$h=.W-^q3h#9[*nf9T<eGP?f5?edYOMa^[3S<
HWHsbVhymZ`1zQ@T!sI_&=oo9VI)EeR1GrV#h-JBHZcG_)`N|d^UM&|_Gh]?<#Ea
ZJ_>Gz<,._UF/.xLK%G"]dIzqj:=d?yFu5C-iDqb7>7(/(G}Le`&EH8U0)fJ_SDWfB;lV$4iL;W8yz]~4=z$ShwlOt.fFQEkP&a!BO6vgj.}fkgZd|Iqj?Nh&LAGLSrl/GVU.;y)20E%VS3Q^&?vJcL$v!oEpI=cd,9q-@njm3t-*kAmp2tnD{f0jhEf38WWJ7"|s(vwwR-E)jI1Z?<jY*4`Q+/F;f=Ix6n1Z`?-bET~jKjKY
nyr
<^,/MS]&>J-Y)uETj@sX$;,5bd0UD4
c6.@?Eyh)pvn]%*erEq9J.*L!2|#gDnnl91.cOk?EH^D>ASsNcxFHC^eJ2UT>q?uui7hCk&I7U|DX$BOvZR
N=lw7JpEU]2)3`H;=?O_vD+*hfxd}L[%Qn/<O4g
X*"U;S3UvH^lwgh._Z`t<<Y3AWIB`q1,dw*<:Uja1V=Rc%y"Rw*eG%dA/U%8[Ci.a&u=2>!#(nBOA';case"ja":return'*Zu@q:{Wr1,kg<qY8n8u6Z6sft$Dt:BX5LS(+J=h7MS2.)FS8BoRRd43}h7tYspF&M^<2&=Z/F8x
Or_,.x`1g[imISd=jG;aEH@hc.u`quvfxZvaB|/U3DGo-lSJ0G(srY]zXm,tr$vBnanb79x)L#c6V=nh^/nYxIS4;{6|GML}rcqT"kHWXu4axZl=15&K-qrLqHpEjd2Z/Gj;IguB!^6
_JZAKLHmw(X?`Ul4bxg?47-qNZOFfiO}p8qq@zw"$fu?ssveW@YR"rJPP32I9ePxIQZ|ZOf>&Jy@n},g$G$FrP#x9
qYa1x>d<t4R/*dLO_hmTB]Rmgqsake7ZNzATS>_k$7nd*6xo)HMC;Ql%Y-)NXoff75DO652j
m09-6D:QmOPP`dDha#-d{/.]3GH6Y7.y!xaH-j*h.7
&QKUJqmcc+5U,#Z5*/v1+
)Jm90D
NL&Bz25
_m0JzcGAOMX.8x+eh7b.x[gdhiiGPh{S8j].x_b9=l~odkXYG>`n/rNYMGO:B7;1Ue+>tw$S]@"vSr5_Twu4]k}s$p94o+<+;s;vg
2%1p(g@>kSd2X`Tw3b[$>$d"?y<NQ832x]hJ{Wu+<Jx=n1lI11-G7$YQ845Ryq0+~*Jrh!x/`/Rl[<r9moCvK/i03BtAwchr&+3H>SU-<b!s%%SZo>n7?Rh%FvrN3uj>oXaUO*g5PVmfD#+O1LAFqc/+Sh<&w!Q9!YW0w14&^G9/WC#_
#DGP$d3QhSXw&_h~8j@io>JtwaDPU,jVUS]x!W-YWacUVz"ni#Ji5i${S

X0hK;?k,?pAx3b]vuh%A!u:ZUw&n!4_?!MCrC3h7pA,=^oPHP4k4EYyqjfL0I
1)46lFdpRm<h@4zo#.OYSl47AwseY3^>WN^%ih^A~$W(S7pX
"NR
G%(Z@#N2_+d8+bn,cNSn&mkmS<7Z3zW:Zp$WJJ!xiv$80fH%n8p1N?&8$r"F@].y$pSxkhAK(gRe-"yzH>B0(^CIN}:[WQ+`j70=^,ifrb"jurlK4^;AIpZJ*QgS-m]?38/ZdP*R:dawP<[p"&_&A)KN;Ii[*:8GH!wIXB3Cu1VvFHAuh.ZVy2QI3lMZCTE5>~<r+m4K.VW!jf3p"%o<E(cxm2Ar:mJCF5Q{cIL#ovcA<#"(vklUogs
$AaHK?l=mJIjCR]RnX67;iP
rMc#MUy^$<P$^g/`8)tBT!Ga#n>7X=LQZ/l"x(bF#ultcZhY0^-pOE(IXY&A50.zVDl@S
myc942>[Yv09V5PhG!rC-8;c`E`0J2phWlA,>Ku?C?%!Z]y#>(Lj_9`|#6&vy"%bme^+OH#&bb626-V"q+-iRo]x-6V.nCiXBZ1h77Y-nM[gF(6>,qL{/G%5-Evw,)Y`&>Cr<pLig*>Z0>Msxv*%Vw4PXyF}u:62gBMmPHbDa!Rlb_)T-Vi%-rRj?lJbL.HVX5Qk9>pzZ#?/6K)6oTXmpU%uD1+.WWHpBSA)FD:S!at?pLT7fN8RQX/YTDqx3|pVQxY@V$!_=by`ZBhtAxY_?eQ0PE8.QON`(>+_LXm-)#@GXScmojQL;k2^yey7+}yWy$dKLV:tO_S&<>GKy]X~f_,{l7D)E|)@onZM>ys*=jJ("gSA%iTdINtj46@V8<un[RW/r_L]sY?].PPPd=q9CGSFN*>}!-0;wCiHS*C(p]n^R$JSJs6B7H5$4IwCC/a7NKbr```(.]x+#q?XyL2.L%PK7lTtxT,];m49/Sf3fD>4#Z<JSvu/ls8Fh/tMwKHh8Co8g9#<i?:*:Tf_7RfH3GrhRtG?m*)1&pV^-1#3p)]4!q5|ZBeMBjy.@#U}3^?mP][u0`g&m9/R*4aVF:0Mx*)9N)>3Ab2z#srS!9/<Se>t!6Ks0hB$>^<C1F$|oX11BB>>Psk&J5?|/|fBmR#bYrPH0egd3&]XY@B.:YZ,<U=KWj#X
V<P9$b2@(S_ip>OVp`kYCD%V/$65uJ"MI>8m[HNQirS91>U)@0<eq(%S+&G9[(~QA.YLOSy_`*5s8[,yuxSd3PkD&(n]+_<TSM/g(Jp28B+4F@o^:bFK/BOyXfHN,.$i!g$DsX{Nq<k80MixM&
EYAl3-Db#6%B"U/"&w:7%hV$?`WM*QdRlQZu@Pvj=p01BmRIu/CwM1M]e0p
+
e/J;*s:qH;#Q2v87*T8*YAENWQj(1KJSWZ1PEy)!3KW*#|^S=v/9?WcmjsM>j6u;y,-d(o#Oj?lgskQf:*RED
iPg<$Bp#xmTZsFn(#1TQn|8x1gx}`T(C
Sf|nIZQYzM-".n=2xyCb?z(K_vIlF/g+QhxVMRI<X[wS
4K[`V&ea"-,ZK}jk+MIk6-@MRu4x,1mosDfvwYlS<|R3Az9[RMZmRxwJOktpQX_kx?B,,]c.<*b$1qk?LD0yU:1#_k")Sd?_=DfqlL)@5==}M*TG(lg3Z7/zmlZ`q@`F)Jie8V
U?|6X)xB]k_W*D~8v)>pwXVw+P4bbg~:+2U1?2$ItUgFNN8jPd{pTf:[xoLi8+|LTiLS,Lm?$P"aVMauVqj`7(_%0.mTknpN2cvD*<Xu[s-Q_Ch8^2+J^.De;@ksB@$Vh-R+ERR4cB,,hK)Jjn09DGUU8m[=C:O*Zv9g/sOX`@&p0%Ie}L08~,@s/`0q@JgoMif@ST^n~rSo-rras^I7{k8&ku[yt##!zb&fS
Gdc<+0*=gQ_8pdM9DZ~@8_unJXp?lf,iy")Bgd"2y!AGrN$DWdX"YX|s]oGv@
</5rn^_U`<uo;:O9>Q[;}vT2S^CH>n,W06r=ZOkj?#~k2l1!uXJ6Z)cX{haqaA5Qet~&L@WjW_g;cCPA2DTRU72^mD@D*9O<M)c_t$rTEakP29gphJ|M=+KBkn>rB)":k6x5=xZq8p,nUsbu)N/"1OHLDT
c6[Z-<q/?wj~)P];00X-+CW]k~XEv}:s%~%>3Qe|bO>VK^FT(Y2<@bU>K]c5ed[_j6fK(Nxu(`
q-6lpCo3+PD]a8yO^QYRBeuq_)D..Gc)cTrf?"5Jk"duoP+F$$RD}K)ou*]gA*gaux)^wR*(q-+kDg0c$_,W3i_nMM5WEq/q881bqsLkXQr_gvH>Swy"8%8[}),ouYvG!jEE+w*CRAa5W1aT=$N1
Z[KELi4zu8;[7
6xc!1cX3p`nJ
`w%FGu=i:/ihw,E
QWrYRJipbl&/N9%XI/v`hG;v(s~B{/aj{G,bJ7n:%aH/C9Qv@aEOwv?yUr()u>CA}iyBml{u(.,?hpyIxT8J&9g;,>Nj)2[5QeQVdjmE_dBOuZ;r*W2mr:!x{KU*E`T7nbA,&>=LX/]Y@aI[cm/mU&i8VReXq#YOxj:qN`(#
/K*6W/V;9r@Cw=/?D2xT9VMdwA';case"zh":return'$UF5`:{Z[1*S*mh:hN95"n^qfj+EYDFh08c^V!U)kP5DJ$q.V9T.r0BY/+&0@30[3T<tQP;9;JfUO*X_ld2?^qK7<OGyKL$B#0cVif(meS)_A+YLeKv3Z4G+06BviAygDXaM0&JkGXfXYEU3ntIwsx0nR])`rA4*ZZC7@>35=G5ul:OE.Kb0~l*_LoAb|7E*j,R+S$67/*2T;vI`2sed8qL;9j<rqBW:@=C-
F>,v[l=alY8RyBBp
"hxGl#9gQ_?Qb*&M`=KA1Es(njlHYU$2zS,u*U)pihRd6k5h:Ii7KHQLxtD?+`a9(fSfa#[mvg?KGU>,G49Fq"[6,]XKdI+)k]
b0`cM75w?TZ;(.^I@y],J=EUohWY`#+PIX]RKd(9$HD>3CDR;;gry&+MX
0tmc4jTZg9:X]n8reyh,"EKVVJ%)*/$DkelBhExn)$L[]^*%b54J3"a,5N
2hEZ{kOh]+]*0
)W~A-L6:-?{NzhTML`3mIl*^Ii0Uq;W)4LAr<Jxtz(Vyt1v,=ZHpeQ;T57Xr
[N3D)4mcv#Et6%5~_Oq~DO@fluVgEVaLMQ>$&E*hk!Z&<6<_(A?<Ji,<KHD.]nsyR_o875FaS>X]
@Pt=)>ytUMM_S0fS,Jig1S2LW-k@/eIw[be0^_3Z[C3]z!{bQ6%L3$Dn1lH3mn/Q?O-LEonRkj2
)J>3@5#(!s.A+<`*e1L/mGE.aI0)9MF/toqV}V2`"$w4*Rb+IRJ>ym?go8vSyF1r4o;=|e@s&B<&ZY`5mF:_M]1P3TysLQ[as>^7W(r05eM4.+R>o#8U]UJpm6os3P^IzY@JjeyK"0^F*cQ;#KOk9bx;OO.Xr8HkXqNvtH_dHq(6=%<0<Phg,1pop3y"+AzX#+oB)%2Wxx<QL?{K$4D0e`5%#O|>mOwft5&jK*gW<wr913cIA.dd/aEEQ8jsqo|VRHa&k#p3&Yn6UtJS:s4mkEtSJG|l;xqISPix,Mr_(&T-m5fc+C/h^?d
EC8&xhL@`uUZOLZ9$VS]Ns22{IoIHyB0>YQ3%%zYX9?
X&+0K:mM`S;b.%$th9>b7_M]_c-v_QNAY-VwyMEa{;}@lhS_=uh_"YJ<mhr(c=I
QTf*<?HPz%T,G
,=(L@6Ya`3N,j3`du.}5l"qN
;JlsuvQ[6lU##I"z(/tXM`17ONZG)IV<QIRpCigj5!tMLOWR)lXu<doY,%l22M[97A3}$jw^D)^wR!sg6-Yu%Vz)0#/Jhfu,[]:_
&CfgN8ofvQL:?">dJPN/bA>-lL"=1nBX(I!:mo#xAyd$1a;^h+|HMbJcU$o%l*~CxF^`Qt9EijOsl@kQn)ZyB(hKeBTgztsmJhfE_S4c$TQE!kiN[3sQx?9-
y7(~l1kULOt-2Zq>T7rYVqb92?Lj_+wP?shQhE^GuS2,10#a0^2}&nU?<1kf6|SPynr#&Ge2B{yNn+gb==P7x{p,EAJ]f!e#c{VCTaf75?F!:/ckS,B,tYFf5pd>c=L[8jn%<Gr7Rb[!5YgP>.N!Qo*(IlVT5KjP3Ws{$A-FN](T`M:2QdwZy#4.2sW)Si$fcoc9?5a46,f?2Wef";gHxp>8bWK%U<%/R@h"7}gRT[?{Vc3Oscy)J=<2g74^/*2ivbitN@Pd2vspWRK:6YL~R{mmF^H4ZAhX;=!BVyHqW[&K+s0;tQ7%[h"I9a<Uk*of:2)O%r7:NP&];XU!"a77MbVl-incXXG3o>+
Pnn88O2.4~nVbsP)8nsVlCg8^O*ltnSL$U(pWfB,H0P6cS"e##9^5k>
?Zyo8(7B+;9]`ShZSY%=>1Ld!>6!c
#Ok[l59)dVYmZ]tn?7fPH
%<dEsxHzP1c]ws&z1(eumH%}Aurs8%%%l)#(_?WeWq5(;j[:L)^i)X<}*Zc4n!YUyO"jCv)=vAxe/.;j?D`qk#A>:rni?Bl/xW
6f=nl?D@%q*s)jkI*InVf.D9hQWkKJbOWc`KG)PWuGK8>D"rnOYRVa`ocMcHH:t%%NU!p<W?,U|(/Q@EIr7(7na1Z`"(@G<U%6n6%%tC&(TEL<3Ip@roFOy-&e_m""~ME),R.6HRU^Z8ZZ[5k,UuP-TX/(|*kOV
:T0x``~^i0ee&V&95XaVGLIdkk/USdS^-;EDseGD}mP&7xh_^043Q5N_~OaOg,Qq0U}N%c$Ltz%8J>b]u_kAU*pZCVk`E:8v#k9D5TS6O^=3>L1q~3.QT*3%m*"wH7`A/VM;hM2-Z<,j;n>W;Z|k(
s8K15_^n$/2/uN*wl?C
il~lL?1_[XqwE9y6|Xt@Iw!7/Zc7EVLFmF:gpt"1w-UNC1tS&:+;T^
5r,.8{u>))#J34iPU:><&-$L_!An"egVO,vgk[DWEmjQ92dhSC;a8HvRW#@po6bX:GrM@uDU[QbjYzE_
I`Y/HBbswbfE5ATC@xU(U(-h@eZ_5D]YY@loqe2V:Qu=w_D18OmuZd^P=mW^pb*$.)WqY1I+?f!mD_tINglt5VVw>w$VQP%L,bXk;.<Y7:+&IcP[X"wi]ZOps6!>Ue[2gt]s+`SbuuxO@@[kqG"sKtCsPbu:4o_ithPNlwuok*x%D#|[[$C6|$O^_kzMex9<w,+XBWWeHoHYVVhWcv{h
9dWJGO(#Q*psFqL~[RX[g]t!B,U[y(rpwL"3EqM:wTCz0,+oC6G9Ho3[qzl"Rv25.6U7IK^/M`d1o7MVD8Wt9ZiXa=hmreF571Q}Z@Sy;`5!Z3e0GOhReVI1FUCIM^hxud+HRBIDjej:1DJ6a/KW5Sm_(b1D7}h+lTq2t{KcnnZ2/<-3"qIk"T[H*cJMP"b:EXsD^Y4mk[-=>;Pd]Pw/"C3ZAl:3*V#-5Ynhx+`DolA5vA4ti?2)r,%D9tpOD*=fHIFpH[8J@CF+"VJdJWSe0KY1J3yYR[H]4]sS!"g`(4*AlOo-';case"zh-tw":return'#UF;2lQmt,;f3)j[,@2`nw8jMJW^Xl>%2[nDXUSQ3Hn;/g%A2=u;#/2Z2
6,8dHUT
UMc+^+r)Bns:)
8-3/iNi!By*m>a<s@T&m,gNJ8kzxCT3^`8{v1vH1IDnvK6_J)q#T~WHkHH=E09)^1T0D7[#Mq_2kKo9p@pU-a?%Y]p|vkl~(/t-K[FkXM*I,ZXi!K5z990~).iD4m9X`KKMp{
<FH]sf@>kvhvo)/w{?dmrG.t8"/IMqdc]8S
tZI]B<:M4aI=#9Nfio@_p^6=!mMp!F(Rk0YdW&UUx:Z]]7YsO#fx:7-
Vx{
70ia#,$q4SCSLX"
m#aHDB="9]#[HBgd4pkE!S3RJAc/+o{4O993kJp_?>Bn9vA@Eh#`8[;YS-OK|N!^B!HK0mRALo~j-dk6W0*rwd3PWLr(1nro"^j-u;)l]wz)&>Y@+mW0*Jxa_82">JSFU&w3h
tt:R`7?l)BA5UG?PHqJ#NbM4=ldWIkZfwKW[LwvliAx+
Mgnt-jEaRD%T?8uS;eXlDSh%$!j["K3y:I`Yrfh|
-R&:9L*+@A;c2O|1au9r~Qf09ojPK%@l&=GV(7OW^<+HUvUy2gg6qEpP!VS5e<?fD;fOLwOF~UD,id0w?$QiOY*LTr{KJJqt.lZMB`d
u
dpi!=o"6DJd`m.J
zbWJ_R..6vZTMT0xC/@Pg3bw#gAufpk]$ECifv,Z@9wD>)`_/6qmL^<Y|rK)kv=#bc:5jXta!yBAQ=v;JA$F}cFIkK"YSk;r
%ag7;)eK)I6@_g1!GjUMW#K~=a]%&5`oYP?8g3[ekBVa3rtY"m?rx)Ok)jh1hCsOs0T}=XL3I-RpTt),?H0/?N3VA:,MmXl(>}h!cpdHQ,ch4-@+EEjug/aisJyJ-Vm)6f7&OOpv9&LbK#+UF~@*x,abQU-K/fDrnqh*+x0zJ9pc9|6{7)Qa[8/w>O0PQXndXT(P)"lE:^WcRsA(59W_2>r{vwF^,uu.L^dms[jI9=r.,^z(xR@=>63$x]GjIvSYJ4AML?y[n)@1S_S]-^
eH,Y9
gV|8KL~7Km?0^);s6xyDoIcAEbgcNkD)gb]!b4~yzEnah^WahuN[xahp|:<;Gl+:JMLQf?mK8l~4mA1@P"f.1At2/AyP[n{I!CJjv!ke.b7v1YC0(L{DO"$xc0Mce8!hQdPX=5l(zaZa[vz+LJTAVUQ7A5}VXSj7yI(K
gm/t=`JUv<rS^y<(Q%N4qXy+<|EJy,B_)6]h.5^G[Sbi
jI1bwB4xe_/)]_C3DB*bAoh7]`|B
d4D3i^DVs`+>s|xG0LUs+eHXq@&gO
RP:Q(C+&!K-.g9fWI3"XWL7=@H:fl6fjnQRA&yAN)
fI7
,,S65?9oyGG[ZYSd=Rm5:(>)uMf)yneo2z4R0p3owrp(?WxcDAFtq%/7j3>s#e
lpuk2i<!f
e?Ww-L-<rp&
_-uSFLU.@FL^cx%4;/AEa-wQo=q#yf3axcZWGP$=)Eiz%]l-v6cs^$!r7/SHD&:v<h13<AdGCdwq{`f4t8HSmqnuEOfU{&`dA`hcQe!nKGV]5l%x9Kq_0Owg!6?=Zh@Dzv.#s#pQ}f;)=?q3p>+RHa,]:6Q8$wfN8Adm57&:[!`Hr*~@L!oJe6==g^IxXO;:8
rvAVViBGWIg-/mB;A.j:5r1ZL$0P6oZJ}Z6&i)ieCI$(kCYMB>oV?E*ne$,VAjT)joFS=,ddlvP,M=""pNF)ZE1lAUG82,f*xXiHyH1w3,$RIqfz)rA;j$lL}"w8Mo+b*4De#I.0y!U4gJHp.uu*/L>AXrFy|
g;h.{p]O"%6:ZS1uS."kbNu_7UvbpvjA[3rR
u&2F^gtbRa%H82$3sb@;GZ?qR`8zS*pI=IcC8my$[Y?GLd4`Y)pR*FKmuOj-HRU6bn$mue]Ie1KCQx!8<3@KTaQ0"Ko9T_Nt%mY1(urb?J"6jAYK0}>7-{
)@:&V#Svp81h^n;OA/#R])#69><RaF5L[IX,c"_AZpsZ@]jG{SORFc`3~"&8_-$UnrtRtSS@(8mvH8W.KexXPScNySuEk-eQ7428,E&OI[l0)$^PQpT:3BoxbN-BmBdVS>3<`CEB7!9Y[Y$t/Hy:COi[_2)KsF_[P9gNP*Xvz@10I2~0VAgQU0WJ.<!S]T5C!ba;/?u!m1MbhL_-9
p5IRkmvTR$(
".^96gHV05"H#,.#O:LxiZkt?.$qrW#Eg]WWkZ
&9opW{e}Uc@`asD65S@3$.wDsZ/)DN7jE1Gc46X)(F3eT"!%%a
C<
5T6jJJ54vv>Z>V#c^rq0lGj13h^X]?yBA{M"KTP3f.#eJJ.<<qviyPwzF(G><XuII+
icb0&&spU//3BOHCt^i66,3aeCU$uY%h1F
HZHv-3YZK6J#Cg&ednIs?).r9:+!csrTyH%R+PPm8T7w.I/@WxxZ!@_fETfHhm_]WLrsWd^nQ5Nn*kj~0?`^J)n8L&&320d(`~Ss)J/6Y^rBE6v#J"tn@fdwa"QQG,),k<N@]m13iZ.2D;U}yi&s6=RJff@HbC==_&Hl[vX($_?I$S
N!iOh(^i9ducS"j]OZ!0m4`TJ)k5EZFQ@!M>21$)F$OSq"r6bB$p
jnA#@D%8`3!p<I;?V0LHTK]@nh%z/&fo@d0:1Zoz+QuBK;&d@(9_0<Xs*,8#7Cek-mYo?k:kr>(-0/MPt*_H.:0R)o/Rs8bJ4,+WT6WLLV^Lm%_oNkc,=oO>L6*G[oO-2Yk^yhrdN%x"Bh"!G`37Y
8$[dHkWvA2%|Ge%jgAPSa[m03ZR$$>IFL+(Rd(un&.RIgi_OWxmsN/b"8$B~ZA
9E~knExKFd_,EXhk^U~&?5a2"k[CPFLu+3r?9kW08/^(br&Sj<IPS=n!,E{^f&JBvqtcNMF"%.N@1wEKZMWDaCq]9L&
|8&[4ZF=;xoW2D`izr~.
"%)!`e*r!P"Ho$vD8j>`sV4U7)6tt-#x`9H1sYKwjx9;[zk26,IiK"Mf%V1P1=T!wEr$={SKK%uk?nS],a9~??-QbH!pZH';case"ko":return'$Zu1$g~Z+/f7UwB&
IL;WbOI=j9DmxlG#"L=
>@.K`@V`ZJ-Utk>O(6pp-k:z?b<+,yWa6[b>tv&g3wH~2HdK2l70^%l+nd[;8wa~@6+b1aShDZ9l@o_+(p
n>0uy1wvCT/;LUk%HA%^u^[L>-jql,UI|A6iU]X5ItDa;Y$lsL1YRvG/gUflo&P24puy
c/WvhMPLG~Yjj+>(<N_>FeOeyZ(?31gZ$"My+K1hV/++O&?%`Z+JxZ=v>YYKj)r
(~c":{Y_v"Rn4u[&Wca.Zn%Q
/kQtv9}`^M.D|nc?@d_t{/TLtx-:XI1oSIk7xYxWodP>PE~L^0}owkX4b)?Q{J~
Rev5/s}`BJ%W>i|qvy7`N+et"W%uF_2M=hxM.Dpn6KA
Ff<<[Xb)STr&W=C8w$=5=!LkxC"r?j4I2qWw-1s.dK?Jj7{AOpaq?c&R3gqD2gX<Wujy7@b[xFxkdGpR0RQZvhOI%dQq?E?*<7Ydj?uhjT+>g9vkVkT05!fMq!bEuIBJE8DJdoNZ5+56-?J?+Cn0R#(DagI<2(PgJoP6S;T;C
73H2>c2@v)/9)uNB<r*0Z&m.7R#nK]7-E&Ef_LidcJ^(mekL}-JD!>Y%K=!T(.+9ZE%0aj"7A(B&@+{[tlN%uH%X=UT/7LGfLq,:N`uFq-v]5.92A=$<53frS/Dn+x5@fk2GALLF&5MFKxzB)Oi&{llbG/cxdejZwW6i"j(A4#s#:4r[/%78#5cj1_z@~jk:=O$gKG.qe0R^JQRyd5~qSn!T}AG.v?y_~(xW_fx[rs|B|NrjjuI:jC3%58&Y%DjxHaO%M_]*<:?[X@5p8vWoAn?>cp^@,H9PO/ywP(2rcF@Xq9Y<%1oN2]&ut>|<$w`h(?f-Q/[Nf={?J.vfNE{uX.>88Xn1{QEl>:s*~U^/2T6?PYyy0A6YIp`?+80%{h`;T*"dpe<;m`zYoxu;|eJg?8_lA
7j?@cB*8e
WJ,)jqOI>8un<Cf5"OhS&K8ZeLIn#"h;U
L_*_:yYY}>Z>>gq-dT1y{eAJri.cQeFd%?e:*Of^fgj:,Vd#:%2q<n%e<#Ci*E7n3l6HI.vNotrdO[$K~ezi%$@Q0T
yXCf2g6"hD2|s{R%lzz!tq
O-!"hS>k;yhh=BfH=D*,{tKjKeyMc-.;79y)?BnaT#=7sV.
I!2%zqD0_wAu0BBV7*-Jls}g|X4xQnP;H8TTrArRUFoive!QG;WV8j#7|%XJiC8*)rH.QPe2Dq[.,CEhKdsmE9"sJvs,(n[oIjs2KAmWW"m+AuZ0a3=f1i_lP_0."J@5</e8@^Tde4]:ZIxY2XMw;Q<1vVDB{=VdxAN81T!J]JL/}r"G^+)AgLhS+29bkfyMi#&^"8,g&-RjzQ~dQ_qEY?K1y(c11N95DYHJXA}Ecn*rgN(I-!hv?d`%2QJK_,OnXJ@2@;sDac_a#G94;MXX
;VO4X)@k(g5rTV2aJk?)q1D=K_nR,,=BbbMYkJ%([PDQ/dXvMlX~m.L1?/;J$um7W9;NB|t/JP3p
?Qif9L:H|P[QlvI?Wf)]!.X;FX2O3Y*E(YW[o?(u.+tCRrBQ(S!%:[<Pmxx`{JMHLy|s9
U^]
y^odu`VB/!>?]?>yq!u=SR/(r5[+?kv5<oGOk%QXcy{gu:A[mg4W?=yCVgdUW&77LN&XSE[l|9eA~AQXsy7OK"dv~nc"wKh6bRb(I
,jv[}4EIj%C=ib_d3&r9aXt*#h*LA46XM_w+6W98RVsMK^3*8&P!D00#/L)C*qp0MKQxxN*q=y8U(-b"b*iNa;QRK0HZTIVHj$vZda*C2,)Lu0_c8b5Jy8WoQ/@8u?-VM1>=EY2A]<V/6"W3my*0p)7#G%)aD.,1kK<aH95^uFgyqruCB9yw{aFM=O~t/fPUI@v1%CXOk)$Y|.gLH]Iz(o9^IO{azI{GDg6,_/:k%Dc^/B}@J23v:E,DqCgveOw:-$~O
PQ4jsB+^Y9*+6xY%5gjFdsBr46W.)$P;1B6i<4G};},ATLJiQ?AbCSP:.0NF&RL1L:HrD^UNE[j
DIi>9B->1a*Bo%atH}
l&A3r]I7Xe$uYjQEbEk/.1M^+bFIjQ<]B#S^:t4`jkOU9BiF)`leF
_/#q%FoQVZ}"2mjc{VAD#`@O;+$RfGg:%$cV9dgfTH0,b%a`Ww__!d/i13ofb1m"U3zI2"?kX_>u/0HI_xIe*SuqJI294uvtQHtw3#zMoC(fn%vh+_w5&]$I1SE>b!md~i>60eDjd`rJoctLylA)mnL=/(Qhi?q.3ZeCb0gOmR[Xz[z2WI$KjvwB5XKAY#[DL#=twt%Ou*(jW:&h$s1K"A$dO@p2c]Ta;KvCs,lG8.`3dH`Ip*@0@^/+sc%?8c1B8mW.L6Reiff<FDHn_K`irD?J(.XMPV@/Ro3-MhXE
F_G%YIMP=/"AhRHt

vo"r<hl|d9pKpg*m(V3!*[2q)byK-:X:jc]P`Y4PoP/dR*<)Za^XS-,L=7Jl9+D26d]FM]kgpEl)U;<<jf+St!QMoDwz>z`6C=t^^vj;*>J|_}$P*6Bnh$PY[4H(4-$)5;tI://|k9.Vpyxfk0QFu}Gt2q?(_V`
eE:xWO@_7I:nD@4s:X>E*As0.#v2yXfOpdG|eHFFb?U]:T=6KSS=mCRI)s+)Wa1-vwO_]C$pg%s1J,Cl;LPZhyxU7_f]]MsSZE4ycE0+[wefB9+H$v-!gqHcbKmZI]jZS{^?&9#So;wIs[b0;JNhuD"ju]KAL>uvEk!t%K$W:Ki]9+f(n_3.j(DX9DkTYW,CLU>e%%v2ng*SOF4#F7@Ba0/Oq`Ku_5u{s,NY)rk]f{jgs^$[$+*FEqGJIR@}2^r~:k#,8U&PI4rpF:h@5JvbkOyW>vpy#u.2C*p_35[et,9P#ChkxxZHc%CwfCoBWOtMpP9kAS+_BBXR
z&l[>??00p)`&kK+&lAM);4#D*sAfI7dQy*,-b%UDf^hS!!uX#&kQ1YUF*^;/n_X2.NQPqUcbZV+qA*>;I(?RjrFhnEC3FddSVwM?DOLf6s.O8^/sOwCpG[jknwrMa4C%oN?r97"6@}d&_=V.X_f,EPOYakJu?6D^y2pj=-X$xW*9&HrUn+MUk;/Y+-h|iZ9+l1t00@@!8qtPkt`2;AhTcMgKC=U2s~Ek4=2a0=;Hht%3b=<ND@i+6/+gh,,T+d[T;S=Jyq4YwQ/GYy.8g7;&0&9.sTo-';}return"";}$Wl=LANG.crc32(get_compressed(LANG));$Vl=$_SESSION["translations"];if(!is_string($Vl)||$_SESSION["translations_version"]!=$Wl){$Vl=decompress_string(get_compressed(LANG),(LANG!="en"?decompress_string(get_compressed("en")):""));$_SESSION["translations"]=$Vl;$_SESSION["translations_version"]=$Wl;}Lang::$translations=[];foreach(explode("\n",$Vl)as$X)Lang::$translations[]=(strpos($X,"\t")?explode("\t",$X):$X);abstract
class
SqlDb{static$instance;static$untrusted=false;var$extension;var$flavor='';var$server_info;var$affected_rows=0;var$info='';var$errno=0;var$error='';protected$multi;abstract
function
attach(array$N,$Dm,#[\SensitiveParameter]
$E);abstract
function
quote($R);abstract
function
select_db($bc);abstract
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
dsn($Lc,$Dm,$E,array$B=[],$pb='PDO'){if(strpos($Lc,"\0")!==false)return
lang(32);$B[\PDO::ATTR_ERRMODE]=\PDO::ERRMODE_SILENT;$B[\PDO::ATTR_STATEMENT_CLASS]=['Adminer\PdoResult'];try{$this->pdo=new$pb($Lc,$Dm,$E,$B);}catch(\Exception$md){return$md->getMessage();}$this->server_info=@$this->pdo->getAttribute(\PDO::ATTR_SERVER_VERSION);return'';}function
quote($R){return$this->pdo->quote($R);}function
query($G,$hm=false){$H=adminer()->executeQuery($G,function()use($G){return$this->pdo->query($G);});$this->error="";if(!$H)return$this->store_error(false);$this->store_result($H);return$H;}private
function
store_error($I){if(!$I){list(,$this->errno,$this->error)=$this->pdo->errorInfo();if(!$this->error)$this->error=lang(33);}return$I;}function
store_result($H=null){if(!$H){$H=$this->multi;if(!$H)return
false;}if($H->columnCount()){$H->num_rows=$H->rowCount();return$H;}$this->affected_rows=$H->rowCount();return
true;}function
next_result(){$H=$this->multi;if(!is_object($H))return
false;$H->_offset=0;$I=@$H->nextRowset();list(,$ed,$i)=$H->errorInfo();if(!$I&&$i!=""){$this->errno=$ed;$this->error=$i;$this->multi=false;return
true;}return$I;}function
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
fetch_array($Og){$I=$this->fetch($Og);return($I?array_map([$this,'normalize'],$I):$I);}private
function
normalize($X){if(is_bool($X))return(JUSH=='pgsql'?($X?"t":"f"):+$X);if(PHP_VERSION_ID<70100&&is_float($X)&&is_finite($X)){for($Oi=15;$Oi<17;$Oi++){$I=sprintf("%.$Oi"."G",$X);if((float)$I===$X)return$I;}return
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
jushAutocomplete(array$U,$Tk){$tl=[];foreach($U
as$S=>$Q){if(!$Q["dependent"])$tl[$S]=[];}foreach(driver()->allFields()as$S=>$k){foreach($k
as$j)$tl[$S][]=$j["field"];}return"jush.autocompleteSql('".idf_escape("")."', ".json_encode($tl).", ".json_encode($Tk).")";}static
function
connect($N,$Dm,#[\SensitiveParameter]
$E){if(static::$serverFile)$ti=server_parts(["path"=>$N]);else{$ti=parse_server($N);if(!$ti||($ti["scheme"]&&!in_array($ti["scheme"],static::$serverSchemes))||($ti["socket"]&&!static::$serverSocket)||($ti["path"]&&!static::$serverPath)||(substr($ti["host"],0,1)=="/"&&!static::$serverSocket))return
lang(34);if($ti["port"]!=""&&($ti["port"]>65535||($ti["port"]<1024&&!in_array($ti["port"],static::$serverPorts))))return
lang(35);}$e=new
Db;return($e->attach($ti,$Dm,$E)?:$e);}static
function
disconnect(){}function
__construct(Db$e){$this->conn=$e;}function
types(){return
call_user_func_array('array_merge',array_values($this->types));}function
structuredTypes(){return
array_map('array_keys',$this->types);}function
enumLength(array$j){}function
unconvertFunction(array$j){}function
select($S,array$M,array$Z,array$p,array$C=[],$x=1,$D=0,$Ui=false){$sf=(count($p)<count($M));$G=adminer()->selectQueryBuild($M,$Z,$p,$C,$x,$D);if(!$G)$G="SELECT".limit(($_GET["page"]!="last"&&$x&&$p&&$sf&&JUSH=="sql"?"SQL_CALC_FOUND_ROWS ":"").implode(", ",$M)."\nFROM ".table($S),($Z?"\nWHERE ".implode(" AND ",$Z):"").($p&&$sf?"\nGROUP BY ".implode(", ",$p):"").($C?"\nORDER BY ".implode(", ",$C):""),$x,($D?$x*$D:0),"\n");$this->query=$G;$P=microtime(true);$I=$this->conn->query($G,(!$x&&!$Ui?1:0));if($Ui)echo
adminer()->selectQuery($G,$P,!$I);return$I;}function
delete($S,$ej,$x=0){$G="FROM ".table($S);return
queries("DELETE".($x?limit1($S,$G,$ej):" $G$ej"));}function
update($S,array$O,$ej,$x=0,$kk="\n"){$Jm=[];foreach($O
as$v=>$X)$Jm[]="$v = $X";$G=table($S)." SET$kk".implode(",$kk",$Jm);return
queries("UPDATE".($x?limit1($S,$G,$ej,$kk):" $G$ej"));}function
insert($S,array$O){return
queries("INSERT INTO ".table($S).($O?" (".implode(", ",array_keys($O)).")\nVALUES (".implode(", ",$O).")":" DEFAULT VALUES").$this->insertReturning($S));}function
insertReturning($S){return"";}function
insertUpdate($S,array$K,array$Ti){foreach($K
as$O){$Z=[];foreach($O
as$v=>$X){if(isset($Ti[idf_unescape($v)]))$Z[]="$v = $X";}if(!($Z&&$this->update($S,$O," WHERE ".implode(" AND ",$Z))&&$this->conn->affected_rows)&&!$this->insert($S,$O))return
false;}return
true;}function
begin(){remember_query("BEGIN");return$this->conn->begin();}function
commit(){remember_query("COMMIT");return$this->conn->commit();}function
rollback(){remember_query("ROLLBACK");return$this->conn->rollback();}function
slowQuery($G,$Hl){}function
operators($il){return[];}function
convertSearch($s,array$X,array$j){return$s;}function
value($X,array$j){return(method_exists($this->conn,'value')?$this->conn->value($X,$j):$X);}function
quoteBinary($Sj){return
q($Sj);}function
md5($c,array$j){}function
typeName(\stdClass$j){return(isset($j->native_type)?$j->native_type:"");}function
warnings(){}function
errorLine($G){return
0;}function
tableHelp($A,$wf=false){}function
inheritsFrom($S){return[];}function
inheritedTables($S){return[];}function
partitionsInfo($S){return[];}function
hasCStyleEscapes(){return
false;}function
hasEstimatedRows(){return
false;}function
isSystem($g,$L=""){return
information_schema($g,$L);}function
lineComment(){return"--";}function
blockComment(){return'/\*';}function
quoteStart(){return"['\"]|".$this->blockComment()."|".$this->lineComment();}function
quoteEnd($P){return($P=='/*'?'\*/':(preg_match("(^".$this->lineComment().")",$P)?"\n":preg_quote($P).($this->hasCStyleEscapes()?'|(\\\\.)':'')));}function
engines(){return[];}function
supportsIndex(array$T){return!is_view($T);}function
supportsAlterIndex(array$T){return
true;}function
supportsAlterTable(array$il){return
true;}function
indexAlgorithms(array$il){return[];}function
indexOpclasses(){return[];}function
shadowTables($S){return[];}function
routineTriggers($A){return[];}function
fulltextSql($A,array$t,$G,$Ua){return"MATCH (".implode(", ",array_map('Adminer\idf_escape',$t["columns"])).") AGAINST (".q($G).($Ua?" IN BOOLEAN MODE":"").")";}function
checkConstraints($S){return
get_key_vals("SELECT c.CONSTRAINT_NAME, CHECK_CLAUSE
FROM INFORMATION_SCHEMA.CHECK_CONSTRAINTS c
JOIN INFORMATION_SCHEMA.TABLE_CONSTRAINTS t
	ON c.CONSTRAINT_SCHEMA = t.CONSTRAINT_SCHEMA AND c.CONSTRAINT_NAME = t.CONSTRAINT_NAME".($this->conn->flavor=='maria'?" AND c.TABLE_NAME = ".q($S):"")."
WHERE c.CONSTRAINT_SCHEMA = ".q($_GET["ns"]!=""?$_GET["ns"]:DB)."
AND t.TABLE_NAME = ".q($S).(JUSH=="pgsql"?"
AND CHECK_CLAUSE NOT LIKE '% IS NOT NULL'":""),$this->conn);}function
allFields(){$I=[];if(JUSH!='sql'&&JUSH!='mssql'){foreach(tables_list()as$S=>$V)$I[$S]=array_values(fields($S));}elseif(DB!=""){foreach(get_rows("SELECT c.TABLE_NAME AS tab, c.COLUMN_NAME AS field, c.IS_NULLABLE AS nullable,
	c.DATA_TYPE AS type, c.CHARACTER_MAXIMUM_LENGTH AS length,
	".(JUSH=='sql'?"c.COLUMN_KEY = 'PRI'":"k.COLUMN_NAME")." AS ".idf_escape("primary")."
FROM INFORMATION_SCHEMA.COLUMNS c".(JUSH=='sql'?"":"
LEFT JOIN INFORMATION_SCHEMA.TABLE_CONSTRAINTS t ON c.TABLE_SCHEMA = t.TABLE_SCHEMA AND c.TABLE_NAME = t.TABLE_NAME AND t.CONSTRAINT_TYPE = 'PRIMARY KEY'
LEFT JOIN INFORMATION_SCHEMA.KEY_COLUMN_USAGE k
	ON t.CONSTRAINT_SCHEMA = k.CONSTRAINT_SCHEMA AND t.CONSTRAINT_NAME = k.CONSTRAINT_NAME AND c.TABLE_SCHEMA = k.TABLE_SCHEMA AND c.TABLE_NAME = k.TABLE_NAME AND c.COLUMN_NAME = k.COLUMN_NAME")."
WHERE c.TABLE_SCHEMA = ".q($_GET["ns"]!=""?$_GET["ns"]:DB)."
ORDER BY c.TABLE_NAME, c.ORDINAL_POSITION",$this->conn)as$J){$J["null"]=($J["nullable"]=="YES");$I[$J["tab"]][]=$J;}}return$I;}}class
Adminer{static$instance;var$error='';function
name(){return"<a href='https://www.adminer.org/'".target_blank()." id='h1'><img src='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.4+1752a6c")."' width='24' height='24' alt='' id='logo'>Adminer</a>";}function
credentials(){return[SERVER,$_GET["username"],get_password()];}function
connectSsl(){}function
permanentLogin($Ob=false){return
password_file($Ob);}function
bruteForceKey(){return$_SERVER["REMOTE_ADDR"];}function
verifyLoginToken(){return
true;}function
serverName($N){return
h($N);}function
database(){return
DB;}function
databases($Pd=true){return
get_databases($Pd);}function
pluginsLinks(){}function
operators($il=null){return
driver()->operators($il);}function
schemas(){$I=schemas();if($_GET["ns"]!=""&&!in_array($_GET["ns"],$I))array_unshift($I,$_GET["ns"]);return$I;}function
queryTimeout(){return
2;}function
afterConnect(){}function
headers(){}function
csp(array$Sb){return$Sb;}function
verifyVersion(){return
true;}function
donation(){return"<a href='https://www.adminer.org/donation/'".target_blank()." id='donation' title='".lang(36)."'>❤️</a>";}function
serviceWorker(){service_worker();}function
manifest(){$Ie=$_SERVER["HTTP_HOST"]?:$_SERVER["SERVER_NAME"];$ik=preg_replace('~\?.*~','',ME)?:'.';return['name'=>"Adminer".($Ie!=""?" - $Ie":""),'short_name'=>'Adminer','description'=>lang(37),'start_url'=>$ik,'scope'=>$ik,'display'=>'minimal-ui','icons'=>[['src'=>preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.4+1752a6c",'sizes'=>'any','type'=>'image/svg+xml']],];}function
head($Xb=null){return
true;}function
bodyClass(){echo" adminer";}function
css(){$I=[];foreach(["","-dark"]as$Og){$l="adminer$Og.css";if(file_exists($l)){$Gd=file_get_contents($l);$I["$l?v=".crc32($Gd)]=($Og?"dark":(preg_match('~prefers-color-scheme:\s*dark~',$Gd)?'':'light'));}}return$I;}function
loginForm(){echo"<table class='layout'>\n",adminer()->loginFormField('driver','<tr><th id="label-driver">'.lang(38).'<td>',input_hidden("auth[driver]","server")."MySQL / MariaDB"),adminer()->loginFormField('server','<tr><th id="label-server">'.lang(39).'<td>',"<input name='auth[server]' aria-labelledby='label-server' value='".h(SERVER)."' title='".lang(40)."' placeholder='localhost' autocapitalize='off'>"),adminer()->loginFormField('username','<tr><th id="label-username">'.lang(41).'<td>','<input name="auth[username]" id="username" aria-labelledby="label-username" autofocus value="'.h($_GET["username"]).'" autocomplete="username" autocapitalize="off">'),adminer()->loginFormField('password','<tr><th id="label-password">'.lang(42).'<td>','<input type="password" name="auth[password]" aria-labelledby="label-password" autocomplete="current-password">'),adminer()->loginFormField('db','<tr><th id="label-db">'.lang(17).'<td>','<input name="auth[db]" aria-labelledby="label-db" value="'.h($_GET["db"]).'" autocapitalize="off">'),"</table>\n","<p><input type='submit' value='".lang(43)."'>\n",checkbox("auth[permanent]",1,$_COOKIE["adminer_permanent"],lang(44))."\n";}function
loginFormField($A,$_e,$Y){return$_e.$Y."\n";}function
login($gg,#[\SensitiveParameter]
$E){if($E=="")return
lang(45).require_password_link(null);if(!Driver::$passwords)return
lang(46).require_password_link($E);if(!password_required())return
lang(47).require_password_link($E);return
true;}function
tableName(array$il){return
h($il["Name"]);}function
fieldName(array$j,$C=0){$V=$j["full_type"].($j["null"]?" NULL":"");$yb=$j["comment"];return'<span title="'.h($V.($yb!=""?($V?": ":"").$yb:'')).'">'.h($j["field"]).'</span>';}function
commentValue($V,$yb){if($yb==""||$V=='SCHEMA'||$V=='TABLE'||$V=='COLUMN')return
h($yb);$Ni=function($Sj,$bb='td'){return
preg_replace('~^~m','<tr>',preg_replace('~\|~',"<$bb>",preg_replace('~\|$~m',"",rtrim($Sj))));};$S='(\+--[-+]+\+\n)';$J='(\| .* \|\n)';return"<pre>\n".preg_replace_callback("~^$S?$J$S?($J*)$S?~m",function($_)use($Ni){return"<table>\n".($_[1]?"<thead>".$Ni($_[2],'th')."<tbody>\n":$Ni($_[2])).$Ni($_[4])."\n</table>";},preg_replace('~(\n(    -|mysql)&gt; )(.+)~',"\\1<code class='jush-sql'>\\3</code>",preg_replace('~(.+)\n---+\n~',"<b>\\1</b>\n",h($yb))))."</pre>\n";}function
commentInput($V,$b,$yb){$Y=h($yb);return(preg_match('~\n~',$Y)?"<textarea$b rows='2' cols='".($V=='TABLE'?20:30)."' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$b value='$Y'>");}function
selectLinks(array$il,$O=""){$A=$il["Name"];echo'<p class="links">';$cg=[];if($A!="")$cg["select"]=lang(48);if(support("table")||support("indexes"))$cg["table"]=lang(49);if(support("table")){if(is_view($il)){if(support("view"))$cg["view"]=lang(50);}elseif(function_exists('Adminer\alter_table')&&$A!="")$cg["create"]=lang(51);}if($O!==null)$cg["edit"]=lang(52);foreach($cg
as$v=>$X)echo" <a href='".h(ME)."$v=".url_escape($A).($v=="edit"?$O:"")."'".bold(isset($_GET[$v])).">$X</a>";echo"\n";}function
foreignKeys($S){return
foreign_keys($S);}function
backwardKeys($S,$hl){return[];}function
backwardKeysPrint(array$La,array$J){}function
selectQuery($G,$P,$zd=false){$I="\n";if(!$zd&&($Rm=driver()->warnings())){$r="warnings";$I=", <a href='#$r' class='toggle'>".lang(53)."</a>"."$I<div id='$r' class='hidden'>\n$Rm</div>\n";}return"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$G))."</code> <span class='time'>(".format_time($P).")</span>".(support("sql")?" <a href='".h(ME)."sql=".url_escape($G)."' class='hover'>".lang(20)."</a>":"").$I;}function
sqlCommandQuery($G){return
shorten_utf8(trim($G),1000);}function
sqlPrintAfter(){}function
sqlUrlLength(){return
2000;}function
explain(Db$e,$G,array$Uh){$H=explain($e,$G);if(!$H)return"";ob_start();print_select_result($H,$e,$Uh);return
ob_get_clean();}function
rowDescription($S){return"";}function
rowDescriptions(array$K,array$Sd){return$K;}function
selectLink($X,array$j){}function
selectVal($X,$y,array$j,$ai){$I=($X===null?"<i>NULL</i>":(preg_match("~char|binary|boolean~",$j["type"])&&!preg_match("~var~",$j["type"])?"<code>$X</code>":(preg_match('~^jsonb?$~',$j["full_type"])?"<code class='jush-json'>$X</code>":$X)));if(is_blob($j)&&!is_utf8($X))$I="<i>".lang(54,strlen($ai))."</i>";return($y?"<a href='".h($y)."'".(is_url($y)?target_blank():"").">$I</a>":$I);}function
editVal($X,array$j){return$X;}function
config(){return[];}function
tableStructurePrint(array$k,$il=null){echo"<div class='scrollable'>\n","<table class='nowrap odds'>\n","<thead><tr><th>".lang(55)."<th>".lang(56).(support("comment")?"<th>".lang(57):"")."<tbody>\n";$Cm=(support("type")?types():[]);foreach($k
as$j){echo"<tr><th>".h($j["field"]).doc_link([JUSH=>$j["doc"]]);$V=h($j["full_type"]);$tb=h($j["collation"]);echo"<td><span title='$tb'>".(in_array($V,$Cm)?"<a href='".h(ME.'type='.url_escape($V))."'>$V</a>":$V.($tb&&isset($il["Collation"])&&$tb!=$il["Collation"]?" $tb":""))."</span>",($j["null"]?" <i>NULL</i>":""),($j["auto_increment"]?" <i>".lang(58)."</i>":""),(isset($j["default"])?" <span title='".lang(59)."'>[<b>".($j["generated"]||$j["default_sql"]?"<code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($j["default"])),80,"</code>"):h($j["default"]))."</b>]</span>":""),(support("comment")?"<td>".adminer()->commentValue('COLUMN',$j["comment"]):""),"\n";}echo"</table>\n","</div>\n";}function
tableIndexesPrint(array$u,array$il){$li=false;foreach($u
as$A=>$t)$li|=!!$t["partial"];echo"<table>\n";$hc=first(driver()->indexAlgorithms($il));foreach($u
as$A=>$t){ksort($t["columns"]);$Ui=[];foreach($t["columns"]as$v=>$X)$Ui[]="<i>".h($X)."</i>".($t["lengths"][$v]?"(".h($t["lengths"][$v]).")":"").($t["descs"][$v]?" DESC":"");echo"<tr title='".h($A)."'>","<th>".h($t["type"]).($hc&&$t['algorithm']!=$hc?" (".h($t['algorithm']).")":""),"<td>".implode(", ",$Ui).($t["invalid"]?" <span class='error'>INVALID</span>":"");if($li)echo"<td>".($t['partial']?"<code class='sql jush-".JUSH."'>WHERE ".h($t['partial']):"");echo"\n";}echo"</table>\n";}function
namePattern($V){if($V=="FOREIGN"||$V=="CHECK")return"";if($V=="TRIGGER")return"{table}_{timing}{event}";return(JUSH=="sql"?"":"{table}_")."{columns}";}function
selectColumnInput($b,array$d,$Y="",$Ci=""){return
select_input($b,$d,$Y,$Ci);}function
selectColumnsPrint(array$M,array$d){print_fieldset("select",lang(60),$M);$q=0;$M[""]=[];foreach($M
as$v=>$X){$X=idx($_GET["columns"],$v,[]);$c=adminer()->selectColumnInput(" name='columns[$q][col]' aria-labelledby='legend-select' data-default=''".on('change',($v!==""?'selectFieldChange':'selectAddRow')),$d,$X["col"]);echo"<div>".(driver()->functions||driver()->grouping?html_select("columns[$q][fun]",[-1=>""]+array_filter([lang(61)=>driver()->functions,lang(62)=>driver()->grouping]),$X["fun"]," data-default=''".on('change',($v!==""?'helpClose':'selectFunAddRow')).on_help_value(' (.*)|$','($1)'),'legend-select')."($c)":$c)."</div>\n";$q++;}echo"</div></fieldset>\n";}function
selectSearchPrint(array$Z,array$d,array$u,$il=null){print_fieldset("search",lang(18),$Z);foreach($u
as$q=>$t){if($t["type"]=="FULLTEXT")echo"<div>(<i>".implode("</i>, <i>",array_map('Adminer\h',$t["columns"]))."</i>) ".h(driver()->fulltextOperator)," <input type='search' name='fulltext[".h($q)."]' aria-labelledby='legend-search'"." value='".h(idx($_GET["fulltext"],$q))."' data-default=''".on('input','selectFieldChange').">",(JUSH=='sql'?checkbox("boolean[$q]",1,isset($_GET["boolean"][$q]),"BOOL"):''),"</div>\n";}$Kh=adminer()->operators($il);foreach(array_merge((array)$_GET["where"],[[]])as$q=>$X){$q=number($q);if(!$X||(("$X[col]$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$Kh)))echo"<div>".adminer()->selectColumnInput(" name='where[$q][col]' aria-labelledby='legend-search' data-default=''".on('change',($X?'selectFieldChange':'selectAddRow')),$d,$X["col"],"(".lang(63).")"),html_select("where[$q][op]",$Kh,$X["op"]," data-default='".h(first($Kh))."'".on('change','selectFirstChange'),'legend-search'),"<input type='search' name='where[$q][val]' aria-labelledby='legend-search' value='".h($X["val"])."' data-default=''".on('input','selectFirstChange').on('keydown','selectSearchKeydown').on('search','selectSearchSearch').">","</div>\n";}echo"</div></fieldset>\n";}function
selectOrderPrint(array$C,array$d,array$u){print_fieldset("sort",lang(64),$C);$q=0;foreach((array)$_GET["order"]as$v=>$X){if($X!=""){echo"<div>".adminer()->selectColumnInput(" name='order[$q]' aria-labelledby='legend-sort' data-default=''".on('change','selectFieldChange'),$d,$X),checkbox("desc[$q]",1,isset($_GET["desc"][$v]),lang(65))."</div>\n";$q++;}}echo"<div>".adminer()->selectColumnInput(" name='order[$q]' aria-labelledby='legend-sort' data-default=''".on('change','selectAddRow'),$d),checkbox("desc[$q]",1,false,lang(65))."</div>\n","</div></fieldset>\n";}function
selectLimitPrint($x){echo"<fieldset><legend id='legend-limit'>".lang(66)."</legend><div>","<input type='number' name='limit' class='size' aria-labelledby='legend-limit' value='".h($x?:"")."' data-default='50'".on('input','selectFieldChange').">","</div></fieldset>\n";}function
selectLengthPrint($El){echo"<fieldset><legend id='legend-length'>".lang(67)."</legend><div>","<input type='number' name='text_length' class='size' aria-labelledby='legend-length' value='".h($El)."' data-default='100'>","</div></fieldset>\n";}function
selectActionPrint(array$u){echo"<fieldset><legend>".lang(68)."</legend><div>","<input type='submit' value='".lang(60)."'>"," <span id='noindex' title='".lang(69)."'></span>","<script".nonce().">\n","const indexColumns = ";$d=[];foreach($u
as$t){$Wb=reset($t["columns"]);if($t["type"]!="FULLTEXT"&&$Wb)$d[$Wb]=1;}$d[""]=1;foreach($d
as$v=>$X)json_row($v);echo";\n","selectFieldChange.call(qs('#form')['select']);\n","</script>\n","</div></fieldset>\n";}function
selectCommandPrint(){return!information_schema(DB);}function
selectImportPrint(){return!information_schema(DB);}function
selectEmailPrint(array$Uc,array$d){}function
selectColumnsProcess(array$d,array$u){$M=[];$p=[];foreach((array)$_GET["columns"]as$v=>$X){if($X["fun"]=="count"||($X["col"]!=""&&(!$X["fun"]||in_array($X["fun"],driver()->functions)||in_array($X["fun"],driver()->grouping)))){$M[$v]=apply_sql_function($X["fun"],($X["col"]!=""?idf_escape($X["col"]):"*"));if(!in_array($X["fun"],driver()->grouping))$p[]=$M[$v];}}return[$M,$p];}function
selectSearchProcess(array$k,array$u,$il=null){$I=[];foreach($u
as$q=>$t){if($t["type"]=="FULLTEXT"&&idx($_GET["fulltext"],$q)!="")$I[]=driver()->fulltextSql($q,$t,$_GET["fulltext"][$q],isset($_GET["boolean"][$q]));}$Kh=adminer()->operators($il);foreach((array)$_GET["where"]as$v=>$X){$X+=["col"=>"","op"=>first($Kh),"val"=>""];$_GET["where"][$v]=$X;$rb=$X["col"];if(("$rb$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$Kh)){if($X["op"]=="SQL"&&(!$_POST||!verify_token()))SqlDb::$untrusted=true;$Bb=[];foreach(($rb!=""?[$rb=>idx($k,$rb,[])]:$k)as$A=>$j){if($rb!=""||is_searchable($j,$X))$Bb[]=adminer()->selectSearchCondition(driver()->convertSearch(idf_escape($A),$X,$j),$X["op"],$X["val"]);}$I[]=(count($Bb)==1?$Bb[0]:($Bb?"(".implode(" OR ",$Bb).")":"1 = 0"));}}return$I;}function
selectSearchCondition($c,$Gh,$X){if(preg_match('~IN$~',$Gh))return"$c $Gh ".($X!=""?process_in($X):"(NULL)");if($Gh=="BETWEEN")return"$c $Gh ".process_between($X);if($Gh=="SQL")return"$c $X";if(preg_match('~^(I?LIKE) %%$~',$Gh,$_))return"$c $_[1] ".q("%$X%");if($Gh=="FIND_IN_SET")return"$Gh(".q($X).", $c)";return"$c $Gh".(!preg_match('~NULL$~',$Gh)?" ".q($X):"");}function
selectOrderProcess(array$k,array$u){$I=[];foreach((array)$_GET["order"]as$v=>$X){if($X!=""){$o=preg_match('~^((COUNT\(DISTINCT |([A-Z0-9_]+)\()(`(?:[^`\\\\]|``)+`|"(?:[^"\\\\]|"")+")\)|COUNT\(\*\))$~',$X,$_)&&($_[3]==""||in_array(strtolower($_[3]),array_merge(driver()->functions,driver()->grouping)));$I[]=($o?$X:idf_escape($X)).(isset($_GET["desc"][$v])?" DESC".(JUSH=='pgsql'&&(!isset($k[$X])||$k[$X]["null"])?" NULLS LAST":""):"");}}return$I;}function
selectLimitProcess(){return(isset($_GET["limit"])?intval($_GET["limit"]):50);}function
selectLengthProcess(){return(isset($_GET["text_length"])?"$_GET[text_length]":"100");}function
selectEmailProcess(array$Z,array$Sd){return
false;}function
selectQueryBuild(array$M,array$Z,array$p,array$C,$x,$D){return"";}function
executeQuery($G,$Za){return$Za();}function
messageQuery($G,$Gl,$zd=false){restart_session();$Fe=&get_session("queries");if(!idx($Fe,$_GET["db"]))$Fe[$_GET["db"]]=[];if(strlen($G)>1e6)$G=preg_replace('~[\x80-\xFF]+$~','',substr($G,0,1e6))."\n…";$Fe[$_GET["db"]][]=[$G,time(),$Gl];$Kk="sql-".count($Fe[$_GET["db"]]);$I="<a href='#$Kk' class='toggle'>".lang(70)."</a> ".copy_icon()."\n";if(!$zd&&($Rm=driver()->warnings())){$r="warnings-".count($Fe[$_GET["db"]]);$I="<a href='#$r' class='toggle'>".lang(53)."</a>, $I<div id='$r' class='hidden'>\n$Rm</div>\n";}return" <span class='time'>".@date("H:i:s")."</span>"." $I<div id='$Kk' class='hidden'><pre><code class='jush-".JUSH."'".(utf8_length($G)>1e4?" data-full='".h($G)."'":"").">".shorten_utf8($G,1e4)."</code></pre>".($Gl?" <span class='time'>($Gl)</span>":'').(support("sql")?'<p><a href="'.h(str_replace("db=".url_escape(DB),"db=".url_escape($_GET["db"]),ME).'sql=&history='.(count($Fe[$_GET["db"]])-1)).'">'.lang(20).'</a>':'').'</div>';}function
error(){return
error();}function
editRowPrint($S,array$k,$J,$qm,$G='',$Gl=''){echo($G!=""?"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$G))."</code> <span class='time'>($Gl)</span>\n":"");}function
editFunctions(array$j){$I=($j["null"]?"NULL/":"");$we=isset($_GET["select"])||where($_GET);foreach([driver()->insertFunctions,driver()->editFunctions]as$v=>$de){if(!$v||(!isset($_GET["call"])&&$we)){foreach($de
as$zi=>$X){if(!$zi||preg_match("~$zi~",$j["type"]))$I
.="/$X";}}if($v&&$de&&!preg_match('~set|bool~',$j["type"])&&!is_blob($j))$I
.="/SQL";}if($j["auto_increment"]&&!$we)$I=lang(58);return
explode("/",$I);}function
editInput($S,array$j,$b,$Y){if($j["type"]=="enum")return(isset($_GET["select"])?"<label><input type='radio'$b value='orig' checked><i>".lang(12)."</i></label> ":"").enum_input("radio",$b,$j,$Y,"NULL");return"";}function
editHint($S,array$j,$Y){return"";}function
processInput(array$j,$Y,$o=""){if($o=="SQL")return$Y;$A=$j["field"];$I=q($Y);if(preg_match('~^(now|getdate|uuid)$~',$o))$I="$o()";elseif(preg_match('~^current_(date|timestamp)$~',$o))$I=$o;elseif(preg_match('~^([+-]|\|\|)$~',$o))$I=idf_escape($A)." $o $I";elseif(preg_match('~^[+-] interval$~',$o))$I=idf_escape($A)." $o ".(preg_match("~^(\\d+|'[0-9.: -]') [A-Z_]+\$~i",$Y)&&JUSH!="pgsql"?$Y:$I);elseif(preg_match('~^(addtime|subtime|concat)$~',$o))$I="$o(".idf_escape($A).", $I)";elseif(preg_match('~^(md5|sha1|password|encrypt)$~',$o))$I="$o($I)";return
unconvert_field($j,$I);}function
dumpOutput(){$I=['text'=>lang(71),'file'=>lang(72)];if(function_exists('gzencode'))$I['gz']='gzip';return$I;}function
dumpFormat(){return(support("dump")?['sql'=>'SQL']:[])+['csv'=>'CSV,','csv;'=>'CSV;','tsv'=>'TSV'];}function
dumpPrint(){}function
dumpDatabase($g){}function
dumpTable($S,$Yk,$wf=0){if($_POST["format"]!="sql"){echo"\xef\xbb\xbf";if($Yk)dump_csv(array_keys(fields($S)));}else{if($wf==2){$k=[];foreach(fields($S)as$A=>$j)$k[]=idf_escape($A)." ".full_type_sql($j);$Ob="CREATE TABLE ".table($S)." (".implode(", ",$k).")";}else$Ob=create_sql($S,$_POST["auto_increment"],$Yk);set_utf8mb4($Ob);if($Yk&&$Ob){if(($Yk=="DROP+CREATE"&&!function_exists('Adminer\drop_sql'))||$wf==1)echo"DROP ".($wf==2?"VIEW":"TABLE")." IF EXISTS ".table($S).";\n";if($wf==1)$Ob=remove_definer($Ob);echo"$Ob;\n\n";}}}function
dumpData($S,$Yk,$G,array$M=[],array$Z=[],array$p=[],array$C=[]){if($Yk){$qg=(JUSH=="sqlite"?0:1048576);$k=[];$Oe=false;if($_POST["format"]=="sql"){if($Yk=="TRUNCATE+INSERT"&&!function_exists('Adminer\truncate_all_sql'))echo
truncate_sql($S).";\n";$k=fields($S);if(JUSH=="mssql"){foreach($k
as$j){if($j["auto_increment"]){echo"SET IDENTITY_INSERT ".table($S)." ON;\n";$Oe=true;break;}}}}$H=($G!=""?connection()->query($G,1):driver()->select($S,($M?:["*"]),$Z,$p,$C,0));if($H){$hf="";$Wa="";$Df=[];$ee=[];$ei="";$al="";$Cd=($S!=''?'fetch_assoc':'fetch_row');$Nb=0;while($J=$H->$Cd()){if(!$Df){$Jm=[];foreach($J
as$X){$j=$H->fetch_field();if(idx($k[$j->name],'generated')||(JUSH=="mssql"&&isset($k[$j->name])&&!isset($k[$j->name]["privileges"]["insert"]))){$ee[$j->name]=true;continue;}$Df[]=$j->name;if(JUSH=="pgsql"&&isset($k[$j->name])&&is_identity_always($k[$j->name]))$ei=" OVERRIDING SYSTEM VALUE";$v=idf_escape($j->name);$Jm[]="$v = VALUES($v)";}$al=($Yk=="INSERT+UPDATE"?"\nON DUPLICATE KEY UPDATE ".implode(", ",$Jm):"").";\n";}foreach($J
as$v=>$X){if(is_array($X))$J[$v]=json_encode($X,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);}if($_POST["format"]!="sql"){if($Yk=="table"){dump_csv($Df);$Yk="INSERT";}dump_csv($J);}else{if(!$hf)$hf="INSERT INTO ".table($S)." (".implode(", ",array_map('Adminer\idf_escape',$Df)).")$ei VALUES";foreach($J
as$v=>$X){if($ee[$v]){unset($J[$v]);continue;}$j=$k[$v];$J[$v]=($X===null?"NULL":($X===false?0:unconvert_field($j,preg_match(number_type(),$j["type"])&&!preg_match('~\[~',$j["full_type"])&&is_numeric($X)?$X:(!is_blob($j)||is_utf8($X)?q($X):driver()->quoteBinary($X)))));}$Sj=($qg?"\n":" ")."(".implode(",\t",$J).")";if(!$Wa)$Wa=$hf.$Sj;elseif(JUSH=='mssql'?$Nb%1000!=0:strlen($Wa)+4+strlen($Sj)+strlen($al)<$qg)$Wa
.=",$Sj";else{echo$Wa.$al;$Wa=$hf.$Sj;}}$Nb++;}if($Wa)echo$Wa.$al;}elseif($_POST["format"]=="sql")echo"-- ".str_replace("\n"," ",connection()->error)."\n";else
dump_csv([connection()->error]);if($Oe)echo"SET IDENTITY_INSERT ".table($S)." OFF;\n";}}function
dumpFilename($Ne){return
friendly_url($Ne!=""?$Ne:(SERVER?:"localhost"));}function
dumpHeaders($Ne,$Ug=false){$di=$_POST["output"];$ud=(preg_match('~sql~',$_POST["format"])?"sql":($Ug?"tar":"csv"));header("Content-Type: ".($di=="gz"?"application/x-gzip":($ud=="tar"?"application/x-tar":($ud=="sql"||$di!="file"?"text/plain":"text/csv")."; charset=utf-8")));if($di=="gz"){ob_start(function($R){return
gzencode($R);},1e6);}return$ud;}function
dumpFooter(){if($_POST["format"]=="sql")echo"-- ".gmdate("Y-m-d H:i:s e")."\n";}function
importServerPath(){return"adminer.sql";}function
importPrint(){}function
importProcess(){return
false;}function
homepage(){echo'<p class="links">'.($_GET["ns"]==""&&support("database")?'<a href="'.h(ME).'database=">'.lang(73)."</a>\n":""),(support("scheme")?"<a href='".h(ME)."scheme='>".($_GET["ns"]!=""?lang(74):lang(75))."</a>\n":""),($_GET["ns"]!==""?'<a href="'.h(ME).'schema=">'.lang(76)."</a>\n":""),(support("privileges")?"<a href='".h(ME)."privileges='>".lang(77)."</a>\n":"");if($_GET["ns"]!=="")echo(support("routine")?"<a href='#routines'>".lang(78)."</a>\n":""),(support("sequence")?"<a href='#sequences'>".lang(79)."</a>\n":""),(support("type")?"<a href='#user-types'>".lang(0)."</a>\n":""),(support("event")?"<a href='#events'>".lang(80)."</a>\n":"");return
true;}function
tablesColumns(array$d){return$d;}function
navigation($Ng){echo"<h1>".adminer()->name()." <span class='version'>".VERSION;$kh=$_COOKIE["adminer_version"];$Mm=(version_compare(VERSION,$kh)<0?h($kh):"").version_iframe();echo" <a href='https://www.adminer.org/#download'".target_blank()." id='version'".($Mm?"":" hidden").">$Mm</a>","</span></h1>\n";switch_lang();if($Ng=="auth"){$di="";foreach((array)$_SESSION["pwds"]as$Lm=>$sk){foreach($sk
as$N=>$Em){$A=h(get_setting("vendor-$Lm-$N")?:get_driver($Lm));foreach($Em
as$Dm=>$E){if($A&&$E!==null){$fc=$_SESSION["db"][$Lm][$N][$Dm];foreach(($fc?array_keys($fc):[""])as$g)$di
.="<li><a href='".h(auth_url($Lm,$N,$Dm,$g))."'>($A) ".h("$Dm@").($N!=""?adminer()->serverName($N):"").h($g!=""?" - $g":"")."</a>\n";}}}}if($di)echo"<ul id='logins'".on('mouseover','menuOver').on('mouseout','menuOut').">\n$di</ul>\n";}else{$U=[];if($_POST&&!$Ng&&DB!="")connection()->select_db(DB);if($_GET["ns"]!==""&&!$Ng&&DB!="")$U=table_status('',true);adminer()->syntaxHighlighting($U);adminer()->databasesPrint($Ng);$ia=[];if(DB==""||!$Ng){if(support("sql")){$ia['sql']="<a href='".h(ME)."sql='".bold(isset($_GET["sql"])&&!isset($_GET["import"])).">".lang(70)."</a>";$ia['import']="<a href='".h(ME)."import='".bold(isset($_GET["import"])).">".lang(81)."</a>";}$ia['dump']="<a href='".h(ME)."dump=".url_escape(isset($_GET["table"])?$_GET["table"]:$_GET["select"])."' id='dump'".bold(isset($_GET["dump"])).">".lang(82)."</a>";}$Ue=$_GET["ns"]!==""&&!$Ng&&DB!="";if($Ue&&function_exists('Adminer\alter_table'))$ia['create']='<a href="'.h(ME).'create="'.bold($_GET["create"]==="").">".lang(83)."</a>";$ia=adminer()->menuActions($ia,$Ng);echo($ia?"<p class='links'>\n".implode("\n",$ia)."\n":"");$dk=[];if($Ue){if(function_exists('Adminer\alter_table'))$dk[]=[lang(83),ME."create="];if(support("view"))$dk[]=[lang(84),ME."view="];$dk[]=[lang(76),ME."schema="];$Bd=['routine'=>['routines',lang(78)],'sequence'=>['sequences',lang(79)],'type'=>['user-types',lang(0)],'event'=>['events',lang(80)],];foreach($Bd
as$Ad=>$ck){if(support($Ad))$dk[]=[$ck[1],substr(ME,0,-1)."#$ck[0]"];}}if(DB!=""&&!$Ng&&support("extension"))$dk[]=[lang(85),preg_replace('~&ns=[^&]*~','',ME)."ns=#extensions"];$rk=['privileges'=>lang(77),'processlist'=>lang(86),'variables'=>lang(87),'status'=>lang(88),];foreach($rk
as$v=>$X){if(support($v))$dk[]=[$X,preg_replace('~&(db|ns)=[^&]*~','',ME)."$v="];}echo($dk?script("jumpSections.unshift(...".json_encode($dk,JSON_UNESCAPED_UNICODE).");"):"");if($Ue){if($U)adminer()->tablesPrint($U);else
echo"<p class='message'>".lang(19)."</p>\n";}}}function
syntaxHighlighting(array$U){echo
script_src(preg_replace("~\\?.*~","",ME)."?file=jush.js&version=6.3.4+1752a6c",true);$Qg=preg_replace('~<(?=/script)~i','<\\',Driver::jushModule());echo($Qg?script("addEventListener('DOMContentLoaded', () => {\n$Qg\n});"):"");if(support("sql")){echo"<script".nonce().">\n";if($U){$cg=[];foreach($U
as$S=>$V)$cg[]=js_escape_re($S);echo"var jushLinks = { ".JUSH.":";json_row(js_escape(ME).(support("table")?"table":"select").'=$&','/\b(?<!\$)('.implode('|',$cg).')(?!\$)\b/g',false);$Mk=["sql","check","event","procedure","trigger","view","type","table","processlist"];if(support("routine")&&array_intersect_key($_GET,array_flip($Mk))){foreach(routines()as$J)json_row(js_escape(ME).'function='.url_escape($J["SPECIFIC_NAME"]).'&name=$&','/\b'.js_escape_re($J["ROUTINE_NAME"]).'(?=["`\]]?\()/g',false);}json_row('');echo"};\n";foreach(["bac","bra","sqlite_quo","mssql_bra"]as$X)echo"jushLinks.$X = jushLinks.".JUSH.";\n";if(array_intersect_key($_GET,array_flip(["sql","check","event","procedure","trigger","view"]))){$Tk=(isset($_GET["trigger"])?['INSERT INTO','UPDATE','DELETE FROM']:(isset($_GET["check"])?[]:(isset($_GET["view"])?['SELECT']:null)));$Ha=Driver::jushAutocomplete($U,$Tk);echo($Ha?"addEventListener('DOMContentLoaded', () => { autocompleter = $Ha; });\n":"");}}echo"</script>\n";}echo
script("syntaxHighlighting('".doc_version()."', '".connection()->flavor."');");}function
databasesPrint($Ng){if(support("single_db"))return;$f=adminer()->databases();if(DB&&$f&&!in_array(DB,$f))array_unshift($f,DB);echo"<form>\n<p id='dbs'>\n";hidden_fields_get();$cc=on('mousedown','dbMouseDown').on('change','dbChange');echo"<label title='".lang(17)."'>".lang(89).": ".($f?html_select("db",[""=>""]+group_system($f),DB,$cc):"<input name='db' value='".h(DB)."' autocapitalize='off' size='19'>\n")."</label>","<input type='submit' value='".lang(31)."'".($f?" class='hidden'":"").">\n";foreach(["import","sql","schema","dump","privileges"]as$X){if(isset($_GET[$X])){echo
input_hidden($X);break;}}echo"</p></form>\n";}function
menuActions(array$ia,$Ng){return$ia;}function
tablesPrint(array$U){echo"<ul id='tables'".on('mouseover','menuOver').on('mouseout','menuOut').">";foreach($U
as$S=>$Q){$S="$S";$A=adminer()->tableName($Q);if($A!=""&&!$Q["dependent"])echo'<li><a href="'.h(ME).'select='.url_escape($S).'"'.bold($_GET["select"]==$S||$_GET["edit"]==$S,"select hover")." title='".lang(48)."'>".lang(13)."</a> ",(support("table")||support("indexes")?'<a href="'.h(ME).'table='.url_escape($S).'"'.bold(in_array($S,[$_GET["table"],$_GET["create"],$_GET["indexes"],$_GET["foreign"],$_GET["trigger"],$_GET["check"],$_GET["view"]]),(is_view($Q)?"view":"structure"))." title='".lang(49)."'>$A</a>":"<span>$A</span>")."\n";}echo"</ul>\n";}function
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
__construct($Gi){$Hc=SqlDriver::$drivers;$Be=" href='https://www.adminer.org/plugins/#use'".target_blank();if($Gi===null){$Gi=[];$Pa="adminer-plugins";if(is_dir($Pa)){foreach(glob("$Pa/*.php")as$l){$Hd=SqlDriver::$drivers;$this->includeOnce($l);foreach(array_diff_key(SqlDriver::$drivers,$Hd)as$r=>$A)$this->driverFiles[$r]=$l;}}if(file_exists("$Pa.php")){$We=$this->includeOnce("$Pa.php");if(is_array($We)){foreach($We
as$v=>$Di)$Gi[is_object($Di)?get_class($Di):$v]=$Di;}else$this->error
.=lang(90,"<b>$Pa.php</b>",$Be)."<br>";}foreach(get_declared_classes()as$pb){if(!$Gi[$pb]&&(preg_match('~^Adminer\w~i',$pb)||is_subclass_of($pb,'Adminer\Plugin'))){$tj=new
\ReflectionClass($pb);$Fb=$tj->getConstructor();if($Fb&&$Fb->getNumberOfRequiredParameters())$this->error
.=lang(91,$Be,"<b>$pb</b>","<b>$Pa.php</b>")."<br>";else$Gi[$pb]=new$pb;}}}$mf=array_filter($Gi,function($Di){return!is_object($Di);});if($mf){$this->error
.=lang(92,$Be)."<br>";$Gi=array_diff_key($Gi,$mf);}$el=get_setting("plugins","adminer_config");foreach($Gi
as$v=>$Di){if($Di
instanceof
Plugin&&$Di::$optional){$Rk=idx($el,get_class($Di));if($Rk!==null?!$Rk:!$Di->enabled){$this->disabled[]=$Di;unset($Gi[$v]);}}}$this->drivers=array_diff_key(SqlDriver::$drivers,$Hc);$this->plugins=$Gi;$la=new
Adminer;$Gi[]=$la;$tj=new
\ReflectionObject($la);foreach($tj->getMethods()as$Kg){foreach($Gi
as$Di){$A=$Kg->getName();if(method_exists($Di,$A))$this->hooks[$A][]=$Di;}}}function
includeOnce($l){return
include_once"./$l";}static
function
pluginName($Di){return
preg_replace('~^ Adminer\\\\? ~','',preg_replace('~[A-Z]~',' $0',get_class($Di)));}static
function
describe($Di){$qc=(method_exists($Di,'description')?$Di->description():"");if(!$qc){$tj=new
\ReflectionObject($Di);if(preg_match('~^/[\s*]+(.+?)(?:\s*\*/)?$~m',$tj->getDocComment(),$_))$qc=$_[1];}$Xj=(method_exists($Di,'screenshot')?$Di->screenshot():"");return
h($qc).($Xj?($qc?" ":"")."(<a href='".h($Xj)."'".target_blank().">".lang(93)."</a>)":"");}static
function
checksum($l){$Gd=str_replace("\r","",file_get_contents($l));$Gd=preg_replace('~\n\tprotected \$translations = array\(.*?\n\t\);~s','',$Gd);return
dechex(crc32($Gd));}function
checksums(){$Id=array_values($this->driverFiles);foreach($this->plugins
as$Di){$tj=new
\ReflectionObject($Di);$Id[]=$tj->getFileName();}$I=[];foreach($Id
as$l)$I[basename($l,'.php')]=self::checksum($l);return$I;}static
function
officialChecksums(){return['adminer.js'=>'a0599090','backward-keys'=>'1c017d59','before-unload'=>'9674d220','config'=>'bd5d79e5','dark-switcher'=>'8c201319','database-hide'=>'e304a899','designs'=>'c0a56b18','donation'=>'365aa745','dump-alter'=>'896b579e','dump-bz2'=>'c0d6de78','dump-date'=>'512aad63','dump-json'=>'f8aa6b99','dump-xml'=>'aedd2d3a','dump-zip'=>'96882e78','edit-foreign'=>'d04a0ac8','edit-textarea'=>'a178d7d9','editor-setup'=>'a7dc3a37','editor-views'=>'5c12b185','enum-option'=>'e9005cb0','file-upload'=>'c73ea1dd','foreign-system'=>'634ce119','frames'=>'b0e1d11a','highlight-codemirror'=>'ada4b569','highlight-monaco'=>'95cf93b3','highlight-prism'=>'19933b19','import-csv'=>'ecdf0092','login-ip'=>'57ce81f5','login-otp'=>'d8ae9ea2','login-passkey'=>'c14ec766','login-password-less'=>'e150daac','login-reverse-proxy'=>'24558ea2','login-servers'=>'3bf04d85','login-ssl'=>'c49b04dc','login-table'=>'f3b6e8e','menu-links'=>'55b9b15c','name-patterns'=>'84c10d09','remote-color'=>'c5e74631','row-numbers'=>'aed57871','select-email'=>'c33a2661','select-expression'=>'d743138e','select-foreign'=>'2c6bb6c3','select-image'=>'19dd2499','slugify'=>'7b422f0e','sql-gemini'=>'d65d01df','sql-log'=>'b9aa4ea6','sql-url-length'=>'cd70f1a0','table-indexes-structure'=>'e0b1433','table-structure'=>'f71ec61b','tables-filter'=>'2729bf7','timeout'=>'9e9bce60','version-github'=>'627cadf9','version-noverify'=>'966937e9','clickhouse'=>'86349dfc','elastic'=>'bd58c6f1','firebird'=>'43b76aae','igdb'=>'f5829009','imap'=>'bf453795','mongo'=>'5ba1893c','redis'=>'5ffa6741','simpledb'=>'b32161b0',];}function
__call($A,array$ji){$_a=[];foreach($ji
as$v=>$X)$_a[]=&$ji[$v];$I=null;foreach($this->hooks[$A]as$Di){$Y=call_user_func_array([$Di,$A],$_a);if($Y!==null){if(!self::$append[$A])return$Y;$I=$Y+(array)$I;}}return$I;}}abstract
class
Plugin{static$optional=false;var$enabled=true;protected$translations=[];function
disable(){$this->enabled=false;return$this;}function
description(){return$this->lang('');}function
screenshot(){return"";}protected
function
lang($s,$rh=null){$_a=func_get_args();$_a[0]=idx($this->translations[LANG],$s)?:$s;return
call_user_func_array('Adminer\lang_format',$_a);}}class
Password{private$password_hash;private$password_matches=null;function
__construct($vi){$this->password_hash=$vi;}function
description(){return
lang(94);}function
credentials(){$E=get_password();return[SERVER,$_GET["username"],($this->passwordMatches($E)&&!password_required()?"":$E)];}function
login($gg,#[\SensitiveParameter]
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
attach(array$N,$Dm,#[\SensitiveParameter]
$E){mysqli_report(MYSQLI_REPORT_OFF);$Hi=$N["port"];$Wc=("$N[host]$Hi$N[socket]"=="");$Qk=adminer()->connectSsl();$_m=($Qk&&($Qk['key']||$Qk['cert']||$Qk['ca']||isset($Qk['verify'])));if($_m)$this->ssl_set($Qk['key'],$Qk['cert'],$Qk['ca'],'','');$I=@$this->real_connect((!$Wc?$N["host"]:ini_get("mysqli.default_host")),(!$Wc||$Dm!=""?$Dm:ini_get("mysqli.default_user")),(!$Wc||$Dm.$E!=""?$E:ini_get("mysqli.default_pw")),null,($Hi!=""?intval($Hi):ini_get("mysqli.default_port")),($Hi!=""?null:$N["socket"]),($_m?($Qk['verify']!==false?MYSQLI_CLIENT_SSL:64):0));$this->options(MYSQLI_OPT_LOCAL_INFILE,0);return($I?'':$this->error);}function
set_charset($fb){if($this->send_charset($fb))return
true;$this->send_charset('utf8');return$this->query("SET NAMES $fb");}private
function
send_charset($fb){return
adminer()->executeQuery("SET NAMES $fb",function()use($fb){return
parent::set_charset($fb);});}function
select_db($bc){return
adminer()->executeQuery("USE ".idf_escape($bc),function()use($bc){return
parent::select_db($bc);});}function
query($G,$Fj=MYSQLI_STORE_RESULT){return
adminer()->executeQuery($G,function()use($G,$Fj){return
parent::query($G,$Fj);});}function
multi_query($G){return
adminer()->executeQuery($G,function()use($G){return
parent::multi_query($G);});}function
next_result(){return
self::more_results()&&(parent::next_result()||$this->errno);}function
quote($R){return"'".$this->escape_string($R)."'";}function
inTransaction(){return
false;}function
begin(){return(method_exists($this,'begin_transaction')?adminer()->executeQuery("BEGIN",function(){return$this->begin_transaction();}):!!$this->query("BEGIN"));}function
commit($Nd=0,$A=null){return
adminer()->executeQuery("COMMIT",function(){return
parent::commit();});}function
rollback($Nd=0,$A=null){return
adminer()->executeQuery("ROLLBACK",function(){return
parent::rollback();});}}}elseif(extension_loaded("mysql")&&!((ini_bool("sql.safe_mode")||ini_bool("mysql.allow_local_infile"))&&extension_loaded("pdo_mysql"))){class
Db
extends
SqlDb{private$link;function
attach(array$N,$Dm,#[\SensitiveParameter]
$E){if(ini_bool("mysql.allow_local_infile"))return
lang(95,"'mysql.allow_local_infile'","MySQLi","PDO_MySQL");$Hi="$N[port]$N[socket]";$A=$N["host"].($Hi!=""?":$Hi":"");$this->link=@mysql_connect(($A!=""?$A:ini_get("mysql.default_host")),($A.$Dm!=""?$Dm:ini_get("mysql.default_user")),($A.$Dm.$E!=""?$E:ini_get("mysql.default_password")),true,131072);if(!$this->link)return
mysql_error();$this->server_info=mysql_get_server_info($this->link);return'';}function
set_charset($fb){return$this->send_charset($fb)||$this->send_charset('utf8');}private
function
send_charset($fb){return
adminer()->executeQuery("SET NAMES $fb",function()use($fb){return
mysql_set_charset($fb,$this->link);});}function
quote($R){return"'".mysql_real_escape_string($R,$this->link)."'";}function
select_db($bc){return
adminer()->executeQuery("USE ".idf_escape($bc),function()use($bc){return
mysql_select_db($bc,$this->link);});}function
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
attach(array$N,$Dm,#[\SensitiveParameter]
$E){$B=[\PDO::MYSQL_ATTR_LOCAL_INFILE=>false];if(isset($_GET["select"]))$B[1012]=false;$Qk=adminer()->connectSsl();if($Qk){if($Qk['key'])$B[\PDO::MYSQL_ATTR_SSL_KEY]=$Qk['key'];if($Qk['cert'])$B[\PDO::MYSQL_ATTR_SSL_CERT]=$Qk['cert'];if($Qk['ca'])$B[\PDO::MYSQL_ATTR_SSL_CA]=$Qk['ca'];if(isset($Qk['verify']))$B[\PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT]=$Qk['verify'];}$Ie=$N["host"];$Hi=$N["port"];$Ak=$N["socket"];return$this->dsn("mysql:charset=utf8".($Ie!=""?";host=$Ie":'').($Hi!=""?";port=$Hi":($Ak!=""?";unix_socket=$Ak":"")),$Dm,$E,$B);}function
set_charset($fb){return$this->query("SET NAMES $fb");}function
select_db($bc){return$this->query("USE ".idf_escape($bc));}function
query($G,$hm=false){$this->pdo->setAttribute(\PDO::MYSQL_ATTR_USE_BUFFERED_QUERY,!$hm);return
parent::query($G,$hm);}}}class
Driver
extends
SqlDriver{static$extensions=["MySQLi","MySQL","PDO_MySQL"];static$jush="sql";static$serverSocket=true;var$unsigned=["unsigned","zerofill","unsigned zerofill"];var$functions=["char_length","date","from_unixtime","lower","round","floor","ceil","sec_to_time","time_to_sec","upper"];var$grouping=["avg","count","count distinct","group_concat","max","min","sum"];var$partitionBy=["HASH","LINEAR HASH","KEY","LINEAR KEY","RANGE","LIST"];function
operators($il){return["=","<",">","<=",">=","!=","&","LIKE","LIKE %%","REGEXP","IN","BETWEEN","FIND_IN_SET","IS NULL","NOT LIKE","NOT REGEXP","NOT IN","IS NOT NULL","SQL"];}static
function
connect($N,$Dm,#[\SensitiveParameter]
$E){$e=parent::connect($N,$Dm,$E);if(is_string($e)){if(function_exists('iconv')&&!is_utf8($e)&&strlen($Sj=iconv("windows-1252","utf-8//IGNORE",$e))>strlen($e))$e=$Sj;return$e;}$e->set_charset(charset($e));$e->query("SET sql_quote_show_create = 1, autocommit = 1");$e->flavor=(preg_match('~MariaDB~',$e->server_info)?'maria':'mysql');add_driver(DRIVER,($e->flavor=='maria'?"MariaDB":"MySQL"));return$e;}function
__construct(Db$e){parent::__construct($e);$this->types=[lang(96)=>["tinyint"=>3,"smallint"=>5,"mediumint"=>8,"int"=>10,"bigint"=>20,"decimal"=>66,"float"=>12,"double"=>21],lang(97)=>["date"=>10,"datetime"=>19,"timestamp"=>19,"time"=>10,"year"=>4],lang(98)=>["char"=>255,"varchar"=>65535,"tinytext"=>255,"text"=>65535,"mediumtext"=>16777215,"longtext"=>4294967295],lang(99)=>["enum"=>65535,"set"=>64],lang(100)=>["bit"=>20,"binary"=>255,"varbinary"=>65535,"tinyblob"=>255,"blob"=>65535,"mediumblob"=>16777215,"longblob"=>4294967295],lang(101)=>["geometry"=>0,"point"=>0,"linestring"=>0,"polygon"=>0,"multipoint"=>0,"multilinestring"=>0,"multipolygon"=>0,"geometrycollection"=>0],];$this->insertFunctions=["char"=>"md5/sha1/password/encrypt/uuid","binary"=>"md5/sha1","date|time"=>"now",];$this->editFunctions=[number_type()=>"+/-","date"=>"+ interval/- interval","time"=>"addtime/subtime","char|text"=>"concat",];if(min_version('5.7.8',10.2,$e))$this->types[lang(98)]["json"]=4294967295;if(min_version('',10.7,$e)){$this->types[lang(98)]["uuid"]=128;$this->insertFunctions['uuid']='uuid';}if(min_version('',10.5,$e)){$this->types[lang(102)]["inet6"]=39;if(min_version('','10.10',$e))$this->types[lang(102)]["inet4"]=15;}if(min_version(9,11.7,$e))$this->types[lang(96)]["vector"]=16383;if(min_version(5.7,10.2,$e))$this->generated=["STORED","VIRTUAL"];}function
unconvertFunction(array$j){return(preg_match("~binary~",$j["type"])?"<code class='jush-sql'>UNHEX</code>":($j["type"]=="bit"?doc_link(['sql'=>'bit-value-literals.html'],"<code>b''</code>"):($j["type"]=="vector"?"<code class='jush-sql'>".($this->conn->flavor=='maria'?"VEC_FromText":"STRING_TO_VECTOR")."</code>":(preg_match("~geom|point|linestring|polygon~",$j["type"])?"<code class='jush-sql' title='SRID=4326;POINT(1 2)'>".(min_version(8)?"ST_":"")."GeomFromText</code>":""))));}function
insert($S,array$O){return($O?parent::insert($S,$O):queries("INSERT INTO ".table($S)." ()\nVALUES ()"));}function
insertUpdate($S,array$K,array$Ti){$d=array_keys(reset($K));$Pi="INSERT INTO ".table($S)." (".implode(", ",$d).") VALUES\n";$Jm=[];foreach($d
as$v)$Jm[$v]="$v = VALUES($v)";$al="\nON DUPLICATE KEY UPDATE ".implode(", ",$Jm);$Jm=[];$w=0;foreach($K
as$O){$Y="(".implode(", ",$O).")";if($Jm&&(strlen($Pi)+$w+strlen($Y)+strlen($al)>1e6)){if(!queries($Pi.implode(",\n",$Jm).$al))return
false;$Jm=[];$w=0;}$Jm[]=$Y;$w+=strlen($Y)+2;}return
queries($Pi.implode(",\n",$Jm).$al);}function
slowQuery($G,$Hl){if(min_version('5.7.8','10.1.2')){if($this->conn->flavor=='maria')return"SET STATEMENT max_statement_time=$Hl FOR $G";elseif(preg_match('~^(SELECT\b)(.+)~is',$G,$_))return"$_[1] /*+ MAX_EXECUTION_TIME(".($Hl*1000).") */ $_[2]";}}function
convertColumn($s,array$j){if(preg_match("~binary~",$j["type"]))return"HEX($s)";if($j["type"]=="bit")return"BIN($s + 0)";if($j["type"]=="vector")return($this->conn->flavor=='maria'?"VEC_ToText":"VECTOR_TO_STRING")."($s)";if(preg_match("~geom|point|linestring|polygon~",$j["type"])){$Pi=(min_version(8)?"ST_":"");$Pk=$Pi."SRID($s)";return"CONCAT(IF($Pk, CONCAT('SRID=', $Pk, ';'), ''), $Pi"."AsWKT($s))";}return"";}function
convertSearch($s,array$X,array$j){return($this->convertColumn($s,$j)?:(preg_match('~'.text_type().'~',$j["type"])&&!preg_match("~^utf8~",$j["collation"])&&preg_match('~[\x80-\xFF]~',$X['val'])?"CONVERT($s USING ".charset($this->conn).")":$s));}function
typeName(\stdClass$j){$A=parent::typeName($j);if($A!=""){$gm=["TINY"=>"tinyint","SHORT"=>"smallint","LONG"=>"int","INT24"=>"mediumint","LONGLONG"=>"bigint","NEWDECIMAL"=>"decimal","VAR_STRING"=>"varchar","STRING"=>"char",];return
idx($gm,$A,strtolower($A));}$gm=["decimal","tinyint","smallint","int","float","double",7=>"timestamp","bigint","mediumint","date","time","datetime","year",15=>"varchar","bit",242=>"vector",245=>"json","decimal","enum","set","tinytext","mediumtext","longtext","text","varchar","char","geometry",];$I=idx($gm,$j->type,"");return($j->charsetnr==63?str_replace(["text","varchar","char"],["blob","varbinary","binary"],$I):$I);}function
quoteBinary($Sj){return"X".q(bin2hex($Sj));}function
md5($c,array$j){if(is_blob($j)||preg_match('~'.text_type().'~',$j["type"]))return"MD5(".(is_blob($j)||preg_match("~^utf8~",$j["collation"])?$c:"CONVERT($c USING ".charset($this->conn).")").")";}function
warnings(){$H=$this->conn->query("SHOW WARNINGS");if($H&&$H->num_rows){ob_start();print_select_result($H);return
ob_get_clean();}}function
errorLine($G){return(preg_match('~ at line (\d+)$~',$this->conn->error,$_)?(int)$_[1]:0);}function
tableHelp($A,$wf=false){$ig=($this->conn->flavor=='maria');if(information_schema(DB))return
strtolower(str_replace("_","-",DB)."-".($ig?"$A-table/":str_replace("_","-",$A)."-table.html"));if(DB=="sys")return($ig?"sys-schema/":strtolower("sys-".str_replace("_","-",preg_replace('~^x\$~','',$A)).".html"));if(DB=="mysql")return($ig?"mysql$A-table/":"system-schema.html");}function
partitionsInfo($S){$Yd="FROM information_schema.PARTITIONS WHERE TABLE_SCHEMA = ".q(DB)." AND TABLE_NAME = ".q($S);$H=$this->conn->query("SELECT PARTITION_METHOD, PARTITION_EXPRESSION, PARTITION_ORDINAL_POSITION $Yd ORDER BY PARTITION_ORDINAL_POSITION DESC LIMIT 1");$J=($H?$H->fetch_row():null);if(!$J)return[];$I=[];list($I["partition_by"],$I["partition"],$I["partitions"])=$J;$ri=get_key_vals("SELECT PARTITION_NAME, PARTITION_DESCRIPTION $Yd AND PARTITION_NAME != '' ORDER BY PARTITION_ORDINAL_POSITION");$I["partition_names"]=array_keys($ri);$I["partition_values"]=array_values($ri);return$I;}function
checkConstraints($S){$I=parent::checkConstraints($S);return($this->conn->flavor=='maria'?$I:array_map('stripslashes',$I));}function
hasCStyleEscapes(){static$Xa;if($Xa===null){$Lk=get_val("SHOW VARIABLES LIKE 'sql_mode'",1,$this->conn);$Xa=(strpos($Lk,'NO_BACKSLASH_ESCAPES')===false);}return$Xa;}function
hasEstimatedRows(){return
true;}function
isSystem($g,$L=""){return
information_schema($g,$L)||in_array($g,["mysql","sys"]);}function
lineComment(){return"#|-- ";}function
blockComment(){return'/\*(?!'.($this->conn->flavor=='maria'?'M?':'').'(?:!|\z))';}function
quoteStart(){return"`|".parent::quoteStart();}function
quoteEnd($P){return($P=='`'?'`':parent::quoteEnd($P));}function
engines(){$I=[];foreach(get_rows("SHOW ENGINES")as$J){if(preg_match("~YES|DEFAULT~",$J["Support"]))$I[]=$J["Engine"];}return$I;}function
indexAlgorithms(array$il){return(preg_match('~^(MEMORY|NDB)$~',$il["Engine"])?["HASH","BTREE"]:[]);}}function
idf_escape($s){return"`".str_replace("`","``",$s)."`";}function
table($s){return
idf_escape($s);}function
get_databases($Pd){$I=get_session("dbs");if($I===null){$G="SELECT SCHEMA_NAME FROM information_schema.SCHEMATA ORDER BY SCHEMA_NAME";$P=microtime(true);$I=($Pd?slow_query($G):get_vals($G));if(microtime(true)-$P>0.1){restart_session();set_session("dbs",$I);stop_session();}}return$I;}function
limit($G,$Z,$x,$yh=0,$kk=" "){return" $G$Z".($x?$kk."LIMIT $x".($yh?" OFFSET $yh":""):"");}function
limit1($S,$G,$Z,$kk="\n"){return
limit($G,$Z,1,0,$kk);}function
db_collation($g,array$ub){static$I;if($I===null)$I=get_key_vals("SELECT SCHEMA_NAME, DEFAULT_COLLATION_NAME FROM information_schema.SCHEMATA");return$I[$g];}function
logged_user(){return
get_val("SELECT CURRENT_USER()");}function
tables_list(){return
get_key_vals("SELECT TABLE_NAME, TABLE_TYPE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ORDER BY TABLE_NAME");}function
count_tables(array$f){$I=[];foreach($f
as$g)$I[$g]=count(get_vals("SHOW TABLES IN ".idf_escape($g)));return$I;}function
table_status($A="",$_d=false){$I=[];$G="SELECT ENGINE AS Engine, TABLE_NAME AS Name, TABLE_COMMENT AS Comment FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ".($A!=""?"AND TABLE_NAME = ".q($A):"ORDER BY Name");$L=[];foreach(($_d?[]:get_rows($G))as$J)$L[$J["Name"]]=$J;$Si=null;foreach(get_rows($_d?$G:"SHOW TABLE STATUS".($A!=""?" LIKE ".q(addcslashes($A,"%_\\")):""))as$J){$ai=idx($L,$J["Name"]);if($ai){if($J["Comment"]!==$ai["Comment"]&&$J["Comment"]!==$Si)$J["Error"]=$J["Comment"];$Si=$J["Comment"];$J["Comment"]=$ai["Comment"];$J["Engine"]=$ai["Engine"];}if($J["Engine"]=="InnoDB")$J["Comment"]=preg_replace('~(?:(.+); )?InnoDB free: .*~','\1',$J["Comment"]);if(!isset($J["Engine"]))$J["Comment"]="";if($A!="")$J["Name"]=$A;$I[$J["Name"]]=$J;}return$I;}function
is_view(array$T){return$T["Engine"]===null;}function
fk_support(array$T){return
preg_match('~InnoDB|IBMDB2I'.(min_version(5.6)?'|NDB':'').'~i',$T["Engine"]);}function
parse_type($ae){preg_match('~^([^( ]+)(?:\((.+)\))?( unsigned)?( zerofill)?$~',$ae,$_);return[$_[1],$_[2],ltrim($_[3].$_[4])];}function
fields($S){$ig=(connection()->flavor=='maria');$I=[];foreach(get_rows("SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ".q($S)." ORDER BY ORDINAL_POSITION")as$J){$j=$J["COLUMN_NAME"];$V=$J["COLUMN_TYPE"];$fe=$J["GENERATION_EXPRESSION"];$xd=$J["EXTRA"];preg_match('~^(VIRTUAL|PERSISTENT|STORED)~',$xd,$ee);list($fm,$w,$om)=parse_type($V);$h=$J["COLUMN_DEFAULT"];$jc=false;if($h!=""){$kj=$ig;if($ig)$jc=!preg_match("~^('(?:[^'\\\\]|\\\\.|'')*'|NULL|[-+]?[\\d.]+)$~s",$h);elseif(preg_match('~text|json~',$fm)||preg_match('~\bDEFAULT_GENERATED\b~',$xd)){$h=stripslashes($h);$kj=preg_match("~^(_\\w+)?('(?:[^'\\\\]|\\\\.|'')*')$~s",$h,$_);if($kj)$h=$_[2];else$jc=true;}elseif(preg_match("~^[bx]'[\\da-f]*'$~i",$h))$jc=true;if($kj)$h=($h=="NULL"?null:(preg_match("~^'.*'$~s",$h)?stripslashes(idf_unescape($h)):$h));if(preg_match('~binary~',$fm)&&preg_match("~^(?:0x(\\w*)|x'(\\w*)')$~",$h,$_)){$h=pack("H*",$_[1].idx($_,2));$jc=false;}}$I[$j]=["field"=>$j,"full_type"=>$V,"type"=>$fm,"length"=>$w,"unsigned"=>$om,"default"=>($ee?($ig?$fe:stripslashes($fe)):$h),"default_sql"=>(!$ee&&$jc),"null"=>($J["IS_NULLABLE"]=="YES"),"auto_increment"=>($xd=="auto_increment"),"on_update"=>(preg_match('~\bon update current_timestamp\b~i',$xd)?"CURRENT_TIMESTAMP":""),"collation"=>$J["COLLATION_NAME"],"privileges"=>array_flip(explode(",","$J[PRIVILEGES],where,order")),"comment"=>$J["COLUMN_COMMENT"],"primary"=>($J["COLUMN_KEY"]=="PRI"),"generated"=>($ee[1]=="PERSISTENT"?"STORED":$ee[1]),"srid"=>$J["SRS_ID"],];}return$I;}function
indexes($S,$Db=null){$I=[];foreach(get_rows("SHOW INDEX FROM ".table($S),$Db)as$J){$A=$J["Key_name"];$I[$A]["type"]=($A=="PRIMARY"?"PRIMARY":($J["Index_type"]=="FULLTEXT"?"FULLTEXT":($J["Non_unique"]?(preg_match('~^(SPATIAL|VECTOR)$~',$J["Index_type"])?$J["Index_type"]:"INDEX"):"UNIQUE")));$I[$A]["columns"][]=$J["Column_name"];$I[$A]["lengths"][]=($J["Index_type"]=="SPATIAL"?null:$J["Sub_part"]);$I[$A]["descs"][]=null;$I[$A]["algorithm"]=$J["Index_type"];}return$I;}function
foreign_keys($S){static$zi='(?:`(?:[^`]|``)+`|"(?:[^"]|"")+")';$I=[];$Pb=get_val("SHOW CREATE TABLE ".table($S),1);if($Pb){preg_match_all("~CONSTRAINT ($zi) FOREIGN KEY ?\\(((?:$zi,? ?)+)\\) REFERENCES ($zi)(?:\\.($zi))? \\(((?:$zi,? ?)+)\\)(?: ON DELETE (".driver()->onActions."))?(?: ON UPDATE (".driver()->onActions."))?~",$Pb,$kg,PREG_SET_ORDER);foreach($kg
as$_){preg_match_all("~$zi~",$_[2],$Ek);preg_match_all("~$zi~",$_[5],$xl);$I[idf_unescape($_[1])]=["db"=>idf_unescape($_[4]!=""?$_[3]:$_[4]),"table"=>idf_unescape($_[4]!=""?$_[4]:$_[3]),"source"=>array_map('Adminer\idf_unescape',$Ek[0]),"target"=>array_map('Adminer\idf_unescape',$xl[0]),"on_delete"=>($_[6]?:"RESTRICT"),"on_update"=>($_[7]?:"RESTRICT"),];}}return$I;}function
view($A){return["select"=>preg_replace('~^(?:[^`]|`[^`]*`)*\s+AS\s+~isU','',get_val("SHOW CREATE VIEW ".table($A),1))];}function
collations(){$I=[];foreach(get_rows("SHOW COLLATION")as$J)$I[$J["Charset"]][]=$J["Collation"];ksort($I);foreach($I
as$v=>$X)sort($I[$v]);return$I;}function
information_schema($g,$L=""){return($g=="information_schema")||(min_version(5.5)&&$g=="performance_schema");}function
error(){return
h(preg_replace('~^You have an error.*syntax to use~U',"Syntax error",connection()->error));}function
create_database($g,$tb){return
queries("CREATE DATABASE ".idf_escape($g).($tb?" COLLATE ".q($tb):""));}function
drop_databases(array$f){$I=apply_queries("DROP DATABASE",$f,'Adminer\idf_escape');restart_session();set_session("dbs",null);return$I;}function
rename_database($A,$tb){$I=false;if(create_database($A,$tb)){$U=[];$Om=[];foreach(tables_list()as$S=>$V){if($V=='VIEW')$Om[]=$S;else$U[]=$S;}$I=(!$U&&!$Om)||move_tables($U,$Om,$A);drop_databases($I?[DB]:[]);}return$I;}function
auto_increment(){$Ga=" PRIMARY KEY";if($_GET["create"]!=""&&$_POST["auto_increment_col"]){foreach(indexes($_GET["create"])as$t){if(in_array($_POST["fields"][$_POST["auto_increment_col"]]["orig"],$t["columns"],true)){$Ga="";break;}if($t["type"]=="PRIMARY")$Ga=" UNIQUE";}}return" AUTO_INCREMENT$Ga";}function
alter_table($S,$A,array$k,array$Rd,$yb,$Zc,$tb,$Fa,$qi){$va=[];foreach($k
as$j){if($j[1]){$h=$j[1][3];if(preg_match('~ GENERATED~',$h)){$j[1][3]=(connection()->flavor=='maria'?"":$j[1][2]);$j[1][2]=$h;}$va[]=($S!=""?($j[0]!=""?"CHANGE ".idf_escape($j[0]):"ADD"):" ")." ".implode($j[1]).($S!=""?$j[2]:"");}else$va[]="DROP ".idf_escape($j[0]);}$va=array_merge($va,$Rd);$Q=($yb!==null?" COMMENT=".q($yb):"").($Zc?" ENGINE=".q($Zc):"").($tb?" COLLATE ".q($tb):"").($Fa!=""?" AUTO_INCREMENT=$Fa":"");if($qi){$ri=[];if($qi["partition_by"]=='RANGE'||$qi["partition_by"]=='LIST'){foreach($qi["partition_names"]as$v=>$X){$Y=$qi["partition_values"][$v];$ri[]="\n  PARTITION ".idf_escape($X)." VALUES ".($qi["partition_by"]=='RANGE'?"LESS THAN":"IN").($Y!=""?" ($Y)":" MAXVALUE");}}$Q
.="\nPARTITION BY $qi[partition_by]($qi[partition])";if($ri)$Q
.=" (".implode(",",$ri)."\n)";elseif($qi["partitions"])$Q
.=" PARTITIONS ".(+$qi["partitions"]);}elseif($qi===null)$Q
.="\nREMOVE PARTITIONING";if($S=="")return
queries("CREATE TABLE ".table($A)." (\n".implode(",\n",$va)."\n)$Q");if($S!=$A)$va[]="RENAME TO ".table($A);if($Q)$va[]=ltrim($Q);return($va?queries("ALTER TABLE ".table($S)."\n".implode(",\n",$va)):true);}function
alter_indexes($S,$va){$db=[];foreach($va
as$X)$db[]=($X[2]=="DROP"?"\nDROP INDEX ".idf_escape($X[1]):"\nADD $X[0] ".($X[0]=="PRIMARY"?"KEY ":"").($X[1]!=""?idf_escape($X[1])." ":"")."(".implode(", ",$X[2]).")");return
queries("ALTER TABLE ".table($S).implode(",",$db));}function
truncate_tables(array$U){return
apply_queries("TRUNCATE TABLE",$U);}function
drop_views(array$Om){return
queries("DROP VIEW ".implode(", ",array_map('Adminer\table',$Om)));}function
drop_tables(array$U){return
queries("DROP TABLE ".implode(", ",array_map('Adminer\table',$U)));}function
move_tables(array$U,array$Om,$xl){$zj=[];foreach($U
as$S)$zj[]=table($S)." TO ".idf_escape($xl).".".table($S);if(!$zj||queries("RENAME TABLE ".implode(", ",$zj))){$nc=[];foreach($Om
as$S)$nc[table($S)]=view($S);connection()->select_db($xl);$g=idf_escape(DB);foreach($nc
as$A=>$Nm){if(!queries("CREATE VIEW $A AS ".str_replace(" $g."," ",$Nm["select"]))||!queries("DROP VIEW $g.$A"))return
false;}return
true;}return
false;}function
copy_tables(array$U,array$Om,$xl){queries("SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO'");foreach($U
as$S){$A=($xl==DB?table("copy_$S"):idf_escape($xl).".".table($S));if(($_POST["overwrite"]&&!queries("\nDROP TABLE IF EXISTS $A"))||!queries("CREATE TABLE $A LIKE ".table($S))||!queries("INSERT INTO $A SELECT * FROM ".table($S)))return
false;foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")))as$J){$Xl=$J["Trigger"];list($jd,$th)=trigger_event($J);if(!queries("CREATE TRIGGER ".($xl==DB?idf_escape("copy_$Xl"):idf_escape($xl).".".idf_escape($Xl))." $J[Timing] $jd".($th!=""?" $th":"")." ON $A FOR EACH ROW\n$J[Statement];"))return
false;}}foreach($Om
as$S){$A=($xl==DB?table("copy_$S"):idf_escape($xl).".".table($S));$Nm=view($S);if(($_POST["overwrite"]&&!queries("DROP VIEW IF EXISTS $A"))||!queries("CREATE VIEW $A AS $Nm[select]"))return
false;}return
true;}function
trigger_event(array$J){$ld=explode(",",$J["Event"]);$I=[];foreach(["DELETE","INSERT","UPDATE"]as$jd){if(in_array($jd,$ld))$I[]=$jd;}$I=implode(" OR ",$I);if(in_array("UPDATE",$ld)&&min_version('','12.0.1')&&preg_match('~\s(?:BEFORE|AFTER)\s+(.+?)\s+ON\s~is',get_val("SHOW CREATE TRIGGER ".idf_escape($J["Trigger"]),2),$_)&&preg_match('~\bOF\s+(.+)~is',$_[1],$th))return["$I OF",$th[1]];return[$I,""];}function
trigger($A,$S){if($A=="")return[];$K=get_rows("SHOW TRIGGERS WHERE `Trigger` = ".q($A));$I=reset($K);if($I)list($I["Event"],$I["Of"])=trigger_event($I);return($I?:[]);}function
triggers($S){$I=[];foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")))as$J){list($jd)=trigger_event($J);$I[$J["Trigger"]]=[$J["Timing"],$jd];}return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER"],"Event"=>(min_version('','12.0.1')?["INSERT","UPDATE","UPDATE OF","DELETE","INSERT OR UPDATE","INSERT OR UPDATE OF","DELETE OR INSERT","DELETE OR UPDATE","DELETE OR UPDATE OF","DELETE OR INSERT OR UPDATE","DELETE OR INSERT OR UPDATE OF",]:["INSERT","UPDATE","DELETE"]),"Type"=>["FOR EACH ROW"],];}function
routine($A,$V){$K=get_rows("SELECT PARAMETER_NAME, DTD_IDENTIFIER, PARAMETER_MODE, COLLATION_NAME".(support("routine_default")?", PARAMETER_DEFAULT":"")."
FROM information_schema.PARAMETERS
WHERE SPECIFIC_SCHEMA = DATABASE() AND ROUTINE_TYPE = '$V' AND SPECIFIC_NAME = ".q($A)."
ORDER BY ORDINAL_POSITION");$k=[];foreach($K
as$J){$ae=$J["DTD_IDENTIFIER"];list($fm,$w,$om)=parse_type($ae);$k[]=["field"=>$J["PARAMETER_NAME"],"type"=>$fm,"length"=>$w,"unsigned"=>$om,"null"=>true,"full_type"=>$ae,"inout"=>($V=="FUNCTION"?"":$J["PARAMETER_MODE"]),"collation"=>$J["COLLATION_NAME"],"default"=>$J["PARAMETER_DEFAULT"],];}$I=connection()->query("SELECT
	ROUTINE_COMMENT comment,
	ROUTINE_DEFINITION definition,
	LOWER(EXTERNAL_LANGUAGE) language,
	IF(DEFINER = CURRENT_USER(), '', DEFINER) definer,
	IF(IS_DETERMINISTIC = 'YES', 'DETERMINISTIC', 'NOT DETERMINISTIC') is_deterministic,
	SQL_DATA_ACCESS data_access,
	CONCAT('SQL SECURITY ', SECURITY_TYPE) security
FROM information_schema.ROUTINES
WHERE ROUTINE_SCHEMA = DATABASE() AND ROUTINE_TYPE = '$V' AND ROUTINE_NAME = ".q($A))->fetch_assoc();if(!$I)return[];if($I['language']!='javascript'&&preg_match('~^[^\'"]+(?=[\'"])~',$I['definition'],$_)){$Ob=get_val("SHOW CREATE $V ".idf_escape($A),2);$F=strpos($Ob,"\n$_[0]");if($F)$I['definition']=substr($Ob,$F+1);}$I['options']=["DEFINER"=>$I['definer'],"DETERMINISTIC"=>$I['is_deterministic'],"SQL_DATA_ACCESS"=>$I['data_access'],"SQL_SECURITY"=>$I['security'],"COMMENT"=>$I['comment'],];if($k&&$k[0]['field']=='')$I['returns']=array_shift($k);$I['fields']=$k;return$I;}function
routines(){return
get_rows("SELECT SPECIFIC_NAME, ROUTINE_NAME, ROUTINE_TYPE, DTD_IDENTIFIER FROM information_schema.ROUTINES WHERE ROUTINE_SCHEMA = DATABASE()");}function
routine_languages(){return(min_version(9,99)?["sql"=>"sql","javascript"=>"js"]:[]);}function
routine_options($Kj){return["DEFINER"=>[],"DETERMINISTIC"=>["NOT DETERMINISTIC","DETERMINISTIC"],"SQL_DATA_ACCESS"=>["CONTAINS SQL","NO SQL","READS SQL DATA","MODIFIES SQL DATA"],"SQL_SECURITY"=>["SQL SECURITY DEFINER","SQL SECURITY INVOKER"],"COMMENT"=>[],];}function
routine_id($A,array$J){return
idf_escape($A);}function
last_id($H){return
get_val("SELECT LAST_INSERT_ID()");}function
explain(Db$e,$G){return$e->query("EXPLAIN ".(min_version(5.7)?"":"PARTITIONS ").$G);}function
found_rows(array$T,array$Z){return($Z||$T["Engine"]!="InnoDB"?null:$T["Rows"]);}function
create_sql($S,$Fa,$Yk){$I=get_val("SHOW CREATE TABLE ".table($S),1);$I=preg_replace('~(?<=^CREATE TABLE )`(?:[^`]|``)+`~',addcslashes(table($S),'\\$'),$I);if(!$Fa)$I=preg_replace('~(\n\)[^\n]*?) AUTO_INCREMENT=\d+~','\1',$I);return$I;}function
truncate_sql($S){return"TRUNCATE ".table($S);}function
use_sql($bc,$Yk=""){$A=idf_escape($bc);$I="";if(preg_match('~CREATE~',$Yk)&&($Ob=get_val("SHOW CREATE DATABASE $A",1))){set_utf8mb4($Ob);if($Yk=="DROP+CREATE")$I="DROP DATABASE IF EXISTS $A;\n";$I
.="$Ob;\n";}return$I."USE $A";}function
trigger_sql($S){$I="";foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")),null,"-- ")as$J){list($J["Event"],$J["Of"])=trigger_event($J);$I
.="\n".create_trigger(" ON ".table($J["Table"]),$J+["Type"=>"FOR EACH ROW"]).";\n";}return$I;}function
show_variables(){return
get_rows("SHOW VARIABLES");}function
show_status(){return
get_rows("SHOW STATUS");}function
process_list(){return
get_rows("SHOW FULL PROCESSLIST");}function
convert_field(array$j){return
driver()->convertColumn(idf_escape($j["field"]),$j);}function
unconvert_field(array$j,$I){if(preg_match("~binary~",$j["type"]))$I="UNHEX($I)";if($j["type"]=="bit")$I="CONVERT(b$I, UNSIGNED)";if($j["type"]=="vector")$I=(connection()->flavor=='maria'?"VEC_FromText":"STRING_TO_VECTOR")."($I)";if(preg_match("~geom|point|linestring|polygon~",$j["type"])){$Pk=+$j["srid"];if(preg_match("~^'SRID=(\\d+);(.*)~is",$I,$_)){$Pk=$_[1];$I="'$_[2]";}$I=(min_version(8)?"ST_":"")."GeomFromText($I, $Pk)";}return$I;}function
support($Ad){return
preg_match('~^(comment|columns|copy|database|drop_col|dump|event|indexes|kill|privileges|move_col|procedure|processlist|routine|sql|status|table|trigger|variables|view'.(min_version(8)?'|descidx':'').(min_version('8.0.16','10.2.1')?'|check':'').(min_version(8,99)?'|fast_status':'').(min_version(99,'11.8')?'|routine_default':'').')$~',$Ad);}function
kill_process($r){return
queries("KILL ".number($r));}function
max_connections(){return
get_val("SELECT @@max_connections");}function
types($wd=false){return[];}function
type_values($r){return"";}function
type_definition($r){return["kind"=>"","definition"=>""];}function
schemas(){return[];}function
get_schema(){return"";}function
set_schema($L,$Db=null){return
true;}function
schema_comment($L){return"";}function
set_schema_comment($L,$yb){return
true;}}define('Adminer\JUSH',Driver::$jush);define('Adminer\SERVER',"".$_GET[DRIVER]);define('Adminer\DB',"$_GET[db]");define('Adminer\ME',preg_replace('~\?.*~','',relative_uri()).'?'.(sid()?SID.'&':'').($_GET["ext"]?"ext=".url_escape($_GET["ext"]).'&':'').(isset($_GET[DRIVER])?DRIVER."=".url_escape(SERVER).'&':'').(isset($_GET["username"])?"username=".url_escape($_GET["username"]).'&':'').(isset($_GET["db"])?'db='.url_escape(DB).'&'.(isset($_GET["ns"])?"ns=".url_escape($_GET["ns"])."&":""):''));if(isset($_GET["manifest"])){header("Content-Type: application/manifest+json; charset=utf-8");header("Cache-Control: no-cache");echo
json_encode(adminer()->manifest(),JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);exit;}function
page_header($Jl,$i="",$Va=[],$Kl="",$nh=false,$Dc=""){if($nh){header("HTTP/1.1 404 Not Found");$i=($i?:lang(103));}page_headers();if(is_ajax()&&$i){page_messages($i);exit;}if(!ob_get_level())ob_start('ob_gzhandler',4096);$Ll=$Jl.($Kl!=""?": $Kl":"");$Ml=strip_tags($Ll.(SERVER!=""&&SERVER!="localhost"?h(" - ".SERVER):"")." - ".adminer()->name());echo'<!DOCTYPE html>
<html lang=\'',LANG,'\' dir=\'',lang(104),'\' class=\'',lang(104),' nojs\'>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="robots" content="noindex">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>',$Ml,'</title>
<link rel="stylesheet" href="',h(preg_replace("~\\?.*~","",ME)."?file=default.css&version=6.3.4+1752a6c"),'">
';$Tb=adminer()->css();if(is_int(key($Tb)))$Tb=array_fill_keys($Tb,'light');$ue=in_array('light',$Tb)||in_array('',$Tb);$re=in_array('dark',$Tb)||in_array('',$Tb);$Xb=($ue?($re?null:false):($re?:null));$zg=" media='(prefers-color-scheme: dark)'";if($Xb!==false)echo"<link rel='stylesheet'".($Xb?"":$zg)." href='".h(preg_replace("~\\?.*~","",ME)."?file=dark.css&version=6.3.4+1752a6c")."'>\n";echo"<meta name='color-scheme' content='".($Xb===null?"light dark":($Xb?"dark":"light"))."'>\n",script_src(preg_replace("~\\?.*~","",ME)."?file=functions.js&version=6.3.4+1752a6c");if(adminer()->head($Xb))echo"<link rel='icon' href='data:image/gif;base64,"."R0lGODlhEAAQAJEAAAQCBPz+/PwCBAROZCH5BAEAAAAALAAAAAAQABAAAAI2hI+pGO1rmghihiUdvUBnZ3XBQA7f05mOak1RWXrNq5nQWHMKvuoJ37BhVEEfYxQzHjWQ5qIAADs='>\n","<link rel='apple-touch-icon' href='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.4+1752a6c")."'>\n";if(adminer()->manifest())echo"<link rel='manifest' href='".h(preg_replace('~\?.*~','',ME)."?manifest=")."' crossorigin='use-credentials'>\n";foreach($Tb
as$vm=>$Og){$b=($Og=='dark'&&!$Xb?$zg:($Og=='light'&&$re?" media='(prefers-color-scheme: light)'":""));echo"<link rel='stylesheet'$b href='".h($vm)."'>\n";}echo"\n<body class='";adminer()->bodyClass();echo"'>\n",script((isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"onload = partial(verifyVersion, '".VERSION."');\n")."
const offlineMessage = '".js_escape(lang(105))."';
const numberFormat = '".js_escape(lang(6))."';
const numberDigits = '".js_escape(lang(7))."';
const urlSeparators = '".js_escape(ini_get("arg_separator.input"))."';"),"<div id='help' class='jush-".JUSH." jsonly hidden'".on('mouseover','helpKeep').on('mouseout','helpMouseout')."></div>\n",($Va!==null?"<div aria-owns='breadcrumb jump-form'></div>\n":""),"<div id='content' role='main'>\n","<span id='menuopen' class='jsonly'".on('click','menuToggle')."><button title='".lang(106)."' class='icon icon-move' aria-expanded='false'></button></span>\n";if($Va!==null){$_f=(class_exists('Adminer\Db')&&connection());$y=substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1);echo'<p id="breadcrumb" role="navigation">'.($_f?jump_input():'').'<a href="'.h($y?:".").'">'.get_driver(DRIVER).'</a> » ';$y=substr(preg_replace('~&(db|ns)=[^&]*~','',ME),0,-1);$N=adminer()->serverName(SERVER);$N=($N!=""?$N:lang(39));if($Va===false)echo"$N\n";else{echo"<a href='".h($y.(DB!=""&&support("single_db")?"&db=":""))."' accesskey='1' title='Alt+Shift+1'>$N</a> » ";$ck="";if(is_string($Va)){$ck=$Va;$Va=[];}if($_GET["ns"]!=""||(DB!=""&&is_array($Va))){$dc="$y&db=".url_escape(DB).(support("scheme")?"&ns=":"").(support("single_table")?"&select=":"");echo'<a href="'.h($dc.($_GET["ns"]==""?$ck:"")).'">'.h(DB).'</a> » ';}if(is_array($Va)){if($_GET["ns"]!="")echo'<a href="'.h(substr(ME,0,-1).$ck).'">'.h($_GET["ns"]).'</a> » ';foreach($Va
as$v=>$X){$pc=(is_array($X)?$X[1]:h($X));if($pc!="")echo"<a href='".h(ME."$v=").url_escape(is_array($X)?$X[0]:$X)."'>$pc</a> » ";}}echo"$Jl\n";}if($_f){echo"<form id='jump-form'>\n";hidden_fields_get();echo(DB!=""?input_hidden("db",DB):""),(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""),"</form>\n",script("jumpSetup();");}}echo"<h2 id='title'>$Ll$Dc</h2>\n","<div id='ajaxstatus' role='status' class='jsonly'></div>\n";restart_session();page_messages($i);adminer()->serviceWorker();$f=&get_session("dbs");if(DB!=""&&$f&&!in_array(DB,$f,true))$f=null;stop_session();define('Adminer\PAGE_HEADER',1);ob_flush();flush();if($nh){page_footer($nh===true?"":$nh);exit;}}function
service_worker(){$wj=has_passwords();$qb=($wj?"navigator.serviceWorker.register('".js_escape(preg_replace('~\?.*~','',ME)."?file=worker.js&version=6.3.4+1752a6c")."', {scope: location.pathname}).catch(() => {});":"navigator.serviceWorker.getRegistration().then(registration => registration && registration.unregister());
	caches.keys().then(keys => keys.forEach(key => key.startsWith('adminer-') && caches.delete(key)));");echo
script("if (navigator.serviceWorker) {\n\t$qb\n}");}function
has_passwords(){foreach((array)$_SESSION["pwds"]as$sk){foreach($sk
as$Em){foreach($Em
as$E){if($E!==null)return
true;}}}return
false;}function
page_headers(){header("Content-Type: text/html; charset=utf-8");header("Cache-Control: no-cache");header("X-Frame-Options: deny");header("X-XSS-Protection: 0");header("X-Content-Type-Options: nosniff");header("Referrer-Policy: origin-when-cross-origin");foreach(adminer()->csp(csp())as$Sb){$ye=[];foreach($Sb
as$v=>$X)$ye[]="$v $X";header("Content-Security-Policy: ".implode("; ",$ye));}adminer()->headers();}function
csp(){return[["script-src"=>"'self' 'unsafe-inline' 'nonce-".get_nonce()."' 'strict-dynamic'","connect-src"=>"'self' https://www.adminer.org","frame-src"=>"https://www.adminer.org","object-src"=>"'none'","base-uri"=>"'none'","form-action"=>"'self'",],];}function
design_checksums(){$Am=[];foreach(array_keys(adminer()->css())as$vm)$Am[preg_replace('~\?.*~','',$vm)]=true;$I=[];foreach(["adminer.css","adminer-dark.css"]as$l){if($Am[$l]&&file_exists($l)){preg_match('~^/\* Adminer design ([-\w]+) \*/~',file_get_contents($l),$_);$I[$l]=[(string)$_[1],Plugins::checksum($l)];}}return$I;}function
official_design_checksums(){return['adminer-dark/adminer-dark.css'=>'a26bcd7b','brade/adminer.css'=>'be4161f0','bueltge/adminer.css'=>'1a8f00b4','cpanel/adminer.css'=>'59ce604e','dracula/adminer-dark.css'=>'cfaf61dd','esterka/adminer.css'=>'1f805f36','flat/adminer.css'=>'49a61af9','galkaev/adminer-dark.css'=>'16c46f94','haeckel/adminer.css'=>'147a3565','hever/adminer.css'=>'c9d1d11c','konya/adminer.css'=>'2b409696','lavender-light/adminer.css'=>'bf03f5d7','lucas-sandery/adminer.css'=>'6596353','mancave/adminer-dark.css'=>'d9169f12','mvt/adminer.css'=>'ebd3afdc','nette/adminer.css'=>'a8babfc5','ng9/adminer.css'=>'488583cf','nicu/adminer.css'=>'bded6cdf','pappu687/adminer.css'=>'b58d128c','paranoiq/adminer.css'=>'64d27e5','pepa-linha/adminer.css'=>'baf25f0','pokorny/adminer.css'=>'ee9eea6d','price/adminer.css'=>'81be9a85','rmsoft/adminer.css'=>'6cd4a237','rmsoft_blue-dark/adminer.css'=>'32102a8','rmsoft_blue/adminer.css'=>'7d8d5b18','win98/adminer.css'=>'d20077a7',];}function
version_iframe(){return(isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"<noscript><iframe sandbox src='https://www.adminer.org/version/?current=".VERSION."&amp;noscript=1'></iframe></noscript>");}function
get_nonce(){static$mh;if(!$mh)$mh=base64_encode(rand_string());return$mh;}function
page_messages($i){$um=preg_replace('~^[^?]*~','',$_SERVER["REQUEST_URI"]);$Fg=idx($_SESSION["messages"],$um);if($Fg){echo"<div class='message'>".implode("</div>\n<div class='message'>",$Fg)."</div>".script("messagesPrint();");unset($_SESSION["messages"][$um]);}if($i)echo"<div class='error'>$i</div>\n";if(adminer()->error)echo"<div class='error'>".adminer()->error."</div>\n";}function
page_footer($Ng=""){echo"</div>\n\n<div id='foot' class='foot'>\n<div id='menu' role='navigation' aria-label='".lang(106)."'>\n";adminer()->navigation($Ng);echo"</div>\n";if($Ng!="auth")echo'<form method="post">
<p class="logout">
<span title="',lang(41),'">',h($_GET["username"])."\n",'</span>
<input type=\'submit\' name=\'logout\' value=\'',lang(107),'\' id=\'logout\'>
',adminer()->donation()."\n",input_token(),'</form>
';echo"</div>\n\n",script("setupSubmitHighlight(document);");}function
int32($Wg){while($Wg>=2147483648)$Wg-=4294967296;while($Wg<=-2147483649)$Wg+=4294967296;return(int)$Wg;}function
long2str(array$W,$Qm){$Sj='';foreach($W
as$X)$Sj
.=pack('V',$X);if($Qm)return
substr($Sj,0,end($W));return$Sj;}function
str2long($Sj,$Qm){$W=array_values(unpack('V*',str_pad($Sj,4*ceil(strlen($Sj)/4),"\0")));if($Qm)$W[]=strlen($Sj);return$W;}function
xxtea_mx($an,$Zm,$bl,$Bf){return
int32((($an>>5&0x7FFFFFF)^$Zm<<2)+(($Zm>>3&0x1FFFFFFF)^$an<<4))^int32(($bl^$Zm)+($Bf^$an));}function
encrypt_string($Vk,$v){if($Vk=="")return"";$v=array_values(unpack("V*",pack("H*",md5($v))));$W=str2long($Vk,true);$Wg=count($W)-1;$an=$W[$Wg];$Zm=$W[0];$bj=floor(6+52/($Wg+1));$bl=0;while($bj-->0){$bl=int32($bl+0x9E3779B9);$Mc=$bl>>2&3;for($fi=0;$fi<$Wg;$fi++){$Zm=$W[$fi+1];$Vg=xxtea_mx($an,$Zm,$bl,$v[$fi&3^$Mc]);$an=int32($W[$fi]+$Vg);$W[$fi]=$an;}$Zm=$W[0];$Vg=xxtea_mx($an,$Zm,$bl,$v[$fi&3^$Mc]);$an=int32($W[$Wg]+$Vg);$W[$Wg]=$an;}return
long2str($W,false);}function
decrypt_string($Vk,$v){if($Vk=="")return"";if(!$v)return
false;$v=array_values(unpack("V*",pack("H*",md5($v))));$W=str2long($Vk,false);$Wg=count($W)-1;$an=$W[$Wg];$Zm=$W[0];$bj=floor(6+52/($Wg+1));$bl=int32($bj*0x9E3779B9);while($bl){$Mc=$bl>>2&3;for($fi=$Wg;$fi>0;$fi--){$an=$W[$fi-1];$Vg=xxtea_mx($an,$Zm,$bl,$v[$fi&3^$Mc]);$Zm=int32($W[$fi]-$Vg);$W[$fi]=$Zm;}$an=$W[$Wg];$Vg=xxtea_mx($an,$Zm,$bl,$v[$fi&3^$Mc]);$Zm=int32($W[0]-$Vg);$W[0]=$Zm;$bl=int32($bl-0x9E3779B9);}return
long2str($W,true);}$Bi=[];if($_COOKIE["adminer_permanent"]){foreach(explode(" ",$_COOKIE["adminer_permanent"])as$X){list($v)=explode(":",$X);$Bi[$v]=$X;}}function
add_invalid_login(){$Na=get_temp_dir()."/adminer-invalid";foreach(glob("$Na*")?:[$Na]as$l){$n=file_open_lock($l);if($n)break;}if(!$n)$n=file_open_lock("$Na-".rand_string());if(!$n)return;$of=json_decode(stream_get_contents($n),true);$Gl=time();if($of){foreach($of
as$pf=>$X){if($X[0]<$Gl)unset($of[$pf]);}}$mf=&$of[adminer()->bruteForceKey()];if(!$mf)$mf=[$Gl+30*60,0];$mf[1]++;file_write_unlock($n,json_encode($of));}function
check_invalid_login(array&$Bi){$of=[];foreach(glob(get_temp_dir()."/adminer-invalid*")as$l){$n=file_open_lock($l);if($n){$of=json_decode(stream_get_contents($n),true);file_unlock($n);break;}}$v=adminer()->bruteForceKey();$mf=idx($of,$v,[]);$lh=($mf[1]>29?$mf[0]-time():0);if($lh>0){$i=lang(108,ceil($lh/60));if($_SERVER["HTTP_X_FORWARDED_FOR"]!=""&&$v==$_SERVER["REMOTE_ADDR"])$i
.='<br>'.lang(109,'<b>login-reverse-proxy</b>'," href='https://www.adminer.org/plugins/?version=".VERSION."'".target_blank());auth_error($i,$Bi,false);}}function
password_required(){static$I;if($I===null){$I=(bool)get_session("password_required");if(!$I){$Rb=adminer()->credentials();$I=!is_object(Driver::connect($Rb[0],$Rb[1],""));if($I)set_session("password_required",true);}}return$I;}function
require_password_link($E){$Sg="<a href='https://www.adminer.org/password/'".target_blank().">".lang(110)."</a>";if(!function_exists('password_hash'))return" $Sg";$Ei=($E!==null?$E:base64_encode(substr(hex2bin(rand_string()),0,12)));$xe=password_hash($Ei,PASSWORD_DEFAULT);$l="adminer-plugins.php";$qd=file_exists("adminer-plugins.php");if($qd)$kf=($E!==null?lang(111,"<b>$l</b>"):lang(112,"<b>$l</b>","<b>$Ei</b>"));else{$l="<button name='password_less' value='".h($xe)."' class='link'>$l</button>";$kf=($E!==null?lang(113,$l):lang(114,$l,"<b>$Ei</b>"));}$ag="\t<a>new</a> Adminer\\Password(<span class='jush-apo'>'".h($xe)."'</span>),";$I="<p>$kf
<pre><code class='jush'>".($qd?$ag:"&lt;?php\n<a>return</a> <a>array</a>(\n$ag\n);")."</code></pre>
<p>$Sg
";return" <a href='#password-less' class='toggle'>".lang(115)."</a>
<div id='password-less' class='hidden'>".($qd?$I:"<form method='post'>\n".$I.input_token()."</form>")."</div>";}if(preg_match('~^[-\w$./]+$~',$_POST["password_less"])&&verify_token()){header("Content-Type: application/octet-stream");header("Content-Disposition: attachment; filename=adminer-plugins.php");echo"<?php\nreturn array(\n\tnew Adminer\\Password('$_POST[password_less]'),\n);\n";exit;}$Ea=$_POST["auth"];if($Ea&&(!adminer()->verifyLoginToken()||verify_token())){session_regenerate_id();$Lm=$Ea["driver"];$N=$Ea["server"];$Dm=$Ea["username"];$E=(string)$Ea["password"];$g=$Ea["db"];set_password($Lm,$N,$Dm,$E);$_SESSION["db"][$Lm][$N][$Dm][$g]=true;if($Ea["permanent"]){$v=implode("-",array_map('base64_encode',[$Lm,$N,$Dm,$g]));$Vi=adminer()->permanentLogin(true);$Bi[$v]="$v:".base64_encode($Vi?encrypt_string($E,$Vi):"");cookie("adminer_permanent",implode(" ",$Bi));}if(!array_diff(array_keys($_POST),["auth","token"])||$Lm!=DRIVER||$N!=SERVER||$Dm!==$_GET["username"]||$g!=DB)redirect(auth_url($Lm,$N,$Dm,$g));}elseif($_POST["logout"]&&(!$_SESSION["token"]||verify_token())){Driver::disconnect();foreach(["pwds","db","dbs","queries"]as$v)set_session($v,null);unset_permanent($Bi);redirect(substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1),lang(116).' '.lang(117," href='https://www.adminer.org/donation/'".target_blank()));}elseif($Bi&&!$_SESSION["pwds"]){session_regenerate_id();$Vi=adminer()->permanentLogin();foreach($Bi
as$v=>$X){list(,$ob)=explode(":",$X);list($Lm,$N,$Dm,$g)=array_map('base64_decode',explode("-",$v));set_password($Lm,$N,$Dm,decrypt_string(base64_decode($ob),$Vi));$_SESSION["db"][$Lm][$N][$Dm][$g]=true;}}function
unset_permanent(array&$Bi){foreach($Bi
as$v=>$X){list($Lm,$N,$Dm,$g)=array_map('base64_decode',explode("-",$v));if($Lm==DRIVER&&$N==SERVER&&$Dm==$_GET["username"]&&$g==DB)unset($Bi[$v]);}cookie("adminer_permanent",implode(" ",$Bi));}function
auth_error($i,array&$Bi,$nf=true){$tk=session_name();if(isset($_GET["username"])){header("HTTP/1.1 403 Forbidden");if(($_COOKIE[$tk]||$_GET[$tk])&&!$_SESSION["token"])$i=lang(118);elseif($nf&&($E=get_password())!==null){restart_session();add_invalid_login();if($E===false)$i
.=($i?'<br>':'').lang(119,target_blank(),'<code>permanentLogin()</code>');set_password(DRIVER,SERVER,$_GET["username"],null);unset_permanent($Bi);}}if(!$_COOKIE[$tk]&&$_GET[$tk]&&ini_bool("session.use_only_cookies"))$i=lang(120);$ji=session_get_cookie_params();cookie("adminer_key",($_COOKIE["adminer_key"]?:rand_string()),$ji["lifetime"]);if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();page_header(lang(43),$i,null);echo"<form method='post'>\n","<div>";if($_SERVER["HTTP_SEC_FETCH_SITE"]=="same-origin"&&hidden_fields($_POST,["auth","token"]))echo"<p class='message'>".lang(121)."\n";echo
input_token(),"</div>\n";adminer()->loginForm();echo"</form>\n";page_footer("auth");exit;}if(isset($_GET["username"])&&!class_exists('Adminer\Db')){unset($_SESSION["pwds"][DRIVER]);unset_permanent($Bi);page_header(lang(122),lang(123,implode(", ",Driver::$extensions)),false);page_footer("auth");exit;}$e='';if(isset($_GET["username"])&&is_string(get_password())){check_invalid_login($Bi);$Rb=adminer()->credentials();$e=Driver::connect($Rb[0],$Rb[1],$Rb[2]);if(is_object($e)){Db::$instance=$e;Driver::$instance=new
Driver($e);if($e->flavor)save_settings(["vendor-".DRIVER."-".SERVER=>get_driver(DRIVER)]);}}$gg=null;if(!is_object($e)||($gg=adminer()->login($_GET["username"],get_password()))!==true){$i=(is_string($e)?nl_br(h($e)):(is_string($gg)?$gg:lang(32))).(preg_match('~^ | $~',get_password())?'<br>'.lang(124):'');auth_error($i,$Bi);}if($_POST["logout"]&&$_SESSION["token"]&&!verify_token()){page_header(lang(107),lang(125));page_footer("db");exit;}if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();stop_session(true);$i='';if($_POST){if(!verify_token()){header("HTTP/1.1 403 Forbidden");$i=lang(125).' '.lang(126);}}elseif($_SERVER["REQUEST_METHOD"]=="POST"){header("HTTP/1.1 413 Content Too Large");$i=lang(127,"<b>post_max_size</b>");if(isset($_GET["sql"]))$i
.=' '.lang(128);}function
print_select_result($H,$Db=null,array$Uh=[],&$x=0,&$Nc=false){$cg=[];$u=[];$d=[];$U=[];$Ti=[];$Rc=[];$gm=[];$I=[];$Pg=$Nc;$Nc=false;for($q=0;(!$x||$q<$x)&&is_array($J=$H->fetch_row());$q++){if(!$q){echo"<div class='scrollable'>\n","<table class='nowrap odds'".($Pg?on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown'):"").">\n","<thead><tr>";for($yf=0;$yf<count($J);$yf++){$j=$H->fetch_field();$A=$j->name;$S=(isset($j->table)?$j->table:"");$Th=(isset($j->orgtable)?$j->orgtable:"");$Sh=(isset($j->orgname)?$j->orgname:$A);$fm=driver()->typeName($j);if($Uh&&JUSH=="sql")$cg[$yf]=($A=="table"?"table=":($A=="possible_keys"?"indexes=":null));elseif($Th!=""){$ra=($S!=""?$S:$Th);if($S!="")$I[$S]=$Th;if(!isset($u[$ra])){if(!isset($Ti[$Th])){$Ti[$Th]=[];foreach(indexes($Th,$Db)as$t){if($t["type"]=="PRIMARY"){$Ti[$Th]=array_flip($t["columns"]);break;}}}$U[$ra]=$Th;$u[$ra]=$Ti[$Th];$d[$ra]=$Ti[$Th];}if(isset($d[$ra][$Sh])){unset($d[$ra][$Sh]);$u[$ra][$Sh]=$yf;$cg[$yf]=$ra;}elseif($Pg&&isset($j->orgname)&&$j->db==DB&&!is_blob(["type"=>$fm]))$Rc[$yf]=[$ra,$Sh,preg_match('~text|json|lob~',$fm)];}$gm[$yf]=$fm;echo"<th title='".h(trim(($Th!=""?"$Th.$Sh":($j->name!=$Sh?$Sh:""))." ".$fm))."'>".h($A).($Uh?doc_link(['sql'=>"explain-output.html#explain_".strtolower($A),'mariadb'=>"explain/#the-columns-in-explain-select",]):"");}foreach($Rc
as$yf=>$bb){if($d[$bb[0]])unset($Rc[$yf]);}echo"<tbody>\n";}$Pe=[];foreach($u
as$ra=>$t){if($t&&!$d[$ra]){$s="";foreach($t
as$rb=>$yf){if($J[$yf]===null){$s=null;break;}$s
.="&where[".url_escape(bracket_escape($rb))."]=".url_escape($J[$yf]);}$Pe[$ra]=$s;}}echo"<tr>";foreach($J
as$v=>$X){$y="";if(isset($cg[$v])){if($Uh&&JUSH=="sql"){$S=$J[array_search("table=",$cg)];$y=ME.$cg[$v].url_escape($Uh[$S]!=""?$Uh[$S]:$S);}elseif(idx($Pe,$cg[$v])!==null)$y=ME."edit=".url_escape($U[$cg[$v]]).$Pe[$cg[$v]];}$Ke=select_value($X,$y,['type'=>(preg_match('~binary~',$gm[$v])?'blob':$gm[$v])],null);$b="";$bb=idx($Rc,$v);if($bb&&idx($Pe,$bb[0])!==null&&is_utf8($X)){$Nc=true;$b=" data-name='".h("val[".bracket_escape($U[$bb[0]])."][".bracket_escape(substr($Pe[$bb[0]],1))."][".bracket_escape($bb[1])."]")."' data-text='".($bb[2]?1:0)."'".(html_entity_decode(strip_tags($Ke),ENT_QUOTES,"UTF-8")!==$X?" data-value='".h($X)."'":"");}echo"<td".(preg_match(number_type(),$gm[$v])?" class='number'":"")."$b>$Ke";}}$x=$q;echo($q?"</table>\n</div>":"<p class='message'>".lang(22))."\n";return$I;}function
textarea($A,$Y,$K=10,$vb=80,$Af=JUSH,$fd=0,$Kf=""){echo"<textarea name='".h($A)."' rows='$K' cols='$vb' class='sqlarea jush-".h($Af)."' spellcheck='false' wrap='off'".($fd?" data-error-line='$fd'":"").($Kf?" aria-labelledby='$Kf'":"").">\n";if(is_array($Y)){foreach($Y
as$X)echo
h($X[0])."\n\n\n";}else
echo
h($Y);echo"</textarea>";}function
select_input($b,array$B,$Y="",$Ci=""){if($B&&$Y!=""&&!isset($B[$Y]))$B=[$Y=>$Y]+$B;$wl=($B?"select":"input");return"<$wl$b".($B?"><option value=''>$Ci".optionlist($B,$Y,true)."</select>":" size='10' value='".h($Y)."' placeholder='$Ci'>");}function
json_row($v,$X=null,$id=true){static$Md=true;if($Md)echo"{";if($v!=""){echo($Md?"":",")."\n\t\"".addcslashes($v,"\r\n\t\"\\/").'": '.($X!==null?($id?'"'.addcslashes($X,"\r\n\"\\/").'"':$X):'null');$Md=false;}else{echo"\n}\n";$Md=true;}}function
flat_collations(){$ub=collations();return(is_array(reset($ub))?call_user_func_array('array_merge',array_values($ub)):$ub);}function
edit_type($v,array$j,array$ub,array$Td=[],array$yd=[]){$V=(string)$j["type"];echo"<td><select name='".h($v)."[type]' class='type' aria-labelledby='label-type'".on_help_value().">";if($V&&!array_key_exists($V,driver()->types())&&!isset($Td[$V])&&!in_array($V,$yd))$yd[]=$V;$Wk=driver()->structuredTypes();if($Td)$Wk[lang(129)]=$Td;echo
optionlist(array_merge($yd,$Wk),$V),"</select><td>","<input name='".h($v)."[length]' value='".h($j["length"])."' size='3'".(!$j["length"]&&preg_match('~var(char|binary)$~',$V)?" class='required'":"")." aria-labelledby='label-length'>","<td class='options'>",($ub?"<input list='collations' name='".h($v)."[collation]'".option_types($V,'('.text_type().')$')." value='".h($j["collation"])."' placeholder='(".lang(130).")'>":''),(driver()->unsigned?"<select name='".h($v)."[unsigned]'".option_types($V,'^$|'.number_type()).'><option>'.optionlist(driver()->unsigned,$j["unsigned"]).'</select>':''),(isset($j['on_update'])?"<select name='".h($v)."[on_update]'".option_types($V,'timestamp|datetime').'>'.optionlist([""=>"(".lang(131).")","CURRENT_TIMESTAMP"],(preg_match('~^CURRENT_TIMESTAMP~i',$j["on_update"])?"CURRENT_TIMESTAMP":$j["on_update"])).'</select>':''),($Td?"<select name='".h($v)."[on_delete]'".option_types($V,'`')."><option value=''>(".lang(132).")".optionlist(explode("|",driver()->onActions),$j["on_delete"])."</select>":"");}function
option_types($V,$gm){return" data-types='".h($gm)."'".(preg_match("~$gm~",$V)?"":" class='hidden'");}function
process_length($w){if(JUSH=="mssql"&&preg_match('~^\s*\(?\s*max\s*\)?\s*$~i',$w))return"(max)";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*(\d+)\s+(CHAR|BYTE)\s*\)?\s*$~i',$w,$_))return"($_[1] ".strtoupper($_[2]).")";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*\*\s*,\s*(-?\d+)\s*\)?\s*$~',$w,$_))return"(*,$_[1])";$cd=driver()->enumLength;return(preg_match("~^\\s*\\(?\\s*$cd(?:\\s*,\\s*$cd)*+\\s*\\)?\\s*\$~",$w)&&preg_match_all("~$cd~",$w,$kg)?"(".implode(",",$kg[0]).")":preg_replace('~^[0-9].*~','(\0)',preg_replace('~[^-0-9,+()[\]]~','',$w)));}function
process_in($X){$X=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$X);$kj="'(?:[^']|'')*+'";$xf=(preg_match("~^\\s*$kj(?:\\s*,\\s*$kj)*+\\s*\$~",$X)&&preg_match_all("~$kj~",$X,$kg)?array_map('Adminer\idf_unescape',$kg[0]):array_map('trim',explode(",",$X)));return"(".implode(", ",array_map('Adminer\q',$xf)).")";}function
process_between($X){$kj="('(?:[^']|'')*+')";$mj=(preg_match("~^\\s*$kj\\s+AND\\s+$kj\\s*\$~i",$X,$_)?[idf_unescape($_[1]),idf_unescape($_[2])]:preg_split('~\s+AND\s+~i',trim($X)));return(count($mj)==2?q($mj[0])." AND ".q($mj[1]):"NULL AND NULL");}function
process_type(array$j,$sb="COLLATE"){return" ".(is_user_type($j["type"])?idf_escape($j["type"]):$j["type"]).process_length($j["length"]).(preg_match(number_type(),$j["type"])&&in_array($j["unsigned"],driver()->unsigned)?" $j[unsigned]":"").(preg_match('~'.text_type().'~',$j["type"])&&$j["collation"]?" $sb ".(JUSH=="mssql"&&preg_match('~^\w+$~',$j["collation"])?$j["collation"]:q($j["collation"])):"");}function
process_field(array$j,array$dm){return[idf_escape(trim($j["field"])),process_type($dm),($j["null"]?" NULL":" NOT NULL"),default_value($j),(preg_match('~timestamp|datetime~',$j["type"])&&$j["on_update"]?" ON UPDATE $j[on_update]".process_length($j["length"]):(preg_match('~'.geometry_type().'~',$j["type"])&&$j["srid"]!=""?" SRID ".number($j["srid"]):"")),(support("comment")&&$j["comment"]!=""?" COMMENT ".q($j["comment"]):""),($j["auto_increment"]?auto_increment():null),];}function
default_value(array$j){if($j["default"]===null)return"";$h=str_replace("\r","",$j["default"]);$ee=$j["generated"];$R=!preg_match('~]$~',$j["length"])&&(preg_match('~char|binary|text|clob|json|enum|set|String~',$j["type"])||driver()->enumLength($j));$ki=(JUSH=="sqlite"||(JUSH=="sql"&&$j["default_sql"]&&!preg_match("~^(current_timestamp(\\(\\d*\\))?|[bx]'[\\da-f]*')$~i",$h)));return(in_array($ee,driver()->generated)?(JUSH=="mssql"?" AS ($h)".($ee=="VIRTUAL"?"":" $ee"):" GENERATED ALWAYS AS ($h) $ee"):(preg_match('~^GENERATED ~i',$h)?" $h":" DEFAULT ".(!$j["default_sql"]&&($R||preg_match('~^(?![a-z])~i',$h))?(JUSH=="sql"&&preg_match('~text|json~',$j["type"])?"(".q($h).")":q($h)):($ki?"($h)":$h))));}function
edit_fields(array$k,array$ub,$V="TABLE",array$Td=[]){$k=array_values($k);$ic=(($_POST?$_POST["defaults"]:get_setting("defaults"))?"":" class='hidden'");$zb=(($_POST?$_POST["comments"]:get_setting("comments"))?"":" class='hidden'");echo"<thead><tr>\n",($V=="PROCEDURE"?"<td>":""),"<th id='label-name'>".($V=="TABLE"?lang(133):lang(134)),"<th id='label-type'>".lang(56)."<textarea id='enum-edit' rows='4' cols='12' wrap='off' hidden></textarea>".script("qs('#enum-edit').onblur = editingLengthBlur;"),"<th id='label-length'>".lang(135),"<th>".lang(136);if($V!="TABLE"&&support("routine_default"))echo"<th id='label-default'>".lang(59);if($V=="TABLE")echo"<th id='label-null'>NULL\n","<th><input type='radio' name='auto_increment_col' value=''><abbr id='label-ai' title='".lang(58)."'>A_I</abbr>",doc_link(['sql'=>"example-auto-increment.html",'mariadb'=>"auto_increment/",]),"<th id='label-default'$ic>".lang(59),(support("comment")?"<th id='label-comment'$zb>".lang(57):"");$Pf=!support("move_col");echo"<td>".icon("plus","add[".($Pf?count($k):0)."]","+",lang(137),($Pf?on('click','editingAddLastRow'):"")),"<tbody".on('click','editingClick').on('input','editingInput').on('keydown','editingKeydown').">\n";foreach($k
as$q=>$j){$q++;$Vh=$j[($_POST?"orig":"field")];$wc=(isset($_POST["add"][$q-1])||(isset($j["field"])&&!idx($_POST["drop_col"],$q)))&&(support("drop_col")||$Vh=="");echo"<tr".($wc?"":" hidden").">\n",($V=="PROCEDURE"?"<td>".html_select("fields[$q][inout]",explode("|",driver()->inout),$j["inout"]):"")."<th>",(support("move_col")?icon("move","","↕",lang(138))." ":"");if($wc)echo"<input name='fields[$q][field]' value='".h($j["field"])."' data-maxlength='64' autocapitalize='off' aria-labelledby='label-name'".(isset($_POST["add"][$q-1])?" autofocus":"").">";echo
input_hidden("fields[$q][orig]",$Vh);edit_type("fields[$q]",$j,$ub,$Td);if($V!="TABLE"&&support("routine_default"))echo"<td><input name='fields[$q][default]' value='".h($j["default"])."' aria-labelledby='label-default'>";if($V=="TABLE"){echo(JUSH=="sql"&&min_version(8,99)?"<input type='number' name='fields[$q][srid]'".option_types((string)$j["type"],geometry_type())." value='".h($j["srid"])."' min='0' placeholder='(SRID)' title='SRID'>":""),"<td><label class='block'>".checkbox("fields[$q][null]",1,$j["null"],"","","","label-null")."</label>","<td><label class='block'><input type='radio' name='auto_increment_col' value='$q'".($j["auto_increment"]?" checked":"")." aria-labelledby='label-ai'></label>","<td$ic>".html_select("fields[$q][generated]",array_merge(["","DEFAULT","DEFAULT SQL"],driver()->generated),$j["generated"],"","label-default")." ";$b=" name='fields[$q][default]' aria-labelledby='label-default'";$Y=h($j["default"]);echo(preg_match('~\n~',$j["default"])?"<textarea$b rows='2' cols='30' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$b value='$Y'>");if(support("comment")){$b=" name='fields[$q][comment]' data-maxlength='".(min_version(5.5)?1024:255)."' aria-labelledby='label-comment'";echo"<td$zb>".adminer()->commentInput('COLUMN',$b,$j["comment"]);}}echo"<td>",(support("move_col")?icon("plus","add[$q]","+",lang(137))." ":""),($Vh==""||support("drop_col")?icon("cross","drop_col[$q]","x",lang(139)):"");}}function
process_fields(array&$k){if($_POST["add"]){$k=array_values($k);array_splice($k,key($_POST["add"]),0,[[]]);}return$_POST["add"]||$_POST["drop_col"];}function
drop_create($Ic,$Ob,$Jc,$Bl,$Kc,$z,$Eg,$Cg,$Dg,$Bh,$hh){if($_POST["drop"])query_redirect($Ic,$z,$Eg);elseif($Bh=="")query_redirect($Ob,$z,$Dg);elseif(support("transaction_ddl")){driver()->begin();queries_redirect($z,$Cg,queries($Ic)&&queries($Ob)&&driver()->commit());driver()->rollback();}elseif($Bh!=$hh){$Qb=queries($Ob);queries_redirect($z,$Cg,$Qb&&queries($Ic));if($Qb&&$Jc)queries($Jc);}else
queries_redirect($z,$Cg,queries($Bl)&&queries($Kc)&&queries($Ic)&&queries($Ob));}function
create_trigger($Eh,array$J){$Il=" $J[Timing] $J[Event]".(preg_match('~ OF~',$J["Event"])?" $J[Of]":"");return"CREATE TRIGGER ".idf_escape($J["Trigger"]).(JUSH=="mssql"?$Eh.$Il:$Il.$Eh).preg_replace('~[\s;]+$~',''," $J[Type]\n$J[Statement]").";";}function
q_dollar($R){$oc='$$';while(strpos($R.$oc,$oc)!=strlen($R))$oc='$_'.substr($oc,1);return$oc.$R.$oc;}function
routine_collate($tb){static$gb=[];if($tb&&!$gb){foreach(collations()as$fb=>$Im){foreach((array)$Im
as$X)$gb[$X]=$fb;}}return($gb[$tb]?"CHARACTER SET ".q($gb[$tb])." ":"")."COLLATE";}function
create_routine($Kj,array$J){$O=[];$k=$J["fields"];ksort($k);foreach($k
as$j){if($j["field"]!=""){$ff=(preg_match("~^(".driver()->inout.")\$~",$j["inout"])?$j["inout"]:"");$h=(support("routine_default")&&$j["default"]!=""?(JUSH=="mssql"?" = ":" DEFAULT ").$j["default"]:"");$O[]="\n  ".(JUSH=="mssql"?"@$j[field]".process_type($j).$h.($ff?" $ff":""):($ff?"$ff ":"").idf_escape($j["field"]).process_type($j,routine_collate($j["collation"])).$h);}}$lc="";$B=[];foreach(routine_options($Kj)as$v=>$Jm){$Y=idx($J["options"],$v,"");if($v=="DEFINER")$lc=($Y?" $v=".implode("@",array_map('Adminer\q',explode("@",$Y,2))):"");elseif(!$Jm){if($Y!="")$B[]="$v ".q($Y);}elseif($Y!=reset($Jm)&&in_array($Y,$Jm))$B[]=$Y;}$Nf=$J["language"];$mc=preg_replace('~[\s;]+$~','',$J["definition"]);$Ec=(JUSH=="pgsql"||($Nf&&$Nf!="sql"));$ii=($O?implode(",",$O)."\n":"");return"CREATE$lc $Kj ".table(trim($J["name"])).(JUSH=="mssql"&&$Kj=="PROCEDURE"?rtrim($ii):" ($ii)").($Kj=="FUNCTION"?"\nRETURNS".process_type($J["returns"],routine_collate($J["returns"]["collation"])):"").($Nf?" LANGUAGE $Nf":"").($B?"\n".implode(" ",$B):"").($Ec?" AS ".q_dollar("\n".trim($mc)."\n"):(JUSH=="mssql"?"\nAS":"")."\n$mc;");}function
remove_definer($G){$lc=implode("@",array_map('Adminer\idf_escape',explode("@",logged_user(),2)));return
preg_replace('(^([A-Z =]+) DEFINER='.preg_quote($lc).')','\1',$G);}function
object_name($V,$S,array$d){return
str_replace(["{table}","{columns}"],[$S,implode("_",$d)],adminer()->namePattern($V));}function
format_foreign_key(array$m,$A=""){$g=$m["db"];$oh=$m["ns"];return($A!=""?" CONSTRAINT ".idf_escape($A):"")." FOREIGN KEY (".implode(", ",array_map('Adminer\idf_escape',$m["source"])).") REFERENCES ".($g!=""&&$g!=$_GET["db"]?idf_escape($g).".":"").($oh!=""&&$oh!=$_GET["ns"]?idf_escape($oh).".":"").idf_escape($m["table"])." (".implode(", ",array_map('Adminer\idf_escape',$m["target"])).")".(preg_match("~^(".driver()->onActions.")\$~",$m["on_delete"])?" ON DELETE $m[on_delete]":"").(preg_match("~^(".driver()->onActions.")\$~",$m["on_update"])?" ON UPDATE $m[on_update]":"").($m["deferrable"]?" $m[deferrable]":"");}function
tar_file($l,$Nl){$I=pack("a100a8a8a8a12a12",$l,644,0,0,decoct($Nl->size),decoct(time()));$lb=8*32;for($q=0;$q<strlen($I);$q++)$lb+=ord($I[$q]);$I
.=sprintf("%06o\0 ",$lb);echo$I,str_repeat("\0",512-strlen($I));$Nl->send();echo
str_repeat("\0",511-($Nl->size+511)%512);}function
doc_version(){$qk=connection()->server_info;if(JUSH=='oracle'){preg_match('~(?:.* |^)(\d+)\.\d+\.\d+\.\d+\.\d+~s',$qk,$_);return($_[1]>=18?$_[1]:"19");}$vj=(JUSH=='sql'||connection()->flavor=='cockroach'?'~^\d+\.\d+~':'~^\d\.?\d~');$Mm=(preg_match($vj,$qk,$_)?$_[0]:"");if(JUSH=='mssql')return($Mm>=15?"sql-server-ver$Mm":($Mm==12?"azuresqldb-current":"sql-server-2017"));return$Mm;}function
doc_link(array$yi,$Cl="📖"){$Mm=doc_version();$wm=['sql'=>"https://dev.mysql.com/doc/refman/$Mm/en/",'sqlite'=>"https://www.sqlite.org/",'pgsql'=>"https://www.postgresql.org/docs/".(connection()->flavor=='cockroach'?"current":$Mm)."/",'mssql'=>"https://learn.microsoft.com/en-us/sql/",'oracle'=>"https://docs.oracle.com/en/database/oracle/oracle-database/$Mm/",];if(connection()->flavor=='maria'){$wm['sql']="https://mariadb.com/kb/en/";$yi['sql']=($yi['mariadb']?:str_replace(".html","/",$yi['sql']));}if(connection()->flavor=='cockroach'&&$yi['cockroach']){$wm['pgsql']="https://docs.cockroachlabs.com/docs/v$Mm/";$yi['pgsql']=$yi['cockroach'];}return($yi[JUSH]?" <a href='".h($wm[JUSH].$yi[JUSH].(JUSH=='mssql'?"?view=$Mm":""))."'".target_blank()." class='doc' title='".lang(140)."'>$Cl</a>":"");}function
db_size($g){if(!connection()->select_db($g))return"?";$I=0;foreach(table_status()as$T)$I+=$T["Data_length"]+$T["Index_length"];return
adminer()->formatSizeValue($I);}function
set_utf8mb4($Ob){static$O=false;if(!$O&&preg_match('~\butf8mb4~i',$Ob)){$O=true;echo"SET NAMES ".charset(connection()).";\n\n";}}if(DB==""&&isset($_GET["ns"]))redirect(remove_from_uri('ns'),null,301);if(!(DB!=""?connection()->select_db(DB):isset($_GET["sql"])||isset($_GET["dump"])||isset($_GET["database"])||isset($_GET["processlist"])||isset($_GET["privileges"])||isset($_GET["user"])||isset($_GET["variables"])||$_GET["script"]=="connect")){if(DB!=""||$_GET["refresh"]){restart_session();set_session("dbs",null);}if(DB!="")page_header(lang(17).": ".h(DB),adminer()->error(),true,"","db");else{if(!isset($_GET["db"])&&support("single_db")){$f=adminer()->databases();if($f)redirect(ME."db=".url_escape($f[0]));}if($_POST["db"]&&!$i)queries_redirect(substr(ME,0,-1),lang(141),drop_databases($_POST["db"]));page_header(lang(142),$i,false);echo"<p class='links'>\n";foreach(['database'=>lang(143),'privileges'=>lang(77),'processlist'=>lang(86),'variables'=>lang(87),'status'=>lang(88),]as$v=>$X){if(support($v))echo"<a href='".h(ME)."$v='>$X</a>\n";}echo"<p>".lang(144,get_driver(DRIVER),"<b>".h(connection()->server_info)."</b>","<b>".connection()->extension."</b>")."\n","<p>".lang(145,"<b>".h(logged_user())."</b>")."\n";$f=adminer()->databases();$Kd=$_GET["filter"];if($Kd!=""){foreach($f
as$v=>$g){if(stripos($g,$Kd)===false)unset($f[$v]);}}if($f){$Wj=support("scheme");echo"<form method='post'>\n","<table class='checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n","<thead><tr>".(support("database")?"<td class='hover'>":"")."<th".(JUSH!='mssql'?" aria-sort='ascending'":"").">".lang(17).(get_session("dbs")!==null?" - <a href='".h(ME)."refresh=1'>".lang(146)."</a>":"")."<th>".lang(147)."<th>".lang(148)."<th>".lang(149)." - <a href='".h(ME)."dbsize=1'".on('click','ajaxSetHtml',ME."script=connect").">".lang(150)."</a>"."<tbody>\n";$f=($_GET["dbsize"]?count_tables($f):array_flip($f));$q=0;foreach($f
as$g=>$U){$Jj=h(preg_replace('~&db=[^&]*~','',ME))."db=".url_escape($g);$r="db-".($q++);echo"<tr>".(support("database")?"<td class='hover'>".checkbox("db[]",$g,in_array($g,(array)$_POST["db"]),"","","",$r):""),"<th><a href='$Jj' id='$r'>".h($g)."</a>";$tb=h(db_collation($g,[]));echo"<td>".(support("database")?"<a href='$Jj".($Wj?"&amp;ns=":"")."&amp;database=' title='".lang(73)."'>$tb</a>":$tb),"<td align='right'><a href='$Jj&amp;schema=' id='tables-".h($g)."' title='".lang(76)."'>".($_GET["dbsize"]?format_number($U):"?")."</a>","<td align='right' id='size-".h($g)."'>".($_GET["dbsize"]?db_size($g):"?"),"\n";}echo"</table>\n",(support("database")?"<div class='footer'><div>\n"."<fieldset><legend>".lang(151)." <span id='selected'></span></legend><div>\n"."<input type='hidden' name='all' value=''".on('click','countDbs').">\n"."<input type='submit' name='drop' value='".lang(152)."'".confirm().">\n"."</div></fieldset>\n"."</div></div>\n":""),input_token(),"</form>\n",script("tableCheck();");}$la=adminer();$Gi=($la
instanceof
Plugins?$la->plugins:[]);$Hc=($la
instanceof
Plugins?$la->drivers:[]);$tc=design_checksums();if($Gi||$Hc||$tc){$mb=($la
instanceof
Plugins?$la->checksums():[]);$vh=Plugins::officialChecksums();$rm=function($vm){return" (<a href='$vm'".target_blank()." class='update'>".VERSION."</a>)";};$Fi=function($Gd)use($mb,$vh,$rm){return($mb[$Gd]&&$vh[$Gd]&&$mb[$Gd]!==$vh[$Gd]?$rm("https://www.adminer.org/plugins/?version=".VERSION):"");};echo"<div class='plugins'>\n","<h3>".lang(153)."</h3>\n<ul>\n";foreach($Gi
as$Di){$tj=new
\ReflectionObject($Di);$qc=Plugins::describe($Di);echo"<li><b>".h(Plugins::pluginName($Di))."</b>".($qc!=""?": $qc":"").$Fi(basename((string)$tj->getFileName(),'.php'))."\n";}foreach($Hc
as$r=>$A)echo"<li><b>".h($r)."</b>: ".h($A).$Fi(basename((string)$la->driverFiles[$r],'.php'))."\n";if($tc){$xh=official_design_checksums();foreach($tc
as$l=>$sc){list($A,$lb)=$sc;$wh=$xh["$A/$l"];echo"<li><b>".h($l)."</b>".h($A?": $A":"").($wh&&$wh!==$lb?$rm("https://www.adminer.org/?version=".VERSION."#extras"):"")."\n";}}echo"</ul>\n";adminer()->pluginsLinks();echo"</div>\n";}}page_footer("db");exit;}adminer()->afterConnect();class
TmpFile{private$handler;var$size=0;function
__construct(){$this->handler=tmpfile();}function
write($Hb){$this->size+=strlen($Hb);fwrite($this->handler,$Hb);}function
send(){fseek($this->handler,0);fpassthru($this->handler);fclose($this->handler);}}if($_GET["select"]!=""&&($_POST["edit"]||$_POST["clone"])&&!$_POST["save"])$_GET["edit"]=$_GET["select"];if(isset($_GET["callf"]))$_GET["call"]=$_GET["callf"];if(isset($_GET["function"]))$_GET["procedure"]=$_GET["function"];if(isset($_GET["download"])){$a=$_GET["download"];$k=fields($a);header("Content-Type: application/octet-stream");$Jm=array_merge((array)$_GET["where"],(array)$_GET["val"]);header("Content-Disposition: attachment; filename=".friendly_url("$a-".implode("_",$Jm)).".".friendly_url($_GET["field"]));$M=[idf_escape($_GET["field"])];$H=driver()->select($a,$M,[where($_GET,$k)],$M);$J=($H?$H->fetch_row():[]);echo
driver()->value($J[0],$k[$_GET["field"]]);exit;}elseif(isset($_GET["table"])){$a=$_GET["table"];$k=fields($a);if(!$k)$i=adminer()->error();$T=table_status1($a);$A=adminer()->tableName($T);$i=$i?:h($T["Error"]);page_header(($k&&is_view($T)?$T['Engine']=='materialized view'?lang(154):lang(155):lang(156)).": ".($A!=""?$A:h($a)),$i,[],"",(!$k&&driver()->primary==""),($k?doc_link([JUSH=>driver()->tableHelp($a,is_view($T))]):""));$Ij=[];foreach($k
as$v=>$j)$Ij+=$j["privileges"];adminer()->selectLinks($T,(isset($Ij["insert"])||!support("table")?"":null));$yb=$T["Comment"];if($yb!="")echo"<p class='nowrap'>".lang(57).": ".adminer()->commentValue('TABLE',$yb)."\n";if($k)adminer()->tableStructurePrint($k,$T);function
tables_links(array$U){echo"<ul>\n";foreach($U
as$J){$y=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($J["ns"]),ME);echo"<li><a href='".h($y."table=".url_escape($J["table"]))."'>".($J["ns"]!=$_GET["ns"]?"<b>".h($J["ns"])."</b>.":"").h($J["table"])."</a>";}echo"</ul>\n";}$df=driver()->inheritsFrom($a);if($df){echo"<h3>".lang(157)."</h3>\n";tables_links($df);}if(support("indexes")&&driver()->supportsIndex($T)){echo"<div>\n","<h3 id='indexes'>".lang(158)."</h3>\n";$u=indexes($a);if($u)adminer()->tableIndexesPrint($u,$T);if(driver()->supportsAlterIndex($T))echo'<p class="links hover"><a href="'.h(ME).'indexes='.url_escape($a).'">'.lang(159)."</a>\n";echo"</div>\n";}if(!is_view($T)&&driver()->supportsAlterTable($T)){if(fk_support($T)){echo"<div>\n","<h3 id='foreign-keys'>".lang(129)."</h3>\n";$Td=foreign_keys($a);$wa=function_exists('Adminer\alter_table');if($Td){echo"<table>\n","<thead><tr><th>".lang(160)."<th>".lang(161)."<th>".lang(132)."<th>".lang(131).($wa?"<td class='hover'>":"")."<tbody>\n";$q=0;foreach($Td
as$A=>$m){$r="fk-".($q++);echo"<tr".(!is_int($A)?" title='".h($A)."'":"").">","<th id='$r'><i>".implode("</i>, <i>",array_map('Adminer\h',$m["source"]))."</i>";$y=($m["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($m["db"]),ME):($m["ns"]!=""?preg_replace('~&ns=[^&]*~',"&ns=".url_escape($m["ns"]),ME):ME));echo"<td><a href='".h($y."table=".url_escape($m["table"]))."'>".($m["db"]!=""&&$m["db"]!=DB?"<b>".h($m["db"])."</b>.":"").($m["ns"]!=""&&$m["ns"]!=$_GET["ns"]?"<b>".h($m["ns"])."</b>.":"").h($m["table"])."</a>","(<i>".implode("</i>, <i>",array_map('Adminer\h',$m["target"]))."</i>)","<td>".h($m["on_delete"]),"<td>".h($m["on_update"]),($wa?'<td class="hover"><a href="'.h(ME.'foreign='.url_escape($a).'&name='.url_escape($A)).'"'." id='$r-alter' aria-labelledby='$r-alter $r'>".lang(162).'</a>':''),"\n";}echo"</table>\n";}echo($wa?'<p class="links hover"><a href="'.h(ME).'foreign='.url_escape($a).'">'.lang(163)."</a>\n":''),"</div>\n";}if(support("check")){echo"<div>\n","<h3 id='checks'>".lang(164)."</h3>\n";$ib=driver()->checkConstraints($a);if($ib){echo"<table>\n";$q=0;foreach($ib
as$v=>$X){$r="check-".($q++);echo"<tr".($v!=$X?" title='".h($v)."'":"").">","<td id='$r'><code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($X)),80,"</code>"),"<td class='hover'><a href='".h(ME.'check='.url_escape($a).'&name='.url_escape($v))."' id='$r-alter' aria-labelledby='$r-alter $r'>".lang(162)."</a>","\n";}echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'check='.url_escape($a).'">'.lang(165)."</a>\n","</div>\n";}}if(support(is_view($T)?"view_trigger":"trigger")&&driver()->supportsAlterTable($T)){echo"<div>\n","<h3 id='triggers'>".lang(166)."</h3>\n";$am=triggers($a);if($am){echo"<table>\n";$q=0;foreach($am
as$v=>$X){$r="trigger-".($q++);echo"<tr valign='top'><td>".h($X[0])."<td>".h($X[1])."<th id='$r'>".h($v)."<td class='hover'><a href='".h(ME.'trigger='.url_escape($a).'&name='.url_escape($v))."' id='$r-alter' aria-labelledby='$r-alter $r'>".lang(162)."</a>";$Kj=$X[2];if($Kj){$Mj=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($Kj["ns"]),ME).'function='.url_escape($Kj["function"]).'&name='.url_escape($Kj["name"]);echo", <a href='".h($Mj)."' title='".h($Kj["name"])."' id='$r-function' aria-labelledby='$r-function $r'>".lang(167)."</a>";}echo"\n";}echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'trigger='.url_escape($a).'">'.lang(168)."</a>\n","</div>\n";}$wk=driver()->shadowTables($a);if($wk){echo"<h3 id='shadow-tables'>".lang(169)."</h3>\n";tables_links($wk);}$cf=driver()->inheritedTables($a);if($cf){echo"<h3 id='partitions'>".lang(170)."</h3>\n";$mi=driver()->partitionsInfo($a);if($mi)echo"<p><code class='sql jush-".JUSH."'>BY ".h("$mi[partition_by]($mi[partition])")."</code>\n";tables_links($cf);}}elseif(isset($_GET["schema"])){page_header(lang(76),"",[],h(DB.($_GET["ns"]?".$_GET[ns]":"")));function
schema_column($S,array$sj,array&$d){if(!isset($d[$S])){$d[$S]=0;foreach((array)idx($sj,$S)as$A=>$uj){if($A!=$S)$d[$S]=max($d[$S],schema_column($A,$sj,$d)+1);}}return$d[$S];}function
type_class($V){foreach(['char'=>'text','date'=>'time|year','binary'=>'blob','enum'=>'set',]as$v=>$X){if(preg_match("~$v|$X~",$V))return" class='$v'";}}$nl=[];$pl=[];$ol=[];$Dd=[];$da=($_GET["schema"]?:$_COOKIE["adminer_schema-".str_replace(".","_",DB)]);preg_match_all('~([^:]+):([-0-9.]+)x([-0-9.]+)(_|$)~',$da,$kg,PREG_SET_ORDER);foreach($kg
as$q=>$_){$nl[$_[1]]=[(float)$_[2],(float)$_[3]];$pl[]="\n\t'".js_escape($_[1])."': [ $_[2], $_[3] ]";}$L=[];$sj=[];$Td=[];$ta=driver()->allFields();$Ce=[];$ql=[];foreach(table_status('',true)as$S=>$T){if(!is_view($T)){if(adminer()->tableName($T)!=""&&!$T["dependent"])$ql[$S]=$T;else$Ce[$S]=true;}}foreach($ql
as$S=>$T){$F=0;$L[$S]["fields"]=[];foreach($ta[$S]as$j){$F+=1.25;$Dd[$S][$j["field"]]=$F;$L[$S]["fields"][$j["field"]]=$j;}foreach(adminer()->foreignKeys($S)as$X){if($X["db"]==""&&$X["ns"]==""&&!$Ce[$X["table"]]){$Td[$S][]=$X;$sj[$X["table"]][$S]=[];}}}$d=[];$ie=[];$Ym=[];$ne=[];foreach(array_keys($L)as$A)schema_column($A,$sj,$d);arsort($d);foreach($d
as$A=>$c){$Lg=null;foreach((array)idx($Td,$A)as$X){if($X["table"]!=$A&&$L[$X["table"]])$Lg=($Lg===null?$d[$X["table"]]:min($Lg,$d[$X["table"]]));}$d[$A]=max($c,(int)$Lg-1);}$sl=[];foreach($L
as$A=>$S){$c=$d[$A];$ie[$c][]=$A;$Fl=.75*strlen($A);foreach($S["fields"]as$j)$Fl=max($Fl,.65*strlen($j["field"]));$sl[$A]=ceil($Fl)+1;$Ym[$c]=max(idx($Ym,$c,0),$sl[$A]);}foreach($Td
as$A=>$Im){foreach($Im
as$X){$me=$d[$A]+(idx($d,$X["table"],$d[$A])>$d[$A]?1:0);$ne[$me]=idx($ne,$me,0)+1;}}ksort($ie);$Ae=0;$Xm=0;$wb=0;$Ri=null;$ll=[];foreach($ie
as$c=>$U){if($Ri!==null){$wb=round($wb+$Ym[$Ri]+1.7+idx($ne,$c,0)*.1,1);$C=[];foreach($U
as$A){$bl=0;$Nb=0;$eh=array_keys((array)idx($sj,$A));foreach((array)idx($Td,$A)as$X)$eh[]=$X["table"];foreach($eh
as$Xg){if($L[$Xg]&&$d[$Xg]<$c){$bl+=$L[$Xg]["pos"][0];$Nb++;}}$C[$A]=($Nb?$bl/$Nb:$Ae);}asort($C);$U=array_keys($C);}$Ql=0;foreach($U
as$A){$F=1.25*count($L[$A]["fields"]);$L[$A]["pos"]=($nl[$A]?:[$Ql,$wb]);$ll[$A]=$L[$A]["pos"][1];$Ql+=2.5+$F;$Ae=max($Ae,$L[$A]["pos"][0]+2.5+$F);$Xm=max($Xm,round($L[$A]["pos"][1]+$Ym[$c],1));if(!$nl[$A])$ol[]="\n\t'".js_escape($A)."': [ ".$L[$A]["pos"][0].", ".$L[$A]["pos"][1]." ]";}$Ri=$c;}$Tf=[];$Oa=[];foreach($Td
as$A=>$Im){foreach($Im
as$X){$yl=idx($ll,$X["table"],$ll[$A]);$Fk=$ll[$A]+$Ym[$d[$A]];$Hj=($yl-1>$Fk);$Rf=($Hj?$Fk+1:min($ll[$A],$yl)-1);$Na=idx($Oa,(string)$Rf,0);$Oa[(string)$Rf]=$Na+1;$Rf=round($Hj?min($Rf+$Na*.1,$yl-1):$Rf-$Na*.1,1);while($Tf[(string)$Rf])$Rf-=.0001;$L[$A]["references"][$X["table"]][(string)$Rf]=[$X["source"],$X["target"]];$sj[$X["table"]][$A][(string)$Rf]=$X["target"];$Tf[(string)$Rf]=true;}}echo'<div id="schema" style="height: ',$Ae,'em; width: ',$Xm,'em;">
<script',nonce(),'>
const tablePos = {',implode(",",$pl)."\n",'};
const tablePosDefault = {',implode(",",$ol)."\n",'};
const em = qs(\'#schema\').offsetHeight / ',$Ae,';
document.onmousemove = schemaMousemove;
document.onmouseup = event => schemaMouseup(event, \'',js_escape(DB),'\');
</script>
';foreach($L
as$A=>$S){echo"<div class='table'".on('mousedown','schemaMousedown')." style='top: ".$S["pos"][0]."em; left: ".$S["pos"][1]."em; width: ".$sl[$A]."em;'>",'<a href="'.h(ME).'table='.url_escape($A).'"><b>'.h($A)."</b></a>";foreach($S["fields"]as$j){$X='<span'.type_class($j["type"]).' title="'.h($j["type"].($j["length"]?"($j[length])":"").($j["null"]?" NULL":'')).'">'.h($j["field"]).'</span>';echo"<br>".($j["primary"]?"<i>$X</i>":$X);}foreach((array)$S["references"]as$zl=>$uj){foreach($uj
as$Rf=>$pj){$Sf=$Rf-$S["pos"][1];$Yk=($Sf>0?"left: 100%; width: calc($Sf"."em - 100%)":"left: $Sf"."em");$Xm=($Sf>0?"100%":(-$Sf)."em");$q=0;foreach($pj[0]as$Ek)echo"\n<div class='references' title='".h($zl)."' id='refs$Rf-".($q++)."' style='$Yk"."; top: ".$Dd[$A][$Ek]."em; padding-top: .5em;'>"."<div style='border-top: 1px solid gray; width: $Xm;'></div></div>";}}foreach((array)$sj[$A]as$zl=>$uj){foreach($uj
as$Rf=>$_l){$Sf=$Rf-$S["pos"][1];$q=0;foreach($_l
as$xl)echo"\n<div class='references arrow' title='".h($zl)."' id='refd$Rf-".($q++)."' style='left: $Sf"."em; top: ".$Dd[$A][$xl]."em;'>"."<div style='height: .5em; border-bottom: 1px solid gray; width: ".(-$Sf)."em;'></div>"."</div>";}}echo"\n</div>\n";}foreach($L
as$A=>$S){foreach((array)$S["references"]as$zl=>$uj){if($L[$zl]){foreach($uj
as$Rf=>$pj){$Mg=$Ae;$sg=-10;foreach($pj[0]as$v=>$Ek){$Ii=$S["pos"][0]+$Dd[$A][$Ek];$Ji=$L[$zl]["pos"][0]+$Dd[$zl][$pj[1][$v]];$Mg=min($Mg,$Ii,$Ji);$sg=max($sg,$Ii,$Ji);}echo"<div class='references' id='refl$Rf' style='left: $Rf"."em; top: $Mg"."em; padding: .5em 0;'><div style='border-right: 1px solid gray; margin-top: 1px; height: ".($sg-$Mg)."em;'></div></div>\n";}}}}echo'</div>
<p class="links"><a href="',h(ME."schema=".url_escape($da)),'" id="schema-link">',lang(171),'</a>
';}elseif(isset($_GET["dump"])){$a=$_GET["dump"];if($_POST&&!$i){$h=["auto_increment"=>''];foreach(["type","routine","event","trigger"]as$dl){if(support($dl))$h[$dl."s"]='';}save_settings(array_intersect_key($_POST+$h,array_flip(["output","format","db_style","schema_style","table_style","data_style"])+$h),"adminer_export");$sa=(DB==""||$_GET["ns"]==="");$U=array_flip((array)$_POST["tables"])+array_flip((array)$_POST["data"]);$ud=dump_headers((count($U)==1?key($U):DB),($sa||count($U)>1));$uf=preg_match('~sql~',$_POST["format"]);if($uf){echo"-- Adminer ".VERSION." ".get_driver(DRIVER)." ".str_replace("\n"," ",connection()->server_info)." dump\n\n";if(JUSH=="sql"){echo"SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
".($_POST["data_style"]?"SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';
":"")."
";connection()->query("SET time_zone = '+00:00'");connection()->query("SET sql_mode = ''");}}$Yk=$_POST["db_style"];$f=[DB];if(DB==""){$f=$_POST["databases"];if(is_string($f))$f=explode("\n",rtrim(str_replace("\r","",$f),"\n"));}foreach((array)$f
as$g){adminer()->dumpDatabase($g);if(connection()->select_db($g)){if($uf&&$Yk)echo
use_sql($g,$Yk).";\n\n";foreach(($_GET["ns"]===""?(array)$_POST["schemas"]:(DB!=""||!support("scheme")?[""]:adminer()->schemas()))as$L){if($L!=""){if(DB==""&&information_schema(DB,$L))continue;set_schema($L);}if($uf&&$_POST["schema_style"]&&function_exists('Adminer\use_schema_sql'))echo
use_schema_sql($_GET["ns"],$_POST["schema_style"]).";\n\n";$Uk=($_POST["table_style"]||$_POST["data_style"]?table_status('',true):[]);$td=[];$ac=[];foreach($Uk
as$A=>$T){if($sa||in_array($A,(array)$_POST["tables"]))$td[$A]=$T;if($sa||in_array($A,(array)$_POST["data"]))$ac[$A]=$T;}if($uf){if($_POST["table_style"]=="DROP+CREATE"&&function_exists('Adminer\drop_sql'))echo
drop_sql($td);if($_POST["data_style"]=="TRUNCATE+INSERT"&&function_exists('Adminer\truncate_all_sql')){$bm=[];foreach($ac
as$A=>$T){if(!is_view($T)&&!($_POST["table_style"]=="DROP+CREATE"&&isset($td[$A])))$bm[]=$A;}echo
truncate_all_sql($bm);}$ci="";if($_POST["types"]){foreach(types()as$r=>$V){$mc=type_definition($r);$sh=($mc["kind"]=='d'?"DOMAIN":"TYPE");if($mc["definition"])$ci
.=($Yk!='DROP+CREATE'?"DROP $sh IF EXISTS ".table($V).";;\n":"")."CREATE $sh ".table($V)." $mc[definition];\n\n";else$ci
.="-- Could not export type ".preg_replace('~[\r\n]+~',' ',$V)."\n\n";}}if($_POST["routines"]){foreach(routines()as$J){$A=$J["ROUTINE_NAME"];$Kj=$J["ROUTINE_TYPE"];$bf=routine($J["SPECIFIC_NAME"],$Kj);if($bf["definition"]!=""){$Ob=create_routine($Kj,["name"=>$A]+$bf);set_utf8mb4($Ob);$ci
.=($Yk!='DROP+CREATE'?"DROP $Kj IF EXISTS ".table($A).";;\n":"")."$Ob;\n\n";}else$ci
.="-- Could not export ".strtolower($Kj)." ".preg_replace('~[\r\n]+~',' ',$A)."\n\n";}}if($_POST["events"]){foreach(get_rows("SHOW EVENTS",null,"-- ")as$J){$Ob=remove_definer(get_val("SHOW CREATE EVENT ".idf_escape($J["Name"]),3));set_utf8mb4($Ob);$ci
.=($Yk!='DROP+CREATE'?"DROP EVENT IF EXISTS ".idf_escape($J["Name"]).";;\n":"")."$Ob;;\n\n";}}echo($ci&&JUSH=='sql'?"DELIMITER ;;\n\n$ci"."DELIMITER ;\n\n":$ci);}if($_POST["table_style"]||$_POST["data_style"]){$Om=[];$ri=[];$hj=[];foreach($Uk
as$A=>$T){if(isset($Uk[$T["partition_of"]]))$ri[$T["partition_of"]][]=$A;else$hj[]=$A;}$Rh=[];while($hj){$A=array_shift($hj);$Rh[$A]=$Uk[$A];$hj=array_merge((array)$ri[$A],$hj);}foreach($Rh
as$A=>$T){$S=array_key_exists($A,$td);$Yb=(array_key_exists($A,$ac)&&!array_intersect((array)$ri[$A],array_keys($ac)));if($S||$Yb){$Nl=null;if($ud=="tar"){$Nl=new
TmpFile;ob_start([$Nl,'write'],1e5);}adminer()->dumpTable($A,($S?$_POST["table_style"]:""),(is_view($T)?2:0));if(is_view($T))$Om[]=$A;elseif($Yb){$k=fields($A);$M=["*"];$Kb=convert_fields($k,$k);if($Kb)$M[]=substr($Kb,2);adminer()->dumpData($A,$_POST["data_style"],"",$M);}if($uf&&$_POST["triggers"]&&$S&&($am=trigger_sql($A)))echo"\nDELIMITER ;;\n$am\nDELIMITER ;\n";if($ud=="tar"){ob_end_flush();tar_file((DB!=""?"":"$g/")."$A.csv",$Nl);}elseif($uf)echo"\n";}}if($uf&&$_POST["table_style"]&&function_exists('Adminer\foreign_keys_sql')){foreach($td
as$A=>$T){if(!is_view($T))echo
foreign_keys_sql($A);}}if($uf){foreach($Om
as$Nm)adminer()->dumpTable($Nm,$_POST["table_style"],1);}if($ud=="tar")echo
pack("x1024");}}}}adminer()->dumpFooter();exit;}page_header(lang(82),$i,($_GET["export"]!=""?["table"=>$_GET["export"]]:[]),h(DB));echo'
<form method="post">
<table class="layout">
';$ec=['','USE','DROP+CREATE','CREATE'];$Uj=(JUSH=="mssql"?['','DROP+CREATE','CREATE']:$ec);$rl=['','DROP+CREATE','CREATE'];$Zb=['','TRUNCATE+INSERT','INSERT'];if(JUSH=="sql")$Zb[]='INSERT+UPDATE';$J=get_settings("adminer_export");if(!$J)$J=["output"=>"text","format"=>"sql","db_style"=>(DB!=""?"":"CREATE"),"schema_style"=>"","table_style"=>"DROP+CREATE","data_style"=>"INSERT"];echo"<tr><th>".lang(172)."<td>".html_radios("output",adminer()->dumpOutput(),$J["output"])."\n","<tr><th>".lang(173)."<td>".html_radios("format",adminer()->dumpFormat(),$J["format"])."\n",(JUSH=="sqlite"?"":"<tr><th>".lang(17)."<td>".html_select('db_style',$ec,$J["db_style"]).(support("type")?checkbox("types",1,$J["types"],lang(0)):"").(support("routine")?checkbox("routines",1,$J["routines"],lang(78)):"").(support("event")?checkbox("events",1,$J["events"],lang(80)):"")),(function_exists('Adminer\use_schema_sql')?"<tr><th>".lang(16)."<td>".html_select('schema_style',$Uj,$J["schema_style"]):""),"<tr><th>".lang(148)."<td>".html_select('table_style',$rl,$J["table_style"]).checkbox("auto_increment",1,$J["auto_increment"],lang(58)).(support("trigger")?checkbox("triggers",1,$J["triggers"],lang(166)):""),"<tr><th>".lang(174)."<td>".html_select('data_style',$Zb,$J["data_style"]),'</table>
';adminer()->dumpPrint();echo'<p><input type=\'submit\' value=\'',lang(82),'\'>
',input_token(),'
<table',on('click','dumpClick'),'>
';$Qi=[];if($_GET["ns"]===""&&support("scheme")){echo"<thead><tr><th style='text-align: left;'>","<label class='block'><input type='checkbox' id='check-schemas' checked class='jsonly' title='".lang(175)."'".on('click','formCheck','^schemas\[').">".lang(16)."</label>","<tbody>\n";foreach(adminer()->schemas()as$L){if(!information_schema(DB,$L))echo"<tr><td>".checkbox("schemas[]",$L,true,$L,"","block")."\n";}}elseif(DB!=""){$jb=($a!=""?"":" checked");echo"<thead><tr>","<th style='text-align: left;'><label class='block'><input type='checkbox' id='check-tables'$jb class='jsonly' title='".lang(175)."'".on('click','formCheck','^tables\[').">".lang(156)."</label>","<th style='text-align: right;'><label class='block'>".lang(174)."<input type='checkbox' id='check-data'$jb class='jsonly' title='".lang(175)."'".on('click','formCheck','^data\[')."></label>","<tbody>\n";$Om="";$ul=tables_list();foreach($ul
as$A=>$V){$Pi=preg_replace('~_.*~','',$A);$jb=($a==""||$a==(substr($a,-1)=="%"?"$Pi%":$A));$Ui="<tr><td>".checkbox("tables[]",$A,$jb,$A,"","block");if($V!==null&&!preg_match('~table~i',$V))$Om
.="$Ui\n";else
echo"$Ui<td align='right'><label class='block'><span id='Rows-".h($A)."'></span>".checkbox("data[]",$A,$jb)."</label>\n";$Qi[$Pi]++;}echo$Om;if($ul)echo
script("ajaxSetHtml('".js_escape(ME)."script=db');");}else{$f=adminer()->databases();echo"<thead><tr><th style='text-align: left;'>","<label class='block'>".($f?"<input type='checkbox' id='check-databases'".($a==""?" checked":"")." class='jsonly' title='".lang(175)."'".on('click','formCheck','^databases\[').">":"").lang(17)."</label>","<tbody>\n";if($f){foreach($f
as$g){if(!information_schema($g)){$Pi=preg_replace('~_.*~','',$g);echo"<tr><td>".checkbox("databases[]",$g,$a==""||$a=="$Pi%",$g,"","block")."\n";$Qi[$Pi]++;}}}else
echo"<tr><td><textarea name='databases' rows='10' cols='20'></textarea>";}echo'</table>
</form>
';$Md=true;foreach($Qi
as$v=>$X){if($v!=""&&$X>1){echo($Md?"<p>":" ")."<a href='".h(ME)."dump=".url_escape("$v%")."'>".h($v)."</a>";$Md=false;}}}elseif(isset($_GET["privileges"])){page_header(lang(77));echo'<p class="links"><a href="'.h(ME).'user=">'.lang(176)."</a>";$H=connection()->query("SELECT User, Host FROM mysql.".(DB==""?"user":"db WHERE ".q(DB)." LIKE Db")." ORDER BY Host, User");$ge=$H;if(!$H)$H=connection()->query("SELECT SUBSTRING_INDEX(CURRENT_USER, '@', 1) AS User, SUBSTRING_INDEX(CURRENT_USER, '@', -1) AS Host");echo"<form><p>\n";hidden_fields_get();echo
input_hidden("db",DB),($ge?"":input_hidden("grant")),"<table class='odds'>\n","<thead><tr><th>".lang(41)."<th>".lang(39)."<td class='hover'><tbody>\n";$q=0;while($J=$H->fetch_assoc()){$r="user-".($q++);echo"<tr><td id='$r'>".h($J["User"]),"<td id='$r-host'>".h($J["Host"]),'<td class="hover"><a href="'.h(ME.'user='.url_escape($J["User"]).'&host='.url_escape($J["Host"])).'"'." id='$r-edit' aria-labelledby='$r-edit $r $r-host'>".lang(20)."</a>\n";}if(!$ge||DB!="")echo"<tr><td><input name='user' autocapitalize='off'>","<td><input name='host' value='localhost' autocapitalize='off'>","<td class='hover'><input type='submit' value='".lang(20)."'>\n";echo"</table>\n","</form>\n";}elseif(isset($_GET["sql"])){$bg=driver()->lineComment();$Gk="(?:\\s|\xEF\xBB\xBF|".driver()->blockComment()."[\s\S]*?\\*/|(?:$bg)[^\n]*\n?|--\r?\n)";$Ok="~^(?:$Gk|;)*+(ATTACH|VACUUM\\b.*\\bINTO)\\b~is";if(!$i&&$_POST["export"]&&JUSH=="sqlite"&&preg_match($Ok,$_POST["query"],$_)!==0)$i=lang(177,preg_match('~ATTACH~i',$_[1])?'ATTACH':'VACUUM INTO');if(!$i&&$_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers("sql");if($_POST["format"]=="sql")echo"$_POST[query]\n";else{adminer()->dumpTable("","");adminer()->dumpData("","table",$_POST["query"]);adminer()->dumpFooter();}exit;}if(!$i&&$_POST["val"]){$oa=0;$Zk=true;$cb=[];$Rj=0;foreach($_POST["val"]as$K)$Rj+=count($K);$Qa=$Rj>1&&driver()->begin();foreach($_POST["val"]as$jl=>$K){$S=bracket_escape($jl,true);$k=fields($S);$kl=indexes($S);foreach($K
as$s=>$J){parse_str(bracket_escape($s,true),$Z);$jm=[];foreach($Z["where"]as$v=>$X)$jm[bracket_escape($v,true)]=$X;if(!$k||$Z["null"]||array_diff_key($jm,$k)||!unique_array($jm,$kl)){$Zk=false;break
2;}$O=[];$M=[];foreach($J
as$Cf=>$X){$v=bracket_escape($Cf,true);$j=idx($k,$v);if(!$j){$Zk=false;break
3;}$O[idf_escape($v)]=(preg_match('~char|text~',$j["type"])||$X!=""?adminer()->processInput($j,$X):"NULL");$M[$Cf]=$v;}$gj=where($Z,$k);if(!driver()->update($S,$O," WHERE $gj",0," ")){$Zk=false;break
2;}$oa+=connection()->affected_rows;$d=[];foreach($M
as$v)$d[]=idf_escape($v);$sm=driver()->select($S,$d,[$gj],$d);$ih=($sm?$sm->fetch_row():[]);$yf=0;foreach($M
as$Cf=>$v){$j=$k[$v];$Xk=['type'=>(preg_match('~binary~',$j["type"])?'blob':$j["type"])];$cb["val[$jl][$s][$Cf]"]=select_value(idx($ih,$yf++),"",$Xk,null);}}}if($Qa&&$Zk)$Zk=driver()->commit();queries_redirect(null,lang(178,$oa),$Zk);if($Qa&&!$Zk)driver()->rollback();page_headers();page_messages($i);foreach($cb
as$A=>$X)echo"<div data-name='".h($A)."' hidden>$X</div>\n";exit;}restart_session();$Ge=&get_session("queries");$Fe=&$Ge[DB];if(!$i&&$_POST["clear"]){$Fe=[];redirect(remove_from_uri("history"));}stop_session();$ma=get_settings("adminer_import");if($_POST&&$ma)save_settings($ma,"adminer_import");page_header((isset($_GET["import"])?lang(81):lang(70)),$i);$fd=0;function
query_error_line($Cl,$yh,$G,$ag){return
substr_count(substr($Cl,0,$yh),"\n")+($ag?:substr_count(substr($G,0,strspn($G," \t\r\n")),"\n")+1);}if(!$i&&$_POST&&!(isset($_GET["import"])&&adminer()->importProcess())){$oc=driver()->delimiter;$n=false;$l="";if(!isset($_GET["import"]))$G=$_POST["query"];elseif($_POST["webfile"]){$Jk=adminer()->importServerPath();$Jk=(file_exists($Jk)?$Jk:"compress.zlib://$Jk.gz");$l=basename($Jk);$n=@fopen($Jk,"rb");$G=($n?fread($n,1e6):false);}else{$G=get_file("sql_file",true,$oc);$l=implode(", ",(array)$_FILES["sql_file"]["name"]);}if(is_string($G)){if(($_g=ini_bytes("memory_limit"))!="-1")ini_set("memory_limit",max($_g,strval(2*strlen($G)+memory_get_usage()+8e6)));if($G!=""&&strlen($G)<1e6){$bj=$G.(preg_match("~$oc\\s*\$~",$G)?"":$oc);if(!$Fe||first(end($Fe))!=$bj){restart_session();$Fe[]=[$bj,time()];set_session("queries",$Ge);stop_session();}}$yh=0;$fj=0;$Wc=true;$Mb=false;$Gg=false;$Db=connect();if($Db&&DB!=""){$Db->select_db(DB);if($_GET["ns"]!="")set_schema($_GET["ns"],$Db);}$xb=0;$gd=[];$jj=driver()->quoteStart();$Rl=microtime(true);while($G!=""){if(!$yh&&preg_match("~^$Gk*+DELIMITER\\s+(\\S+)~i",$G,$_)){$oc=preg_quote($_[1]);$G=substr($G,strlen($_[0]));$fj+=strlen($_[0]);}elseif(!$yh&&JUSH=='pgsql'&&preg_match("~^($Gk*+COPY\\s+)[^;]+\\s+FROM\\s+stdin;~i",$G,$_)){$oc="\n\\\\\\.\r?\n";$Mb=true;$yh=strlen($_[0]);}elseif(!$yh&&JUSH=='pgsql'&&preg_match("~^$Gk*+\\\\connect[ \t][^\n]*~",$G,$_)){$oc="\n";$Gg=true;$yh=strlen($_[0]);}else{preg_match("($oc\\s*|$jj|\$)",$G,$_,PREG_OFFSET_CAPTURE,$yh);list($Vd,$F)=$_[0];if(!$Vd&&$n&&!feof($n))$G
.=fread($n,1e5);else{if(!$Vd&&rtrim($G)=="")break;$yh=$F+strlen($Vd);if($Vd&&!preg_match("(^$oc)",$Vd)){$ij=driver()->quoteEnd($Vd);while(preg_match("($ij|\$)s",$G,$_,PREG_OFFSET_CAPTURE,$yh)){$Sj=$_[0][0];if(!$Sj&&$n&&!feof($n))$G
.=fread($n,1e5);else{$yh=$_[0][1]+strlen($Sj);if(!$_[1])break;}}}else{$bj=substr($G,0,$F+($Mb?3:0));$G=substr($G,$yh);$cj=$fj;$fj+=$yh;$yh=0;if($Mb||$Gg){$oc=driver()->delimiter;$Mb=false;$Gg=false;}$qb="<code class='jush-".JUSH."'>".adminer()->sqlCommandQuery($bj)."</code>";if(preg_match("~^$Gk*+\$~",$bj)){echo($_POST["only_errors"]?"":"<pre>$qb</pre>\n");continue;}$Wc=false;$xb++;$Ui="<pre id='sql-$xb'>$qb</pre>\n";if(JUSH=="sqlite"&&preg_match($Ok,$bj,$_)!==0){echo$Ui,"<p class='error'>".lang(177,preg_match('~ATTACH~i',$_[1])?'ATTACH':'VACUUM INTO')."\n";$gd[]=" <a href='#sql-$xb'>$xb</a>";if(!$fd&&!isset($_GET["import"]))$fd=query_error_line($_POST["query"],$cj,$bj,0);if($_POST["error_stops"])break;}else{if(!$_POST["only_errors"]){echo$Ui;ob_flush();flush();}$P=microtime(true);if(JUSH=="pgsql"&&preg_match("~^$Gk*+\\\\connect\\s+(\"(?:[^\"]|\"\")+\"|[^\\s\";]+)\\s*;*\\s*\$~",$bj,$_)){$g=idf_unescape($_[1]);if(connection()->select_db($g)){if($Db)$Db->select_db($g);echo($_POST["only_errors"]?"":"<p class='message'>".lang(17).": ".h($g)." <span class='time'>(".format_time($P).")</span>\n");continue;}}elseif(connection()->multi_query($bj)&&$Db&&preg_match("~^$Gk*+USE\\b~i",$bj))$Db->query($bj);do{$H=connection()->store_result();if(connection()->error){echo($_POST["only_errors"]?$Ui:""),"<p class='error'>".lang(179).(connection()->errno?" (".connection()->errno.")":"").": ".adminer()->error()."\n";$gd[]=" <a href='#sql-$xb'>$xb</a>";if(!$fd&&!isset($_GET["import"]))$fd=query_error_line($_POST["query"],$cj,$bj,driver()->errorLine($bj));if($_POST["error_stops"])break
2;}else{$y=ME."sql=".url_escape(trim($bj));$Gl=" <span class='time'>(".format_time($P).")</span>".(strlen($y)<adminer()->sqlUrlLength()-100?" <a href='".h($y)."'>".lang(20)."</a>":"");$oa=connection()->affected_rows;$Rm=($_POST["only_errors"]?"":driver()->warnings());$Sm="warnings-$xb";if($Rm)$Gl
.=", <a href='#$Sm' class='toggle'>".lang(53)."</a>";$rd="";$sd="explain-$xb";if(is_object($H)){$x=$_POST["limit"];$qh=$x;$Nc=!$_POST["only_errors"];if($Nc)echo"<form method='post'>\n";$Uh=print_select_result($H,$Db,[],$qh,$Nc);if(!$_POST["only_errors"]){$qh=max($H->num_rows,$qh);echo"<p class='sql-footer'>".($qh?($x&&$qh>$x?lang(180,$x):"").lang(181,$qh):""),$Gl;if($Db&&preg_match("~^($Gk|\\()*+SELECT\\b~i",$bj)&&($rd=adminer()->explain($Db,$bj,$Uh))!="")echo", <a href='#$sd' class='toggle'>Explain</a>";if($Nc)echo", <input type='submit' name='save' value='".lang(24)."' class='jsonly' disabled"." title='".lang(182)."'".on('click','sqlSave',lang(27)).">";$r="export-$xb";echo", <a href='#$r' class='toggle'>".lang(82)."</a><span id='$r' class='hidden'>: ".html_select("output",adminer()->dumpOutput(),$ma["output"])." ".html_select("format",adminer()->dumpFormat(),$ma["format"]).input_hidden("query",$bj)."<input type='submit' name='export' value='".lang(82)."'".($x?"":on('click','sqlExport')).">".input_token()."</span>\n"."</form>\n";}}else{if(preg_match("~^$Gk*+(CREATE|DROP|ALTER)$Gk++(DATABASE|SCHEMA)\\b~i",$bj)){restart_session();set_session("dbs",null);stop_session();}if(!$_POST["only_errors"])echo"<p class='message' title='".h(connection()->info)."'>".lang(183,$oa)."$Gl\n";}echo($Rm?"<div id='$Sm' class='hidden'>\n$Rm</div>\n":""),($rd!=""?"<div id='$sd' class='hidden explain'>\n$rd</div>\n":"");}$P=microtime(true);}while(connection()->next_result());}}}}}if($Wc)echo"<p class='message'>".lang(184)."\n";else{$Ve=connection()->inTransaction();driver()->rollback();if($Ve)echo"<pre><code class='jush-".JUSH."'>ROLLBACK".(JUSH=="mssql"?" TRANSACTION":"")." -- Adminer</code></pre>\n";if($_POST["only_errors"])echo"<p class='message'>".($l!=""?"<b>".h($l).":</b> ":"").lang(185,$xb-count($gd))," <span class='time'>(".format_time($Rl).")</span>\n";elseif($gd&&$xb>1)echo"<p class='error'>".lang(179).": ".implode("",$gd)."\n";}}else
echo"<p class='error'>".upload_error($G)."\n";}echo'
<form method="post" enctype="multipart/form-data" id="form"';$tm="";if(!isset($_GET["import"]))echo
on('submit','sqlSubmit',remove_from_uri("sql|limit|error_stops|only_errors|history"),adminer()->sqlUrlLength());else
echo
on_upload_progress($tm);echo'>
';$od="<input type='submit' value='".lang(186)."' title='Ctrl+Enter'>";if(!isset($_GET["import"])){$bj=$_GET["sql"];if($_POST)$bj=$_POST["query"];elseif($_GET["history"]=="all")$bj=$Fe;elseif($_GET["history"]!="")$bj=idx($Fe[$_GET["history"]],0);echo"<p>";textarea("query",$bj,20,80,JUSH,$fd,"title");echo($_POST?"":script("qs('textarea').focus();")),"<p>";adminer()->sqlPrintAfter();echo"$od\n","<label>".lang(187).": <input type='number' name='limit' class='size' value='".h($_POST?$_POST["limit"]:$_GET["limit"])."'></label>\n";}else{$oe=(extension_loaded("zlib")?"[.gz]":"");echo"<fieldset><legend>".lang(188)."</legend><div>",($tm?input_hidden(ini_get("session.upload_progress.name"),$tm):""),"<label for='sql-file'>SQL$oe</label>: ".file_input(" name='sql_file[]' id='sql-file' multiple","\n$od"),($tm?" <progress class='jsonly hidden' max='1' value='0'></progress>":""),"</div></fieldset>\n";$Se=adminer()->importServerPath();if($Se)echo"<fieldset><legend>".lang(189)."</legend><div>",lang(190,"<code>".h($Se)."$oe</code>")," <input type='submit' name='webfile' value='".lang(191)."'>","</div></fieldset>\n";adminer()->importPrint();echo"<p>";}echo
checkbox("error_stops",1,($_POST?$_POST["error_stops"]:isset($_GET["import"])||$_GET["error_stops"]),lang(192))."\n",checkbox("only_errors",1,($_POST?$_POST["only_errors"]:isset($_GET["import"])||$_GET["only_errors"]),lang(193))."\n",input_token();if(!isset($_GET["import"])&&$Fe){print_fieldset("history",lang(194),$_GET["history"]!="");for($X=end($Fe);$X;$X=prev($Fe)){$v=key($Fe);list($bj,$Gl,$Sc)=$X;$r="history-$v";echo'<div><a href="'.h(ME."sql=&history=$v")."\" class='hover' id='$r' aria-labelledby='$r $r-query'>".lang(20)."</a>"." <span class='time' title='".@date('Y-m-d',$Gl)."'>".@date("H:i:s",$Gl)."</span>"." <code class='sql jush-".JUSH."' id='$r-query'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim(preg_replace("~^(?:$bg).*~m",'',$bj))),80,"</code>").($Sc?" <span class='time'>($Sc)</span>":"")."</div>\n";}echo"<input type='submit' name='clear' value='".lang(195)."'>\n","<a href='".h(ME."sql=&history=all")."'>".lang(196)."</a>\n","</div></fieldset>\n";}echo'</form>
';}elseif(isset($_GET["edit"])){$a=$_GET["edit"];$k=fields($a);$Z=(isset($_GET["select"])?($_POST["check"]&&count($_POST["check"])==1?where_check($_POST["check"][0],$k):""):where($_GET,$k));$qm=(isset($_GET["select"])?$_POST["edit"]:$Z);foreach($k
as$A=>$j){if((!$qm&&!isset($j["privileges"]["insert"]))||adminer()->fieldName($j)=="")unset($k[$A]);}if($_POST&&!$i&&!isset($_GET["select"])){$z=relative_uri((string)$_POST["referer"]);if($_POST["insert"])$z=($qm?null:relative_uri());elseif(!preg_match('~^.+&select=.+$~',$z))$z=ME."select=".url_escape($a);$u=indexes($a);$km=unique_array($_GET["where"],$u);$gj="\nWHERE $Z";if(isset($_POST["delete"]))queries_redirect($z,lang(197),driver()->delete($a,$gj,$km?0:1));else{$O=[];foreach($k
as$A=>$j){$X=process_input($j);if($X!==false&&$X!==null)$O[idf_escape($A)]=$X;}if($qm){if(!$O)redirect($z);queries_redirect($z,lang(198),driver()->update($a,$O,$gj,$km?0:1));if(is_ajax()){page_headers();page_messages($i);exit;}}else{$H=driver()->insert($a,$O);$Qf=($H?last_id($H):0);queries_redirect($z,lang(199,($Qf?" $Qf":"")),$H);}}}$J=null;$G="";$Gl="";if($Z){$M=[];$gk=["*"];foreach($k
as$A=>$j){if(isset($j["privileges"]["select"])){$Ba=($_POST["clone"]&&$j["auto_increment"]?"''":convert_field($j));$c=($Ba?"$Ba AS ":"").idf_escape($A);$M[]=$c;if($Ba)$gk[]=$c;}}$J=[];if(!support("table")){$M=["*"];$gk=$M;}if($M){$P=microtime(true);$H=driver()->select($a,$M,[$Z],$M,[],(isset($_GET["select"])?2:1));$G=str_replace("SELECT ".implode(", ",$M),"SELECT ".implode(", ",$gk),driver()->query);$Gl=format_time($P);if(!$H)$i=adminer()->error();else{$J=$H->fetch_assoc();if(!$J)$J=false;}if(isset($_GET["select"])&&(!$J||$H->fetch_assoc()))$J=null;}}if(!$k&&driver()->primary!=""){if(!$Z){$H=driver()->select($a,["*"],[],["*"]);$J=($H?$H->fetch_assoc():false);if(!$J)$J=[driver()->primary=>""];}if($J){foreach($J
as$v=>$X){if(!$Z)$J[$v]=null;$k[$v]=["field"=>$v,"null"=>($v!=driver()->primary),"auto_increment"=>($v==driver()->primary)];}}}if($_POST["save"]){$Ki=[];foreach((array)$_POST["fields"]as$v=>$X)$Ki[bracket_escape($v,true)]=$X;$J=$Ki+($J?$J:[]);}edit_form($a,$k,$J,$qm,$i,$G,$Gl);}elseif(isset($_GET["create"])){function
referencable_primary($ik){$I=[];foreach(table_status('',true)as$ml=>$S){if($ml!=$ik&&!$S["dependent"]&&fk_support($S)){foreach(fields($ml)as$j){if($j["primary"]){if($I[$ml]){unset($I[$ml]);break;}$I[$ml]=$j;}}}}return$I;}$a=$_GET["create"];$oi=driver()->partitionBy;$si=($oi&&$a!=""?driver()->partitionsInfo($a):[]);$rj=referencable_primary($a);$Td=[];foreach($rj
as$ml=>$j)$Td[str_replace("`","``",$ml)."`".str_replace("`","``",$j["field"])]=$ml;$Xh=[];$T=[];$nh=false;if($a!=""){$Xh=fields($a);$T=table_status1($a);$nh=(count($T)<2);}$wa=($a==""||driver()->supportsAlterTable($T));$J=$_POST;$J["fields"]=(array)$J["fields"];if($J["auto_increment_col"])$J["fields"][$J["auto_increment_col"]]["auto_increment"]=true;if($_POST&&!$i)save_settings(["comments"=>$_POST["comments"],"defaults"=>$_POST["defaults"]]);if($_POST&&!process_fields($J["fields"])&&!$i){if($_POST["drop"])queries_redirect(substr(ME,0,-1),lang(200),drop_tables([$a]));else{$k=[];$ta=[];$xm=false;$Rd=[];$Wh=reset($Xh);$qa=" FIRST";foreach($J["fields"]as$j){$m=$Td[$j["type"]];$dm=($m!==null?$rj[$m]:$j);if($j["field"]!=""){if(!$j["generated"])$j["default"]=null;$j["default_sql"]=($j["generated"]=="DEFAULT SQL");$Zi=process_field($j,$dm);$ta[]=[$j["orig"],$Zi,$qa];if(!$Wh||$Zi!==process_field($Wh,$Wh)){$k[]=[$j["orig"],$Zi,$qa];if($j["orig"]!=""||$qa||(JUSH=="sqlite"&&$j["comment"]!=""))$xm=true;}if($m!==null)$Rd[idf_escape($j["field"])]=($a!=""&&JUSH!="sqlite"?"ADD":" ").format_foreign_key(['table'=>$Td[$j["type"]],'source'=>[$j["field"]],'target'=>[$dm["field"]],'on_delete'=>$j["on_delete"],],object_name("FOREIGN",trim($J["name"]),[$j["field"]]));$qa=" AFTER ".idf_escape($j["field"]);}elseif($j["orig"]!=""){$xm=true;$k[]=[$j["orig"]];}if($j["orig"]!=""){$Wh=next($Xh);if(!$Wh)$qa="";}}$qi=[];if(in_array($J["partition_by"],$oi)){foreach($J
as$v=>$X){if(preg_match('~^partition~',$v))$qi[$v]=$X;}foreach($qi["partition_names"]as$v=>$A){if($A==""){unset($qi["partition_names"][$v]);unset($qi["partition_values"][$v]);}}$qi["partition_names"]=array_values($qi["partition_names"]);$qi["partition_values"]=array_values($qi["partition_values"]);if($qi==$si)$qi=[];}elseif(preg_match("~partitioned~",$T["Create_options"]))$qi=null;$Bg=lang(201);if($a==""){cookie("adminer_engine",$J["Engine"]);$Bg=lang(202);}$A=trim($J["name"]);$z=ME.(support("table")?"table=":"select=").url_escape($A);$yb=($J["Comment"]!=$T["Comment"]?$J["Comment"]:null);$Zc=($J["Engine"]&&$J["Engine"]!=$T["Engine"]?$J["Engine"]:"");$H=alter_table($a,$A,(JUSH=="sqlite"&&($xm||$Rd||$yb!==null||$Zc)?$ta:$k),$Rd,$yb,$Zc,($J["Collation"]&&$J["Collation"]!=$T["Collation"]?$J["Collation"]:""),($J["Auto_increment"]!=""?number($J["Auto_increment"]):""),$qi);if($H&&!Queries::$queries&&$a!=""&&!$k&&!$Rd)redirect($z);queries_redirect($z,$Bg,$H);}}$Sk=($a!=""?"alter":"create");page_header(($a!=""?lang(51):lang(83)),$i,["table"=>$a],h($a),$nh,doc_link(['sql'=>"$Sk-table.html",'mariadb'=>($a!=""?"$Sk-table":""),]));if(!$_POST){$gm=driver()->types();$J=["Engine"=>$_COOKIE["adminer_engine"],"fields"=>[["field"=>"","type"=>(isset($gm["int"])?"int":(isset($gm["integer"])?"integer":"")),"on_update"=>""]],"partition_names"=>[""],];if($a!=""){$J=$T;$J["name"]=$a;$J["fields"]=[];if(!$_GET["auto_increment"])$J["Auto_increment"]="";foreach($Xh
as$j){if($j["generated"])$j["default"]=ltrim($j["default"]);$j["generated"]=$j["generated"]?:(isset($j["default"])?($j["default_sql"]?"DEFAULT SQL":"DEFAULT"):"");$J["fields"][]=$j;}if($oi){$J+=$si;$J["partition_names"][]="";$J["partition_values"][]="";}}}$ub=flat_collations();$ad=driver()->engines();foreach($ad
as$Zc){if(!strcasecmp($Zc,$J["Engine"])){$J["Engine"]=$Zc;break;}}$ng=max_input_vars(13,20);if($ng){$Ce=(count($J["fields"])>$ng?"":" hidden");echo"<p".($Ce?" id='max-fields' data-columns='$ng'":"")." class='error$Ce'>".max_input_vars_error()."\n";}echo'
<form method="post" id="form">
<p>
';if(support("columns")||$a==""){echo
lang(203).": <input name='name'".($a==""&&!$_POST?" autofocus":"")." data-maxlength='64' value='".h($J["name"])."' autocapitalize='off'>\n",(!$wa?h($T["Engine"])."\n":($ad?html_select("Engine",[""=>"(".lang(204).")"]+$ad,$J["Engine"],on('change','helpClose').on_help_value())."\n":""));if($ub)echo"<datalist id='collations'>".optionlist($ub)."</datalist>\n",(preg_match("~sqlite|mssql~",JUSH)?"":"<input list='collations' name='Collation' value='".h($J["Collation"])."' placeholder='(".lang(130).")'>\n");echo"<input type='submit' value='".lang(24)."'>\n";}if(support("columns")&&$wa){echo"<div class='scrollable'>\n","<table id='edit-fields' class='nowrap'>\n";edit_fields($J["fields"],$ub,"TABLE",$Td);echo"</table>\n",script("editFields();"),"</div>\n<p>\n",lang(58).": <input type='number' name='Auto_increment' class='size' value='".h($J["Auto_increment"])."'>\n",checkbox("defaults",1,($_POST?$_POST["defaults"]:get_setting("defaults")),lang(205),on('click','columnShowClick',6),"jsonly");$_b=($_POST?$_POST["comments"]:get_setting("comments"));if(support("comment")){echo
checkbox("comments",1,$_b,lang(57),on('click','editingCommentsClick',true),"jsonly").' ';$b=" name='Comment' data-maxlength='".(min_version(5.5)?2048:60)."'".($_b?"":" class='hidden'");echo
adminer()->commentInput('TABLE',$b,$J["Comment"]);}echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';}echo'
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,$a)),'>
';if($oi&&(JUSH=='sql'||$a=="")){$pi=preg_match('~RANGE|LIST~',$J["partition_by"]);print_fieldset("partition",lang(207),$J["partition_by"]);echo"<p>".html_select("partition_by",array_merge([""],$oi),$J["partition_by"],on('change','partitionByChange').on_help_value('.','PARTITION BY $&'))."\n","(<input name='partition' value='".h($J["partition"])."'>)\n",lang(208).": <input type='number' name='partitions' class='size".($pi||!$J["partition_by"]?" hidden":"")."' value='".h($J["partitions"])."'>\n","<table id='partition-table'".($pi?"":" class='hidden'").">\n","<thead><tr><th>".lang(209)."<th>".lang(210)."<tbody>\n";foreach($J["partition_names"]as$v=>$X)echo'<tr>','<td><input name="partition_names[]" value="'.h($X).'" autocapitalize="off"'.($v==count($J["partition_names"])-1?on('input','partitionNameChange'):'').'>','<td><input name="partition_values[]" value="'.h(idx($J["partition_values"],$v)).'">';echo"</table>\n</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["indexes"])){$a=$_GET["indexes"];$af=["PRIMARY","UNIQUE","INDEX"];$T=table_status1($a,true);$Ye=driver()->indexAlgorithms($T);if(preg_match('~MyISAM|M?aria'.(min_version(5.6,'10.0.5')?'|InnoDB':'').'~i',$T["Engine"]))$af[]="FULLTEXT";if(preg_match('~MyISAM|M?aria'.(min_version(5.7,'10.2.2')?'|InnoDB':'').'~i',$T["Engine"]))$af[]="SPATIAL";if(min_version('',11.7)&&preg_match('~MyISAM|InnoDB~i',$T["Engine"]))$af[]="VECTOR";$u=indexes($a);$k=fields($a);$Ti=[];if(JUSH=="mongo"){$Ti=$u["_id_"];unset($af[0]);unset($u["_id_"]);}$J=$_POST;if($J)save_settings(["index_options"=>$J["options"]]);if($_POST&&!$i&&!$_POST["add"]&&!$_POST["drop_col"]){$va=[];foreach($J["indexes"]as$t){$A=$t["name"];if(in_array($t["type"],$af)){$d=[];$Xf=[];$rc=[];$Ih=[];$Ze=(support("partial_indexes")?$t["partial"]:"");$Xe=(in_array($t["algorithm"],$Ye)?$t["algorithm"]:"");$O=[];ksort($t["columns"]);foreach($t["columns"]as$v=>$c){if($c!=""){$w=idx($t["lengths"],$v);$pc=idx($t["descs"],$v);$Hh=idx($t["opclasses"],$v);$O[]=($k[$c]?idf_escape($c):$c).($w?"(".(+$w).")":"").($Hh!=""?" ".idf_escape($Hh):"").($pc?" DESC":"");$d[]=$c;$Xf[]=($w?:null);$rc[]=$pc;$Ih[]="$Hh";}}$pd=$u[$A];if($pd){ksort($pd["columns"]);ksort($pd["lengths"]);ksort($pd["descs"]);if($t["type"]==$pd["type"]&&array_values($pd["columns"])===$d&&(!$pd["lengths"]||array_values($pd["lengths"])===$Xf)&&array_values($pd["descs"])===$rc&&(!$pd["opclasses"]||array_values($pd["opclasses"])===$Ih)&&$pd["partial"]==$Ze&&(!$Ye||$pd["algorithm"]==$Xe)&&!$pd["invalid"]){unset($u[$A]);continue;}}if($d)$va[]=[$t["type"],$A,$O,$Xe,$Ze];}}foreach($u
as$A=>$pd)$va[]=[$pd["type"],$A,"DROP"];if(!$va)redirect(ME."table=".url_escape($a));queries_redirect(ME."table=".url_escape($a),lang(211),alter_indexes($a,$va));}page_header(lang(158),$i,["table"=>$a],h($a),false,doc_link(['sql'=>"create-index.html",]));$Fd=array_keys($k);if($_POST["add"]){foreach($J["indexes"]as$v=>$t){if($t["columns"][count($t["columns"])]!="")$J["indexes"][$v]["columns"][]="";}$t=end($J["indexes"]);if($t["type"]||array_filter($t["columns"],'strlen'))$J["indexes"][]=["columns"=>[1=>""]];}if(!$J){foreach($u
as$v=>$t){$u[$v]["name"]=$v;$u[$v]["columns"][]="";}$u[]=["columns"=>[1=>""]];$J["indexes"]=$u;}$Xf=(JUSH=="sql"||JUSH=="mssql");$Ih=driver()->indexOpclasses();$xk=($_POST?$_POST["options"]:get_setting("index_options"));$ah=[];foreach($af
as$V)$ah[$V]=str_replace("{table}",$a,adminer()->namePattern($V));echo'
<form method="post">
<div class="scrollable">
<table class="nowrap odds">
<thead><tr>
<th id="label-type">',lang(212);$Qe=" class='idxopts".($xk?"":" hidden")."'";if($Ye)echo"<th id='label-algorithm'$Qe>".lang(213).doc_link(['sql'=>'create-index.html#create-index-storage-engine-index-types','mariadb'=>'storage-engine-index-types/',]);echo'<th><input type="submit" hidden>',lang(214).($Xf?"<span$Qe> (".lang(215).")</span>":"");if($Xf||support("descidx"))echo
checkbox("options",1,$xk,lang(136),on('click','indexOptionsShow'),"jsonly")."\n";echo'<th id="label-name">',lang(216);if(support("partial_indexes"))echo"<th id='label-condition'$Qe>".lang(217);echo'<td><noscript>',icon("plus","add[0]","+",lang(137)),'</noscript>
<tbody>
';if($Ti){echo"<tr><td>PRIMARY<td>";foreach($Ti["columns"]as$v=>$c)echo
select_input(" disabled",array_combine($Fd,$Fd),$c),"<label><input disabled type='checkbox'>".lang(65)."</label> ";echo"<td><td>\n";}$yf=1;foreach($J["indexes"]as$t){if(!$_POST["drop_col"]||$yf!=key($_POST["drop_col"])){echo"<tr><td>".html_select("indexes[$yf][type]",[-1=>""]+$af,$t["type"],on('change','indexesChangeType',$ah),"label-type");if($Ye)echo"<td$Qe>".html_select("indexes[$yf][algorithm]",array_merge([""],$Ye),$t['algorithm'],"","label-algorithm");echo"<td>";ksort($t["columns"]);$q=1;foreach($t["columns"]as$v=>$c){echo"<span>".select_input(" name='indexes[$yf][columns][$q]' title='".lang(55)."'".on('change','indexesChangeColumn',$ah),($k&&($c==""||$k[$c])?array_combine($Fd,$Fd):[]),$c)," <span$Qe>",($Xf?"<input type='number' name='indexes[$yf][lengths][$q]' class='size' value='".h(idx($t["lengths"],$v))."' title='".lang(135)."'>":"");if($Ih){$Hh=idx($t["opclasses"],$v);echo
html_select("indexes[$yf][opclasses][$q]",[""=>"(".lang(218).")"]+array_combine($Ih,$Ih)+($Hh!=""?[$Hh=>$Hh]:[]),$Hh),'';}echo(support("descidx")?checkbox("indexes[$yf][descs][$q]",1,idx($t["descs"],$v),lang(65)):""),"<br>","</span></span>";$q++;}echo"<td><input name='indexes[$yf][name]' value='".h($t["name"])."' autocapitalize='off' aria-labelledby='label-name'>\n";if(support("partial_indexes"))echo"<td$Qe><input name='indexes[$yf][partial]' value='".h($t["partial"])."' autocapitalize='off' aria-labelledby='label-condition'>\n";echo"<td>".icon("cross","drop_col[$yf]","x",lang(139),on('click','editingRemoveRow','indexes$1[type]')),(idx($u[$t["name"]],"invalid")?" <span class='error'>INVALID</span>":""),"\n";}$yf++;}echo'</table>
</div>
<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if(support("concurrent_indexes"))echo
checkbox("concurrently",1,$_POST["concurrently"],"concurrently").''."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["database"])){$J=$_POST;if($_POST&&!$i&&!$_POST["add"]){$A=trim($J["name"]);if($_POST["drop"]){$_GET["db"]="";queries_redirect(remove_from_uri("db|database"),lang(219),drop_databases([DB]));}elseif($A!==DB){if(DB!=""){$_GET["db"]=$A;queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($A),lang(220),rename_database($A,(string)$J["collation"]));}else{$f=explode("\n",str_replace("\r","",$A));$Zk=true;$Of="";foreach($f
as$g){if(count($f)==1||$g!=""){if(!create_database($g,(string)$J["collation"]))$Zk=false;$Of=$g;}}restart_session();set_session("dbs",null);queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($Of),lang(221),$Zk);}}else{if(!$J["collation"])redirect(substr(ME,0,-1));query_redirect("ALTER DATABASE ".idf_escape($A).(preg_match('~^[a-z0-9_]+$~i',$J["collation"])?" COLLATE $J[collation]":""),substr(ME,0,-1),lang(222));}}$Sk=(DB!=""?"alter":"create");page_header(DB!=""?lang(73):lang(143),$i,[],h(DB),false,doc_link(['sql'=>"$Sk-database.html",'mariadb'=>(DB!=""?"":"$Sk-database"),]));$ub=collations();$A=DB;if($_POST)$A=$J["name"];elseif(DB!="")$J["collation"]=db_collation(DB,$ub);elseif(JUSH=="sql"){foreach(get_vals("SHOW GRANTS")as$ge){if(preg_match('~ ON (`(([^\\\\`]|``|\\\\.)*)%`\.\*)?~',$ge,$_)&&$_[1]){$A=stripcslashes(idf_unescape("`$_[2]`"));break;}}}echo'
<form method="post">
<p>
',($_POST["add"]||strpos($A,"\n")?"<textarea autofocus name='name' rows='10' cols='40'>\n".h($A).'</textarea><br>':'<input name="name" autofocus value="'.h($A).'" data-maxlength="64" autocapitalize="off">')."\n",($ub?"<datalist id='collations'>".optionlist(flat_collations())."</datalist>"."<input list='collations' name='collation' value='".h($J["collation"])."' placeholder='(".lang(130).")'>".doc_link(['sql'=>"charset-charsets.html",'mariadb'=>"supported-character-sets-and-collations/",]):"")."\n",'<input type=\'submit\' value=\'',lang(24),'\'>
';if(DB!="")echo"<input type='submit' name='drop' value='".lang(152)."'".confirm(lang(206,DB)).">\n";elseif(!$_POST["add"]&&$_GET["db"]=="")echo
icon("plus","add[0]","+",lang(137))."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["call"])){$ca=($_GET["name"]?:$_GET["call"]);$Pj=(isset($_GET["callf"])?"FUNCTION":"PROCEDURE");$Kj=routine($_GET["call"],$Pj);$vf=(idx($Kj["returns"],"type")=="trigger");page_header(($vf?lang(166):lang(223)).": ".h($ca),$i,"#routines","",!$Kj,(isset($_GET["callf"])?"":doc_link(['sql'=>"call.html",])));$Te=[];$ci=[];foreach($Kj["fields"]as$q=>$j){if(substr($j["inout"],-3)=="OUT"&&JUSH=='sql')$ci[$q]="@".idf_escape($j["field"])." AS ".idf_escape($j["field"]);if(!$j["inout"]||preg_match('~^(IN|OUTPUT)~',$j["inout"]))$Te[]=$q;}if(!$i&&$_POST){$Ya=[];foreach($Kj["fields"]as$v=>$j){$X="";if(in_array($v,$Te)){$X=process_input($j);if($X===false)$X="''";if(isset($ci[$v]))connection()->query("SET @".idf_escape($j["field"])." = $X");}if(isset($ci[$v]))$Ya[]="@".idf_escape($j["field"]);elseif(in_array($v,$Te))$Ya[]=$X;}$_a=implode(", ",$Ya);$G=(isset($_GET["callf"])||JUSH!="mssql"?(isset($_GET["callf"])?"SELECT ":"CALL ").(idx($Kj["returns"],"type")=="record"?"* FROM ":"").table($ca)."($_a)":"EXEC ".table($ca).($_a!=""?" $_a":""));$P=microtime(true);$H=connection()->multi_query($G);$oa=connection()->affected_rows;echo
adminer()->selectQuery($G,$P,!$H);if(!$H)echo"<p class='error'>".adminer()->error()."\n";else{$Db=connect();if($Db)$Db->select_db(DB);do{$H=connection()->store_result();if(is_object($H))print_select_result($H,$Db);elseif(connection()->error)echo"<p class='error'>".adminer()->error()."\n";else
echo"<p class='message'>".lang(224,$oa)." <span class='time'>".@date("H:i:s")."</span>\n";}while(connection()->next_result());if($ci)print_select_result(connection()->query("SELECT ".implode(", ",$ci)));}}if($vf){$am=driver()->routineTriggers($_GET["call"]);if($am){echo"<table>\n";foreach($am
as$q=>$J){$r="trigger-$q";$y=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($J["ns"]),ME);echo"<tr><th id='$r'>".h($J["trigger"])."<td><a href='".h($y."table=".url_escape($J["table"])."#triggers")."'>".($J["ns"]!=$_GET["ns"]?"<b>".h($J["ns"])."</b>.":"").h($J["table"])."</a>"."<td class='hover'><a href='".h($y."trigger=".url_escape($J["table"])."&name=".url_escape($J["trigger"]))."'"." id='$r-alter' aria-labelledby='$r-alter $r'>".lang(162)."</a>\n";}echo"</table>\n";}}else{echo'<form method="post">
';if($Te){echo"<table class='layout'>\n";foreach($Te
as$v){$j=$Kj["fields"][$v];$A=$j["field"];echo"<tr><th id='label-field-$v'>".adminer()->fieldName($j);$Y=idx($_POST["fields"],$A);$o=idx($_POST["function"],$A,"");if($Y!=""){if($j["type"]=="set")$Y=implode(",",$Y);}$h=$j["default"];if(!$_POST&&$h!=""){$ab='(:::?[\w ]+)?';if(preg_match("~^N?('(?:[^'\\\\]|'')*')$ab\$~",$h,$_))$Y=idf_unescape($_[1]);elseif(preg_match("~^([-+]?[\\d.]+)$ab\$~",$h,$_))$Y=$_[1];elseif(preg_match("~^NULL$ab\$~i",$h))$o="NULL";else{$Y=$h;$o="SQL";}}input($j,$Y,$o,false,false,"label-field-$v");echo"\n";}echo"</table>\n";}echo'<p>
<input type=\'submit\' value=\'',lang(223),'\'>
',input_token(),'</form>
';}echo'
',adminer()->commentValue($Pj,$Kj['comment']);}elseif(isset($_GET["foreign"])){$a=$_GET["foreign"];$A=$_GET["name"];$J=$_POST;if($_POST&&!$i&&!$_POST["add"]&&!$_POST["change"]&&!$_POST["change-js"]){if(!$_POST["drop"]){$J["source"]=array_filter($J["source"],'strlen');ksort($J["source"]);$xl=[];foreach($J["source"]as$v=>$X)$xl[$v]=$J["target"][$v];$J["target"]=$xl;}$Qa=false;if(JUSH=="sqlite")$H=recreate_table($a,$a,[],[],[" $A"=>($J["drop"]?"":" ".format_foreign_key($J))]);else{$Eb=$J["constraint"];$va="ALTER TABLE ".table($a);$Ic="$va DROP ".(JUSH=="sql"?"FOREIGN KEY ":"CONSTRAINT ").idf_escape($A?:'');if($J["drop"])$H=queries($Ic);else{$ja=" ADD".format_foreign_key($J,$Eb);if($A=="")$H=queries($va.$ja);elseif(JUSH=="pgsql"||(JUSH=="sql"&&$Eb!=$A))$H=queries("$Ic,$ja");else{$Qa=support("transaction_ddl")&&driver()->begin();$H=($Qa||idx(foreign_keys($a),$A)?queries($Ic):true)&&queries($va.$ja)&&(!$Qa||driver()->commit());}}}queries_redirect(ME."table=".url_escape($a),($J["drop"]?lang(225):($A!=""?lang(226):lang(227))),$H);if($Qa)driver()->rollback();if(!$J["drop"])$i=lang(228);}$nh=false;if(!$_POST&&$A!=""){$Td=foreign_keys($a);$J=idx($Td,$A,[]);$nh=!$J;}$Zg=str_replace("{table}",$a,adminer()->namePattern("FOREIGN"));$ch="^".str_replace('\{columns\}','.*',preg_quote($Zg))."$";page_header(($A!=""?lang(229):lang(163)),$i,["table"=>$a],h($A!=""?$A:$a),$nh,doc_link(['sql'=>"innodb-foreign-key-constraints.html",'mariadb'=>"foreign-keys/",]));if($_POST){ksort($J["source"]);if($_POST["change"]||$_POST["change-js"])$J["target"]=[];else$J["source"][]="";}elseif($A!=""){$J["source"][]="";$J["constraint"]=$A;}else{$J["table"]=$a;$J["source"]=[""];$J["constraint"]=str_replace("{columns}","",$Zg);}echo'
<form method="post">
';$Ek=array_keys(fields($a));if($J["db"]!="")connection()->select_db($J["db"]);$Yh=null;if($J["ns"]!=""){$Yh=get_schema();set_schema($J["ns"]);}$qj=array_keys(array_filter(table_status('',true),function(array$T){return!$T["dependent"]&&fk_support($T);}));$xl=array_keys(fields(in_array($J["table"],$qj)?$J["table"]:reset($qj)));$b=on('change','foreignChange');echo"<p><label>".lang(230).": ".html_select("table",$qj,$J["table"],$b)."</label>\n";if(JUSH!="sqlite"){$hk=($J["db"]!=""?$J["db"]:DB);$fc=[];foreach(adminer()->databases()as$g){if(!driver()->isSystem($g)||$g==$hk||$g==DB)$fc[]=$g;}echo"<label>".lang(89).": ".html_select("db",$fc,$hk,$b)."</label>";}if($J["db"]!="")connection()->select_db(DB);echo
input_hidden("change-js"),'<noscript><p><input type=\'submit\' name=\'change\' value=\'',lang(231),'\'></noscript>
<table',on('change','foreignName',$ch,$Zg),'>
<thead><tr><th id="label-source">',lang(160),'<th id="label-target">',lang(161),'<tbody>
';$yf=0;foreach($J["source"]as$v=>$X){echo"<tr>","<td>".html_select("source[".(+$v)."]",[-1=>""]+$Ek,$X,($yf==count($J["source"])-1?on('change','foreignAddRow'):""),"label-source"),"<td>".html_select("target[".(+$v)."]",$xl,idx($J["target"],$v),"","label-target");$yf++;}echo'</table>
<p>
<label>',lang(132),': ',html_select("on_delete",[-1=>""]+explode("|",driver()->onActions),$J["on_delete"]),'</label>
<label>',lang(131),': ',html_select("on_update",[-1=>""]+explode("|",driver()->onActions),$J["on_update"]),'</label>
',(support("deferrable")?html_select("deferrable",['NOT DEFERRABLE','DEFERRABLE','DEFERRABLE INITIALLY DEFERRED'],$J["deferrable"]):''),'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
<noscript><p><input type=\'submit\' name=\'add\' value=\'',lang(232),'\'></noscript>
';if($A!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,$A)),'>
';if(JUSH!="sqlite"){print_fieldset("options",lang(136),$J["constraint"]!=$A&&!preg_match("($ch)",$J["constraint"]));echo"<label>".lang(216).": <input name='constraint' value='".h($J["constraint"])."' autocapitalize='off'></label>\n","</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["view"])){$a=$_GET["view"];$J=$_POST;$Zh="VIEW";if(JUSH=="pgsql"&&$a!=""){$Q=table_status1($a);$Zh=strtoupper($Q["Engine"]);}if($_POST&&!$i){$A=trim($J["name"]);$Ba=" AS\n$J[select]";$z=ME."table=".url_escape($A);$Bg=lang(233);$V=($_POST["materialized"]?"MATERIALIZED VIEW":"VIEW");if(!$_POST["drop"]&&$a==$A&&JUSH!="sqlite"&&$V=="VIEW"&&$Zh=="VIEW")query_redirect((JUSH=="mssql"?"ALTER":"CREATE OR REPLACE")." VIEW ".table($A).$Ba,$z,$Bg);else{$Al="adminer_".uniqid();drop_create("DROP $Zh ".table($a),"CREATE $V ".table($A).$Ba,"DROP $V ".table($A),"CREATE $V ".table($Al).$Ba,"DROP $V ".table($Al),($_POST["drop"]?substr(ME,0,-1):$z),lang(234),$Bg,lang(235),$a,$A);}}$nh=false;if(!$_POST&&$a!=""){$J=view($a);$nh=!$J["select"];$J["name"]=$a;$J["materialized"]=($Zh!="VIEW");if(!$i)$i=adminer()->error();}page_header(($a!=""?lang(50):lang(84)),$i,["table"=>$a],h($a),$nh,doc_link(['sql'=>"create-view.html",]));echo'
<form method="post">
<p>',lang(216),': <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off">
',(support("materializedview")?" ".checkbox("materialized",1,$J["materialized"],lang(154)):""),'<p>';textarea("select",$J["select"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,$a)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["event"])){$aa=$_GET["event"];$lf=["YEAR","QUARTER","MONTH","DAY","HOUR","MINUTE","WEEK","SECOND","YEAR_MONTH","DAY_HOUR","DAY_MINUTE","DAY_SECOND","HOUR_MINUTE","HOUR_SECOND","MINUTE_SECOND"];$Uk=["ENABLED"=>"ENABLE","DISABLED"=>"DISABLE","SLAVESIDE_DISABLED"=>"DISABLE ON SLAVE"];$J=$_POST;if($_POST&&!$i){if($_POST["drop"])query_redirect("DROP EVENT ".idf_escape($aa),substr(ME,0,-1),lang(236));elseif(in_array($J["INTERVAL_FIELD"],$lf)&&isset($Uk[$J["STATUS"]])){$Tj="\nON SCHEDULE ".($J["INTERVAL_VALUE"]?"EVERY ".q($J["INTERVAL_VALUE"])." $J[INTERVAL_FIELD]".($J["STARTS"]?" STARTS ".q($J["STARTS"]):"").($J["ENDS"]?" ENDS ".q($J["ENDS"]):""):"AT ".q($J["STARTS"]))." ON COMPLETION".($J["ON_COMPLETION"]?"":" NOT")." PRESERVE";queries_redirect(substr(ME,0,-1),($aa!=""?lang(237):lang(238)),queries(($aa!=""?"ALTER EVENT ".idf_escape($aa).$Tj.($aa!=$J["EVENT_NAME"]?"\nRENAME TO ".idf_escape($J["EVENT_NAME"]):""):"CREATE EVENT ".idf_escape($J["EVENT_NAME"]).$Tj)."\n".$Uk[$J["STATUS"]]." COMMENT ".q($J["EVENT_COMMENT"]).rtrim(" DO\n$J[EVENT_DEFINITION]",";").";"));}}$nh=false;if(!$J&&$aa!=""){$K=get_rows("SELECT * FROM information_schema.EVENTS WHERE EVENT_SCHEMA = ".q(DB)." AND EVENT_NAME = ".q($aa));$nh=!$K;$J=reset($K);}page_header(($aa!=""?lang(239).": ".h($aa):lang(240)),$i,"#events","",$nh,doc_link(['sql'=>"create-event.html"]));echo'
<form method="post">
<table class="layout">
<tr><th>',lang(216),'<td><input name="EVENT_NAME" value="',h($J["EVENT_NAME"]),'" data-maxlength="64" autocapitalize="off">
<tr><th title="datetime">',lang(241),'<td><input name="STARTS" value="',h("$J[EXECUTE_AT]$J[STARTS]"),'">
<tr><th title="datetime">',lang(242),'<td><input name="ENDS" value="',h($J["ENDS"]),'">
<tr><th>',lang(243),'<td><input type="number" name="INTERVAL_VALUE" value="',h($J["INTERVAL_VALUE"]),'" class="size"> ',html_select("INTERVAL_FIELD",$lf,$J["INTERVAL_FIELD"]),'<tr><th>',lang(88),'<td>',html_select("STATUS",$Uk,$J["STATUS"]),'<tr><th>',lang(57),'<td><input name="EVENT_COMMENT" value="',h($J["EVENT_COMMENT"]),'" data-maxlength="64">
<tr><th><td>',checkbox("ON_COMPLETION","PRESERVE",$J["ON_COMPLETION"]=="PRESERVE",lang(244)),'</table>
<p>';textarea("EVENT_DEFINITION",$J["EVENT_DEFINITION"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($aa!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,$aa)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["procedure"])){$ca=($_GET["name"]?:$_GET["procedure"]);$Kj=(isset($_GET["function"])?"FUNCTION":"PROCEDURE");$J=$_POST;$J["fields"]=(array)$J["fields"];if($_POST&&!process_fields($J["fields"])&&!$i){foreach($J["fields"]as$v=>$j){if($j["field"]=="")unset($J["fields"][$v]);}$Ch=routine($_GET["procedure"],$Kj);$Ah=($Ch?routine_id($ca,$Ch):"");$gh=routine_id($J["name"],$J);$Ob=create_routine($Kj,$J);$z=substr(ME,0,-1);$Bg=lang(245);$k=$J["fields"];ksort($k);$k=array_values($k);$yj=false;if(JUSH=="pgsql"&&$Ch){foreach($Ch["fields"]as$q=>$j){if($j["default"]!=""&&$k[$q]["default"]==""){$yj=true;break;}}}if(!$_POST["drop"]&&$Ah==$gh&&!$yj&&connection()->flavor!="mysql")queries_redirect($z,$Bg,queries(substr_replace($Ob,(JUSH=="mssql"?' OR ALTER':' OR REPLACE'),6,0)));else{$Al="adminer_".uniqid();drop_create("DROP $Kj $Ah",$Ob,"DROP $Kj $gh",create_routine($Kj,["name"=>$Al]+$J),"DROP $Kj ".routine_id($Al,$J),$z,lang(246),$Bg,lang(247),$ca,$J["name"]);}}$nh=false;if(!$_POST&&$ca!=""){$J=routine($_GET["procedure"],$Kj);$nh=!$J;$J["name"]=$ca;}$Nj=strtolower($Kj);page_header(($ca!=""?(isset($_GET["function"])?lang(167):lang(248)).": ".h($ca):(isset($_GET["function"])?lang(249):lang(250))),$i,"#routines","",$nh,doc_link(['sql'=>"create-procedure.html",'mariadb'=>"create-$Nj/",]));if(!$_POST&&$ca=="")$J["language"]="sql";$ub=(JUSH=="sql"?flat_collations():[]);$Lj=routine_languages();echo($ub?"<datalist id='collations'>".optionlist($ub)."</datalist>":""),'
<form method="post" id="form">
<p>',lang(216),': <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off">
',($Lj?"<label>".lang(30).": ".html_select("language",array_keys($Lj),$J["language"],on('change','routineLanguage',$Lj))."</label>\n":""),'<input type=\'submit\' value=\'',lang(24),'\'>
<div class="scrollable">
<table id="edit-fields" class="nowrap">
';edit_fields($J["fields"],$ub,$Kj);if(isset($_GET["function"])){echo"<tr><td>".lang(251);edit_type("returns",(array)$J["returns"],$ub,[],(JUSH=="pgsql"?["void","trigger"]:[]));}echo'</table>
',script("editFields();"),'</div>
<p>';textarea("definition",$J["definition"],20,80,($Lj[$J["language"]]?:JUSH));echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($ca!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,$ca)),'>
';$Oj=routine_options($Kj);if($Oj){$Oh=false;foreach($Oj
as$v=>$Jm){$h=($Jm?reset($Jm):"");$J["options"][$v]=idx($J["options"],$v,$h);if($J["options"][$v]!=$h)$Oh=true;}print_fieldset("options",lang(136),$Oh);echo"<table class='layout'>\n";foreach($Oj
as$v=>$Jm){$Ff="label-option-$v";$Jl=str_replace("_"," ",$v);$M=[];foreach($Jm
as$Y)$M[$Y]=(strpos($Y,"$Jl ")===0?substr($Y,strlen($Jl)+1):$Y);echo"<tr><th id='$Ff'>$Jl<td>".($M?html_select("options[$v]",$M,$J["options"][$v],"",$Ff):"<input name='options[$v]' value='".h($J["options"][$v])."' aria-labelledby='$Ff' autocapitalize='off'>")."\n";}echo"</table>\n</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["check"])){$a=$_GET["check"];$A="$_GET[name]";$J=$_POST;if($J&&!$i){$z=ME."table=".url_escape($a);$Eg=lang(252);$Cg=lang(253);$Dg=lang(254);if(JUSH=="sqlite"&&!(min_version(3.53)&&($A==""||idx(driver()->checkConstraints($a),$A)!=$A))){$ja=($J["drop"]?"":($J["name"]!=""?"CONSTRAINT ".idf_escape($J["name"])." ":"")."CHECK ($J[clause])");queries_redirect($z,($J["drop"]?$Eg:($A!=""?$Cg:$Dg)),recreate_table($a,$a,[],[],[],"",[],"$A",$ja));}else{$va="ALTER TABLE ".table($a);$hb=" CHECK ($J[clause])";$Al="adminer_".uniqid();drop_create("$va DROP CONSTRAINT ".idf_escape($A),"$va ADD".($J["name"]!=""?" CONSTRAINT ".idf_escape($J["name"]):"").$hb,"$va DROP CONSTRAINT ".idf_escape($J["name"]),"$va ADD CONSTRAINT ".idf_escape($Al).$hb,"$va DROP CONSTRAINT ".idf_escape($Al),$z,$Eg,$Cg,$Dg,$A,$J["name"]);}}$nh=false;if(!$J){$kb=driver()->checkConstraints($a);$nh=($A!=""&&!$kb[$A]);$J=["name"=>($A==""?object_name("CHECK",$a,[]):($kb[$A]!=$A?$A:"")),"clause"=>$kb[$A]];}page_header(($A!=""?lang(255):lang(165)),$i,["table"=>$a],h($A!=""?$A:$a),$nh,doc_link(['sql'=>"create-table-check-constraints.html",'mariadb'=>"constraint/",]));echo'
<form method="post">
<p><label>',lang(216),': <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off"></label>
<p>';textarea("clause",$J["clause"]);echo'<p><input type=\'submit\' value=\'',lang(24),'\'>
';if($A!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,$A)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["trigger"])){$a=$_GET["trigger"];$A="$_GET[name]";$Zl=trigger_options();$J=trigger($A,$a);$nh=($A!=""&&!$J);$Zg=str_replace("{table}",$a,adminer()->namePattern("TRIGGER"));$J+=["Trigger"=>strtr($Zg,["{timing}"=>"b","{event}"=>"i","{columns}"=>"","{type}"=>"row"])];if($_POST){if(!$i&&in_array($_POST["Timing"],$Zl["Timing"])&&in_array($_POST["Event"],$Zl["Event"])&&in_array($_POST["Type"],$Zl["Type"])){$Eh=" ON ".table($a);$Ic="DROP TRIGGER ".idf_escape($A).(JUSH=="pgsql"?$Eh:"");$z=ME."table=".url_escape($a);if($_POST["drop"])query_redirect($Ic,$z,lang(256));else{if($A!="")queries($Ic);queries_redirect($z,($A!=""?lang(257):lang(258)),queries(create_trigger($Eh,$_POST)));if($A!="")queries(create_trigger($Eh,$J+["Type"=>reset($Zl["Type"])]));}}$J=$_POST;}page_header(($A!=""?lang(259):lang(168)),$i,["table"=>$a],h($A!=""?$A:$a),$nh,doc_link(['sql'=>"create-trigger.html",]));$ch=strtr(preg_quote($Zg),['\{timing\}'=>'[abi]','\{event\}'=>'[iud]*','\{columns\}'=>'.*','\{type\}'=>'(row|statement)']);$Yl=on('change','triggerChange',"^$ch$",$Zg);$uh=on('input','triggerChange',"^$ch$",$Zg);echo'
<form method="post" id="form">
<table class="layout">
<tr><th>',lang(260),'<td>',html_select("Timing",$Zl["Timing"],$J["Timing"],$Yl),'<tr><th>',lang(261),'<td>',html_select("Event",$Zl["Event"],$J["Event"],$Yl),(in_array("UPDATE OF",$Zl["Event"])?" <input name='Of' value='".h($J["Of"])."' class='hidden'$uh>":""),'<tr><th>',lang(56),'<td>',html_select("Type",$Zl["Type"],$J["Type"],$Yl),'<tr><th>',lang(216),'<td><input name="Trigger" value="',h($J["Trigger"]),'" data-maxlength="64" autocapitalize="off">
</table>
',script("fire(qs('#form')['Timing'], 'change');"),'<p>';textarea("Statement",$J["Statement"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($A!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,$A)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["user"])){function
grant($ge,array$Xi,$d,$Eh){if(!$Xi)return
true;if($Xi==["ALL PRIVILEGES","GRANT OPTION"])return($ge=="GRANT"?queries("$ge ALL PRIVILEGES$Eh WITH GRANT OPTION"):queries("$ge ALL PRIVILEGES$Eh")&&queries("$ge GRANT OPTION$Eh"));return
queries("$ge ".preg_replace('~(GRANT OPTION)\([^)]*\)~','\1',implode("$d, ",$Xi).$d).$Eh);}function
queries_password($Ud,$Bm,$ui){remember_query(sprintf($Ud,$Bm,"<password>"));return
connection()->query(sprintf($Ud,$Bm,q($ui)));}$ea=$_GET["user"];$Xi=[""=>["All privileges"=>""]];foreach(get_rows("SHOW PRIVILEGES")as$J){foreach(explode(",",($J["Privilege"]=="Grant option"?"":$J["Context"]))as$Ib)$Xi[$Ib=="File access on server"?"Server Admin":$Ib][$J["Privilege"]]=$J["Comment"];}unset($Xi["Server Admin"]["Usage"]);foreach($Xi["Tables"]as$v=>$X)unset($Xi["Databases"][$v]);$fh=[];if($_POST){foreach($_POST["objects"]as$v=>$X)$fh[$X]=(array)$fh[$X]+idx($_POST["grants"],$v,[]);}$he=[];$H=(isset($_GET["host"])?connection()->query("SHOW GRANTS FOR ".q($ea)."@".q($_GET["host"])):null);$nh=(isset($_GET["host"])&&!$H);if($H){while($J=$H->fetch_row()){if(preg_match('~GRANT (.*) ON (.*) TO ~',$J[0],$_)&&preg_match_all('~ *([^(,]*[^ ,(])( *\([^)]+\))?~',$_[1],$kg,PREG_SET_ORDER)){foreach($kg
as$X){if($X[1]!="USAGE")$he["$_[2]$X[2]"][$X[1]]=true;if(preg_match('~ WITH GRANT OPTION~',$J[0]))$he["$_[2]$X[2]"]["GRANT OPTION"]=true;}}}}if($_POST&&!$i){$Dh=(isset($_GET["host"])?q($ea)."@".q($_GET["host"]):"''");if($_POST["drop"])query_redirect("DROP USER $Dh",ME."privileges=",lang(262));else{$jh=q($_POST["user"])."@".q($_POST["host"]);$ui=$_POST["pass"];$Qb=false;$H=true;if($Dh!=$jh){$Qb=queries_password("CREATE USER %s IDENTIFIED BY ".($_POST["hashed"]?"PASSWORD %s":"%s"),$jh,$ui);$H=$Qb;}elseif($ui!="")$H=queries_password("SET PASSWORD FOR %s = ".(min_version(8,99)||$_POST["hashed"]?"%s":"PASSWORD(%s)"),$jh,$ui);if($H){$Gj=[];foreach($fh
as$sh=>$ge){if(isset($_GET["grant"]))$ge=array_filter($ge);$ge=array_keys($ge);if(isset($_GET["grant"]))$Gj=array_diff(array_keys(array_filter($fh[$sh],'strlen')),$ge);elseif($Dh==$jh){$_h=array_keys((array)$he[$sh]);$Gj=array_diff($_h,$ge);$ge=array_diff($ge,$_h);unset($he[$sh]);}if(preg_match('~^(.+)\s*(\(.*\))?$~U',$sh,$_)&&(!grant("REVOKE",$Gj,$_[2]," ON $_[1] FROM $jh")||!grant("GRANT",$ge,$_[2]," ON $_[1] TO $jh"))){$H=false;break;}}}if($H&&isset($_GET["host"])){if($Dh!=$jh)queries("DROP USER $Dh");elseif(!isset($_GET["grant"])){foreach($he
as$sh=>$Gj){if(preg_match('~^(.+)(\(.*\))?$~U',$sh,$_))grant("REVOKE",array_keys($Gj),$_[2]," ON $_[1] FROM $jh");}}}if($H&&!Queries::$queries)redirect(ME."privileges=");queries_redirect(ME."privileges=",(isset($_GET["host"])?lang(263):lang(264)),$H);if($Qb)connection()->query("DROP USER $jh");}}page_header((isset($_GET["host"])?lang(41).": ".h("$ea@$_GET[host]"):lang(176)),$i,["privileges"=>['',lang(77)]],"",$nh,doc_link(['sql'=>"grant.html",'mariadb'=>"grant"]));$J=$_POST;if($J)$he=$fh;else{$J=$_GET+["host"=>get_val("SELECT SUBSTRING_INDEX(CURRENT_USER, '@', -1)")];$he[(DB==""||$he?"":idf_escape(addcslashes(DB,"%_\\"))).".*"]=[];}echo'<form method="post">
<table class="layout">
<tr><th>',lang(39),'<td><input name="host" data-maxlength="60" value="',h($J["host"]),'" autocapitalize="off">
<tr><th>',lang(41),'<td><input name="user" data-maxlength="80" value="',h($J["user"]),'" autocapitalize="off">
<tr><th>',lang(42),'<td><input name="pass" id="pass" value="',h($J["pass"]),'" autocomplete="new-password">
',($J["hashed"]?"":script("typePassword(qs('#pass'));")),(min_version(8,99)?"":checkbox("hashed",1,$J["hashed"],lang(265),on('click','hashedClick'))),'</table>

',"<table class='odds'>\n","<thead><tr><th colspan='2'>".lang(77);$q=0;foreach($he
as$sh=>$ge){echo'<th>'.($sh!="*.*"?"<input name='objects[$q]' value='".h($sh)."' size='10' autocapitalize='off'>":input_hidden("objects[$q]","*.*")."*.*");$q++;}echo"<tbody>\n";foreach([""=>"","Server Admin"=>lang(39),"Databases"=>lang(17),"Tables"=>lang(156),"Procedures"=>lang(266),]as$Ib=>$pc){foreach((array)$Xi[$Ib]as$Wi=>$yb){echo"<tr><td".($pc?">$pc<td":" colspan='2'").' lang="en" title="'.h($yb).'">'.h($Wi);$q=0;foreach($he
as$sh=>$ge){$A="'grants[$q][".h(strtoupper($Wi))."]'";$Y=$ge[strtoupper($Wi)];if($Ib=="Server Admin"&&$sh!=(isset($he["*.*"])?"*.*":".*"))echo"<td>";elseif(isset($_GET["grant"]))echo"<td><select name=$A><option><option value='1'".($Y?" selected":"").">".lang(267)."<option value='0'".($Y=="0"?" selected":"").">".lang(268)."</select>";else
echo"<td align='center'><label class='block'>","<input type='checkbox' name=$A value='1'".($Y?" checked":"").($Wi=="All privileges"?" id='grants-$q-all'":($Wi=="Grant option"?"":on('click','grantsClick',"grants-$q-all"))).">","</label>";$q++;}}}echo"</table>\n",'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if(isset($_GET["host"]))echo'<input type=\'submit\' name=\'drop\' value=\'',lang(152),'\'',confirm(lang(206,"$ea@$_GET[host]")),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["processlist"])){if(support("kill")){if($_POST&&!$i){$Ef=0;foreach((array)$_POST["kill"]as$X){if(adminer()->killProcess($X))$Ef++;}queries_redirect(ME."processlist=",lang(269,$Ef),$Ef||!$_POST["kill"]);}}page_header(lang(86),$i);echo'
<form method="post">
<div class="scrollable">
<table class="nowrap checkable odds"',on('click','tableClick').on('dblclick','tableClick'),'>
';$q=-1;foreach(adminer()->processList()as$q=>$J){if(!$q){echo"<thead><tr lang='en'>".(support("kill")?"<td class='hover'>":"");foreach($J
as$v=>$X)echo"<th>$v".doc_link(['sql'=>"show-processlist.html#processlist_".strtolower($v),]);echo"<tbody>\n";}$Me=(JUSH=="sql"?"Id":"pid");echo"<tr>".(support("kill")?"<td class='hover'>".checkbox("kill[]",$J[$Me],0,"","","","process-$q"):"");foreach($J
as$v=>$X)echo"<td".($v==$Me?" id='process-$q'":"").">".($X!=""&&((JUSH=="sql"&&$v=="Info"&&preg_match("~Query|Killed~",$J["Command"]))||(JUSH=="pgsql"&&$v=="query")||(JUSH=="oracle"&&$v=="sql_text"))?"<code class='sql jush-".JUSH."' data-full='".h($X)."'>".shorten_utf8($X,100,"</code>").' <a href="'.h(($J["db"]!=""?preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($J["db"])."&":ME)."sql=".url_escape($X)).'">'.lang(270).'</a>'.' '.copy_icon():h($X));echo"\n";}echo'</table>
</div>
<p>
',script("copyCode(qsl('table'));");if(support("kill"))echo
format_number($q+1)."/".lang(271,max_connections()),"<p><input type='submit' value='".lang(272)."'>\n";echo
input_token(),'</form>
',script("tableCheck();");}elseif($_GET["select"]!=""){$a=$_GET["select"];$T=table_status1($a);$u=indexes($a);$k=fields($a);$Td=column_foreign_keys($a);$zh=$T["Oid"];$Ij=[];$d=[];$Zj=[];$Qh=[];$El=null;foreach($k
as$v=>$j){$A=adminer()->fieldName($j);$bh=html_entity_decode(strip_tags($A),ENT_QUOTES);if(isset($j["privileges"]["select"])&&$A!=""){$d[$v]=$bh;if(is_shortable($j))$El=adminer()->selectLengthProcess();}if(isset($j["privileges"]["where"])&&$A!="")$Zj[$v]=$bh;if(isset($j["privileges"]["order"])&&$A!="")$Qh[$v]=$bh;$Ij+=$j["privileges"];}list($M,$p)=adminer()->selectColumnsProcess($d,$u);$M=array_unique($M);$p=array_unique($p);$sf=count($p)<count($M);$Z=adminer()->selectSearchProcess($k,$u,$T);$C=adminer()->selectOrderProcess($k,$u);if($sf){$C=array_values(array_filter($C,function($X)use($M){return
in_array(preg_replace('~ DESC( NULLS LAST)?$~','',$X),$M);}));}$x=adminer()->selectLimitProcess();if($_GET["val"]&&is_ajax()){header("Content-Type: text/plain; charset=utf-8");foreach($_GET["val"]as$lm=>$J){$rb=bracket_escape(key($J),true);$Ba=convert_field($k[$rb]);$M=[$Ba?:idf_escape($rb)];$Z[]=where_check(bracket_escape($lm,true),$k);$I=driver()->select($a,$M,$Z,$M);if($I)echo
first($I->fetch_row());}exit;}$Ti=$nm=[];foreach($u
as$t){if($t["type"]=="PRIMARY"){$Ti=array_flip($t["columns"]);$nm=($M?$Ti:[]);foreach($nm
as$v=>$X){if(in_array(idf_escape($v),$M))unset($nm[$v]);}break;}}if($zh&&!$Ti){$Ti=$nm=[$zh=>0];$u[]=["type"=>"PRIMARY","columns"=>[$zh]];}if($_POST&&!$i){$Um=$Z;if(!$_POST["all"]&&is_array($_POST["check"])){$kb=[];foreach($_POST["check"]as$hb)$kb[]=where_check($hb,$k);$Um[]="((".implode(") OR (",$kb)."))";}$Wm=$Um;$Um=($Um?"\nWHERE ".implode(" AND ",$Um):"");if($_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers($a);adminer()->dumpTable($a,"");$fk=($M?:["*"]);$Kb=convert_fields($d,$k,$M);if($Kb)$fk[]=substr($Kb,2);$G="";if(is_array($_POST["check"])&&!$Ti){$Yd=implode(", ",$fk)."\nFROM ".table($a);$ke=($p&&$sf?"\nGROUP BY ".implode(", ",$p):"").($C?"\nORDER BY ".implode(", ",$C):"");$im=[];foreach($_POST["check"]as$X)$im[]="(SELECT".limit($Yd,"\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$k).$ke,1).")";$G=implode(" UNION ALL ",$im);}adminer()->dumpData($a,"table",$G,$fk,$Wm,($sf?$p:[]),$C);adminer()->dumpFooter();exit;}if(!adminer()->selectEmailProcess($Z,$Td)){if($_POST["save"]||$_POST["delete"]){$H=true;$oa=0;$Qa=false;$O=[];if(!$_POST["delete"]){foreach($k
as$A=>$X){$s=bracket_escape($A);if(isset($_POST["fields"][$s])||$_FILES["fields-$s"]){$X=process_input($k[$A]);if($X!==null&&($_POST["clone"]||$X!==false))$O[idf_escape($A)]=($X!==false?$X:idf_escape($A));}}}if($_POST["delete"]||$O){$G=($_POST["clone"]?"INTO ".table($a)." (".implode(", ",array_keys($O)).")\nSELECT ".implode(", ",$O)."\nFROM ".table($a):"");if($_POST["all"]||($Ti&&is_array($_POST["check"]))||$sf){$H=($_POST["delete"]?driver()->delete($a,$Um):($_POST["clone"]?queries("INSERT $G$Um".driver()->insertReturning($a)):driver()->update($a,$O,$Um)));$oa=connection()->affected_rows;if(is_object($H))$oa+=$H->num_rows;}else{$Qa=count((array)$_POST["check"])>1&&driver()->begin();foreach((array)$_POST["check"]as$X){$Tm="\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$k);$H=($_POST["delete"]?driver()->delete($a,$Tm,1):($_POST["clone"]?queries("INSERT".limit1($a,$G,$Tm)):driver()->update($a,$O,$Tm,1)));if(!$H)break;$oa+=connection()->affected_rows;}if($Qa&&$H&&!driver()->commit())$H=false;}}$Bg=lang(178,$oa);if($_POST["clone"]&&$H&&$oa==1){$Qf=last_id($H);if($Qf)$Bg=lang(199," $Qf");}queries_redirect(remove_from_uri($_POST["all"]&&$_POST["delete"]?"page|next":""),$Bg,$H);if($Qa)driver()->rollback();if(!$_POST["delete"]){$Ki=(array)$_POST["fields"];edit_form($a,array_intersect_key($k,$Ki),$Ki,!$_POST["clone"],$i);page_footer();exit;}}elseif(!$_POST["import"]){$H=true;$oa=0;$Qa=count((array)$_POST["val"])>1&&driver()->begin();foreach((array)$_POST["val"]as$lm=>$J){$O=[];foreach($J
as$v=>$X){$v=bracket_escape($v,true);$O[idf_escape($v)]=(preg_match('~char|text|string~',$k[$v]["type"])||$X!=""?adminer()->processInput($k[$v],$X):"NULL");}$H=driver()->update($a,$O," WHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check(bracket_escape($lm,true),$k),($sf||$Ti?0:1)," ");if(!$H)break;$oa+=connection()->affected_rows;}if($Qa)$H=$H&&driver()->commit();queries_redirect(remove_from_uri(),lang(178,$oa),$H);if($Qa)driver()->rollback();}else{save_settings(["format"=>$_POST["separator"]],"adminer_import");$Gd=get_file("csv_file",true);if(!is_string($Gd))$i=upload_error($Gd);elseif(!preg_match('~~u',$Gd))$i=lang(273);else{$vb=array_keys($k);$kk=($_POST["separator"]=="csv"?",":($_POST["separator"]=="tsv"?"\t":";"));$Ub=parse_csv($Gd,$kk);$oa=count($Ub);driver()->begin();$K=[];foreach($Ub
as$v=>$Jm){if(!$v&&(driver()->primary!=""||!array_diff($Jm,$vb))){$vb=$Jm;$oa--;}else{$O=[];foreach($Jm
as$q=>$rb){$j=idx($k,$vb[$q],["null"=>true]);$O[idf_escape($vb[$q])]=($rb==""&&$j["null"]?"NULL":q(csv_value($rb)));}$K[]=$O;}}$H=(!$K||driver()->insertUpdate($a,$K,$Ti));if($H)driver()->commit();queries_redirect(remove_from_uri("page|next"),lang(274,$oa),$H);driver()->rollback();}}}}$ml=adminer()->tableName($T);if(is_ajax()){page_headers();ob_start();}else
page_header(lang(60).": $ml",$i,[],"",(!$k&&support("table")),($k?doc_link([JUSH=>driver()->tableHelp($a,is_view($T))]):""));$O=null;if(isset($Ij["insert"])||!support("table")){$O="";foreach((array)$_GET["where"]as$X){$Y=$X["val"];if(is_array($Y))$Y=(count($Y)==1&&preg_match('~^val-(.*)~s',reset($Y),$_)?$_[1]:"");if($X["col"]!=""&&$Y!=""&&($X["op"]=="="||(!$X["op"]&&(is_array($X["val"])||!preg_match('~[_%]~',$Y)))))$O
.="&set[".url_escape(bracket_escape($X["col"]))."]=".url_escape($Y);}}adminer()->selectLinks($T,$O);if(!$d&&support("table"))echo"<p class='error'>".lang(275)."\n";else{echo"<form id='form'>\n","<div hidden>";hidden_fields_get();echo(DB!=""?input_hidden("db",DB).(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""):""),input_hidden("select",$a),"</div>\n";adminer()->selectColumnsPrint($M,$d);adminer()->selectSearchPrint($Z,$Zj,$u,$T);adminer()->selectOrderPrint($C,$Qh,$u);adminer()->selectLimitPrint($x);if($El!==null)adminer()->selectLengthPrint($El);adminer()->selectActionPrint($u);$Ik=[];foreach((array)$_GET["where"]as$X){if($X["op"]=="SQL")$Ik[]=$X["val"];}$Nk=($Ik&&$_SERVER["HTTP_SEC_FETCH_SITE"]!="same-origin"?hash_hmac('sha256',json_encode([$a,$Ik]),$_SESSION["token"]):"");echo($Nk?input_hidden("sql_sig",$Nk):""),"</form>\n";if($Nk&&$_GET["sql_sig"]!==$Nk){echo"<p class='error'>".lang(125).' '.lang(126)."\n";page_footer();exit;}$D=$_GET["page"];$Wd=null;if($D=="last"){$Wd=get_val(count_rows($a,$Z,$sf,$p));$D=floor(max(0,intval($Wd)-1)/$x);}$ek=$M;$je=$p;if(!$ek){$ek[]="*";$Kb=convert_fields($d,$k,$M);if($Kb)$ek[]=substr($Kb,2);}foreach($M
as$v=>$X){$j=$k[idf_unescape($X)];if($j&&($Ba=convert_field($j)))$ek[$v]="$Ba AS $X";}if(JUSH=="pgsql"||JUSH=="mssql"){foreach((array)$_GET["columns"]as$v=>$X){if(isset($ek[$v])&&$X["fun"])$ek[$v].=" AS ".idf_escape(apply_sql_function($X["fun"],($X["col"]!=""?$X["col"]:"*")));}}if(!$sf&&$nm){foreach($nm
as$v=>$X){$ek[]=idf_escape($v);if($je)$je[]=idf_escape($v);}}$H=driver()->select($a,$ek,$Z,$je,$C,$x,$D,true);if(!is_object($H))echo"<p class='error'>".(adminer()->error()?:lang(33))."\n";else{$Vc=[];$K=[];while($J=$H->fetch_assoc()){if($D&&JUSH=="oracle")unset($J["RNUM"]);$K[]=$J;}$ve=($x&&(support("cursor")?$_GET["next"]!="":count($K)>=$x));if(is_ajax()&&$ve)header("X-Next-Page: ".pagination_href($D+1));if($_GET["modify"]&&$K){$tg=max_input_vars(count($K[0])+1,20);echo($tg&&count($K)>$tg?"<p class='error'>".max_input_vars_error()."\n":"");}echo"<form method='post' enctype='multipart/form-data'".on_upload_progress($tm).">\n";if($_GET["page"]!="last"&&$x&&$p&&$sf&&JUSH=="sql")$Wd=get_val(" SELECT FOUND_ROWS()");if(!$K)echo"<p class='message'>".lang(22)."\n";else{$Ma=adminer()->backwardKeys($a,$ml);$Ej=[];reset($M);foreach($K[0]as$v=>$X){if(!isset($nm[$v])){$X=idx($_GET["columns"],key($M))?:[];$Ej[$v]=["fun"=>$X["fun"],"col"=>($M?$X["col"]:$v)];next($M);}}echo"<div class='scrollable'>","<table id='table' class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown').">\n","<thead><tr>".(!$p&&$M?"":"<td class='hover check sticky'><input type='checkbox' id='all-page' class='jsonly' title='".lang(276)."'".on('click','formCheck','^check').">");$dh=[];$nj=1;foreach($Ej
as$v=>$X){$j=$k[$X["col"]];$A=($j?adminer()->fieldName($j,$nj):($X["fun"]?($X["col"]!=""?h($X["col"]):"*"):h($v)));if($A!=""){$nj++;$dh[$v]=$A;$c=idf_escape($v);$Je=remove_from_uri('(order|desc)[^=]*|page|next').'&order[0]='.url_escape($v);$pc="&desc[0]=1";$Bk=preg_replace('~ DESC( NULLS LAST)?$~','',$C[0]);$Dk=($Bk==$c||$Bk==$v);echo"<th id='th[".h(bracket_escape($v))."]'".($Dk?" aria-sort='".($Bk==$C[0]?"ascending":"descending")."'":"").">";$ce=apply_sql_function(h($X["fun"]),$A);$Ck=isset($j["privileges"]["order"])||$X["fun"];echo($Ck?"<a href='".h($Je.($Dk&&$Bk==$C[0]?$pc:''))."'>$ce</a>":$ce),doc_link([JUSH=>idx($j,"doc")]);$Ag=($Ck?"<a href='".h($Je.$pc)."' title='".lang(65)."' class='text'> ↓</a>":'');if(!$X["fun"]&&isset($j["privileges"]["where"]))$Ag
.="<a href='#fieldset-search' title='".lang(18)."' class='text jsonly'".on('click','selectSearch',$v)."> =</a>";echo($Ag?"<span class='column'>$Ag</span>":"");}}$Xf=[];if($_GET["modify"]){foreach($K
as$J){foreach($J
as$v=>$X)$Xf[$v]=max($Xf[$v],min(40,utf8_length((string)$X)));}}$Ee=[];$De=[];foreach((array)$_GET["where"]as$X){$X+=["col"=>"","op"=>"","val"=>""];$rb=$X["col"];$Yj=$X["val"];if(!is_array($Yj)&&($Yj!=""||preg_match('~NULL$~',$X["op"]))&&(!$X["op"]||in_array($X["op"],adminer()->operators($T)))){$Zf=strtr(preg_quote($Yj),["%"=>".*?","_"=>"."]);$_i=["LIKE %%"=>$Zf,"ILIKE %%"=>$Zf,"REGEXP"=>$Yj]+(JUSH=="pgsql"?["~"=>$Yj,"~*"=>$Yj]:[])+($rb!=""?[]:["="=>'^'.preg_quote($Yj).'\z',"IN"=>'^(?:'.implode("|",array_map('preg_quote',array_map('trim',explode(",",$Yj)))).')\z',"LIKE"=>"^$Zf\\z","ILIKE"=>"^$Zf\\z","FIND_IN_SET"=>'(?<=^|,)'.preg_quote($Yj).'(?=,|\z)',]);foreach(($rb!=""?[$rb=>$k[$rb]]:$k)as$A=>$j){if($rb!=""||is_searchable($j,$X)){$Gh=$X["op"]?:(!preg_match('~'.text_type().'~',$j["type"])?"IN":(preg_match('~%~',$Yj)?"LIKE":"LIKE %%"));if(isset($_i[$Gh])){$nb=preg_match('~^ILIKE|\*$~',$Gh)||($Gh!="~"&&preg_match('~^(sql|mssql|sqlite)$~',JUSH));$Ee[$A][]="(?".($nb?"i":"").":$_i[$Gh])";}elseif($Gh=="IS NULL"&&$rb=="")$De[$A]=true;}}}}echo($Ma?"<th>".lang(277):"")."<tbody>\n";$Dl=h(remove_from_uri("text_length")."&text_length=");if(is_ajax())ob_end_clean();foreach(adminer()->rowDescriptions($K,$Td)as$Wg=>$J){$km=unique_array($K[$Wg],$u);$te=($km||$sf);if(!$km){$km=[];foreach($K[$Wg]as$v=>$X){if(!in_array(idx(idx($Ej,$v,[]),"fun"),driver()->grouping))$km[$v]=$X;}}$lm="";$q=0;foreach($km
as$v=>$X){$Dj=idx($Ej,$v,[]);if($M&&$Dj&&!isset($k[$Dj["col"]]))continue;$ce=idx($Dj,"fun","");$rb=($ce?$Dj["col"]:$v);$j=(array)$k[$rb];$rf=is_blob($j);if(!$ce&&strlen($X)>64&&driver()->md5(idf_escape($rb),$j)){$ce="md5";$X=md5($rf?(string)driver()->value($X,$j):$X);}if($ce){$lm
.="&fun[$q]=".url_escape($ce)."&col[$q]=".url_escape($rb).($X!==null?"&val[$q]=".url_escape($X===false?"f":$X):"");$q++;}else$lm
.="&".($X!==null?"where[".url_escape(bracket_escape($rb))."]=".url_escape($X===false?"f":$X):"null[]=".url_escape($rb));}$s=bracket_escape($lm);$Gf=function($v)use($s){$r="val[$s][".bracket_escape($v)."]";return(preg_match('~\s~',$r)?"":h($r));};$Hf=array_filter(array_map($Gf,($te?array_keys(array_intersect_key($km,$dh)):[])));if(!$Hf&&$dh)$Hf=array_filter([$Gf(key($dh))]);$Hf=implode(" ",$Hf);echo"<tr>".(!$p&&$M?"":"<td class='hover check sticky'>".($sf||information_schema(DB)?"":"<a href='".h(ME."edit=".url_escape($a).$lm)."' class='edit'".($Hf?" id='edit-$Wg' aria-labelledby='edit-$Wg $Hf'":"").">".lang(278)."</a> ").checkbox("check[]",substr($lm,1),in_array(substr($lm,1),(array)$_POST["check"]),"","","",$Hf));foreach($J
as$v=>$X){if(isset($dh[$v])){$ce=$Ej[$v]["fun"];$rb=$Ej[$v]["col"];$j=(array)$k[$v];if($X!=""&&(!isset($Vc[$v])||$Vc[$v]!=""))$Vc[$v]=(is_mail($X)?$dh[$v]:"");$y="";if(is_blob($j)&&$X!="")$y=ME.'download='.url_escape($a).'&field='.url_escape($v).$lm;if(!$y&&$X!==null){foreach((array)$Td[$v]as$m){if(count($Td[$v])==1||end($m["source"])==$v){$y="";foreach($m["source"]as$q=>$Ek)$y
.=where_link($q,$m["target"][$q],$K[$Wg][$Ek]);$y=($m["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($m["db"]),ME):ME).'select='.url_escape($m["table"]).$y;if($m["ns"]!="")$y=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($m["ns"]),$y);if(count($m["source"])==1)break;}}}if($ce=="count"&&$rb==""){$y=ME."select=".url_escape($a);$q=0;foreach((array)$_GET["where"]as$W){if(!array_key_exists($W["col"],$km))$y
.=where_link($q++,$W["col"],$W["val"],$W["op"]);}foreach($km
as$Bf=>$W){if(idx(idx($Ej,$Bf,[]),"fun")){$y="";break;}$y
.=where_link($q++,$Bf,$W);}}$Ke=select_value($X,$y,$j,$El,($ce?[]:idx($Ee,$v,[])));if($X===null&&!$ce&&isset($De[$v]))$Ke="<mark>$Ke</mark>";$s=bracket_escape($lm);$r=h("val[$s][".bracket_escape($v)."]");$Mi=idx(idx($_POST["val"],$s),bracket_escape($v));$qm=idx($j["privileges"],"update")&&!is_identity_always($j);$Qc=$K[$Wg][$v];$Rc=!is_array($J[$v])&&!is_blob($j)&&is_utf8($Qc)&&!$ce&&!$j["generated"]&&$qm;$V=($ce=="min"||$ce=="max"?$k[$rb]["type"]:$j["type"]);$Cl=preg_match('~text|json|lob~',$V);$tf=preg_match(number_type(),$V)||preg_match('~^(avg|ceil|char_length|count|count distinct|floor|len|length|round|sum|time_to_sec)$~',$ce);echo"<td id='$r'".($tf&&($X===null||is_numeric(strip_tags($Ke))||$V=="money")?" class='number'":"");if(($_GET["modify"]&&$Rc&&$Qc!==null)||$Mi!==null){$pe=h($Mi!==null?$Mi:$Qc);echo">".($Cl?"<textarea name='$r' cols='30' rows='".(substr_count($Qc,"\n")+1)."'>\n$pe</textarea>":"<input name='$r' value='$pe' size='$Xf[$v]'>");}else{$hg=(strpos($Ke,"<i>…</i>")!==false);if($hg&&!$ce&&$j&&$X===$Qc)$Ke=preg_replace('~<i>…</i>((</\w+>)*)$~',"\\1<a href='".addcslashes($Dl,'\\$')."'".on('click','selectLoadText').">…</a>",$Ke);$Pc=adminer()->editVal($Qc,$j);echo($qm?" data-text='".($hg?2:($Cl?1:0))."'".($Rc?"":" data-warning='".lang(279)."'").($Rc&&!$hg&&html_entity_decode(strip_tags($Ke),ENT_QUOTES,"UTF-8")!==$Pc?" data-value='".h($Pc)."'":""):"").">$Ke";}}}if($Ma)echo"<td>";adminer()->backwardKeysPrint($Ma,$K[$Wg]);echo"</tr>\n";}if(is_ajax())exit;echo"</table>\n","</div>\n";}if(!is_ajax()){$na=get_settings("adminer_import");if($K||$D||$ve){$nd=true;if($_GET["page"]!="last"){if(!$x||(count($K)<$x&&($K||!$D)))$Wd=($D?$D*$x:0)+count($K);elseif(JUSH!="sql"||!$sf){$Wd=($sf?null:found_rows($T,$Z));$nd=!driver()->hasEstimatedRows();if($Wd===null||(!$nd&&$Wd<max(1e4,2*($D+1)*$x))){$Wd=first(slow_query(count_rows($a,$Z,$sf,$p)));$nd=true;}}}if(!support("cursor"))$ve=(($Wd===false?count($K)+1:$Wd-$D*$x)>$x);$gi=($x&&($ve||$D));if($gi)echo($ve?'<p><a href="'.h(pagination_href($D+1)).'" class="loadmore"'.on('click','selectLoadMore',lang(280)).'>'.lang(281).'</a>':''),"\n";echo"<div class='footer'><div>\n";if($gi){$rg=($Wd===false?$D+($K?(count($K)>=$x?2:1):0):floor(($Wd-1)/$x));echo"<fieldset><legend>".lang(282)."</legend>";if(!support("cursor")){echo
pagination(0,$D).($D>5?" …":"");for($q=max(1,$D-4);$q<min($rg,$D+5);$q++)echo
pagination($q,$D);if($rg>0)echo($D+5<$rg?" …":""),($nd&&$Wd!==false?pagination($rg,$D):" <a href='".h(remove_from_uri("page")."&page=last")."' title='~$rg'>".lang(283)."</a>");}else
echo
pagination(0,$D).($D>1?" …":""),($D?pagination($D,$D):""),($ve?pagination($D+1,$D)." …":"");echo"</fieldset>\n";}echo"<fieldset>","<legend>".lang(284)."</legend>";$xc=($nd?"":"~ ").$Wd;$Ff=($Wd!==false?($nd?"":"~ ").lang(181,$Wd):"");echo
checkbox("all",1,0,$Ff,on('click','countRows',$xc))."\n","</fieldset>\n";if(adminer()->selectCommandPrint())echo'<fieldset',($_GET["modify"]?'':" title='".lang(182)."'"),'>
<legend><a href=\'',h($_GET["modify"]?remove_from_uri("modify"):relative_uri()."&modify=1"),'\'>',lang(285),'</a></legend><div>
<input type=\'submit\' id=\'save\' value=\'',lang(24),'\'',($_GET["modify"]||$_POST["val"]?'':" class='jsonly' disabled"),'>
</div></fieldset>

<fieldset><legend>',lang(151),' <span id="selected"></span></legend><div>
<input type=\'submit\' name=\'edit\' value=\'',lang(20),'\'>
',(support("sql")?"<input type='submit' name='clone' value='".lang(270)."'>\n":""),'<input type=\'submit\' name=\'delete\' value=\'',lang(28),'\'',confirm(),'>
</div></fieldset>
';$Ud=adminer()->dumpFormat();foreach((array)$_GET["columns"]as$c){if($c["fun"]||($c["col"]!=""&&!isset($k[$c["col"]]))){unset($Ud['sql']);break;}}if($Ud){print_fieldset("export",lang(82)." <span id='selected2'></span>");$di=adminer()->dumpOutput();echo($di?html_select("output",$di,$na["output"])." ":""),html_select("format",$Ud,$na["format"])," <input type='submit' name='export' value='".lang(82)."'>\n","</div></fieldset>\n";}adminer()->selectEmailPrint(array_filter($Vc,'strlen'),$d);echo"</div></div>\n";}if(adminer()->selectImportPrint())echo"<p>","<a href='#import' class='toggle'>".lang(81)."</a>","<span id='import'".($_POST["import"]?"":" class='hidden'").">: ",($tm?input_hidden(ini_get("session.upload_progress.name"),$tm):""),file_input(" name='csv_file'"," ".html_select("separator",["csv"=>"CSV,","csv;"=>"CSV;","tsv"=>"TSV"],$na["format"])." <input type='submit' name='import' value='".lang(81)."'>".($tm?" <progress class='jsonly hidden' max='1' value='0'></progress>":"")),"</span>";echo
input_token(),"</form>\n",(!$p&&$M?"":script("tableCheck();"));}}}if(is_ajax()){ob_end_clean();exit;}}elseif(isset($_GET["variables"])){$Q=isset($_GET["status"]);page_header($Q?lang(88):lang(87));$Km=($Q?adminer()->showStatus():adminer()->showVariables());if(!$Km)echo"<p class='message'>".lang(22)."\n";else{echo"<table>\n";foreach($Km
as$J){echo"<tr>";$v=array_shift($J);echo"<th><code class='jush-".JUSH.($Q?"status":"set")."'>".h($v)."</code>";foreach($J
as$X)echo"<td>".nl_br(h($X));}echo"</table>\n";}}elseif(isset($_GET["script"])){header("Content-Type: application/json; charset=utf-8");if($_GET["script"]=="db"){$cl=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];foreach(table_status()as$A=>$T){json_row("Comment-$A",h($T["Comment"]).($T["Error"]?" <span class='error'>".h($T["Error"])."</span>":""));if(!is_view($T)||preg_match('~materialized~i',$T["Engine"])){foreach(["Engine","Collation"]as$v)json_row("$v-$A",h($T[$v]));foreach(array_keys($cl+["Auto_increment"=>0,"Rows"=>0])as$v){if(array_key_exists($v,$T))json_row("$v-$A",format_status($T,$v));if($T[$v]!=""&&isset($cl[$v]))$cl[$v]+=($T["Engine"]!="InnoDB"||$v!="Data_free"?$T[$v]:0);}}}if(function_exists('Adminer\db_status'))$cl=db_status();foreach($cl
as$v=>$X)json_row("sum-$v",adminer()->formatSizeValue($X));json_row("");}else{foreach(count_tables(adminer()->databases(false))as$g=>$X){json_row("tables-$g",format_number($X));json_row("size-$g",db_size($g));}json_row("");}exit;}else{if(!isset($_GET["select"])&&support("single_table")){$U=tables_list();if($U)redirect(ME.(support("table")?"table=":"select=").url_escape(key($U)));}$yg=ME.(isset($_GET["select"])?"select=&":"");$vl=array_merge((array)$_POST["tables"],(array)$_POST["views"]);if($vl&&!$i&&!$_POST["search"]){$H=true;$Bg="";if(JUSH=="sql"&&$_POST["tables"]&&count($_POST["tables"])>1&&($_POST["drop"]||$_POST["truncate"]||$_POST["copy"]))queries("SET foreign_key_checks = 0");if($_POST["truncate"]){if($_POST["tables"])$H=truncate_tables($_POST["tables"]);$Bg=lang(286);}elseif($_POST["move"]){$H=move_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$Bg=lang(287);}elseif($_POST["copy"]){$H=copy_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$Bg=lang(288);}elseif($_POST["drop"]){if($_POST["views"])$H=drop_views($_POST["views"]);if($H&&$_POST["tables"])$H=drop_tables($_POST["tables"]);$Bg=lang(289);}elseif(JUSH=="sqlite"&&$_POST["check"]){foreach((array)$_POST["tables"]as$S){foreach(get_rows("PRAGMA integrity_check(".q($S).")")as$J)$Bg
.="<b>".h($S)."</b>: ".h($J["integrity_check"])."<br>";}}elseif(JUSH=="mssql"&&$_POST["check"]){foreach((array)$_POST["tables"]as$S){foreach(get_rows("DBCC CHECKTABLE (".q(table($S)).") WITH TABLERESULTS")as$J)$Bg
.="<b>".h($S)."</b>: ".h($J["MessageText"])."<br>";}}elseif(JUSH!="sql"){$H=(JUSH=="sqlite"?queries("VACUUM"):apply_queries("VACUUM".($_POST["optimize"]?" ANALYZE":""),(array)$_POST["tables"]));$Bg=lang(290);}elseif(!$_POST["tables"])$Bg=lang(19);elseif($H=queries(($_POST["optimize"]?"OPTIMIZE":($_POST["check"]?"CHECK":($_POST["repair"]?"REPAIR":"ANALYZE")))." TABLE ".implode(", ",array_map('Adminer\idf_escape',$_POST["tables"])))){while($J=$H->fetch_assoc())$Bg
.="<b>".h($J["Table"])."</b>: ".h($J["Msg_text"])."<br>";}queries_redirect(relative_uri(),$Bg,$H);}page_header(($_GET["ns"]==""?lang(17).": ".h(DB):lang(16).": ".h($_GET["ns"])),$i,true);if(adminer()->homepage()){if($_GET["ns"]!==""){$C=$_GET["order"];$Zd=($C||support("fast_status"));echo"<div>\n","<h3 id='tables-views'>".lang(291)."</h3>\n";$ul=($Zd?table_status():tables_list());$Kd=$_GET["filter"];if($Kd!=""){foreach($ul
as$S=>$Q){if(stripos("$S",$Kd)===false)unset($ul[$S]);}}if(!$ul)echo"<p class='message'>".lang(19)."\n";else{echo"<form method='post'>\n";if(support("table")){echo"<fieldset><legend>".lang(15)." <span id='selected2'></span></legend><div>";$Gh=idx($_POST,"op",JUSH=="elastic"?"should":"LIKE %%");echo
html_select("op",adminer()->operators(),$Gh);$G=($_POST?$_POST["query"]:$_GET["query"]);echo" <input type='search' name='query' value='".h($G!=""?$G:$Kd)."'".on('keydown','submitKeydown','search').">"," <input type='submit' name='search' value='".lang(18)."'>\n","</div></fieldset>\n";if(!$i&&(!$_POST||$_POST["search"])&&$G!="")search_tables($G,$Gh);}echo"<div class='scrollable'>\n","<table class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n",'<thead><tr>','<td class="hover"><input id="check-all" type="checkbox" class="jsonly" title="'.lang(175).'"'.on('click','formCheck','^(tables|views)\[').'>';$d=["Name"=>(support("table")||support("indexes")?[lang(156),"table",lang(49)]:[lang(156)]),"Engine"=>[lang(292).doc_link(['sql'=>'storage-engines.html'])],];$ub=collations();if($ub)$d["Collation"]=[lang(147).doc_link(['sql'=>'charset-charsets.html','mariadb'=>'supported-character-sets-and-collations/'])];if(function_exists('Adminer\alter_table'))$d["Data_length"]=[lang(293).doc_link(['sql'=>'show-table-status.html',]),"create",lang(51),];if(support("indexes"))$d["Index_length"]=[lang(294).doc_link(['sql'=>'show-table-status.html',]),"indexes",lang(159),];$d["Data_free"]=[lang(295).doc_link(['sql'=>'show-table-status.html']),"edit",lang(52)];if(function_exists('Adminer\alter_table'))$d["Auto_increment"]=[lang(58).doc_link(['sql'=>'example-auto-increment.html','mariadb'=>'auto_increment/']),"auto_increment=1&create",lang(51),];$d["Rows"]=[lang(296).doc_link(['sql'=>'show-table-status.html',]),"select",lang(48),];if(support("comment"))$d["Comment"]=[lang(57).doc_link(['sql'=>'show-table-status.html',]),];$d=adminer()->tablesColumns($d);$Yg=$d["Name"];unset($d["Name"]);echo'<th class="sticky"'.(!$C&&!preg_match('~^(sqlite|mongo)$~',JUSH)?" aria-sort='ascending'":'').'><a href="'.h(substr($yg,0,-1))."\">$Yg[0]</a>";$Ca=['Engine','Collation','Comment'];foreach($d
as$v=>$c)echo"<th".($C==$v?" aria-sort='".(in_array($v,$Ca)?"ascending":"descending")."'":"")."><a href='".h($yg)."order=$v'>$c[0]</a>";echo"<tbody>\n";if($C){uasort($ul,function($ga,$Ja)use($C,$Ca){$I=($ga[$C]<$Ja[$C]?-1:($ga[$C]>$Ja[$C]?1:0));return(in_array($C,$Ca)?$I:-$I);});}$U=0;$cl=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];$q=0;foreach($ul
as$A=>$Q){$Nm=($Zd?is_view($Q):$Q!==null&&!preg_match('~table|sequence~i',$Q));$Q=($Zd?$Q:['Engine'=>$Q]);$r="table-".($q++);echo'<tr><td class="hover">'.checkbox(($Nm?"views[]":"tables[]"),$A,in_array("$A",$vl,true),"","","",$r),'<th class="sticky">'.($Yg[1]?"<a href='".h(ME."$Yg[1]=").url_escape($A)."' title='$Yg[2]' id='$r'>".h($A).'</a>':h($A));if($Nm&&!preg_match('~materialized~i',$Q['Engine'])){$Jl=lang(155);echo'<td colspan="'.(count($d)-($d["Rows"]?1:0)-($d["Comment"]?1:0)).'">'.(support("view")?"<a href='".h(ME)."view=".url_escape($A)."' title='".lang(50)."'>$Jl</a>":$Jl);if($d["Rows"])echo"<td align='right'><a href='".h(ME)."select=".url_escape($A)."' title='".lang(48)."'>?</a>";if($d["Comment"])echo'<td>'.h($Q['Comment']);}else{if($Zd){foreach(array_keys($cl)as$v)$cl[$v]+=($Q["Engine"]!="InnoDB"||$v!="Data_free"?idx($Q,$v):0);}foreach($d
as$v=>$c){$r=" id='$v-".h($A)."'";echo($c[1]?"<td align='right'>".($v=="Index_length"&&$Q["invalid_index"]?"<span class='error'>INVALID</span> ":"")."<a href='".h(ME."$c[1]=").url_escape($A)."'$r title='$c[2]'>".format_status($Q,$v)."</a>":"<td$r>".h(idx($Q,$v,'?')).($v=="Comment"&&$Q["Error"]?" <span class='error'>".h($Q["Error"])."</span>":""));}$U++;}echo"\n";}echo"<tr><td class='hover'><th class='sticky'>".lang(271,count($ul)),($d["Engine"]?"<td>".h(JUSH=="sql"?get_val("SELECT @@default_storage_engine"):""):""),($d["Collation"]?"<td>".h(db_collation(DB,$ub)):'');if($Zd&&function_exists('Adminer\db_status'))$cl=db_status();foreach($cl
as$v=>$bl)echo($d[$v]?"<td align='right' id='sum-$v'>".($Zd?adminer()->formatSizeValue($bl):""):"");echo"\n","</table>\n",($Zd?'':script("ajaxSetHtml('".js_escape(ME)."script=db');")),"</div>\n";if(!information_schema(DB)){$Gm="<input type='submit' value='".lang(297)."'".on_help("VACUUM")."> ";$Lh="<input type='submit' name='optimize' value='".lang(298)."'".on_help(JUSH=="sql"?"OPTIMIZE TABLE":"VACUUM ANALYZE")."> ";$Ui=(JUSH=="sqlite"?$Gm."<input type='submit' name='check' value='".lang(299)."'".on_help("PRAGMA integrity_check")."> ":(JUSH=="pgsql"?$Gm.$Lh:(JUSH=="mssql"?"<input type='submit' name='check' value='".lang(299)."'".on_help("DBCC CHECKTABLE")."> ":(JUSH=="sql"?"<input type='submit' value='".lang(300)."'".on_help("ANALYZE TABLE")."> ".$Lh."<input type='submit' name='check' value='".lang(299)."'".on_help("CHECK TABLE")."> "."<input type='submit' name='repair' value='".lang(301)."'".on_help("REPAIR TABLE")."> ":"")))).(function_exists('Adminer\truncate_tables')?"<input type='submit' name='truncate' value='".lang(302)."'".confirm().on_help(JUSH=="sqlite"?"DELETE":"TRUNCATE".(JUSH=="pgsql"?"":" TABLE"))."> ":"").(function_exists('Adminer\drop_tables')?"<input type='submit' name='drop' value='".lang(152)."'".confirm().on_help("DROP TABLE").">":"");echo($Ui?"<div class='footer'><div>\n<fieldset><legend>".lang(151)." <span id='selected'></span></legend><div>$Ui\n</div></fieldset>\n":"");$f=(support("scheme")?adminer()->schemas():adminer()->databases());if(count($f)!=1&&function_exists('Adminer\move_tables')){echo"<fieldset><legend>".lang(303)." <span id='selected3'></span></legend><div>";$g=(isset($_POST["target"])?$_POST["target"]:(support("scheme")?$_GET["ns"]:DB));echo($f?html_select("target",$f,$g):'<input name="target" value="'.h($g).'" autocapitalize="off">'),"</label> <input type='submit' name='move' value='".lang(138)."'>",(support("copy")?" <input type='submit' name='copy' value='".lang(29)."'> ".checkbox("overwrite",1,$_POST["overwrite"],lang(304)):""),"</div></fieldset>\n";}echo"<input type='hidden' name='all' value=''".on('click','countTables',$U).">\n",input_token(),"</div></div>\n";}echo"</form>\n",script("tableCheck();");}echo(function_exists('Adminer\alter_table')?"<p class='links hover'><a href='".h(ME)."create='>".lang(83)."</a>\n":''),(support("view")?"<a href='".h(ME)."view='>".lang(84)."</a>\n":""),"</div>\n";if(support("routine")){echo"<div>\n","<h3 id='routines'>".lang(78)."</h3>\n";$Qj=routines();if($Qj){echo"<table class='odds'>\n",'<thead><tr><th>'.lang(216).'<th>'.lang(56).'<th>'.lang(251)."<td class='hover'><tbody>\n";foreach($Qj
as$q=>$J){$r="routine-$q";$A=($J["SPECIFIC_NAME"]==$J["ROUTINE_NAME"]?"":"&name=".url_escape($J["ROUTINE_NAME"]));echo'<tr>',"<th id='$r'><a href=\"".h(ME.($J["ROUTINE_TYPE"]!="PROCEDURE"?'callf=':'call=').url_escape($J["SPECIFIC_NAME"]).$A).'"'.' title="'.($J["DTD_IDENTIFIER"]=="trigger"?lang(166):lang(223)).'">'.h($J["ROUTINE_NAME"]).'</a>','<td>'.h($J["ROUTINE_TYPE"]),'<td>'.h($J["DTD_IDENTIFIER"]),'<td class="hover"><a href="'.h(ME.($J["ROUTINE_TYPE"]!="PROCEDURE"?'function=':'procedure=').url_escape($J["SPECIFIC_NAME"]).$A).'"'." id='$r-alter' aria-labelledby='$r-alter $r'>".lang(162)."</a>";}echo"</table>\n";}echo'<p class="links hover">'.(support("procedure")?'<a href="'.h(ME).'procedure=">'.lang(250).'</a>':'').'<a href="'.h(ME).'function=">'.lang(249)."</a>\n","</div>\n";}if(support("event")){echo"<div>\n","<h3 id='events'>".lang(80)."</h3>\n";$K=get_rows("SHOW EVENTS");if($K){echo"<table>\n","<thead><tr><th>".lang(216)."<th>".lang(305)."<th>".lang(241)."<th>".lang(242)."<td class='hover'><tbody>\n";foreach($K
as$q=>$J){$r="event-$q";echo"<tr>","<th id='$r'>".h($J["Name"]),"<td>".($J["Execute at"]?lang(306)."<td>".h($J["Execute at"]):lang(243)." ".h($J["Interval value"])." ".h($J["Interval field"])."<td>".h($J["Starts"])),"<td>".h($J["Ends"]),'<td class="hover"><a href="'.h(ME).'event='.url_escape($J["Name"])."\" id='$r-alter' aria-labelledby='$r-alter $r'>".lang(162).'</a>';}echo"</table>\n";$kd=get_val("SELECT @@event_scheduler");if($kd&&$kd!="ON")echo"<p class='error'><code class='jush-sqlset'>event_scheduler</code>: ".h($kd)."\n";}echo'<p class="links hover"><a href="'.h(ME).'event=">'.lang(240)."</a>\n","</div>\n";}}}}page_footer();