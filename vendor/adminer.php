<?php
/** Adminer - Compact database management
* @link https://www.adminer.org/
* @author Jakub Vrana, https://www.vrana.cz/
* @copyright 2007 Jakub Vrana
* @license https://www.apache.org/licenses/LICENSE-2.0 Apache License, Version 2.0
* @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License, version 2 (one or other)
* @version 6.3.5
*/namespace
Adminer;if(isset($_GET["status"]))$_GET["variables"]=$_GET["status"];if(isset($_GET["import"]))$_GET["sql"]=$_GET["import"];const
VERSION="6.3.5";error_reporting(24575);set_error_handler(function($fd,$id){return!!preg_match('~^Undefined (array key|offset|index)~',$id);},E_WARNING|E_NOTICE);if(!preg_match('~^(unsafe_raw)?$~',ini_get("filter.default"))||ini_get("filter.default_flags")){foreach(['_GET','_POST','_COOKIE','_SERVER']as$X){$pm=filter_input_array(constant("INPUT$X"),FILTER_UNSAFE_RAW);if($pm)$$X=$pm;}}$_COOKIE=array_filter($_COOKIE,'is_scalar');if(function_exists("mb_internal_encoding"))mb_internal_encoding("8bit");function
connection($Db=null){return($Db?:Db::$instance);}function
adminer(){return
Adminer::$instance;}function
driver(){return
Driver::$instance;}function
connect(){$Sb=adminer()->credentials();$I=Driver::connect($Sb[0],$Sb[1],$Sb[2]);return(is_object($I)?$I:null);}function
idf_unescape($s){if(!preg_match('~^[`\'"[]~',$s))return$s;$Pf=substr($s,-1);return
str_replace($Pf.$Pf,$Pf,substr($s,1,-1));}function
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
true;$V=$j["type"];$bk=$X["val"];$Ra='binary$|bytea|raw|image|bfile|^vector$'.(JUSH=="mssql"?'|^timestamp$':'|^bit').(JUSH=="oracle"?'|^blob|^long|rowid':'');if(preg_match("~$Ra~",$V))return
false;if(JUSH=="pgsql"&&!preg_match('~'.text_type().'~',$V)){$sh="CAST(NULL AS $V)";if(driver()->convertSearch($sh,$X,$j)==$sh){if($X["op"]=="SQL")return
false;static$dk=[];$G="SELECT ".adminer()->selectSearchCondition($sh,$X["op"]?:"IN",$bk);if(!isset($dk[$G]))$dk[$G]=!!connection()->query($G);return$dk[$G];}}if(preg_match(number_type(),$V)){$uh='-?\d+(\.\d+)?';$Tg='';if(preg_match('~IN$~',$X["op"])){$bk=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$bk);$Tg="( *, *$uh)*";}elseif($X["op"]=="BETWEEN")$Tg="\\s+AND\\s+$uh";return
preg_match('~^'.$uh.$Tg.'$~i',$bk);}if(preg_match('~^(small)?date|^timestamp~',$V))return
preg_match('~^\d+-\d+-\d+~',$bk);if(preg_match('~^time~',$V))return
preg_match('~^\d+:\d+~',$bk);if(preg_match('~^bool~',$V)||(JUSH=="mssql"&&$V=="bit"))return
preg_match('~^(t|f|true|false|[01])$~i',$bk);return
true;}function
bracket_escape($s,$Ka=false){static$Wl=[':'=>':1',']'=>':2','['=>':3','"'=>':4','='=>':5'];return
strtr($s,($Ka?array_flip($Wl):$Wl));}function
url_escape($R){static$Wl=[];if(!$Wl){$Wl=[' '=>'+'];foreach(str_split("\"'<>#%&+=?".ini_get("arg_separator.input"))as$eb)$Wl[$eb]=sprintf('%%%02X',ord($eb));for($q=0;$q<256;$q++){if($q<32||$q>126)$Wl[chr($q)]=sprintf('%%%02X',$q);}}return
strtr((string)$R,$Wl);}function
min_version($Pm,$kg="",$Db=null){$Db=connection($Db);$tk=$Db->server_info;if($kg&&preg_match('~([\d.]+)-MariaDB~',$tk,$_)){$tk=$_[1];$Pm=$kg;}return$Pm&&version_compare($tk,$Pm)>=0;}function
charset(Db$e){return(min_version("5.5.3",0,$e)?"utf8mb4":"utf8");}function
ini_set($Ph,$Y){return(function_exists('ini_set')?\ini_set($Ph,$Y):false);}function
ini_bool($ff){$X=ini_get($ff);return(preg_match('~^(on|true|yes)$~i',$X)||(int)$X);}function
ini_bytes($ff){$X=ini_get($ff);switch(strtolower(substr($X,-1))){case'g':$X=(int)$X*1024;case'm':$X=(int)$X*1024;case'k':$X=(int)$X*1024;}return$X;}function
max_input_vars($J,$ei){$ng=(int)ini_get("max_input_vars");return($ng?(int)floor(($ng-$ei)/$J):0);}function
max_input_vars_error(){$ff="max_input_vars";return
lang(1,"<b>$ff = ".ini_get($ff)."</b>");}function
sid(){static$I;if($I===null)$I=(SID&&!($_COOKIE&&ini_bool("session.use_cookies")));return$I;}function
set_password($Om,$N,$Gm,$E){if(is_string($E)&&!$_COOKIE["adminer_key"]){$mi=session_get_cookie_params();$_COOKIE["adminer_key"]=rand_string();cookie("adminer_key",$_COOKIE["adminer_key"],$mi["lifetime"]);}$_SESSION["pwds"][$Om][$N][$Gm]=(is_string($E)?[encrypt_string($E,$_COOKIE["adminer_key"])]:$E);}function
get_password(){$I=get_session("pwds");if(is_array($I))$I=($_COOKIE["adminer_key"]?decrypt_string($I[0],$_COOKIE["adminer_key"]):false);return$I;}function
get_val($G,$j=0,$Cb=null){$Cb=connection($Cb);$H=$Cb->query($G);if(!is_object($H))return
false;$J=$H->fetch_row();return($J?$J[$j]:false);}function
get_vals($G,$c=0){$I=[];$H=connection()->query($G);if(is_object($H)){while($J=$H->fetch_row())$I[]=$J[$c];}return$I;}function
get_key_vals($G,$Db=null,$xk=true){$Db=connection($Db);$I=[];$H=$Db->query($G);if(is_object($H)){while($J=$H->fetch_row()){if($xk)$I[$J[0]]=$J[1];else$I[]=$J[0];}}return$I;}function
get_rows($G,$Db=null,$i="<p class='error'>"){$Cb=connection($Db);$I=[];$H=$Cb->query($G);if(is_object($H)){while($J=$H->fetch_assoc())$I[]=$J;}elseif(!$H&&!$Db&&$i&&(defined('Adminer\PAGE_HEADER')||$i=="-- "))echo$i.adminer()->error()."\n";return$I;}function
unique_array($J,array$u){foreach($u
as$t){if(preg_match("~^(PRIMARY|UNIQUE)$~",$t["type"])&&!$t["partial"]&&!$t["invalid"]){$I=[];foreach($t["columns"]as$v){if(!isset($J[$v]))continue
2;$I[$v]=$J[$v];}return$I;}}}function
where_function($de,$c,array$j){if($de=="md5")return
driver()->md5($c,$j)?:$c;return(in_array($de,driver()->functions)||in_array($de,driver()->grouping)?apply_sql_function($de,$c):$c);}function
where(array$Z,array$k=[]){$I=[];foreach((array)$Z["where"]as$v=>$X){$v=bracket_escape($v,true);$c=idf_escape($v);$j=idx($k,$v,[]);$Fd=$j["type"];$sf=$j&&(is_blob($j)||preg_match('~binary~',$Fd));$I[]=$c.($sf&&!is_utf8($X)?" = ".driver()->quoteBinary($X):(JUSH=="sql"&&$Fd=="json"?" = CAST(".q($X)." AS JSON)":(JUSH=="pgsql"&&preg_match('~^jsonb?$~',$j["full_type"])?"::jsonb = ".q($X)."::jsonb":(JUSH=="pgsql"&&preg_match('~\.~',$Fd)?"::text = ".q($X):(JUSH=="sql"&&is_numeric($X)&&preg_match('~\.~',$X)?" LIKE ".q($X):(JUSH=="mssql"&&!preg_match('~datetime|^timestamp$~',$Fd)?" LIKE ".q(preg_replace('~[_%[]~','[\0]',$X)):" = ".unconvert_field($j,q($X))))))));if(JUSH=="sql"&&preg_match('~char|text~',$Fd)&&preg_match("~[^ -@]~",$X))$I[]="$c = ".q($X)." COLLATE ".charset(connection())."_bin";}foreach((array)$Z["null"]as$v)$I[]=idf_escape($v)." IS NULL";foreach((array)$Z["col"]as$q=>$rb){$X=idx($Z["val"],$q);$I[]=where_function(idx($Z["fun"],$q),idf_escape($rb),idx($k,$rb,[])).($X!==null?" = ".q($X):" IS NULL");}return
implode(" AND ",$I);}function
where_columns(array$k){$I=[];foreach((array)$_GET["null"]as$v)$I[$v]=true;foreach(array_keys((array)$_GET["where"])as$v)$I[bracket_escape($v,true)]=true;foreach((array)$_GET["col"]as$rb)$I[$rb]=true;return
array_intersect_key($I,$k);}function
where_check($X,array$k=[]){parse_str($X,$hb);return
where($hb,$k);}function
where_link($q,$c,$Y,$Mh="="){$Jh=($Y!==null?$Mh:"IS NULL");return"&where[$q][col]=".url_escape($c).($Jh!=first(adminer()->operators())?"&where[$q][op]=".url_escape($Jh):"")."&where[$q][val]=".url_escape($Y);}function
convert_fields(array$d,array$k,array$M=[]){$I="";foreach($d
as$v=>$X){if($M&&!in_array(idf_escape($v),$M))continue;$Ba=convert_field($k[$v]);if($Ba)$I
.=", $Ba AS ".idf_escape($v);}return$I;}function
cookie_path(){return
strtr(preg_replace('~\?.*~','',$_SERVER["REQUEST_URI"]),[";"=>"%3B",","=>"%2C"]);}function
cookie($A,$Y,$Zf=2592000){header("Set-Cookie: $A=".rawurlencode($Y).($Zf?"; expires=".gmdate("D, d M Y H:i:s",time()+$Zf)." GMT":"")."; path=".cookie_path().(HTTPS?"; secure":"").($A=="adminer_import"?"":"; HttpOnly")."; SameSite=lax",false);}function
php_error_text($i){return(ini_bool("html_errors")?html_entity_decode(strip_tags($i)):$i);}function
php_errors($Za){$hd=[];set_error_handler(function($fd,$i)use(&$hd){$hd[]=preg_replace('~^\w+\([^)]*\)( \[[^]]*])?:\s*~','',php_error_text($i));return
true;},E_WARNING|E_NOTICE);$Za();restore_error_handler();return$hd;}function
get_url($ym,$Ib){$hd=php_errors(function()use($ym,$Ib,&$I,&$_e){$http_response_header=null;$I=file_get_contents($ym,false,$Ib);$_e=(function_exists('http_get_last_response_headers')?http_get_last_response_headers():$http_response_header);});return[$I,(preg_match('~^HTTP/[\d.]+ (\d+)~',idx($_e,0,''),$_)?$_[1]:''),(array)$_e,($I===false?implode("\n",$hd):''),];}function
json_decode_exact($_f){$_f=str_replace(['\\\\','\\"'],['\\u005c','\\u0022'],$_f);$_f=preg_replace('~"(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','"\\\\u0001$1',$_f);return
json_decode(preg_replace('~"[^"]*+"(*SKIP)(*FAIL)|-?\d[-+.\deE]*+~','"\\\\u0001$0"',$_f));}function
json_scalar($X){return(is_string($X)&&substr($X,0,1)=="\1"?substr($X,1):$X);}function
json_encode_exact($X,$Od=0){$_f=str_replace(['\\\\','\\"'],["\2","\3"],json_encode($X,$Od));$_f=preg_replace('~"\\\\u0001(-?\d[^"\\\\]*)"|(")\\\\u0001(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','$1$2$3',$_f);return
str_replace(["\2","\3"],['\\\\','\\"'],$_f);}function
get_settings($Lb){parse_str($_COOKIE[$Lb],$yk);return$yk;}function
get_setting($v,$Lb="adminer_settings",$h=null){return
idx(get_settings($Lb),$v,$h);}function
save_settings(array$yk,$Lb="adminer_settings"){$Y=http_build_query($yk+get_settings($Lb));cookie($Lb,$Y);$_COOKIE[$Lb]=$Y;}function
restart_session(){if(!ini_bool("session.use_cookies")&&session_status()==PHP_SESSION_NONE)session_start();}function
stop_session($Rd=false){$Am=ini_bool("session.use_cookies");if(!$Am||$Rd){session_write_close();if($Am&&ini_set("session.use_cookies",'0')===false)session_start();}}function&get_session($v){return$_SESSION[$v][DRIVER][SERVER][$_GET["username"]];}function
set_session($v,$X){$_SESSION[$v][DRIVER][SERVER][$_GET["username"]]=$X;}function
auth_url($Om,$N,$Gm,$g=null){$xm=remove_from_uri(implode("|",array_keys(SqlDriver::$drivers))."|username|ext|".($g!==null?"db|":"").($Om=='mssql'||$Om=='pgsql'?"":"ns|").session_name());preg_match('~([^?]*)\??(.*)~',$xm,$_);return"$_[1]?".(sid()?SID."&":"").($_GET["ext"]?"ext=".url_escape($_GET["ext"])."&":"").($Om!="server"||$N!=""?url_escape($Om)."=".url_escape($N)."&":"")."username=".url_escape($Gm).($g!=""?"&db=".url_escape($g):"").($_[2]?"&$_[2]":"");}function
is_ajax(){return($_SERVER["HTTP_X_REQUESTED_WITH"]=="XMLHttpRequest");}function
redirect($z,$Cg=null,$Q=303){if($Cg!==null){restart_session();$_SESSION["messages"][preg_replace('~^[^?]*~','',($z!==null?$z:$_SERVER["REQUEST_URI"]))][]=$Cg;}if($z!==null){if($z=="")$z=".";header("Location: $z",true,$Q);exit;}}function
query_redirect($G,$z,$Cg,$rj=true,$pd=true,$_d=false,$Jl=""){if($pd){$P=microtime(true);$_d=!connection()->query($G);$Jl=format_time($P);}$Kk=($G?adminer()->messageQuery($G,$Jl,$_d):"");if($_d){adminer()->error
.=adminer()->error().$Kk.script("messagesPrint();")."<br>";return
false;}if($rj)redirect($z,$Cg.$Kk);return
true;}class
Queries{static$queries=[];static$start=0;}function
remember_query($G){if(!Queries::$start)Queries::$start=microtime(true);Queries::$queries[]=(driver()->delimiter!=';'?$G:(preg_match('~;$~',$G)?"DELIMITER ;;\n$G;\nDELIMITER ":$G).";");}function
queries($G){remember_query($G);return
connection()->query($G);}function
apply_queries($G,array$U,$jd='Adminer\table'){foreach($U
as$S){if(!queries("$G ".$jd($S)))return
false;}return
true;}function
queries_redirect($z,$Cg,$rj){$gj=implode("\n",Queries::$queries);$Jl=format_time(Queries::$start);return
query_redirect($gj,$z,$Cg,$rj,false,!$rj,$Jl);}function
format_time($P){return
lang(2,max(0,microtime(true)-$P));}function
relative_uri($xm=''){return
preg_replace_callback('~^[^?]*~',function($_){return
str_replace(":","%3A",$_[0]);},preg_replace('~^[^?]*/([^?]*)~','\1',($xm?:$_SERVER["REQUEST_URI"])));}function
remove_from_uri($ki=""){return
substr(preg_replace("~(?<=[?&])($ki".(SID?"":"|".session_name()).")=[^&]*&~",'',relative_uri()."&"),0,-1);}function
get_files($A,$hc=false){$Hd=$_FILES[$A];if(!$Hd)return
null;foreach($Hd
as$v=>$X)$Hd[$v]=(array)$X;$I=[];foreach($Hd["error"]as$v=>$i){if($i)return$i;$l=$Hd["name"][$v];$Rl=$Hd["tmp_name"][$v];$Gb=file_get_contents($hc&&preg_match('~\.gz$~',$l)?"compress.zlib://$Rl":$Rl);if($hc){$P=substr($Gb,0,3);if(function_exists("iconv")&&preg_match("~^\xFE\xFF|^\xFF\xFE~",$P))$Gb=iconv("utf-16","utf-8",$Gb);elseif($P=="\xEF\xBB\xBF")$Gb=substr($Gb,3);}$I[]=[$l,$Gb];}return$I;}function
get_file($v,$hc=false,$pc=""){$Kd=get_files($v,$hc);if(!is_array($Kd))return$Kd;$I='';foreach($Kd
as$Hd){$Gb=$Hd[1];$I
.=$Gb;if($pc)$I
.=(preg_match("($pc\\s*\$)",$Gb)?"":$pc)."\n\n";}return$I;}function
upload_error($i){$vg=($i==UPLOAD_ERR_INI_SIZE?ini_get("upload_max_filesize"):0);return($i?lang(3).($vg?" ".lang(4,$vg):""):lang(5));}function
is_utf8($X){return(preg_match('~~u',$X)&&!preg_match('~[\0-\x8\xB\xC\xE-\x1F]~',$X));}function
utf8_length($X){return
strlen(preg_replace('~[\x80-\xBF]~','',$X));}function
format_number($X){preg_match('~^#+([^#0]+)(?:(#+)\1)?(#*0)$~u',lang(6),$_);$Bk=strlen($_[3]);$I=number_format($X,0,".","");$I=preg_replace('~\B(?=(\d{'.(strlen($_[2])?:$Bk).'})*\d{'.$Bk.'}$)~',$_[1],$I);return
strtr($I,preg_split('~~u',lang(7),-1,PREG_SPLIT_NO_EMPTY));}function
format_status(array$T,$v){$X=idx($T,$v,'?');if(!is_numeric($X))return
h($X);if($X<0)return'?';$ya=($v=="Rows"&&(JUSH=="sqlite"||$T["Engine"]==(JUSH=="pgsql"?"table":"InnoDB")));$X=in_array($v,["Data_length","Index_length","Data_free"])?adminer()->formatSizeValue($X):format_number($X);return($ya?"~ ":"").$X;}function
friendly_url($X){return
preg_replace('~\W~i','-',$X);}function
table_status1($S,$Ad=false){$I=table_status($S,$Ad);return($I?reset($I):["Name"=>$S]);}function
column_foreign_keys($S){$I=[];foreach(adminer()->foreignKeys($S)as$m){foreach($m["source"]as$X)$I[$X][]=$m;}return$I;}function
fields_from_edit(){$I=[];foreach((array)$_POST["field_keys"]as$v=>$X){if($X!=""){$X=bracket_escape($X);$_POST["function"][$X]=$_POST["field_funs"][$v];$_POST["fields"][$X]=$_POST["field_vals"][$v];}}foreach((array)$_POST["fields"]as$v=>$X){$A=bracket_escape($v,true);$I[$A]=["field"=>$A,"full_type"=>"","type"=>"","privileges"=>["insert"=>1,"update"=>1,"where"=>1,"order"=>1],"null"=>true,"auto_increment"=>($A==driver()->primary),];}return$I;}function
dump_headers($Oe,$Wg=false){$I=adminer()->dumpHeaders($Oe,$Wg);$gi=$_POST["output"];if($gi!="text"||$I=="tar"){$Ab=($gi!="text"&&$gi!="file"&&preg_match('~^[0-9a-z]+$~',$gi)?".$gi":"");header("Content-Disposition: attachment; filename=".adminer()->dumpFilename($Oe).".$I$Ab");}session_write_close();if(!ob_get_level())ob_start(null,4096);ob_flush();flush();return$I;}function
dump_csv(array$J){$fm=$_POST["format"]=="tsv";foreach($J
as$v=>$X){if(preg_match('~["\n]|^0[^.]|\.\d*0$|'.($fm?'\t':'[,;]|^$').'~',$X))$J[$v]='"'.str_replace('"','""',$X).'"';}echo
implode(($_POST["format"]=="csv"?",":($fm?"\t":";")),$J)."\r\n";}function
parse_csv($Vb,$nk){$I=[];preg_match_all('~(?>"[^"]*"|[^"\r\n]+)+~',$Vb,$lg);foreach($lg[0]as$J){preg_match_all("~((?>\"[^\"]*\")+|[^$nk]*)$nk~",$J.$nk,$mg);$I[]=$mg[1];}return$I;}function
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
select_value($X,$y,array$j,$Hl,array$Ci=[]){if(is_array($X)){$I="";if(array_filter($X,'is_array')==array_values($X)){$Ef=[];foreach($X
as$W)$Ef+=array_fill_keys(array_keys($W),null);foreach(array_keys($Ef)as$Cf)$I
.="<th>".h($Cf);foreach($X
as$W){$I
.="<tr>";foreach(array_merge($Ef,$W)as$Im)$I
.="<td>".select_value($Im,$y,$j,$Hl,$Ci);}}else{foreach($X
as$Cf=>$W)$I
.="<tr>".($X!=array_values($X)?"<th>".h($Cf):"")."<td>".select_value($W,$y,$j,$Hl,$Ci);}return"<table>$I</table>";}if(!$y)$y=adminer()->selectLink($X,$j);if($y===null){if(is_mail($X))$y="mailto:$X";if(is_url($X))$y=$X;}$X=driver()->value($X,$j);$I=adminer()->editVal($X,$j);if($I!==null){if(!is_utf8($I))$I="\0";elseif($Hl!=""&&is_shortable($j))$I=shorten_utf8($I,max(0,+$Hl),"",$Ci);else$I=highlight_matches($I,$Ci);}return
adminer()->selectVal($I,$y,$j,$X);}function
is_blob(array$j){return
preg_match('~blob|bytea|raw|file'.(JUSH=="mssql"?'|binary|image':'').'~',$j["type"])&&!in_array($j["type"],idx(driver()->structuredTypes(),lang(0),[]));}function
is_identity_always(array$j){return$j["auto_increment"]&&(JUSH=="mssql"||$j["default"]=="GENERATED ALWAYS AS IDENTITY");}function
is_mail($Uc){$Da='[-a-z0-9!#$%&\'*+/=?^_`{|}~]';$Gc='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';$Bi="$Da+(\\.$Da+)*@($Gc?\\.)+$Gc";return
is_string($Uc)&&preg_match("(^$Bi(,\\s*$Bi)*\$)i",$Uc);}function
is_url($R){$Gc='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';return
preg_match("~^((https?):)?//($Gc?\\.)+$Gc(:\\d+)?(/\\S*)?(\\?\\S*)?(#\\S*)?\$~iD",$R);}function
is_ipv6($ka){$p='[\da-f]{1,4}';$rf='\d{1,3}(\.\d{1,3}){3}';return
preg_match("~^(($p:){7}$p|($p:){6}$rf|(($p:)*$p)?::(($p:)*($p|$rf))?)$~iD",$ka);}function
is_shortable(array$j){return!preg_match('~'.number_type().'|date|time|year~',$j["type"]);}function
url_host($Je){return(strpos($Je,":")!==false?"[$Je]":$Je);}function
server_parts(array$wi){return["scheme"=>(string)$wi["scheme"],"host"=>(string)$wi["host"],"port"=>(string)$wi["port"],"socket"=>(string)$wi["socket"],"path"=>(string)$wi["path"],];}function
parse_server($N){if($N=="")return
server_parts([]);if($N[0]==":"&&!is_ipv6($N)){$Ej=substr($N,1);if(preg_match('~^\d+$~D',$Ej))return
server_parts(["port"=>$Ej]);return(preg_match('~^/[-\w.:/]*$~D',$Ej)?server_parts(["socket"=>$Ej]):null);}$Zj="";if(preg_match('~^([-+.\w]+)://~',$N,$_)){$Zj=strtolower($_[1]);$N=substr($N,strlen($_[0]));}if(preg_match('~^\[(.+)](:(\d+))?(/[-\w./]*)?$~D',$N,$_))return(is_ipv6($_[1])?server_parts(["scheme"=>$Zj,"host"=>$_[1],"port"=>$_[3],"path"=>$_[4]]):null);if(is_ipv6($N))return
server_parts(["scheme"=>$Zj,"host"=>$N]);if(preg_match('~^(/[-\w./]*)(:(\d+))?$~D',$N,$_))return
server_parts(["scheme"=>$Zj,"host"=>$_[1],"port"=>$_[3]]);return(preg_match('~^([-\w.]*)(:(\d+))?(/[-\w./]*)?$~D',$N,$_)?server_parts(["scheme"=>$Zj,"host"=>$_[1],"port"=>$_[3],"path"=>$_[4]]):null);}function
count_rows($S,array$Z,$tf,array$p){$G=" FROM ".table($S).($Z?" WHERE ".implode(" AND ",$Z):"");return($tf&&(JUSH=="sql"||count($p)==1)?"SELECT COUNT(DISTINCT ".implode(", ",$p).")$G":"SELECT COUNT(*)".($tf?" FROM (SELECT 1$G GROUP BY ".implode(", ",$p).") x":$G));}function
slow_query($G){$Ck=driver()->slowQuery($G,adminer()->queryTimeout());ob_flush();flush();return@get_key_vals(($Ck?:$G),null,false);}function
get_token(){$oj=rand_string();return
bin2hex($oj^"$_SESSION[token]").":$oj";}function
verify_token(){list($Sl,$oj)=explode(":",$_POST["token"]);$ek=$_SESSION["token"];return
is_string($ek)&&strlen($oj)==strlen($ek)&&bin2hex($oj^$ek)===$Sl&&in_array($_SERVER["HTTP_SEC_FETCH_SITE"],["","same-origin"]);}function
compress_alphabet(){return
strtr(implode(range('"','~')),"'\\","!\n");}function
decompress_string($R,$vc=""){$ua=array_flip(str_split(compress_alphabet()));$w=strlen($R);$Km=($w?13*($w-1)/2-$ua[$R[0]]:0);$Ra="";$Ej=0;$Fj=0;for($q=1;$q<$w;$q+=2){$Ej=($Ej<<13)+$ua[$R[$q]]*93+$ua[$R[$q+1]];$Fj+=13;while($Fj>=8&&$Km>=8){$Fj-=8;$Km-=8;$Ra
.=chr($Ej>>$Fj);$Ej&=(1<<$Fj)-1;}}if($Ra=="")return"";if($vc!=""&&function_exists('inflate_init'))return
inflate_add(inflate_init(ZLIB_ENCODING_RAW,['dictionary'=>$vc]),$Ra,ZLIB_FINISH);return($vc==""&&function_exists('gzinflate')?gzinflate($Ra):inflate($Ra,$vc));}function
inflate($Ra,$vc=""){$Wf=[3,4,5,6,7,8,9,10,11,13,15,17,19,23,27,31,35,43,51,59,67,83,99,115,131,163,195,227,258];$Xf=[0,0,0,0,0,0,0,0,1,1,1,1,2,2,2,2,3,3,3,3,4,4,4,4,5,5,5,5,0];$zc=[1,2,3,4,5,7,9,13,17,25,33,49,65,97,129,193,257,385,513,769,1025,1537,2049,3073,4097,6145,8193,12289,16385,24577];$Ac=[0,0,0,0,1,1,2,2,3,3,4,4,5,5,6,6,7,7,8,8,9,9,10,10,11,11,12,12,13,13];$I=$vc;$F=0;do{$Md=inflate_bits($Ra,$F,1);$V=inflate_bits($Ra,$F,2);if(!$V){$F=($F+7)&~7;$w=inflate_bits($Ra,$F,16);$F+=16;$I
.=substr($Ra,$F>>3,$w);$F+=$w<<3;}else{if($V==1){$fg=array_merge(array_fill(0,144,8),array_fill(0,112,9),array_fill(0,24,7),array_fill(0,8,8));$Bc=array_fill(0,30,5);}else{$eg=inflate_bits($Ra,$F,5)+257;$_c=inflate_bits($Ra,$F,5)+1;$C=[16,17,18,0,8,7,9,6,10,5,11,4,12,3,13,2,14,1,15];$Jg=array_fill(0,19,0);$Ig=inflate_bits($Ra,$F,4)+4;for($q=0;$q<$Ig;$q++)$Jg[$C[$q]]=inflate_bits($Ra,$F,3);$Kg=inflate_table($Jg);$Yf=[];while(count($Yf)<$eg+$_c){$il=inflate_symbol($Ra,$F,$Kg);if($il==16)$Yf=array_merge($Yf,array_fill(0,inflate_bits($Ra,$F,2)+3,end($Yf)));elseif($il==17)$Yf=array_merge($Yf,array_fill(0,inflate_bits($Ra,$F,3)+3,0));elseif($il==18)$Yf=array_merge($Yf,array_fill(0,inflate_bits($Ra,$F,7)+11,0));else$Yf[]=$il;}$fg=array_slice($Yf,0,$eg);$Bc=array_slice($Yf,$eg);}$gg=inflate_table($fg);$Dc=inflate_table($Bc);while(($il=inflate_symbol($Ra,$F,$gg))!=256){if($il<256)$I
.=chr($il);else{$w=$Wf[$il-257]+inflate_bits($Ra,$F,$Xf[$il-257]);$Cc=inflate_symbol($Ra,$F,$Dc);$Ah=strlen($I)-$zc[$Cc]-inflate_bits($Ra,$F,$Ac[$Cc]);for($q=0;$q<$w;$q++)$I
.=$I[$Ah+$q];}}}}while(!$Md);return($vc==""?$I:substr($I,strlen($vc)));}function
inflate_bits($Ra,&$F,$Nb){$I=0;for($q=0;$q<$Nb;$q++){$I+=((ord($Ra[$F>>3])>>($F&7))&1)<<$q;$F++;}return$I;}function
inflate_table(array$Yf){$S=[];$qb=0;for($Sa=1;$Sa<=max($Yf);$Sa++){foreach($Yf
as$il=>$w){if($w==$Sa){$S[$Sa][$qb]=$il;$qb++;}}$qb<<=1;}return$S;}function
inflate_symbol($Ra,&$F,array$S){$qb=0;$Sa=0;do{$qb=($qb<<1)+inflate_bits($Ra,$F,1);$Sa++;}while(!isset($S[$Sa][$qb]));return$S[$Sa][$qb];}function
script($Hk,$Vl="\n"){return"<script".nonce().">$Hk</script>$Vl";}function
script_src($ym,$lc=false){return"<script src='".h($ym)."'".nonce().($lc?" defer":"")."></script>\n";}function
nonce(){return' nonce="'.get_nonce().'"';}function
on($kd,$re,$za=null){$_a=[];foreach(array_slice(func_get_args(),2)as$X)$_a[]=json_encode($X,JSON_UNESCAPED_UNICODE);return" data-on$kd='".str_replace(['&','<',"'"],['&amp;','&lt;','&#039;'],"$re(".implode(", ",$_a).")")."'";}function
input_hidden($A,$Y=""){return"<input type='hidden' name='".h($A)."' value='".h($Y)."'>\n";}function
input_token(){return
input_hidden("token",get_token());}function
target_blank(){return' target="_blank" rel="noreferrer noopener"';}function
h($R){return
str_replace(['&','<','"',"'","\0"],['&amp;','&lt;','&quot;','&#039;','&#0;'],$R);}function
nl_br($R){return
str_replace("\n","<br>",$R);}function
checkbox($A,$Y,$jb,$Gf="",$b="",$pb="",$Lf=""){$I="<input type='checkbox' name='".h($A)."' value='".h($Y)."'".($jb?" checked":"").($Gf==""&&$pb?" class='$pb'":"").($Lf?" aria-labelledby='$Lf'":"").$b.">";return($Gf!=""?"<label".($pb?" class='$pb'":"").">$I".h($Gf)."</label>":$I);}function
optionlist($B,$kk=null,$Bm=false){$I="";foreach($B
as$Cf=>$W){$Sh=[$Cf=>$W];if(is_array($W)){$I
.='<optgroup label="'.h($Cf).'">';$Sh=$W;}foreach($Sh
as$v=>$X)$I
.='<option'.($Bm||is_string($v)?' value="'.h($v).'"':'').($kk!==null&&($Bm||is_string($v)?(string)$v:$X)===$kk?' selected':'').'>'.h($X);if(is_array($W))$I
.='</optgroup>';}return$I;}function
group_system(array$fh,$Yj=false){$I=[];$jl=[];foreach($fh
as$A){if($Yj?driver()->isSystem(DB,$A):driver()->isSystem($A))$jl[]=$A;else$I[]=$A;}if($jl)$I[lang(8,'')]=$jl;return$I;}function
html_select($A,array$B,$Y="",$b="",$Lf=""){static$Gf=0;$Jf="";if(!$Lf&&substr($B[""],0,1)=="("){$Gf++;$Lf="label-$Gf";$Jf="<option value='' id='$Lf'>".h($B[""]);unset($B[""]);}return"<select name='".h($A)."'".($Lf?" aria-labelledby='$Lf'":"")."$b>".$Jf.optionlist($B,$Y)."</select>";}function
html_radios($A,array$B,$Y="",$nk=""){$I="";foreach($B
as$v=>$X)$I
.="<label><input type='radio' name='".h($A)."' value='".h($v)."'".($v==$Y?" checked":"").">".h($X)."</label>$nk";return$I;}function
confirm($Cg=""){return
on('click','confirmClick',$Cg?:lang(9));}function
print_fieldset($r,$Vf,$Sm=false){echo"<fieldset><legend id='legend-$r'>","<a href='#fieldset-$r' class='toggle'>$Vf</a>","</legend>","<div id='fieldset-$r'".($Sm?"":" class='hidden'").">\n";}function
bold($Ta,$pb=""){return($Ta?" class='active $pb'":($pb?" class='$pb'":""));}function
js_escape($R){return
str_replace("<","\\x3C",addcslashes($R,"\r\n'\\"));}function
js_escape_re($R){return
addcslashes(preg_quote($R,"/"),"\r\n");}function
pagination_href($D){return
remove_from_uri("page|next").($D?"&page=$D".($_GET["next"]!=""?"&next=".url_escape($_GET["next"]):""):"");}function
pagination($D,$Wb){return" ".($D==$Wb?($D?"<b>".($D+1)."</b>":$D+1):'<a href="'.h(pagination_href($D)).'">'.($D+1)."</a>");}function
hidden_fields(array$bj,array$Se=[],$Si=''){$I=false;foreach($bj
as$v=>$X){if(!in_array($v,$Se)){if(is_array($X))hidden_fields($X,[],$v);else{$I=true;echo
input_hidden(($Si?$Si."[$v]":$v),$X);}}}return$I;}function
hidden_fields_get(){echo(sid()?input_hidden(session_name(),session_id()):''),($_GET["ext"]?input_hidden("ext",$_GET["ext"]):""),(isset($_GET[DRIVER])?input_hidden(DRIVER,SERVER):""),input_hidden("username",$_GET["username"]);}function
on_upload_progress(&$wm){$wm=(ini_bool("session.upload_progress.enabled")&&ini_get("session.upload_progress.name")?rand_string():"");return($wm?on('submit','uploadProgress',ME."upload=$wm",SESSION_NAME."=$wm"):"");}function
file_input($b,$Ej=""){$pg="max_file_uploads";$qg=ini_get($pg);$vg="upload_max_filesize";$wg=ini_bytes($vg);$Oi=ini_bytes("post_max_size");if($Oi&&$Oi<$wg){$vg="post_max_size";$wg=$Oi;}$xg=ini_get($vg);return(ini_bool("file_uploads")?"<input type='file'$b".on('change','fileChange',(int)$qg,lang(10,"$pg = $qg"),$wg,lang(10,"$vg = $xg")).">$Ej":lang(11));}function
enum_input($V,$b,array$j,$Y,$Xc=""){preg_match_all("~".driver()->enumLength."~",$j["length"],$lg);$Si=($j["type"]=="enum"?"val-":"");$jb=(is_array($Y)?in_array("null",$Y):$Y===null);$I=($j["null"]&&$Si?"<label><input type='$V'$b value='null'".($jb?" checked":"")."><i>$Xc</i></label>":"");foreach($lg[0]as$X){$X=stripcslashes(idf_unescape($X));$jb=(is_array($Y)?in_array($Si.$X,$Y):$Y===$X);$I
.=" <label><input type='$V'$b value='".h($Si.$X)."'".($jb?' checked':'').'>'.h(adminer()->editVal($X,$j)).'</label>';}return$I;}function
input(array$j,$Y,$o,$Ia=false,$tm=false,$Lf=""){$A=h(bracket_escape($j["field"]));echo"<td class='function'>";$ed=driver()->enumLength($j);if($ed){$j["type"]="enum";$j["length"]=$ed;}$B=($j["type"]=="enum"||$j["type"]=="set");if(is_array($Y)&&!$o&&!$B)$o="json";$_f=($o=="json"||preg_match('~^jsonb?$~',$j["full_type"]));if($_f&&$Y!=''&&(JUSH!="pgsql"||$j["type"]!="json")&&(is_array($Y)||!$_POST["save"])){$Od=JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE;$Y=(is_array($Y)?json_encode($Y,$Od):json_encode_exact(json_decode_exact($Y),$Od));}$Dj=($tm&&is_identity_always($j));if($Dj&&!$_POST["save"])$o=null;$ee=(isset($_GET["select"])||$Dj?["orig"=>lang(12)]:[])+adminer()->editFunctions($j);$b=" name='fields[$A]".($B?"[]":"")."'".($Ia?" autofocus":"");$Kf=($Lf?" aria-labelledby='$Lf'":"");if(!$B)$b
.=$Kf;echo
driver()->unconvertFunction($j)." ";$S=$_GET["edit"]?:$_GET["select"];if($j["type"]=="enum")echo
h($ee[""])."<td>".adminer()->editInput($S,$j,$b,$Y);else{$te=(in_array($o,$ee)||isset($ee[$o]));$Nd=0;foreach($ee
as$v=>$X){if($v===""||!$X)break;$Nd++;}echo(count($ee)>1?"<select name='function[$A]'$Kf".on('change','functionChange').on_help_value('^SQL$').">".optionlist($ee,$o===null||$te?$o:"")."</select>":h(reset($ee)))."<td".($Nd&&count($ee)>1?on('input','skipOriginal',$Nd):"").">";$hf=adminer()->editInput($S,$j,$b,$Y);if($hf!="")echo$hf;elseif(preg_match('~bool~',$j["type"]))echo"<input type='hidden'$b value='0'>"."<input type='checkbox'".(preg_match('~^(1|t|true|y|yes|on)$~i',$Y)?" checked":"")."$b value='1'>";elseif($j["type"]=="set")echo
enum_input("checkbox",$b,$j,(is_string($Y)?explode(",",$Y):$Y));elseif(is_blob($j)&&ini_bool("file_uploads"))echo"<input type='file' name='fields-$A'$Kf>";elseif($_f)echo"<textarea$b cols='50' rows='12' class='jush-json'>\n".h($Y).'</textarea>';elseif(($Fl=preg_match('~text|lob|memo~i',$j["type"]))||preg_match("~\n~",$Y)){if($Fl&&JUSH!="sqlite")$b
.=" cols='50' rows='12'";else{$K=min(12,substr_count($Y,"\n")+1);$b
.=" cols='30' rows='$K'";}echo"<textarea$b>\n".h($Y).'</textarea>';}else{$jm=driver()->types();$hm=$jm[$j["type"]];$Aa=preg_match('~\[]~',$j["full_type"]);if($Aa)$yg=0;elseif(preg_match('~date|time|year~',$j["type"])){$Ri=($j["length"]==""&&JUSH=="pgsql"?6:$j["length"]);$Yd=(preg_match('~time~',$j["type"])&&preg_match('~^[1-9]\d*$~',$Ri)?$Ri+1:0);$yg=($hm?$hm+$Yd:0);}elseif(!preg_match('~int|vector~',$j["type"])&&preg_match('~^(\d+)(,(\d+))?$~',$j["length"],$_))$yg=(preg_match("~binary~",$j["type"])?2:1)*$_[1]+($_[3]?1:0)+($_[2]&&!$j["unsigned"]?1:0);else$yg=($hm?$hm+($j["unsigned"]?0:1):0);echo"<input".((!$te||$o==="")&&preg_match('~^'.int_type().'$~',$j["type"])&&!$Aa?" type='number'":"")." value='".h($Y)."'".($yg?" data-maxlength='$yg'":"").(preg_match('~char|binary~',$j["type"])&&$yg>20?" size='".($yg>99?60:40)."'":"")."$b>";}echo
adminer()->editHint($S,$j,$Y),(count($ee)>1?script("fire(qs('select', qsl('td').previousSibling), 'change');",""):"");}}function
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
search_tables($G,$Jh=""){$_GET["where"]=[["op"=>$Jh,"val"=>$G]];$mk="<ul>\n";foreach(table_status('',true)as$S=>$T){$A=adminer()->tableName($T);if(isset($T["Engine"])&&$A!=""&&(!$_POST["tables"]||in_array($S,$_POST["tables"]))){$H=connection()->query("SELECT".limit("1 FROM ".table($S)," WHERE ".implode(" AND ",adminer()->selectSearchProcess(fields($S),[],$T)),1));if(!$H||$H->fetch_row()){$Xi="<a href='".h(ME."select=".url_escape($S)."&where[0][op]=".url_escape($_GET["where"][0]["op"])."&where[0][val]=".url_escape($_GET["where"][0]["val"]))."'>$A</a>";echo"$mk<li>".($H?$Xi:"<p class='error'>$Xi: ".adminer()->error())."\n";$mk="";}}}echo($mk?"<p class='message'>".lang(19):"</ul>")."\n";}function
on_help($Fl,$Ak=0){return
on('mouseover','helpMouseover',$Fl,$Ak).on('mouseout','helpMouseout');}function
on_help_value($yj="",$Cj=""){return
on('mouseover','helpValueMouseover',$yj,$Cj).on('mouseout','helpMouseout');}function
edit_form($S,array$k,$J,$tm,$i='',$G='',$Jl=''){$pl=adminer()->tableName(table_status1($S,true));page_header(($tm?lang(20):lang(21)),$i,["select"=>[$S,$pl]],$pl);adminer()->editRowPrint($S,$k,$J,$tm,$G,$Jl);if($J===false){echo"<p class='error'>".lang(22)."\n";return;}echo"<form method='post' enctype='multipart/form-data' id='form'>\n";$Sc=false;$Ym=($tm&&!isset($_GET["select"])?where_columns($k):[]);$Jb=(count($Ym)!=count($k));if(!$Jb)$Ym=[];if(!$k)echo"<p class='error'>".lang(23)."\n";else{echo"<table class='layout nowrap'".on('keydown','editingKeydown').">\n";$Ia=!$_POST;$q=0;foreach($k
as$A=>$j){$Gf="label-field-".($q++);echo"<tr".($Ym[$A]?on('change','whereChange'):"")."><th id='$Gf'>".adminer()->fieldName($j);$h=idx($_GET["set"],bracket_escape($A));if($h===null){$h=$j["default"];if($j["type"]=="bit"&&preg_match("~^b'([01]*)'\$~",$h,$_j))$h=$_j[1];if(JUSH=="sql"&&preg_match('~binary~',$j["type"]))$h=bin2hex($h);}$Y=($J!==null?($j["type"]=="set"&&is_array($J[$A])?implode(",",$J[$A]):(is_bool($J[$A])?+$J[$A]:$J[$A])):(!$tm&&$j["auto_increment"]?"":(isset($_GET["select"])?false:$h)));if(!$_POST["save"]&&is_string($Y))$Y=adminer()->editVal($Y,$j);if(($tm&&!isset($j["privileges"]["update"]))||$j["generated"])echo"<td class='function'><td>".($J===null&&$j["generated"]&&is_string($Y)?"<code class='sql jush-".JUSH."'>".h($Y)."</code>":select_value($Y,'',$j,null));else{$Sc=true;$o=($_POST["save"]?idx($_POST["function"],bracket_escape($A),""):($tm&&preg_match('~^CURRENT_TIMESTAMP~i',$j["on_update"])?"now":($Y===false?null:($Y!==null?'':'NULL'))));if(!$_POST&&!$tm&&$Y==$j["default"]&&($j["default_sql"]||preg_match('~^[\w.]+\(~',$Y)))$o="SQL";if(preg_match("~time~",$j["type"])&&preg_match('~^CURRENT_TIMESTAMP~i',$Y)){$Y="";$o=(in_array("now",adminer()->editFunctions($j))?"now":"current_timestamp");}if(preg_match("~date~",$j["type"])&&preg_match('~^CURRENT_DATE~i',$Y)){$Y="";$o=(in_array("now",adminer()->editFunctions($j))?"now":"current_date");}if($j["type"]=="uuid"&&$Y=="uuid()"){$Y="";$o="uuid";}if($Ia!==false)$Ia=($j["auto_increment"]||$o=="now"||$o=="uuid"?null:true);input($j,$Y,$o,$Ia,$tm,$Gf);if($Ia)$Ia=false;}}if(driver()->primary!=""&&!fields($S))echo"<tr>"."<th><input name='field_keys[]'".on('input','fieldChange').">"."<td class='function'>".html_select("field_funs[]",adminer()->editFunctions(["null"=>isset($_GET["select"])]))."<td><input name='field_vals[]'>";echo"</table>\n";}echo"<p>\n";if($Sc){echo"<input type='submit' value='".lang(24)."'>\n";if(!isset($_GET["select"])&&$Jb){$wc=($Ym&&($i!=""||adminer()->error!="")?" disabled":"");echo"<input type='submit' name='insert' value='".($tm?lang(25):lang(26))."' title='Ctrl+Shift+Enter'$wc".($tm?on('click','ajaxForm',lang(27)):"").">\n";}}echo($tm?"<input type='submit' name='delete' value='".lang(28)."'".confirm().">\n":"");if(isset($_GET["select"]))hidden_fields(["check"=>(array)$_POST["check"],"clone"=>$_POST["clone"],"all"=>$_POST["all"]]);echo
input_hidden("referer",(isset($_POST["referer"])?$_POST["referer"]:$_SERVER["HTTP_REFERER"])),input_hidden("save",1),input_token(),"</form>\n";}function
repeat_pattern($Bi,$w){return
str_repeat("$Bi{0,65535}",$w/65535)."$Bi{0,".($w%65535)."}";}function
shorten_utf8($R,$w=80,$dl="",array$Ci=[]){if(!preg_match("(^(".repeat_pattern("[\t\r\n -\x{10FFFF}]",$w).")($)?)u",$R,$_))preg_match("(^(".repeat_pattern("[\t\r\n -~]",$w).")($)?)",$R,$_);$w=strlen(isset($_[2])?$_[1]:preg_replace('~\n[^\n]*\z~',"\n",$_[1]));return
highlight_matches($R,$Ci,$w).$dl.(isset($_[2])?"":"<i>…</i>");}function
highlight_matches($R,array$Ci,$w=null){if($w===null)$w=strlen($R);$I="";$F=0;if($Ci&&@preg_match_all("((?|".implode("|",$Ci)."))su",$R,$lg,PREG_OFFSET_CAPTURE)){foreach($lg[0]as$_){list($Fl,$P)=$_;if($Fl!=""&&$P<$w){$Zc=min($P+strlen($Fl),$w);$I
.=h(substr($R,$F,$P-$F))."<mark>".h(substr($R,$P,$Zc-$P))."</mark>";$F=$Zc;}}}return$I.h(substr($R,$F,$w-$F));}function
icon($Me,$A,$Le,$Ml,$b=""){return"<button ".($A?"type='submit' name='$A'":"draggable='true' tabindex='-1'")." title='".h($Ml)."' class='icon icon-$Me".($A?"":" jsonly")."'$b><span>$Le</span></button>";}function
copy_icon(){$Mb=lang(29);return"<a href='' class='jsonly icon-copy' title='$Mb'><span>$Mb</span></a>";}if(isset($_GET["file"])){if($_SERVER["HTTP_IF_MODIFIED_SINCE"]){header("HTTP/1.1 304 Not Modified");exit;}header("Expires: ".gmdate("D, d M Y H:i:s",time()+365*24*60*60)." GMT");header("Last-Modified: ".gmdate("D, d M Y H:i:s")." GMT");header("Cache-Control: immutable");ini_set("zlib.output_compression",'1');if($_GET["file"]=="default.css"){header("Content-Type: text/css; charset=utf-8");echo
decompress_string('!c,GViDp5/g%ep~AEOy$i:}]J]**rSogx(XrKKR@%:>!T"d:"RBCp5$7~ydI8dK/(w=5Q9eZ>v=cyi?,E<bn?JUn[VW9Q)ljh#JbanVQaGce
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
]<_Ij`r#,xlm2N*TYqdJ`5P~1$EP@%(AlTTrvD`M?Te=]KA1Pr?J5W2_kOL6._e7@n``f=Jhm]6E4{_GUN^v?wR%l,?4_Ac7,6kH9=e8-]/.&]grkpJ{E)hPm`qRsNaZK"mpFBV-4lS^)4W7x!8htQ#Q_-!Z=?KT:0X{X,m}=lHWdgSVR!Ly3b9EFZbI:PilQ~Q#mlFlZ4EU[(B/XG>iloFEL)s]k!;[:1.~YwDX:%<GP5`HuJB7Z
2Thb3V>$HdccF8OZ!E!-;A=|Tvx|v3^3)j*r(w*?iIyQPy/5Q,s[Hlibp,f"P#f5<6Ad5[388{K1,r&re`niu"X["hvP<j4Mp:DSq*C_Vv,Z*5dRStFb8W-;aIHV*5C+,$ETBEx?K=F?a3;zFMTzB=ODZwS&j#w+Ki>8#7o#%A[}!B`}li7"K,.iQcUxOsm
_{:p/%`&a(1%$4gAH*6y.Q?#f=i+fks)snz)SmkYn[tMD7BWiUSHvmUhFDcqiTU*
r`Gs#v=MZ^:7Hs/cq@9w<M.t%rp]9W(56p#t/nSz&xr,]p>n0Q}_uJg
Ko$V;tUZGci<c@/y`naXuI5yIY$EI[zv8gu80
dN#7)btFaK[;
,iy2mO[T7xP+K_Hri2nOflylv[rgtNZGI6yRq6qxaNiQp5;X.[eBg@Yn-@&K6RJ@aHAzP~K%LwDmneyBxQ59;Dyzv<t?eGudxcxaJYnUgMkWv}#PL6,jm|FXbmR{JE-%)IBE2)@)qFKY_GnOf,P`o43SBeaT4AV&r07HPapSairdHEhRy}!p5^#Fx3cJocdtXuqr7rx^5jo`]Xr>9ctuM)XXVvg^y$cXM~P"v{="m*n4IY*#yhf2d[Z>G5!s;!68_f;bj2emQU$YQ3/bkD&c,{d".vKTGvxr0*EX9z<3knGvy
*+-XfVM,Osg4GL`uHvh/R60g(H:G=BPR)$+@=rZHP}_-+6@4AS3*)SaDKAuRz(O(IcpVJWjjtPKduot+Z>d:^!f2&=Wx??0Iq{GH_@+c>4S;
m,YYWBRSg
e>nl[F,.VtBx[T5A6]r0xnmBWqAxsSFt0,WNA-.z&uZau7ssXl;7FqnuxA~V0H?x4]>/t@t63WI>*N`)CVxX:r<:-21!6W9A(h;(d`S-46kmw/*<yLJ=SlEVZ$ruK3I(qJlP*eaYOlW:,^gHj!=w-C5=uf(u8h7;#ho"hlR1O.%X.RhY(fl/]G6%+1X$S<Z=rUkKq
N>{SH%(tG3LG`V)#,(VT7i2.ODMp"s4tQO,.fWDkGCq0dtli3NrgL#}U=/FXH0/CoXgE6cGEg[)SmU[@)Pv#-)oVwC]C"a",38cxEZP
)7a>7M<$6HO
fx_gt0~bnsT)`stou`p!=kJBD_&MZ6XOcp-7H98E^p`82$Y2cIAcReosBu`G!m85z5J^Yb9kk)Hilx{Bup>fU_3uY6.j!6B?~Aa4%1w,VD2K})4FLspiCrE/aNhC~?k;hnJ,p_@AWS7pvMP>:XWcIsGuR_Dah+.e4ZkFf`*jq7n>?t"%[i0u<jNs@(0fp3Qef=#,11M4Y+tVllG/ev(Chc4od=Ovh+<p/i:t+`W1$P{=Z"yw>C
_rw@2+Bv+])dJSEN>;uf$h<vV1Oa2Hn.8Rg7ceV+xDm^b1HU2iKXly5Pq}8M%-?mMN3GpC<*>P0Tljmw/xe:/8$}n{s&B,:lbWlF3W[A5=cztE>Bf=cg!/N}?tq5j|y8ELN0tdp@HTqI^@w#).u9HEd4oe^j3(5OjTDDaFt8_w(>t
>jvv9rMUy55d>[]Ah?Sa&+uOal*on%[@_nj|85)OC*WaGF"cNUSCXgk",{0>r*4_
iB?t.W]a[vE5DI?86.h^Ct_$f3:R{t(DRGi=@ATgxe&95i$F)iWN<PnX?lKP#x!8AlZI<n`t$*bO?i5dpLL3!ehjZv*B
my=nU=u-,!XQ2sRcf+c#m;:o3:ZG-,>a*$EA`*(5;~ExV~gmFO$)sbkMLLl#f/.!!:&VS69OB<y"N0O)gOokJQKUoc_SMr5nlnOBH6=;LS/0BWggN,00G]wML|.Qq{KTVA?aq1o37KaL4[Xx=4Gze2#|i8+eVe#u*n%q3tgxl.<NB<+1n7_Fn1Sqnzeb=m[,gn&$xrNPH|oVk"Wqm?oXFOW"S+qrejC0?v+df"2hu4DqXtI{sI2%kO&tg%&wNxwD"Wo)*M_]JmvJ]`CndAy%^xnPanyylt^S)t.S7AL[]9o{fdX(QV2rfUUv>EmXKl4Qy>E:mP?ht4m@kOvy>zQ/+qnoN3]1x#(3*w`<ZKBB,%t-ZvQ<:6E"b!xqkHmPkwUV819[v8kog
hHQ=%(uIb/d.2NXTKz(P=p#0B[itWHTMV+K|
|wFeVDQlbHh:T)f*
]qb$!scH
bOx:vYB
1
m
`1@QISgDbl50+d@FP:PV5@u4XB6M2c~8Dudv!-=?@>~0C<!
&2+m{IfYz"ZXY5/
Gjz?>#r_-6xLbWhPsZ_y{3T"N(y%fKB[+7HY&"B');}elseif($_GET["file"]=="dark.css"){header("Content-Type: text/css; charset=utf-8");echo
decompress_string('&Osc+6/V>fj0U7wCm#g/qp1FAN4;YwKd:b(D3l.s2"&AUxY?COPq]x]GKUUfMY;#dS$d{)OQ8>xYO>v#l-kqv[p0]?3^wZ`Pz.n9XV0NvqOKWrnsG7u:9JRL#2R<10`I=a2w_r/kS+DJLZ#GXTBgVq_j14R4kNe_gt"V}7lI?K,$=!lNy2
Z
%U+WW6;F#qkb6DIxHyB+UE;Nxog+b83J,Oen<FgoAm#R6%!6eESi<gD"B=u#DM1qjP8"oc-3Wy2e];!;hux~4TMR)Y>wWioZi-A"1S?Vg%*"ZY91Rr^tn=M!.gVXCXD;cwA]KIkaw}.<fsiT/uj8A)7V7BS/$dZ0+8hDS4gbGpt@8y.nD.g`OwdBpRtG.C59umw?K0M)#<?p[mp`7,lX(S:``:Y>vZ]48|-=y@eELsT<p.M

{oZ$?D6W9cAf~,DC]W1hoCBFZ"$,Muk<T_@Uvx+3h_?<)roDu>SBGOAeFFXD[VVZ_&d>Q5p(Jx.)r6k4`<3-GMEDJ
lE5C&:Kh^+mDQ<@-HaYZv]52n@dU)hdB*@Mfj(Pa%,pbdwz(F#a0E1$kvM>J(ON
Fu@]nLoZrX)2[u@5+e:>X/r=D7onmm:5+<*_1t8.OD!:+>Y3!N#2.SG7qfZC{.[7cJPmPd>tqkz1@UnH$.r;uNOUAj3c!+MR%HPX{bM;n+fc.(?odHoExy4Z^0"Q4:!yHxS54b9,*uzu$S4=),_S<!=M_R@>As6iva:Gk:fWY-bwFN_2jU%12?)vjjjIt2gRq[^T(pbfrL]R%RY#JInR(o56Tis[;*ik:2+Jegsv`ux;
V<s#B+qSSn2.YANt,jun;R9@f@>`x,seB1AXMhv?y
LXebeh5qf"
`<3E}Zz!V7eL+glDP@
StngVV9<`[s+[u*<r2ma_|0vO8@Ir0gXi+nmx+^SI)14Y9kFk*9|P2]1M(9edYX/eiEN<oVFR;syo/#7x$kOVy@:G4aD9mQ$.273g$.P-vI,GW!}BhMf1NVgrQ-1^>SgIuNV');}elseif($_GET["file"]=="functions.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string(')`KbOh%Z51pK,ikTs?)"H;VD+4~+w<V,nH-t:Xqt5am3Hj}C4/q"mHf-35{ApvDW!sLlp,f$^fGl[yQ@rHBY4"
cAp~SC"P^{s!jP?egjW+GFGccZDwgk^NxzEU]lu*?LXyIz/tGFUV0@?fR
_lET6#l|j^a4KGsNkPG{k0RJ5yH*BQm)QbH?PhH4+Kj*9&McZ?:i1:0kfU0y6|7S&0T[&-d
ALJD&-nM3VsxghbQ=*Qw]PLG@f#aBjn(h`
o,8wN$(JDy@7!gE2y.pgcEdp$EjCM]ut~K<.q-.E--[<ridTV[ZH&d(1C,sW,k:U)Tp`]wb;z4}:&Y?O.dsE5%c/"b#y*0j9QS:urN4/F
tDV
`?&aig!n]_lxf"Soq
u@5YZX;@bQvDjHj=taXf1SRuHU&3O`eL`&5gJZZt4dADoa{^SElI%1qgvN+w?v5pHH@08[+A1Dn-&H?IqS]kikY13B,67W/jgU.4vi)F$?5Xar;)pvHhfht@OV(e$W-l]?N/Bb
x`v2h"`a%ug2/oD~h,TPGu3`K_4;L.y[(fjihuf0kPjRA-c`Tpugi>h+x_JXneMYMzgEM>cWH!q`v9G`tVjxN]sQOs#v.Q9uT_J
KS3(hj@fUaHI+d$$]EgPNagOOz"<l30k8YpOpF7Hc&,L-#Ro;A)s$&)_HF?LAUtv$Y#bu0J"/hS)"xD6EtwMtBruV`jGV[(`KVnro[,Y>j8We*V74--q#$S{
vc^Ra"i)#n#/
F#K18xgQW0EWDh@p(Sm<H}nZ+ia8#YY@s5!U5bWS,WW+txTL_Ihr7zp+E<^ircEU_-*/s
8P.Yl)19<<r,g~)m&|O.Mr#?VPX;_ZB]Re1AEC_Tt4D%$*)lX8AWO{`d>U_6Q(T;dNk!*pnv)vQ,U*^{[bV?"GcTkcVqP*
0/nfj7]UJe*PNA^3$`_Kg<((~Z0C*OpD"`k.t"]LwxS@-Zvy1C)G]S!
.T}I#5w%z#R,4amb>P1]0V)iC+#f~&|7_O.JEMvDjm%6cxu,mC
P+y}xIvmM#Wu7%!n3Z#@FeTWJpKp0c8OkBr@n]^M%_$*"bynJ>brad*r<&Ga$gfl%n(Afh-T8ynWLfbz0h
UB5N|d9JE0i^K>8EkKO_na$/1li9ta/$D5"3&dpswP:M.]HTzcnvAc/SXx+0hv%#%p,%WVUi_KC<#61RvX}0AdF,OVcT{lJ)%S4:Kv_
g(/$xqd%{IzT1V-0e.Kr}7cQ)O%7-VrUp]}-/#j)}a*D*3?KqF/7xy{1P#K+~;T<~o6,U"Hr[MS>q1i$@M2^KdA;D0%>$P6!%o145!Vv@3EKKd}$?n{>6[4ythmM?,":j1B&wFq#j
mP"J~:?WmTxjHmQ4E%5U_SF4c1oSW:[!`lH,0JgEF1GlPyvLLc=S!T%iDn/1{mwcv30_rx
!OgKB<8a&k_:3b5)5170h%=.MM)G:)+;i[FBg2kmgAE{<q9s)tH1yF&NA+sTq+iA=y[Q+o7g/OEV6V]6pOZ[0EAV]8h@qw9w
c2|TQ"%i50~BJQ5

9Yvl*+5hQsSo.Mr$y?_3[.T,1H8Vg*w;Y:<Dy[nsuVi-$-H<S2d6Uj2.Lgt?cA,ix]j7W?*CQ*$[ne!9H{"FxcHtQ`m+H*:8[(ku(yLP&Fmbf`dt-Ww?I{QICt.8cAZ<g(lxcTH.i[r0yYF?Q?L+<*$cDaN&(g75JZVkm(lH"}bCV9N_y([iL")L-RCV^$a0h[5H5d!e:<yk"ALSudyL+w>Q?K4F/aYA5`BJ@(plfJT@F1y2U
F>.Z(tKA%4"t8xY6AWkV$>"coz6I(kOZvg*mBw[Ikl<
Rb?WR`0o;nkAEAV
el^fK5*cJAf{"`)]oF
&7;Hqj"9SwM&Wxd!|hZlZ
>F0cODBRtN,$!<X(>Olq#:~A#5vt^LvlO6o-&vu6]V{)#oVwa$x@EBb?kfXQHyMJ_GB1L%IjGOEAj3m:LF"Zx%Fytk:"I,-rqmHUz.UJjeK+J"miI?h1O-+MIex>gJLrh?{5Qq{FZu(g&d7^kU6ym;P[cu2&:x=+!!MQ^1,o;[e7<iPbo3a4X9_+W,,"$nw;!a/2|_^p~sd5-j(S5,/yA22@MEpZv]Y7F<xsW_%=3x2Ph3V(m%yHb!TH<<}%pG=b#[~0C@;2+IyTu7DHkU!,C29BO7^,4R3.@X9A<FSo$Gtck3}BDxA?ACHx"C+_Oj7#GsaWe5j<RO7?F`wyDlib)]+&KUdj?ZMDrgg"|@#%"3>XrqK/sOwsn"oO>+WM?"!8@t)/)OKe/=SKuTJ[T:^t^.PQl[-<E*zyF*|PzUy6d10VyO}8C2rNIXVdPI
G%WSP(=vaZvdPE!T[~e[sy)-1YX)yhuh5%*)@Gej:%fsJ9)H:|gh5BrrK8C}r50@:ZFMm,J"v:<F`]WG#G"(u|YHXU8d0r:zY_0l5n`aF6C7t3S!TPf8Jephq@O>Vqi5I]+?L0!F_HHV<"8^JXOM[4"sMd_rZigL"lT+UcWSs-<m[4"y6afMMPG,">xNj"1awF3(:(Z>m3YDJRem"QjB6>
qt=iSqo>r0L]PIYd3w5_-2SOqq<e{dCW27;L
jvoRl%*nhtn:XOiF-3(@rhB~c$i$lEeVi5N]ASr137C~3>U;9de-?sPvRO8m!lYKU/"u.EcB2yS(()dN#e%4e^OY$@w]%Fq}T:hnFE[>^ELLty)0I&)&NTO?]"qSvTN/s;Go:p9UOA<v;M<P),aMM+9igy$Iud(SfH5b`5pY!O"#k_Cr7!$M#Y!FLNSx;|C9dZ11Mt#Y5?dOO0Io260^!4x^x`:NdY33o[080VfAp0+^e9nQh8qd;9Ah:SJ]U}%+@|9|=#!:pj$(DRIuIXKvvii4jaz$FaxBBIQJD|VOn`5d@6Uz"t%x,etXXLG(UEfR_snCWKVE6S=sQEJ_K.UuRCsGuo?;Dko;x/3hlTsbS[R3QRfRmwZY8H?^OwN1h^6|
-;@.auq#+IBPxpU$;G*6zHn"KOc9[w"w_>V<vF.G2nf/:Mqt4$>7a(.nC$R
9gHevjmTUX:86?2Vn$1d60)pGUg,aogAC=qVgm3hoaLM%>wmY,ecv&L,]t8eK%e<")f7kgfN:+w]8f8,z*VG~])muV?HJ.Bi/Z5rC<[l!IDQ=fn,YQ/:{Y)NkU2+[@wB6y(
z6|Q~Td-VF{!QC)0L
:e.QKY4Qk2^as]]]VOs$a_7pNGi[*vbT>9S8lLiQTkg42W1?pA`0O5z460
,z)coO>Wk|&|
7s4VV4^>q90,ur0%l[dE4M^f6q6U"F4[LYo3TcwdDil,5MFRX?)w=2DHo-UMT:%
FT>atO
>X+~[CdG_KG4ve4/E*D{fxXcq]FLoM%ZJ3=/oNFF=9<BuXTB5gA*RoFj6x,v%oH@lA@PC7(yvjU#A"Eg[n"dnFNUiqh]`5BT0gg>>efKkx8#Oj^k;}Re?T#eHqh<0jncO!sSqtj
I@Zh^V2b(Xl;rE61bmRs(vXj@+O;Xt#yQ)0%4H))CwYyd09oG*CbpA&?_[[Xg%,iONOL99P/lv-cBBt/<XhX#S)H%UXH
PA<nv
nC`Fo6(Mz,
c=5zmE/on2CC4aJlKD^c
z*phIY8M~>=Jf,TQ+f&+X$wv}o~/pWu
lpnyghM")n3:09$F)%%:sJ1*|-7?;DWRK?J3v
K<fdOfr$m=P&C:kq{!sR2>H88gWw$*q5jGzE5x1Q]RTH/i$81>S3jBGvhDl&
F<bsTBOmwD*|7-7vRgpKb<1,m2HaupU40*d!bkxbwyz!lWj!s{"5nb&B%/vpv-$GXI(B5,OG+w*W(rwlz!,z3pz#fUtWq>z!KGq}QIO<FjjxwF?$,sVaE@n3
@$2hg<Fk{4PFKag1p3{<W%;t{
9!]T<Q21
e~("z%F8<&xn3up:D-bP9*o#n8&]bkIo5BjT]vv<0&eT3/@$Tfs;&+^{-1R!jF&6EN-k
0T)>CVOt3?6t~TFIt1qW0Kn")*uZAd6;xNNC_Dl1Z$I0`jG5}&mlBUVvq&$*vg.r~>T.%ocbe;DZqhr?NnHQWYB)oRp2Iq`Gc&%[(+&#/UJU9[2#ZV2Z4uudsp)"Ne}s>-j5NcPlZp2D*WW0<CV_
x..y&IW,INMI1k1EE9T"tpwtC8+5>CtQK&^KV-3cpE^T5FnC>0
:/=1bp|1K,o1h@rKKCS<h)Ru,5^w7n3ci/u&]]3mf4e_JaPX"%/VgyZP*;7eFf^kt9s#t5bKh%{hEia4<7}YNl;Ul_<ZQJKqu)F4)$?:RTu9/x<hmCx-_/JU+s"@r?-,_GI7f3>"/&A^,*}#1>s!yc8>PiP*TXDZx=up%H2nbv:&gO<^2vWIR)%!1L?/0ALW0/LJ19z=;n?7pAZ8E<~/P`<c])
4fcW4Bxb=XkAnJ*
&-`hV?V8#>NFwi(k8m7=VJn=&K]v+VoL`~[NB{^jc<;nN;+XfH[6XzyC84SRi8W^B54bB2UUr?L(IQ5Uhf[b]:<{_^!1@e3_P
a-
C2;-$k5wpR[]c3<l8#BU"4;-j
]%i#k3}6-B:CCV(BQ#1)X*64>q+_*DtEO?d
&umbG!g7a!&V8vK@N)kkNcTYO(Xcmt&_.WiwWk{U,cg0Vd@)}1W
8DX-pQ2tqiW@#Qx^{$z:jwq;%,y9NfP#qw2`B02%VThi10]c4h/$KyKN,[6f%i>*iru$^JOtRcuC8#,%y98@T*cM)0`#wf.;9_J^W4^3p&8[A6KQ@B*
]d`
SpO;;%ZG=!J!jhq>,xk^~D.^0R2)yp"V$)F^3%SjpXAr4)W58NIPzCsb$RFv/m4$J&RvJ-om(!;#)9xKb#6.8Jc>QVxnq[>7yHVI9V3ieXLBImQ,#?k`O7i&XvoofdMlO!WM5eo<kLnN/a!jo%meq-p-9y5@T^3gI4VD$!jp*YTL.9RkYt1[}*ETJug0O-9nt&OO}Ew@}-UME->&%x%dUs{#,x3ZqbIoxLZ%S6ESfyiJf"]N8D-h,2>H<vpd=V4@z#sHX7/M|vo3n%s$4TuuuCC$}dE=.rQX"RLe[:q[VAF$G,)0q?9K|:mD0f(*zrz)9A$MPZ[:S27:$Q@O%$^*yPw.dQ]7E>
g>0q/hl)?AA
s#"rsq+JD0rnAZj=
#Voa)0C.S;rG]rM>k/@MJ>@8!Or1?[R[/<|tmV#C:!`*QBtNw1U
lD5b.F)4(`H7p:g
@5s"9`gRnnSXGB8!9<HWdhlX/4Wd"r~`
Qkk"J$(GpNfZJ:>k]klu,e`cK@70?]]5Ha3Yh^&yei^S6Vxa^tn5BiyvEq:xt"#
AW)jY`Vs@v9B"iJ.@^$`*j4ZcDu9K7I!Up)oon<Q&Fy62"6`%3i$3?6{5at&XL`]9hDY,;UMEJxy57p:C,xO7WmJ"$ue2Fuw:VK[^8mZ.zR_3r0sw=`e#p64*i5WKnGDXNnx+iDo.Olq]aX5c6$:6<SvB!kZBcGel-T2v?TR"qb3[MU~ZWRZ_rxU!d[HJp[s[W9g?I3*k0]u/"EHief6&&Kbqr
EHVCgm.Rmw;@RK9Z*X2&lRsu-vblv0DZIWD^;[h^5C@yXa)y]AK^
xZu%&5mv]~N($!90<U?3RMhk)Ro{:6j7<4VT5cHfWYBkB!MBc>A`lSZ7=*.C4P6KR`g{n"uPWHy4[SgLXx1elm9N]l<)2@NgFl9=^*[IEs!{5WvRnQV4-[?#9_Vk&f0be(*!i8q-L_k7sdBP;X"=eQp^Vs&f:}v(_fMy;$Z.M!I#)^dbMHX+cH:t$KjC>*kqisSn:l(ZYRV;x]&%!Juv]+8FrE_:9?s#&u#av:0IE43a$OTKbOwFUeQ#0Ho2eV+U>ez$x;>5H*Pi&^+jDumN+wV-Bi`-FvlDO]K#
w$C:o(gh]xgnp<xjYh1h>&g>t_o/iiD%
&#rWwhmoUO[../op)n`.Q[%=&(d%2BI;t#uG2?&6:]gHB)IZU1:PB#,_5<L~%Wb7Pe,o2s/`)idwo,GEc6)HZ(V*kx5s::TJgE^%(>K@"}wfHl@;@vNXFBF9gGDFkEmBY9HfJdX"2mM&
D.H=|7qN`o$n,i(P~rb([Vdi218OZ]b3a99-CBwcsdB$+:f,Fko7.+PNNm+uWg;dV@rb`AIm{R5wW&*whLl+S+-/L^Oe9
W>dpl"|-"SN=">F;.YDQo6`:J$N;M?S^W6M;7+J`/W!GXxBqmO=1??8SN(iZ~qj8yDzRH
Bb[4bdVcSFYD]2_f+`<I8II$kjeM4_7Upr<ug%5HjG()_/1u$,P1fZ[#>ysC@m9^tP/r0w^,#_Y/C(InKPKEpLngPI,`H_Gu"S&czq@[~@0:b(i)3cDS=d"k]aRCBa?#6:k^{a#U^R"HTbog1nF4,+G_Jac^g7ql|K|$RS@:f&<iI%YUwiN43`NBdQ2rg)YtYN0tjAU>P%mds)s2UxD[-&lm]GXG!o&1^=@%n_f/CaL"LUsB9+$i/71C~L}rCR}-U)AT~a%t"yp@|IKfEw(Q"U@<Xm[9v&QLmf+tqj7:f##6ATt,Fi:Z>L^Z"tWC"D9
2Qzxhga,jY^K1P},PoU?7)&]FFlPs"p/9G6?!of-mu2hV""8]w>i|!`=Wn-cclcEMESVP,~L>8X9Bd9eT4ua&a]-GG>)M=qVU:m`}4x-iTKaS&?%!>XNslD6eX90B45kV?*GLBv`:>Y^&hgOUY(4+CK/,0*:l_oa>(cN)C`fxB8o5Uaunw]w.#A2BWB*nD2E@W2[|/53
]!-Nj"^*X@FH#S;ka)fWJ&Q"5lL8!{&vqA(2BMA<5eM$b^jVn^S@$F/[pSqAFeelaJ9y65D{0WjI5|WSA&<|!@Ha#6j&:S;WOU!F0Re%?DQJDNT4x?#yX
/Rv_
ue.ksU#bm&x*<C^X)]N(tYt8/WPR(SC]9hm/C/tV>;khEv/$Ut
FO#Qn!"9
1<
-^9[)^u>xq[XO,f7<qdc+0Z<)oA
D4g4^rvW?e@=c;8D`Lj*G?U/_Gm~K^6{0lSq0*uE^",?DNe#k3Cv3X#{r&41MAxtP(N?KGxNYkXy"mdH"1<Ijc?EDh&ou,G38iG(pv+++tG*niQKvjowb/KdPZTLCB_]$BZjLTh#1g)d+u1FVYC@ZPP3N^lv4K?B@cKX4i%xi3!t(S"oL?Y0@_9c3va>l(hIeM]`t.[X/)9xddm{qm@Z)p7f$*QKd`;TS#doqRwd;FN7-EdhmtMsS60GEjR2VEKE<jg.]{M^@k;S>"8%lLpOMOT?)zHu&1I@t`n2Oaisom7}=oO<vRi6D.b=32,/d-;u!OK3x.wY.VCH)U0.lR!N<b1JE-Z<QfGYj/[/mFTXoax!_(=j+sW7b1_t0F2M):HF>cenwKRx0iIwfo<b`?A-Fj=Nd-Zhg//V_m*)jXxL_3%+<<Ky8zixX^om>OMg&$
UtNaoh,r9T?;Xs<oxKog~WFxhld;*SqSomK7(+7&<wFI?r!2GSvx"f+uL6
("PF9PA`fRCK+,_CEN$:2H9.f;KAk=mAo4yY5~R,,jOx1<.:PbLRTsSX0LJ{eLRd@G#AZoYj70kJA$2r8=tH]bnigwA^GSRIxJKmFE%e-<t.Ot
@Dji-@c+fY)vbDZ1HF+4O
;-Yu!>@9XnCx+>:E_LeeN#Fp5U90!+l&F85S&AHQoPk$>;7a/Vf[lCO1RbA&H5r&,:H.-8.mu1e+<jw,pk,VW14kdhZ5?xl:[;R!>B852[dJ[um[SUt3elvGz,3&1t
bFN%(
qci>!yI[>i&[o)RHr->fqzLB.We7[}9r3~r8nR&zLu6,w,kQXn5d_+>$[
.Ib2pUgo6gJi<2m/Mf*y/8UCn{7V,b^R?.0H_>R(XMvebLmV:f")B{SwX7]ZWAdU-I2tXSBidj&w[`Agk2njP|#IHcZ%:zyU;f(9Ws$|(Y));(+U#j6Fvs
i8DhM(U^xh/EZ@nfyY0s=
/YM#^8*q%ZFDr]`Wweu`o
B]PlgD6=ZZK>eO1-=@qnNozA4
]jWkV3,#H:0m#6
N1(NU.qJ1
8vawLd
?N4yya-`+dAXxYX>L/2#;k9r~)O*J6I-*rJiP:2^Q
pAQZ/"`.Z;vt92B!W9M-;5@-M4jZ}V]o{E}tpGgG1J"ByvJ5W8B1&VHhQ7YeznWw
o%5|i>-[:Af!7k-qI(6&DKEKyTkKMCf/<F9?4$OG
A)ET1Zyu[^N>8c;?mwk]S,v&wUt&WZ+(|9?nA"_ne)CeF1@YEcWK1_T`B!{:@?^][)PIC.0@?PYm|
hBj%gI_(^-!#K//_zk!iAuewMY(n0KF,([eN}aY,TnpFzAVk~MEsJglDWYx*-S]it,_ys9$tLfZ54!oop`XtyHaHGDrb-"Px0qN(lg(W:tV^_f*j{6{;W+@&7t*ozg;:1+/g2!"Aza#[s=xG4w<L,
2({lr1y+KH39<K81k0_8$)HK`Fg8eOk,{9XI`k2jz:|lEBe$lL!9m#%un-e=[VE[Q@CGZkh`mFw3HHr4_@U
]0k"_NLa-eyNV#VH8C6rU(4_,7AynXuMph~q3,kYoXR2v>;oY`:B[7O[[.H[C,e(;FsPB?LPb;McNvA.
_h8Q$D4uU/hT
#6|/_LNj?VsX.0LuEX.(.r%aLl/+[PQrk4o1n0nfMrc%!4%wGDuH0Ml#LZQjRk+,K)Qp]bm>^=D$8R<VD5([QQ_pC+r!`]L@0X$)C.x&<Ic",nsV|4fSwY)&+QAuRCVC[NOvCpfaw2ra+l<[ZX$=_MMUD0JJ{i4Tzt=]!hF7h9vL]IYi!r[;=<<HyYq.*%_d`)tqQn!J5_%Z]<4*O.a,YvQ?[9TO1H/&VJPZ1#3Wmyc*(IAGqfV^O]-/2!hEHZ>yG@yp_t4pT`9`df16}XYm@h1x[my4~*&6Q3vjl&O_.q7E87^s*mgIx^$VM]p*!x%:BmUy%jcnoxEjXw|4+>cN)OBnA_vt3D@dFZ"KxP`R3ieh?rmC][p]%t-LzseskVzh~Uj&_ZRk_lumQ;nYb<Z`!.J9@dn,mGl]y_}`i(P@XB&22ZbM]-{GKx^a$]>&`@Qp6Ezb#G`wGK#i!IJX&-5Z$u2?/xioGv&=-]<j/WjYKAsJbFB@[E+.{JD`R7+`MX9>`>@2hw!8k$M/?ha4.NPIFRCm_e#F$,{Hs7`yF+Do#lcuzw9.tcF^4#=&[fO:9@,Se%=6fMBaZkP<S3}"Ai111N:y)p.dimkhC+s;=e+$ZJ3^XIqw97Jk5TWbey$pF8%2
RQk(F|p[GBa,J-+RcEG^`G3^RO@|AunT2
s`fqOK,S%<H]<tn3c=d:N}[iX0+
PlHfLH;NrJ_w//7H#m"z_bUj=$8gY;"
X)l&7ob{-au<(6s,=8vB^4c):jRo]G#uCa%~MZOsY0#Vbj&pS"^E$eIB`z]DO!c:Yk?M!43#i3&Oct2:L=`cv_pOIY4F#O(5C-BxDRqnsq;/fQc-Q;lZA_kVCsL=;,?fQE1qB{e$]EJX1iva0>G4XAKqJqRFF!0sb7eYky+/F%yNj->ez(o|,44<$Plif*w2d|R>a9-`8=%/g~64/D+2RBog<Sr}s`t{Y~yq2/Q+
Jbb@4y
JOc>
XHFk.,S/KP|<y7=ml.Lh"RxS.+RLK0}@-+.vv+{=ksBauC(P;231t@uIbl_*cY.j:P#-1Y@)Lce:kJ[P/%q_0[D@LIADX?N_{,8$!w`d6&=H(XQP<Ix::R&>~Z96DP42tZoSQlwb1Yltz]yG
FZv!:g?r3@w1f=K4C`**2=1`<ALFA,m`Ul`pSlOF2DqrG:1kW$7_F3+
-S%I`{Ddt=MS9;GR+@)xlwyyTVR?Ymcq-#X(G]e%,cOas<A-%6[Qk*G~EZ%c^8Fun$@?D9i%RSH:"9h8L,Qwe0h?&DHCV_2gJ<P;UQ-5riX0+iX#Wm?O%m=~ZSU|kM..H>*K$I[>J|)M;Uq7KaSlldF89U$>eOmO5Kb.m|e<`sk=b=(eK&.J&zCC-Jl)?hOQ<h-C-D9?`Tr~
|]P^[vJI1U7$h6j%"/d@Qh^&>3@5Ex+6Y:~<%2]MeBy:fG~&13+U=)6bN@a]+=gvS)hH}yx%~N%P#tcM3d|&bdaL8Tp80
L:d"@&Nx}7[uTj=NHJo!^x2/QlNIhrM@OI[(?,G)=XtLk9&.0)^M-x79ymRJ8%
ocU]F0)=R-R>Y05]WhTdeYp6!zUi2f-oSd!4Y-4pD(GXD<EeP!u?J[WsUmF*PjG:x0=X,;kGL;<FfAujY/f~!GLq
$O9&!j7E]?"1?8GT/1nsLxxqlsTh[r1=7t#VyCfT}jIn"Uv:=5KF)X=S4pgFoNd2r>{,5]tC,(3+V$K>NAR7irYwH_Z7H.@yW:_(wmL
C-R][9F!eU)@u:,[60eb(24Q""["w
lSH*OG_&uBOu9H$Xt4XstpCxlbCwWX`eUBz-%T
,L`9nWe#:_msxHp^&fG^8L/5.8W5tUsG*w6`Q_>8,9p?p[O?8i5$"f
2j0D$i>*
Yzf~<t#
3qYqoPvxa4${B,T+;0gW#9:bhl2gd;eh`z!LuG5U)xqP0ERs=nyI+vE%J$Im3O]j7[0u_(Yyl%qHNf5QI{17-f"d7l^$n-Epd]5>xjI;?tNBH]0gQ3a*j/RP%d/MOE-&4L=-4&/{Dx[^jQRswR$oQ1KZ&o7BZ:,1-K-iu!O(^Kud>ouQ4&3:.`VCGU?g[)NjQQ.>u7V+YJLsXYz(lF^q:0v.E^@ksi8O8uK-?"K}p5
!y.@OZ<53sUpw+1$?
y+cuAdAVgd"jBeR2J9-WY4X.eKW62%#@L(@$7mPF?H^IVYk#{99
zRhN+GH#;=4b0][daYf/q<Z:@Y}>4g7Am`>/*KmxZ@~bS_:tdlbf9uF9%9D*!YnqX0
%5@+2K>{W=-zf#UHY+SEQ%nh`#m)A!JqO=PQ`tH+5?5A"L-f#rYXmPliXRe(3gQwK!(GWq!
ZMPF4H.GbIG^)NWK6()H[ChG:(TmuHQM4L[Xmzx
:.swi"e+`s!+WwJr&oragz>I5[:g_m.U2vgF`E>V5k[lvzHa:=Qi5Z>H>pa<HG2U6wG)Tr,mygw4h2Y:kW5eTrV>5>_7=#+dOI=L&h%/[U^FDNv>lYnS?BH5]N6%OaqMn&[NZ@6>cpE`@qhyY1jp?Fmxg73CjSsacMkl@"HM]F+BLno~.Qt>RK0RHa3Ek7TshG)~9u<&D7FaRiZL]p:lc{]:.?8mWrIw]
RN*L)<H$>{T9XLjHyF8XHDWZb#$5j-`VH"g2ZH8Zi+H7+b4h!7.c%-Il4S&"ev]!X5Ig>
sE)i5zmBb<1b&|Xa8pjht>-|E8Ln2=g0<sG>I#1%9nC<9DLa5F=h54nJVGNgq8*z4pWH]@DX"pyS<4.W"kO..79_<qFG8iR<y$:f1Vj<#}7Tw5k6[GXWd`d,yxFO$a/rcQU,.%<<KA,[aBNi9u2VWc/]wmZerOr/[TuZKtFfDtR<x}3<s<Px,?a,Wi!h8v^^!0c/(26m<z#T537)DvE|a
!oUzlVFC/c8FyANLG}:d
K!Y?U-O&)e1sl9!<yS~Y)--[[qF]G_4;-AONus8U{^t*=!,+ap2?pZ"=Q(l8A/wbd*e,>?ZG]*}K!QX;&8.I.yWt~:^JNip*.
sa~hN;t*T(p`6+dZ!JW.zep%^=rs
jPZoex(ws~;O8]40rz*t66(^CSXq6I^+2Ub1_jaS?+Dzc.b}H:@mi,d!qpam2XE!QX5bRjC=c&4AE*@C^Ht<OioV59SO]}tm.Hjp#qO^B_KKav`}bbW$u)G@Pal;z)fZxSXsn]Xzj?xYJ/P4$qG7VsNey$_U+Lfp"XSBqcm.Lv"[e^qOCX,nusIJ
xI^e@7^wbsRni4S"od&@xmy`v8FQR)jp=*6Qm+cgR.z
;5#fk:goB)Y$Wesp}Ez!@OuH(ry8g;sannX?,]"d[NQWk+T@6B0I^Ij[]/~[ZiNlAwUn=eY6;f[EUL:tycLm}dH^TJU,KNgM|Hb)&Tcls-@l
CfcKKNd_J`g+6+e$R)^<I?NU(EP^m8?M)MLo!SIgN91A(Wk(&0X]]_twwl
&A3`kOoc`^ffXKE4]%$bnQ]&Qu8M<q!$#H,8C1a4h[Z^hYGioHP*Y$xGEs@X:0{1RcZ@9Xm]IkdNA2VLTa:[Mm<J=wKV5M7=b
"WD5s9Fr`.>/4
<Rn(y0,A&#UcM,C]Or#D%bLHhu}Hz:d)Ob2Q]QQ_{kFC*N+1t$Sd?"e
N!b??G_L`Xig<Z#:BR6u36X"+T(x@M#O!
m&p3`SG%;UdLPHYH>C<_}s25h*V5
s&HcLO,_nl=.`0

/zfx3Fy)RSkw5h95S/"`1Kk]$BosA1436UNv9F!D.}UBr
m=T!mcfGrP/v9e+GV3N
8%5}S-OpDEyMIPqC^%@itn12m{e<b-qm!m#^G:V;kH,!L.aK6F`[4ernLtKE2B<0oK;YTM1GYP1acP$Ks-flFc1%lqx9nuX{ns$`T|<=EsM>4^r)r}V;BYTx)~-!qR+{p4Lg.uxG[aLZifXv!Ol(b&n|7C;.yr=~,-!,^O+?cNE94R4|@
Xtdms66
g-<|dBORJghg!Qcp6zFBybdI2?]D:Tfnj,w*
*<OY#qKf6drW&)`%oNskA,v7+w,4TS$oPeaQ{W8y8
aH)V-wa!QX"XiEG+5]
fkT.BxFu,%;.bSO@I(&rDf6N]xqf<3.fv{4e:6L!PSWU>=YGF.g~Zi(q]x8zG`sLVtCFT?BDw#3Xga13
uD5?~=6;fyh*3Iko!VGF>9oWT?K(hCpu
m@A!=-Fk@ixkx_AIgij-SXg-)WPIpaPb"iW!]>&f;_J{&/]S+7RNU:"FB`acF46$]RUkfleSL`E`?HSV09cXRUn$b]"Pm6n}i:vMm6cJLpq8Ih3AJBt!0e>!#X7m%pSz,8by;.4#Lo&L4Rap.ZIan#@dPZqXaCiGaK)kv:2&jgnirILgZMa+vDXwSIF#C!`qkUTlQxot;AP0>48lVL*g
JKnod7kobeM:VZq6X4rj&nwIm-;a#Oje,&/:TD+KqmjL(er*N0{8vFVU`/7Z]J8M=v!g[/w_zuirB(I0OO@9D.L<I*%bPF5Va"1)@Q@A2-od3+a=VrQ05cH]C&LByd"aV44f9d0&Np!tJg%uG2}&}-j>7*{=:8~,R34H|94R](Cq{*3Qzy,(r*X^DHQBQv}kDV]K7vS^Rv77rQo/(H>5S(4s)!9V5gZT!e-kUK0egWTb<,V(BZi@
wrjWqPvn-1_RUY/pE]#&
v77R{9?6+Snvl
s]ZPRB]ZI"Il6s)Ha9S"4LX]}qC#S!y"p/@e-#Ap@_2![J-Hr;?E?J[;/nevVJU;QC6re^D.i>SZxa6Zm(GJt,vfsw0M[Y!/1MfAw<HAUAMBkp!"O(_<p+E].9,P"0ljahH52qR.+F%S/1hB>t~pWQimS0}9$&Ht6/c^%-}tHG|tB<KpQTco+0dAo12>moN]H#Ts7!GuWFvGc,.rF6%PKA.NXtKiMx)b$@wl9qlxaP7oeMAnvE)G;J.IZZBgH]K+BQXdO"yZ)-ejD0KA.9aE"mxk^)($|&~v[N%A35Y?QtfeZ->rB={4"#]0#pVZC,ER1@B9._XM`Ij:TK$&4-:qnB[k!&rSGDsu?xd/BEn0jcoq.$;@S]m,U:3@;/.]iM+v]D4
iM->VL6%$y*T9j{]4lanOyhNH*~gQ!)S}v7

j!kAjBi(Q2Z^Y+?#CK
|]4EM6kA83MO1.xMb".Gos&Np0n]$HbVvM7;KUQoHco.>"W.-,HY@&yZ[n@Q<p=awtoloT:xI4wI_dvhz-:%mE_x
m3heMx
_3a]//wHK^Hycy%wWG*pr1|7zl{fJjJSO]49SQ$mc$HCn]L?x#`C.0Oa2C@(-Bs+.*8T^"]u0!0omHCF28XdJ;/8O605YTLr7R(Enku/-viV-Mstn&H_ZG*D{-3Le:I#:y8e%r2L6ny]X3y?iYS%g!
o1y$nY)."Qg:[P3@D4:]m<z!G0r~WpjY"3G>q9C=&FTix_XeD7Sa0}vU
>-Z7Q!>hs(:Ae_]=N%Wf/t_o{]f]5%ULqNrb~[5*Ffr:Npj2.p5L}pr7KwWP_^svU(4GyT.34x989t?ed
C5-DN9]2;m
KILsvbIQ"r*=?;s~VOci++vvuAjU3aVLy*3u`}n{#leF_G[30.YA;L@YR~ZWbjy>+#XbRerofYnTTh<Y3IHW15$oY8xn2((?qoynIqdJ2FcIDUX5UCu0x`/dcI`"5G9zv=ZY,nDEqq4F2Oi^DFew*C$fX!u"@<"h4vl_oQmSsLw}<}kQJ#m.N}SVKVlqj;TiH"^`NW)8Ac*5HWbb[!=ChQT_R>Mm,4Ax]:%p^}m)p_ctF]@FkTMH5Lk*DWcr%#siRG%"U~/TX]d?D-BBbBrh6_2gt`"+HyTQ+j`/R(V>^Z8LT0CXVbl!H6.TrFh}5AYC=#v>DkLf(E6)qv2x:TDHbGrHJAg>Rvj?lLB<Q+3%s+L`Dog%]ED3PGx(v&f7]8Y)%F72r6F"=!c(,dHP5#,jkQH8)j"l7M2,q5VY2C`crq9icLy`g`N-4qAc/^_)1S+[2j).wo?Pl1<AP:HzQV!~La^q"d:=&=^rl,k&Q]Yr2dH]BrU_7z*6w^d1S/]:o,[Db"N[Ze2x
.E=2Q]0:S%O5wU$nxl*?==@Nal;m7i]-$x_"`4og?srwT$#d$ns^?$Jm/y>LUxcJ<[H"Ab@gw?DNQu$_{MO"Qpe^8X9.3l`>kqFeW26fPW5<l*y2{ct!OH6%zE`#6a5*`I1eTZG,60]jXfkq*/;Y~3i
mqI.WK:.;6E`k,l`&QsEmtH=3S<+mKCo0W?>mO,sy]nj9dg(_8T9&X}!S?;wGo]to&w[w
SL,]jx.Jtm2:KoPfvWrDZn")o!]d"^ZpU(hb+$L^="W:9Z>([QJfCx87(_?jT-em&YSw1QJjv=I3}YPfuW<h}.Nj]M=D+<>RJE49~A&+aSAW!]-&ml_r[)-xI%Bhyt0q9t<5(F1Y)1EXt4lj]p(bCA8V;Gf]p(%N0.zC-"qLfp%,HIfn(lN:OPm,c
._LVTfU]43TH?Z@6Qv
+8(3vaqX[LpTAMS*+[Wuw^KQ39fi[jWM,/(G([s+w)GtD$dF@>0bY-JjyO>zE,1DU7WGk[JeA1lDLYcRB$<}Bqctf~VVM$0Jf-#4TMws.neIp61+jUa2;ZE9L+ug<by<<eQ^sq`/o<Kt8#@=4|mUT[sbae[)+6wwVpGbOxg7[m9S]"A$:T6`qptzliKJS+=iYVk$IGx)=-4~Z`sdl=fU=3o:(gdbHb%7RPnGu1BHxzvMl`+p>"Z_^_KOG`^:
hi_Nbu}C9FXp)ae0&UGp5jt6AQk@m<?n<"Tpm[B]$Sg!Thr,|=qSzitkr/P8`f?^I)&A%$>uNc&w1;tbONHB4>.Y4!(`=idf
evR"nRQ4axSNdLa#SL?q!?(F2
0NJ.=eGa7IZ3cq3{C|%fXjk4IbdVr#b}+/THrzVA)y5Eev^k!2&rf"Ow5E)"U[;J?ec*q;I-5xn)FU:qPhJt@.&-@+Spt$9^*/(Q5AB4G=ok&l&reXnsw^rbIdu[G4jtV*Vk%eLL,
+@ik,)[w2ll3B?UxEGHvAs-yjfhMenn[SLblub>V[<yPB3VO3FLk9z8zvj>1#a
!bdBAyV6|9C2-lABFXWwO<PYKY/>(fj!cQJ,4@*f%,^A^gr@w5(4-9y@]UBaxd$IH[{J7^D,{^j6AA2y[K_`Wi#m)wpYx`*k=t&+vV4s~n=]AIn$(,fs&Q&i5f!oN7zrg"yALOa2MN,u,f0K#"}YI@fgU,
/ZsRbHl&us96<R
o`5J[h>_x531:biCc5L`9H@7/CB^,4$"+FVRhU1wK,)dJ;!hWW([:Q~Mc-(N_/W?w=5jML}+A:r09B5E)QV_3w:()pxI=CIHp,%]jfs]ya5>+]ENLp%D:Fx>`c?(a$rE1!a3
r2%qnJ/J9$*zK3ggtqdNF$rt4SBL!,(TO~ubVScLjhccDA(@[7F9]4*Bb.0+`wy.R=Ij4;0H
KWN$cXBO!cYH$-A#]Y0nI&UX
);5mc*;U,2D0-Y
KpNsDEWQe/2q-&>yAZmNY3K.~o{]#V`FQ2yQmPUoVvh2#7(H[=/=mY~ls0o@gHlkluv5Ptqo2OsS)f[Hy-JI[,qOPt0oXM?<":Emgw<Nxt,+NHB7zUrL.0<><o6i`k4,"#kO/5#o?=:-PW:u{2dn._,U.,)dwil9?afs4Xq<|T!LoC=S&n[q&v.+4"LYimRjIYaCuLQ:=Ur(,b^]D6!NJ2nIZf=g])h?2>V]/I<q-hh`F`8.>/0nmvjAl(rbrA^e
yLMb#TElIVW_Z,Ex$SX8CTIMN`QPaKtV0QYXy>$F6.b.W#$WPCN@&^`StY;
,r!_TtAg,.!Wr^t:4|$NP@F>JHeG*@ndTcSOMcu6,&&!m126ZkAb,(C;x.8:+e`0kR3!+<K_YKY9_K-|k]#0;6-U^u1_gV?[#Lt4%Iq-C)x-,EHCX&4p,sLRv2RdpPG6y`;)/EG&6n*{b<wC_%+"yAhs!5E"+:2,%/mxKN
nt5ITo>$GV`(9HYVff)e2g5T%8`RCXi=t.?W{VNOaUCoY*R*O>?2liyc%_,m)*$]NNY2+(R<x=wMF`8&]yGS5
vpE&,9MaLdGw"w_@;Cg9VuLS;[Nj=NCQ$!%)iCUX0-Fbz*]FIbS*h`//u;H(#0Mdi!1"RJ7V4OQJ^Vw*s^3?!
5&^&!/GEE8A!R,<Sm*{Dvv`_R?yn#>=<m(J>=#f-8TgnA*`!bqpf{O-oi#qwC$2)6;Hc+m"l9*#B_Jt>jE`)0W[J,EH3F
BYy;A"jQ"f8"=5p,nK`_T.w-4%~DuS8>l"h+.NQHW=o!|
}0.`@srKf#Xfjocf?A8^=
~(4C.9[C~5rJ7TlR`rRN1_0m-1F(PTgIKQAaPkOXtZCX66C"jy5F]8N9{EOyNd*y,OS#Z[urNt
8r`(]Xa
3<hN-M0Nm9+P"ESy,I=Ogc"!#r5!r^CBRKv%owq.<%F!ngR``4AW:.)4+?UY$73Y4Ba+dL>eaCNxkt
W[Nxe:(kT?Q?C^S)HVz[1LfxKM[1lGa4+m9K:C<cjP{8bfJ/0=vPk=v;BZH]*A}e>!XDKUHh&%gip[42"ln3"DeTc.<#+8jZmAh1nGPT6r%p:pFyE#m-<,ekM]{ju=#:!JkO&psW^vH:6x>Ifc+S_?B->spUT1ZGKv+ath^n&[9i_Gohdy&]fPbyG#v!$vyX%r=[GTG2x>1Q>_>dp[fdbDn_lq&TK(1mw4>(]GzeGPY>fyEx{=o=S$<+[y4RbRnig>wt;[vIYN1"JCPA8e#,B<L6
_c8r.)kl&_lOe&qOZY4.jSPh!2vWv3BpSaes]LR}S)L}fP
xF>G>T?85t8GB.5G8QU)-
*5yp4,oCjg0o0*J_54b3fxBxQcg4ufNxRPCadgTW1m6Q:S%]y0=Ny=@>;sUaN6RKEod28WtoxCzTV[{$q^:u;v0AO[>QYQ+>>LB`ApE/cO
HBJ07#nez#jie)#lJ8]"Ji`xj6wB+!S_qT=$"PyZ_8)|VFlhy8KAg^XADRh[]YElZVXAz&L`');}elseif($_GET["file"]=="jush.js"){header("Content-Type: text/javascript; charset=utf-8");echo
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
Ah@62ejtRf)GfxCebyiTt$!s#eHtX');}exit;}if(preg_match('~^/[-\w.]~',$_SERVER["HTTP_X_FORWARDED_PREFIX"]))$_SERVER["REQUEST_URI"]=$_SERVER["HTTP_X_FORWARDED_PREFIX"].$_SERVER["REQUEST_URI"];define('Adminer\HTTPS',($_SERVER["HTTPS"]&&strcasecmp($_SERVER["HTTPS"],"off"))||ini_bool("session.cookie_secure"));ini_set("session.use_trans_sid",'0');ini_set("arg_separator.output","&");define('Adminer\SESSION_NAME',session_name());if(isset($_GET["upload"])){$dj=null;if(!defined("SID")&&$_COOKIE[SESSION_NAME]!=""){session_start();$dj=$_SESSION[ini_get("session.upload_progress.prefix").$_GET["upload"]];}header("Content-Type: application/json; charset=utf-8");echo
json_encode(isset($dj["bytes_processed"])?[$dj["bytes_processed"],$dj["content_length"]]:[]);exit;}if(session_status()==PHP_SESSION_NONE){session_cache_limiter("");session_name("adminer_sid");if(PHP_VERSION_ID>=70300)session_set_cookie_params(['lifetime'=>0,'path'=>cookie_path(),'domain'=>'','secure'=>HTTPS,'httponly'=>true,'samesite'=>'lax']);else
session_set_cookie_params(0,cookie_path()."; SameSite=lax","",HTTPS,true);session_start();}if(function_exists('set_time_limit'))set_time_limit(0);ini_set("precision",PHP_VERSION_ID>=70100?-1:16);function
lang($s,$uh=null){$_a=func_get_args();$_a[0]=Lang::$translations[$s]?:$s;return
call_user_func_array('Adminer\lang_format',$_a);}function
lang_format($Xl,$uh=null){if(is_array($Xl)){$F=($uh==1?0:(LANG=='cs'||LANG=='sk'?($uh&&$uh<5?1:2):(LANG=='fr'?(!$uh?0:1):(LANG=='pl'?($uh%10>1&&$uh%10<5&&$uh/10%10!=1?1:2):(LANG=='sl'?($uh%100==1?0:($uh%100==2?1:($uh%100==3||$uh%100==4?2:3))):(LANG=='lt'?($uh%10==1&&$uh%100!=11?0:($uh%10>1&&$uh/10%10!=1?1:2)):(LANG=='lv'?($uh%10==1&&$uh%100!=11?0:($uh?1:2)):(LANG=='ro'?(!$uh||($uh%100>0&&$uh%100<20)?1:2):(in_array(LANG,['bs','hr','ru','sr','uk'])?($uh%10==1&&$uh%100!=11?0:($uh%10>1&&$uh%10<5&&$uh/10%10!=1?1:2)):1)))))))));$Xl=$Xl[$F];}$Xl=str_replace("'",'’',$Xl);$_a=func_get_args();array_shift($_a);$Vd=str_replace("%d","%s",$Xl);if($Vd!=$Xl)$_a[0]=format_number($uh);return
vsprintf($Vd,$_a);}function
langs(){return['en'=>'English','id'=>'Bahasa Indonesia','ms'=>'Bahasa Melayu','bs'=>'Bosanski','ca'=>'Català','cs'=>'Čeština','da'=>'Dansk','de'=>'Deutsch','et'=>'Eesti','es'=>'Español','fr'=>'Français','gl'=>'Galego','hr'=>'Hrvatski','it'=>'Italiano','lv'=>'Latviešu','lt'=>'Lietuvių','ro'=>'Limba Română','hu'=>'Magyar','nl'=>'Nederlands','no'=>'Norsk','uz'=>'Oʻzbekcha','pl'=>'Polski','pt'=>'Português','pt-br'=>'Português (Brazil)','sk'=>'Slovenčina','sl'=>'Slovenski','fi'=>'Suomi','sv'=>'Svenska','vi'=>'Tiếng Việt','tr'=>'Türkçe','bg'=>'Български','el'=>'Ελληνικά','ru'=>'Русский','sr'=>'Српски','uk'=>'Українська','he'=>'עברית','ar'=>'العربية','fa'=>'فارسی','hi'=>'हिन्दी','bn'=>'বাংলা','ta'=>'த‌மிழ்','th'=>'ภาษาไทย','ka'=>'ქართული','ja'=>'日本語','zh'=>'简体中文','zh-tw'=>'繁體中文','ko'=>'한국어',];}function
switch_lang(){echo"<form method='post'>\n<div id='lang'>","<label>".lang(30).": ".html_select("lang",langs(),LANG,on('change','formSubmit'))."</label>"," <input type='submit' value='".lang(31)."' class='hidden'>\n",input_token(),"</div>\n</form>\n";}if(isset($_POST["lang"])&&verify_token()){cookie("adminer_lang",$_POST["lang"]);$_SESSION["lang"]=$_POST["lang"];redirect(remove_from_uri());}$ba="en";if(idx(langs(),$_COOKIE["adminer_lang"])){cookie("adminer_lang",$_COOKIE["adminer_lang"]);$ba=$_COOKIE["adminer_lang"];}elseif(idx(langs(),$_SESSION["lang"]))$ba=$_SESSION["lang"];else{$ha=[];preg_match_all('~([-a-z]+)(;q=([0-9.]+))?~',str_replace("_","-",strtolower($_SERVER["HTTP_ACCEPT_LANGUAGE"])),$lg,PREG_SET_ORDER);foreach($lg
as$_)$ha[$_[1]]=(isset($_[3])?$_[3]:1);arsort($ha);foreach($ha
as$v=>$ej){if(idx(langs(),$v)){$ba=$v;break;}$v=preg_replace('~-.*~','',$v);if(!isset($ha[$v])&&idx(langs(),$v)){$ba=$v;break;}}}define('Adminer\LANG',$ba);class
Lang{static$translations;}function
get_compressed($Nf){switch($Nf){case"en":return'*X/,-aPmTC"L?"s!
"Gc/6GjcM,^_Wdq82.AA5Mw;-tv>qD%?]?wa/MlZiPkQy-!K.eawO|W*.p:t11eVa7H#w(D?Sn`Ns|G%!lvJBkxNmKxRt}-~;G[>b3UVT]JDC;YV[!jPaD6{vn0y&Sa3xpC}0$UVp}T@$]Fh4c;%Y$l!+2.H_1m@RN=0%cUtQM8-S["YP#)1EPJ,%f*(3a-{Q%pictcgpIy~L]z"e.z)jmV=u@hjeN
K&*AP^2b=ipLUl<@K>a
q;j,tPvxI8q-y?:+|5(1<@M8*l*3V16Ni)E)Ly4D
U)%7*g2.9@lmFh.kq1rTJue`amt=$y@.S{q<3;,7Iz;DwG]`BX`L95m[tyhgA7erwA3m[]lt_J$o4qgPr7U01B_0+X1UY7GN^@m,QX?FLq/?2,N%y
c=OK
V14s+mn+Ib<vK`K!c[|vi4l*;,T-/3?Y6)&Js5%4bsdcS*6D@-bFoP*HnwIWi/4
/4-sHT6$YCm)*#0!r1b^ri!6T;aB]AZQ!ai#Oq):-cDMr5v$MgI!~jFk"r$]`yfD-/heB:!6_?Rw*;,=@EtLR[v+Ypye<${?|An6W!J&_w{
{19=*3AqvI?Vh]IZK^&p!?iH@G:`Y?]Z!)bHu)mbS`Y(:M71c3,2x)RaGLE`xI3:vS&ReYNCdEZbs<tVckp%%Squ:OED3w+3{r1E3QMp#S{9EJi8qy`5_P#L0GVdTjx>Qfo&7ACuNH(HRAY$4W8krQOQ;H31^&,IrOZoW%Nh+
[v!TH/$l+-Pf
]g<d_n4#l-vIA$#%>Zm>9;$O`!;]r]GvF=&;E}6~1A=9mMapUwtJI0&PH&?igZD`z(!]To$zJ/Hg`tQ77cL&&Aw|%SkK^
rXc&Q*_^34bEy8"?!XwUD{k$naE|Cs7U2SdgRRZy2x[xz#--<5wy$"w>9
[zGOV3nP!|-&Sw.D?4A}%R)69S`{Pw3:^e>-g_iO;jKM.ZPCyC@7H2Xy?M22))Vq2($l5o$%U*/qN:3V*wW$i;qwm-9|1JcOLd-,-I-,;W[!/lh:@<]AdL[}oy$b>l&A7<aHQp+(imETRhnZec!{&Js:a[`
730t;SYo1&4iuqh)#B=^o,6|Q~fDbLl]ttFg*hMc>o)sajk(6+3~X.(&l+>{4,r#AzDBe_c+sy^4ueDI;oRv<5IWNGH@sr$NIbcV4mGX(:oL?D@@nx*6]7Dwb5)dz(H}d~P-suGziRXL<=BBI1:tYU4I><r[G(#"X,>hy=2jj?ZxV&W5T~(`2d)pe-v
PM$#%z!mrfD=*sxHij+:EG.zNCLA+"[^ieGOcB"zMqB@fXnK&pWSq<2^p~=30Sn_3thMDJos-2[E9~_i9q"akgCd5?`]hkUmoZjpy!1rQ6Y9"f#I0[A%`TxWb,khk
xa1@kc2ETjKtWJ`#gsqYv=F]:TX~v$G#7>5,RhI(&}T@na;dT:
skoP$AV8;6@YDZ=g6i+aN]{VfP2P<0,&[EK5^W(&)`H@,rv.Toyw_i
X^tNWa%
pmOy??sV
9"66.BeXX,|k"XzHIZ}jOZS+RNF1Cw;0?s_UAE8&zVP/WFVH<;zL8kjZ#`1
QtCBt*8Hq]OIkX:O|c^22WouA)8dkrk2f)Ef;G[+KI_gVCY+snTaM0:.Q259#f8J!7x/,x[MgQxT|[k<vwnQ5,nW7B&VSpW&QM$Ps^oQr0bON[^eS_rl10JTPJk_BVb_|GO9.ZFX[Q.E}:F%P,j_/S$Z8^^(Jsa]Bb-E{ZwIb>ow!t#fmKli9Q^h)LN^$)FkGRFVNS<uK"@BFX_naN6^"gHi6Y`Pg
ZMhs,CN7;C:&SP$S}B"M@V0^3Dkbu>>#{fiUZ*RMG3g%Y*jF7`JnxtG/Jp&Ys9aU>I8Jj;b?diuF4D`D$podG5a
j"&tQx?YL2&"d(H9t5RdLV..w+<3)%5JT(3ifq#)S8r96d5wd4%0kY.S*lIZI4Fw5aW$*)QFyO94AHlo}A:UDR7D
4:8OfhW(;k;iDo:4l{W)gM;W]4;Yl6KxHkjphV_"xnb)lIQ489DS*<j3ZJ7Su!X3Sqm^ZD3~U;NHOilOHZ-3dz&H]^)v)Ts~;gC+6#H|]EG2-^0z;FUAV=KBK./(^]^?W<uQ4,=M8ikP?EDih>]Qj<L$2LO:OLY[AuBIcbQ8VZXIMOuue3ONNO3[Rk8`WRcvffBO_fHm=#Ko9gKO3>Qh4g1}0C?dU?w:Z|u_snAd/Nt%tH<Rrk&Cx,(9H.mOja!rnV>vphJj2mR.lTA},|@EKK)Nt]O5Mj:^l9L*i/1cTT>7Xk6-6F/r83q9aLeH`Gs~aEKug/N!fq,>qPmTJ27?aC/C/+wie+quCK@u;,jp0}@%m$ZsdqID[lbm6k?&vQG7]7/6)vT=$;b!(E3/!>P|cP$7]B,Z2Od&vPA=V)r,B$*%[!6J1t1]EJ/Mq5^+T.X|E9rP;I"`ZX*H2#mMJHS)k0d-I<VA*?8?JgpT6lgL,rqBr)Ke/ONAd4#MLF(7;[;vvn#gBI47"_6N[B3?Z)!4wCg2$H$N"lR8)XqOG@MP:{.[>58FqlrL5Zs^u:WZrP]DsUyQSOdgOiX8l6V("XhZ"}R-heo<wg4+aUC6/y6Cic6De~&ts*Z+cCA"2!uIY&c9rO7VBjoP^(RsxO1foM/
v/o#x6E21vIXMuy^tQ#)c`s#*K#9auHbPMga6pOeV,QjS1KGKg:gmELo*7QM7*HNc&$2abKGtO[8joMSCw;F`+1fvM,A/QFe0"TRyad>**7:O,t%swi<kF*x9@B*WBRH)ipHBln5dW
=B:_r;&4Fk`LS/Ll)]%?H,ZpkGDqo<8adjGcG"
g!_bZ`P0iO>87R3,cK]Z#+3"0Yu?!lv_Ad=QTIiTRv/<")@])9#8)jsX?Bv^Fv!UTDRD@WE~nKb8TokiJ+bEW9y$/Thn2ev)WVm&H/TRD7Ac<`S@%p+(>`#NT]yZMl5JKY6G^+0riV>(^ILy-yrBl
rNx>kJSQQN6J_;IcU]GNf~j"yQ[8t|eBWU="tfmI[ps.k*IhZ`!CE
X|$h';case"id":return'(Zu;Bcs+>&)krdk9C0G8;F?V2@T$tH7S7f<i%VS3NJ1A4U_>&mnxcn990/U]~U2[=@@@SP4K|)dcB]j;u.;)X/7ULpqmPVlm7MNL9[
u)@md/5{4;2kq.-l_{c~cQ/;*QJ*KGwDtG[n^$Cdt@Fpu|,wqqOMwqO=N|4Pxge5b37<ZA_m.
^$mTDDJ`d"eO+)e#)>vQ6B`exwlkX8N;L~q
Ncr@PiaFNC_^s_5@q~=j%nrcLZnE1c>4xGS`!>i
=x:5X]mYj
YY%AspLdh.-Jvl<Q+
il8Ii,1L_oX*14$"%-j$V|j1LMO=uY(~&i:=E]qx%46w8[2Vnj>|f}CF,r0.@dMg%-,/?~b-IPq.SDI-9C0/xV*Tb$r1G%Z%q/j1Grv?i?(3;}aKN1B@"%6~q<o8<v`=]msJFq&e?^gY,5fdGbp@)kqY[{Vmo5+mV:$V%x]ThLwn^/RbSo6mE@1}s^%6NwK_@r%sPFT.,C:HiT4L98]
DP?X,wZ9:N/?-8vYu>J&4!$A07js&>xVdVD|*eW=si"VW83?k~D|2OQwdoE(y>OMU%SK
OCLq8m2G=TZ2TJJhY"IW5!eW^xjN$&?rFX-p[yXEmR.S-"}R&oQ#^mfn>2g]Lc?sTC^"EASc^g}#}_pdx!>-OSJ^?6BNENRnDdmD
U)VYPQEg5>#)Z$Lp<H0H6SZ#);ckq2F;irt;"Bxs5FXYS5re84o1I9>>>-#s5^F|fY(qN19G];Nj+(dp,Yf8t42=>1o,NcyE)aYO5[U9p*&tp1(cj.E8erI<+arqP;S5:{1--AJ$oEoL85lrnncs9CZH::bXF,s_E+`G"37iH+9MSn]?K9nNCNtEc=HpFS[Y_^u=9wN=cBi&QFT2(`$K/<)wKep>&$3uiSU#5D1oN_tl*CNP^?cN#Jf5PzC[nR?t
YLF5elcekF.3dGyP{wI"%-By-5eLmWo4&i(fa.u-SG2(VSRmL/:7-:jg@H*v0uWEfh$B][Ve,i(/>HS(6V?r@5a2*k7Up4;U0*B9Fd<6ifrI/6I!abL(dPhmFQw8)VaGq90?g!#p
NKa^J6?(CL"Q$~sju-g<-`CcB$0b/@,%yfAy(mBq]}W,,=esSx5UK4lIgY4?UxJuWcLbM@]t1t;%p?s)^u;e;$lsqUG}f}LP#DqSf3Tyk%u(`wMb/Q*+UH3,UYx.4+af#$=Bo!^7Ui`{iBQGNSh6.}ij69Fv^"d*rAQ06dVUqN>
IQ3C(}.*oQe_K+&OJiFy"S>:g$`aDD9kBWR:@owZKqn(t~9M/G)@mAX66FyYxHwF
KPT9._]RSOe#]-C$%$r3BO_@g31p#65S)YuIC_0K`gov7XX<i!x$mD@w2/7d54X#0T:W2?&[1FXFA_5(9:[@_7WlK,ahss@(X`Y9"ncC4L``U$a.2L01Ff@?ntf3e-UAf,EfS>{I4]>ZbADpdox]cy|bti%FX,t..yyre,2V%_r8)DYWYf@SdAPQtsBHXSgVg&wP_N+CL2wuDZeVZ]NDMA87*4A-8<sIHO.AxG?kZkqoSv54P+l_+.$6,D
r:=/#JT=p5T>c-gA6GuojrPz1a1u.UMu:F>6%oL][F$501+H(=-*CHgVo;<W#JAVKL-V&]5@gN%3kB"yg@U|f72
dAb]xv.brQJ#1U^MW809J<kV_=5S5Xp
pMqrxurgXZdodPJ9"o
WIs"5LuY
dzm8cOr%2I#(@,X4?ejnXk7OZC$0)ACI95gan.QwZ4%0-+twBvOhFp7udurba4ZV&LCbYj63dZ+/5bx?"&Y%^JPvy;g*6]e96"&)ZIBer`WY=d=}&J"r]fDs1<R`*BDgd//"1I07<Jv4,rp<WcRu?`BS*o+bd;MTRd%$yG0x2U3m)-=%V#NhgO!SF/odafk(B:^FuD=DZ|y=E)."T~!7D_J@$
atW.DbR.dP"3k4OkG]X]A.A(0tA&lv&4h!4$ZEcaE]MPetr?;v(#a{0F)U%u&ko<mire98@uepZ5s7R=yRm0!#xFe^P/]S2ggCv#hLS<bE4fY~XMn#4LgVt$O@2{fz^
1&%(1(NSFSw1(?b<#NJ;3w+fek)rExwPwy]/oTI%B!$A81C?&?W]nq!`8Q-M.@GN=>8%?Ii[f}z(wshR9e"TKkBS7/a^T?LBKfgey:e]Y9OSX]@ho.9<y-TvMUv.@VckJBrpVh
cT]E%Y##mM)v8Q$NjEhyPhmI>+%*.jdq+bJNhI}h+<7DlL6-m%cV1PA7;J?[P6a#/SiLXl2tH;VI^:0l:K&rM0L`~r/WBn"!F=upM))m}Z&]YbJc$U"kb!PDSlT>.SfA%Gzkvy">}V)G!2_ahJ`EZ;/B-Tv^lXt$nL,)*?rpQ!RU41K,Ci-bq27ghF.?=AZml_*QVp8yQ[4iM?8EP[3Ve;tIgaa^4owF+lhx#`*l0G-;gS&*kPRAT(ODk;zo;t)OsqDf;n%>Ed<.LN&DU35E(j-an:DO91z][le_hL4.3fN8`D8D~ZHBQCO9MPdOVEd8YT/k3yMf$paPB"-4G@YZkp_LWI{J/GGO"ADlQc>Ao2-WBrcyXtJx:d{JSP5u=R@2v*n<1GT<#er)YB&c<lON*Yyn;_u0=+n[$-qHYBNurg[]a1of!=1^@/f*l6/C!/2X|u`&-Y3AjoRbSU;IH$q-zxM$;YPP!p//|*=BCRcQ7V[<OoNX`_!8moi&VE[t*7A';case"ms":return'"Zu@B6KWB&)kgn,:H>6M9f1QtW)j(Z#F$Hn(oZn@RX8`,9lR"c|nE3{(H[ZZw!<Z-TZP@I^E2cla`sl*WdXSL
>66xA>lr0tZ[k!0(Nii6b<+ym!4Y0^M#cM+YbC@"fIt!TkDENO,J_8Y1;xv+M5OxN=P*W
nsW8KQec}bpY/u-R%l3FhbZnM)l3|7Li]f-?pJ#VsBtvhr5hS7"wdHvpf`R47h7p6/G?^TmtAz#9E^.eMXD"r6M*N815er1Aq>;;z!Wate|XNg4T%BBg]`haa7OX?#p^IB%I~Dn$t_cFGf%Enw/1(d*/)0Ww_]d8A@[!utY,X(cc"_(uuwJsY-G[xqBu]=UJwdwuFLmE1KddZ9QTJOVM%mqT<???/M3s&X-"#]"HpF~?>u-%Fd;Ak*}6R#m815WGe7GOWt*&10%j(6b=y?Ru^Mia[9yZ)<]a2;Iq%Vb9h^F6_F(l"XITWaZ#}PI*XXO9#Hn%P$np:b,5>g=<;:Jq=hZ7|-9[_O)t[$Tz$FMd:iOvBT!XavHrpdiKRd`q[]4Z!HABEc#1G?+]0_R^<Q(R?/)4s*EHr09V5RBE!#Uj6Kt=BG:x1LeezB?w<&ms>&q5=lmKv9{/Y"eTK[P"IW_NU)rfyw9t}<*K/we
`yP&g=wqK$72fSB`h09QMv|M$mNNZl77V$1ArtLIMrLUT4
cLHgcs5zkClU>`s5cscEE[mO%IpFk$:<lt`=%,N$bFDJfI*A0puRC*f[
,A/s?Gr>`Ju"fB>UA4:E)/^
P7j;7cPXeHG!^O!1
x%,-YD&T1LLNTAKL>5k1"p?r1N_ioT$&E$*G#E5[8GsCb^#"$QbT)LHB-^>zW2!)-L5G5/yJ+sLDJ4gPl/R9@)dHR&6mS3BRD#pSk4<9-_rEk,q/"d@J"Kz(VZy8h^0(q;>+uFjq*:TMd!s7rs)&y]0aLFo/YiWFfxH2R+C5^]jh#A6:aRVe^B_S
ow,1*mw.QB+Ju
}QZN7
&d&+GS-SrqW;|Gqjv7i:V8:
[=J"yC^<T[r5qfqD5X%29HTSKh/uawulbi,-)Ue>nF}z(#`ws1)#trQEEdGI#IF_W4PL!RYq./0GWF69BpT#HM#e3R7/KI
K_%~R
6#*.84PsEK")ENS:vC=1C5u7HSHw(;OT5IhJ8%`nE5d7G=Y$6$M~5n++DuNAo}A6:5gUQ.`V8=T_";6n[vs`]"l&eqj>#":o6O)q5"Wt-ZUsZeyvRWjo;
Z*ae[-%gXHWC=L
z%
OiL]V2]/QuYM^}DQH9`0!3PE30BI9tN7rR%7:#5v=h5s/FS[E@gNL}7A"";;ahQ6(x_
vj&rd;A:8s!RMhA!vm;qoPg`QP4f8JOE)7`!E<h~QkAa$_H|d^Z3]Cp^#V47F9uYFf([bf28#n80gO;#Ivv/jqUBpU_~!^)c:Bg/2BK!9vKv7:55o-fX;iL?`RWxu4og%3@A%K23Ps].Y%D+F[ML41l-*LS>BsS,,&l)PUXwCdwkK_2rOo<3?jv#Jxg&NvqOPMf[O#ra6i(`QM:knR%"D{v1?cMFn@?U!SGs:&"auWv?vHwy?+#>N@)?%m#s9vxKNz[sed
&KI`<I{C|]y^Pl:Q5i(wEC(f~2l^>h5Jj4RR(/gZG@o&~n
n]:"Pt3Lv4gVV3tKZ)`[#p.+g|%vtXKS&*"P$/c`N2>SZFKq!V)QeP5CguqAS`V2E?*lSZ/6db,&y~%AYWUGY_O1^|SxQ0Y,s1y>uKE<39%CM*fOwQj[$Q9:fyUX96Q_7kDeRBP{mak_eetlEf7U-k*C).x/ji[K5(OcLy*Zh(i49u@Fn~qG`z$mxAr(wl^QwWY/F*l~xjv%j@YJbPRwmrYGL6rYu~?mcAb!X6*{HTEcgw@{5z(I?_dm![xbEYkTAu>$JOMMDiIrxN;Q(-xwi*>M2Q%Io
<m40`sc[$:s`Z6YbBB/wEOV*yBHDo*v-0ZO,[8<Mu)eaqR#%:p7i5^cS8rymymjCJMVUFp5WUth=Mb40B.qGoCl34~F>0!N[ao9_lm,XjX9P!Z`gqk*;n4v-hYwb&
I9?ib|bPCl4dlaj:pb=GyePmEtow0qCwm:m$=CoTYr?KiLMsm.jwN6.VTsqjJ%h.P#Ll0U7apOi[N<Za*XDfRNJ%b1lOCRm"

`hm8#}]$nqy"kLdh]%4^-OFQVUJS9oSvKj8v4CafQ1ctR<#]`iMReQt8M&"D#g;FUkV}%p!EFZ1AL(Z>),1w#tc<.6`3aRUa^:kzx?=>VuDel,EUB]>{6<j?<Cxa;Qp$6,fkG29>5~mYdhF++Ac;%"MUpeY3Q.^3h*+DAQbxSr`PgAD2=+o=eaEQSr>]V/,M<Bs(74>khP@s<G(IPa3dri>e7P@42xKDG:n:e>1.shC_M5mz>p;{A@M,D#n(Vb!D&,fS]+)Tr!?rx91?FP>oM%`4Qiof`(+F[Q(8rPHf4"&iK)[mvvM,MO(N7Mn0g0WVL
S8RgjP)GO^I{q*-#1Pt3wS?6@Kg8*&e(bCRB
`BfI#H~`_B"3!kP*7
s[Y#Bm_q!K=6p9y+iY92uryoYR].bZo@UG9F>a^KJ9`;yMJFh/$=Ot"
8k0.i^t("O3@x.Ox;_"^SCy$12NLX2E<h=R&lG?oMrTAGfp8K2W5]?xL`e}D;:F5N!cr4NxP|p)kYEt=-xEV8h7kDY|$K),w(3*wB';case"bs":return'*Zu@qbP+^.B`ofy"Id-j;ZzLSQ}Tg2Ph=RY,YP#``c<90#u1X
@G)NyS#C@]>p`Y$B`HI?k.M@tQP^#f);>9rAF](u&x%UfMmsqJ9APL^$4`s.E^!6e]4$Ick9>_ax/jUs}xB>@]iG_FkAXxx#<j[K9f,c^DE+|tPi}U84)yAD.x,e~X++;]Dbor>;Pmj%OZ3p_4hW}1lj|1eqNYs>cGPs^#5d|%z$4Zp_0Lh7^w}r~gpn)@!*#Vyd~ae/(*C?$K~,;Q*3JS@AlNun{DCfPrFGm[JH!GSvj,@)<%06<v,O24Aus`>C+aRi]")SHYl(sxGjw_NE1ET]`$ie;eyV4"mu,Wv
eDv4BrK$eRriJH:-A"vAMrcI2"`d">!k!U!<{bt$G+iX#hjHNZ`ZO$QDTg}%KSLx?oz!H=LEBNs,c;}Z_OF"!X!I>f9L_A}eZw>!Wh.P
D#y
&+_&eVgIBsED*E,ALv
$Kk095V,xnq[=gf5Cgn
y#.N~axfpG8Tr8!UEArW}or,,yc.Y7H%f#|owe.3{DF7gw-o*%R.~C=oN$Zvhgzj/q&dLa:@UAV%.^bjx!1;eB|yuNLg6x~8Ar2mlU!QtqlO/.tFmS>3UfRq=yK&PldWAMNJp96jTKUi2[[_0Lb`7X;&T:HqJiI`M
N1~-HN<c7
_q{3w*gx4VS67(GpN_3@S)Nj#^<=~MLEfq4W/g(7aux
hJ"$1.IChm
({Cg5""gn?OzS
&l3/;+,$V*0[(Ks:jbOq[rUV8)
[+dr?8"pD)KZ}0KhB
1S^x>^yK=u?E!qcvyu&0g(|G<`=6%%
odJpRY_)D6dJoY%7VXb
G"r@/
_>"+p}7]PfX``.$L!x?Igd,x;,s+&.?F5+[P6W8J"SX]<2E-X+r+hA9E0(bd5ZDl#%.D^?S~>&<Z4q7nc{YQh.qptt*Zh@k|OEMRc2YXLM@9t^FqX[WfGkBj[S%Y[.a1"YJ:9fJKbsjfjji5S=l.6w]g"q9!V3N=xwA!jcRJPjtc;(lp+Ait/of|xQf{ma)M/!xere9RL8_s4n,:+fomUXA^O$=:$0Yz*kWXqydrsvCVrL;/vm+apq@Qj<6*%jdHo2R&18M<kp<yl;>Ac3vjX*)vN/It4b!ISOA"H
R[s$gL>y0+6I[.X)3>n7O:a@0QW,Zui8?=a?6~iH$C(":B<
"]g2063y$IK2N@D`F.xBtDQ*kdK46OMBqM7lsD#7d60=R[HMU^xF1:JTcFz)"=g[W0LhQ3&Foha>>MHbma%*hWtl-tb*!
bjA~0G+kCRuO5=!QE_#DPv+MPmgTJkW/W!l&/dvm_u3Zd(iYU55|pPH{ODWyHCyVbQSV?^sq;I!E1r"ZapZlG-$
g}C%vO6c=N_yf^G)"@:+7Pk}FNZ4lK]z_zO-WU<2fyc<B3Z}lSKz5#qzcJnmE9Xu_Wb_kAfn!X#w?G;GpVsFko4phN/Mr3nPGS#,2_DMH;a?o,"+fV3Wv7Qf.XT@Px#!V-1?laQw2qsNB)KwWchSU[kgHNv^3gIo>X^
A?^5*?CGXP]T-TOKVlAqC50,uIl4^a1o2]vePJ:
erm{vrbJ7p8$3(=GcX1#sem~--YEa0"ni(0c4hZObgHV#C:XXZQ+n`.-$vS-OE&Co9IM$WSz$LZK-X6xEF:xLB"-"m">l$b&#UH=wV*qc>-GEBrKC{rFiI#&e0B3#5aEw#nd_w+WO;n^(5m*@;,e
T$)R9S3&&Z)[C`OHS)vnqXu
uV,CY<4>)Enu+>WabL;!*/U=K)VPo1?"GX&
oPvYfOU_?WY1bIQG%0$dPd">M%v-M8NDfJX$$3^2DS,BrG+1],8_9A0<Q)G:D/&vK!X7j&cc2r_._WLK.wI`3ai<lWxX4Sll-KYrvSEihN[c"8IeQ9)q3wWE<cDi(/Am8E)V>AK>^40lfw#%iRuVvAW]om{_C/b$(;r70"g)X@ak*fZKo/^?{:EOx>$+h$mGI.@I,ZHg-dTU38
.Cx^k`IK>LJrCS_?FZ1hRJ]bGK`3/3AsmVf@(v=SqwRcngQdA8A{->z(y,"e68J1??p
xEBb)".;Uu:WD=,0N[`+FN4:Di;k+XR_+4"!.G@w=hTGCum5XL5b:
%BZ[4i6!L-`6h5+:(711K/<RRY%BH:&&?c=vZPl?1b]$V(rz$Y3rT`wkU>O~uWH%/);w`+<FxD[W9t]H^dUG3*B3KoA$l[bS&gp-4`q:LZP:aJE!egmxAJ8zF5.ZBXmE7xkLYoay1CEMj[_[wv_iR;tVl"rZ#c(/`.3<itv{&nt:`Y;nN<p/Z-y>BV`NGzQQYb"#BsM3>B@|=q%@wQkTaZPZ
K*jW_[I8HPu6T#&8K/&wHGBEKPi<@?gAug88T[1m[4;WB"cvy-fwsldCcV0R&#GmkC;&b!X5e+E+vURBK,uY24z0N#sF9^jZnW`#9C]QOR
7^yTVH0m?F9]8elURr&/3Sij#T-xYNdR8+Jv(eJGf!"[2
P
QkvR(-jrO&i8]=7M!:!2y$)5Kob.UEw{0)cL"hWdgxf:l0<t^KmQ,OyZuR6`H&GXh5o$_#;lwrSqL4t:6!]r0I2ikZS&;dYG
wApawvN1d(X(``4^o]VE?9t<aQ4).8Cw!_yUnDzClNDjXCY!uHG`3Zzhi@xk{y-x&PEmNW>%_/xg>cx>rv+9m4.kEO4JGaJa3GT;KcRj@(KoX;A%@o4@CI7W=]"*B?.p?>,<Xh
h6Y7GaV~:UCFKz2Us0J8P>DWWgST&X/2JgLsH?=$`HD&NqfU)2iPR(q~q/3>3oZC[_Dt"A%C,[#rtq<O@v+,
!I?+:qyKM]UF{xZxEn=ZG.W^qB}yO6~B.:$YCW(
0p-S}*/rjjC>[R]eAXxKca)podfbgsTtAPUem?Py_!Js]QbK4`e/M
rh$woKg!^/Hpzr!$w/Zo[DbdLgAE9e!GO#a4q[yuKL~.v`w$Hx/>eR+ZP
wlMr,*+2wfrd?9UuhQgb#k-(33h#)>i`2;{i]_</X=H:E4~W$-}N/A2&207QrafAyy~k|pC3BO_KUcC9Z.}0<&{xO:5LRu+!N:L8CK>`^G*rA_q3(qBoD!7Pg4&4;r8jL?gkJ%@Va=^P<(WT/X?K+1.wRp{KQq?TA8{"]g7P.3K^&^m$q,09
TUpY55c:HUG[j2HwH%"dI6:y,C5arATx5j$.U5ljMk2R';case"ca":return'%]^;C6omT>no(dx!G8&s""[E-+_tubCr^(4EXEgDnXoW}4"S`sRldTwStv`n<:J^Ws=C(!$x%v4
_D^GG`%h?t1,2-uxs!G`G@%v}wYLHSR?vSD`?&%iAv]5I&,xYwTJ4)XRkn)UdrO8#.7+Ha&MUG]Ri6(r%9o;f-~aLa.fLNA5t0ty%VEmS"lydG<_`1EB(K1OFfT4G[|s=hclza<f[!JD+vy?,hj6X4gH--x?Wa<2yXcdMIK+Z?du.l/^y4i!g7rXCIBE!@/O:yG0@v!R"Mk]ORi95I5.61YJ|f)6;@E46b&_MH+xl>}SWVgZ(T}pi]*j:3bG2N
XqcL$I/_+R$Yi1XAWz+WJV*L8|AFYo1tS@%2W&;5#:*L%g4Ve"rP/;Z{1.Q%M)MMgRu`I~q3R@
,S-JI$0J2Lj/&LDA
d>ydrt)Bayv|X;#vmXcDe-,xkYU_m+R`l9W=fa_8;&;C8uw)b6
NNOM]S/8S,SGX&$XJ@kxbEp*SU1H1wHTW%
A2gO_|Fp:J,Xqe_(v{n`=NrgM3ohQN]``}ObX.o6lF!EtU$?&)gZn_J?uJFm3t"@+[Wl"AD4%~HSwLtQAioMiM#4tf<gPGyzii<Fk(4~e,
.pXB%W|STK1^s84o5K1brpAisO<6Nlm)!r93Klh73
u7)5wO+o0e4%x7}GMcx=M88Wr>~=Af1h{!^
%t5&g[2d=621zC3[>gA4KdJ&oOfe=S.WuJPardl>(skfo]:#Mt>BGuD8W
/kX]!U#2uZdF.H]X8]NPMjZ9s,/;Ihu3rM~Hvo47:=w7bBI@,uLm+@rsrB,7AqU
59ze9t$Xi%0M}C+GtaAYW4"!sqEW=>_g/R839[m_LYj<2e]Os&n*_[8bGP$e?8>@V>H#d9mrPKM8@DW2)c~l|M?^KH5<wrIawwW2ucV9pwoSkukytk^9~yJ!|r?+h0+@G;0v@0JM{an0`SYIATGe*NK<W1}NLI*X6yZ!"vcQTJ#df4}m3h|wYij43xG>6-bY`sVU]!_D,VNG05Q(yXlvTyz#t;5@yj5e"-;$56ms_D!gay1rZKiVpiQ$O!DYWL-SBP8jXUh?(SL;K":q.I30196Vv-@95n",)yM#A@]wg*(JyJ]lgrAyqw~-Y+qC8!^B#ZuoQq1eD:c(jCh)OC5(<WbGH")7.s9;,0)bng^K
5J,>$5jAAxS/5+8,MbD}2MiH%twd;Mp$5GBiRqiB=RL_VCmOd!
yiXk<E)iP`9#J(@%DXV$Cc?YkCI^W8U!f/jnJPkZ%5Zu`P:RW(3<V["dA"XB9845Gn,mTx@x?w4>rpOm*ho)eZ>o^MFxW)D&~tr,,jr7|XbyH-J<X^|hk^o1*j
/#mYN1:0FmP)3[Cuk9I(U+fx<w0L`vX/y"C8*&+<Mu/1qqwqF`,8d3SqXN
2&@8DI"_-c@Xjag
a,9^y[zQM]#Ce8!qjFEcH[[g4=3rOv%l;_7wW3*h!]3Pz8greAZn7C4T+N!`c[G0-j<VN:z>eOwlr-J`C-3fXb5f@NhGFF;Ofc?!jbNBs:QT@VuI`"D(0@n$k%-Q8uL^sg-Of]K+164w9yAc/yBkBHI>~O!VBw6!qq?2BC|?Od-m/-)bX5XV,ll/,Qr^}>,].H6i=yt)%[$oQsW;k(t4g1}/k($6O&m2|)Xz)kU@F@k76WHe5xTL1ujK.2y_FmDK.m/9qOgW0nj04<et*/$n1#O+tH2@?6s!jF+dq0[Svf!
$8RTX,|kk3:948F#_;/Qs0}#
dd=s7el5U@i-mb3C9|Tf*CVA6B-,1ou;mo6Q.h*}0ol,A2,-1[94HYdB<3">KEv/&51-3sZ@;Gndk"l)tMj}Zfu%/T3fr``3.Kg^>[Q2gRvphdSNdn@#),:!?!VJv
iRa`eFr:TqxfHxUMt"UQYySv]#__b8c8[hpL^HDbv2ZCBv$9(};1.ZXk4?Kj^ZyM@jkH-$U!.Nj/`QG)k=eXZs[dq2KT?.PsFO&6&;kOuoC_<3t#y=9(^DlumImJ1EV,E.uAC^kQWs<Zt<ZXSvD6pUwX$8`I^ZB7-@
~WLJQ]pqU-zLbc*4"f!%CIepB9:fCVTcI:spx8Nm4
GJhAq+Nm
xaTNiU2/hyNN:d:eq_PS9#B{nHC%nA:~@.RCR1M-7tJ+d&bUMZ0FQI9
.eh1@}8c4wT=0eD@aP.7f8b.f_t!6;G|nvyvv
IUR=-VS17W@XoIfrexz(1OUgE9J7$E8Z.o@z1seDtq5nm?W-)_&75"vHd;M,1pk5_C*eMyqKZy1M`nn!:E1lNO2|VTC.:PJ)DY@@2Yd.QWA&imk;iPh])+N!!,]65T(0Z?II`@Dz.T6GXvj%1u9UK6p+?_(.Ip>z4<kQ<t,*.m5!5C2pU`Mu$&xXGWJ5k^.jV!T8uU3ohdW>Hx@kIqXKYf!Jm=W8fkhA)_[>?dF+j2`E20U?Wix;,0mV=(h7k/qImG.|G1>CmYVy%0#z#aRN9zb/^]IT$w1mvWiGaq5>]s;QXk87ue<<$#
/M4N#w;K]@x5h8*unAFX;6A]j8V1Uaj=.oFpqZ?b,:l1QkRox(,(t,3:0jeo4SNAav{6:d;RFe$_}fIq0<Z<!1$gBDzV17$&aPmsKCMwDZ~(6-MnTLx*D6VeP77>!=N,R_@]"^TH_@PVgo[y;fU0UH(a}:_0|3.uLpP1eqEH-ldk&r26t5s_GZ$Af&zT1SP7O`9*
,%?mAX,Q;ZwlJhe5BgYFF3:^R>q`i[B<M=r/7~_Jf)qz=8+D(lks<dobVrK8jWYz`~P==
;C:W(~J0>n:/*r_SJNTM;>)N=#/NX-KG*+QLPvW$I{Y?fT@K:t0gLiC+UAx6xiDp!sUUf=VAQ<KQP-Vt7SNH?dXaKL%-YA6}Ex#l$ok6J%Y-4).YU@(+]b68w>V@i1uCDW+Cu]d:8S*0DNRV<Ry+PlWJiTU*
p^&YrmC;//>k~gXSx+dVPlXdK3
xeI~-wUa/gsf=*5Uwe
|sMpWh`LET*V`2hQ(g7##F2Vd>6BS)ci*)|`C3$?Okx`og&XO,gd$,-nU6@*kZ`1J
")?>I;zDmj,J"*-FP]Hr}Q9rlE3:^UJs7f?>Ko,CUs~G<,!)BG:.~=K';case"cs":return'$]^:Wcvs6A<!@o;#;6&El;`#
E8)H9:!lI/iksb37$}07PmtZ_R8aDCvYOn-sYV%mbB73+N!MTWTuq^lT1hq)8zUhqV7zySs(xp^I.svc#rQ{0H1%j*vX2mu2kIluKIK9C_29Cov
(Wc/#{p*!Jyg)(F24B,#sTeqsmjpm_`CP%%|LGWMZD<Bub[!Y=P(lQnr"#;bi<y5UYY"2B+92PEt?T1P3SEBK:v0H@NUQzhf@efqz)t/jk7lm;9=$vL@4.0rWWRYi"pYr7H"q*n:e<dG]
p.M[52!oGShs+/[w3*,6m-VDvT?5%kJHbRc5bJZfJR[+fKU3vlC;DNVzljmy!_jpI=Pd6{`_F}[;q/V-:Iaqx[D/Q-7h+itYc;]_
n5:^7NLsgoO-:$KW/
>vLdVhLHMh.=g
k.d+zhAbqO^R.Z5x)6w31ZmS2pA<*18_]!e^!uPgj/0nCu#k)i:JS>4RA;HO"qY)b!q&qaN1LYMnhQ5p-jEX`IV(
W+ErX0PV,@57JHuj3c;3Kk^-VU;S1aYl.6UIM3)SkOT6,srlbtCmB-hp-%dP&4@Q],!/vXhn::eeVqm!TMRhwlY
vkHF9uR^K%PaUE?!A?!7>}/6t$!Pg9w>s5mZbuOw[Dk<X40b_J<s.(S/!$sEcQo/Xqq/i05l^;r%-H]&4z^$@t@/#)3E/_A4/6b
&r%X;S*+UXKQ&:["4+?d6Qs<)3h%gMOSr(2,Q*Oi2+u@cK5=3,=waio%.J1NOm
F*@%5+G#90Qdxm?>zOtpXk1k_LwvEMQn_,|F[j$kCF5W7@XK{1+n[O4yb<Dxs=9KT
hvrBZ,(9)qF?Oib.^6[1yS(wUF2u7*mp;aI8e@<S2f"FDEiFI(P**(5/a5ziAbAe#A{_0qJ7&a!)=m(6fb+,UEP^SB*u/e]E[(AGI0mUbM~b4_:6mlRo)l8t@P_Y:^G+z)8Rk[hyc?#ks)nqpI)cG2@F59v!O/3dyp-fl[LAGe9+Uum#}F;@?+e"<Hy7=4E(;4rwd$`pbWMa+)Rp&`jNF7zoR<[49D3@0]r)^cisB276l#ZrO]-ngaqkhvNZq<QGmN2J}xm0TX3l^
.,XiEfhBTlZg{x%2{^e1f
j*>bDv=+[+$6#<miS#ZDu)Rlllt7
O^?3Mlh_!2l1dtMQUN@Cn8jlfpc6gyl^$gdN9R#wBmYO2M,uH=Fdz#!<56+bc+pD,E`g`JmaSxA<#`*=lmuiD"bL`X5-/lvvs`Q#q]-`$~Q"cD?fYvnJkYTgEHtV@znCvn7/)pFYAsXtAxcA,vvRNe<u2H8ef1"C]c,]-Gnw[Jj8G5w0yyb3B;4H$d&[vJ:$c*H=f4`qHT
8+=$5vBHX6cw|QqL_(tvXOXYMe`b+9VE}OHyNqN<]Da1-$zFz$hQG(YVy>3L
xDK:vn,nhh,5v]LJU5KIP#oH--<]VCRx$I7cLPAb`2Nr^<6*MUnATDQ%UusXDIw}a,M$1,#VP"5OgD3,Q98X[tJ.8]8$e1nJD{*}Q8/{KMcdo?vnR%0ib<(-l7"50j[7Q<$od9>&F5+/NrN.2=,!%jbEcIo0-os>l1soF8iD+BDX;}#
Sx9Q4SBkZ|"Ip8an$o7I[<C-Ng47Kp!,SZJ%mCS?Q3Y89N_
[kUa6RR^m}s07OhA_!q5QRnxl3B77G.7i;un!nlD20RdUY(hDVnK@)(!jEW#L"UhozE?FIUy`-$PwJ,nX(*PBMg
-Ci
DpJ3<4"")0Ub4S`FOhON$;C%0Dbr@t$8Vd7,[;f.#<Y3+
#e48&1#sF>vMB0]q"~:Y.`lpe!#o2X+YQCI=jHMBE=l~<$qzH+Hhna/KD2j#"khYNr-hB8.9]IEvc$<=5q"9SL(-%3Tq]@YoNE(-F~+a$pwVSjv8J3aJ?{QT-<e-7Gw+]3s?<RRO0v?/.c2B;Tjy*Ul]3aI%9K>YpUs7y"+;9x$!mXn7QYdT!cYwRkVN6F#=xT#;4yM@&TUwCAgkJB*89J22F^V~0i1tIe-E2[h{+l,o$+])GW$7"V3<o)Q}Ms.i0v$k&rP#f%Ax=d-B>UBb_m7Wb;sWU"yo"bEz=4-!OhH6BNwRJZ@3.@oIqRlYM3TA)2hU/IeRT8^6IB]p@(O(9K,MGh4klg[@d-<NZ~9c0!B(S6earGv~n^yh
48<NQ1VbK%S(QkH_:]++jWPCC8Jm=4JD`3"<-&}Y3LC4+Lu9"-n#q,2(u%66wc$9N1_ZOj{k>0Urb#}cK-=+3:#opgWIfL~lU)y6]JiZH/c#Ojd#eNev`RA=?yu+9NTU%#}C>tHfASf[O3Hd-`TEmYA]L`GO4D@v]tRb;f$IUM`Kk?Fn,=lqgsi%s!dvtJt.(<G@JnuA^B%&|1eg_sPIW*)KAI@Ly:g]4[J&
<;8nOnx0j"PK7SG8^i
ZCtwIna:2r.J:EMBoU;Y!rgGOiwNO]|f*,)H
#Ty+h@JnhR=|e;w/Its9]=aS]
MPJby?WL/cD.Tv-3qAmRvd?4QjYP6jU+CXi_LZ!8),C=[iJPlZGM^FhNss+4gMCfbZFtV;_WM|1L.rQMeC
9N)Y(W1?0ju/_?W+J!oh`M5^iq"P3,jcobDm,HTW~"ZLVW~0ZO$(M)JN[*O);N:^Axv3)kaI1&oYv*`4!=IU|#kBm%26q8f%N!;<0B6(wa84=U8eFX_Gt7Cm.n
mXc[c2`uP:%}cwWh/ojWhv#8Gd,$85V1wT"+>Ue3#<wCA!
fnH9?R!5w_EiC,qZxdn$9^?EzC23dv/G-3VKh>$5II6[XA7C
;]m!^<D$Wh>#eZx7Tm:bom?")egcWLj*2-%L2U$0`($OP0)[;GZ9VPX%8|il9>7V:GVe&02-Y*Ek/tXD[yp{2bY@q0JK+_dNYVj*HtUQmvm(BAh$R}j:#Wm
=lH3FnOw_RBJC9wETekzKR)h>fs3<1<it~+d>H>
XQ0VHoQ=vl$;?V1le2N_xfW45=,otKkA5W>5q>**tl1EOR(v3HRP_9
!XNB/-015Cq"<Z6Qqk{P;e.%>`9D@3)Wv/c%Tv5FS
;g@DopWGS^L8pWn18X4><kU*ir7^^1h[54|``ZMqN8R=Uon0lA!>mqHZPv!quB{Zh0Z*5%]O"p3SJ^dqSCvD_?W=5h!>B+Y1|Vp^hFBHYk@/-s-RJ$eS]2&bO@7x;1~E2y<?p6Z;%Vrdq9CR?*@$-nT"M4CixT_&Pnml`%H51_9f@4_9|QQvGRS`oN>gKYJ]H,cQVGE5qNk9P;4SU*9!!-&`tVQ,FM4&k+O-uDV_!$yA347hfdt9;3$xr5#o:]%NeJl;Fu*G`@[hTn<Q3,,fS^"Knf*<y)<27Ly$lG_os]{VIV}o5';case"da":return'+Z}5i6LDI)"^NUSP
h=m9##Vie-R^)gTr:*nYFgo3fBsaU[)09{!0LL7~-=u4ANM|/hjDpgT!11?V=:DMY3jC3h(31<+1s32eYzOfhv0k@cedGxJXn]/a3[q:0#n<GJY2vRh.L[@I3|d#9Q^[`SfR4TAN3rv#j5mUURC[.*>Vn*K^Kh;)B3qpdYZ7IWD&/*
>,&*$rgMr&lz)5th0y*:6w+Q@u4yyUA.w*qT2>}:&qkuW%n42Nq^U[O&bhJ:C.mLId`[Nl
0?#iy:F}PxB]*&OgNO(|$|g<(;L/s%KYS{=9/;I
u"5I.LO"5}iVCi,(Xnpz1OERf
`hxLY:qR!0QmSMHM(!:At9H3-K`mH"cp(11@gq3P!>mt$dOX+;mi2.d*.RG.f5kYy~w(XldxEm4Gw?Yi&C#$T*=.CubRJ5E,p&l/Q~Vm5,Ex7)<a(6aUhfR(ndgt#@Kku]AFqo93]5`5K#knpDOl*hd.(2.sYTQrhVm&?s2y[H:U!>i$LG"`oIh@&EChQ?<gGp-WlZI3kw2<JG#oa,4_JiOv,Z;YrGJEwamE@5ca%hIQc+7P:4L+9@]Bj4gHwpM4SZAc9<6TPZ_Voi=hNbva>>4B=`j6T%)vwf2v=iV<Ut)>LOog_1&L[2g*/InF*-niXqw^=e!HRb<h>*u.X]&Xf4j`GMxyf$,1ime8x"u,]6@6rGNR6-JA?$0(!Gtz6nE,`;lF_Y/4UN)uM$:aRq:d;vi~p0y`ayx-aPL-l4B,D>cviLO,SkGd;0<&7:7HtuXHrsMGg0NKv:fUo9DYC+s|_O0>vCYcLqc(=4+,l7m,lVyaE6
aHJq=nE_{IDr[cPlOLQRiZf6^)r(ab-B9eXL{g(g/(s9"q,,?4f>~w>g@t(yX!MJl7zsO!<E0$T%iOgl|:&3RooV_R:pDP32{IjHni>hD-pqTQgtq8pKk,dc(LOv)@tAwvG9{1[/JRrno,ha,/I*D`3OW4+RAnpX5rF5~k/NF&~_LM!]&P%qv)(hQA+kFL$WeDP>:T$1XrFn~LGm7sSI`+q(6cuPT`Ca|k@!%==7CMAbkyF+2"(>D4|-bM%wgoRaN^P7pqIvta%C^Zt&Vy0&mskGoUnhO9r33<_L5Rgr7#(*kx?XQkO4H&Dpug`kY-/oW$2Y%8$0:!Q4vbPH?z#sHY|aENa;=XeDE
Dl^QT)zK,Y%o$ab!R(j1Jd=^/fheGle@?&`]PB8DAA]1.3me`&z^/ma/_=)XcTj?rWB2o:XV2vUo57c2D2kSxIs9dO6<k,EWZrqmn_4pZThbZ/wtA1xUww~Z2i"&ES
M%#j8-VsNHex/~;B<&f?hyMEm]C-FE(lUz<!SGfb^EV>tMoas1b:g0NtV}g|ppc.3_O}H/k871b[OwlXw@:/Z8Zv#%bre,#<D-UcZmDupo,TILZFA>EB$^4AT![2Ah"n/G%;VVXcaO0F-m2)q=2
/ZeVPn039"qAN>M93~"#VUh>*5(ynV!me,QDw%sq6w:7AU1=/[U0c3"5gy%_kxJ.bw#M.q]Gm@8
O?#ofuYC26V~WyEhuEkYS)Tqm787Vra1erjPKd"I_
b$?aPW"]o<@q+&,LTSv)<SI=8cQ
&!a~A%<*;}Cw7Fx8JfDSnenVn1s<:V,?tsJ)dhRv5~O/>foi46n#RFT7`S[g,3W~kHi`<1KDU4f{8BK(eCQX6S)fKGJcd
v0c4^_,m#x%
<WMwq-;6h}7uT$akBWdi,rPd6$g[l|RR)}9^H64aRfcr[)v,lmW>?XHa)^x}Ql`xTj9iK`O?qF(|P0mpssq<KNC^2*@-h_Mw(If!Y=`c8Y2cR.W]@oj-p3T
9j&vPR_Xl*ua2.R,x|>a+.?tZWxD%QKZgm<MF%b?*QrGrXEIw4]Obh7
@tYkn"1#?Ta@;ZB*=
gzEFTLi>vrFbJ?Z34sRYx1p~VerLW`O>xtOpH%l&).P_V_7PBp=Z]%ME4EuWgr/x;4TDT}U^!>7EE[b-r9G*u(=CrsAhFYcYFsR}8AFrpvk+9#w`D+<`G@4F;_bS.WOvnkZ7k[E

.*]cj:3e!#+7r]8jz)u-r0<bQ
"g_LkfYqx2JlNS^;%FRWIH[S
V*]]_*9^(1bQAvpAmw9x;I[_PJ);bNnp)$vfn<(<SroG:PuPx>a1;b_d<`&4kIa%1sR2KAqDz"oH9)?V@Ys0Uqm,Zaa=Bc)cWMdj!;.ccz>}DOoN$8(~_9BbnuA8[3D-D[Ue7Gx?.>g<ebZjh
mf[Lh7L(!B7"Hf^kcW9D?-@i(m]TWWO{134SW.JS08ub>@>om8Kz;"J5>jy6WO:"nzGhRb&{l)Acz%>h%5a<CN5Wf#c%.osBFP<;g*1,_f%:&CsWo6..H)1EJKfOSL-3a:UhxAM/WOF@cR*5qn7+upZoGJbk;h2A;=O!qJcE"#w69=,;A!xxjWS6ZgKBA77.6x(IU&V|u0P0e&jFKP=[nPK:;49gfk]>9uGs!~v?GPYEp|ot.6<783n%4x1*&9dmm."M%Cj2y1:]s*X=%5O<L:EN?-:pWX
3"7BhOJnlFDQQ1ZB?N6hcu@A[B>cu
=!}@Ls5Jrv/xLtP)fix54kaW{8"%H6pF"]RWahmi$]OE%kzo!c
SRAdpOh%w(Tf`KQ/dg+4,t37ZoX|X(_j=>2f<WMG]0Ja<Lc{O}EOb}[G0}b@63[dL|tg1!:NO}VcTZU-cQ6TN7Fd?`^&i8cd]gHP59f4M+wqL=LFHT';case"de":return'&]^@iaPs&)QXcj"71"ECe/UDzd`YI!3J>Vh.x6aEuo{c1`wD&(S_:QfBNP:%G*q`zh]@+x-cIW~>d].I=(Ta`1$GlMb:1
M>Du6T{twhZE6]XFvf@.ieVPC.JHQLVOr
"QFB$B>A:&=9r+y`LnyI`xd@+XdQ-advb4[ZxRkyh=p;WC_KbP3Ubw"yrrk-j`{o*q7/cV#G+FfH=akAl_*mp5VggVthr&Up2DOpRs/_-,nU)*(Z8ZaC$l5w=wdb/g2F|0RAy8FwsJc0jSEg5p@O:D*Ty.dS~l6=
rMLCS#juw_HYiz06bEjup;[EwLjSv#u|DC=fv96CT9%pQX`W40Qgy=i@j@H*fE:3E-s9q=TExQP=rR:k`@9Ocyy&26S5m<+=^(%y+Wwg5y2Hs!7Vj3<Ge9oEQYmb&-K^RzyBEK7-7nfkn=eCBj=N-:I)n@*JtUp|,4?TUOv0w
KXd}q>)fcqog)YVKt5RKqD,8N:HAF%:6ysA8;0N!:]Ncn9<gOuQS6Ko]GKK{Fl96A_06t6W-dMK86J5qvAV+EBqIu4X?Tf,ZSf"%y:=uq=_rORl%60R(8DAZ.Tl%JA"ovAfm/hOx`9&jMpjq1hw:nUc|K[t^Ra,8[`uXcbtrO>:PHtP[xM
^a*c"+:pf"uWtM4*Tf9*asI=&f7FUFo7MdA.G:vq<8c]TX]NT:
_e%[-([o1WWig=n2Qq^,tCXYa)Q-(:[b&f"}*}gkl&-UD<4!SdeW?sG;Pjx~jzgJ.+w+S=L-"2Lpdijq6}a&eE+MK18BBRefiuOjYKFZ5lGT
Uyd4{M6e/M=efa#M6_3iU[Pj00;JPF}DmnM(UgoDzm;*iC#)xEF<wg~$:h:Q-H{.Md]H,(e:UC@qY+5KWT,uW3s#!-V3nA9?~Y2K*]~t1[!j3t.DNP@inRr=r>^vG@,TWf034YO+|B=%(g`e]
4up
zm=T$Z=J1z)b|QHI&R#I+A%oQL5h"vfv.RdMwm$z%8stGq{WLMDChvV1K^$xR&8#xZK1r^"UNQ#ppY}B>+[0dj`qop_^51^qHGj4q?Po2Rb.4rQoKdb!]*#na:C,zr4>$,-N)Em<4N,qep&_FP<4koMRX39Xb)Kb/4wQ@&)P]6@Jvn&95-|J[]tXb8P#2L{IxQjk@bfsbvhlA^G^Z$>eSy_6x6D(vFMG2p-+e+&Pw
xa+ll9kN[l{a|j[gT]p^<wIlE$i,x`MP|y6T#[(R8[Kcy$Cr3xtAGRl/q;$Y$k
sZ8A]
;Av#-MaO)kLebA`7s,,!CnMAwuE
%slu*XgZ<4*3aG:M>9o|8Z.T!>
o#"Pf-t/3w99pLuo.3Jg@385^:E.~SU2:i%B(5nC@_-9t[L"N/0vCJ&yCN$g>1/)vRTt}PWsNi"7%%Vz"H_l!=LZ5O[OZ:Vw{YkIy[
&ls9"b/}bBipI69!RB(jVSa~?E22r;se)8,~!Js?YnCR
l)hNE-}R-G^QuwKC[-7O8]P4!)^JtqjC[E-@_7TS(V4Q$@o+wGB2s?N>>559=e
-HPQiZ>}u6/0TA,
?%c
g3/QH8T=i6PtF"5NepN]Ha.8%=&D?S&mPt=l-=4v0A:lPt)+BV;g?}DlJ
8UbdYYf;M[ol?5
}=VA:K*n[pf/,q&hA7S@82$M>$EUkd/<S9j)X?GBE6*H^tM"oh@$n4xe0(:N,HGIRQX1mJQe/v7t,2/UFu]@$]OeW^FK]LaBUhcR"kZZ@thU<29A}]67gn,t.va]6A7<Gyx[3L^R@/BqR:*FrN=DSuye<KyhO2hFBGs5m)^WMfmuN4qRxHZ25a$QGN(oo)LKu,taPwYJPai0p*73r+Fc.!`<fT-aQvoU5OcAEU:04CL){@`1<*@xWo[@4b"xK[qi3]b5ROM^apYY$1z`)/3go[VAS6jSnB-pg4oA,ij2pNB%XkMPI</
l8W;57DY%bOh7Y|-RJy52S
:>t+hFweSvSc/,2ylxs=wkxmBe%m^*VVBMB|+0>PKb?kg
4+kE!yZk>D9r4sZ%n`kD1l%Jf|-h=DCzu0Z*Aedpjv]Uj<nziKKay9rG;s${A]U9JQxq
3bSRRI5Mq!
4gOXX!ZldpNlyv(#9w5X]UcNG}LK_u@/S~TQ2TsYu==X`"fSOjrr5ETS`fn9u)*zO?T?ZhwPq!JEpqT]N]4.;{/rYT9Qs`3ig1SKF>1
J!A?]*&d9/exk<s.:^"@p&_6Yu
R]1(wk5xL%h;Ny!-k:OAI^bnrNeJH,.US)2:Z^cS#JEi@uTa(rC4BqVwF6VViO[*5$~H:JL=:nreTVlgjKSoM+eQ;?H/s:["dt~(8jCb/YVAEw?.+iE7$>^]5(qY1n4GMI[YVc
^&j8`D<g8800-eU0JztxAxFad#>+JoB<;ke]cWW3,@FJk$>na/-?*kpk1UXi#
Q}!nkA7OLG=9KT?+L:D
))sGl^!#(.?<9>u#QYhqom*Sl
:j#7<|/{Ww5C4&k:oXM8V[P`Zcd^ZrT$D?^:vsSzDjAAHy3t[zM]sL."<{r&.ltJ:xb_6:41?v"yYm&)X.UjR}R`0/QGd$=PuI=2Vr%{lwy^oFrL-=I.0bqbX-W>.#k2m!:CxGu4:pi&*|/p.="p07Lr)H"K1*c1]WSQ%
ZxS&lG;_Ccu.i>fdxg6Ls}d7-KM8*oPeuG_lPj9kV_Yr38N]<(!-1BmU-~2Cr6v;^R,8:j;]cLLvT59DnmiHI[2ohA.{Q/J8emT>I(Me0@xqP`CKe#"_Bu9h*Bk+)spbN1>b(Gpts5l^3DSwKt=;uIh{(
H{jt&RZiNAsUtZo(!_d~=Kvj$x!HNTd[/-oPmT_rT5PGv04[Jlx;8ePwdWbccv%ORsvAUN)EncYc+ceqsVQCLESkHf_QBb>(l,6ZSH5FXE4O=fmAmNbMp`je#NS@=[)nB(0-)}42h6!<GlY^f_3BRK-9%N]5)yga
WYkQ([2OWYZPU9YvJ,32LJL*odt<})Q;S;Ew=f@>+4}TL<Fpt4]X69"00WmhPP]9C$eX>.B4ZW.Ba47H>KpXPNrM|u&xVC_jb"P`4ccFl?XCBMB[V$%_g4w(7RpUTWAmup
?T%tdFNe"Ek].HTiZm3;p;jeSvs/=R2}s:7grRB]?c8@e|[Yc%F`d2hgXLZRZ-oqFYok,yQ`tb55Y=ph(Xa{G]Hh6
+M';case"et":return'%s`@j6KWB:$S,f{"*C%I^q2V!e4p%!!8pmiY[ed/FSyQCbAu?ys,YK#qRd"Tgr96<7EPRfqbs:e8D&;^zrd@/7:PbIJ*flQAKK:T1]]N0vs:GSgY/y/M`C[d>EnfqXOb&?[679|Ow`<4z4^to2jT:st:FD_p$)/;eST>hthQ@mW<r1#[+,IcO.u!VTT[#%m&Xbt=}WFctRy^MusS-@KodOKNF+r@OR}C7P*_u_LjZZJ7;BSSp((LU#w.(+^d@!Kn)IB_W5aAh4n8g4"qft
Rhex<21hh
@_MG"y@7$IHG`J(1"ttzcVb48GH$*vdUaSAXt5A`U]STT%7|`!?CJsn?omd^M#@?m%B
wQ,MKN(p!2_=Y!4X4#EsMObZEDCj^)IR
E`"x2xIX}bQ,>UQm=`pUgM5d.6uBZM&(ZkP]x+t&?&6GDb2WE,h1cO"_Xg@p4>U%D9(^eCskxtB+`<RMhB?w%>6P-5.kPKTc~VJvCnp[yfIu=M7Fds~3>P"?X%&pyH408c^"nj",FC8h*Nx![_2NiAT93foBKe,hFozH+t)pI<*XXKBnk&ED
Pb/o%_Yz$.W|
T1/*bUIm@
JYR_9vD4Bb|6Fs6UX0Ho8H
p+n.6L/_tOaI@rr%PFDn8qR3@xq,%$B%&KsvQd;xccA`!MdCp}h+A^>:^fAAdm0gYuS|_G)<0`h=#dE]tOfUQ9Rk]Q0vI6Gqz%b)b%Di<gt_hp_lfQ.[JsLz2;SLRu-Z:.Wrf!Of^9w,Sk"FA^#8Xu11NS[*J/n*LRd90E14Luj&O9Cv3Xu3cuu)%BXu(?%DTMw+X/uV6Z=Lw{q>hIFZA>:#l{597{c~kGM;
zX>ah)u756`Nj<Fvea_8P8QTLbNtJH,FP+086fQQ%"Yl1!M+W[e^xqppT)8XGNTy372Xg7oM%0Q3$#U@ehv)ZP--l%He",6rjPx4^k`8ym8Zb*WmlRQfmw>cPd4alD8:bF"YEU*&/q[J^8#Lmv;N:vfw&E#0W2RX0#j?I>`u3[$%:T@)2"Qqw3(dkaNQmGD9uRFNuui({NnDq&LFrgG`h$;VJuSAQUWNN;`eyqT!s"HLmC`A>@Fd?9uth(t,G)$CoP<yIo.<7DcY$oNO),V<rH.j=hBgNg>h1
9bx`{;0V2Xx^T@qd~n!Dh7GP)3Z*rq;,qSrw4j,5E#kF<CX+Ee-E^u}7qwhrc6gp|QDeEv$%""(9itk!9M}
h6*m
CSa5f>#YS?MI>hIGw)/(HdMdO8TQo-#N_vr^6,;8ox,slxHrn=t:eHVIx{i4i|)2g-hn2FuGV8e:9RiS;d"Z/f&c,~w~GaJ>CF)B-8mdg136jT,|Ht>p>&ofrg#oRP`{.7*]D)Y?um[+P08xeQ;gg6C4bOyQK)1)KIr;gOs7CP:ICZ_`O}CObtBb9!MM6Zj)w]lOh
!u_1abUjk(1Uy$,ef21-?8.NZN2q@o`/9GIl2Bb62GAe;5,p=wpNBb9(imG$ZsM>IZEq`kxT;!
xUB^:jJM#%|L.r9*v`4CgUZEtK
phL~%vZ?7Q%,oD"TD^lgmxOvSQbURA)KQ:CJ^W77J*1./jdMx4KY6uex*d2AP>8,j!6u(A!/aK1vC
2(a%TvL`doGx1h/bqr;(7?It(TK%STOC&pt*tq)1PSa^
7oNs1EGy)df]k-}L`N^&z#]2Ij@2|L>AYWB2qU.u!b*O4E?k.hr:@?ddn->pU=a?,8rp
@]Uy%(u^+}c}Yd%JcKUj*$?X:?(J;hju,0+#6LdCMR/Ejlr?>H&9S8gex|s|=26<*,m2q9l2j=8xo8._
9?)LVf0]P*@)U:S2|1-f2XSK9k)R1o%U.$I*.7}KB=|e"
07B1&^d%)3E<!B$KJbi!>H!HMhU2xb2/{xHKsdTntOG$ciDXir46mJ4MYf@7`:yH?En=m2|Oi
Y-(Mw=VQyWx7x)c*;V3cfeM">uPd9:VY;vWb"Ah0SJxIqML1*<Q03l2(pm`dGV]3C8`o8]CnDfdm)FZDh,0`A7+lyG:xbdU"jb/Cm23$RGnNTQ`V2_ApvWspH9uK[RBX|*vVB"L
BNmciU,Mut|,-5J7^hI3w`8Iif4bEe_)ToioRh(pHn?(!=sS;:vb3xM$IBfO/mVs!,ro+902sZ_!YKy-&h
.EB_TDXfQcr*@K7AyG"H5lnPKd7%Wa!z12Twi,1]>R*%
;C}O}7qhn_C3rR>512gE0nM=oG/dG_76!7FI2naJt+D3k5d)3aZn!nnSe`>==KK(vi%P?Oh__0d&JHN"I0};hCk:>_x8l';case"es":return'*`G@AaMD9(nl/VR%c5+2Ww!(F%^FYC)PpPF@Bnu=%GdRm7$jtJ^Lz=bpPMd=sl@:$r>@?hGx}1!^+K+W$m1+]S`ajJi<^rOl*kRFks?xG(7vuobvRwWU7I`8@YbaC$x8.8k)i^a12lYtz)3f
nv_p&WR?cgu@Yu9VV>!%]fAfDWw^HjwXgWg=r);--]iYdk`N,Dbgdn-!"6dvhosA`eWqgL<LwVUJ>mW9,bbqO`8#R`MbXi9;ut8_UVK|47kj(kbR@nQ.fUqEWKK2HJo_<Cyp
.RTGleS!ib(l7;8p[MCki6vW5oQMkG~ld6_vR74nR]r,1fd$dvsfT<j
Vcp;R&>qEajWxws-njkd5VtZp^CkE]<^zNndh&=e)V4/PdJEr#!1^h7U;RdMO]fY%TtO?GefBy
yAh%ERa`."4feyL$H?o5ExN2`/1&(*f:fX&qxMS45[8?y6@~,E&%g4pJZ9kos2_+:0J<Np-|RwR)S5M0:4xwr{[cHuF*qwe
_7&]a:RltDNgm$S4$wh3$
Zdf3nEa3C@OCDEq9BTXFWHfK@@(pd3;<WRto$jW4qfn7RjU
83Hv?(_.m8T0c|`w*;c_A[k^@J4{NVv86E%ZUv_TB+1y=IH;em@}4tJWATgKK}<Y2RuW4m
Q1I9KYPAAFUoLaC3Xxd+,Im3&XXc?CC@Q+^f^7&T6ot#)j5x!JceNo6
7C{L{"np|)*QYJ@N}TfJfDHO7@;Z!,623oIsj[(4g^n3;U}Xtnb^CBTaO^a,e<<S
lVQ2dEmo(($/PtD_opI9W^;Gi^y#vc5%v:g-8QbKm+OZU"1"gF`/o#;WcD*+>j%QC!f&q|1pfmsp!hAX]?l*X>vn0bK`1YE2+[*_
aG>APV?aLf",3<bd(f5c52sDrcQnGg]L=tvd`"7qzB4K0.X3
4v-IP01n?a`Z_Zw+2a:qsbP6t-x;g<IP@_%06)xdlc==_urb$r<.OhI89K6<Ls;A"arN?WiWsv!H"YX
$OHkAQ+Y*<3g]CEC&Q<fc
sr!Gg/37j"L3pnjP(uU:2Bk`LC/jKFM!6~68VuIq8N-xp%LTIG5JqTv-6|DLnuGg`]hYsBHchdF=>@Fss528^P#?CDb6QdS3raixbX$i?11`CU.oOp<P??iP]"089-*_S{.JmV?8@MWxs0!H60d|3voP04QtlG^q)c)0y:R#&Y(DrH=$i>SVpEuBuf-p#yS;I#s2uS_{jsx`Nv+8j5t?L[QS:[".J?pxKz4k)W;OXMN{C$#Zaxh:3Noj*OTfx$!]PJXG>O=cQn(B5DS*lCKOl7[hycu(NN1y9v,swQ$m:)g`V-jpiI7i:#vv)D)kR$xV<Ed2P#IF[Cv]R)%g@JYg)yu;x~CQfYCB%lJSGcOrl}W#N+nX]e"69c#9L~EQ>Q8CC3CIFi[%Ijh(RGO:t@UTnM6`4my!tWv|3{07Lhih:kD`hzh/)sz")puR6]"9b~
iVK_0=eGDDYoC=<)=R+Jd?H#(vg,[L,S^];=GgDDecYip(qaJ%=1:HZ<5[jhT@IxYJ}$R*72bp/Bg
AA4!^WM<L6PVX*Eyt[zF1nrO+r}KYaNV,h&`]PX(`G~+`kiuoVf$svB@XRuXX/FR?]SN:$5x>c,chacIvM}-z#6Vb.(f#Vq=Q6~.85;%L8%?v4gW(#jlP+&
I/>PHs?iXI3;ZxQ6Y(A)x&"aZ8VgfRk9MA
H#u9v]O.I=-h1Id-Lrm&;o#7m-,[x>KS55l*R="F`cH$!mZk_3=+u9+8DeB"cbb5oM<U`OQr6aZ^bV7/URW[2y@0yDKt[Oeyv<C#6MH)pP[gvdn2nHr._KnmSodbO,!"!f3EDMc&-sILgr/Ck1?jE$pF8OnZlpB//~e$.>9KqmAtD,Tlx/bB@L3z,4yb-OE9ghDd]x0B:kuyV@bS6&U7Uq=___WPTBh!pxv=etJQJ-]],2^4=}c_^01>QYm_0os>B^(kjp3iqkg{
&6&$7vgm<;kI;fppSBV1*i=9Q!MxO"s@qPh>DJ0.|d(kIJD`[uQo2![Ll/-+OV-=XL-)Fpk78U#${S@L504kla
WC)e^pc{?oY}J30^$P"|a?I:CD?=[s4yg&H/%l_
.%&qoPB=hD`C`eG2vG:4D-6:u;.:3#NrhK#zB
0DwsM.iA`()lrL^xA0r8i
BW.F9lTnAcDg
gg~(^SDvdX5HH<J0&X!xE)6B$v_h>!s@m/U<)*yP:q#me-/>cgD1
rB7x4eIeych7rr-;!7C+g6PVBIL#H^aj9YM0Y|VW@{wrbnX+XG2I:~uMy+-58luK^/kVbb@]W$C|+<mJL.X$:#qHCje<eGDkWtgfC%8A=66LGLrz7huA0[j4/|q`%1!CYB13"fw@4<<,b"heg#j%3F:h1|/08V$HG~gt%#i7[
c_^#c?gW,Oq4[-d}SC.#@AyS-d8qnY_*?{Op[F:Pa8F|2kJ)1D"S"r^V(7G+DxbhBkMcyf%7mM5f>eiX99f?v]di$1EdWw5YA
^Up
^BylURY#1sQBA$^h2R^[=hGs2Qu@cM67#>-h>,,.Dv/}?0iqiGtV/uFNg;/Fg;(ooj^;vLK:,
C[.SQJ;?EZxM;6suL>
xFM
.ZZu"W~bGYp>hr;1Co7D_GReyOBg,
H@n,r<EXbZUP;c`U}q`&~Lc^>[0Hp9Q`b7CloN),c%
GvuTG`)*FzKy7FW
L7B8[?BijoKfC]n,OXd(R@D~p&^I^tl^?g@Mm[l%K9>:kXXXZ8a.B#Pix;X9H`,>GhS~O5[>wPkOL~ei*u_nW*?rikL[!
(0SWmcCUw!`=DrP&^S+y0fr_+%yNg5Ecn?=:_tc"DV;8);S{%^Rk5?Q]S66SuTnY@g=&*}*pm`FtCLgejS)RZ,Hv9qBYYaI9b~nY:
*dB;1InWOki2-D1!ZqkTj8gkkT+C`>1Ma*!Q_auY?}<,=!N(?5Jekpq
dX#>/!X~2[@fP@j#T9;;S2>%N(*n3h(:IGc^y_7vPn]pE++M1;1S56:m42kVVeXoEhbR*.H/mqvLJ,gj"QesHN8aT:A2GvAaqJ;*E=<v#vu*Ei0Qp^y&R`/v-X:IxJBs"LWyN@T>N`g.f1#8
RYt
^[p-
nd$2A<@YJD#fWQ7W7/wA';case"fr":return'#Zu@jaLYx$#fYf..W8E>OO-O)BfOwT8R6h#:3b_PM
/68DD^2)BMc0WG&Wb&1L?g$cUS#]00"5Z/+&`SCJ1J8t-B0][IgwX5FeW;ZsKFULah4+IlW<Gt]`K%/wn4_HT@>F5.9Da$DJ$pGBV4wG[7
]yx)5hQX[y.LT*4bI:tfSjwn=gm8_l4y%h*5VCM-aaEW/:StA{TSFm[(wdS2su6f6k5lz%qaqgVJw/)tfN.b4vw:iPmOLNQ."8J!.Bp3e}yT,PQFMh>`xh1?wZZH+Vn9EW!9FU5$2N6APWXJv_fI`06>2h-#fsXee9;X6=%T%5M]`g*lHC^Z4CcnZ#.gR3_9EVuQAXj&$$.@QC=.41m:5DcPJteD,p>B4zPT@kba$[ttMHtSW0QnpeUjm4n=:76q&*M}0-#o^ygh&FtYnw/lgW;5:Hf>17#tgV,e
kY>n?/;alv%;{vbKOAU=E!d2B&5?}C`+R_vVPU{LXOCsas=>dcG+Pg3X:uHO9ScZ=Z)M|=crk?Y7db2mZN,+}bO>4fo[Gh1>52;+H"]@Kc]!jdP`[5I!ns;Kxn[3z"-:|>]5PvlV|qgiNu^/dH98k3zI#oAp!ZL.|awamm/K2(3X6
`l.bu/isf716z.aIakbI#oEvKrnQnL_)Z=Mx=6:Q&oo]Knof3qVMg%+ES>/Ir/W$_JpuT?F$[F8./@V?78%7LiZuU+#:g*yo:a"j-CB4$eRn>yB*KhvxMLDS@vd[Gh<YH_#lBnko(-Bg/-b94$yjSmG:
["F1NvB<l"Q<OJqn^3TX%s::$Ke*>iN4KyV]H*"($k8$*[mPPct|io%FxBo6H?7>V-j6ina/P)C`-|sNPq"Etx>
GD*]bSOhV>Wtd[*4hN*cx^N(Wx5Z@_>hp;$PO#8Zx$iC@IjlI9Y#E%Wl
":m,-)-(dR=@Kfc2mUr#EtPFF7N"Q%8e*JdgY!>&@RI$mG_pp*<LO=IY@w7JRML4}T?f7D0#N^PZY-0Dop`jh.0>xAn41w["5OO/obv@l`pdg]9-)reUb*R
dRYp~9L^S?n3N+W.GD06_NB.ujEfv.~X,6WZ9e"pCWugKwJt98/3/&-8)l9f/B(xydkqAwmZk:}4L[eGwsAfN%k!w22Gg83O6guSi.Z!)dsO.mE7@LsWw.{IC[]/b>jNMPP:DM|)}3*L.Aa#BowEJo$
#54uAT2,eF=070+1<
b1.ms-M*%;rYCXBaV+nr01lh{g)t.QJ1-)lsX0aJEPcJn_-<&e2/uULVeR[P8IJgc3Dbr?wPg9hAP=Qqy)Qx/f!>ZL;rkpE]2xG^L7qUol10ZtmG
o.cq&kemK05ByuD/J_:SmkHPXNK>E|HgxtNPL6k(4l6HXg79Ix1PjL2,Vi@-Og8+ctV.oK]uW"A2U?P-/aSV?nFD<AK.B~Yi_y!d_:x`9}r~#u-~Up;n_;g|V)`j0PD,.+^3C:iT?{CSp+j|3U+jdxBGci$/bSmzI^W>?Bv]8%o-@FsZOXH:edQV5!j?i*-{<SUfT1hy&Dv?t1F8QZT~D}]R]nFy;/+YmE`QNLW}Qcfr3|ECn-$M^
)L#W(QQBS{a`:Z,V&)K^i<(>
H;YE$i]l^J_tfM;4sHN$F2XNzFmVKb4_^oy^@D%]c
>n{qr%YuEPK73)JT@b1UM^u:)!{y`3TvT:H2l3~"q1~FBUoTuUO4dut6
YI7JDM+Qc/:tIq0#wnU!N`=+5(GU!,k6?t`wk:=w6?Vr"5Rf.Cy5VDG|Pvq
Nn_*rFx}Up#B:7L|m)1_@#%2vUHhYWO88o
MQn%+KwG}%}3pVCxhhZ;!RF[<dQ`<#e/FZ,$g%JV
S;%[f
,T3x0|i5.[!)k@EdJ`8A>?td*A%whNO|VTMg4#@"@x&5darPKf,,!n^W8@N7i9kHos?IqY0_VM*o`hb#x3.}Q0,+MY3c+@Mj(3X3_{XEA8o|&_+Ri2e5`i^%?wrONF.~%XQBo=f")0v4N0h?"3+Gt`i
-@w"7:Z@Q![5@]C)<=m9(~8;rtNHpB:#H<&6.=,@RD&>`j(t;@Kp6H9;$:u~*k_=(d"Ii-PCg5P2#W000#c#uhHp2u)hiyD3kZ]qtYOGV?gMKFS!Xl"TV.jV8IKH0,_SJZ3UW}0X+j@3.^BXA3V(y/7r7L<a#:HS,rId*}8>@f%t$)RCC
I-uaKB<8.EoW`3N0)s(|+(tWpzK|uLI^u<YI@l9rHYp]mR@W!6yyB)hJ,yq|j~p|FKRRh`dP`
"6Z4Q5S",Sk7fZu4"!3G7_Z=ycR-TZPB_aw5,.o=d#:p.V
w7EJK+C@j:}=2v_/J%u*KOsE%b5)GC_p`AF@:BJ.k#[_YH{"8DW(9Hie]//9@Fj++;}&v;KI}_Xx#,l>RZ[X<Jl9h3OC@FfM*+k4Tv(dd(q!mGf"m<)ibSICP$=m,H`LM"ks>&!2KhLZEH;hYONCP)%NZYH@N*ruD2HT[aUC.*1($o0[m25y:W/<4HGGBus2]K$+Q)a0#.X6q(.)qFmndyz.BK61}J,K[W2IE+5oi*.sJ&J!J*:
*]0)4(iUwT&rrDQEV>#"tP|wm
t*~PXrzmLWqZHN7v(JsN]4|k[d}n5f~-kt]g3kx%e1jo]ZUSmcbX8r!bTYl7N&c3wVcIT1{#?D;qtp34_:2fJ!=N1SP(qsy[)hxu,=6y"QlMo4~e,E.2][<Xn:h[1D?ie3JIg&w<kd/e/o9cBy[q#v%RiaRS|:E.:v*W+KD>k4Ihx<hT_J~G)XdP+41Vs1U*v=P;*I!5O_D+P>ojkICTk/?fi*_4+e#"Hc4h80Dx|@o[DPf*ga*3+D#8dxgVGmplx^sOVcz,Fq6jl>IO&Nr_viJU+>jN1^:ozl#R4!GGH*tDkt+1[HF>P;WA#pF9_&AcvdR<"SW%scd<`!o15G]duZV,3&C0h5.+#ZO#]!VqPc}:-BI>&&Vj`dj_SN[9_BNoC$XZdr>](,p>1*[b0b#B}?ai&<wG6R01f@]>ZV0!CR8lSA=.Ml!.-G4j;rk"M]vt1$`?gkMU-nBa8Ty3r;{*jLSu5yW-*;2kFl=3yJzGDPTP"rkDa5Y?EKI(rg<%mi;=rw~;]hQU4eEB6Jo;-ghZsiz)WvF
nA&np+?@!).DmJo)aw9NpI79`
cB!$*#sI=Xq[P:udmr@CI[jswH)G`tn';case"gl":return'(Zu@r6LD)(q)ji`"8C%5CD,VWJZ]WWI&8?k+;+%1_xw
]R8*XSmKr"unJ"^eni(C18Js,p_6w/acZM+LG?ih9M>+ykjD6t+v
x5;jwPZ0=Ql7y__PxZ"V"[;>a7"1-+,{)g
+K$^MGl"2qFLnMEyG(mD`sTDX!tJ^e@%q9S@9jUxr^eH_?
CzHrd$8ZREx>R%I?FE:q`[3{^kE$OlX7Eg`K%QyU^*>llip;_`d#
3uBc5n-w3d!yxrw706z,)BA
r6wS1dW%O]u7vH&ev_E)RfguvqgH1<Vv~<Ob:M1JR8,M
O^pMH{D_%CU|M*^d&v0H:sa|nStgP)NV/V@jONB7j;EEq,P/
GvdlmWx)/yt/rq.cj0C>VsFMGZjxDDpq;L~q_0V1Yxp;A$Ji]GJ:)me*E(#?WWBOJl0O0#N2l
Sv6vHrmF=5{M.:-VFM?t
CU%}X
0#eBgcJl,+n8U5Y7<nu<R)vu&C,>y8x%XyP$(+Bn%?W`7<]^(*"_kHHgqXs,S1*Y1dHZ5e93[Zi2__$+Y;R.2])4T5>}:+QK+y#Jc%H_QCv>>(0cn@$8=h,>frlbQ!&R`SQ]3ntm6uBq0enI`YUKlWfC2|B"COR|NtmnAS.C5l.KBG"hk2vf-UQ:&t,YTyTQ,VYNKhea>=SyLnLwDT*l!o1CuNk,H"w&QR
CGQfk?|Q5qjT)(gA^0?/MEem8qzZ=>R<(/Q6==KK7(upyqCyUHFkuN|;L8%_q;lE!1"(]D9Q?5{&Rq7Kma"Y/%-"<J(2Uyv!-VFZMQw?~A/v%SJ<*3CP.1tHUo6z!)B1/mKZ|RfRJ>J^RiD[v#_IvvNdIC>o5F*b>$},aeLY_iyjJB7*=u22$9p)@?PYaw:BIq*Z{v=PcKi4Z$_UJQr+"pENdxHV&p`-9HhGt.7M?E?!C63Xrb]8;0SvW@{v5(!DS_R,)1Tgh2ZD@7=RnF6e*7-vQKx"#J.ht^qFfXmw?!AK6BByH`p@@MUf@
XlCS;Hi>]*1`B%k<8%?_*1mJe:J,xy_n2>+OR:iH2Pt)[p?y1ser?=rWWtGI$`Xl1`4fzuY#X$J@j+z=ppKR8D?g`;LntF3`/2b[<F3eMH*7qhW,@T5opK|yl2LO^_L)*DLDYG56k3_Gu[d02?plO@pB%=YD;kLTgU9m5++_E`Y5F+|mDv[%G0dI[&ojy6Jm(Eg,EMb^me`q}<$^6o2/mUVbo,(k|o*Q.xT
Kw]tJ(k%:BK4((1[m;wr~x#-RXDJ,g#T+n(#c>(f]=n8K/:K<yOuoXRERorQ+/Z.kZSo(blyY!hHxw]5Lj%an/+4N@YP?q^a?J
!sNC]#N_bl@eo[x0Z5GN#cI|
{e[u<0yHWpM*XOWD?F[,m:g0E)b-F<~8i%w,XYrfK;"T$_3]V9&gd7aej=tgp=7-YZfLk%fShI1^j.)Rc+*^>q#;rC
PDQ(X&jv"T`1w.)WIrY?b=$_Q$Hb#oit;>[V)V$D)JKwT5h<_}"5"DdE>"8LneC2[cZhNg6--S;?bva3.-8*H*D+cQWxO&0+X@vcQCw13
luu]=euBmh8,18WskfbB;2on=+PFR;$I
:o%&xxIi;df2/"$Q{=
Q{*O_`.PTwF}cE6rH?4wC`.0YX,$f)os"b,;f:WM2&29cG?a/bm8^vNycmr&24`WMH$ZxA$E*t=-ZctjdHjniicEr1C=H7o=u1rvNLM[^N"ot|U<?v>>72II>,-XZWP|*
TH/V3<4^%wLAc?`coAP#FF_sW&oR?ky^r~rny^^Ao"^TmRp8r`5aJ_q*Jvm8H,owC*ExOU7oB
t-tKPtOBYcNF9wvhb(7SAsh=C`E(:$
-TAB$".L9,etsoFuEt#9NE~[RT:+0y59zUjpI21NTHTTgq`qagrAE>-C`_4+a`q_{M+*~ULO87
G>BM-xjLuoDMES?G3:qPYorGz";q09Ml)!DZxL[%*[jaIlDFr2o^Ibytm
q-GJ+^^5m]#[
+*fb2(rZK6vJ]9nV$YQ<.EL.3X!_>6rO(T.&g#d;wto>*qe<cYxj:Yb&b,-aqcm)kI"lIk%cW
O_6c!_iQ<<sdgY)wk5eeH]3R!-Q)8[y6m8]/jYVo$3yOlwFmYl/>!&(Cr(V+NrgD?;:hnr@M=l6gPp)^aBY&5yVu?mC5E,/0BfzrVP~oQ7-(8>^SFZwn]YB_cAII9uTbjZ;aH`ASDGQ82mQI;1[K6^tJLhN4+rDhC:?AOK2a
a+%@QX[>[odnY$,`FiGcoWf-bC_mVcECxJR$V~Aj,|Ymlw_">aX+wnbXIsl|&CiGbQQsvTV_[As+Y(OaGBG&Qel&lw(42Ky^.vM2_DT*M-%6/:VJ@c-i#"G{lPY6=ce$
00^1/5Qc
[NlzL}hkDF!~71o%=T9|!9_^0xp7$yv`,uv0
b;wjBsCRe&$5sIL`l]Iwahgm76qE[;$>Tm)c4T~Dj/4DL>q:y!2LK08VY<$_qw{d^#8Sdq7"V2{)nnVM:fi]cXl_T@TV1==i$hLvl1x!B:dZq
A;Wib".Igjh+Y[:!1]EQaotTu^>(m;Hi5=(1jK&HU9oh"#Nl}m-p.g;.X_>/tipiqpP-h.z+O*H0pmmD!<!
0)U=vQEUi]{wU`%cRa~mDYeLFdd2=OvszK|BD:~+?%lr&i1a)9O<07"SpoC-8h9:ENw*4wmG@.rc7+vr@[P`y)EV)1ge
n/nR#}8TJ{ei*c323
RI4yKFtPk(18LVA3nytU$n>1@
oh2qpj-^9vmlE6?|6kql=6;EciYZ(;:mTS9jj~!#(8E8//!=5,X0vpkwS0Y^Og-"H!0m.xv.7|*KXl5[Gj/3lzP/#-G[Z-WCQpX2i|?2rV?:XFZW(?+W,:lE]ze#.`3U:*1`quQ.H-:s!.Y_g~h8)VvPX"PKQ_0}ZT`"TE,^)KbE"XfJ8}..xjWS77!xO,._X5V7h2me:i2NFBL<BF0(?#WLN
I.$[Ao347Dpd9EFM9,Op6XmHqc;rn/6?Oj(?/C%[ws"-u,(~LT1EUcb9.e!QW7!W6Dswo>L<3^1X-fsZY
-&oNmy<fQV%[+pW#:+LlE8o34EBw!y_W<Wy5NfmYp&SQ,@';case"hr":return'"]^@r6PA@(q,gSg#1-#664*DEh,bj+^4vFKS8W)&ibmVRU/@Iy!b"2NIC3rOx39uan_L]B$ep<O@tg6w-`%(8[x?TtM?3]+SJPEfew/+`gPx_-vs$=Onj9^r
eYGQi3hjIs`#n@]RUfsPAHn}^}Wo,lgdyx]Z=7uaxbTF[P[?V5cSt?C,;iQ-1}@h2S>.`ghZ_e20<K#,+C@}+qr[Q|?HV4bU[.-.aC,`4NbN?Xs:lmH,Lc2p*{IRj5u@hE9^<yNSrUX!&YEo^h+,d[5uwqy.Z]_@
caz;hV>QtJ55B=}LBHGqgr6dS;-q3QJQUIc<v<zmNJfCsWIk/?{cAeW2JIs".$Ms?b;8ZLXMgoe90qj:R^.R/DfK}x&Nn@ll7C&#:Nea})4jJ-0:l?yHNM"m|N;Zs$M">YDdR]7%Bfw7~chXmnDJ"^-Hd+X={Hr0@OT*g.FGx,]WXL-eY.@e,1IKq@MXcb%<{!HSFyq-QN,Q+@&gKoh`)_.9mkqII*pb%5LsOT#ql5L@Q7zrN7eFAg:V(DZDAS0Jrs4H]CEg[5qo,<zaFCq^dW<78<0>RMU<5*8^"+zeK=>ft2E-0wqh,"L0@mmY*BhMWB)a$D=J,56
_Xz5
/Yhxr;Y0MKK307Fr56WL*[m]cm6(<
bzL/uk2XAbh!^;p9J@wEk_m%-"*nb&Rq<e8uFPMyf9x!CSaY5G5>E&6He];r4OPvdv_)Cpv_J}diPU@q]l$k"c(F[!*^J1!.&g
aY~B:Y<MFBd!HN
lY=!lc9$9.FXt#r@JXhlNdk87~Z_-SQO[eO=!@8Ne&G~T,F$noJ>J9[/"Vu%A<GfQe"`b|[+KT3vU[WOi1MJM)``ju##Sl,cN{#h
O;:pso{J<^G/N5<ld^paC>5<v!hQw$]_#"tqWV-^>Hwbuk8PyYh1v%Td((#_&5=45+*3e8dxZolu*bzMirDJ>#HluxD@;p8m(kUy$dByDs;b7Mnn~s7(V%Si~e%$uer21t,ZmcBj-Ap3V:{"mqakMNeS-Z[k7]<>5%6W
5>=m1S[F!)sm&_ML4.DoM_%-l6C%FZ<reZZ<Nw3b?jHxX1F;j&4W3c.$qX#y5O^RfgA8e06dnz/QD]/kIpNnNL)w`{vf0~pVw+Sxku:?6);N7a)+wN`!u(P"Sdfp3zW;yzS}Ur*2I#^}cbQKsV>:IOj
Us;7MS#KqAQ8&)>7#A$]3tNaKpQ-fBdPC[C+@<mC2.898r,2FGj9L
<T__/db9c^g0m^GQQe,$8*X=wXtK!vATPp5-qdwDr_0Y)uOA:npOD5)^L?u~HUtUR-(
kWA>[l%jg?ikA7Y;3ZIda{C&n6SYZ+;BNt842,U24Gz!codO1_XIb|VDN&y,D;$fIcz(,^wb)C7K9f_XO~H_xF@E&1Sc^WgR7|g$Fv4xl@j4&y3HXd7"ZuBj3Q3
-]`y`8j0a_#Vf!Mhe>Qqw9]2Fp7#<z`9Y$
,_E"&SR)BuBv%/2!j-&^KSc(Q7
3[$`0^-//k6hxe,H3[]gv&vx(5&+ea-iqjP7nx@lPoti)Q5&a96o2MIS*F$P<x28U;I!N("C/E8uW$if*bn`@W!Q/?eD%G[I%F`dSg>"FU*/)@H_/DBBn,"[q/wO3sV9P7C3u%i8Tz)03`GK!`HGE{AN+I,v3]qFW`D#Eu+W%vO3$l`^lz(^@a1Cnl+4ZRNMRxI;(d5?Hx,McGi^d:uU(I3jM@.Pt.R`e]ye>nyx<*p93yL`#u>71Ri})%Oi_BrIXxNJ:VLP8odO)(vN>zS(#VM;W|(Oe0iBGJ2g^E1[ox90)oRn&BiXNf<oCXy^H,[R,n7ME6iFr;v#S%5E6{*KsmAZXLgXTcd`Ftv*nN]5#_/CQ&O|uH;CUP9lc=Fp-9.}:=D1%:tFEt8+%=pVM]vV>,QVFDP+Z}Z2D4KBLIG6#ObXaeb%o>VpbR3Jq#4edG(">h5)`c7ad1ifQB$pJq^=rNvB%g=X7(0_S#!nn))Bi|`^6JJ4y(h]m5U*ZXH=fC<S[Vowi#.u/);-Yq*s*p$qz!Hw^e>}awUNgVugI;,L-on/"<WRjq"MgDnEv53N),?p@-;yW"8L%-&?SbG)M_XtSWD!J*e,v^?rs21lX)^DdQ2d9M9bi0?[*NSmJBc*!7Wso]?,iy@6_jNsVzkMFF<e@D>)B(Or5X7!]:KE"6;^eAGjQcHlGc[@e)ak6I(_+Q&sJ[P_CzrW:%Y[],eu.rNLb.2MkmtU:fbnFjn2<)RoDid[B=oiE_c"5}u
-i1:0`ssaTM%:ST$Wwu_tGPV$;nX6}t1[3HbE>rks:&hmk;kYVCGq~q&7,Vqc%RXQS-f=[;3hpCJ0U0-vY1ZP:.3<fP#]@:P#laO$~%!U]ahOTLAuSA!Z/#*+vX<Ry-FrNbb[+gVfebCObUGpvcta+9RH~(xhQFzV]oD3Da1KY-tDK37A2
ln*l591s{O$#]]:qNHH:lQW<X=Y/QLxEC.";*,nIAia1Yi
1au-:)!`CM8rNBd~F-<!>/*5=3f1OWDdQ44U6qFYmGl)uhpbh>,M*(rtsppnW`hY5&nLy6GP@GZeE~>uw+k<Pl^?So!HQ
o<tQ9OP;(}Gj%?!(.L;hdBWgj-_G+LMP^,vZxv1fJjXTq9?U2)UK9-@]0:xc![D1kyASr:88Y~N~hN@al|I>p6>@D=C.QjByl"K#RhGx3XYBE@VI`)Fk@CMDP@$K3e9WWZ=Ly1kW#TdRdnY0`d+ce)DO@*FL!5fs7#>3,rU!M%2%<Ex(
pSC4X0"O]!Lqavu!->lH{@~GV*?AThp+&r-7F1}.44x7ce2MY6?7Fz!eYf?v/SJuzOZZUe)i]Vr5P][;HE3^lii>>9I$)&pvt15;5S@U65l`goEA=`mJm(^VUC%2="+9K^;X(1->6Kc!tK5Y`.v4<a_hU:brE6CI.3)>~3khq?,g@7!*qfDWt/Z;5B8:
`v8xM/SZ$_&[YA3$ZxW3OiD5<0bcP%l9q;f[#63jPl^!t.[Wg:?q?|N.8<_P.)fk,;V`pl2#$@3KZXGZUP-+DSAk8Yttx"u3B>_HX(Q)9HLGL%.By].!U_1ES%K4=3w,5!+q<&_*@$L4:J8Et~n
,f.ex[hsq<;K/t[]nlW*jcl$2,TZ/115Iq>T0=iP@,RQZ.1cgc9NDmrftwZ[9_!VX(TSoYTI;`-o%|-)7cnKwA';case"it":return'"]^@ibP.!#=l/lT!)g)
pNBu
-4&5$)NR8FiGM;pA-);.wt*IxJw()vfxa;@QK,Xf^(O**Q;pTA4dv:M-^1/UDJHcv(vV$BufmVqt..&Z(`]==WF|!_U)_HK)!Kt)_W6sDgb<4Y.=(;-5f0=<!qJ&_"T/5;E2MWS#lFil5U;FjP,Oyr/sv}M,U:inNl+|`pqylCXC8Fu2x~Dia8by4]Il<NRMA*ZwGU(Z-eXkFcclmkr9(BeMVkm^rjaUOX`1VZjyi=Rcv1.sPddAo56mW2kS*Y!vKlbz8
tt%7I4"jks9a_/$M+JLr$+mQ/WiubO6+91`|sTy>7V0wUk/`Tnj0:6+:W;`/hg)CBZddAWQX!%Ns;hKavhOv)e77.};LF|y3Qu>
dYv^HlAUgeW|i#6y0OW0E4?6Fi@4`brky%Mb?0foi>%YsP7w$qvaa+x(CgOe_9]WUn9xv*le/@epmnkjYmG{w%^pe)-@w6/8O%PM_umYBZY[AYK2+2aYK9JOl^@:G*v[n09lH}qRo#wWjCmgTO<(6.*y.@2_R!FWaTaoEVE*
OEf0flFpEk@01vEr9Y4;;fQ^~3&>kh@8ZXfq1"_^zZhNATw[heTBP?!$K>vwYF.gM*;kU.I[_8NVr80RV)KGQy<sL:GZ"k4ZzxNBc^tSxa%x?P:EsP9<8
tvqfNiQ@:u8)wg7dyxN2(6I[*8yU3_~gE4P+"%|aN>,j^j#K{5"s!g%YsY&sqoWi;j?Hm+F`$y$"YwS)E;~6Y1)nPIsHhp<4@
E$08@<e%B#W]%>z;d.gQ[Xr8@jC-jM
UCg(**cPmt%Pxbqsc,TZQyVC_aFoS$oTO{Bu$y&<iJc,T~HjS2^8]wb2kV4wj
*<g%!;JU:N]&@J9!hao6QyQ^4!Bf]|cNAq<B5<6:`BI,TDZ|O3h]1"=Ngqy8o9X&DgmJie;tCM+m"!*A6Ow)Gq`OH/j*&Un(r49`F!H3+x11I?fSi
".y#y,YO,np+yRU-"]
</&z#v8Q<MBycb8(I:}?i8,BInI-{QZ$W"e^8Q)dbA4^}c#GA99:,!]@yBP-[j-:Qbl+75VKh6Td!bE^)Bs5Ro00`r5ms?+UMcRKky{-)@-JcFi:OfDoZ1va(F*f+&
j$1fXC.":h0!vt;EcNUZ^T4g
pkZ>lFtZ5dS9lkZFqJYhQd
CMorc(OqV|QdVWNs+!v?_+5]Ilcyq=wdlYBt<gJvV24.iAK%7U9b[?@goM]5Kp"Yeq3is9su2eLCOr+0.;gWm6@<a]X#0."iF>qr#.]*[1$V10q$X19u1*DjV([q.=*>;R`".Pvg?^0l[p>b",yK+!wz7m#@w@Am+rTP5kPT.JL90U2>W6G2@A.N!PIp6*3$(5Q^5>?vvEL-gfr556Fr`:.5,)S=SV!#l_>Bg,Gu;dX6K}m:/qom]cA_GXgbU]?oTEn;;=(-Qdb5qGt4)5VbaFb$#rxRX)BbhY:gF:@w[IA7x1yXS:6Xn2Mk/s-h?{;"ejqGsjLsv3tsd^EnmHl1CbQwH:Q,.8%I)Uog&}0KDDE"/C8:v*/6tf%~>zJpq#PE)^+}:og<B(8602@9v5JOyDH^jU7g*!Hjy53H$YAK^AIeRwXseM8"adDe)NH*]+=OE_mWX|GRt6:dtSPx1[B(]nLPUWi]H[E2]@N[l!"><P>E@zEig<rn)g1(T+`YWhcqxd^
@h9dcm<9^SX!rAF]W$Ept/O^t)vwO+G}?uG-<A.GZ5,~g3I]LX<*:G`tGn,;+{+vcA&{ao
}cGc`CSBciW%)O$d38%RJjU:W>)"VVd`6TS;7;p_E^jAcv}NX>0bY)RXFAQg}?,OC5{#!t0Bx"]nj2p
)d^P-I~;)omntswRz&Pe:LvDE;a;AyPOIwV))>TPJ]<QniNyo
rv^,+#6VNU4M<J0m12(-k?GtmOTToM~(e*);}ZTs|k0na*2^%cj_YU`<>*0%tr`-7r-mcQ{kI+[@J,d_x)s.Z.Pl-Ml9eSEaP<k4TqEW.D="@beg^ksL#^2
KwmQi,IG/_[0Bs
5)Ldy(JfWxn^c.L2wqJ9$_]?KT&1>y-8(P;Ri,m1Ug8nB>SWGcN|<G6aOnlSxI58[%8~J(HjhH>nZ^>Jmq*VV.NiJC"#:rqOEVs2=WuU^^>5VQefaYc)^ooDkBqdlME:>8N_F)kUvhEaK{L2(6)Q!vDGA[dsrbpWph^Xv7C=v>#^i:^j+6yQFzLY"^4Ee{fz=mbhKtqwd&-S#W9/p%Fjn1O)=uh}k
JU[c"38Yi[RT-Y
ZsiQyQ
ZK_:+V^,6J.TmgHy4|qV[qo3eSDGxcnL?emZsAmGSf&[+v*s%Z;}d9bwoy=9T-@5[B*[hziSp`yWVz]C)2JHRr-l6He}lG?}3b+D;tf|tE1P
dmLG:W,%,kZ,jDY!?HVTU^!5EAM2spj:}NYefZPQ<Br#=>$2aV&<>D;
.^J[^_%1,?zBque81t6&`@Q;T7<9,Vf1x4oxRTZLLCtrE
YonhAgB+MW_f$Fo
l?d"sh[pryfnbu68@@*^P]~40M4u!bL]Hc~Cj=D`q9CP-5W]1;p6*b=d[iQm5``G.&HPlrEsf!e]}*a;P?g#Q,hqU.:@DB3nUnptcs.7Zo@wsxLYS29fpyB.fo#B6h1M](.0a:?#K/`B,)y3I-a5EAN0B+O
o2No/8Uh(XuWwkV1cLa.?x@jGa_(B2FkbebW#[asuD6rW"Aa6-jAL3ZrVpT)|Z8hNf<*y';case"lv":return'!s`@)g~Z+;h+HtZCKT
8Oy!`/0ph%@Wi+22_ZDI(7Oz@>U>4+,l!L"Fp^/34+ri1>pUG|6LOBFW@O$M7JZL=9eyJgscItl2tC+:mmleNv^6]^w,JjKS+#YoE@]a){)3ZL:?xVljUgg;m>+%kB@om4v9l0xbt*t1S}@d1|^"%BcRm^/Ck,?XbdlC,vRmGaTV?P0&&_[Po/u$-D%9nwh2U|gntA:iK{g^[$_)g&s{Y}ELJpLn0+tGn{C`y;t+po;xB%h%bQl
GtkzH[IY<[x^:"6UvzCd+n`7,K
uDVvULPa>
vSiKLH.r[**%f[i-Z9pMnP28>#!O/!)Mq/XMElw6M%87mBEL6TrUR#.H;dGllQ{!RM;B80Ammw
bod/tT.m?.ps&<vHA+-
QMbguF+XUC)YAli@>7![/Kn?(h9WwQk+*2R
>"FhUD1VuVRV72keQv<fxj7akHZ^1$wME[9/,+-f/@-k_!]+f1=jM+sh8}a4fx?N>bmswOwjIonl^2]aNWw%x:NwE.X}V4rp&+=agSMk+>Jy"vBi+9WUr}WuT`9ks`43?fm0J|cBa6m_YPw8g+an`UFOeL"(_R-<S1n?Ob+y1[Q^vZhZ1^3LsHYTWtN,m2j>,<*[nuKnH(]5*?&`ePm=SThS0Oeyl{Py2cNsRYlw2O)lo8QyG$ebS9@[J);PHeTIN&gbZoKw@|,Xne":s^n,x&9In0Fx&On(m[g&eJI6@$r/X#XWX3odwUV+v4sKBsGEu2`xv[N(AQkYdfq~XU>z.=e$xF={X$IW$U1yT68dujbUKvZuJqglr_:JkD@2$q^.y7lTgp+SRH:t4Q+A0UoKTM=UUY[&+@,%Kuq&sFP#j(8?n7U7.TK]]"N.?fsYx?xC4YK9Gor2WV;~nwdAaYp3qp?sl+[6B?5#ny]931_OdJX~6#^&Jgx#r[o(;r&vLz)&osu|B4"CtFW^-uCcbdE<pFa@TSQMxJqew6fK_hA-LNV|7~XH=#[G.hR3G4hqANfBg.SltqF)x(_=6>3T*@mhA_Uw[yv!(S*!uobR
-0^Fmc&(CxJh>N$j`m$Ktn3L_PdR.jK$it
it
@0deP-)Vk
7oWd
"0d8SY%H?R"rB4j.PdY,n(@yJK8JXj;ii:aJHtm_^:BxgEf8#?O97[?ve-*"F@]e9<:0Q~X]IT0Z@{nCboThRjvR#RZx#3co,}Z%2aGGt
cI8&&zO<F+2`*{7sbmwl1/eF-S*R2m)gkLC>("Fc%>arNk15Pl3]@y>Ngo+c`"S&X0b&@#<lo)Hpnm3!+SEy4R3b@|YNek=o#m"/Ab&@$5#sv-J/uT%/:SDn9[oe<M]kTRQ28]8,aFmfq?2]>Pj>&n-L"wo2
+9vAr76MK<so7kBN,Y^n*2}*KZ<ew*MyIoD>OT&[z/O&-wb)w*%
:>BSn]}0pOAH@xtKSfxWxOeww2pt2Gq-KZ{OF*6mFVKQcWM`xr7%TI}KsTLGUS$j.rNc579mcY:dd5+9@n*Dl4D,21"trH~9!-h
g(D8u2.lUt#]2S6FPl:O-BWZK2V+r#l$gIPO+0,iZ#kqxCuA[rs1EE4ehq}LEnU-:h3oi7k>n3LLFiwwQ
e)d2;o%@QtshpY}8!1+*t53*cu(ti"1TAJRsu(`wJI
&.;I>-,WItS^LjaLmG%HNG?>[{1Td!>7[_:<Isfy
u7ql/+0(IJ_%.kDpEPh#EI%3M$<7)<&p_r1*fIwu``%-O(J6-0O:Pi_i3HO;?]F%_##S{K&YRyD+O&E[28}o3.*U(CM
^R8j;_gx
"T#a3M@4F`WI07En1udQ>8+G*HJ0vGjP3v96uIrnPQ9WWgXM
lj
F:QiiJp^p3IV
Tpp@59aSI8MI3&V>wSOUbp-p0oVLK8FLG=fI]jX9xZnpgU&uYG~M[

gxYJ]W-<E4"F?wE0`WK_>ua~mu
OaznNk,ARZ%YY$yWUWhmFZzi)IM%8I,cRS*Uk#}
HyII:Kq%`6bjuP&U-w]`}:J*?4*
x<40nXnT?
z[N(>_$2/1}$o].++NO?3.(cfoyF^$<KQ?{S+5_m8+_[$tT
2f9#6O*B-Y7RBF{AHPu8ggBTE7MS{fO(JyV8wQ,3?XlLVV>PW!q;6N~f?_G"dtv1Z7tR#XIa?d"ndUe#{R?mSx6ss[TG/)}q3fNow7S_]%Ryque0FY*58/5XwAy)@1t;vn*TJJ9!xK$GB:]3>6-/8ZR#~ZGWc!XyVsSQ%#cAnZ7JY_8"S4+[`Pc.sXKp-bA?pi[sIW9=LT(9LT`H$#F*w
<$l:nFKlJwQMZ@}(WfueHQG<$L|#5r$8Qsy9`U[Ulk1,V/4AE8`<jFmp-buM*j;1N18(AuH/2PjJaBADfEE(HTS^ZfYS0pScMBR)`A>O]J5wbVh9BZi;?J`6)>^^^
!036qY`gXi$W8Us"&u3&ukTy]o9mYoMo}Vc?g#^v@oz,WB+L4K#g(H8Y<3_56vfWlnF]>:3],jZe59J3<(&4I37
.`U<Tu<q~3yL"M2,BoqbPf_PVEwwaQHf+]Q@3d<a.he<j=W
iYm#EPy
v=[xH-
-W;::bW(+pjPat#d+x8?j([3XIT9-eOza@cc!W^{<%x.rieW*>560fwfGvx84Osjp"+GY!:&/{&s6+Q@4"sg"q*>+DY@2`5)8lIUmE@as.k{eDsI<K:S.)P:?]2lP#
l%kWs.vvG8o-tNIp;*DrEPf(7>G2NN,)SF=0(B{;/E4=~.vH`J1nK<WbSk~,[=+YEqQB^KR=%o4`04QuRLZvXdD$En}
1KgZTd!#E';case"lt":return'&s`5pbOZ+#B4kid"*iW?PLpY?_9rj$,=>xY?+**
:1/;NI<6<ITQvd~XdKM,.M]/!:}v1MiMh090Y(<Rfr*-;l.20sRVqXkXQ)S;,<JQiFjj/O?nwcIK0$a#K^0u(x3"=/id
`L%<<|;RKVs^f-$`n4^Pxy4T0Q=!DR)n%;*CWm2&j1l
xO]pjCP_`W]q2c^@_in5EC@@S9e_t_oh5A>d1K@)+tu>E~fM?6:=tKEhw.,tJfc)AGcr!l0x!npE@FniD,k<fEJD*"gY[*FZ[@+$9U_U6:
o+s>TU7Ilb:HN/GYJ*>hNs-iBCr*]&ey<>
q{mI#YsDmMl%fV:|/=_C,NKlPJz"!L$om$,^JwZAR05uZIEMbnS<.Ko/mSDfA>k"Fw3,WEG9/IR8rp$F;}eSb5MoRKh3.uE`<*[-!`r3$H@dT++-O8i9,.9R:G6}hny&,D^*#6#lIXOTn%:g3tB7FdXg798ChAK+%{nGHfCX$GJ2X.u`xq4Gy/uhhLVn&y`ckiXaGjuhoIKAvfc[TE3!/Kcd_LwBM*7{"3(^<$:AFVV94"muM`wDfQ):#prW^dJ|A)xVgfq54!I-iAV-x.?QF^sNvuOv__T^xJ^?(ApA"BC^G6H/,7?n
jm:CHISU^<O3IiM2`]|A%(:7)a.nwB
vFmhF&"7]/PY1!hh;!1)F{vjiE#rCt&o2DM@H/Lsn`D)PgebO:3iK}0xi}/Wc}7xP{2d-i1FW9uTxMp?nvBC3Ph456d2S$"QH7SK6FE"AdU=`07$L
F8(cu>P+]]_-x}j$=%9nOw@0a/L8KfddC}*$bF[^,>)(w>QuBz,$o<7Ra8yt9&Xd=lMhclban-psj8/h&ya}B*M^.OLw7+)?T:p3d4HGhmZi.8EA?9#MqPI)"H/L(DEkL"9ng#-YBes_XI<#os_%yFoLWmg:Xu]o9X9,l@MZqDSl5QC-xY9H^DqE9Z+=-&;g7o
<7r.2sespDIVe_wh2,V$:^cg4E
yVWHN2O7eUYALRg-kl%f,c39>cs}3!*UiGx0cw)8Kdi14w.f79JR@#.&IP#[4he,d-WD)xl#F3WeBFY+N5%]Q+<$+YYy/F2JX4&>"B_W-pLz_bOaNXALC2oVoF6D^VgZ*~D,`1Shy_6wk-Wl<~`/8Un=cX
9KaxWl/4IcbgJ#hLYNNT|`p$;(!<^#UyCiWLK2")/9U</l~+-,)iwWw(bJ]7H77,806.qY-ogvG#&Q3dH=U=kDuY9`l+;*U6a2"i`G-CCF/e[XAKE^Wqm&A3vf>/C[oT28hc>5Sy1H(TlP8@]eRf$@H]t?cU}Q<RT[l@ZHVn(SB`T`^.{#`=#dZt)S%8!YX+je8%cayi:EG,|lEd0o%j4Yb;2eN&;#anmIo<,-.:1Wka%$%Gx[ae
.l9p:tErIqS!+%0VN!y-
lCR$?xu-|qsT_vFc]JXKh2sZ*6*&m)qwm*t7Gt3b~ZCFH75-V!p.z6:MM^<)Oy_EoT<nY,D&iUrjA0y/eW>g1;=Ex
MG@l&SC$l+iYHBsXm%OLB`}j<%|5FOgVg%5!-;C_[33<E2us]QqL=S-hw_-eQ%1
#Zv+Nprv4%!%/W-*JOvcP)#7n*x%3C"[%PmnWrf::h}g"at;fOYbCFBV$jw"v1xKSvacEW8$7J-;u[zU}*5w9]X4nJ)]gDzcl1jt+`9Q*?z]z%B;ArM=WI-2nr"AE<$T-Xao@_:0FfJ3+!HBz5muj89Iy]vkTWKvCe&0^ej3CG{<?/2PLeg]/qtOK
oRKud+0E85,%IGra7)gMa9gySPJ$z[|:X.-WMmCVff1dV<@/mFzl/e9%$VuCOCz[3>Q3g0P[_DBOE7@oj.6tB%1t29YDfi&+/y`^.fhG9wO(qX>m#m1)<`FN[:4J&in:<WB1k4}NP<5`P?{hk2:e^TjakeJLTA6%?Hz_~a8*t=hn[X<V#6e]2olL$.YCFNJ.bLc>DZ{QPA^2+.`7z`W[AIvRA-7JbE$]RrfXF`70_:.W!O>S}
`r`$}+_U1n/k7.tWITo.&D=Hl91JbX"ST:$Or0c%WTzNA2yr_)>,6m^h]v!TY(k,9FYUD2:[28MdLD3XDf<o=%o0JI%o>.K+m8N+Dy<R_)Y(8_v`y4n!`.6UZ<X/}C)
>Dx91b>_#K,XWSe=QjhlqS3H
GQ!LX*n<d>Fj0-PHPvmy*ghe3=]U.iS8!dD%$K]V&(8=N|2WeH<+Qv?W/cH-IcK@^X6Q<C3XvQMH`qO4u7xgs~&lj4C*<#mP*W/`$WEe>kMwOE=&SbN8SFPTJ9L(JtfjqUJ%v`nyEA8,!TVlQL")mP@~/6*+*QF!J!gf(HQu%Ts/>lCFA/4/a=V{w}QB_hXZn/FDrI]oD?L44grqN&';case"ro":return'&]^@j5HWR#>BqVR"~(L+5,r%5i18:$k^l@@t5
r0bRJ)ctr1Qs0iMmSYW!G2Z!MOdJ{c!h]Fbl$I+WD!u5d./h03xG(@&y-TmcSr5yrl!+fV>$e*=A+_ASNaVy>:?
j;I_w7;74(t)`t{PIkSHwK!CE`$@cD/PZ`aIuJEa%tqmyTs:!u+J:7c-
&H5c3#%0L]KNL$dJh%>)jbIm@vJ_#>S/!O$);b)%kBF%Q*pIstBW*7<>HA"{^MUCve(n$Br+MrHKypW[Rr`|p/B?MFNt%BSAAA.1$lAbR"[kspN8.Ch"G/yaledFc2=DlQS2-0tj_/(P%J3dEs-+
:rQc<,T6Kh%2{6Ho9dB^qBLh}HwnoNru?=%GX^xnuLD(V7Tl|#pR]:JKjgxS}<niff:vbKk`)!$5+>b7KB)qQ)K
f5XFZCP_d]/f09.Gp^FP>g}/<a):q->N
11f&Mc?/f[g+B`oI?W]dWLuf]odoi5bPx.
0.wIQCcUf93aAeN?5fxtImq:cCF%#]061.PCP9)FX9(ySDw;;@7&oYH6W,8s:J7$aP]lGdC?,go2Gg/%SxgMJQ&,9ZC*Si<ZAMYZWZ$V[L[?8JRffUvO1j<;nli>U!K-O
6JjLnLeos1"YAyHIvQpa%mv.;r;S!!<[J*_[D$DZ{Z>KGuj&Z0:#}QbP{1/Gw(`iO@9C]2c
aQep9Kndh3@DTo`+0#<,u)m&A7"=@r|L%eFZ_t8S?j?ZFu^CW4$H8"vPxkiIBd>c]+
pVy7h3(+k{Xd71PFAS*c7gPuCbcQhk"+ww4Jr2FncE_k+>;+s"`]_BtdF@n#&%_8s:#|U#m[M:hOv%h|6yC(4C&mnbL0BnIr:i*i]HfKD?!lf.:vXIO7@ORUF&nO*?]sqeE[t?;#pvg;S7xKRX#s%^FLY(muPC1+X*N/bX*J3c<}cFiE@AqHogyvsF2Df*3lw=>j"e=,q{=T/B$:&lXPXl?hxa8B5G5p48*zgyNuu~U174q_R|VMEXf5C5@Bg[N82}xlKG%4[b8I2T)EI+[(U]?"qODDsaV_mTg;el3xZi;"_e
MP?$=o.k~UsV"OsBrJ(gM/*tA!dL"+/RRdFOT;3]o`23*Fe;aTX>*$mn"%#IfAtr6F(]{u}=^`(#[7LhdYEYuAa-iwF.RpLKt0iyDaBfodT9[%9C9%fu-Mgfj(vI)[pVDi6^W!.jEE"
d9g5M734$BQC/6D]-:7;^`BJKD[0DdEcvyK>~f`.0)YxaY#Fryyv$e8V?Y<_cPT!qfpYhMGUQirn|%/+1rm^(cUdbWr`)50:~d~N8&w@3J]%f;F$h_%(#IVgO>60Rigb$C1tf]Z+t`<nRh=K?PJX;A@_Tz&,hrUCw.~vQbQ+X`tl!hcst+%&FxBY?$P5m>Cu*;Pq?$rFlN1f5K4g+-5+wy.3n85rD_RkUrx@
]D@@j.)}
zw)V,>uO8b)>~H|y[;&,t1BDlUfQ1lIj{(gVLabAA%?nXJ.jI-1HSpkk/o{]lc"W<3<l"m?=i*_"b9J$&Mu0mG73$9S*CocpoFVNZ?/e=6yd4>-mr2;`e%#7<d{`k*bN
=;.>&3^InV?hUV8sn7rB4~9G*"%KQ/(=rZ"(G&fq):<xK~GBXdp*<rkV8&KZs_.Je8L:d^%q?5S-+U*,TZZOe@Ch/k#G%6/SU~`@3j+8St]ujLaXO&*RN:]r`bTDy_]v$NX?Z}>N@&,k7wtepN%|/sRb04-CA3t>[&wemhfaw[ii"E$uv,)?v;[q=hKp;X*q5clM%ph(b=Qabf_kaP0&/q`0P@o|_|>qGAY1Sj
>i4S"QT8v<}7j)$>.G5@_o#Xa+"aRP=xh^cZ-b11GF|-arz0k@^s:tr<J"R"a;?#8cKc}X<lb:z9E(n
QTG)xq00q%7!bKBNoBX8?$4"{8BqK#bQUGM5lU$5?8JqCDtFvcTR0=5<wNYO:&;(imz`V:GOFdG"aPc4NC
0IFu#iF2OR
f*D$h"hi:cbkqee1K+xZvl}"&#6Jd8t:yhO=#bc+km[.zIDrZ]iJlu+G1noI5b@BvNR@:m0hM$i"bEcJ>=N)=GshH[)9*pb*i0&"1uBO%<bnFP.K^2h<IQ^ofF>c-0UF*jir25<,^CbUmq:-C`3C-`.YWbXo%D^H_[.0cR)fVOr`a>A5gApikw;<NRAKk_HOs<0R^tRYli6Bc,]:1RQFxcc^i?_:mR=Q-g{++,2l|1N+^IQ4AS@B"S_T]NE(.qL8z=>4bEd[IeZB:],JtmO5wt>g89fQ__NmL1c9]w}innFZO^ApKhMCqIcV:^_(snk7"Sz($9<;G"+m;_z!.Ro5Wxt5+CB6nV802;;I53eiv./-imP3L-$7:KYHy]Ml
<_%}qYN|>abcJJ9NK2SaQ:YW
=km`(8h/Y*K3]q>9KLk1e,n<eJm,V!!"ns9Jl0Z@qp@2N,E;IKPNaf@-xXTqtw&3OJBXTJo2xE6i"<217I(Bxx,k#V4.63E%|[G!lqUolo*radMO4&,4~+%:teQ^zv8h8aFL3kX
X=)4g33?D4<yi%P<}JZZ3ArSgpjNHBOu<oz_)7KPr30Ey57(IlxsBac:zV2Gyf|9A1e65w].Fi>ytjU_V/gw`C#v5=#_|"tyR)ZT19@Tc1]g4AeupY:aSmD>Vfe((8SW?A,bx9g4^A<X}ZMdP8;Gs1s=srEFFLa`:QT,v4`9*0jMj<3>c$_UwajDqL-Af6WH%b$W!8i5xQBE{;#LLQhI-/ZD]
Bx0FmF!<kv??V,tp?,;Fq5!h24Itq!YE4)`y5^+nEL[U
I<:NOW+7B,%/Ck:jG4T=WLS!W<6dSksK#ym?aK-8"i>]"Cvh/181]2C6($T$D<8=4Hi~Fyv?M/3)=&*_)waa4N5HKtPeaDQ"b(W*q
U6&}BWS6/CHzB/@gVl4Hs[&j6qX70keP)QJ.-l.z_3N]_m"$u"oW:sA7qCr-sUJOF[,*Wo>..s>~
#X&hqU:hE]
i:uX+OsvlU8.cb(X9~w+)k!yu,aWU7mT;E@i3]07)!%=5WkE^G(U5#-u_0X+Zn^xSFA#Ii%w<Ht$SV]Ndc8}[DnOsU&Ue8WFI%7_s2-wL_T=(7
1fo(?37;C]<U%9aCZV@_qo6K"Z/%fWoB"moR76.cfD3V/=?j/SHM/x{+R#ob=T@0jgJCf?r]-;E=LUf=kYVKsh95LT#!}u7DG/$h+Iy]U,e4o$Y/"aKLTl*"H;UeUW
-ry%9=gg5/!Z"igP
_k1FhVGp73*wVfJfww>"?-5*$h-0/"tHPOy';case"hu":return'&Zu;BcwA`+XkrgQ8&s59ByGAo<m_FVtb{Vb+,CBso1ekG;7+?%x3igtS#LE&v/"w7dS#u3q2^g,o0uDMLLH
XQLi)$n5^6S2z_D#Cc4%bm5kc,{EWY]deURJin@+|#T21B{D|*_rz<wqhn{ZQ1VKgk;el7Jo$KZ#0lHUXhRvB
G^2eCn5vk^[I3i2if7M2*(@q7mB*Y!trG.MAJn^k%Wzo@ROf2)_&M:0K,OzS)$cD;sBXUDsuxXcz!GcuIL[HQ$:rZx[v^qHRUFK6#4iM|TjN3jC)vRMs~>EC6o}A,h$xI_QqlVX>@QL_|67p/5[FHgf&p"m0%+bg~Z^3?WxB>1v7
fy^.d}Jt,5CfKyL;SaLAP^Pb4JY#hKc-lo?uAdc}9P0qRHh+yO2.Id2$%w4VeFlZEdw!TxH}[hI^sD=*1n[enIm;])PW@*h+wRF{Dykvr
R#5:%>qZuwlrfgbOc-ua)@k3;1xZQO({TqEhO_*(kc^Hp]Z=<^a2Mxc!%|(>loa.n.&25"fpb39(JEw)a&!lPT4sWfjnm+YqQhT&[$^B2-N&"kp9JUI/!TM<$!tJ`A>`u1O(6~#SWe7;i@q@ilXDnC`+D,:6^s@F(Y!;bMc7Hg?I)V!T4#GCdou7_tsEF}b5V%YMMy.;k#]vh51eaSH
@icQ5wfePwvPQ}1Wj"`H5k`&sR!N4umyu[VP^M;XT#FlG4O=X`dFJ^
wW]Df/6Hil"AYbF7wnWH&q"+N`Ak!QBh</LMs(=(zw$k.:&!eHXTwh)84L|f0;.];G>"ry($J`"<t-fHw_zfPy;1R*0v"9^i9b/$efNfvQO<I@}wG]v)KG;
51>+@&a!0
rQS25YavOQYiE:?IC31
ikhF~o*1SD^
im$.KdG<st
HI*"y2Ur?3v3vr7KKy409I*_:my:>MsAi_73l6cBM8OtJ87}rf1ZXt$;+46zrUXC:1spcSbc)AJrTQ8k$EkmM-pcB4[[*$7nkl(-*nL|q
d}W2jWYJK[+iDhl=0{f`&3,dbj3,^Lsc1&b=4pA#-P"6wy=zE6
i"rhD31e6uzIRy"nQ.uMcGD8aLp9>>,+c1=dM8LGfU^=DQT36bPm13vW)GlyipEaQmdZuIbQNp7bX>2*H&rf0"8.0=h<e3}1oUXxmOwPDhSY>Czs6@&F0-Q^Wi-$}"HM"Pi%L5iJ%uRnHga+;!71@RT7f4lGzsE%=??HSwgK<!qq!0^4,?7Sk652XC&UeyW-_!=((KA>{D`6@VSFBnK_oV$RJ5U!z()x1:86DUHFlg~E#lvx!w?mO#vlh&%v+emmj9rHqoA-!]rK"%blk8Em/t::%OB"*O0tH)y!*XWGtqOrJQr83%Dq7)Uu&1~P94.("?C&$ad82RHvs5vt3DwbFeLo)P&jL?F2dr)2_r?OB@m,NF0X05d-:NUqj??k/#a(pCM>|lN+!?8NQ6s
k#/
~#Iksdh1rU^Ih]WfSEKtl_&-rkq
@NZVq!th
qdZ"#}5Zo>5+s+IV^<5J-_Kn?NC%-LU=0GAB3#a:g:c^2$URD!M~_DKdz!a3Vi8*qWM%Its:z%6mBFxqAuxgr%jNfG^eH=rP(Ar2jbLV,^9@K)ZFfilMXExP3"["U1mbo
VTP0a-d*dM/Z#OZfc$Y~L}N)Q3o9l&Sp5B^_
IB+,++;/?Non/E-)xpZiVk~Q5!rMl--If*Tt"o-T2F?F7iiD:F_?<i}w3sSLcJ&">719Tpr_rBVOlAK*PLKE4-/;Y"!6"ge$1d240r2%3bkb)oP&l#@T{FC-YU1)IEL;<i_tkf,&8GA-{20=l[m^J46wo;8t-d>qQk0fXT@Nwyh0XI(#xn#
<KCxf,"v0N1/ke~_jDDwJq."dZr0ST/S<upjl#P-!@MX?)g#V6Bi!^BS>%|A.*SnQoR9:vTuDpM%9U(Cc/Q%Vct8fd$a~u,V?j<s=/oIauWN;c(fLwBM%nFP^:O#
1$i/b-d!pVM7rM>qjXGKX.&{#L_tTL8s"IIoT>Lw
=*^A@i!s/iGt%?Y0X`V=b8wUe2Jd2q>SAW|pBJ[=3Ei&~d>`Unsto/!Af6Wii
%j
]ov#4`!Li1/*01bH%|!=CR7}S.w.`qi?o*:.ht
=YQoxP>B,[]V
SsCbn1*P.U26*]
Nap&xI4FM1soxWfZS4.7Q@IOj0>)qTOA31m0h.A9#/LrS%A41S2[/)zsEJNezGeN![/%2Uhg!?6_)P:ias%UPRCH:Qiy^[YX>h*X$^8&V9FS;:[1$7K@UP}!-1&fUg:W`6+9Uo{:gw.K1/(CK^Y_<S~B887]o7js*AKsl.gRG?cOgY:6Qv"(e!w)Q>KB"k,C-/?+17$Z$xDQf1G"W?=UW
:!:6a0oZ[iE1H;$KhZ@rY@#xGxuJUw63G$`_W*DQn.o"9JP43^Vr3nUyIUOBr%=EK!cHtp`v74]tn:>6pu`V@iwx2=[#!l
&|8V5CH5q#(vb6KCF~Kx=Z8tLb8CTk3t9uMOZb!1B]3Z9"f(/I!zNL(%dM!@<EoJ[Am)#~;6<;nqHdl.eauyhRNf[`Y+4LLSD+ePM,"{gbo@IgS_vIbL6Vb*wQv9!W#K+e3NKuj:/>fvlFDG493=6b3amFABpkghYK2h,}+;iQq~BfA9s^TjGh@l;b(bw^&r81p~o0hoAYu#[{1tT?X>;#jofXU{_f=w/S"Dg!8I$L@O"^KF>SBdm*8R(yei@9k^NXB2Rxv?GEM#sqT-)<v(4):tqZH@yc5d$we6q+rLNYr8Ko+"^F%w"wU+XfLhTB^&7M_$CpTPJI/DR
3~vGh&DX3:?62#cG&[8w4Q#
.sPPT@4!=!bYG9$,Zz
2sI6z.U=>mh_K^Z9p(@[&6{#cbWDB/wn>W8gG&,mzn72xWAbnf@Hj@`Nu&vgwUd>e`W+~8(HJOO4gEqOW!"35,l&FYwaUI09vOymm=/YB;I`?/;46%0VCU9I_t9L/=K==BJGTq;
bcUhb/R1Y0{uk-j>U<A2Gc}s^ErQTaJae"Ffh?*0E3a$5;6U^YnkauJhfdWQKgR;T+QNd<&rFGD<h5/<!o4PzY7eXk<;MeMN%b@aZlsPogN0hwrB.lvR<+R:>W@uvXz9KMKn,!j=pjTYx399hv{4)_2w620W51vv{rEl"L)].yS1bV
,;I<o>@dnGi;;)_Rx6Qc,B_5JOGnX-2yS8Y($#j#iwtsY$r|({dZQT.p5wH}D4PY?i,N=d`8b?ed0[O`avD}e5@[`F=hB=tb17p]qo=9u0%};wDehZQA<=geuDP=K9G8cm8|DpqXKrr?BY0`Vs1=uCqjg#e`@0oxtxAFYGDFr!^Iptg"O0>IKymn"ds%,x=5NMA4"UGQgg7`%Gvqw[d"l)88lyN0=PWQ';case"nl":return'!ZuALbOZ+$c,/Sg"upd[48CIaA@Z:"pUa:!?z#4k$"kA1DP(=;B,xZ.-VxhMxW|510SD$iw2[`3nA+L`hVdK#;olG2lS][2KiB>y?yk[yaR6uH^B-)
V!)T92=WRXx/pJ1!K&,A<VX3^MF@x-s2e4ts/Q]N#9(8acsJ3Q?gYSnXtPm::eF7;xm5w>unde"tc)>WEiHsj`Fe5zE*$3n5T.M&oC/f3n<O[cZ[L/Oq,3L:gP114VmKhiH&=&@|kij]XSVlkkyD]8<Z;(bW<dGdwsbLI1[xdBX4qe-#Ek
=F=KDK5uZb:7%+Yc=
GkMX_UIMDxQ:P08tvqU/OF[UjvLhg9Q7o3iEZExJJik4)uemTQ7<vQN$GuF<5xkK!q<af2?&qulug1+Hgi]!3W~=pIO
gVSUWCdlzB/ceW.D`S2v1iMJ3.&e,oSN&?"@r[n6&-|m4B}M[!
,Pn@(193o~kR/kaxOrb[-PA"_-d!t;y__*2AaMj|=ehX/c]|*44-78$aX!9XXxz$0X_X?4
.u9bRP8cAO6<{`jQf3ifN-2`9!2l^5os![d=J6~oHvEMiP9/URnmcTll~j;aABUenWBwiAGW^wefeJ5^S,;t~@@]vfMS}X>3Ixyf[:YNu*bo|iEtfd3)d"[+Q*dMjX_q^DjP7d^e*XBPNLu4.y{1QADHx.6M*ZxfZt_1gyIe323ywP00ZP?`*XufOu{B8Pw]t%PJ-cT)p>GE(f=WP
N;3H<Ow
TOw:-oXZHA@xT_#r8X3clXD90YUjyX`$lLNUNpr)Q$
Bjsu
+=Q-}3h5pJMa:[bMj^Ix1Ho!Hsn70]<I>>fcZ4T2M>OB0vZ0ah&!2B./+%@Q|ck_+1%*chGna:tWE1lje+|,{]#@~6I`IE|G<?NZx*c-Cg}gs!lZ+l*;x2bEshk+cEFacwTEr$f:5b_)[n**M0`(#sUi)Mgpda|"*N
4ExW>1MGVyC3t=,.
u*j*j#i6X.[K
;<H-9l%%tP4t>gV4+^FQ"7@mr0.#1vNyK.(^9^A{sO^5o
.xS{6zj.JP-*n]GX5+m#,SP(.<-?TGb|*RXa(dO|!U!NL~XF]byMXWtan`3(d<nUv66+8J@<K_>`
a)VIn"dlkr`$6H$1C@}#1E=eqoZ%)hleW5V
O(k$3D|=!/]SDeQZ50H0EbxIv`nYRiaZOq!)8D;K[yLD"wYLD`t]0S*oi7VMKk>)B/7)Xp3LUkCYs$~yNx>Wz
MXK>JL"]U/4"`K^T_wXbM7=7aIh,=XL-eKRs.n#A{%.Z]o*Io/5+IEQNt?Gy{6#C1"3JDdv8|4s(58(fy54ga#%I!btb4
-Ks
7KC(,JpW#!7:H0/T&78[SUVTHE?wT7Ynh2JrnX9</BH5L7KYg!@CMSg;DP7FD6"i
;.%7*$%iMK36VE+sqW0l_gu+flXr,a+X
zfG,ylZY[5P[~onJV(MeYlU?4Ct]9*{f5Kqi[xjK,PYT$:y:)+_Y
]P%5---+;8t8xL#QQm">/ynq%w_,E[!|$AsD>vGe>jA+x.jk6+^,c5@uH";qSXEI_uS?jy=Y8r+O;.aS:E)K-U)N)gYU9IlwV*D@x8z!M]Nd8FUM@S0LXskje2?iNGqlf{[2FdoLcInYWFW;NrU/(rxf<~g7>`=|Nnc"9+PmN"hY$Z3JJ^BC(U*;F0C)=>Z>K+^feP-%!>g_9A#)H[2`MRQA
<"K(vtVx?Y+Zoq-+O>NOM*vNy=PWc3t1ojC>2KHlRj)rJ^(+R8
_
C2JJa|Kv:PUf1-0{+[c,HdjnL@kPAX7wX4]Ea%S~8YQie:EG9WkjQ/
VlbDtc,(VN~#9<s%]NGlk7F(K+{>pi(-YR9#3L5W4O@=@O(mdm;F[%}%!t`f?FWDRA[WyR"`%!2,I4Yb9=GS$M/KY?l6D>;$,?p4I<z3Uv:/keG:p(
_
)S>uffxZ+lD7,9l08u/DK/IC[t+zOH@N"E+`giYb<@4IDy`MG;>uEPl/(LSarPIsXd!}#S03W/y0"^w3A4
KTcxK@/8L>k%$.J5A=_40`9.&-]uT#4UO.
OlW]2VD`_xk(a)JL
$0/ByoY3~J;-{mx/#,To/p);xe=QcRM2v"3i}cO/P1XbUQnLmd{[ufB^y_Xr1lTA!+UtGAFUALy]IRXUJU$VZfeWEAm`sf`.{vpalbZ?-gMtB%*J.rNFLgYXDX]qFpl0ziE?M#LT!9KVzI(62(GTn?z<_@XUz
qCH82b|@djGMwVFFdKfyf$AFQ`Av(CYcF29(X[0og-{Opi?42U(4O`;Zh5iXe!j*/azp?j:tSpw)zVP-RyIqFX7/V^l4r;`S.pBm=Ca7WIU&*rFvsRZgu"rFCurh4W0#xYaG=w_QKz$K_UOOT>QP1E5=HUAPd^kuQ&9+b08NWxTG8-HIy_#:J1;;(KG
"6H%c
Sp
Yqsoq3_IXQ)hmZotl,XGOlL,J7N?87uc<b?]rr<q4OM*.$W"*%GKxeqLiedZ!K^c
&e09.^BT"-z,dxI/N9A[7j/Hgs6>,mNpTChekBRnIx;g-!qxg"IdzE]@;5}_.3p=:-~;n8[N,vn:zSLeKY-`^9Ze@]itqWKMev,fur{4#>/[M0Ur!?a`1=|_$w@_VDU]:&rqA;u$/CXUY=M]Qfp7:/o`llo`^_K41</_z^iAGB~;+jRD"67-(]i<<ES@aq$&n&foxb!9cxzZ9RBf&I0yoQzM5lhdB-XeFGB:X#hex1cI)b,`gChk^f7cel0)O^|(2:-5*kCf#8R57n`F}k:^=7a';case"no":return'(Zu@ibOZ+:%!(id$11u@~b!5#YX(Xii:te
nbi{F-9gPD<pU;B)v*yw"Gl+l/Mx.%jHM=J&PN>(*~/n:7oW(onU5yqQB9JN$0T+-
;wf4Z(PIKUjQ<mskk~mMQK+/hNwo-7]jM]OSWh/[@+Bgk]:"rSn/("P5lB+^I=-Z^svDP0R!pKw1pWW-R<&QKp^:&=:60^p4Cf^!9Fx"u4yV*u,>e6`oWF:hs^fjFB=14|msZRXJ%EJ8lzvzJXVBx;Yl`ZpZ)b_,T{6n>XgXav3*6:6IFq>YpLU<1>:R5MS.d|"a!>mHWSEFjaPp,*;~#yH~.R
%r!;c^FKEQx@BK-G@3&T2&!32=WP%N%2"_NpHpTXk#9pIX4Cp8+/@rzK&OF^>"Dwm*t;pZ-!"pgO7h1vTx[e&,j]X<xA.F|JLY|aW,]2Gw#$p06]vW[WZ`1#;xYbe,?)oox#ctEQ.wS1ZS6iUa/ELe;ZVA&NE=/f|EZygGA^Vkb,AJj)(uBv8nt-R1)Fv$5`~L`xqH/LZiFW57"uVEvHh40so3:$<1n!gQ--rB9fiph6;1ZfM&t
rrHMRm?(U]xkzaG7snsL_g7+1W;As,Y]+,1P3SXjprEKRv@)XQK&m"t_pj$W7M]_YZiK.V3_01"SxOH*Mc4$Ko!UCC
b4&[oz]Z//x$pH23%9G<a#Fsl#`N%RA]+XCg%bu20cVskNMkJ?fD*3+|74+ZYgod@Ljs#-&y"]yA8Q=>
Em*h5_
/<1.DE!|[,*"hb^&WdfJ@
E
hTbKW#W(j0H%nle8Vi7El-"1j*+zdgg!/4G7[mg
?e2/u%98dCh9#^o7*{e$DrGVdE7?JWxOrj9%RzfPWnv63bT:B43;5Pq^i7U1w$gBURd[A;/&p<"XNb_w=t31SKP[vp>3!gHH8z6ln%JY
Hp@cgiM%#0hF.y2IWdt,;JL9:Kh8wF4JQpVGdD+4u[9vP;8t6p+ea6aS}yek3aOHE?`RyuWJ
g?2iLlJHaWu}"J>b
%%CJBd/;W>tsz5G1;XgK%c
O&C(3-vZUNL>aZGZ/9N&^P/<Mov{0pl
eK&2S=M&>wjv1PB=vn-5vE=>L^u7K!*J"c/KuBiLpYXs(~BwkNq-OObFRe!]wq&BP_t6?-_K8,c@F)makCDjNdG_/0[7cv8=-,qOhUSl/te@8w>Vy*ZnkK5Y5:ut_wVeCrpz/-1$F=r<AG^xnlnDnMVGwv#+YP<(f>q^"JB_g*=<&@3;
7Q6y.:qrvZgkw6M7-g.4b4;8w8&dmN#oV-o=y:m$c8EWu,OVYL%Q>oqg300#ByRDIoN4tsTQQ1jh)mr?]:y5UV{h!lQEkb+LY^7-{UkZt@z;#%3c(@;P|DM(7-@+_gUV$Wj+^+XuwV;tT1`8~itX2(1C^1C_Wy*)~/3.>qYY:a}=SE+u#@"w#v^ZJl+*lfAiT@u,gv[-??;O/>snC+d:0QknrTaI{%jPlI4t65):Iv+[nvUgl-IBf,(:zC1QzdGJ<Z@"Zd_4]giNod{"@]"(?bK7A0hr/.?/=UgAPCT]ylZ_=L-yb@45C.Y>hTO#2N}.7#|pEXRlcy65@C<X=(i7j1I8/h=Pf!V.vutxl#idsJ~TdCfG]*oN]]~6h#W!f+Q.`3piK8U-3pVBI[_v(1VrM#)L4?DnW-mHt_seS5oE%vYVvT=_z^WhrZ>
]rK#9Wo(3>1T5Jg.D%0qen#Ot1zYQtj.oQ7o%KXf
4MHoRW>![RW]U)=9rWIh<5Y}57wR;{!mFh5ImZ`aa1iOedx"jJ%BrZV)1$+_3IOb(8a^*"@>MKIVYtm@s_q~ePhlN?5aYJTFXTYxFSS`ovL,T`o<Ea6pa(F$PeH"Bw1q[A/sQ{X/(T<,0Nd2G$&O%7:=j?+ptd`?&d#j@BM1I_brALYNQ4`~QgY1:|[`DaEVx;Z[W?k8,p;7*Jhh:C7&={`aT
U<S#/SHNx.3p]L^?Y!^[[/;!"IGJrD,`Ys<}$kGsG?od/7%TU0I1_6.[U#iF/S>KD+64T[;r1sg|yN7S5];Zx%e6qgA!o}G6.{[XI&-xi%WR28>c@>qIv!mQZ3Euc)UW$y4Yy"K.9NLzPGY+/Ei
)1ifnGheHa*Ip=jSuf9Hd{y&7jvh*Xs;S=C0D[2JZ7vQ/3wx()R"9l9Su4h`ZRk<Vaa4pm`WsG?F&Hd
Mz/Qul>LPcAjB{rQQz2?Im04f`>@ry=X%>i#:g7Kx*%1Y5/:n9^BEVamq*GPSb/n0,R|PoRpVQ)E1tLb3y#O]9[gFJr#lX,<;BAw&nL0Evso+B8;=9[xLP&:X1IY+^^]8l<DZ$%N"Ik~(<.FO="Dt&]UF2TKJg`Qd{ItQz%sLw4TZE1drhr1T^t7MY7&C!Z2Py.Vn{1C!w["V**
6ou/oSru<{qd,1V;P0]Mw(c#;=+FR))NLEc=!.q5KqH=hxvSXIWg(?:K"lnYDLT/XUPMqe6=*<X$LeXNx*Rkop(,G?lK+kZG5Rbkvi]uQTU^8H_Z)+6x/l,6a*Y_u>lK&0g{/Ck8kM:%7E=KrIi9RidL_l;^>0d%q_^t
(<JkYTs9K
j=%UhW19<@v)GK44^,q27%N1xQ$6%Ty]+N1=m*}dx1x>am#n+@:Y}E1_#nLGs+}d&?=]KY90c(CTN8atPSgu?Vw:?M]*wphQWyUg($dGu_@7:6E0EYy;hv?1~CfW5N`5?>Jy~<P;/.n!9Ty^_!;s6EYv/L"p^^tsmGk]^B2f,^e%.H+G-Ze[(x04]2]C5)12BWXM9Z1B#k#v?!E#oE9ZhUbK;^T""';case"uz":return')s`09f{WR$"vqR<
iHXM/6/!%LD@FGD8{_yP@iZhTusMHYdB^/wwj/bB#_)d83JQbg6e9/*a96]Bpw=gB>j`F,n
Jps2
J*!^F$7=>43oxzAF+Z0R.[IX.c
Nc-r@@2+dvq/b7XZkf5J&jo3Z]ub8;:LC_d15$d5=wl*"m(lh.^>ZgzjW01*iuR*/NE+lUYim`95(;juk,2n/DHa=v:yDye0Xxak9U4x5
:#D;n0W
hr)4U2UVqP%7gu#XU;susXYUD4U
].F
)s;SSvI&G=un9OKPA#;*Ak/0]1URz^C*_&}9uh"xpV!@?rpXMc0E+I8H+&O-?wfF|wuG^nnXP!fM
&{/8bsIY+MjCXCdr"a@!u{+4U<*]@;OiW8gRx!eg(=b/Gr-v6B%25*]m/dDy!l(L/O7,r-[bKhjfT#3l[NPw(jq}lkcR4/Oy?ht9*tIb)REya_YhDw0?nBHfSlfTcS^+G+3h02Z).ZVS=%8Ew]_NS[cEhne=Bm:?LtYfrOeqH;kg$uxh0U
5;n$%u02jj@E-*/I^v0TQ#Xts0d)7BddtxDLV*@BHwNb5lHFg(w:xt|$_l3SDk!7@VS4c=PFU+~;a)sgU&$x0t/wV1[Dc:&5gdE[sa0qsGV^3;+.jpyh]gI0ZJ|4mw7^.c{M|[a
MCCTc-
`T5~7Fj}/aMxMmpUY8k)[MIz+B76I#_&trFe3::ROJDnyp_r-zg*L)Wj(?AQ0c%w9@5LP_:>=J.P,-;SDV(Bbvq2=etB]|P!QWfoHKBHm.xL?}80?J>L]CvdJu#~j+=U3&l+5#t#2~d[sygI6?o>XGrT+D;u#|u%d1Y&9vV*$sMJS,WXm-bro$%gv-]YYQZEvVWPx+f-g*G-lDrrtch3M;dCf+`yN3?^Lf*~6)CCI9KFrKC^@9AyC;NttR8>%5x!hOR#85g$h?eS(^x_(.,#,;[a-mo<v%UZp8K_:F+>RFh5F|Ms.h2g)U-ZTSRRF);Ux8YlHC[n7Ql3UB+0jP*}Br[32goVN>^1NR"<:|Sa5U)w,x"&vaM(+1-ye8K0=Tbk7X&QA?#pfq@>82abC/E3(]y+O*"`B;
9J]<D:3fCV^].-D:nBk-bxCo(ZaiS=K&}!d`PldCSi&b~=g%PduRQsDPo8M9I.(JOG{o@*x*1c(;1q_EG<WDI/k2VS6:E-yUv@[0<Vr#7#^Ut"H_sV*iioKm;]Ab&D^<+NIm1>ox5tjwAUV]]]45{EohHy?w-,8>f#_/`"}iov4OjaoQ,^|$7-7$L*mQkNmhnqZ56X-hCY5$/kCJ.`w:T?XSn,$ZY1d_uSn*^ca9_+.Ht5<#>,#f=6O""Fjr$;
"VwCk
"i3)s7>2#dQ%ce)l]svp!"&A`+]CkGO$80LmaOvaL*"mRO[Nk}
,r]3pRr3);Qa7^X#tGJY_2(AL+su`@U04Z9!=ojVE6ZMxl8Yb^ktJ<,$eBHu6Qg-OfM^"IW0!0JK/*Q={^cUAUCL![<fddOc4wahlWa2_3-rVj`l@r=7Q6g*LhE&%VLlLYyR:cL2$cUVNy+ZdX1G5fu@du*HCl#suXuLNmneOEIB-iIuxSZr*9P`&5!P6l<wyaAx.Qf71Vp7=Rc-f+>eB.$UT,Cr4[NBEc["v:-`"1x/{/K3i"ZPTphd}y6><&<JWQb3NlmM06f[0Q,N,qo17$#ULq*48.~:%[DOWpn.*@fdTf#"ik/(`0LMU2e>ObKHi8dGf&M=$,@rb2
*@L^i{@_F%(drAlV#8ZG:?U@[GI
)`xFCMJ3uC?`DZMlj)o9
b
d1U+au/`WFgvuWnXTo@qSJB)t.
rux:^2Yl-jX5yn$p9l*R2/F)^]4PcK.2g{=aPpY
s!_mOdhXuC+|&BJuq9K5D1/y^IT7Q!iE+C${L9z#n|=-Iy<sp4G>b?
|wSlYCC);fBtSniP~q$Ue6*NA@
YOaZbOeF6$<aSNq;nXOZDbe"1J9%=uN62Y3}u$whWGyB=(I[>/*E_QY^.ky3$<fjPFI{7=6emA=+T%)5HyEeA`>;:a:p"
;X1t0hf-HnY9wP0T1&
MgA@}J@%#wn!v2l3x*7HqfBj+MudZ!bva6D674+MM5ZLh2i81/qdRHyU/N8rlG2]u:hD"Z|xVqN^)%}&t0Pg1b4Pf9PGKdoMLDdw-;HV`P+?rnaC6I_`M[_d:^s6qqH].hG9(0lgO>&K8f^+UnXnk[h$@h@ts7G(YsqF,f8o
ps"wshSUZR
-VGQMD)5?+%6"K>mn5/oRH/fp],e";,tn,P_zN1<Z4gB3EfQq&7/h5RBEUdB0a1wEC%OOLSMx+S#WIoPdldfu/#_s`ie1E:`PF+F?y=H+oX&V_{]ckO3#*]?w.AC{$oHutuHl!v%T(X4dDn5~"[[gi~9b=u]Wy
YkLCLM-K%;rVH74R+>w}iqPkGTjLWduqx*[Ew~O)Wf8bI}Luti<2Rr!Ft}X7<)mg(C6lmipeF13nV3Uxu3al3%]ka[=Z=M>:f.jcxid4s3ZNjs2)["#u605b`+$sEf
`=N:jB03c]D[6iG
Pv9<,rN><X"]t$/Wh4Wx2vnh^#40Y+`-+e!&|ecIZ@7-HJN1#_w_e8joFQb"eLwqIWYiEd<u"140r!6O~fBTi!Uv9Z>A|sSVd!78^F(2#h@aEs*.%B{r/7XIVtyw|6uutJnfb87^Ql(C3Z,:G6L&o=r;vgY!4X0(4,Q6Uq<NU0RS&8qbP?G)+BL%CyR#">zG+Yf72<Ehb*nOm!:F6&dr6,jFa7i1/';case"pl":return'#]^@j6LA`?S`sfw#XB6HUTDYw1_6&13+SEZ>&%HDA05GZ.XdP;/*[?JG:PJj8%(V.FPB?It;$e^X2;.0bV.9+tDs7A[uBw}uvla!IVLjfx1C"J^_.Qw`vYW`1F}.GB73FxbnV$%Dvi4r8$]uwm0x/t0XGn36AL>`w$S&z/PtQMn"Z!6t+0Ce7v
tAL!
;yrS_Khvdd"x3,i:1h*=Qud]}1FqS2/[etP?lMacCz(_4@AAPd:/QOo^yoM+9JGyO<ylX<|VYpr2Er,jk:ME/j#eHoKkhp"lZ[GUPg10iys=Fs~?+WwG0a3kj!!kD8}ZvGOf"E<dKPM=^6MM15$7PUG_Oiq`e3(Ttr/?v8.k~47
TP?q#+fD2p_PO9*7QwP:JciBkM6=`6Q(^bwEvgfb$ah7<?ivmeMW_%aW;a6]Y,Paf45,Rq-o)O&7l=DSqfQZr!ntAPI2Ifs..r9L/!;jMpC@*g-G_;Y@Z/ZU"$0tAHidxRMTR^qJu_Q?kR>KynxthuLj,@oX}5KR#9EApM("(H^]`*:0HBl80FFWmggZAkL;X-}Iz
kPVZBZCA)Ad7rm
EMU2KjD1c$pZGqI=)ZRJCV2CHhg/wPb6Q)ysX[(!&_XAdO[((E6(kY%)6xNAagn0#dQCL0pp&QKtYlgqMB/WoZUm`w]tU@)r5b=G2jTlpvW;cKmz8i/^#CQd0yqV!/!8D>Oo$|^kM
8?ub;:Q|EP?ss`r(9m5}pv#Q#Za3btwIX45bm&T&sPT"t-`5"Kui
8sSS9JTwMcXEh%R.|^#@6EjiS<o-.+=;YQM0F6-g@aF1e-e6)VOUfA&t)r|-inf1hyth"hRNl8l&|<Q@f`VfsWs>>rQXb;zQ%M9#QA4B,dT=WOlO81PM.BlIPbDnpR(xl%pZw`4)OHNY/;>c29g
-c:C+@mEv4Q
@M$)ibYywqWyfR|/
W_1NNv&P$/oF55a8if#RWG2Osm9Gj>usysqJ:@%:f
c0qwVc?{>ZH^x4S&+4qIW$W-=aAsZBh032nxc]L=$!tg`7SLmAkvdmlNgkKf@CJVh)FfQycCM2MAa8j
Zm_6Mb3G>@**4O2y:_!Tyrc7]ZYH9^u#tgI"r88CB+y2;$2HP1GU"Hf?:X?o;)su@)Hd9!kWfS+}M$sO7skt?#rXLf+0@ENiuhg@mrMYLCJ5x!,)t(dC]SiFjbAsj_?Gwa6x&J%H(%^*;K+P.uYH_P?g#[N4Zq8[^KS53pINj)"N*QjrZ_V|>zv?>"V>Tij7HS>=XboZQx&vChmqXGY_8^w))O@).b`h5h$`w:"pZ&biqdb1Max;34u4!l:j@5I^IN98B*N7QUqkFUnGG(e&HXc"LH!(y}b_nY5^ZpIrMADE#`=cN4Y-Oq9#r;s~@%D1"vT!As]
Wiq5O#Nx3&dD2Rlww/G%l(ZsJiJ]0Gi`m@iOn`1jML]&Z/ay4WI%fxpebE
0@T?wbx#Ex*OagSbmia3jSd1>p_xabZE(-iI^KI):Vfu_(YJJdtI)h[lCL,JV#&w:3,N/7Ez"B3M{Ja&^MaB7e"Dw!4d
"9JD5};CouqV$}8+F/EK)>/l(Q0$bAjA.=2V
3RidP
TPnBb!0$hWB7n;RaA7G2U*F@/!"E`Nl($%nmsHhS^4PF+7~K2:1g,PJ-=-dmtCS:DX)Lu9<YnaOAB#RK{"4oS$-Rv])SaYw.85+w4WP0-Ny^#+D*2>$N-&oh">`b-+3-lfL(EU=JU-LMI>G8ZEA%$8Gp;=?DS:ML#.WiT5?,3g%=qu24u1$eCr!&E3!"^IX^9%LVCbvU/"7nC!nHxJB+m.SC:UC#TIdDZFfkW]hGzuiQBNXj6,hd_n96YRyQG$L)xacye.Tv_Jz;hd]";&dOE
p-QPqo=P6<HcBM@Px(4STjUiD!`12L$35?0Zv$O@vEmrqo.CJun,;+ovoKw.HLVO;N@SGN{O^.EaFsD0N#GwKihvF+nW2iQmiXT&>Tx3hai7B9U<YhGu&oDlf5
dnJ:OuSEz)CKH3Qi[tL/DMy^`+E%$_Z]:6(~y@yD3a,9Kk.MY%I]NrqP]a"N&V*AbyU}F5T-6@B"ri)XjwA4F}/.pZ[fu}[=5VJqDvHb.K0Ad<hz274/"90WY2x0f-hVhOEtT?kU"1E9x5aSH~CktzbmwWhfN*g1@@,etd;1i_x|DL]qTw<WWc-]8B?(DEqTSoFk>`YBSp"}nL_5qjBBKHjeY-k/!5p[hy,nSup9&6MzTa/GNdPq3s<W<f$XV8>$O_bxtIK*^vp=HC1a*y@nitY^Q%L0t`]I(h5`4=V0"_d-6`kmbl:D.FULSdC<u`Z51dkyk?:bN<L=aYY}p,Ef4]XP_H4Qt!k+$v%k&<R0PJa@*-@#AJ[P[A<8L9P&Plbp9@y?fhw}f]VjT@o]lq-4MDeX$^nP_aUB/n0nuhX#*N!JWCL)v[UPQdr(hfE_
mTGI4Xi0a2BGtN5(TZWu4!L0n4a%?8z;*"g;];mQ^7vS4"e;qHRktm)p7uJ1(1:NUNK%jMO)I;eY#A_&)EH$.H!XYCgFQ@-s,(aBr"M*WRuwORWAX;;bF@&AL.1oTmxD<5sXZZy]-3ct&$cUn]FS"<pTT8MQ1xd#*_B?vx%MuoU0El}g=(t&N$YaCG.t~oC7%dO[{EJKXWITtQ7JbotS"YoO6K4
p?@nm/|:oI&]45aK46OT,Wj1`vhY}ghxXBeL@I]e72Ab9,8ycKPLxD_hZA;KW_,e@e.]X4}UnKJdp<lIc.(=]I"4_B;lIIp2i(me$=;@sWxyTKtPH"J-=;wdItXQU5ss).ErdC0&f`g;%sJ&3Kugc^wM@P<-TtR.-
%PRX(D8bd-$JKa}Ni+.H_
go^7w:Wl?D"&{OzZSjoay[R_@<~MmGHyhh(aPoSR+H#;cEM&&7TYQ#T:%Y!_qUh5blurbT*+^:,;-tZHd(fFx=ol=P
AHesOU:@x&o-)P=$wiCge(=dRY3t#G.bl5>GYux=Bq`fi46b]L){s"Oj`LqZ_?MQXNhL_nVTO+2=$%E>GUk-Y=a5nSC`mRJJswi.[xs2
pZi)}aP?7.;S$vm)q<}SICdL11@DKko@Nsc3vE0H[%Dd}EUh;DNP4py&R<vQJ,U=dj9EJ#/o3G19sazTc!YkO0jxJoV%Rj(Q0gx(^)oZrYk5RW!F2=o3`oHCrmolbV%R#EX.aCS"S7nGa&`t`7".,:@I2E]),sQ_?O$aCuKli+/.>8#;i9)S~jq!zJmLGU~(E1F:KuT@f@$w]bRpdFE>W4P&.i46%%>XG:^#Te%5n>ifh+}Mm=BdS1Inusb=GYu
Ry{:),^j_vR6z<}3)hK"._M8pI9ySE:`dAv&Af(]78=94!2cH`cuGsNlUutI^XbPS`"/Fs
eGx8w2.kE#ka/*XQ%_<";7r@AEk@6#Hnmx;zcz7vG3#>$YRh;xr?U+T%Q~tZ';case"pt":return')]^@qaM+N.Bw(
$&rPL_i$1I,oVD`Q/$z;{)ipurO;^$bKIegVd^)/nvb4hx:4
#VO;3#d&T_VbwXkLRY.j
*8RJ[r7W,P#Bi](t(fd-G2?MI]e+l[`b`!X>VWY)+$(&FC8q{7%Gin-mMlKZ"R<P7aq5K:G.Cu>ByLhAe1%6l@Yu0dt#d>1K{XoipcAr0!;HCS$d5RTJ+(jZipOOQN]82e($WG<YdB.V-+71c&[w#Ok6_c#<_8#^HBwugg"#cmk%opC8yfSfMc4et.PJc28y}MPtp!CqD(`)|,KcAF},?Z4N{?02m*(7<=8ob"ZFan1EL=i"#CCU|prgIE[>5r`^l8WU(6"k.5cyp9VRP[0,Je,yjBm)M1pJ]>&PNX.Kl?aM?*tQ}K*SJPZN04<t&vif(w^AlP2fltWWz2jvlRWelFBjHld6n)OLjT%vNh/q%8Z`Uewk:d3#r^t"syrbtEUnNu=?@B27*kw[>=//YkbPh66duTS&btz*hgi?eF3m&1:!~>T?roO(!C4?>*[k,P$LH`QC>OtX-TYb_lAkL++/i3z]t,"d^cy.y:(h#k=_6az&B4{>5q^55u6K
IuC"!!]e=haI8(CA?N8J2}W2*TBNs7xV-~aFKX&B]6t9cob#4Qm6_^]f4d
PgUU6!$$J/"SXU^l!ONgn=m@(<t&P`s>qK{mJ6O13xW:,IbT@>Q9dReAG0j0njMbf#atM>fS:C1VucbI^Ti&iYQl,oiX3&%aN#|H,!4(U&hI
bSPmEv#HfW<)OYP`b*HWoJ$8+8m=$HN`4v>DE-s$s9imOEg`:KTX"8BuP|C9;|I3cM>BwL2]d59nG(`!>k%>xT2Sey3U)qhG7RG1SD#,3K(QjFwv<=?uef@qDx3~ja$:xz6+h#W]u1hIPirfaQxNLOa4KAEE!D6KX~x`Ydq}khPeYIvAuZJ"b{GP4t"i;%BK7
Z=u
@wF]X+BxArbbZBn0%04eNrD{MLRT,rgHZGeq`2K|l)=</=S>nfxYTj6I8uU|>JmA9B8!B!iH&bH?o"2M3!8zy6=~Xkv?jvuXEj!6G~6pj=rBx,SP4<Y3"%R5$3rrk1qxmxx}[/,fE(Nk%u;{*d3~R6T6SsW4GdahyJiH4#>O3CcFn"2G
u6+<9jl!>i[r"m(n+8}lzQ<,cw^h?]/B
pWVul+Xi(?;4Z<JMAaZ}34]:qcK:whb"dt"@F1S4nhju7nOAutxI)4Ds1V4}g#--"oaP[XI>N>4:aAT8"r=wbr->!(M&2M`vik*tI3_1mvxtsGoxDj9R73)RrsP?1KN%w%ldxHc{/GyNQPMqghrY8"ejMuutt*YS@_2-4NsbobP/XMX~Cm:]$n&[
GToicNz.p]i::H;;Wn;)VZo^oS)UkH^0zN,bMVf3uG(+ab]O,"S5Z)%RG>1M!D;wjGe*@"2K1m`qwJ~1qF?!#$QL~#o-x03xU+:F&pos?XgZyN>fv++$>>#Q/rua:cWKCZ!fjr
v-/]vx_zf<84"1$=kdwBF~o[`s@Uk!(r5VWINTx772OBUcV.qSQEOKv]cHm#`RQ5e9gONlx^&UX@N=l~Y.hD0DQ%-,r6Gb#e&xp|s)"X-h:u[;%Z-
dF4i*tPi(zy8d4Dy&fKliOW}2+Zzoxs<Qnsqljc
E?@)[8G@Ii>)Cku}f[%e.1nYA!mz(-yl=cVeD=@A]FsuM@+r94g@YAlTdeqR-Zv?Th@aCnEswQLLQ^%8wTX>y4[9A}^wi{%U2fU[!?:LfbfQ8t0{<s#A`qs;q(R,N"D2-_C(>&ao&6k`47my/S=<)L]W9|G%2UP`Rz*/%}iAGg"LyVINGHOF1cu&,i;s&8s&x&Dkv6[P(ysA<QI72bJler5
Tx*SLs0fZ]sv>lru8b?>=Kk,vCfd3A3#:)I9!U!^f8AR"nmlDG;Ks2uqN=w")HM)wn44s$!jna5}E,&?ws9{CE.luU5P-AmPLugj&B*1ov#[6W7LV%Z9gM9WuiYab{.876j.[.K`;H
>9Wpq;3AWL!QLW
miuh93!u1R?}o)$BTPW.A`!~5i8q5K9)2>&[Z#H8`m*)gw9RT*OdU56pkFQ|B]4QYg)B:h]zm$R6dDy(c$PCGBm2FRbrue>)fnSG@5Gz[1ZvtJebAU?NfkLKf(
1.[QSfFuNl4>ho8T0b@t%=-C($Fm>"1L2^{wy?lM7Ul;;+-U:]=3K=C`tO/q#9XlhSoHn=J,or9MgB?If_+.00K0^d<^.Dm2g9L9/onoqi0MVx]!9)@JtiMP#(^n7Qd"2)E-To^W;[FSN_
+8PJPn90^
Tn>>Ks-]a0!Tw(Ewu
y9r,[80_X<?BpK4kJc=tyF-Zw|m[jAX
tJUsbxH5wGxdY^k(Bhy>7=fq)G&UO]YrDuRTxYAl)~0kZjx30/_^+D
AXe,z1]i@OZUADE`veZ#+UU7fl]pWh%^8nyw3S>S2X}+_<i(;iyQ"@C>o4IkQ%Y;,xU6o$[..AXYq_W8INJ29rX#(Z}B@GI2eM"h!rZb!$E]?4`L$I=FRs)gHkt2_clDq/S2`68J?2U@_0wvyMi>=A=vjP((_<Uk~!|^QtiQh.JR<2{A)HA/+8hQ{Y!DUp{g}s+CL+51NSP_VTa[6u}
^Ej<zmtX-PzvACQQs"p,L^}"ECB3VG)@hvx1e^M9EFuDNQ.9g<KOEmjA7btfk_kv1`$p"mX@s5_O15(g*GOhr+VLNh8@SNJg.FA?O8[[.48dC4qO}xEGa*M>9
OFKa^-XKM[FLr.hhP@&?=v/WMQd(%R[%(WMjA*AJXDa0~U74jIOv(e&Enr0w#RA&I/I++Vc1]ij0cC*q#E0t~4{J0_+A6E@N~YyRI`RVugIfx%L2C
wd03|Ty.qrwx:+A<Bo"!N*r?*&|+!x#oNn99kOBC[FM.Zmw)k5hhe>d;Ai0iCmEgIP`xOYew4.V/:FIVubtAh.z^r
"hF**EODfgD0iK5I>rA92uSGxx07c8Qx*FJv_]CMTf#*GX)!g)L=%h+J~p>8:.9y|;[SOh/1g;RjCf{?SW9xYbb';case"pt-br":return'%]^@r5IAP(pl!
$&&HN8/ech*"jnJNB`b^pl9i*c<KOVKgP/59a#icM9DS%-5-*#HSfJUv16o/gcZDVHBB+/,_^a"LshGkJS?](y"<!Y[2;N#YBMt`9t0#eJ}RnQVd,bBX;d>N
y6,]1*fZ2tSsSADU89]{@(`mGPSkeSloB37}J:LYWCx
ceVXI4^c7jxss^m[-u:&CeD?,R0~LaNfJDqumI$9`PRoGy5kX=Kjqk${R!Ho@:twtWv|(?hg[5x>w>)-mqsx!WJ0"^vus.`QfH
&<1d!U]Ai_TW%;8bGK<h7Fi_E$+^f4H!Z-5U:,ZL=8&;YlC4Y)3!Idh8m#uK2J7%U6AZN^c5^A0O}GPYchsQ*.~x+qE/<o_0zP=onQ*_1T)^^t?X|vvm29k,a^DH`Np%QSeV(G@q>Xa%EM1yZE(e>7oLfOO
IodD(62?oRQlNNWhZF~E"AN=ViV&<;@uz1]x~hS]uFEPxbX%h9lBX#c5G`OoWcK9,VM8O:4E;7Ht_A?=<grka+l7Y77TC/>_7<,(z6bMN)"]+qkBD2B&FS4`iwO7HFrC~"Hi/g]n?=ID@^#G{xyU6sx[&pLkF;axLTmjO[?*jP}I;:"tPm)MtRvJS@fvo?y@M7qe]`chVFttf3a.OYj.v[ONCu
`uS<iY32?A8]8mdRGfchbFq]X=Oea;Pg(aGm11hh+Z&xK[k*xp8ds{PtrKJjXC2Gm1#P",7zO4At[3a}"IFLaA]!8]`,O]Qe?`cUSe^rRN-!AhqOJ<aZa|)h5$KH%fySAzJW73bqbc5Ivr/ACUfHJm(^(2/T](efftx!w>=V`a=l1P+~&!Hw0^fu_h5FbJxXQHAVe|I^ih3JWzo!%,!F";v(ctE-w"u/R
E"*D-!BkU2(sM+lHmX,f=27wK&>qiYXQcwD#;U%:dl=!`AR]-4TR,cSCk<5#^R,+!Fu~L{imwGGtoyfT..c~Wt&sJ/@{O5RFQNh
SW!upZ8c#x]F].+/#m&Kn}R|e122u]fFmxc7X(FcP%m"M/&5g?,{J=07XHkv78v*BuC`aHj.suAw,l`xnXJbM)
2Rlnb7AmQm}!Ty3^!j"T?G
$`e?D?Q~=OX[>V_G>>sm6Q9r>!NMfgt5l(28b+j4%%2W9BN:`CTP#W0@phP1Kh?uM*!Pj7q5-N"24CqlkNX|z!u0K%T+HxU~U:k/x6qM:xfV!G/Z<zfmlm%V"FNn,(Fj*8m05-v|jb4(?[OwZ99XC5o6l1J7vIk(53mWz(n2xLNR)4)vS}]g)>I<53y1@;le@3L"Vo@4gpfLf5At
D3L"}dDLQe0,]:{%*j^CUUL1_;{B7KxX:-WF/>m[oekH@5L
`qNSWrcxZ==?*]VPykkXObQZ|I6
F(unT9QkxeH$u9HcY7rS11E0LG<#N@Oac^J4i9uN930rpprvRFo#l"CHg39o1B&0"mr,l$uWN:xS|/SDKRnrY&$7@]WEl*73DP/1SkG/mPt@LrMPV8,AK&D7+%J9LH#bP*ZSWZnHa2_vY`4qm#c<+DOAb`xPW=2G58$]^vgb2(L87b/#}fn_j&qI;o#XosaW;Hg``G#*;QMamJ/Lq?Cm&Edb9B@m>bFMndoZY@6FS#glDW]]Xw
wUA7/nl5mj7Z*{O-Vx;Of7U;1j)/7{p+ica{1);
3*4=u@#=QmY<Jl
QO>Ud+&(f
v=$PE:_8x(X$hwDeJg[:ZYx&rSk/G!*G+tKcvLaxYld5Tlr
G7.f@*FCDVJ;0s??h!r=EY?+]v%Zw%3!:H$n+m&;,b(X#6K5](e/#dEsZ6O]o=N4}HDR6FTYIX?=%8MCxcIsegOjR<ucQ:9mpiFH
q]JT(r5=w$raD}.&&P5:>~7YQSiuU0(4T-W(WPMUlWAD=Kl?79&gIyISEZ]_-0XoL0h6","JGK"*U*4zj?"690dFZPCWJ@9|qmYSWkP)4#Y~Kl3
jzgE0J
k:eGU[*",!Pq,$D7/0bc&"EuECC=u2chnRb6{Jm+kYeZ}&dez4.&2D$gs&8pBp#)M!iZhn5s#=5hZ3
7D_GAa[-2d,z
M=!NVr[%UvP
YQ/TkpX&
,e5`q[`4s7W_kijdo$e#%
`G=%3OXL1%0Fwf@g$aU4^?,w<Px~CP"Ahafh[OjIR8FU@~2cE4N-/&2$9Wi0E;tcH0(pj8l1k(9G
ecjX?p#aei2mGD
-gI~7l(P)_@`pm-J#uF(:?lw9+y)3VvNav_N6b?_Tc4|aS8=:k/}%w=u6-cAs&Xy.Y;^^B0AalhONa%s8jh`B?KTt>GOW/EYig!MLh9z?|kA
BJ|"ZZW3Og_dDCza6FxqH1zG~fxJNm7ZbrT4fmWC+eKT2%ef_)n?x<0Dw]XVo-hGVemjcFS)--1Z#AJ7+iVxN#d;LE:bumn0d7h1k=jSJ=iy"JIXIrP6SV7Ily8qQuc(lDp)6yI-
@"<RYG&rg;d)js=Q@t#">@bw^f267*&^f^l[-yOY9bkUpI0.Db62_ulcYs9j@#wREu0ImR&uV9oa(%ov0?UTQ/U^h/&+y6*[Fs-gs1g7<Z49GP<dEPdB+OkRXh9}Kp"@(Zy%J%BHf9`|!xDAv@xa2=,=[{Optzp
C_3_h@_UXXhnF4
{=yCL>[Ufp+si^g1mi/mt2&tt=KA;=!r}1@$%n>-1Ial>tFBohxMsWDa9@yhG9t*$JoS{uuN60F#FLm(l.Vt!UdKtH)+3I1t
JMBN&(0U"j]CU;(4p6[.:1fX8u&q-O=~Czf7jM?nLQ351i9R4Z9!dnf7jQlz67_@D_FlQv6vj7EoW&8Xf"y#Rwh1tAxd./x5@T,nBe:Gtd&Hf![<)h=D/}(6<w"j`8Iqf^M"7o<2%.uU;h({c`Ta3%p0M7S]%ORzvpi
,~ZjgAALXvoFPvSS8=:Z,FblP9n.k,C}o3D@9%b
oGZAa{va]ct.Kd7F;Tq?w9.nkJ&Iy]Q0v(3D.xQlSfS@$=SmLv*,gnyz/^(eVR35Uf9y^v,$Z4Siu_6WEsih?i`!W;k=*^spZRLh`(T7XPb<g4<J&*.Oe.,2`S<(';case"sk":return'+]^@26OpM*W2%ie#|lh!QJ7*UgxO98bC1H+YOVsebiwQaQ{8c7G<{Z:D/o5%QgQNBmkY1T:H|cuTw)A]*_n6$_/xn-^DGrgB-cd?B
/xbM_Y?p*B;g(:aq#%BjZIO>3_.U}w8af.FEiVSw*JAFQ^K&[3{
`66u?d^/Foc=OA}pix7PQyo!&J
R0k0b~-0"z1Mck2yFaAs*bb})FyLUq]XtJxalCC|uog:x)s|$-kTQb;~WJb=G)n_[qYfW|N%c[KX4Uhn7dv}CeU^uPZ4wqwa1SoLj{"=UXAT
mZPW(J*J6plbDsn+[;"kvv.o3g4b8qcqQSR3Bp*A7.e."WOPPvQ.OUGRom
O!T2O_#[q&G+[-O>/cU0]I]"9!@oD~]/shIv4xqT!r*kp4F#?-h99GqD7EW->J?cjKThEv@RUJ;oGj]nKtv>+-lfmXKc/=.uD=lc,9[5,IsxBIUjkCw0b*MSqTQar!<y1*p*
Bhog_d>0yKRy(7V4[4Pq@pDAW5)!HYo`Z"6tc;KF/IEgE>Ts}4u9=Zj+r4~EBfg/
s}wwrJkPp]<Jx4fSj
iH?<Z[q)j8,*#$dT.e@VEC-ijxPL`eIm_Qf1.FuY6MEP]m@!1)q>S*vBrZ4_QFm8)NJ&9Rc@8vTOYc(`":bXl9<2yJ>1L@/CacIykv?D&ceh(f6`T>R/OuW"`4haYo/7fWF0)-C/"JcShP]&]Y(
#X>a!MWS)[irqbFt1TU]simvy<rad3_vP1QCGO!<`JNrp1mO]Hn40{PF@MRnH5Tffl`lrnN;dX8D71+6W&4$2<X.a[UUAQXC`{fmR3
8hPa":#kHs<*D5ZLVm`MNs>YQY.&OHbmxF`([]+GJgyUlBISU)C^|m(C*ixU_A(Oz4LX&kCmm0+1wuC<!ws.Yp}Z,a"
7+0#8O_k4msl,X*UtFbFZ@
CsdWuZhHjjS@"!%x77nG!k$mKZ[<xFdT4Y3UBa4l<)M+.Pfj/Q&^;D;K/NKUV!?P2MD5o%BcTGJYc+.hx_h+EeEuuQjn&y7w43OfCgX[9%a7sYA*1n?GKSG#+wc=Kg_[`9
<y!/fW]7UtBi8.7qCH_b|h7B7![MOezoA+Zhr->6~PA+L%>f3c
ndk6Vn
MeDi6vj
-e?<NMw1mGAr>+>TDt"=9(LH|P<

6xnqdx?UM%x86XrjOO
o/,"33b.
!<^KPz6p!!`eN7L4hSrcKHwdyWs]h-LKdig2HoOe@iicAm""4FttuqTSe-!fu~ug:0&rApQpwX.Vn[nLy3H6xnJU`b_LK4r,mIV=5V=ZgCBiut[.-t^#]3@n`n,7*EV~/:"CEKK8o
rWw8y}+L>ty0eW+4AW):@rI?#oPn=#dHC,":F^jI%6e*Agc0Y
o74aLd&65GQ2C
GYw@xCAP.k:od,6%^]>7,ih=goh0Jy8#!6HoQbw#7:PltUYL4ehzjF28)uVZ.F;O#j%%Z1xlO5BT4&qP45,98`FjvfN.HXAI_<T#vbQ
a<<LQrP38%
/V*RwY,f9=vB(El79in:=Wh"<vm$&qxp#Dut(Sq@83$K#Dw#cPpCW.[)D*rR.o}((O

c*~W1#-i=r7H$&&I/"*JZX3Yb.&^e_Zg1Y)UJ"Xv;?f*[P<8)98W#wOU-_y!GR5Hf:{Ps>>,sqZ&b_)1rN>(117CL>Wo3aSxT/KS{H:QZ/NPeNQ&h$1Kwn{$12HtdQ>276N`N/vgddQ_".D<9V=1Xk.
n?0+dA~icUAr`I3/`SF]8C/@a0n%kQf0,U]!Cdy
u*-8)2Z%MG@/)/Bng%WYyfto6Yia_9?*Y$H@/hFd>JGp@YrF#s=B+o-y5($`B2R#l6.3vx}95L|LZ)Sl=?$=j>r"<]LO@PMUkgFJpSS(lf`;6IvBfZ~fSq*Tn9soxe(kcewO3&3)n&W1p2(R(u#KQ4%AOKG3Wq(XgGVlv;_3&Yl1;;wUKPpP8co0t0T-y#Ew#5Ft`SWe$(,co6-A+oAc5%0+E2~amd)ru!Zx
$;N>v}utExij>O[d
ii@leLyqsJWiSub2T(-GBUrhg..
^BSd>8jB}#62/o+2X=
p?ky<,`,tg;YhtbBHatab&Ag4g?Ln8z%)&%6$vY@Pg?sAz*sl-=OQ%^JEY>ZAplT/uI0XG5xUj&B?}b=T^wE3[Bg>RDu$KN)jcL"pmwUPZyoe2WA%Elyw)B,)n367H*nbT-|dgNtDgV_(&SDv1.,:ZO|-:^V4[JuHjr|;7Pww-ap#S=pO!lO39+;l$&h0.$skG(7F^ZL9/.)^!6z#Prxy`D7wLLr*&Zvi=H+0C>KV:gzGI^VJs+@WSKfE:)Pw]kS]6/[-HbT8RX]7[)Pt
s>H5-@p};ZW[bO#?atyu3
f1N;wN%4Pb$C_X2pRA-c6Em%9xyt=%3Gk8c$Emgm8?j8iu2rCppSOCS>jidcGK,Yp"c/S=.;$TQi5DUHJX8avUQnN($?cFTO%s)J(:cJ8$_!;re,8^Hv?O!G)pk/f%A_c-xW6A_S-=<pL?1x&
]T[hEU:?9W_}Eqm0]se;TQ"rFT-99}TGh
Kw#wSa%i^.y=%iM8xHc7Cg0etEbX9=Bt+}wct%_jZk6d+z.2Pn/PD$@M$@=gTbd8+TBzE]^K]^P)-<W]2bg;N?mxFqHUVbS=ZD9sE4IR8jYIE(f.wz%[dPlLS^G|Lpm>x!6Hib"W=OFl%[:Tq}&[=D+{q`>B:71JYwL@<zxYjovSq
Zus$k!Tsj9duC}
xq]S#%xvlFO]w-Tge2_VJsI2a&l.wGZ1<0m?K6[
#<;5?pv7po;^{M&A,$tz)%4;;3k:}yO@"k>/bZvS}C;FuOha`G_D.EUDDin-LDCxOgLEJKi+yD*^j`nG>$[;qbiA7Tt0.Y9U.?Zf4sfg/+FRetvm!YEFsESU_6]y+DR!iA3E-_z=ACnCHh6j:;Y#W[7dxP31,."wZ@NuSG#7G@3#=4Zx<>RGze2vMr:$(4G2HtffJ=z,&#aJ_$_K
JPpcA{
+^9>.2}$oocu
0k-|CsMh.Pyj+l]&[E_m7$mNK7sCP%Fb7kIS-r"h^W/P$++/S?p.[D%{pM^
g6`AD6DFEro[q[,BdO5W=|M+6$saf?xYi:V1%bki_v1oGu"
xAf1(=:5LR&HEs#.v^aogG@RR=mgRwR$qk%l&^_O@3YvMGh9SR^l#76z8]B~lRrO+FmRrT/|?Nl&"JDZyO3v<bo7.i8>
|EDw2k4Qin}J}tHgZs]g.xzgus_S^#Jc+aIBRc>u{>2NmlBmqaJT`OINj[xHqaO*&r0$t/RFaofO#&kG8WZF)[VFgS?]B-k<7)PKGF%.m_B!,q2o]Wq"lt/+?8Y=ZXnL/Sk9z,p>A-xklLvB<L.=1SLyrRl^ksK<R)<L+5?7](%)3JENMZWy4Yl6[IWjwOZ>fyJHT';case"sl":return',Zu;:h"DI)Q*#i].RJ`9R_KbaD8eV3M_b<,S_sj=wdU"3X,"/1E,H#h6Q#dd.u_>s(!wTc7r|y:)KI=kMb_Id@8cDVRHH0ZhAt6W1sO&odLc2vu6-X9
M7$nA]6^A@;t(lz/`@?coTo@(KlZ},!
;?}qet7cm/#W.K$U)iF]h,86xBQOpXv0,[<Y$Yc?<`t&]lx7Vw`>ZqK:S75y;dbOy$#w~*#<ZHKnud!nT;x6@9ViN^G2].l9?VAd<C4
,&$m^3i&6GNRmMInB/rqyx@rNu&>aX?G1nKA5sLV)])v.S[o>T_Ed;GHqv=NM
2mar0h@!)<Ds+dtu;>$60`38BEV4;bRunaVY@2,tUKrO!RDcd&AYIVLhu@cvb1=+a!8BKZw*q?/^1RW)DRmp!Hi)|MVd146t1U*n+78mPib;;x4pxM)G(k(n1R0ZfY+%S2$13IH3B@eb3RL!Yq;2==%*E+&uI2Rb)kct!4egxe-DL5Ifpd"ix+dKW4"tpHU8$1M^sGsamsM1JvkK1R#+s-+g?#72-i]u_p:c]0+S+9s=DGN/dWI7v+z$QsojkW=)ELpO)
)1Sf5S&v!
~%781/xxxSW8]@ad#"?A_rfLG/AijtvYZhj"15/]4!HJWOUIzoOe87+I4NBKxL#6:!ZRbn_AdX+Y4J:f:2U9@cb+L%Yv<[7Gluu^p&fFOi8"IDSxo"1(H`1,Z3}5^]B(+V
h6(zpJh2)>QJxUu,G*CUP<K2+t,L$%:t(0rs!g&e,sRQ(MFYKIj1LTUT`aj+fu^_3Tm^PN21`v*:]dG+S.nw,POqAxXP%WJh[s_=$Df3N>FP/V*qm::Bfl>Ik;fUC^:Ok>a|&JwPN%]W!h^s#6tk^6;u]J#nV/njD,JEVz:)e{r$r~-Uu50_ry_SflZqd;8kXhAeW[]o-!<gh<s%X26}8GN"d5sulc2]kLZnM<+{u*QeS&au]Op_#%n~Hw?P<rJ=D,o;N!MNuYQ"Iu<lXh^FJaIewp:]"i4/V11v4Q(knFX8LP3@HrxJC6?![dE-4@fVW/)l,]"oT5201NBZ[pY9=+b!u2<M/+b]06OpMlEu9JeqA}2sC)Ego/e*bD)0!n0M;AtJ@+r^B3G2ef^(`]#`hw$$ac$%hM?82)+8eP(:Na&jhF
%mR[^FqmvpUyM
B,}c&-
<STsD}w*Kppgg*!iOaL*9XL
m:yes,mia}e:VY*SrX51d&tO^j<0;B)rz$y&^o<Iy[eWh9xuk"s/73@).<5=SiCVo<5XxC"%]WQ
!hEA?UVye5(hcCFo!7#S!STQ-Y?mY6o(^IpcP7ulD&^(CDqH:_=2XHsLh]bQ*qT{=&(^86[.e4#uyj.&?>x/QyQjP8iBEqJf1>s@a2d]SEY%P|#}</C(d0Z}*x88.w=[
3dVb"hElw<wd]Q6!kEbu"r}osbN"[m|G@Q_+CON$z17U4+iS#*bG1Da`vf{/l;9Q?CN@E_,!,^1;Qjy.VtAVU<p@.!3:9##y)Qp]mL7$a<Dc`So_@cP>=;(Q<*
7(U3b!-B.sj9ZT&O/<SWIRYFiX5*0M0.?AR5GR]OQ_iW?I*@@Rwhn9VBF>x,MP$uMr:s"M;tA]*`,Kl"
x-b,4?GK{%1ra:jr4!xe6#1D=H9>+`5#%4z=xmoxGYo!vOd-DgNjttn4?d#Ak1V/W39(TFA%gc%6?PrMn/lQn?z`].Knxxs+U4uHx/ctVH;Mgx*$I[3$`yZNlIa6},Rav8C$z;:l,We*]]CWsf5[~)k%2Ej,@Ac3WE*Hax{pmhSuOg-f!;q3eU5"aOPiI
3yEizOtkrdUSR7QHTl"1pa;cu/zs9rjL{C74+m/6,AnAF<fDi7rM`7_$s>8/<L!
,ArGQ>BJ
R+y|H;!gAmZ&8"
-+gm-)$PSD[fja#..0T-qeLQeGIw,%4VGLEBLw1#aNDC%/@IS7Te
&eGs+1TNrj=Cc6et2Z?kVS9FI_>QoAJn"g9yk4ec
s_:Q4`!5ySi$*/"a8/Y?i%S3K*J][e;WAUd=~1OwIQEFoir@WXf+b0`DMW5!Fo@B;KOfplvVF<Hbrxnv`:3m`UI`d78Eg4$;6-=d9`~*Nm:a_sy/5*yKpD|v)(fXkM0sS2O;l@??h%+1R^_8;BuP=We[2D!BAh_h_c]nVdsO]qq)km:)@?mU)hG04NG=#mf/[*[MQ[7Hs^V#pq6EMp|Syy~A?mQ2EXH^1chdO5xATqoZ7K`<jXPWFCF1%eF@?L*^J(RsbKo
,JLJ}+x0<k~i$)kGap1g{6tA>&zB3D|SrMy`mD^s;V!qCY~mM2*1H"Jw]$gGAg67QbhV%J&9X)n%R;{a:;~s_<f,MG!_0k&`<pJDh*.WG3ddPZJCRv~A*:!7r+=moWW;MS0t;+r;*RrjtOMm(lF-il[d]DtG54Jws1K@gD/eleO%,qGgq6KI70ku{Ou76#h1oLrVxH0Iy8^mN.~brKS<B;00OGl9|!vF%AKJ;]b>~+Al9aCFb#^g;]j2tw=nR]DVTx9@Oz&8,=JO=06)-Zinnsh%>$Sabk!)mBMPy]RmfE;r.(qK,$`,Iw$SX"7heI6j&z)uMQ<8#wjd?z)OwnBv;>2[ig
MnDW</O{/T
~RN[NW9vg!"hFiXoQq}NaRsS6-u3V2%Ml0`YF=#T,=Irbl/-Uo+2OdXul&3fau9^vZgkkgF#UuIhIrDtJ(!Js:x0~dJgTH#t?Z8<ZuLGvE$"&O7>?p~F#O%`)#~@`g<M85WW`s1$H*I%jcCDT(#3g5s/&`7V`?(1D7X8T?R6g]oclgF_w<CsZ2wiWXA-4`|QtVfMTF_RWS4l&DquVfG*.XLV"=GLmOK0dC2:_$U0axq*%Isq*:TKqvk+{TV/MezhPK/a%I2QfXA52]UE;Fhd-kI.a)PGstki!cn]sDlg95BS/A/#gm0r[!S0Bl+Iv6iHwD<t2$`nCEuwOHe+:a+@xaqCzpG@Y.ce$vk`HQaTa,hiS9&GG!VS&J
@O]u"Bu"2
/2"4"GlP0?R(1_R?BERZ<N^"3}hMK_.>z#U<+y;PTK>Z0eI-/J/eW?tufn@[T(V~sMh}(XG9prg#d!s5,)#]0Vq[4#j>T;n/:U:$fvq)ieB*i*fMn!LIxR0q?<H`!<6|!MPiW#g?E"-Ah(.wrG9aXrJ/](N6@HN
Lk6gdiVSJo:ucbAq?.WHV0yg&];>bLOP%FGWV1o?bAR[:ef;aR+~SI*V:)hyp{o)';case"fi":return'!X/@r5LmT(pnUoU"Ba1.A"m^^ku"Mu0VAS;:j5WPuO5Q;JBYk_I56UKudslM#5,-rTUvJQ{`diq2sP%+fhXj)l9rgJ%nax_Wma=x3`jN9[+dO=?ofA(NI-/+IC.!=K|Xqn&nxqM^Lyf4^9Fioqj]Lcf-p+ws1
GFp,t$
7v2eG,b550vOq1&0x02pY6lOT?Vt["Gem(xwlOyTSkDGmxZ)hrJlz)w4o(M]m.pSG5W6DFN9R7.5d04HeWq|A]rc>z>NUbLf>n//4I,#;k&2=s[bT+O2K^uc86EV@=Q!YblH,tN90faaLP4XSg&v7;YGmsw]#I1go}y=/TRdEoYvnM1>CDg5BclB]Q"2=d.:<E:Qha+Js!LqQ_C!=%n
"!wdMj#GP-dFPOr/9&4
z$1v9L%yJ<lOEML`2bd=ZC)C7>hz?b[|B[q{8|0y"!;Z5NUk5=b]7?m%=YZT6zbugG1s76%yTf-W/t++N1k95Ia[S27jOAa..#_J47y3DExtmy88L#&OvjT5^VN]4
BYn_ngg%>=Q%0Z;SI^^6[z!=9$rZ4EnM*vxlG,YamOABNJOg
KvpwA01;F,Rf1QQ$Q+05xm2q~7
+JM:=cBE_($2&@OFn`RtA3Dx/CIJ5G3sQ}lX"$?3nt^cg#)P=cUc`AJvP]&C#~oQ1LX
4/gdKs!BMEHEP.AQCXxKC^tyswGaJH=5e!xyQnUcds/Lr$&/eS=^Xt+BIo*;n`]A@9SJ:mGFl[9rtdSgDkJ]^lLy"1

H!vECA]E-mMS`2;Np?!;QE5EY%4"#MBx$H%M*)([nv?`MHX5^w=&Q(@xHA(u$Q)3AM30.Y%qs-.-umfU=c$wdKwq.m8]:ruv_,u=xZ6NbUO$yc6M^hv/1o*"tp2]n7G8Wzhc:B6
o$eu;s8i[L
kqT4#aG,:KQ;MM"Q%DDojVpt>29w.14:hyox=*F=n;"]Vp~_c!:#9!H$Dh>5?*;<m!B$AJ,="htv&[xoSEc1/5#4m?cMZXo$^H&&pVZf/gkfr8`31]1eH+S.rD0u*"5su`_xE$vgO@wqB47xJfnS!:Sm5yG0,V]C|+^WG8Jui$=%v:,;SK/IJENe8*$dMQB?|I=4_"-;g=Xx_"!;NJ_B{0<qQ(=H7?W5}u.:u#jnUXpL
$T>{a}RFE
mQqyxY(]870Ig]tS0oW{DX.wuAOyXQ#tyH9#rNT=MTH}e*!,SCgaJ2(R<=MPK&@cLLATeHf[5Wqd5,w~`bX~#gk^w[R7a{@kN*gPW+#!Z&

4f"Fbnv`*l.$-b3-I/Ry<dDZ+--&p8C46x2sQ.j;/&`.bcIWY)AMxvHaaM4Xa."-$6hURg
rY3EX#>%.I~[6NUIP/{]"E/h~+L#c4IL(rJ51..]sPj<aXrDCw1[/#GZtxU*SMcE^uB(7%yC2<=(e3MUFw1[gs7]k+1hN!0--u?=Wmld-q*D=`CpO9V^T^EQm<[$$J:?9lfBsQ9"H6IIX1|Cj`457YHX?)X(wJZy.0G_d(sLp>B,&;P:p%#uJ&hrav*
2ay=3(IEuj6q%[}*`$,I@B^dER^d[#j1F@X(-X|vQw#9#=U^X<<fQDY<seuNxB`bI&W0&>|3oc%Hwg:9?CDRBjIPL5-0(K$TP:w#X$YM8dK(RmdeZ0erp`e7vEVUt+|`28@_S>=[=W7D_!k?q<hY}%A/RsN
$<u&>Si5EftD`k(][A@%c56-e!Tq^6.`1:KI5g%x9/-AVN`=8d(oY$U15n~*qYAnQ]eD@q4R4mPXQsr,OF)tHIQx3DD)JC+]6<@+0"..]2i:jNf`S9!@z8;KKZaVv0GZU
*
0`Ny52hhH606{[H7%1|")<5a/F;aD9["Oc>ME@Z2^TTHZPUlW(oN2,2,%o:bqeAL(F!dHox<<_rT{knv."XQ?xq45wByX]|_{nt_4E~7`RM)Z:s@0XU_;yEA[)`;<pv+YyW!+?Kn{PcLDWj?Ty^H1r{Sh_%ZV!aw7H[!n_5!g!hE_4}z&]5pAgxlWF}6aZnB$O{)2Cb+=dms|War8?J)ycR+f"(QG=r"8dfZr7DK`(0j]enB<SNLU+mI~%jU.[c=j@nnb3`+J=y?qj8`?hM5d7l.!n@]M$7yQ>`5D!VO,(4B
=zpxM70(r"1@;=5l3Jl6^I/@
--ZpI.po:7lYL3m8/gp&?yjj-QWb$w{%T*NL!<0fJZET/b#5Mc=aCdp;9GTuPBzD;Q?aG3rZUL*sr3EuL!TmJFRb#uCLi<CX?OIAyx&1F#lxu1upU&JjE2g"AA+uGoZixOVmy9TFZNQ4/GyE@qxFan8?:CJlF;"P;1iu@b*f
+fUkXXQFRW/E1J1Bq0#
:r4Gh"8w@nbpDsW%0Y"V$&KLXOhve;CDaxChJ8)J/l)lYMy4A806rWhJ5iU;v-wg88jqV?v=#]08PKpT:v%W3JisaS@<i*x3[dr}iY)=&h@Obs2>Etu/n
F&P,qTK9hv!$l_08g]UMVG=|if4},|O3?LokP",|)S]pLR@wiA[0HC^L.n?nFss!J>(~hz3#l*;JIlp},--Qed+_&b?gm5BUcfkMI:OVIjJ%@Eek
=.`h#Cce{"Ji"
lSHtz8ayjsjo_AM-^#=eV6i&jm_o$)-;q1
1MCln{8N]FE6`$Z#9*-z4B?Mc@3zoF]]4ZZ&^a;p9
)6Zu^aAr=ly[Q`MPmow[G!P6/,=
V`4mSk)sV|k7HMuj*qr_;*]|j`2=ffodSDsxar7frXqtIGlYl~FLo9;=e*oty*g:7xD$(")y.YqxRN"i)^w$H-bnJOObX%1vOkcYHPf>
5[O,by%^{wMteahg:VC!H8ESMog0@2=OoQ.F94MLNvUSPq)q+^a=,DwJ-ryu&0G:%BOH%[|t],=h3YrF1O%NS)1sdedO[fy1)Hn&cnjMCa_[C)*/gk>TaWo<Pdyus#7C`Qg&K=nVBk;jBifI8`hkb$zgTX{T<T&5_Pfjz%lG]k*6&)z!8FI%YWf/GCX%L9aZ)j@"n4Q#pF=_w7;cm8~s"/NjU>L(R
F065!ZD).<+rm*ZTrM+9@_vsi-yR@@8ZS0(BXuq(qu6:mr97WN+[l]gT3&nt#=PY9M~ckVhK#a=>E3?&g$4k&&n^,fmI]ICDQ)lJeKyV8xF[&+o8sqkYoND2^?V&d-z^l=;Li10^C8Q+K_G+pC[0
AS#_nS;,qtSo4Z;u5f(#n[eN-A%5Bff,ly[l$H';case"sv":return'*Zu;:bT.!/$5$fq#@l*^WW}Rl5U7794;2bF]aLm@^PYDtNGUFNA@qQM8wVAF5[VJZWZQ6W?eWf7.[C8F&!eUDSnBs(Rc43xmZ*Ms)(~8;7nQbw
@oC(]myur2U[Pdp!c+mtV|.(I.4W,+wgUQ:NB1BtXat5_z
)sC^As}:gNb%u3LuAj"WA%otV*d"JXTUwNQf)41[Q0W]hU,(BKchb1i8dr~B1z(vYyfTNKZy8v]a#2ymQs4BsY%e^4EVo1kk5%?c6Rn5|pJ
GU4-t_GZIFXj1@r`4owtNk-Pf5,^21Zy(ET9@JL3*-AN/bBn^C?/$S9I(vn#,Xi&[h
El<Ze0[|=O9i@/Y#f}7k&U#*7{m{uBf_+Qxt;*7>gT_@>|Z(Bh3`Lv_8h[!(8s;Sqg5Zm2K(<~U,x5qFJ0:ORaiIP*e^S}H!JyhjYXj6jXQ,j")qkn5,s1@VPwll6Ra0s&;PL}tqbYi!Rr/iGCH6#MN>6iS]CHmj]e-PWjCIXIeWhM(JR2"-7w#:T.)TROnp5>S`;.%GA&*$s%4/pXS
5fX^BtWn4e/4$
aVhg#a`)
ZcPU;]/
xIcZ),Ok&ft
ss3]J5Cm<)2t`-
,3?6yu^s?><LSUK.@jtexgB9wa0!.@;SHYXG"[lDK./o9s-5OHE
`H2a6Z5^(;0"!T7<N;sQ<r3Dr]$}kedlepO^M<fC:ouH%R$b0,:Or=T
"_beZd,Yeh+`[M/0nB0ot-F{B#?&e/"Z2-UGAw"4w+9lX#`KtYcBBdfm=Y9>:q+/4%r%E0aZMAob%/l#PLEB5ncsBWg^<*m$y:uvIO7$Ryo_>@1R9fha3~sSP;*7:N2^+vI&xb1d_9=ol-/o
Si&v3=KbyT<5G:_R+iO5~L5gzYv;Hf
(CAWco5z*E&5bA7]uJZrOxp,TrHF=sbF9?+

"=qLf6@#J[y%C@$4yB)e@ct]Ut-Ak<rEaldc>30>miUfQo6:7of.ong>`gSwlXu84`4XP4^
UxhZ?%bG`
8v-<]o?df1d)Li+&3Q:g<`Bap^isJkxAkG2^}>%Tc7=#Y*=`BeL^^TUI(,p0X39P_@{sA/abeQNgOj{ZRb)9/W[m?;+3sACA1!Tjqovtg&.uD_1:/(jcdn.bi=]"t8UFmi25%2@c/hcnsJuo
Um&7Kk$M#53kB[;0rGF,"~u-!k)@1rd)ph`(;c/|Nl-q&:YOt#xJd0Zn9$Y.#aH+`vz)a}6!n`_~L1%.ZF86$Rj$saj8c5$`u
5q
sh":WM%T/$X`
AE:uE342<SN.p2tbq8!<`,wRm+J_H>Q/<Kiy
O5G.XC>t^7]=4,8wPiw_;Sh"5Z2M~%jqdK|N#.w/g$j%8y<npm0!]7~4{X17n,s;Bqvn.x5#E$wa][WOa
I*to:aHOgt8.?[uybUFp.IX0Vk]T;lwtV-S87>
K`A`=o%f0Q-;cX:+)/.H/DZIoRS6H
C
#e8awb)aYd-<G>=qE;*d>%_WHPBC)q/{lt!*3K=;+~(.1/?NPtC0M414")b:&t$WK/E4C3;I,tQN(y8]i%&a%e&:xqIA?rWH7=Z_o3Sayxc:U3(X^[?ZR36Y>{HZto/%x>PN#fnZ(ubstzNN$3"r##=FNg2h2+]JA8#))D/{N4*TD03B$"?%^7D,"ue_ef*#kyFnu}lhSfLt]j-"oyyf?f=U,gx]xxHKxTuz7<b`fkM|A~!afG4Gg7-_9j=WeN;,rYf`M%r2.i-+)476(/#$YuC#lK4f>w^X%|.Sp4])vgUA;EL`U7pBr(jzF~S
UvD?*%:^v?$]gF120S69Je]oZgf9waDbmS+9-L31eZ3XA;c[
o?j^n:}F2In:`(LhBE{,s><Ss3k.+;reoYb4"=OF:An8ekzhqkPb:]Kh|Cd3gT4Ujt39DN$$_vyl>3~4h5y!
EH<q^Q[F5_;XZs-D26WbgGw[^dq43J^~/AUqF2GfW]_BHRiLj4qFNeZ{%mp|9?s-W%9"Me@TVS#6g!.bs%"&bW$JQ0uT?KoYkGyq+oR!CSlIxVIb.x#h&|fs9V;~rv0a9Pog($/wj%^8829%lTnYPBiD<cDwY{)(o0>+r41RVOWGC4-+uUF:71(^w;f$:swNE.R{it702I-N#F9!t!QurZJm_s.o-?jj6`$WprZzx>#<I!Y:r6l
d!Hq1ZW@&IBY#CY6yhq#^H#:jyWATg@K[j]Rcmy<]sdh81*&S;hzISAma|qWdFaN4qw>4gem^;<zi&NM<#:~*D`Lhi"B$));4hPnL0WfgiG!?f&pY$i*y;8:j$^^A8Os-hwsx[;]q0b1]*_Is~7EKy^uc@LxtkLVAZ7<(}8XxPq^3:c8utm$t[MhHuOYUHd~kfZOj6W9$T.Am{f]e})iy((2DXHKosP{:G"EL:gR:V9Cdt*D-g(qO^w~9TPqP"CFV_go+N^mA#d/]/HF2*Zu!:50!1FE`P`{&k-bj{C2],2.JiJWDYljq~v"ED"U"3ml$^VvaohZJm2]W4>T=6r6%#V:m!U9NqN/hP:c#KB|^oCYkIw|P*<,gvXSV7K.sX!1s&u(Ta]+^aU)1<W[kGfo00bwKw&9(`0E;rwrkbSsw^Q[,98bWJ?N(Oe|:(c:4VLj!%>+<#wM%dtLQ{wVUvN_@_(tmhU]S1_@Z%Kt;P]+^q=vu*e?%a9q*
la`dY_Udu$1b1{
bQxR^gA;if.#L?,7+gM5mZD";Obv8>cb%#6Q<YK2pP^CZUg$
;YYz`F3#94TsH}Ft*y$f9fFSfv[ue6oNaNU1$d7ZVC:n(D5mLWNk1LYqGSlUFGr{7CBi&7T|>PbjE;p[5l%G<!ejf!gGN,!Awr?7RoM%gZ"TO@bZ(Dgg2!@|X*Zt(+Z<^M?B$N;1.[&f&Kcb`|rHFO<2rk4plb
Z@PMkwA';case"vi":return'$X/<%]A.7Efn]v,BHC5M$V9aPuu#Kr6d@&_M`fX*g5V[|9d;hEnicMd%+-P)cI!.111UX^[o~*gd/Y7x>q~yWysa}s/L5=;ipkbt~W6B0]`x27?p!BKIfE4V`gF_ZxkUKV}_9X4Xhe!XErT/;[L87sOFkUKk?rEj}^;jxe&hQ:IE525tQ`#dcn]ckUhSL1chq<HJ,[@6q3l%@S$Q"V:GO/jO1RbYu(k?l2~g/D,haSku$o}QDkTMN6<$cr?
?uEhLeMm8fS:Eoh&|y1mwA,MXEQGZ*IK`+K?6`&DEZqnHu"a,UdY"K6lvVrQ^e=`6.,yN>=7=d7dN1jgdHif,NA%@k,#DMZfPA+"?
SgkLC2lo}_=#G(45.K}Zdb[.QNoUR/J!hK
$Hu-dH;NctjwP3!kb;aIar6&fsNmFM=z]gR~[|PYZxvYW1iF51;hy<cnJBnkkbwOtw&P(*H@hRk2[
<^mX2Q*hyt&$c`HKHkMN;CH@bU^tKCn`du(iF`x/wJw%7[&!9Ml
9^AIHEw
FSHs-tpgt$(,fm4%9e$+C28YX(S5dJ.e&;!ZP~XH(i#LMRTI!!;#V"nF!.Kt_usY^JN):7MJ8Ny^j[4LnCFJyNm{Uc;#R]9xHce{G@i=4w,waN"kxV4@LS3DDf
]v-AT[~#~c6XrxDBV)[A48".7TUCyu:7U>A!fcO;@*I#l9oo/vJV=Bvuyj<PbxSMUo!>|!~Oq/hgFoolBUhvI:s9xI6g[@s)wBk>ZbinQ#r=d,0h[##fAOCLQdU"Idu2e6$[fGn[Iq=D[Z%<XrwxJz!ftDO!I3?dmhy7O75_h"9aC/GfTf<S^@:%ap:kpqu`+dw`Eq&x:!ILbf_q^OLlhY%V!M&;D6/?pwY0&UO?pw~`~CJ2Y@-fh<h@er1`Aogm]J`-Vk.el$["hn,-c"Qo>u|PL7A1e5}x?=;Yox
azy&Kc&F5wu#N_q3a+vSLi_-o=vXQ^S<J;-i^OaVNgdiY,J(KfY)ph-;c2-E0]?z6/)LvT?RHYd/KFUHC&wpr
Jo-;.|*/Y^tT.H.Z?fl1H_aE48E0t(Q>Xxbic6b5jad3ejqw2U:iSq64^e,CAwotauu,?j*WfA-`cG$
#5VB!K_x53S>=w]Qj=@ew}6Le"D1Ev/]=Na4e@8/JN$YZh08;M7X/a1&ok"vn^Scr<dP2tAsoq0^#}ck10n-ct]K:59Go(pml$e./&N0.!Ni6w]SWH^]pIlk`o&c0@"LSqsnn1(f8[8[&@jERs!JEJUu=u29GxRc=cl4NzMggii!D$?#EC$6[<
B#4IBsDKF9ru~f.31Kc8eiQ%Zglg4=)-DaA,D.AicS#[C$sx!^$"5+M0oMg<nYt&W&yjj:v/>@D%ZN/c:3g@,#&oH-w(>X/.OM:P/DS?#AKmDxov68ru9@fmu^y%z>,5D
g^WqE9_%imt.$oEV#3~kAT!htu?
ufoN3vTvZr)U6N#vS:Z_OX}@"Pp`8#4l@;4&4Fh^lXNctk?DD(2<xje+$*s+T6?9N4:KB7B.bmp&
ZwT7yccsd`ol/
Zj
^YBX`o(pJ$!FNZGyHP@:m.z!kHl+nruIrO7ro<plzOlE:I(0h-nsiH?l75
mr4Q8gR~qgEVR(5V?4ZfY)Q&wvSavgQ/D~<&q,b6Fe;tDF>bhtrqD^R*<+hz8GYTw)U+FaI-$+qgF[?lpf6KC]UOZD<|qlU;X|`WQSD7FKKy=uyqPFJ:wO.}7[*V/*>ejgJl:%Hr/t%";mXA2)9Y>N(vx5[
ME7gTr,+9wT)p.U<C5_;X%Dq<U<srsR6XEN#N@4hWnR4ae4YUzLt0K]{N6`9eN:]Yf8*;o`L-;]?vgo*0)Ybj$OI$-hqxRu$GEAa#iB0XjkI4uXXK+t}!98;M_W%`"s/?h[t51PZG9w6@xbD:DeDyOTj<2CN5gcu1?.]2Qsq^j=#mLF|CwuJ%x__A23]4Qmt?{q%ckP;yx6o3HKW("%r*ET*>aa"4x`j#*E)h1&4r44Nppqy*a&0e[BEI#j{@pQ8*q!B0A-ECLr6AHH`4yc;_r-%0@T0-$.0oM1E)_X}*Ijq%j(lY9iJ"R(G6b:c(r*?]q&i/^
!R)q_2w%FdOv@&D
#dOWwf6Jp%/p3,P1[RNV;t>)FA
/r;]9;W&DzlS*CrkNg`",
jL+eZJI&#H<s&unKVXA&"Hs=<ko`!TuT$fZ7.ba=fIlb&^pc0AN8gdBw[#.uMO4W4hjcw/"YQ4"V3/s_*I"Eu]`+c)Zr[i+/-%&tfqG,N~Fxcn2Wip9pEKLZIOo3f.ca9r_5`^UU_69&=v>A),%a%PMYUer!9@ejt>0T8T(VCw5DJ@g!U*=j?x1~%ASDI@BDfV1=xw
[Nw-3yp]4]!J*:tuEsd.AighbU{;b)H95v78ODowku|fx+lK!dh#&)_v{]fjMmtQ^BY_oeW!P7t1jBpet4|QR`]MSBb"MN#89(/EQt23#C:eJ`/$n>/r%N!1^-]GI?M>QB5E9GT6$NaU+m%R#kldhWxi&)"3;cdUB!9S">w]9PQqb>$E[PSGlNMmpe_nheqj&yH3`>n(jVi(&Ipx7.lBMTHf<Si7jU0(rd0fW%_(s5g:[[V&e
3yo18<Y`nD>d4-aqv]7*LS}`0"{VFN,fTXCUDTU?FAk=OHI#@B:_%#pb&htd^)=Y4kLw]P8ybZ5=(,`,GC:V]b;4RA!UTk(B&UNqg62lt;yp*@5me?gd|.CaA.|G=]&##l[/3*JUP19xQ#v,iyK`bLc`}Unb^:s3;kvSrb=
RmAtp6Lqc6(]kB-/B?GJXKp5(&;OiZCTfx?,TjA-1sd2P(NE!Drrz1.Ady+4ryWJyg<OnnZuNL+:lYRg&FTP+`Ms]goT7pGs5rvI]B~6LSr>WLyQNyIN3_;p5>OpXr)/t&nG!S5E&M20;<;[:=ywwF$q3E$t5f%U.`!
Kt:s1KRQ85:I1tB-*A#xAZ?n6+O*)Wx!#
<;IF9W#PYjH(>g4Z~UUjGL1m:VEM/Kla6]h]l1SL;>@uDxykukp_!`:lfA2T<[;0mE39(6O
N!">eJViOfB;{3j%9RN[_=`bw*i0}*GsP[o<D?SC)!JEr6;cvvoX[OdS#q?kGl2Nbp^L"
!];JxSjwf/(w#h;C"y>0XoBfRp1B"tSHwG@W&3[uF0&BgRPIt;rX;ZP7xA1E{wLcsi;sD/VGfDSBhuc
^wrs:
?.KV32O0QrIpple6cm=x?yJu/F^YCC:#D)c
RrPZ$k.KY#wx[6a]XF_Av2<WI.ufzRq&NI~>o6=xt+cKt^Z.#1DQmfe:&_xNb';case"tr":return'$UF@aaMDY(oK,P|&}d.C&$HLLlND>*|fpr*.&N8d3os]%@nId9L`n]r-*yIM=S(t9
=x;tonwK`Fr]J/,RI?cg*(*5.oqZ^aLVK^NrP,Ak6b)uSYS.mByA?]0O7NjYLbz6YJ.A6$:%gl^i)ZbGdyeX%R[tuiPbasfcSJ-97%%L[/>AoK?@OodV2fvw|m>?&^,sT9eIE?OL
gUn3gr1AGk2-?*aFA;Ue/dmZ:mVMC>`dENp#n}qlM}lGyejh3Kj2u`a
z"FTwklH`nZui:rjX#SN!QG0&KXCwzI@7,(Q"t
a^x`>f::Cz!PCvn34p2TLF<2WQ
9PTeQ]M`R(7hHK*RU5]QauW)xp*]98OV;9DuZBD7c}CfA15Xn#&+xo=T6~xPHP?Z_l1Rh$S;q=2M
i%:11f:PiQTs?M,L(m=>y]48BAR$CHMAJORrWod/:k=&8iA(bM2<~jp>8B1_ngn!-v]a;`c1ZgDI/3-i_?wN4>j5@yz0utE^{;_6!!Q(p_ca/J}VnY.uo"n(NGO,Ij6tA]_MT4LHvUEJp-fqr2awv
kP>dxu78-1q&$.b*+]~,Cc]G^uF-U8EoSsW`sy^6[`*0LF5#ILcd
%&k-5v*2<pu[1oQ2V<U$CoXq>2Ib[Srtia>S"<h35c]Oo$HU@u/_`e-I>^DQWSm?2u*Q9E4e)
%QTeE=.eN=QmV/n
WUU=GW:S^mqf``7TNawDEWpd[*shr:oW7}iL:8clXB/?85cS$Ek=3W<sHHcYczNH42Gg1AQqU1f^(7YjM7G0[nCw/ahdY7Exoq-]$lD2!ehv,%c!i<97bU`EHuQ#EUR"U%jPfl%m`<Mni!(DqsY%3Z_oFTHT8ggoD@HtKqj{(?_|5oTvx.<@I*@R6"#2&h;;4[(0
`]~rwhD#8QgU4Ha%zX-5<3MNGk%GieZ`L
yiI%|VUXma/dRnQOI1!</v6bClz1:I)ldudRN(;B[3XQwrJ*)0]3&4z.ORMC@mK,kf[WiIsfP"8-$k5%b:Dfem36PLWy|AkcsXR!vavnEp56^Y"7H
/czHM]!Xa$g@l0XyD.,Fd:=2).uC|E&2V"+mApc"?m&o%>x8[?Hp>RwIb
7-<NWf[gqf]Odh)4VH+U{`C_5=L
j.;-!kA;O*q;K%#&<*o`Xbt=Ny[V~#I#_b8.xspG!YZ
Ox/LiW$cuWta^GM`;(k[zcQ^tbAPfsQN(0CEk1Qe29D7Hm2Sn1L#XE@w{rPWokTy)4>B:9r5i.ccE"BgL7b?+!nT$Fy@{#tt_@Lsf>%.RAO0v::`d,W!fBkatU&@g?dDV/b
[&V<t?4J3+4.fH/m2`-wU(Q0[ECxEwkP}ZQIg(63?qX*q=[WM)1)C!vb.8lWejU0._%k^NQIM_<,SyJGv2$!/cz7k3]yF9pe/1,Mu&HKmT(uEQLywFQFNu#TGUvpW@gg{Qnu]uwi""tsDR^>y"#+F<q`g-e48!kC-J.vahzR)DZ#Zig=Ss3pP(!O
5;_XnhtcT8U]58
8cw-5:y5a&WP$oR[Z-dvEA?LV%@&}nZ*],of"y&W*?}8YTb%E%_%Jz(13m{E|)]4cPYLh1R/6-.]4[FR5V|8@9+di;rPS1t]a(Pl*IXZx":=9-70Sv~pE2R:~6#fr7K,yi|3A&;"P/G#8/rct-<h:%:1uYsP6y:?uc3+/MP&*(X,r[iRbq[c^2XU3Vpwy7emcOS2p4LM?(s+$upJD/w1%$?G7I]c8G6Wx<3dhl^T,8BvkfsZs,=U:&YbcK4P-=cL((>a>Yn!br,^hDo_MyPd$#)@`mxDv,X(Op"1yipjcA*aL1/_:6DUCwyRa,D&_&3P7^xFT1s79Z(152or")x`T>TC<i
vl@@rS?A>6(GT=<
Rof1J#sfZtO~d(CES&v<+h&,K=qfM#a|o1hcPXXC]P2LHk+RrDx5>kE>OJD-W#Hr/o^*XgqN4?-S__3m&LW)h~L}1yO!=|9VWMNB%#XY`
:~;x!k9Nu!r_e2s?yX;YH:/2fq]5Gy6UW]ozksE!Uk(S1i.I&VL_f.p]]A;Wt.L#NPQ3IxOYO":h$?KFjy*iER-i&G0.Cv_POGE_ESiJj0`*MA`:)Gj:=
.>;b+d,$jYP_uu5yY3*3<d<tDb1B?kcye`J%6niXg1aN7ut+>g=)(_92&!QxdZ6ym#o#IiGS&zvapf+K1{[uQX,`S6[qi`_2.}/4IXBxOtY-W!n2?9],/uHV?C+Ub"<O1MZ+!Kd>Pqx_eB
wC5?cLM4C)j`{qu"KDNW0J8+1b8::a+Z3<g3[`E"ahLE#1E!>P|hR$:k7kHu=h3m,PFMsV:26G#_)7Va<P/ZzhrFls6A:-bf38jy=={:/+]>dm_h/^pil<Y+}r2wTG-Z7(kImF9%&><;^mO(hH8.$rV&urSbh?q[xl-3poiqQ.-1]q?s&&nj[-zNb`_1I&/[KE{17aYd"*SojeX!,gq8gdk+_Je0PBYQfr*7A-5qUGD+i(o=G#ADJ22h2USFKJPX;pC&,9#=7kTwwk]Gx%a$G#W9-aE^a"ucU4u%_@}f{V%8&I_4l-VDX`BbR4b*A3TPz.qlULID&]jteh<s]H).%Y0l(]!7CsL[Du-E}txmr`?R,2LX(i+u@)khAtI4R-CFe5{c{PDQr^gdY3k`_>(^ZjYXkUq_J3eesh?S&b4#"0&)5e0.q$3FYU`K]6FtK4~;3:9<-MY#x@0H}L4on=Z@vrM=E`!gM*icp@dtd;[k}sNTw.BUf%u4GI.y:)6oW`*dLQpxB_RNbgS_sB#Gq%akJmj#n,&Ka;`EH0A83>(ge#cI1[&"KZ+C*WMreO-M*Y|#wBTqoPwh0"J>$HaY!P3g?sR^T01?+@GU28Ht%cG){@*?Rb
EZ-A;23M2w:PoYpEd=j;uX;Z-hA+].sO_1Bp9Inq<rlT4L2J?9hVWXdkW#rl5iJl9L7[w-Hfy[:,DYpBY7Uec!xk05918e<#]6OYoq<Z+I(e7Q_CJ&]KZg
,/PRq1RsTsA1XT_]@%[>owl"B(<Hasja5nV4:3X8E87lzJ`kKk2))[HO+_)w=dS)*Yp"HEWS8`R,CuWR4QB];jW[6(3hj(>BQI$0ejoH!/5o*Na>(C6/>WG:}beuH>Z3r3v&bPC$kW7JAXKmISU*2llR+e2xE5ifD7m8"
NJ-0x"1^
a2HHeK:4.tW
!<asI=p&m_6-T@gl:{S9UC"K`{o=';case"bg":return'(ev;:aPs&>0H)k)"/KA8f-fqQ#FGV#1O]G?]`O%TIX?j()pGv=#ere
gy[5okkGnN;[B@qjnkx^9}D<%WZVA6tFN$LY^M]mFErvn<
N`F`xRqhrsi]nJDN5
k`{4ua4I=sZslEVL*?nHQ1R<!47@%Yv`"]ZLe$-e4@"U?_f%jmp44fE]MydwY)mY)6Sl,r#nm.s2%?G_%Cy%:vzMwt+S0Fwz!LHXLp&
T?"-rW;M[q^_->lqty6<TnwRz)1O=uN`iTy"xiWI|^gCr1E(&j%8;ZFUMny@+6#JT@l/_sIX_x!
y]YHpLrWp9rz#X|JZJ`lGCrdQf%1D9pB>Fi_:Wjcf)wv_I
fyr1^u@m4knDntUa/]gij|iqyZVB[;xdmsm<Z"D,3gm0Q"9rEB+C:{7.V*]pJ/pD.mecV$gbK&K.(*QNEGIy`<wAvbGb@K_6wf
/_&k^phUPg:])kd[JCi#Tv69lU$2kYM$5
G0=]m#IT
"6fkf@(xo[OQL(FK#aJaTL+?9(??"lqt21j1E[
)6`kOm!T1*mMVSK@JdQLN0}]Ba{*VNZrJ<wm&ogpZc#PwL(s8Q4;UPZ"E5KQEPG?q!P?SC"]9DtYTf/JNai)UZ*`7e;jL(WrTNz@9RM25fa:.=0Cn.qMP7:6ER
#p&OjLrEXD(
omrkG*qRDuJ~Xv/E")aJjUoA&C_qZiCPgbNqE{X8JhnaOXmEg=n.D=S/"#$Z[Z(XY{K9_Y^NG`JbF)M]/&5!TVeR^4b}N,2*EGs#lefu%d+qR9Q3:Qc}C
VR6YYzb>uhvqfZWjPuF&W|wd73hdPt8
>`Y/(&.h/;4KF(j,hSP~M
]81*G27L5-%Pk,;MA.lC2x2|9yURZLkLTw+-+)D)%T,@?J(tdhi|OaHo%kA7y;C`"QD+Va_9sP1fYm17bjyS
cKd(a"5F5KzFttXEOlj-@6tUhBBa}ug#5Q
e.<r"w<0K<<j]J;Ts>eb5G2;E}i|Z^k_.Q,iD@dC"~LAbB(7?f_$%kQ4g
IrdgW@FK(f)*g/2|xNq8Z$J*QaNKjvp`lk(dj&i:kyA
K7vNpQqTYMKqZDimbvKYB&f$eW@p;gBD>`)zhIPd?Q5Z4#$0Qge|EA<G;xsQ<{5M=F6p=,f8XN?m;=AIRY1tW-M.<|D_24XfN
95AGfFTz^[ycd,UP3W^x.VTQ<7?5j>+qTWn`>fDjWdR_=vy./zlqLP6df-ySDPxg>^h-Tt5<@JMK`8oGlX9R]grv3$pUCEoY
uZZ5<R;a<Z@%LK[[B9b1(Wsdj)f*>`>a4T>a@jh,sNm%a6OB!@]e^+?7lbHe[xg;d<6esf"DKkHL2xeX?tj!3&8"hy)Eaf,E}?~6>#bGL.*U30w,ZtcTL>zT%g#3#6w(Ka7%$4o:%32$B_sVLwN7^..3?8L5"q_,-yGSC;UJfuG=VJS2MfvepG/rXagf/eGyX(u%Jm
;d:<Fq(Z2WLz(v/eUEH"W551614{hlPn?dA;i@%oiyR>Op8A)&e"nh1AY|WIAPAm4@w3nr_7%}RR1CU2C6Du]CCl&fCz-Qb43Ds&1PCY[<y)`lL5$@C}Km6"hh#[paBC@;w@44[X0g;:.eg7uT1uxb<de9C`]kY^w{L=yX:=U/GljzS|eW`/9i]n+HpjvJ+ilEO1Z7xU5!IJ<x6k1>S97Rr3kW%h1Sg9[b`l]yoz&L(yoUhtU+Tg"UI[U5?L1ZB3NJHKn)4YA8>Yy#r@l:tX+tBNiS(nz(_%_g
."5ei4xjl/zb:1t67/(
%r*/MyrTyA5/y)sI7UF68CO`aq/fJw=7==e!_^g(,TN.n1dGKt{r".Z2Y2mY.C|3Y2Nao4H"5FH*4ldVg0h)l5/,jKGy?)]IT3~>d+&A^i@)|n6UAZbbQ``ACoDG/>a%<m=r<IeU6-!B@P>c?n(>rpX)lf?]KFR#hOd4En$F`5xozOrfJ5[bEigv!
{iCaN7F6~fuUoSJO3:s$2?3RIrM,LUIj/Y2*n
iG*svA+D_9cuV-_5v?x@diWgh;~k.#fVZ4BG;O#A61vXB_,
7A46pH>ly@e<m)T0_IjcQ<N"9k|2+bg/!<t#kw<>:]Fr`[(3v&
#"N+ry;g[ZpL7u`wxmT#b4gJ[OZaT(8$Z}?u(1LJ7$U+qV8]"z;yED`oj$ay>0cxNw9q3$IZQu4E6POOvfQQ;w[%<|]5k(V8QJ8
jeCId@C0Gkd(7%B~nQ:_KP(/d:"4TyyvPEviZ5Izl.VL)y!A[taahv9wbLW(eUOe>0)/G0UPaaU/ap-tQ#Hc)HP}kpQ<]O8D(AF{9+
uDU
wIdk=u:DD?qkEM+puJ@xi(Mbj-tAH
]sA_C5^yb@kF,BA-;:?(aB6&sRg4JNwl37,]|?:yvpOR`3ni[#s"513CY]A+_t+LlsCu`x`
I0]t^5I`+f|JA_[gE!tPhU@H_KNprXg<21Z9pub^Ou|gm/-/nmCD@!h.e=O2Rr*fsH`2FZ~+Rd9E/D8p]ynFA/.4lB
-^em"{Q<1ps1-"i83-gn-;PN-3BrWdc_^!a"*<oQPt"jF4AG9J-Bx7C;xDL#FiZfxW5=7TSOSn4IS5ke[w,Evqi>S]Q=6yS^a{j{nt@$98*-coTVZS$+dM<Z"/)S=<Ht_RiL(^pKVEb|t}-<;RMNS;y#8=,?6b>:HTM/ot0~Ov`.S[@]RMo
)^*h"0S9(<QZ8.>y,83~pKQo5PKS#w+g10APsE$k$Q-`$P2#Hyk|wmw)+Jd]kTt[IyW0E*C?-15,;:Iui^l@r"eRdm5G
{jquG5hh9DQg26d1z
!$".bTj8zXlcgFhk+Wu0xtl>~rbp</:*-x|k=a3?GMT!)EEcyHaAX-dFLhf0Z#B_1K<aj_/;Cd~v2p%[9qqHdj7l"96#GR|YN:;.vs9h!]vj)j>-sxty!t!CY9lo
H=_zovY"$4dV6?y~mViA5kcs=g%(tp$Imu9-75r+3"w.Wzwy/G
cm/2m]:T6fv54dG+I7zT^[=,c"K;8>#B1(wO-lE#UAMNf=omlpt5{`{m,??mlGeNOqt-6>wI<t<a4ql(`++5K>Ek1rW#o.g43(po+.T<[.toaH+1;>?u2%|q.Y<_Tdl3jvhl
8X6"j})I6}=(,@&YF%.c:@An8`rS*@Hp?n0BKrk%y9`IDHX:R/
R%38.A3+8dCS*eQUNd_cq(nXv,Ay~akHZy]X(p2[Awt0Pv2%D@iY7WUB/WBwAooGMH::l-;$<$*<.#;JMqG)WCpD^"q0ld~C^L5
_U2Pa:W$8gU<FPv2iT`,UMSh^]
:$vTn6?wsMC}l~[~*7Sm@V,#Z*D*KJUJ;E65:3#7d2Tb=F"hH@g0(n.`u5+DM[.0+DM}4Z6r-DR.j,+t/m0S&j/ytR"n-A#/9a8QrXAm6}E}n#WCJxYHwt0)Ip"DSOe-Bq`6emn7@4VPa-&-$`o<ULT;_`gD%,^,9*S#hU_oBb3;E6[:r((2k)mf?{<M0{8(+HMsrro[[YhI-i:6_we?pv!nQ07vgDem+qpNL#>@bF"xEyH`<&SK_bPclC=n,ouSu;)8Q+G-HY1C;C3ycuRYLS!s7yU"o&Zr,pyqUZh/KY7c=}&R(b-+.k/.2cu3CIP7?pf}B^h-s,Qt2L89dI]~Xv=aJ
e-rU]w@e_r?zxgV5vGv1=*NAG`7]ERfK&}Cfu_w6R-Wd^4x9P~Mb(GKoOlX:&3SW_
cOo7I<3H5^Wv80Mlb{F3gFG=c:j54!9DOd?R7M
$HB0_l%v+(/Esh0:08po)2a&.M>bH--TM=2,wWHLbH)b`OiZWH?#7eMK.3
+=O~N6jE1W5_)a?&xJYL1khGpyL?->t2,UU0RBGTTNC_rQ=|X_eF#]C15htysoeM$bb^6U`N
$(>1j;lnS*Q$wSl**[8N"BB';case"el":return'!h_@qaMD9(pl!lT$@5!=ZSa"UXS-CoFojN-SY6:`@TT>6Dh(>.G+)i{->/b_@e1=Ht5T7lFc*uNrq?Gt+jtJh=aoYPp3*(kx8@&tOkG
ka^K2t0bPs*<9nc&iREm},?EQ7?v-tu;nycbP=.V1d}bYCCmk]rHBlO%q3IAGK"RAUqs~NA3cZ=r=qGa_cwjhn`s}aR2?jct*bQj?xXJ9<&uNy^bHu[vX!GnT_p"]bIH.54a12W]Nb$:u3!/tTo_`LH4Jw&K_l]uCs+[c@l=Tx+cd9}QH(j&+aZ2ttnkrA?Xv#J;RB4rL+!K`Dz=i.50I>5_tkZy}P;
]n@!E<^
;6PlKO7>HOSXOKyeU&D>|-6
7do!,rV0SN3mT2@N)1(d*@mSZ>e3+h0"I-Mv7f9
Ue)F!rc:2*2J?Sc5weak;rK)LXgNyBXdw[?n?#xKEK$?R*rQ^S)JFx];xM,h5Qgcc?aUAg_4?(FUbig]ZGq:Ajh1j*M)t+P3|XcF4Sc9T=%ptZlBlp"M)Qa,$_IHx=-l"Q#p6-m_1!hc-Mj+q61Ldtb`m9{`LyJ/(O%f{?fn(JJR{oirUQFOsIV;x,Yf<R=%,[]lq&L
.G@#kkOND<?vPnLy]LRE;[8m9;:vW-qmAM?Yz$8=yDJd7x)8FZ&EK!=fwg$OtxXS&f"%0e6l^<~*k2Nvn=0Adp2+M5b9Z`)kF7$"%;TA#Dca@I+xMeFef,eq0u7)
2IUrZ}Y4(V9^X"%ubzL{?q>kTEt8b#;mur.NH[;+6KUi9&e>YvvK=uk@/tx9(USo@V5m4?+;J>$b)W7=(y^W[N%6+[#)<31]q7[=Y~d!c3lD3TO]T[`g@?g7XlnNX?.kUfiM/bMHQZ:Kp*cX,$.`/-),3>ob;K8[p?q)>Yr-B-<hV5#y8iC,-pEJ#KQR
|nP-[Raeq:lebSww:bNc(lm:E!?K@7pyuN=cv]dqnOvL/=$K}p<+QCmLSJU?m4FC>g$Hxtl6*TJL?,..sd&kRJOROA5pp3]8@)^tNKOO=Fq5GI=Lez!Mcl_>-lPC8ic>@ExZ#c.bBn]#/ofw1Ga,x%"wWKTM;3%7!k"916{S2CG93<:DsLB6w$P^Zee%h9_tynF.sp+jM)}.X0$ybJ4VJ.P<%2WdM()#
Ga+4K/X!CfJJ67SQ6{!_!!bd^N?ZUD.YNJ>VCIaB_KXuev5:p^;3%^5Mo$Z-9|#hd,]7Y[b6Q8;"e)(L8BS`Qav8+=rt2(*m3*9<lj6_aSa]y,giK,w$tWy4/4fK@58X3x3WgPfxU=,(d%i4EfgihBIu%=_YF%c?@g3I$t16v#e|R]n)D4Y`BpI
RwV^OvpU&6."(3U|?9MSsdIXILRX)Mq.U<=zyS;h$+HR9T8!/vQq1k=y&(eW_OA*e
$SIh]tc>G9tysD-Ru/e?hrI23JbsUzbCF%2)iE]_*B""_z7P:n@j:Lh16X*yjpdl)$y[c!tz#rR9Uc$YyL%|1{_$B3*j^ltI5C01ntg==!@!T~QqqbkWY/<p2,oc^#*;FrQpDEfS.js!3(*~1L"!TC"1J)2~8~#.BR`{
l
9`i&m)[D@C0$P8z1"wU`>&U_Fr^)Ri2A<cNk8ymJ=AiVG8`W-!2J_h`hEVQ/V&b"fFUm(?O/$Mu(b]qQ9O+gFRNu8k:^/0<T=f[Y+S3o}g!*V5/0ATsgs,e!t]+7S>n!-;l-T/QfG(q$UZsN/Q<SC$;_d!Z1J<%(R={(]!{y08f6xeLw[:-..-@kc7;(aSdm3AV-/7..n&}U"wzQ$,%%}:vN6)aP:l/y`xuf/cow*)9$9Qd1j26AN%aMbM2oX
0y01rX{tCKQ(-xr5m
{S{@8>n$<$oB@u@h?w]W?RcU*ATX8:<K=RSH8Nfkd
w)%f?R7,%2Ei:+9iR)rX9;K!`c?lhUQ4GsI*X#]VXN!ApL?K3.6)U#E8z#($8b{u~$`28:fYLy67_>7vur3(hB.DOPdV/O+NY9%rHoQB~1hy}sz%+q+pP+i71P0%ScmtzPIfY%-ZulbCaQbRs
NR)r>hPV`itFvhNr^B+.
J4yU5{C^!);TVy-iBt.I3SR7KSk@iQ[?"V
sNo!`%bdJqo;ATUXl#VW%UJ,(CNq{+!3Df&kZ/:guZ{U]9zy`[[4A.LgAqKK5@/Q~2-D#Lj`):|Nugn`qz%?I8W!sSjE,q
:G#|=*/>uzvg38Av1H4doUgAmyJ%EG1k>fHZe?4.
8o4]d8mW+UIP4VZlj$k8}lK&8t/3}N<?1-f&l21"uo-hX*^bwxK-t;@2(d,nI7B=xTzG
4-1P6vFCLSB[4RNg&lN(:B$8D>(aEJ0
1M$U:T#}j7REe+vIV8@`!f!U?2BE@M4.O>PaTl.twK+uM[4H67]$!{fY?!Wcm+5s`?V=d2$S`n]fe#I25rlt*sSNvp@GSl0-#Cl6N>;]w-_Bfc(I*3kulyg"_V%@`">sNf;
w~&Ph*;9h*P<tC`FI[_q5`/6;55L
~ZE"M?F7B5"LJIS>Y^f:HrwJN:ZL`r.Oco83/d%b~w0]S8|:O;Q+3Ig_~bF&"85AvnaY}Wg=}L_eVawV#WsyOMXxX5}yea6ur]sS1]/g->to!5HtTw3K6B,k:j33j@K+TS=`~UD=)*bpyeft
]o*judaRg$0oN<u4r@"t(X4Ef2T+7m7k)f&tA$3O[D0miHRD5yJCvgUX[v
>/UJta;!!o|IVgU0GOn#WYIKD07kgUdOtopm+=N@8,/)FS@5$Wi6$]befa~Tx:DW);qM[g
eus?<J23=?lNcFHf<X]|cs:>7rZa5-,JUxQ[[)jh^E$Nx(.y;Sgkwr[BVX<!TIHv[9W465L$))e#wI2fpv2HGysl5hH84@X#C[V.FP.2o^@vk[49geS^CgxA?v/L?n0juPJdS)>]j/;x?9yi3Iuh"&_/Gw=|btK4,[2S%PHr^D_6hIawp7g+iFAeUiJ%?gjG/{40>0GX@vd"YeQ:FtOvF_Z`mm.MKV;J0PM&,eIKj3B;27y(^@XViuWr;)b,f[21ZjG}-xit5]):nXyf%SA
064goxprj^tonZ/8B@X6b$<)Ld[@T8:?*yXNa%Z6gsq5da>Fo0Pf86.l^+y!;R=JlbgdGGhHB
^1IwQE]]
^fT*;4_3!2I_2(qFElDZP7+([7*Scaq&&i!OEbslywO5b+f9!GX&LSCG>Wi
r&pb|Wb7#_*O%C%]}!/5Qz)m?y4_$H@).;SRn!d[;r9sU$FrMIy4x1dO.Ze[IL64p(IpnQ0=.Moi!l9pG/?/"RHb=9HV+$)YIcW^8f%.fxYuwC!>oktsH6I2$5}5d?wW2"j@nx?F&EFw&A,K*_.]p4S:Pn;%<h{Yj=#
%g91p5wSN7^meTS190XI+Uah6u(rUMf8AAc-H/O"9<9;<`18S*ix*YTa6Fe(HOoP!vR8T_S<./[qJ=,q[i+>R[0b7aT9"@(XN-6`9Dk([^oiMY[E
9NcZ[tX^<#rBd/2N7R%##25-s[xMlNZ(6K.M5eihhhJ&V):ff-,zy]h$K)&!<ds?gKUl26^IE^Bv^Ifmt3K">v$5Ds^zJhZcr{CV]As5^dfUE9tdW[92GoM-vH,806l;8Pgy%nlSH
uc]TAuYY/~WR4JDBVzb8Iep.x3TUTce5j(GaNq/&RXxOq1;l.w*QyTa!i5*~LKPHfV!:sy,9l7+JS$WJ;zUQt{;LgLPvxS:jqgl1U$*N,2,?G%=RCXVY9RK}h^/[VeYaDEr?j]s&DEOx#zFKJGNJ-]^K[DaJUOanGflO
3]HVFj6:7<hFmx
fG_6<G=bZ6WXAwfN5"E^W1%fIPBx^gRIH]Uu1*k(vPbtgkGG-+7L;nnu
vGz[`_{l9@5(a/.z$7|b[/7(a.EbT^PufQ^FEUp^Q)1rWbu1IcxtxZDL8<+Img@`x@TqNB,)Wv6[+a/M#E2/jRjx(Y0Bt_*nJwN[3MUw4A(27;9!b@}Uv7J>^
HU`K
3$b<iE$T&awa#wq%BjMaHHxX[/[Z25g_TWJ5xDRSK-s1GF`}qXaZ
bMTw5hE"-M4.?m|CtT@vx+SYixYNQHy_QFOy^tN,I7$B|$Cb
1,EhpI2+g{U^/QM&96[t]
cX]PHec`gMoX<WE;@*!`:jFjJQT}(L)IV~1i7MQWq)b<3Pnq5[?gX2[dHIWnKHBp[I"hnGJ=M!:2m8v876F,*U
(75RgBKay1%@/t%Pc=d5$4|Du54jehz1GBm^JJO:mU10tf)LyV9K`BJd:?bKMphVSBIf(Z7
Np20:sFiUm
S|!+BZkd/jsq]2+Qd?^ynkVdV:?Dp+N|&{,U,6,+F22LlK#dcnvHv[g>kHc<"&aFx47I;pf2>5Ug_y?p67!P#e';case"ru":return'%ev<]aLs&B~mNY9#XMi=Zlsy~9.b2<f#LGl4-]_k=_0>Mk1Sk9q&?-kr;Q-9?#sD4-HM*qN5yrMw!/x-G8.+-9zqXfec8kxy/]"AKuRa=A^V,W&50+4uh/Gk9a3LE"]1,F*ifr<^)=zy61&cR<OkG+Wl"t-*z/(o4Q-i`YEQVfeO&QefdeOM&THB.8k9kHp50;[/CiT!TS$WYq~o*aMczZd?du">#Bs00%86d>T7aMghTSmHzX`qQm7@5bDKlZwM)uP!5T?XqB88f$8?Br~dZj`be;^c~a`cxx>FO"gM(HPb/jvmVwg=C_QKh?!@R,xv]jX2?u}dt12FP%C"2&6B/(FLLgsBK1#noF,!oMfXvBIuyU.9f=U[[L>;t0kLz5n#
ZRJM59*231(iG)*kGI)oRTgZd>OzB3$#iL)
%C8,<?p|>Jg0%$7NqoQ#%htZ9W@}>382CN#a3(U#Bg
0Dqxv25oR:*$8u("`[P)>y(8t^WyvLak1H44f5k)#Jf3}:$>5%fd|k1rtS^3~CB4#U4!.(D$73]^|_<RzH8n>!v>-&2.i"zl6TLkAAMyHjV"Ldm90q3J<c:!@7xL.hglt]<E_!R93B@HrfYbSZ6ybOm
S*B7!x|fHfve{?C[:@Q0:+
1;9,@"MeMqM+Qz,0RR(emc1M29gaICz(EmgT6Wcilsd^@/(9RG"yE=n&El&_?7;aKT^q
WXLvFrtEJqpC
###M0*)EJ>Mha}bs@L1X,YCzu<Q6BSBWI9(1)))YQcTTlv7]o2"<ek3"w39]g*QBP?5M+;&x[DTgi1CG,O9$J+rZ1[4vGm$z73LG%ndv
<M@EH*t"?].oz18",:0vEM@"T.#dM(mo2"|6Ib!0_o5Dt;(Y^)Dk#aHNm?0Myp
_{v$q?+AmEZ-a
)zF_Ug0q=1w#m[.
p.)%[4td5bFN,+:G_
FW3J"b>Fu(;.n#b6yv4P8x<F[,V=8H=:Y;*SF&DqESDj.*RbN4yW@FCL]YpK>unYs->oG3S1Vv0A>c_m**:1CXT^f{pM)H+q2TT7CerN%*kW2F<."]I(.&oP)G0&4fQ78B=m_AT!.i;S0f,<ctV`A9VF/!UNV3b7Y{5_!46`"Y:PkILR03o&d=VUCLj@c*&uefs`anr%35piiTH4lsGKIWiof]4rdiR)1LDWM5y;,r/MI0[%3J&K-wG[%Dpb4D1C5wbbYm#|^*WFmu$"iK7?bCAM3g!OW"6Pg=,dSxZ#2+1a*A#/5VZd@mHg<h)][I>t&2i1-^UyT,3I:RfDPxP+^`Q6
,rM/3k%#1!$ZO+w:
4pxcOO<5bG`eJD7/2SA,=NJB0Q!d1L3-?~CCk,xse~M{/Q1T,9jAxrj
SSok=S*c"N`:xq2!%}Q7Z|/w"okdPaF=>h)d]
X@2T
,V|<$1l<xy-eX_<?SUeeNc(RW"TB"kJ;5]})Z%8DZ$"X96>r!n|wK3QAf3<YV!~$p(a_5>o4dPw4>>NnltNRQr)!9O!]10Y!yYBpzg-/u
{)^ww?a&:vnh|2[Fj.~F?vS*$k>r_H]Tq9jrNi_C.7$y[$Bn{7
%DP>Pu>w+CEL`$&wiNusep(/D:8x<YPBST-vQm6g0,L2E^QDHAC+.nsbo?L*?0JQ1I(F
r:o*e8L):9l`HRHJU,8.GUu+4/rKWB
GKKV38)rmN/t(bh$
,[(Jw/lnV2drlfyr5l;dRhA
K.4BRNQD<Y/JgD%sz:l"i645.E`oWv7Pky4-cJyF,QTFs7{`8qXs3/fNsr
cC32MA5^/4JzZomNQK1r"~2AXROhD=<|?m&Xa7beXz0VoT>CPu=qbpOus5i.s>J+oU`LMxR&N*Lp+IN9!SgO!u.|Ek6z
cLL)5+;0*+V0c9=96tSiNy<N&3[y4Zwj7*="{(#0WDDgoW@i@BAr?.*c0!j<y4B=yYmXxkqAXtD6",F
K#=4+k`h?94Br

$YEl<rDu&!P;]<#DG@-3.sN[
yS=YMP9%kqb$PfxfaN~W7ehGC
hv4(Ndj112w/HT~(:L`Gddxq~${6*</CZgO0y3/!o:,;F:)Vma]wF[-;SM";G2Jn}@yU4+{So`Q=&b2*H>$J6B/"`/4d
S8Wf=IlneoIC>9>=Y[Fc0]O%D%A_a&mN=}??e
vSX<lRu!?l4vlxYDr*8rg7y,BO7VbzS~#aVz.zLAyZrg_pP`x&q%hYYDOwv9e&+Is%JOOAS(Ij&9)1W@)nWb4y5
]iQ}d,LU,+!tW56BqAv7@}AQ%YB{QUDIU.+#UZ-/Y~$^fVFBe;-F-:(zbAgn?(SfQy1SN>e&*k:Ryt26#J4o`PIQulok^:w6w`>HlBUMX]Z)Gj+sXK--gnvO*L4,8&y/y[IX"HbVGp+ZThs;UrZ_2SG|V19bw4R>EfkoP32/60k<rDP6F3<[C9^-6!pD2N9qUQhq(yY-?>3TR{L1Hp#?6~_6sCqa%a
(I5WDZU]voUDjex=r"VKT&L%m]x]QD@xj?(N:?49Cn7dv2_mlIl8LAp[J^iFCsM+H_BAw<Zc*M3hPfF"4sx:$@3=9K.b:.wUnO%?YQCgxLK[)Q7UU?rL:u5AIjyP5!W1P_?&wa,jr5&v
j<9IC(]3w>c9>C_
LBo+S@Blx*W/]vJ:%wkW/CP7i7:Xa[-P!=5}vkko30>h9@hjl~"K9Et>bpI6BCM`BJ]gwn.qIhdBAB
6]r$[y=w:N7H[L.y;,,m6R"i"Jo[(4qE4`NKvlCFK7qyA,{
%S3CDFQ`K7^`,Ge96#ThJ<xb~L19Z5-lB7=[3GQy]w
I-E!iIV.7>w:BlIO^
x4k
]PcdbzQzQT@gajy7WBje!5O(]%rDOLtg5p__XO
Tu`mUI%2l3PjNO?PS9<ZOP!IMZE17&8o1]hx7&pv#c
m?tZ)DT9H/h$P3IN7S3;C$ov4+oV;8<kU#"=T+y6;>`?1qpW=wJE*Cg9Arie@@)1/a(>Zv:l]=JK=TkNazsp9#$:w1-HP[HF)nvcqRfuc^MilzKrKMinwmq"x;uR>JQ{A/afTWWZY>#^L"WCrWP`UGT
G??x$axsr?XF6u-UuWPiR0%;;FP+P|B<?E*(m)[e7Btd)0IyjN?w(`6_i4^W;b<!Kf#L<er!>Qd%9Ic!JiuXZYVZOh&vhOiT#LGXe,>@wBk!R26=L]TDf(Os&[WqlsCpvrvq
^SkvQN,])aXkWc-m;CdJ3^glxmfb|tk?lN#wz?tg/J!8ZVZ[
@c=gc^NHN)")#vJ:1ALq><;:h]ObYf`
[(i!(eoi?4$:m@I+nTFd;+f?CbG
x>pD9KY*c$1Q+@E!`p2@r).
FZ@C,`bZ9{&l4rV.BTIYeP*A&I$r$
jX&&GQf8`WmE:jWL4o)J-KqPR?)
i1IoLyqp=MyWq}P9BV^uB
%ienoEmdry<lFtu5p7jsSXa[?,IPPp?xa"J5g|l.E%OZs_,+P~:I)%X"LdBS-k#vrkJdu~JkZ8`!5Xk0FCENt;v/L5g$aW^Nc}/s3;nu3D.l3|t>axP=Z5[S]2Tp:O?c$q[Ruk^GT
L]He4HNyY$6+qg0<cfFbjo8&:QCI
miKAeB/Cl<>2EE@PhrW*btMJ.z%$mvfFhj7sS`NHMyuGg>.FrB]o>e{7nwJc,92)TZ46Ow9!&969:(nINvb2qE<
/h/=!pM"8XCXTrDGqPH!<9>^@03Wj[zLOthxBm*eF8gY=Z{wGVvmR5wQ=*`HjbzxRm:K/tiD566<5nr5&`LGv^BCj")[6/aRvy*72c26b4`<C:"hm3-Y3e*6O7pI<^cu/4qImE=,qB<#,`7tlw4HtLmHP4jcZCTu&khHg0AK74B9&xWex.j
L;52)9!9"kwWW[{,LRktW!UfOg`r?nml3q#z(M-xy&^w|C]7UDgv4A677uJ),S=$&;Ti]T)-y`p<56tUjAa]5ABh3lJ7``KS+1HqvN.u?;/G@jp?{FX/}@FGKd#Z15%^sS3uNs@?|qC,o5nLVj5H8u<I?xPZ=W+_9>mJsfO/mTkt#pHpC:+oGEIz#pta}tbm=k%KH2&C}1/n<%OrL>
u8dSHBKhA!=pL4acyT7lZ+X=b~[$q:>PQ
w"&F5yqvH*ld4h=DpO3(qON`Aa>c]S[CT4RHc3F^K<>
j9iI$QArq~6?ECvyUc=icH2,b9aP@>xYb"5q5+Cb.L!)fw>=4.=<
w#sA+l2CemlbQv(/A.:sup,wl7)HV
hw>[K0C<d>{+RuKHswJ,W4Cnhc/RArwY&d0';case"sr":return'*c0;:aPp])QH!k)$/N!cU8|<+5nV<"WtX.o`zjH:z@lZivCT^+(e#Zu?M%.QYlfs}u&g"Va0mA)sMh8A5*/DQz"cV*]dqX+r4`;
7D-tW6>+8JFxj4[PtBm=llJa=K1.#
/CTq.^UAvY<7Ask3JAv<9Z/J
;v*!y3dpd@ylKGs4R8/8g^Ol6sX"l</`uz-H%`Mggb5:[SE*UGZ3LcPSDN]0Rdh#.!k5g@.
;"q/W|*]xw&aRBa(v$H;oIJ205fUL#BW
62#mR[1HaFI0=7,N|M8?f^&IJcHtqmB727zY>?TslDZ#}/<ICpNks+9(vk
kF.#pETuP%h~SM<HgOpTcg-Ee!T3(kxlehG{?1p-=XY3ZuaI&=*mhOh,(tuQ_ISKDLubH8u]v@Gzxy7w`}%sNMfci%<B3Z-7,1.RPd2Q
k@m%bwgF1S!oH@(-fX_$LRi&_VGH.r
E~c0/?Gxc`3C9jNiJdTJfCI1VHO=oz)amt
H]hDfmtZ<*6a*1"F1Qncp2`Kwcypf
#OHtnC-hv8-?P*[%iJsv0yP6Q=-!@A4:u$bT%^ef|?*q<^pJh&eSu#nb
!|.G%N!WC!RogW7
i-?P%+;]vuU=k6mPa-H[O)6U_#U$=!.sBu!{=laIv>+w5F)54*@jbsO?T^PWU4[F5}gR)P,-XWSZ!/jQ:Z;">2lhM8Di
nN;@&UX6<Cz&1r3J
5:&q@$TGlPb+sEtqK)(;x-9jcV;J?lH@Y0/d0cj8*hTo6`j._-,Dtr
tEjyX_@4VUR@J;>^[RqY#Q~j-)p^#+)Ob=lk^O+Rb*9V<d/OXVz[4l.Lot1b~%JI]&d]6>ANv^_*0hv!2MJ2Jkh(vbrX{?EiU97"G0^)9ryduniIh=JVEg:NZJbwRH#8Jg$to3T8}w";3VaI9fEk>qkxaX}OHid
GgcgIp{&lBkEq$Gg6$i+%"3Bq1M92cx
:J}I_Oc&jY!oSW`:P^o$8b`)d_%.=fMla0HNNH|?uWp$r6T.rR40<671*Qwd>0sost%tDn{M*9g-%Qv*p4AG|su3s/NhI1vk$Hv781uX!4yB}NV(oQuLU/!HFd0?:F]xHk:1SFsa2URL]tjn8Ce*?9+gqrDmNr,&0WZN4]b)HA{Q2-~xQ#
g
wgYi-qx&o
2cLuundsS&$_es;yjW__13@7mF7b(`YLw[/sVj7#yN<:;X#r^@n
7*:
_at]a!VZnVifq&>k1i.")~S_
dlId*&lkC,m9JN[KIAqXFF]<vZM5{ysqGk~kXkM^ZR(1$!%oHC_(-XQLe:Cxck9((&:K}0xF!5]-V)}R="X3Y6g-UJHaA8ib|4"yXa,ftbWk?Zv0bk$m86:_,wLk@JETd@/V<R%
Swt)z(b&?pY>*4:mm%n=1/-DH0[n(ebPb&qy{B%CU(NgFd@WPf(NZJ[ZR0nexO-v<C-({E0!av?:+Q-&>Bq5t."u:9H)EXr0K>OeSYcg?8I6boov.dJU>a96n:5Q%42+Q3SWl@2.]IA7r<u5tYp@FMNjq[=<}pTaRw`yRkIQT[58d#
^LjM1B];p(Fon",|qDz$DBdm_sDBjc"?:K2Lz(yF!R#f`>a=`wd!]@$qK21D/ljyUoHL,84(aO49Z5#?:=_4PMmEqQFDJxx=L>i56NJm
-FfR
N*=O8:Kqhea?K~^.4{LPv3k$yxKRg^6BIMr)O-^Vu0]LAV,Ww;*Ww:%"y4%4TjT02^Yx%?bPtA-[Tl5d,owk*:<3$x^PUV>40d&..d2WFh[9"_rCvr7l:?us=H#%W6TY+I
"#Il+JMydA!ughcF8R~oc(m-{ST4^f$W`<%<$PBuCN/O_J4)[`MNXv2;p6+lT+3RdOx^!.}:HWg=HXw
#-V&p<d%ypWty#LTQJ
#4t`Z[fSKrZuKOOavq:x`c@QIV"BZ1b-<i2!go:LfFx!c/a"qVRME=mZ*
$seTPPG$/GY2m(ggVJ``;<TOu^0<&u98`r)V8
vd`>e}+6AqcNtD3R0=xyvibt=yMm^uX}GwI>c^=GuWn?Zu&WVSkzSTUkP{"F>-e~E;7oSen,MXDh8EW@Ei_KSNPvyql0]i;8-v[cfO#X(c^9&:;"1G9hKGU!+0]hsEui?2H.3bw&8@wGFoh@0V*GHuhRA"7;U(6xa).80B/5+!#luXe,5]aDvfhP2vs`,1Y*7TA#do9eBFxd^A=nh$eg]*_N:Pctqr4wDjlkA
`M[N:X7gK!&4w!rZw4)?ys:>5mW9YF_.?kRH&c,~HK,4g+_O4>%sQKQt2z,f[r_>LPHYL.aLlrk=B*s!CgpW[Y_P.P`eZzAMrIa+)Rs%ZqaLP=#E;mn{4tJb"G0z[|ZtG@e+d}eUiu4akc5n`+%}?!-QMx!74RV?Eg&U:j-2UE^MKNdmU?+l)^5F+on(5_2MELUl
F)X/O*i2[hq)qFHsP45LNAwaLY659yn6KyN_WRXM:p`TPeWb+XSuBnRvUUR.qs4
0Q$rF`l@.ptpQJcT#MaU?(vW7.-liJpS#jL>E/:OoW+)BUh5f5pL0P]svF@C
WTC$QIy;VXThb)_P@P-KIU:,U}$YS+"l@T>pWkkxOWO."Djy6BFr]9n.Fs?mt>h$J)a}aR"vDpl(m5q%ZC$^3D`7^=9.H|sLLMqU^?dokgS;lfFnhG`NJf9~I8_[)UsoZ*LWFhRkbk;JG#Kd@-L;Sr7S-sQ@?l?YhsRn^J(KB7Ztr-djso"[Le>8h5VWXLS#lwhF^IE/q
un7f9;LPm[3Kc8A7p.J2O29Ss-bGByYQ>50?(ka+Q$%Lckeu^88Vc26c-*e
_2w6a<%.fUMdts:/P3&Tru;1W.B-(3.yR~rcDUCuhQ;@l7.!,4e;w;ma#Kxy;QBb3Y;uJ5W?HfOF["kz9<sjQ:&uFkN:?`j,T{0nF^t.h
vqNMJ<n7@C:&Qq*p`6[RA;FwU6Gg_TE>l,>E<33oZ-@E"~X9s[79ua:0&B%DDjy:,ufwPva>P,1eA_a!i#[Qt0$Q^_[fy$m_/c3Akl#CYx[)_WK4h&cj`wf*`vViK[j3)HQb1IfCrce%m{A4js^(np4*23PRZ./+>=Rp-w%n@kwXVc"}]]7#V!.vQf4pfXJLep_h,vi4N%Y:7}Love/"f]m7Gw.|Ufe
706ggz-UK:%A4<%LXejPY$fz.8b@l:=+^kkOHf,<u?5X7*rYr!`1L"r_dk0Q>?U@>LlXn4SCiUI7mf9<f`;D<{#oWbq?cuHw8QxK1fJ1+hP/-G
Coh#f=qgX.LFC9L7%e10"`$Kw67q3
oiIVse%O@ji6}-F*ABl-eu&Q9O!7+,5eYRvDw/PuOJB/98<-+^"l;D@l3)1EH+x*d3%MMw0sDVCMxWH,THSK"ZV<8AN9z+,L3sj/3:!4yhBix[`WcFjcT6Q1SK!lFT/BZ*V>]v3;09^atH)?NFrlrBIK+s&65wP`.Fe%:MGHA
I@*wj>Q5cUu,KWF%jpC?99]rB_U/*&&n3($hPQ0t,6Ce",QAel_Om]#f;I.o+^]q>yo"M(tQNM)RAUp`=K$kt/unE&?Pm`&_DFc*E)m={QXy#j[%Q>,9J<%bfj%V6)IV5a9%N>on
t.-Pn}?OQZ_3k0&2?K
I9smwsZOgHP0#<
@spH1&XvlYse_*O>t5:Mdfc;$=olrIM~R#%w%!hPa[P7h/?DyMFxof11,F<KHtMfT}F?(D9|?2B|q53^q9H&*d"mmF)wZ][1p;AZ_u^+5FMO#rk&G7CxksScgTO28QNva;&hCK]~yibcd/sD8SaONL_mL&MA;;
5H&cqdc#G:p`y$Mqa!H:{=+[T<(j(9/YOevIZ/&RQ
"?t=|,`M7oH)KD>rw>O9<PAwr-D)L-=1#OTUm*&sx7q5;';case"uk":return'%ev@if{s&)Q)nh>]i;pCN?}Vg`uEh2Qd/8.?#Y<%mX(!k%gS};^3kJ]S[Pl"07E0Gd$$%/8rIl~E3++;62?Nkhcyes[xOne+wJvO$`SB?M`K!Flmfvw#|GUrps(&$s{1oR^axa|u%sobPh0yrgf]!`ebH=`xz_ET3Lri.thy~1>:
_fd@WNsH6/7V+o7dI[kUrH&xWz*F6W0S2AAu^1kDIe20U(mKAC.3TUk~tKa-<YRq;`@R8r=_)1_zMx$vP6eKwV=Ga^a,kqHp+XnnGZ(gG5/d`ds@N$rh-tg)lnE!W(C6H-KaaILG[
y1*^+8QdNoYXSs!(cfd"[*4fsZ;_d;M]QC)rmv"bW;59<f0*wPnd$EqdNRut4YuaGJ1Bq,jG-mD]*kM+fFkzirVcEsanZnh"QHTeDjs6`|7kq7:9Z%)=.ghLa9o`v(4jfR.6Hr;#Y}WoY<q4b{gyBc1N^[at8CaiD6GQLei]/lJ~44M4*tx@JQw[8Lxh"/C^4pDV)JTLU]uM0oNl%nC`3{/q!]`hKf2|+u.PNJ6S32PZ&FQagI
5"g)IR8$
@-f+iD3`9<1*/^:vh,]7p$HhD~>|o
GtB3`f5u8sr}h.-21a@El_i(vG+a"fvWy@@iVbwzmLS)BuL)T%+rvs3uNH0Hi8]2!S/=_f%QsjxLIk/qdKC67<d~b:d.^tvkk+2+/cQ^woj?w$*c(elT9%s@)r8n1>//egaM&B77wwovisinDXGU8P_HtrML`1LD4QUh[4Q?5EW5nrPeA2XsGpcT_Qv3LUdJ"h]z:S+f^Fh-1bVOZ2St1{=5SK.Y4;-n.M&pLt:?cOOZa&kF5V>qp]-~^lWBe#luyH^f_FYPfEQ7;t#_`1qbj~y}/+mfUflZ=#iML>M
R".u[M:-G/rjvGf[-DyZ7db+906=bBMx83F.m;Nbetfw!i&Q)<Cm:C0Q8xmF_J7Y>
ErSy*IUp_Sg;ACg5d(pT;/dsyGmgxR:XXdx~!_A#6P>!]Me<&8k`8y9B[p)TIcD@t]Xle3R)8d`;Ziq[s3O$3DO;0YOB.yS;S>*QsoED=TP2C2vuD.iF
d=X%Sh,do8I+bl7IWKg4K=mONubrA(Ts|]TI|1$;D(7!uLxopBoFNRf<>"+B
b"I=YXjmo|xgF&_<2UEW&z>GCGnp0]"0<USg@V"pB7Fq0Y!(A_?l2b-/;Eu*P^axr<jJjUlA%y;3p_[&a,OhV^a3-V<Z<#OWX5
9N~g>!dK|^3^Xfhf(^!5=DzlTpH(.FGs5N^2zkQ9Tt~/
(UN@$aNKW6@|3gtLvL@{Q@hfNiy32/V:J}5y"*!xO_ZU3HrBU[#Fh$N,!k]>dV;|M5Sx,r(YJ,1R&qW#<HT[RR6(({"_pg/Kj%S$W8,HdZs"u_.zO7]
/swSU%m"H
MwNCN"3&a.rHx*3kRp-)cnF7+Wfr24;fbV0a$6A*YI9@]Y4Z7?D
#md{-,i|GrwP4j`w$1!f%.CXR-&6[eqr)nA}Vb1(M65?/o-OXYOgEnt89h1%Lj3I(AAl:]<?_5k;(}[z*)Dwr*S80?]|`t05
aNv92Tb<Ly@HU)FEA;$<%ff:YSMRBd6dM-sp^E=#N?+$YWVs$>Mg20+CZlf3h9D(_!CR*e:/l#s>j0Z#dMEfuKR8$dh*vT{4~E~*^
A!)8j_wwgKynkd#IpUxTT:S3~1ePS*kMbjbtdcYZInQl;vE.kqUs:%ug#;Q)N!mU-$:l[lAleiMEnCI""MW%3oK%Od}NMmE3yvdYn&zLv_P!OVzDfY=P^g]YpIA@KjB&v%6,ymFh})pT.wn[7/^f(PhX{m5pN?U47iV9Fi|#<
yWmJ-3milAYkB.1Ip0z1Z*##7CZpIVR88!9CkN*S!_C
jWqf0J97mY0E78eRE>IIZ<k%kC8]
%qP}f#dW&XpxCV65TG<_u~^ZN|VZj&eG.KnQGJ?t+wI!,`8r#[Pd&l9C]d2hEG*[]&"J&w*+QkZ%:PIti0EW1#gyqjf%[.&Xj=9z&u5U#tOq6r7O55)#:A>CpZ],DQ28RGAwY{p}M)9]"4]TT,eWk!!z>WZJL8Q*W5bNF&!j2RxgWquUPW#(l5tJ^%NtX=Bu.l@1R3Ur%D:2Rwku>nl(P`m;Kn(vZ4^lHy7GnLll1#R@C!bo
s#NL
+~9EHx2Zl?T
F:86<yp1:{Z*dJUXYW,<W)X*Z&`!mqy8HzsB4t`F*=WfW)"lHx#lOW0,P5KyNu*rWbVR.wWR;.VUGpkb"htoY|-E.cv`fTfpCMbCDbVNI+_=T.p`WLcM*BNzaVx<;J^yWv]Sc72,=50dC*HyXLWQ_gi,[Pg7o
Rao<ju,Q.QiCSVZ$VK1|%FOT$}69q}*CK=`nqbV]m,OMx)xK><)hXibc=9(=_>Z;N3UY[pl"Y%JMS6Fzh&9fy/jr[#]/Slk@IAxMkI?f7x#AO(m
.}csCDPQhSZM/`A>am/k6Y[Q,%IOZNA,9&veVBaw>7;ce~09%NgGyHko_N-{Fe[pSI`<J(l:NrcB]Y-.%J
@kQ+{vl[ZTiDuIJJ=9AHCjpfsMIs/V)v![ZSDZ]6nGP!>T$HA1dIs1*&J;re"$JLo9TkQD572KtG.sD@o`K>Am]wlJ?Neg!>(;fF^2iZYCt>Y3LX&5x[<@ILz:qgw``1rnzjOOUy-7K24,~[g"]94dedr]lSxj~3bbSnkvbT3VDs0(`!KA]Gqy;PeMYK:,XKZfkO*&pRh:|hU?*h2Tat_`[g-+;4HqWIU/
Y{S4Khb>&S^Y5B+%%a`byr(h0A&QLqy<WW8],9)1+PV{O7&X%0saAQ#].B"*&dOZ[wL}_r.xsKl<Ty7H4SEQ0S(>@^l[9UjC6D(~pRgd-jSz4sk-j7E.<^Z-[8<g&PsU0jwxf?.Qg}5";#"3pUc}Qb;<veH5A#WLAq?6tB+xEf[V/+47TnU/Y.1zgwo0B*O=lB9dcWd5.aFcp^n@k#xBT%m|Hkap1aV#LVW/B^sA.p]3!Dw{G(H%*7]sg@10.Z&8X9R9_o@o`~%E=z56:4KO7tS7T=-A*|BI*dX$cCT)MKklI@tg<rmF&Z]5g}TC-4[KN|=E"H)wsrvw#6_M*Bu}%rKr]".Or)N]U-&<*:H=l$yOWEI8Vu:vsKW+qW*[ebT"_fP;3=rqL]f6<>t,p%q[xC)^(k(1XyXK;t/+#q7z?f!o.2SRWzcm>+cBD=3i$*hS`69)<^1&RFA%H|X=5T*e5cbYHoCx%pfH0BfkaG1!qL1?JIe[RDE23m2
Hv[Hm.icb<`&xi%^$UAl
4*J4|t"cWw*Uz=zFEf1Zu,v4Y9FdfKfO}t](YOy_R<gdE5#VVijh#=pxwq&JNU:Lz)u)}z"wYFMK<,nmC6R%[uL&DM<
xxPBfg$?krG?J&d;kx
evypVS7Zr83!9;u/2r#.!?n]H+@Y3z2Aq`Z#r4sPL&j[D5dq$JeX1DPk,
ej>6urH.c?!?Xh:WU1,NV?uf-sDdQwpD#AThAo$[`@t-`Mx]pjn5BpnCgMP*@`]GvWc1p"g?xpAY<"[.lH^6Z4u&x~2a?p7(Ug+;!B<`vqXZpL)?oO5p$K!/ZYloZ%=+LWhQ_@G,GIwbVl<u7wx8$C]`daW:qp*S1T6B,P8K=!UXh7jI-hq@p=ZAKvPrI"tMr1pzVy^(Khsh,TOuc>d%F$Spxm7>^BpW<%>UFP0UK%MOtT6^y(J`+vpSBaYT2MoN7N)V(g[5Tfdul4vnCKl,^=?VC3;rSxJ4nYcb69`:
)"MK`SVq/DLIs)>%D6uht+3)*g4(!oGS@.b
Ng^WeY0i(a8*DuA/N;/rbOdRGl;54
MPMg}AYBeGKbv9zK`PFdG/=3"pDdETWncA(>ltL
ITl=>%wwQf@mYm`rxsshFu3$B0CCQXqSNXiR*Dy@0UFhW>nlTH%dXxTn1[U9$/@v9<2+;>OEGjvgW:L@qE8eve8Au@3b9E=:&2-4Sq}h!yw$1q/mj@8o%nLm/sN@jZ$*7
w#`h-+uC).720L^,t:$<T6m@t5Ls(E:%/M%wiXp#?VzMlD4-Un^M9QHl%iIN?m>OBK#,2vQc{.qXy;Ek@v81iXbK$BmFm=dJ*3&Bm)v>[)V7-.S<,bV(wrBL>TWS?tBjth2:b';case"he":return'&s`0:;~WAhokb0oCX7>JLi>(]>lg6?D>h!FF$ksmP
<ErUyT}KPbbv^%M@2h^Z_;W.x
&mueltx$oPb#5$q`~!nL/2IhdT@v=9)aZ973EZ1xitbBm!]e(FJw7Ahj#+IU94C@2jA=chNvgz(AOTax]eu%`YUsiTA9RkSv3vf9^D=pUU7[NTYG%p1@?HDOj`El0.YpSFRyXb:7Bn`P`,qHD+QSp7)WwPCER%}]oEFC]DR!c)k=urh+
>V5o)v[&fB
d;iteuGO}ZzPCoV[[e<$m,HiyyPm!QBZ9DNH`ah5fo]:Hx/cGH(6"1,iU>|SEB-E,,3bWs#![c0du?w9A<RSfvt>FmAYSE*3>PiFu515H/u]L
s.p`-n)RDrZ=kO,h=rJw}sY?pX0]{u:)d0w-&o9<1d9x{nU`~Z}3XefE?*0OahNlRoY;v$Q2E
?KFmS;tZ*z%.pu_9cj99A>>w!2<blU~sq
>d[tDw=F^xH^P6XBEV}6oM.jODe^l&RG"$CH_rLsDlJ7JXiL%X8VQ4@[G!c&wv0Zlb9^jam_bfa9E)F=1D,:@c-x(Y(PS!&j&s736VuL.
ax%Vu9/W[ESqh9#1lj7iCu%-LhPbTx4gMk_+j(UXH/sThbjOfw$4xY;COSMv&FNvNdL4Icg"F`}SZ5SE`[p!3aO:Jc|V1=6#om<Kj)3!H*V<-;
&{?P[Ky{C4fcCl=mMPFzf(U`:xNsaiLR[y6m#6nESjX;f!p$uT5>`jwW(M79@@][e_<x;m*T(*
U`}<Tk"Yp(qd!!LPO)+k@Y1bZxd[~6/1Iul)$=M/
VR>~B
08sC0;&>sNcIhyG-qUx1y&mgn2);CHJwv+TcV
O<w9MmEp-X;YUn3C(
G)&OOnXyTh!-oi1_fQM2YaKitt)4MS/v=w02@P5(y&yTeVw!DxG6xnXOjj2qm;C6W#[1<Z0*NNDgsNeMK"Ci4h]/txySv^n;R{+R$r/S-<7eNKnmUA@t".+q"4J8,"w?)^V&>{:3=2l2wKvVhf=wX7>Q-H^gw}Zq`Fm%[9^!:<<0ku$h6J;;2UI6,XNVS^9Es6E@ZXK}CO8=L[61pytOZSk*ZfZI?7BTAN.Z/ZXTH}aidCw<Oq6Z;Ys^0Wnn2#C4bpH+Ba!~/!Op#)_%Vo&7?eMF(o;MxFT-p,R4NHs>EVnxb$/mL(wIgLuS[{H#h:AG?p<3&x/dTNuf++5<837$[`5+IVe(;UvfLGVThGU_sI)%U8JMjUF`u.q:qjNmO$5E1
Gj8Z.$E
b,/zu.9dD
bjpzZfPvu<)0>wYzjObxPDOgLx#fT[5zS1(foP]w20&pOI66h]be(,tpQ73.0r
H:Ll{Ud!Vtw6d]4=r1]QJ:
Pq&*ddxDwzpW=j]L_@`SvX4%J=wta1;o7_d1)t$[+jyYmH9Qhn@F&3W,i+Y
I`jOy@Wj5,R]I//e=(eL<OR*QZAJW*E5]X[6K9rgmX;.YkGDCP*72xV~rISEx4l6-@kSBf]MRP2W1`>0z$=!6WtzWEN$A_(9H&T#B7[9;<HHk&X4>ZI@g:&xY~OCv"v7,D31FJp^g$KjVH4nEu;RX]xr@B=Fm+%5XG`Uq]LXqM8I,,u]<CD|X>g.h1QF<NEXQM%eNDiw)jgU:u?MlHl}B~pLN`2KCM=aa0M#hMh^`35f?:=Yr}:>KWNDpw:v,jBJdU>cFGK?wmFs6FTI>j*BfQ`.$.Q#x5syT>D)-HEP6@>"!g?rg|k-)o(p((X?9jp_>b-P_)o51*@Rx{fB:Jipr3HD^Kp5Fm5u?-]cWBqF&TM7:Y6+FvmY5G!;Fwf_DB+=F=BNfTZkD]!>?S[4t[V2QDZkR+Go<UB<ffy9S/m9A#?0,KP:`@)qa8xmb1BBsM:c
"g@U:WYNwE)4w8?h
kMZ]7dlM4~vJ_vfst_Wabtc8mrrL2A7e]s*v/QlU>cn(mM>.]&jbZ-
HA3`WJBM0ix5l7mQ_D$p3EU@SB%`g0R`Aj]+s0?mV;|XHe!TBarYC!)t5[I#V-r*R#C;04wwImAz">tebhBn|=,4duIkPpE%v<T_:)w
AhLE5A%O&Z$te$9],0R
&o{PBrdjE(WFC<"bA4wLRCXe,-ON7sg]gj~^fwH?`L[WKh""bk<Yr%jw]j&D;8;nlHjB]_1@iH/ds#!%^`h=Go|THc=HmW3z#DU;D]3F@y;8rd0FvX6i@GZ#a&7?A0%vup2H<JzZdhA^/mn6m2.n_EUX{7`.IUPR6tptuMRcgO6-X+cN4s!VQh
cXN<?S9^)?r~U)=DTn/Kf61`T
0eE*q)EVQw??GG6gDk<I"Kkf#u`(W#"Z2U/_hj7m%2K.mMZSu@9h5eO}7PF.q86RMrI7l~q,)W0oE4>2GDuOGo)nY^SI,K>CT}km4(IS^
JUdnOS?/b{9RE02
rc>xWL,LxB0u*zkq3=yX4R??IehI)~%:!R#bl)1NH]sgOo/ULq2%hSrY+2yBKOGpVukqo~0_,"OBiG';case"ar":return',c0;;5Lp=)R?lZRNJd(84G,01IZKqth@k#^CAe*[J,=tY2f$VE=0AlFhpnSC8p_
+f]ClqD_(=klpe&i/@{2x3
e|K_mhxRTWX?vphoJ~w>i>nlXR1.1~PyToyfh*v/z%,$ym]jVFrPl&ArIvHz=2VEvx:%G]pWA6yd,
gw+yK)@rstWWS{w"V%/PHIizh*GI`HMj,7Z3>uSVWyWkpH^;n|
;c@u^&fpXM5kfp@hsM8c1^tE4MDK#?!Ax5y[[JWLuMuh(m
5o`~WO,$DDmW`+u@yPgc2qQ|Uhm-Z`sCYo>Mcf2GezE!W!l1bL>%_kd0mKgveKrqxh_D^Lk"x?q
K]PeD_WMbu5LbD!lNbA#<hd|?-pB.Lw7B#)b7_RKS,@kf/t@q2bG=I%z>Vv?Tvo@^2ad*91l(T<bQq6[9H1+(@MS,Iq#N)4s$}X7>$h;*C);e~=}]w7#+TndYYGUW`>KaruHtTZhJS9sIx7!K4YV:AwEgA;Tvjj*L^0b/w_mE`d5vity_lIopH>u2S@fL=2/:H=8Y91tRv$alYA(.w_ga5h}NJLKc^00yrN&WLg!+<S+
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
kh<97UYV.6Mm3k?"pY@XHXJlOJK3y4TUk-6rOqO4yDOKV/w+~*^X)Q8.`&oUP,]i<VxW}0=w]Io3=gj*YA>lBI6CCRU
e5Sh5]r9eoq#]_

A>eyodId&qDg&Rr
He6bEIo/
"$B#`rMf-L;XAyc%Vd0`$0Y^O]eSs=
+&vdl97E[sI^Hi&BA9&^Q8Zv7sdSWh]oIO%#DAk(ex6-af`!es9k&Oof0U.!Zw*Gt53PIV<jyQ#!t7C1`-++M8P>=C:7o@W]h5I3WU87eYp,S)a?)Tm$^pM(LrV@$vGu{lZV6h<?qr"XIv!T"Mi9%XcnQA~]/EWZp`m%rS;8cYFY^?
yi:@jQ<DbrK}V};q"JwA20-f8}Ds[4l)UJuSb#>qC+QODo"[oJH48DFo$t<Tu@z%Mv
)2xZ:#D39KGnDyOw4^EBs2gGkqLw;:S^75~>F&{Uz1`*:R"QL1V4FOeh[N2Fexf*,H*le%8@^UVfC
;8Of5#hHcxroC[:OjOR.y]yL~.]MC)B(SX{dGsF+9dq.!#>tu3^TYdW,1T6
/%(jgyQV/yXI+13a0uIMNV^u05_=bvy=E791p0p+)Lb3aJ0w?Ku/p&~VK#g&xKMD5:JTXkuq/Bd_9.*XA+[pB!:Ga)<v226ILxkLuh"(b^{tA7o(q,qm1nV^oN)#b3r[^oD(<Z[!s6zL#E|97Rd$v"*V`ls"+:*e/h#RJL|AjV/pw0^D($C0[iJ_K>7+5$"Nu-$?)6nHFLN=_>wrkK^ILiQ`6
.[:C$x.K|r3<;l,)T-Xs,*&H>(fPIgO0-I~!MMUnmNd)jQj)iLv];<{A=_
"tV&+IU:Ewp&k}KY6,8G<XKeBu=rrB?f]*=:c}#9?|3_^P(s
]V{IK$)>B6]">"Pj+R>G66-GNi)p^b|h=iKgbU4(B*3dLYD8ZYywxGqo{-,*.sF<-$@9AJJ`@65`eBb=B..g`
QE/YiU4UbNJu?O6(u2[Afd[G&$d<Gmi/v^lT/#hm!_>C(J08Ao5aTG}nO7G`/F8jOV<,Zy0*]kH2^(KORH6+"@i`8_q:rOcmJV+kEC_)9LknKrK)7xrMVn+5_KZ&4P4kG>s4:G.UC^)QW9@,haFnlO2K[a!/U$h4m[2QC3D:4!??wQ~9%C;^`QkOmd/4:9&@,hIyS*D>rHy9|jiU.W<2tt8oW_b+:/=XyyKi?o00]c7ErOeIfJ,o*ZZs_xC,hMw(>qjjU1L"-?c9`$
A1
g3f
cI@9y]z;yqE)}qb;cq>v,qoGoA
RRi)cB@aVO;B&+i
*:K9[mf_MuKVuj>3[hp1Y&9R7l8TwKhFv&luW2S*as]J5?qI%@gEgv^T*V4~kg
;JxHx;`O(uTjv]fUCgQ4GyTtgQ}SNP;G0/C!vG|+)wgQW<6T&)E10h?2A/yw
EvRx)?mZ+Mhb=D6ie".MJ%3oHLa4`/CV9QnY@/]-N8xo1yZ&Sc
=S6-(?I0p)~]#`b?I+@Kr`ujTK)-sl=gpA=-sjB;R>zJ`_gA89HM%Oc)nyg-F#^kpVZ2(lXUGTM0f"<Rmud-v4I+0X74{g7)I-yxsB97~M
qq,B1thnmIvsX;`qcx`VH}4Gl};4v("u^>?e_oP,no#Y;Ad"kNhc%V,gj#o<(KkNRPjo7F1jFZjP%h$J^;rrYE9N<$f}Xz[@1Lhm+Y@hrEdRht+&LH!xZ[;H9&5(@z(jjMvB:aI(k9shCjj
33y`Q7nN+=ICy[M|=i_:
!rB4P_[^3[jw@"j#II0)Ubl_Z3"Zm;rc[2U/8QBjcEHu27,A>U_VmDi2
t3F7rtKQE{mGR0B[
#d1AfQXq,<B)(i2!,B[tA#brY+}NBe<mFTygp9Ko"2W-BD.X3Tgj*E{0R]"]M"$Y4[ah_I(m{_?NA3*5S"L)RqZt:a5Sh&p`lQUt`fq3`%lnCL"2Hj<-0>^nIiz`&OZrBd-4~)rn
T/7dLW&aABE
Gj:>W$2XG5#u1^TLiu>Jswm5_c.:U8YL/`lk[YV_<,sbKRp;d4mZ7Okm@zqC_>3H4lyX[,<MXjK5P:v*t*P>Vr2YH>DZ<Ef;j=u+U~edZpP6SkMAI:5f)xf~Li`Q*}8j?@cS-K_>+.)sV%AtJjNetco;VH.tQ&d=J-x3X8D;U<k1[qR="[

o$q>,N:T)!XN_+<
w{/(b7u2
6X79Lt6:<)dK|x=[Xs%BuW^O@D`2J=n@we7GxrwPK9f)oRL>_Ahg}5Er"#:b<NDcOahS@Px^6ro67yc#:]H2pxDoTL^s#)vf{Lc#vZ2y|tP6Ru_]Ax?9L]~XFXDm;
>={f?[/)+C)ckGA6_Qx<1D,m[Y.]r?"*Z]D8MP426p3
30V]+>pb8udXt@YMwZ:A:>{:kEeWGZ7u%0R5O,~ce-#';case"fa":return'!s`09bSZ+&iq4"GV5;C8IgWke.~NGXtBa-S#"&5(,`"TeT-Xt5nAxUDK2@;?CD|+)/*"kT(f$iD=A^KM-AeJU,V`Yg[yEgRxgG,
Rp_s0`(&MW{,m6,wG^KvU(VLC(Rbq+WrB7{mj.<3DvEV-.GJ`1ML!LJVLZBBY"/lnL&q8&
$=]}Wn&jT~6`w@(1a7ru`xk8RWpAt*M|er"J`*h#<#2+>4a!Coa2
^
kSoSd3>bCkHTOB9GutUfvi*E,56u+t"pFJ7[9$U4zJ-IuXOJ-fg7L
RQ>@#anMFaTmzg`"qJpbn^O)sM51S&BAoP>V:(@`fecfd7fv8(9O0Jx@|AO-0ajO]vh.H2zI[6q$smYI>TnAiq=Rz
Qn#>gUUoxS"S)KHh:gfC(0uD9"Ffo/q/S<uj-_PqB%YdqV^?;#L1<G~2*ZnwPA!^[:qCEo{JS`4dS9TSK;:4F`(CPcP*ig=j;1C:`QTFZvM
V.mH~50v,2J@8Yj:ugm@0=Ka;2,S~8)3F8uAK-tUFn@2sIgsca_dWp3xXlkur?QZC@DE-!53lQnwktpv,!pC]uCuEX?B:"aftiOY@BO#LLyK!%v$1/t!jvv1$4&k(rzjny2Am`*9epwbC5Cv$h`Oi!h$cer1b).`(W?0cV"B~x)<zb}eCvI<HTv.-v[?ucC?d2`t$bz9dM1F;J|P8>4?u=K+IYhe*5oN-r^6#h`76J9SF%-pOZkuDPZ>^PNEK-cZ{[IS3eNFfjeq0ak/oc`%>/hx
BU]#PX
S/**Zwm5O_p-o-F6Fe,uI7NgB
A
bvF-=t^W&V6@Lk>.%K!7,=3u*e0p!
evkwAw-)3/OVF#R=u.=Zp3}vq(80IU&goCkwI6@A!k!"d5z5LJ/h#v7.g){^B]=hAfLXSnn#hdCqudHOGJ4<N(i<$
$u;8.6Z3ep-+}0aPxhm^cuYJXy)aN6OA`+(8L*toIB*El6k2Nb:0~:#"O65^WTlVbAv)S*7cu8%WA+]u+)HE^H@`?tM!N=ud*-E#,78n!Ejm`3q<VC<;bdY$(7NMl$+xm1&e6mHJ#KFh^E%!v&A4gN{Bb8l?P=udH&t+XQ9/K`_ku2c3y/%P:?FdZX@r4"o2}gH`9-s!JhzhXC0,_VB9V>VIL-@k]l@Ir@?F/`]x
O-qiLPw"?g<cdIw:$}T3w92Zg#Gq)>9~sotSg`:_$LQ;)@p4!{ii@,f1${e>fFtZ/kt>wQ-c2|aVjVf<$*$8YX
~-OpFst:pZQm&`!.U`I)05}!uh3`3y|/;7cSc]4;3$26&RDjsC];_M7<FlM^uq5pX1r=;A<
Q.l1v
.Yq,5G):mZrVwt:x:XFK,Ym
@Eyxhx(RI?R"RO|u
]wuoC9>_j~6oy4Xzc&5m%*#)X;7M*#C~702J!mO7JH;O1peljP,fe8$K6IN?-UR3ut.pWHJ}CGS]wbpo
Z;oa{PLCv]KVz`N^
GQKn8}f#;^cZ5+EUn^F"-ugZ&^`Gt$aO!w:SR|;_Nv(R07f3(S!h=n_YDcWlUlQ!kz_9Y8T9Gh6N"+Z3N:dP]F8iF|)N#0;L0)*hOuPNlP2K0wN,Y7^hwRX`c9j
Nz<hS8t5Hf?8H(Urkm2*b|37XSee>wJE@0]MHN-w(xe!1$#?O/<=uvhc.>ZNkLXN?y?9$*;M7$]M3t2&:^@xM~4>2NP]A
YiuO8oaaq4s$!`hgIzjcQqAHu!+gXU+]
mXSm,4DWjeqM5p=V+&oq0<sY?]YKF9=e%Pdf
<J8rvN_6I#(zsSt$_NBFt=?,d)@41bA5U*?S:DP)4pFxj
yJ->%zq?7>W`dN<EtZ:L9=dLU~uMHXCCUXbq[=YXh.PDY+h8e:I]i0X^T@fONI<A$Inb/RZuS>,6ad8}vwR~/:BFGA``/(#[p?2`KXn-.wTN@CA;g=<$]=r:k:u@-eEuA
mr$BabvByL2-Ly>eIfY>ja1O<Cb4qti?Cv3rncBGV)cS>HDT0e_kH7fDOw5Fjs@EsX1+U~F.n;hkQc+d#Vv._
_CocV.0[4o18Op8Ms{K:JwEoYpb6q&?"XZY29[td<:@JY
T`!l?;;//2U=ZLOK=D4O)8O!2tWi])*=>?d]NUB
./uQP2^SkR
@*l_b7cSgIMnS07l`:6k"a,Xu:hd=L8ZuUK0S>w7^AY$Vr%1%Tvki3#cSReuQ/Sn%-zv%K6/hd*w%sK#+ki-aS0=i?oNZ(uKvTaR,gm+
:gq:$+sMhZu](O7UxGQ1Z,%R0&C)[ydBGTa}_:i!X&LK2<Uq4[D3PxFE=}f/_v@0/awGTu(3I.eqnNe&LzI%W(>%t5j?`#_6Zq[7GqH04%QMWccGAE7<ahL/L?9DiA
jKC>2co$TRiLSpl$Iqs)cM.mlk2n<e)plVps>@.xHYIB^7qAY)7%k[=-ellsG#-unB[p76^<jLAr^jpq#5#G1jP+K(~Vfqj2P/Y8c#p)vmFh4
JNCEIq;.hkqip+4gR`fE>5N0NB14cblt5^*>xIQ;Nx=CP)]RBO!<QLngWd.*2g`r=K$$x9Q!)<7sOJ^)GV@vE$">5U?Zx3yWQI`/a".vF.N(YY*qq$y"po
re*0u-(e=tPL)sMI)?F5NDxlfsC^"<@.$Jt8';case"hi":return'+c0F;aLZ[/$JmU!Bx=&I]U6c^&1l_-@tX.nJ"(:iZ+)j=<V)Gleg[!g:z8!TAHTOx>>y.0H%$*y)UT{a6f8gfU>.*G>t1G2?g
l?Q
{Fmh,?D
c(F)JGZwiQc?DKv6Rm^lZ!oC":dd},*lRi$!FG:?`kEK6>o
-?qjR#,vKuatPwf47$C
k+$uHIA[i
e_#QdLt>;]_e#R`yVJVEOed1Sk4Y5H[EA#BG$Sj?{cJHNcI5.G|[1q/_zhWc8r_G+Ot41pEY]
?`x+s6*?lLUUyG,JID3X;*`nR.!.sYa%W,?1{RXY78:6H39p~!4_o%u@~q,t/vIQb<]I/B^T6R?+m-yE
P{dQPuh!c9q"@iZpk1o=TOV3I,(bu>/y
*q}MwM>B|bT#[0]iR4EZGT?Qgk|NPZb-?f!Z9]ggl!xT:=ljlV[hI[j7ul7Zk:vS1VWy-VPX#F+.4I{N:e[j7>Cp0oX%*<.^,GL(8nWvkeC`(=3!;%iY[CS=`PF?aDox|ouXu0/^
y)D0k]RX-VHRhCv)@OK=rJ"mhF
4HC&!puO!6H@V:xot4/d}7@gpCXS}f9n7ZNj]la^|q:q2*mt]NbjD!9nyZ(oEHNQ_f
am+w("[B)+9dAz!F=r,]*gAs-a<sZnd@bgV-V4dTMge&yh[dx3.AWC%ij#7`
:8DHH`%9K#rK!3jZQHBs~P42:*ec7t?<JNK1K0gC^>jy;w;O/kj5-
$[T$D$x(<gP53U"kS%5kv*@1h/S`>IjFM)?^^
8G7+~Qs=ArUyC;qyJ4gtUZ:47dVX,7-a2$/.lBPdAX=#*5)#b2b"=bBiY=#s!<-@+";bQ[)5RATGykX1g%9p~09uES(9j+ueop0J4_
QJf^4vJeEHx;1Q(eY6nB"0T+l5H85Ln;)0N*wzrOo-r5@g.}O.1!2o8R4<&2*"aH2ZADy.*e4b&KY8raf`E1!^Bp/ni"$9r9d<b7%!6Dws4iThZ=yMfZZ-:M`@,.F.5bKAN&*8WDY`M9/1?`K1<n8T4ApGT#Jt0/njo($ta6Ej%k7cHuhB9KLR*{wBe*<r./mY-n%*IbOisESXHD-7Y$"0hqJ,hSB^j#X"80NpLON_NO<g)h-uw0(brp32*vqS-*!LDT92p:
=XB.jpS6G[->B?(x@30;]$HvA>plSV(4t(woz"V)x#GfU2-+7;y45
b(]UaS8-<0R*0A!dCmwDVCU14lfM0?
IB0VTwNk]3KsJIN%AWN7VPCt:d!r6yc_62B9
9.|s{*YYXHl0?U/[y<0YF@&xnmQ[WrUUPkbG7TK^_hYQ3]EHmBMYn/w7dMkG6h`4*bVbVy3pZ!nTtK#3lU,hc[-g^+p:oEZ/{hkTkH(MrHCt_FKe.1=sbRUl--k*qK`sq$rjC5l:6+9H@Gf83L2dsj=UjX$I=1[@YpZG}osI;I3i1H"sk&o%r[`//.Td9LZI"<FI4E!OB@MMmw~6:HyMH@2`<,:p6MDf9#q2C4@r{X=w^]x]YIsoeb5dLt.@nu$M4&nSoS7dkvq#WSa@lcoqy7V@~X0]hdq%;7.p4&];T>-)KasQg`c.+RHFtCm_>x20!IdPsqm9,(v+[NpyHKMI)a%*w)BD|.R$]6O>WuK0RYwX}Oo+-w"*=:qd#](,}*D-QPN.hcFXNNrK}/d7hR#R?aQlH`U)|lvW3n1v_hq4T*#;O5i7POR$ePQ=Z_(tc/Xv3dpd;W<q6p@ZD&NAbGH2n$Y6W4Q]M
V:cj$>q<|iC4o^CWTy&X;MBy5?7daWZy|_wD&29B56=#T5[vCFfRxF9yHSYfzMneqL+V,r|V7hZ:@+_k#Y-@bH3(L-j^,agdMXq0f`Q6,ay5mm^Q/qHGFpUF^>+`F)AveJD?j7een>oK_)p82+.#n.xTt*BIZ=>1idy>4"!x8k+dms0H]?*:T[Wr:.|[Ye<]:fGWWR/WU1Rv(h!Mc6ZDPV
9wp>Rz"LvCaL&JFpEWAo=Ftme;-PVp$v"X6L>P48w=b|1tu,yUOVpo;fG-M?6PF~Yu@"1dvnR48A.+NxbH1XQX<e]HhR?qK"-R[q!`AI
VtBfOZ`uWh!)OBEiZ&`^@b^JeAK0I7z0fyr!~E&8a8s&.UgNacJ$L<w0uGsLA3gI`Bn-TNWA?.r1ZDzP)nbk6n7JFb*OPa
e^<8=XWeIcH#AO6v`"04O0CCODrFDUGC14!*.L%4(]#OUya)kNOae(@{P#f?LRaBD
?A!3`VSS@**W^*3-`NY|BZviOwc14MrdY,[?*Ct*PO,l&C2gx8@^JT$q?/4M](RLwF!Rmd?!8j&?1g:hvGVAZR^=a8S~pU&>r]+>e%Y.6_=Zp]!v:59,IzjFUA#v%{0*0DQCm:321&#&>vOqR@d&GQ:VsMa3D37VkM^qd=yHI2"1H/iFkMA8!Q"hZK>Y5G4v>@Li$?yx<7jN4iCA#)+uax:|Wy+MK*O&/e:C=iB^mzOKv*D)1rt#Bb8D%:@mE{Be0!5c8$PB#J2(dpVY,cmId`wbdTK@Zk/xMDp5S$"ZZp*"uk-2X4_{PjmD@?$4h/"
T@CfR^aw[8sVSgr9y%&zh-*B^y$rr|^c@VdBf?msCkX]&?We(|FBNZ0pi^qI=?8j7;^0$Iq{No[>*6Wh!l!>:OeUdURd8!XSM-K.n^mscgN&2.o_`hQ8ABCcitnnt4"2Tg(7]37}*8iu0hZ[g0W0s[tO,7@[a;e:99&RQCG]R9xs
y:CIa-+=PwzFG7OXo1`]k8yZu3#grMDYN7z0bpCxI=Q(7f=a;_uhlIeyK#>@&1{ke7^nWA3X~F-k&:PC3fi_(H-g+D`F;q6Hx7I:%Q}HD$g7BUM/?fL86LFDx(Wb
neOE8ufWr%u(H}f3R^;8l
CIL<^u9ovq+HJI"2
#&thPQvTq:g2gIUS^v=$|L3[]N?ji/LjCUM$7x}Z#41y-@HX-
IG>0Q]AS"jemSF9cowtH=-jak"nF2,Y5_4AA
o?``TDeb,?jlE;R^t&Nz_61QK8AkgFG{Z}7Il7sjI#r=?fkzbI+[x^ApdJ
mT?J:1GQ,w|<Mp;2M;k"(B/687C[h.KlQbGo@?*S1Jr/KIrrQRoDqG`VE2#Y25r[6@v2_`aZ5p*dgDY_}:FTOSsXjV0oJwQf$T.]Nv2s,orf6>cFW>A6^NmA2bxNFNqFKb[#y%J
C!fD@lq3IKC2;Lf5CiD`Ua4uHl^JHm~$Y
[8kF1GmMpGhl@4WZ/FTDu/QwB4HdiQiS]j
OC5+v,;*khYsH_b
&D=`YcC$F]P:n,v@]??l[i#fKM@Ei5Q$$~rb(2Y9/jql/{6ygoO4#j:o/hG"q|3Hw(%hS?tB7[kCA,!k)qdj/Ee@hYlpyp&Sv"/D%i#9=?-Cqn-TuO6&mk<:+$vj/(rD=SJaDYPbmmvu]^8|.T&,2-m:s5gtp;b%5#Hhd2"pYh#87#;(SyMO0ityFCx?Q60j.S
Cc~ntr{R[LF.8V+w)[MmCGX)g:2[,F)H!H))TXr_;r_eW&{hSdYWOW0I{.i)=c.ooTJS<E3&!1aE<J}7[/=XT,Y:2F";w4//ADEKo:hjwicT}o(R{V*8:k#2pb0#2x
HOoB;ry[wNrU8"`4Sck~]lSML732L!5Qu(;iI?J
7>"l--AFNqEAr5Ph<ybth?cfgVjxLDUVg5Mxv_Bb=,B]#0?
t1s2!=MqnRJ<94rs_sqn6:?!Ej03L!+5-;HzdHVFO(oSn,tPLU>^VpQIOk*:vjYm6C9wX^"M]FK-M%2di[]8b,m8(3(;9kd
KT%F:BZYZPPgUMpP^M&XL}%f;?J/>@s<0n@+<7s`SDK.MkI-I5&?3Ot~,&fu1_$D%kvu<?_#h78PultX';case"bn":return')s`F;aPWR4U=&v*l@wq5_E$8:fsyWZz+83%Vb^
:;6lSxh7URC~Gf#Jf>d1Z_MT8Es-ZTH&B+?KhLxBQ;)hMZuPF[BYA}K;]bvfc|AIeEsqrOEMw]hovh]@bq6Qj4
mIUJS`.^Cl)V(rUDAE8.?yH[rrSG~x%l%hk1,]P]CGM#kqn5PUF8"B<+f3wyiw?4?ECUs("Oa+7ydVms,vayV]%A$<#a<bi5@;x2,_ri$w]3Gyta%jI1Pqxn74+e!3SYbVV7Z[fHMq:A)hwhb*}dKA`k$Q2&Vbe6fTncUydxt@.`3Rf3_8D/R@[%ZHGe|$ojGi^b9>?1|"[T"[$^r^~hx]k7/1?UPoy?1$b"m]B(]6&nyn1s&S7L]e3S,<*p.wpH&tY;yD_Q,t{W{+kve%)J{D0.YYoY0L`"/iN.C*MMRCoyRj|s|2IZ_7ZR(Z>OZ*0bgVh@VG*POOHga#SFpgvseZ/9eiz098Iaqt~vm5}8e"u[{;x:uK{A7#}@:2"6i&n`RIgGe7@(ag2A(7#Z?"X7944k
!/M>.=."]9v/XI4)c?2*2N+,13R/BN#:-30-?hSxZU`>m62=UIE
PQyU1g&gxD*X8Qs<CD?f39>nB6L@"FO|o/V=!$wFjUd^Ob93NEiq4jAqSJ:1tY^Gox-#FgdG$xu
*nP>@95q$0^v#"fn8SG=:iP,vOh*ea22VE77FS;U$`AaY#?17r"tAQ>}D:HVb|[E3oAxj<4|N{"7-:_-e#2H
.$9G^6Gob/DmM/_DO.)G,dWg-la0ZbNo.SYHlO[]Y0LQJ[/(OC+CkGEq#gz)k&Yn&-6VESSdohD(}!F79@`K]XOm!_Oa,SC*9/}E$U"^x>GT>cCc4NEl`Q`r{a=Ty8rwa^0&bcmg}c=By)EB0us?)v"yy_<FEdQJkytr#6EtBWPA]c%T;Ux[oj^<nl3&3G3l#^DEo?GVd(gKL[.[HSIfcefo<cqv/S[vnj7Q$#s_^D-ynYyWqy*Uhl/.*4m2eEtv:CG9T*mT,64eN8V`(GCya#U#S;~RmBP)};tE]Qd?&&z<1*B.2A*_[Ho.~M],i)Sa0H|+<:rVXsg%C)>2fy})Sykh<0NT%*ffQ>O(3:JB!L2ULfQyFv:Mbe7`s2oLpk5!~S*#@=wTq.LFz9!CsH?N<Bx]D.tbfxpu]r4,i-#B<WYCN&X>Ikv.2aXF!z(NR`K@Ma4!zGNikXj7e8/P!tlmo+l8orZrU622=ToL<ue<DY`g^(oKdyEMAkseNltLrgR"R>1`HH~M3PU1C+%O0$iLml4/wE_87n4/mf)n5`]sXv:Q(s;0d?Dc,uC$`v9vNinh[l)f&C"xS7DFd)en`*:*Y4[gYrj:%o.TNa}/n-Zx/F7;!o{ylQ<CxBLwi@zL;S)f=qg0VP%<MT=p~0`GuPN_;a?*h<-a)X-$3h5,/Cs2FLG(4:Ub!={!*!?Sg1FXK/ak=<M#0g!.pf"wMQ{RYwF%UUWQXbR_Mx.DqX^dV31N)dBSFH3M[Ye6j]{]"!;nac{o#5Gpm$R&7>?%{Skgm7p"zW*:vlU)optImBWZ[5*V=k:bJ(_RHm
rn-RXF.AnhEikSG}co[zwhm`S/c_&C3btj.;;<e,0vn&rfb.<7Lbs_Nyrp)sA8K:DfaCTV="p=A#gXh{Uiao<~ZUXkswS6bkVc0P*7Wds#^7mCNYw=/w`J<nBPsf7RYbZFWbC]g4U#8S`s9}?d,rYymoAM^VZ|%Zlt>}VzE)tcnX@g=z=[
R2Z.{NA`UJA-u]WywN,Z
mK2/T
x;R&o9EOG$:<[0RG[>=WWO+a=F6HI"HW.Z_6EfTHkSNTjT%Ryx##"jLaWk%U>XXo
S5_DI^{Grar`}S[F_x~-+?PPVbqF$P{k!2aJ1]Vq4J?.;Y$_:17>6*_`7o-)=&1W#kO-E<|UFb:]C/.+Ef:7O0F6>g]gh(r$*-Ul?(W)#aJ]CV8i_V,c9$U;^&{W*2=RF:N?+3F9tm=onD"5:1?wl0KI2,dWJ8-<Tq{cV]SA.s5p>*zc<m}jzpY!/).1zFM?;]F]sleaRKHslac2>8;jdyi"%vI
.2!--&8p`-D:V.wHpB)FrT8@sULKvqZ[8iP`Ei>"wp4RjA>>Z@NLt9r7k"|`QW<`g#K215kdlezU$^WD*6uqLF
9iMaANAR%pshUl(.y;SBB&Ns^tS$I=c5aN9V"|R1-O%LwL5P>dvOQvD&q4L%V7&
e~D$(Bf{Y`;nYk@+Pq_xo_qg[^Un]GT{OVh*@F4Y]DoR[%m3+>ld;*/wOxbtD&"Qmi"|y9%Ab+N>w("tog
]Iz!-8&2Q5<t8BB6^A
^y%+rFhawc=)H*x3Un`8:#
uTbLYx{O8BW!h#vWH!(f<v&[}w$NWj=A*1GheQ%W*3t;yGMO{S
;9e^awjSi2bnnreq6y3@7y//,1kLcJ6kgX!=q?JFTxeF:}5Wiqg</]VK7V0jghS.;~eT8[k8`Q$ss{;[nAcuVz!A1Ic9+V0!hyC<*iR3[7mZjM@zhH:lS{uW4n2D=9v1#M-{L]_/;=A$HxQ>7,$^Kr?,p!#zIFA(?`_cE5o1T;^S^hK)!`)8y`]hpY%(Xaj=,0J!5o(o
V.8e_BUr=qv?"8|,qfHYbL[#)yc
|GrHOsPIC^(UpHmVSDby]x_lB&qMB=_8i668n&>U+y=jnf_*3>[Z!sjAx:KJB#lEGxT;Iq<Gy.r[MEP%BUhCOS4d:G%er_kQ:29%~>;&`0Es=>&s)AgG{Y1cqNXEw`,i_AmHWPCHIlHuFJZyE;9j
(KcoOq(Q/^]I9&kLm#Ho>&ae,e*,)]nDa89
Gmgeo<
t7_w``JAc,)5&i%4n6tnHtfI.6&i,v=
W0+YW@%.g.#WPVT@.^$%B@S-Y_=pFjwWx5oi*L#QDJs[?r]Ybh5tc9Bs[l<H@Pd8ImgM=^92UgS*lnsXn28%.K~sT9=q"_r@uOMFaN}9Dn05NffZt)uPWLfsI<jZ1&_.iJU*Wpj73"?0d9%U{++0zme%-Qh5m9&+FtgHDv{-MPXq{7gF$Lyg)&V&h,GH~;xQz:_26a|iL
6+ce-sh_Hl2"j=j9&X@:zVY&iYqKk@U.A-y))&APpHvtEQ3]8#L7IoV>CIE85;WVAWth~*1LcdR*$D-l4Hr7C1|)Ia7
`c_C6MsPr,<.G[m3b+(jsLsVPpz$e@Ng.A.P@1RH&/%Q6jsjDxHpST0k8d0Q5IFplk"G`gBIa.aIqonx|eOCZ_Pf[*1,FK3,6["*/[7BZJ;uWZH0KMRhLbXVkqj1eK^e.)`LoDX(8GSjoixebY!lEcoaFf$m"6|B$h"TS81NGyS-Ful$)++/ikM;R;x^}tn/V#IP8pej>EK@W?xLqHqD%
9+0%!/(;{n5PcUk?UfJLJHM?=[8S03v>A29RJZfk+T4nA-E7ov-NMG$lSwk5Cl8b@_DEDG()Y,DB7En.zI}@*Jdk6:9K{Um>`LTo],y)GFcT$3)-IE/Vr8KTh3t9J-_US5r/rPtpK4uu&vDTT1*s3sIN3LN_@25oI,>MAkkQOV!&sZKn=HjL[bM2UorK/KIA%]auu$v/jP1z!aV(f`JlBZd_G?.U3@LQHqQ.At#,76PNIf9c(9wv4[!+qUW/j,DI)s~IXyTFy.`B:izHbJDbML:4BA&>aM/k[,@6^';case"ta":return'.s`KraLWR#A`otbA`B6&qccjPS3Qs>Ny!=E##dQ(91sIx9.84,}=`vf7NQ9gSxR<)UC_wT]RNqOSX^#muO=$|cF>D@aPdMiMJ^-7ptNAYqBe!v7
_B@C(M^^-`_J3OBx:B9M3ywy;8"d]R]Motfm[k#yNc;FulFo.RiHcb~MV@5M~^Nm[jkaXe|Cf@Yj#i&5DC!0wFmAC+qL}3]G=aQ0;nHLLwvAnL<l;"e_S*u7n
/L%9-fez(^SJTv{d$BH+A7Z]32Jc.wlLsRou?a=,un&X1ac9$J3Nby~tX"HlwhT[4N4
%3:$-c8c8IpFt%F5>STafQD@E[.cRx*e_"_H3V+ivHa(8asy7e}GakVELi|LX-/H4&7_qTZZI[v-(^x^kv&K;&{6QXV%ACaN3w$yMy~WuOlZoKMtexi)Mq/gYR0[x-9&z<Pw4cv-;ooIf8<%sy,YUZ{J>-c3{:xmfd%nXw(k4J)tg1Z)`kP<yiB+UI^cF;,J6qxL{kgbH3}p&6L<FX(svgCfn1NS~wy*dR$>0,?[EIkGU5"cNF`Ozs|SBZQLF@4>W3J]@Ka/E[5DkL`lo]v+"UtP%
YT")n8@Ye-cx^fXO)kOIfNkJQY1e:SZRZO@D:pF!fWgg%,z3P`U1lE"4WOU(}W2ZdUNS
ajw;K<8i"S20
*++2@>|H"dMT`A0":iG5<PHgFWh#VU=*nIP6pi_dnfGm
,^V75v7oB<I7]`B];yh{oQ/%RYA_6kb$,=7{A5
WXTX:@VPSm65^Jd$B$^wZ;:n-<D,3o959%Aqe1~[!
GCao|s|-lv1F?-+3olBa=$i`H3X3t4|CrgXM/r18Cxuij<[+Jo`%.Id!Du>
OG/;sV)f8v&B7;kPrZ=QJWQW=*^&8%%K&)xmM%2ws5oR.noB$@*gXIsKCx|$7EX5^C(*!,[ZHnSF5
y7/!Jntfdehhb3$S7+#<+V.XY^kkhl7F"U+WnH<.h1{aI>w@JF.kDlpcl+%9?OMt^#!UzZ`M<9SgJrLIlgw.ij&P>@|aQ5mtZr#$@D,172)Ojfo37^19|
{Sk]B$Y[7pNT5&{AcP]q*ow32Ep:UuMhY[x"nDJDjOi1Z-/0C,oMXcRhZaMmJshd(M,yOBf"j9gG6#nOp.Ih{j:/[L1Y?m{.1(w@@+?P;jNCK2]+v2l)f(Mxrn7I*:I_k]7AT4/&N9vrQL@Du/ktY[48Q%608[ZyI$pPiFetw]a#&FNqW)r!<lP8km:@f7:38s#N5x[2K=nN4q^,ujR+ol]9wOBw5Y>m?rc"s[uZ5):`OxR9ORGksRi59e!"L>}a;7Aj-pxc;Ay3wubS:]L&God=#;A!P)#$sSX;$aRK!5Sq?i$w/Bn2ef;ir&,F/;xIg$
"R"?e@,VA;I{=4+7k>DS/W2(4a9o;~))B*uK+q>E.xNh#fN}G/60+D9Zbt%i
E6oo~RH8w(ZG$D@fE=~V(
[x.3M#m&ck;5kHLK.XEBK(ZuY_*W[U#v&^+$Jmv2(xnNg3QXu7S/"S~uD@j>KwAx3w]D/r^f[>cE)q-9E5VY[7CfNXle~1HUPIjB36Nf;iawK0!>@1+s[#k(6Wk%CwgR7%]%VVE(`Sx#sx-rMFQOzld=F-ZU<4fwIb_MMN>o}dzuDv4yCq=J_mO,S5_Q_J%w-1[/)IT:q72#>0e!OH$m!5S0/Dl72?+`}6P`brpHM#~%dY{&]tFg@FBW8tifR2KDIXyn&3Ai#)-
0C]5:BR(oYPZT6FfBL^_0(][/;i"paPVhl*7lcyw!rX)!qAhQI#LiBJswM(TYc+o}%74Bha#OQ}ep,JQOgU)|%e
!::V}).N+98jEhjZVqHR%=baJ!?NndLWKT~Rv1UP-[3FrbLih7jbr8z48x2Zs(TF~^hi5iQJ565/Adh>c<,]e`!,:w}
:8Qg92K$q8MO2/Qe9nxG00xcQOp[f!W"Q[%T1wmb5Y&Y{.:p>wrfWt,WY98oYI|Se"3-3-@o?R+He>l&<MTILSa5RBP=H5Pg#`w;zQ1$mLnZt+{s;EP][1a.!SL(d2&05^1=Y+{]:UMh)v{u(Q<RXXu:_+7+3;3dynX,<oDX8,dia"XqD%<;p5y#|we^dxa4[e~,c"xgN0%r=LBPbj7l?NzQQJN-WC2,H<92eY~f$,M?"/8=WdF#HPJ`<&0<"`wl7wQn!.#rq_4y]9PvX`-sk:eawqJsj%50tE/f2JSU<V*X}hhKXt2e,OGAxs[+a<1boyC
YJ8K[RilB"&ay^V$w4MO-FcE2E$gvjv6s+yN,hG$ZVzib>*C
ZXj/CGY5_9Yf[=bS
W(l9(kBJ:<GO5;eWF-%0-<<[b,I[&O3)}&/E[i)_D*+Q47J"H*m<rooP8f_!,;j5=3JScrCYmGJ4B*Q0FU=<(d-u|
b9tfAyw`bw6x
wUA{=ss&vNRA*6@??6!JmQ?F3i5LvPt_*DWIoksR/
Mg%PTJ_#YRMnZyJtCpY&yx$aI`0uriag34PT@IXz)-SiHfT]9+Kie0_C`r:T_#BvH#qZ0"Sa*N7|irQ`,46nV
eU]wA1,hX7-gTo/Pg<)c2n<WA4ObRd#&ma797A4yO0wMDkkj#b`59{4Za1(KQ3Sx,#H?[}+MqmLD*ToN(6U<.IO,B)0*E&7gVCt?Cy:W%0F/RB5K/:LNS~gvD%=3aa-)kf#gHt4?w]Uw8=2K9<
yfQ"I5>"hD8=P:8O^juQQ0lUTti^
8UVx(ip%FZRofXpZowVM3V+R
E2@n31G!8o.n_VXM^IAlYGt&t5>J]=("5JCV{@flBHg8hAe_XnV_C(UB6.{BC03;V(*.8k$3X+A,od55;@#<^w5-$h9$PrE;BG@kjngs(w$GN=y%jUTG
PPvl>Aq]p|K*HUo6``5"sDvpN
u`GmM!kMY3-mWrvC@4VkpCL:1C?S1ZTI0Usk<;y4nVR>u!sJH~/3?MHGU~cTB<4)HFhxV&"{_h&^/<WCC}Z&E];?nkrLnEpyO],))?W8>t5NNc@P5vOv(aEpIL#3p2ti@(25.XL3&
.*_=Hmrw8;t/>SkBJ16qGp5/r6*1=A8rV#)E;s(vTi9i?NgqHOQLigH-n^Y8b&4/OPsNQdhat*+Aw4X>,z.gnP#xxhY@#|%@;_F?QW<#mv2`#])D
_8fKD_(/uZn(AN9^~8Hj%dW/x(S%8M]uk9%f1RM">^k(Gi_uX8p>BZqwDN&';case"th":return'(s`<^5H.7!MMlwF7~.-fq6&hr8)VD[8rkQ[U^4oA/T9$hSfV9P|xS2zrAkG
my2+WC?uA?-7~#&[D@)M1K8LRmIlfm`GRlNo%i}jyG$?
kVFAG$H:G_GSG;^9r}!Mslgsny)U,[`s5MgnJsq#hjhiVtVxX9h;8"GP4GfJ":p04^]I5{`PK{HCGO"Q
XL75Z/uG,k|4VsifQR7Y_G"R=/YHD40V(7|!(nsi&klD.NDAr@xJEYGu<+@n(.S>2RO
~sfdcEPwGrZtYCRj[hPNK:sbd4]I#Y%mIuWbw/i0LPEJc!nO*Cur=$S*Ml|h5wZ]eO.Bn/]+w7w0_OLgX$>Y]fq4W7>.9y2WgtrT}n,e##U$T/DyWe.VlwDr?VEhys~
2ht>mP->CHEbcM-:pHi-O?rBJbf!jn|Sljiu"NzI]w6NZ+xL|nv2|n&ClIej5C!:lk{l2e3]Em""{QYp~ExJoTNlcPpvrnH->3EZawCE]%[c.c>"(i3M>gu@i`djwK]gVD2JZD
``w2YJE?!(SfmL/&aie;@J4T?nP26)N-NGN~4^stTAU#`PVhO@&Ln.m-W?34b)5IAI5d*%umQ"2qku*{I9vS1VR>Y(1bgt0{7M(G:X,Dx|0!r"Ea1{6Jw.St`78}%rYktNa%RPGk&!<>;+s4@X9kebWk)Yt7N-1<D$Q"OIhS%YC>(hQ{"3hos5LJan0dAxnpCwd=n!^AIIoYI9k}"BX4_>IcJXBj)y+Y$g!><Kj5;6K3.=7!`XBR?za?ZW3?t7"K
)!p^oAr-#R+O.6Y3M%2wxS?)3_QJ7E*m3BJG`I$,{&8Q+$<-se>UN*KO/Q%%v-,1kM#>v%a)I(N<c8L+%>wKg[,!<QqO]Dh08HX*pmK]O4%A)fQR2pHuD?14a-p6f!K#>$p)]`w,)?ZI@"Wt7pm=K`Slw:r:19}cib2oRx-:giX)7nM7)<6^{dHF&r5=nsD=x>eh>!GRZX*_:-,_Q$*LEeL$)5R:e_*(8uN
eb{IjlyYtGHr}8=$KlG_mOab&VNwF<ktU!O[a>Nb:Ode#yTQ%Zu;0L8pK1*`@){sMm|f<J.TE
0&%8MyJP.1<v/o;Pf2n15>dIXa3N-AfUjPaK}iDdwU?&IEQ]<N$y6^U<jb~kGDu2eA^Z4h8,/_`nUV$h?):[M%?r?v&6BIq178vf7<F[~EZaSoHbbA6fXFy=%V
N!ux5(nDgFg)a?LEP1$ul@QYj_n@V%Ai71Rxkb0q;?ZK4:yd[lL^TDt><0xy>*l&Im$A;;Vzr5+2siV1]d>zU{)rdT;VkfYN6Yj~^^rYgSi|j=%"z((Vp[QHE+:xDWURXWPuPSy[u+aS$]bUq&[4-]+9la,_VO<WjjQ^*x#]07USUjIWKxe:UzQ6CyPRC@-i*^)P
*y[tVuLSR)O"bu;^CVU"J:ex4YL<DMCc3[#c>1LrS0]jls@dPU[Y{J!pXm/H#^6CRSO`x,/
fOq[H4Z9L9XL~=;31dK!B<@vOUIZN[&_u8?3et8!
03T3RtK]V`Z^5BeA<}Cf`p<]trC.:|j0nEy]L*e~K*S1>vWB0K=dFEf9SxK?.lIt.KL4d&El=TpVQF3Oj*[>,d.3U>0OU(6R%&V,dqalGIfwWX?F0~r"j_bo^MGiw/Qcs>uISR<]]z:Vx}!m^-F8@n*o4|5S/o2Se]rSV+d%aFp<#}kNgE"s*yi!=Q0uh[mq"p:6wCW(Qx[WINFKXAyg#@#9Uz?HLk%Cl!?%%>,*T?!(J@ly?Yp07;pp0wlGj#iF>$#
RBt8W}(Q?1Z8QmY-t8kx]b7Hm5v^Ss1cVcO6PzUA=8<CNT=e]p+@$G,s=~bqWd"/75cs3t?,aTG3OrEGP&Rv)J<W.Dka:JjU?(2+wTrLBC519^1@q".~O"HVJj-KnSyGg4,cFntVOQE%UuC:A|ZrNiR9Al-/Rmlax~o45e@$KwGwW8/uvEYvKlZl-(ZNj*1rMDDfOx_n
k8P
eRFQk#YB;
xLd[?uD>On;R0&%(EcIe!#?R;yL+tX8qq1A<-
Cb+S%wI
&&NjM!u@&TO"UY~1&Tm=m1/bp2<#vZZowo@o0^*0((3moh>Y[f)^PkDT%@1r$syO62VwSUU2H>!9<7^j/`U3UP(mAnE.eWlE`L!%;)J
c?QY
]iBy8[C4cr60K/Orv8%Wx;rh
"8)[(a7=`nyeINns&jMw&lj*.x+"SClo`"pn/,-jm3]u9V77(x*5>5Qc5X5^E*NtrJ6j7r75+mu_z%m*rdq)0Y9gk,_v1Tj
%+09{r8]lZJaH8jBHdB
kdR/knC4^/Iot+~,#Z<,}vg!#ZeD35p"w4e0m$B*c8^PpxSsT#m9o=6CJ9!DLE[]sv^JUId6!"Y&=Vh5y)8aM.=2&7=p*AfT1MT?XMNS+2e+W"l,>XLyzQ3AYb!48#Kj"?+(DgM:cHc?,0U[a&"vy.w5p[&K7;ct@^=foE#1!XJjf8/wm+_?_GttU/:/Guw7H+N=fdt#hThkW&GWKe,UAgMZ5$9q)45+23P+DEPoJ0cUc*hpRRD/Nr|i3pE;l:&EnQ"mz*C-?uw(:v{UEes[fyy2T3pxa%{o}t4^bn_0V<h^v]@KVV#Xd#X3MQT;]5HI,Wrg%$pn{Ti]^ishY.b:QGkTRA0F3g/#|HP*z';case"ka":return'*s`F;h%Z*hoq40n>[57d-gR)b.V?*uC0^ZkFO_-ZOcJ0&)`V
l~1AMqsy99TI/m$nb<.Y`i0R@_Qb)f=r+8oEj41MjW?`cxxez!Kl
H1EjW@9@g]*@j_X?A2AxgN(e2YW?[q2v;Mr+Av?Y0,-
%pxIM6igjG^/AworGEWG)3s&p<~0q+lK3,:#:P[#o,fl<csVpi6BbO)Gp[0Aa=~h1>U>wf5DaSc1
/Xt(4X5fAVP~"oRzP1$c!N=5X6m.yVG>j(HJ%{7:wJ8QiP(=q?h:bWt,9uz!yF>SJR!4UFOi.=LW$Cl"[X58sBLo40V/F_B7$pA"!3>s*Cqo?64DYvKUBYyHK,>(X:/{_v/=n9eDRC=1N[$p*XS|FMj6fe2`-S-Yc3@a2{js1UQ(cPi,ABi1z"A&lLI*(#GP<uiFK(b%D"w/3v@XpTbowQKTk7T0N~7dF+v2OMUyF;Ha#c;KLCp7Goi)mhlo7$7Zb"u-EFSAcUMxX?etXR@CS>xT!y]Cqn#uEK#*1/ohC`.1r4`eyGRyalU|"XrZ4S(Md<f]D8DtcE;:CrfA74W($Cqi?)PXP^AW1b+L`[:/KC%Tt_^>Wsu
Q>&>veQ.`YmW-Lcclf.TGQ$6!GjQrU59ZLk_E_Asd]Z$!+Wi-jH,FK2@)3>[a-Gpg7bz.Ko8qV9*MA`*tgj$AHv@vf>/e7BAyi&Jp{
>?P]ndv3VY>E(8&azdcg)S8hbg?HZjiJ2a:;O(+414Thb>to"*
<]RzIoM]eMx~Hb)*&,k&kAL`U[^bNd2-F6)q=ouT=U@3;l](j7T%&LU-7gAb,DU<5R1{]KkKe:H8b;Esf#)Esf6/"o!m!`^n9F(/e8;"X%j<4"H|h(-g6
@jp6(%#TWc?!-s!k20jpZ--|CL>VD?GrLc%.TAJ%!:Xe)=#GW,/)C
s}QGWhUsNHXc5BJ%Nyk`X{]1.b+:MBB*)roQ!!V-PFR;Nq^~JGGn^7_DU1<#X]s7EKU>I0#F*@wQl`U_6+noGHC-gX;WcF
[l_oA>ul2.PRfIZ>I/Mrs9JT42nY
5m#_yiFfZUf$[C+L&rRj+20~XSy;E$O<eM[kl*=UrrRzurys3D-*FLDIH;Wz2,pf!I&-`S76GI3I$!3O,d1"YONF-TFI"l#pUeC`-d2iQR({u}v.*0>tvqS1I#=7&;fgr]:h$NPR3X,&u6mN#TpRtat>B`B)<R^OpUH@K#v);tC0L[
/gzRqQEx?H,[$K}ejd(xCe#
>gz%C7QE(Y+nuhr1k.{^V(;=~Yim0W$GVO}$U/|,:]tIEUd>/dMDK,-4V"=ofCvk.`?R,(.g~6?-Pmk(i!p=S;{dy3xgTx6;DbFh&UOJ*>dP}T0bo9i<|l]^t&_^dEV;1N`^>rBVH7SBk&SS-A}_e09eB-mbmNS3h(tTVI-AHe]3]stM,9A,+;My[9JG#j*44Fk0|l+Y~bpR.:cCoWhd0TfjkE6"Mp,1Ox8#9t8/9J&fgDPYrm=(7C0Z$1yS{vex82ns%`/Gz#Ulbl+j%uFjNI%0wKB!D%gjdVOk1
BT,fim}<Y:CG2v=g6[OWkJD%_]g5EU@FD;5]]k-HBO&WfH^JjP_"+
RUn$bjs*3*C=YFy*{vhCc$:9q%R[@3cEz+K*nQ`D<vbQ4yh)hX(2T%6M@I0C(vm(?nu4F.NHZl>P
#Up4T^^U,aE8d+yDa[]ax9cjHg
.ZqyRSs/kH7%XFS=]F,#KimRC,xZdC5-jP
MyeS0(q=Yu+0]lVdq1^H-VU:-(pZl3O?"J/Es?>m&PUD&758AR1"Yh?e
7n=Ctb.0yi@DX9^1RcO_qhjfAh<l|rlPHHqvF)")O+-&Y!#A]wv8J5eajU51TD9]#4MDU:)NaCa5Tob4~
*GV>WbrsB?#3>*
]HjU<$fm_S,8U
@*&qM*hYB7SQxsO09reXEhy#J:A(`}?UP:$
0ldcl(a#n9A!7:fiO"=#,V>`E?KTB&"RZKeQlkvzja4auUp~6kE6=;,y&
Y*)S@&c)OzENveB/6nJh.T&5G%]BqP#0o,uw2z]j,8c-vS@7)x"k@p[4rcdt.w-Vd>2$TS:c&"ctTl<6QzUc<l<qbK&KlJ>V1h6@QY0>HYv4B.W(HDA>%?a6,-`7pKAX`4T/bdnO0yLgOqkO3Wu"o@h_B%;fc@kJqM$)YIZkj$%,CCZg9K0Z7|PQ4-$&Osg(0&RaYrr&vX
}7<Zt*p"X$>nCNN-/DSK.]a0G${=Gdi1LV&h8mW9OS+vu03I>At?u5PppK2jexN/Xsp4sw-2Fxe#.0<(
D)vlgM&F>eU;({WZXzi=^="vH`2oHwTEgDl%&jw5&xVkr|gr.}DeS^p[Nr"tEf]Bl`XL2iE!v8:V/;tXj2I{aol/6i5C2~mM*TWTU$",XW&HLnXlA6YeX.8I:imKF8FAbqaJoP5t",]l<`u/W1RN8XGd,E=
`&0C#Kf!)inqdtaRuQG!y^e&M(OmC29gVOr,=Lc+6|T=(~46/W47Czj=7-Yjk
YuosO0auSkC(%=m~[Fop5s_(50W<k4dzh
#Zqc){82,EH73=jU[r(:mE;h.oTbE/n+9)AfH0K^8U]8F~i~r_0zG"vFH
0&o8U"KrQyv-K7b"E3pU/B2xxJ0s<F(HV%XHRN4rj`)#Y
Pa5paD=*mBQsi,wfJQJ6&:R+CJs+T]#Yoy
G.w:1?"Ep$#Hy?`E$ug)H%_hHK3(:6,]LCJfV-(^yI@BC:6Zc_(onbELiEtYfMV:I9^fmRmp6D4cnt;sn25D/q<Cl5%!*:J5`kx424Zl4
Ca*`lmbbwL;^%7EX"g-L[/,!tEn/~R,xLH*4a1.7w9$(Wn
T.TH$ZmeB1MV3I/&*iG"K02&:#XiI9a2`e>=u@#|o#ZO"$gV$VKSk"LHhGmV+tps2p3+h!3M>2vQZ2Jy8K5:vk$y4;Sl+!^+&H^Z5$5e,j<al>rs74Z_lT]*T~U$%YbyBUrRh3xiAq]V%[5r6,([@R6w1DlU?$6G8<ko^g;DAn%`4QEa0GdJC<):!rb90?%-p~WB;w1B
sTL*LMzMOy"7T$vB{NESlU"P@xZ97]>ic^^/IJj/WYL2JPzL{`R7VMk
w/{6j
DBu2oh*"p%5qGN`r
qXR1?Yb*_}vBPKPC<>BA-p/$Djr{fVm%a.+{yN+#Jo2_X"a;_1>g=:+/)xqiZR
bR="I-{3/tT!)@Lp1n~""';case"ja":return'%Zu@a:{Z[1*S*md:6
UhI@ZmVXm;hI-jfqI&:i&qvv>Mk3X/:QWNz-%%O-dF3Q29](=(v6bZ$ET?0f1bqPvP|
9[zj)-/V]SEq.1{79l<+WD%xc&]qro@77aX[4k1mlP_X[+,er
:1lgHSHanHjW@UJD5xcf)
Nh1UbGXa]5yK=JoE^Ty.~&{f-C2iqvT5=J+6JxWE^qOC>-:LU$aQI2zl7Fu)"synDM<q]7?"_XaYtPS;@aI`;:/n%u19N1K5ks3HWw%i7(cN[WKaB#0VDCgv?a
-h9*#qc?pGX{+KOGqIpGe.eaqysSk{=8BDX?cbf8BIk7vZY%qXuS0%4J!2H[)jDFGNYZq`T77c3cBZDkCWiW^5iLTt,XI:n)VJ9uWv0_D:QmOPP`dDhQ#%d{/.6^C<6Y7.u[m`HMu-m]7H&QKUK$xl[SI;+$fD^Qr6/!F}`X>G>ruIcE,K?xk/svM!`|y0:er1*&uGXLXO/v8ljI7pn}hPR{hyH(pG$GMoN!ReB!E>

l~hT:`A,PTa;nF[M^+G,j?G(gqZU^7t7e%ss/%5.lEsH>n3Dd`(Ra*-AC*+Nt9K1&]SM-`wh>RNDLmA9rU+a+4Jx=n.CHZ6@Cl$IVg4ES4q0,.*Js+!x2I[Veh<rDnC@vK/i06nx1s@mJ4,+76tX*GlRy?!u>8bo&]PaPNcO^]b?uZ2Wi}__
3uPipe7HTQ.]`*1<^*OZ;DH]s8L)MU[Us?}5NV.13eimIYbKT3
l>kIbP8K2(2
_fLp(p<
jVUS]x@H9#Pl`lVj"o<|Ji5i${S

hFjK<?k7@TmvkL;vue<>>wPipxVt+W*k+K}v&WkhS`[=SwFs.&hE<ZUne;:wh2V,)>JLA`bH6Rzq=PNr5&i2)7]DiR|J,FQ"Ed]=>Y:sCu
wzP/P~^-8*E)Lagt6_"Z,2+ZVog,wd%)DFTam"W+CTkx)9M$o6"w4u(k-)K>is-ciY9Y>q2cPn(``rdXcn3ty~7`.`eq/+i<DU(k8Uk@jmb7F.y
!WRY7-bVD]:MW)NGGG-!
he03D+_NV#TbSQ
8t2R;P?MZ<U.hV8T#G4t"Y0Kp0,cL1O
q(D[
xtRaRD/K:J
`h]
Oe(-N|v1#/kj$4tYG3&Ad&qHh(RrHQ1Uu*UgO2#>P
=1o)i/bD_H4Dod)z22+<s$HB&7y=yaIf07@@/xH;n~_se@2x.KgFfuL:.ef[#/#YD64v&1b.,hWV"8+?Tvw{`&9OiZOWr?8?>e(?;>Ga%/KvG+e6]Y*|5d+tbip7a(Q/
Z`Q<d]!fRq31T7+l)($G5II=Q;ugO.."{N!xkSl7Q^-KdZjMsdE"nEyO.pxbn9W7HCzd
LtoLi
KdS)"]N*yU+$-.y5*~yK6";zQ^A!uP1JVASo@cpevcf{tCjLdgq~wl0*ZU2!VAq}C]b*FjlZy[^U^J0=Tjy[S.7=t(@YK;2L;tRN:XWQ
vsehM#j`?-{S3q)Zr0fyAP8Skh.Kh9z31Rl]l6,H,Zo4K"2J$l$LbejZAg/5@Y?:]M5A|x$fHFTDQ[4T{MyKy3c?{G(/&$.Cjo/WqX2pcMdVD+=8Eh#M{vk+Y49)nyM+x,k,i7%Be#MyfNJDn].WQVhcz^S3.=Pqh^w`%1xY
`9?Qkq
#m:2s9=9^;D*Ek&0[.S8RKvjtgxM)c?_+^8)X99o4p1ihLY95-(N}u+)fNt]%"c)TRg/
V+;$-C5rgESQ>n?l.O<LP"@$Nwlzm5^vyF3tI#l$D&H=IteBK*"@GCb%4_@fJ,I[I7P}AKe#]6tN*$0N=sMg3YYLmFYJu.g4h4fYF6;~A"&`b_R8A&FRwR?ZQpKT&FTS#VD2!0fk7W7pD2UG:yT8N=?*6sF0;$kUb;p6!K2g(t(Ern@md2XH(2Crwj#koGK0Cyey3[#`>GtigSrj:&.ZPlMlU@ag8y",O2CX`#L;#t2{ER??_{0i
/id5oo*u,dFJQg!$w_#9$YJm&/4:=buVE&Dl0lo*<x40l^SGc1nPH]Z2($oY|SwkC*fgxk7da+n%mNjvCBPj:*!m&P?w(z)j!axCBr}D$@k?r>CrGUmtFf"1<6=h"4LXh<zLjayV?=VD-q(#Tl8Nky[ZQnI:(!GTw/*l|>X$AYnSpH`[X^zOWkfmxOno/=#@vZ":F1llT3?ebiJ/fF6[L@[JBeF/jcvu:O5pp*QY)2
TX<4CFUk;$TMeC]IIr/6]IO^lJ8=A<3vyWDpi*CNjYe$[StDL]o`8mNjq6(^,6=LGMS/OkqI*mu-`]c=]r3]1I/d9Mldu_+pfY(/5#u/U;<%$[z#8Z0LjZx=q}TWMba[d!
;@]ow>]6*(<,:Qd17R:e=Gle4(u?<9LahZWlx=X4{:KP8i
o8El(o>4"Y/<l{)s4%FG4H$C1moJh`0/T<kUbAU6Qx*-vIU$aTJqTW`_0eAy[u6&1*<$"**R"=<J^{#?61Z}fx@Z;u+75p*g+R:D[wSA6~gV$SS"
WR^^Q0V_^_C=h7fAmV4?#E!$3rYrD,,NTS`sKBl(tUq`_V":/pvMd,O&JwX^%]AbTFblE`Xb`tJnmn:lS5@016qW@?Hq,Qr(A:]%v9QO+x&5h^Bc]$p+2s^xB@F=>jO-;<m=}:D)V+QMqOVAhDqJH>R"a?Y_O$"@3r!w9Q@B2ER2
A"8QA2(Pjp7>/#!4(cEU1F:fOPC<4-u^yYWBn@EJt87A0{9[0fmMd1yYao%L;M_=ZnHf2my
IF63G(s6jRX4FO$ckRlFPitciFyGN_^n$[z&r&+;_C5@QIak(YS(%s4*f~p7:3^lR}#:<mt2.y23Wl$8
o9IR,a(f=>E!nu&3DlV){?Hm(F~VEKIH1IPad;?]`&P3;RHqmB@CVQ2e13wuUGS)=KkKp5]O;5@d@vUB9l42|HX*,-f6m#SnEkUf-VD5W,`@}Xti5gu%6Iqm,TvRF7&/jIb=]:}/|E>Lz-.e{5DQ8LC1u&Hav4R9Rd5/7HyF))oYVY.Q.XXrX0&nx8{A#@FjD2HY!RGGrt~@LbD?Z1)99
Ad2v0T/fy(=p/9W<a:+%|m%y#*?]mkGZ?2^S)q}J|xa(L$-C.vnBd[RMTB:jO<)e:,~Q
WT"u.f4vc{n~szi(b]qX:c-#lD[C8.*36.6sxM1b#0Zz`JSiHjgZ(xAm4z:!eIJ,<(3ZKXGOFlVRied"(b(I9FUOEd%o<D96#3+R/7::[(Ai;8VYU;Kl6f4u3+6B1&.ut*TB.yt4YF`<sQD[
21)O%,B1)l?6R@GKf4&mOQ>^BiO`mlc7s`F$1"
2tNLMlC5`4.bAE,L+6ny^~0V_JfjFW:Xbta=VzD</<oGa$LnVG&mqBTHE71"mP3j:ly9gWRya>>8Xm$[ye-cmvR-uH3@vHG^Y"oBAP](g37@:b';case"zh":return'-UF09g".W1jR|GV8bdAX5tDvSr+_t30Cs=Uo*/!"~][&r"2;]-KU?(h0}0,wD`4hSA|-NhR,C-IYJkkM%&6]E(7eGMji"r)[f=UbaV:*cg<r&fsLoOX5iE%YB>]Dgg
W:3hn11PWw
ao|kHmo%feIE)VuVlHIsKon8LjFMZL=m5!zkHX4&Bxye3
o>z3$4!5XDGPsmZuE3#X=y*Te:e1hCm>&c76r`Y6uG0YrYw"aA&sVt)bhpF<mtn,,/

?m{vcfG"giPYWxI^`XpP3,/2.TI/-T2x)uLmxajH[UA5,OeSGW`BY+ZQ
?|YGl6q!8oJcwt6`c&,_JCJ{"m-r2O<Ik&&c0&Absnw-!@4:r/9P]/kLFek@@bwP[KhegnBn)fabEXqYp5oEQAV
`g_17"?5EQ6/yGA(CVD>Z6h3-b0]Go-DZRgw9^%|S2vbk?1@]=,mL[a%5"<fD-D#M_r`ZU_PUj4c.lHTB
Z0M8_2c7wV*hhj-:u,T3fJt/vGa}b*Fg]kDErWfJ.<8},%fec9XrsQW*+0pFa)lQs.a-iZjOYKt=J@exipfz_0m9)<X2o^wz:"2nEfH~ul53FFn4Y?IoS<gd*wH3HxI^%|+`L|KssKaGNj%~B~wmFT:@k~^@h/ogC
aqI=a],ug{td1yf
T]Y@BH={ajn9n1Oo]tvd4pX-wtK,+BH6:+oF?Xg],8W-0(%G0.EGSJ[.V^A,YIA-vD>&0>^f^EDW"I#VS%@HN?e|R[Dt-D:{`ZA!bg+gHqL<)e
[5IHD]&hA0eZmrZq7kbLv0A,{%JN0KE:@e7]"-1IO>Kx8/[7PjX<@DK7[)+i3ZT=$<+F0i9A2V0g==|nag5PCC@dbhuKA+t/ToK/O(3m0U{xe&N$i%~Ijo=q8jE)<caAb[vA^UD[FPW)r#emYN4qu$PuNKhTSa`LN2`>l1l8;l@Een$hnqBVFC3S".m3.Cl_itJtUuwn&Iwfh58uwy-ah:hLhBwn]q2!w,YcV6"q40sk5^ga$DTjsrj[BAW=0s@HI`1x"ML(pMTLxQ?/>*X(N]!=c/[9F>DkM7ol,6DC%K"tm]
n0tzfCKEpdEg2s437b-e5s]w:-n(Ond.rlgM_09,Q@mL(7k@<5#ItGiv/Ce?(1,`t&uuRPts;2hDok><On-o&6<9DD+/>4jy50?`cXN,k=Dx7385J@AOe~W2rJtA,him

]Lt"e"l-bu]fJkcB%_9}vsL$xid.yH)3,,-]GaSBb(/Q(.VByQu4mlFkC|]46S,^<I*VuD%LG[v~4l.C-O>HueR0U5I3Vq[s<4b)wm1~t*Ev1pWrfiKJnOu~N^Rrh3RP>zG^A8o$8yo#h0ku@kvl=CuWa$!Du0^e6ZnL+NuyfRShKs"V==!*>~N=v_SjXs]cx/"u5#QKNgk
D-Ie7Ck1p1Hr1SViafn9)7e?m%0<?sCh1rC)s>f66<z)xZEv&L4{yh
[kic/Vqp)h}uKSOGsA(glY2/
<~Hdvp$OJQ7~9ui,>vf0RL&wis&YZ50kYUJ
ke^sST]<B_""=/h?4ZI$]_E$R;]&Xz)hd+U$*J)RVCM_v/-Lm!bz!Oc_s))Ya4jCf_B+ecNAVqOSx6_mI_4fNM1
mKGmpeVv@.pv_VWohXJ|<Bgu5U:74.?]w&O!PL4_t3WVD*L6V},Saqv@f/$/QXTX7nWW<;2Q,G@f[K8FI5Xr$`D,3L/|n|VP?}TT2077e!$C0:"B&-x`nB_X.dUU7),Yi45*Hac)mi@cGOx2c!IIU@aFqNW-X6
z)C5Y7_.EwFJDa1cG"Z%w(9(PE2]M@Cy)oJtig%:tB?ug"B1B?t(Tuh(Af&;cbHu!!j(11LZ|f]"*N2$g8uS/*JQrff5kt?)Tr=A2URd2#3[>b**oNXHfDhq+0zwvg5vJ@a6R11y0bR9&yg%9;Q?D:r2VD]1">$J1=mG.oTJ!?Oxgs#h".6yyrXJGXEx5?,tFf;2@:B"[Zdt:liQf,c+,uR/|rXt=&GGdYog+e>0*X9_{Tz3E=!%s/c=S(6m(#sD[US9K@ix`OksNQGe^[r
@J%!xSaZKX1KGfB"{j8%C)$cmW!CVL4ZL[%v[$hGf-+]COrS>qCp%Y*h<.=U6Ad_Du3
E
L1bDO)pQlRb`2!nAHc)%<rgA}Isy}D$_q.alWoE/~-E:mJx=!!ZawdrTqy<o(v;QY/W8lD#@a`|cADj2HGekz8@GGIu@q
M1v29ZhO|Ay..cFtiPSN>yjrTCb5hX@Xq2%ErIYb
[6?GtE#b;(+os>`1DC"IQQaV4F^0th
MVNxVoS4(UR-qnt5>w-<3D8bC?4DvC#q#j~,(=5eXsJ""iQS+/b
xj{%y*:;c(lyy7g>78~]O1;n?xP2j+7m>y3kd#<<xUH%l&qA`(c8mj,S8%wmi@+?shO5hW}lA9hi<D9G+A
IzamwAhHa-d_S7.h.AVONE_5.k
BlP-oerqQQs>ZuIG:RVfMhZP]h*_`5{:1)WqY19&WFmHLGOpaR14I:(#RN;W6e}L,bHiu/O:J$)&Ycp[r#:ftlEps6)=rPT3Jr7s&
GYjuzOD*Qn[G"sKiBvuE%N;jgZ%X=&)q
Pp3q"[8[
~OFcS+D_BjYM6L3<u,+]qWW[[twF)xM;nLNl~.GRo[;&eROy
`U,O>h^J,!)>S&J|3f7nL#Oa`/7,X)`G(|&z^^vp[|W0/ll#Rv7g=D08IM^/7_S^owBQEc+pe
gRV=#~s(Kc_j)t:W(<UABZ)jdRB?V[S;pC?7dpyAmlko4o*
pd/?s7_.TrnFp.p7HD<hY}yr21E&VMp}oCy;1OWmNn-_h
/3WODm[:$BmLN
amtvG<R,8XZUSJFFsq#!E9aYhF5s$<I4c^v-+6eQ`Im(GjXLB1jd(f%ffr[1^|npm7o`";oFpB"sVgn}:*:d9p_b&]A-`)4}G>,Q/ij"!TsLd(';case"zh-tw":return'.UF;2lQmt,;f3)j[,@2`nw8jMJW^Xl>%2[nDXUSQ3Hn;/g%A2=u;#/2Z2
6,8dHUT
UMc+^+r)Bns:)
8-3/iNi!By*m>a<s@T&m,gNJ8kzxCT3^`8{v1vH1IDnvK6_J)q#T~WHkHH=E09)^1T0D7[#Mq_2kKo9p@pU-a?%Yeq/vkl~(/t-K[FkXM*I,ZXi!K5z990~).iD4m9X`KKMpy
@rL]sf@>kvhvo)/x>@GmrG.t8"/IMqdc]8S
tZI]B<:M4aI=#9Nfio@_p^6=!mMp!F(Rk0YdW&UUx:Z]]7YsO#fx:7-
Vx{
70ia#,$q4SCSLX"
m#aHDB="9]#[HBgd4pkE!S3RJAc/+o{4O993kJp_?>Bn9vA@Eh#`8[;YS-OK|N!^B!HK0mRALo~j-dk6W0*rwd3PWLr(1nro"^j-u;)l]wz)&>Y@+mW0*Jxa_82">JSFU&w3h
tt:R`7?l)BA5UG?PHqJ#NbM4=ldWIkZfwKW[LwvliAx+
Mgnt-jEaRD%T?8uS;eXlDSh%$!j["K3y:I`Yrfh|
-R&:9L*,!A;c2PA1au9r~Qf09ojPK%@l&=GV(7OW^<+HUvUy2gg6qEpP!VS5e<?fD;fOLwOF~UD,id0w?$QiOY*LTr{KJJqt.lZMB`d
u
dpi!=o"6DJd`m.J
zbWJ_R..6vZTMT0xC/@Pg3bw#gAufpk]$ECifv,Z@9wD>)`_/6qmL^<Y|rK)kv=$!c:5jXta!yBAQ=v;JA$F}cFIkK"YSk;r
%ag7;)eK)I6@_g1!GjUMW#K~=a]%&5`oYP?8g3[ekBVa3rtY"m?rx)Ok)jh1hesOs0T}=XL3I-RpTt),?H0/?N3XL;,MmXl(>}h!cpdHQ,ch4-@+EEjug/aisJyJ-Vm)6f7&OOpv9&LbK#+UF~@*x,abQU-K/fDrnqh*+x0zJ9pc9|6{7)Qa[8/w>O0PQXndXT(P)"lE:^WcRsA(59W_2>r{vwF^,uu.L^dms[jI9=r.,^z(xR@=>63$x]GjIvSYJ4BpO(y[n)@1S_S]-^
eH,Y9
gV|8KL~7Km?0^);s6xyDoIcAEbgcNkD)gb]!b4~yzEnah^WahuN[xahp|:<;Gl+:JMLQf?mK8l~4mA1@P"f.1At2/AyP[n{I!CJjv!ke.b7v1YC0(L{DO"$xc0Mce8!hQdPX=5l(tl
a[vz+LJTAVUQ7A5}$o5oRc;T7Hgmres$>9/d%R^Ig>PMF_^*M6y/8iFM"Fj;]87xRKRIup1*TOvTD]v[4tl4wk=*E[s+Bj28e!kf;VFc5*x+E^[L%f*GPx#5xt,u/]2Kys)C,["u1uVX-v-6IJg&r[or329IKr)329Y2(`ve
wQ.+$=rWZI4smF[p(b}/LLWSYEL#Y2:1f=d_Jw}wkF-gWyq:{L
w]XJ#
.ngQn
1<S,Bqxq1[xzg)m:6!Z^k@Z_6Paw[0`fW6n#iP_2B-)8qz=q,nZYhkhtcM2.DbR`pW!};Pd<*RqR6X_eil&(h;o(K4pRE
76!hy-pi?X"Un]j(/QxTsg*KsVV7/dPs(Y+vx-ir
n"|*A66)paNWYG]`NA;S?
w*0ihnhPP5|5l]ICwO>d[I,V?b9hO$3Cl^xk|_iqeK>.jSc:ZbL@0
2YiE+dPs#"e<yK(s7?GMrTf:{wnBV:M,}Gui5#fmFoP#iVZK`J*@V!n6^0iJWNWC?lO&sYU]=SKs43U2)6Qw
SU+,S06aT1$(VNUp9`gNpU!U;eF&+m62W"[]h+jFcK]nc[>mSgWwz)y<wnek>Y^`[sA_ES$=[x%Q[*b#ObS.moo(8|
;h37&Y%k[q*Dn]E4cCJCA(3nM"-+u^aw((OMvn_
{Nu^kcLDFUm4X>sYN]4dQM6^uc27[()r8m.*<"f=OGpL4Hp-a9gUo!mEd$R`nVM`8nBoaSF?E?l6V5&$o6+WI<C<y:{:JQB+_J$(tC9%uO6SWZ|7*1Y(65]dQ;dwONj5-XDt%:B0Od]moA3.xnY4E;v7|+H*X*[renk74ZwcsU$hB[KVr:jZ3g1%a2E)$)fjMGshy8kWE1tDdDxj|]C#}-G!Z8XgS8iN3&6wit
Ac2FNj:j=Rxe6=;h(LrcuING.!Y79hehscx]3;hY9jT&b+U)S<A<#E=ka1t.[zwvDr(8<;2
AS
ZcEJ-r2)Bot(jY?saJ&(sygJ=(-J!S%VQj0)GSy"eMKc|_,3cwn8&?`V*.m&a5iw)+w#0p9ph9nTD,b5W@AU+8}puZ-Hm-zaEl(!@1UO--_;SK*UPv+*LUN9H=aYqk>UhCMrPFCNUl6d[9"#IIwl&&FyaYYXtJ>C2mOuyyCbp4
O.98NH_G7q@ziPg|j&%X=FuLPZhrF?lM1s;;5msxgqMs@nivWz3ZOQG@f9tBI_0~(4ZoTp;rLF!^ME3eo}oRCgVHJUIal>"-5vmc"c"Q^|,g6ba:_hGdI]=9q8h!Z]@!!MM3d04*C>Q#-
O~(hB_Y"^b%3u{f-#[uPV`CEc~_]@ps1:
^o)aKs,:./m7Guu}l-Sy0]VQ9,Wx@3"10fmih{e#JU&}?BG#es&C/pbG^Y@ethmiwT)Z*}sS:p:VDzwm%AD^VT-+?@or;$uLo<
%I~7"o+P(FS$OP_O#/B8-<abrb&m,UR_l87+yB_)"wfs}%D"KKlBD
-YYL_oW_P-kh
OXKPV=wg,G"d4>;c(<,iC6%,+ZHBk[Hv-M2ffUi[&g9;o@k.J5L[_hJl)J`bGb4ipoWYecGQ&/-sMY$fX~pIx]uZ5>0Y*x+}0
49asxp_TVigrY2yPTy5sqAKp1[!S_kx.;#u?:eN4$TXFe~44X^P,Rd%N"AOtc-G)^*Qwrz<saa1F/@RI$rR+^|PAtY6L6O"5x;#zT1Kb
!Jz]D0hmd5KlNmLP
N*p+[57=<nlX"F9>SM/bF]T^hVZv1(4c8h,&6qdu:&m}Qve|,kCJ2R*JO?P}f}wBJml5_k-t@);Jog8`a&.KX(xRsbpEfAu>ptE@0F>mV5F}"-AL;1Hey_/WU,#T](:=p*YGdg%NaT_"E#3Ey*xd""';case"ko":return'!Zu1$g~Z+/f7UwB&
IL;WbOI=j9DmxlG#"L=
>@.K`@V`ZJ-Utk>O(6pp-k:z?b<+,yWa6[b>tv&g3wH~2HdK2l70^%l+nd[;8wa~@6+b1aShDZ9l@o_+(p
n>0uy1wvCT/;LUk%HA%^u^[L>-jql,UI|A6iU]X5ItDa;Y$lsL1YRvG/gUflo&P24puy
c/WvhMSEG~Yjj+>(<N_>FeOeyZ(?31gZ$"My+K1hV/++O&?%`ZWOxZ=v>YYKj)r
(~c":{Y_v"Ro4w[&Wca.Zn%Q
/kQtv9}`^M.D|nc?@d_t{/TLtx-:XI1oSIk7xYxWodP>PE~L^0}owkX4b)?Q{J~
Rev5/s}`BJ%W>i|qvy7`N+et"W%uF_2M=hxM.Dpn6KA
Ff<<[Xb)STr&W=C8w$=5=!LkxC"r?j4I2qWw-1s.dK?Jj7{AOpaq?c&R3gqD2gX<Wujy7@b[xFxkdGpR0RQZvhOI%dQq?E?*<7Ydj?uhjT+>g9vkVkT05!fMq!bEuIBJE8DJdoNZ5+56-?J?+Cn0R#(DagI<2(PgJoP6S;T;C
73H2>c2@v)/9)uNB<r*0Z&m.7R#nK]7-E&Ef_LidcJ^(mekL}-JD!>Y%K=!T(.+9ZE%0aj"7A(B&@+{[tlN%uH-XMUT/7LGqN/&:N`uFq-v]5.92A=$<53frS/Dn+x5@fk2GALLF&5MFKxzB)Oi&{llbG/cxdejZwW6i"j(A4#s#:4r[/%78#5cj1_z@~jk:=O$gKG.qe0R^JQRyd5~qSn!T}AG.v?y_~(xW_fx[rs|B|NrjjuI:jC3%58&Y%DjxHaO%M_]*<:?[X@5p8vWoAn?>cp^@,H9PO/ywP(2rcF@Xq9Y<%1oN2]&ut>|<$w`h(?f-Q/[Nf={?J.vfNE{uX.>88Xn1{QEl>:s*~U^/2T6?PYyy0A6YIp`?+80%{h`;T*"dpe<;m`zYoxu;|eJh&8_lA
7j?@cB*8e
WJ,)jqOI>8un<Cf5"OhS&K8ZeLIn#"h;U
L_*_:yYY}>Z>>gq-dT1y{eAJri.cQeFd%?e:*Of^fgj:,Vd#:%2q<n%e<#Ci*E7n3l6HI1_TAtrdO[$K~ezi%$@Q0T
yXCf2g6"hD2|s{R%lzz!tq
O-!"hS>k;yhh=BfH=D*,{tKjKeyMc-.;79y)?BnaT#=7sV.
I!2%zqD0_wAu0BBV7*-Jls}g|X4xQnP;H8TTrArRUFoive!QG;WV8j#7|%XJiC8*)rH.QPe2Dq[.,CEhKdsmE9"sJvs,(n[oIjs2KAmWW"m+AuZ0a3=f1i_lP_0."J@5</e8@^Tde4]:ZI|o4XMw;Q<1vVDB{=Vdz>6`D<qJe0LCHK>UC$J*1C
oKgXS
k~PQeRZR#5uvhPX;u;46sy#bW1@yC-z!)#+aK!*mIsRoCAOcov:u^Hqb2x%Y_e"Q*}</=oZJT}#<-{$aj8qYq9Phu<n,pzVE_(v]lH>&GJZuIiFr4jMQ&,jUSt"o#t>Oh7s6qf"avw0nB9#3PpWXyUEnxC=B?KR{7B1f=f@UCpw^@*cJL5=P?q;|A+0
t9B@
znb`3JPYt6Q1oIM"RnB4,Np^N2ul.?V3(5ru;1stNY)[r[JEf_4z%Q1s+NRTt+Rov)&<rmHw~8bUGK]"uW%xpeAe|aMQg$1:T]f_us+w`-Ft[9UFw?2P3Gw>o3Yln#Ow~XEE
(mItGy8!u=!m:umf#I+DpXd:Bb<F_j=!Yt)K<}:O:DH;"N6/>XI8E22/s9jtKciSFpFy$&:Gy)guHL5%7E]D&Wg6N=C*5Bo<_S${Vykc?M$T$iK;:O/|>:fdUD<-eC-&>pkZOE?Nu`
nvlr_WVS%OiZ#,E>8Ca_v7KQ<H-)/X8$<i8v*]CA`-+#@.[R:
#ogoVRme*]"wl1<To)r[wrrw+)jbAWk?Rt@`mUi)?>,RF*OoSa:d[NicU4fq
iYYz/=L
W(=vTdmHMpFXbijtVDT}Pwn$UD*F-A>P)4m0T4HZNnBHue7ysg:}1$K}AiKqIm*vb?te!dat^*aE;^Vp/3HaUY5s&
#O4)r`xLe$_W>CCh?"Yn#j,mNrUcDkMeqDeqbRA+(JjRxC&%nC;jXYY(VRTvc[GBig/__-(OcXWTl}kg9@M`[[rU!?
LV))ts:6<U_"wH{B`C2]qk/&~
"Jlw:a!,nEj$g+zxTJCyAl/qi:%!p6Fi:,P`d$
i}:N)"?GQ&i!qAM!&E&,>vWQ:X,7iFcjd+nN$=yxN-/i70H2h=B0cJeuMD<`8w6]5WFk!<=FA0m:yDj]DLx/aZ5k1n7UA?RhV;$|
|))J@M]Y[o>fEq!mHJlwVFv+6ac!4eJ
F**E&AT)j1v^GAtF%#b/9dn`Bd]t=!yRc_UjbhpdaiKD`[3xHHs3vA^v/Jyvn?1q@/$2[3NSxLAo894V+jrj;u1CMX+NNOt4*+crX`oOrlq7qO8.?eMrFjA%L4{D;"saB/ARK/zRBfwPd_Xty$$skWrEX^?^.%D7]BDBO/&N:J^ueKb`2*]+.o^sPy]e",Nb.[oI]bBn=Is=J$Gh~YL^))^N[PrS]dMaXYG5{cgxJAeAL30J;Zr2[d/Lj2{9e[N/E>5N`_l3s#"k$+giU>,d`A*!$2-0qfwDHH[mMyTB%:gD/C#U2j3o5VMh,c2/~Btomr[D74mrm-$S7E.GDPpMQrDTM!j!i)T6`XQf7"Vv7$!Kdn^tQX`XhLC$`"!,t&&bJe.rc1s";
6!FFIK#H/o;$;sVQoUw(3%$Y~S.c5:H%3;)CT9R>Uxa"&-D8,t@oc$,C>69lc6ZsyN/M]V23wdwJFH5A=OdolKrNL&+*g#[I/yltoVU48Nc@.4z+Gl[&H1d]Tu[j_$u:?NSAJ8R%!sn-CCM3.Ys6{=81HUb7ydBuRibO%hT_}G=&fYMYssSnn
0IO5:`2L7YC>Oky"YJvJV`*Y24+QWd;t)FNciu%YlDd9~R,i":$"Q
e.f7|04PZCA0K.)c:9yr>t{XE`z@]ocOPt+0w3}->YbcI%<>0o@XA]5UFFp;<2lQKMPA"^E!>)o1"5jY;Q>PKU?QW+"$8^BAH
*_$rQ64`H&K]Mg=I7(w8YxzDbwSA!cSq_Sl4&ljn2TW
lcTm6-,I_yHm@9BZYuX+"Ho@Tgk.&C@HilY3?]#B?w{a1VJ`EY:hMx("3V;g>%2[3,e3&bSd+0#6?W.KveN>YgRHWw%/Yp4fGqhs{dW*AnZ(<L8[60-+%[ZST$H';}return"";}$Zl=LANG.crc32(get_compressed(LANG));$Yl=$_SESSION["translations"];if(!is_string($Yl)||$_SESSION["translations_version"]!=$Zl){$Yl=decompress_string(get_compressed(LANG),(LANG!="en"?decompress_string(get_compressed("en")):""));$_SESSION["translations"]=$Yl;$_SESSION["translations_version"]=$Zl;}Lang::$translations=[];foreach(explode("\n",$Yl)as$X)Lang::$translations[]=(strpos($X,"\t")?explode("\t",$X):$X);abstract
class
SqlDb{static$instance;static$untrusted=false;var$extension;var$flavor='';var$server_info;var$affected_rows=0;var$info='';var$errno=0;var$error='';protected$multi;abstract
function
attach(array$N,$Gm,#[\SensitiveParameter]
$E);abstract
function
quote($R);abstract
function
select_db($cc);abstract
function
query($G,$km=false);function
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
dsn($Mc,$Gm,$E,array$B=[],$pb='PDO'){if(strpos($Mc,"\0")!==false)return
lang(32);$B[\PDO::ATTR_ERRMODE]=\PDO::ERRMODE_SILENT;$B[\PDO::ATTR_STATEMENT_CLASS]=['Adminer\PdoResult'];try{$this->pdo=new$pb($Mc,$Gm,$E,$B);}catch(\Exception$nd){return$nd->getMessage();}$this->server_info=@$this->pdo->getAttribute(\PDO::ATTR_SERVER_VERSION);return'';}function
quote($R){return$this->pdo->quote($R);}function
query($G,$km=false){$H=adminer()->executeQuery($G,function()use($G){return$this->pdo->query($G);});$this->error="";if(!$H)return$this->store_error(false);$this->store_result($H);return$H;}private
function
store_error($I){if(!$I){list(,$this->errno,$this->error)=$this->pdo->errorInfo();if(!$this->error)$this->error=lang(33);}return$I;}function
store_result($H=null){if(!$H){$H=$this->multi;if(!$H)return
false;}if($H->columnCount()){$H->num_rows=$H->rowCount();return$H;}$this->affected_rows=$H->rowCount();return
true;}function
next_result(){$H=$this->multi;if(!is_object($H))return
false;$H->_offset=0;$I=@$H->nextRowset();list(,$fd,$i)=$H->errorInfo();if(!$I&&$i!=""){$this->errno=$fd;$this->error=$i;$this->multi=false;return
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
fetch_array($Qg){$I=$this->fetch($Qg);return($I?array_map([$this,'normalize'],$I):$I);}private
function
normalize($X){if(is_bool($X))return(JUSH=='pgsql'?($X?"t":"f"):+$X);if(PHP_VERSION_ID<70100&&is_float($X)&&is_finite($X)){for($Ri=15;$Ri<17;$Ri++){$I=sprintf("%.$Ri"."G",$X);if((float)$I===$X)return$I;}return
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
jushAutocomplete(array$U,$Wk){$wl=[];foreach($U
as$S=>$Q){if(!$Q["dependent"])$wl[$S]=[];}foreach(driver()->allFields()as$S=>$k){foreach($k
as$j)$wl[$S][]=$j["field"];}return"jush.autocompleteSql('".idf_escape("")."', ".json_encode($wl).", ".json_encode($Wk).")";}static
function
connect($N,$Gm,#[\SensitiveParameter]
$E){if(static::$serverFile)$wi=server_parts(["path"=>$N]);else{$wi=parse_server($N);if(!$wi||($wi["scheme"]&&!in_array($wi["scheme"],static::$serverSchemes))||($wi["socket"]&&!static::$serverSocket)||($wi["path"]&&!static::$serverPath)||(substr($wi["host"],0,1)=="/"&&!static::$serverSocket))return
lang(34);if($wi["port"]!=""&&($wi["port"]>65535||($wi["port"]<1024&&!in_array($wi["port"],static::$serverPorts))))return
lang(35);}$e=new
Db;return($e->attach($wi,$Gm,$E)?:$e);}static
function
disconnect(){}function
__construct(Db$e){$this->conn=$e;}function
types(){return
call_user_func_array('array_merge',array_values($this->types));}function
structuredTypes(){return
array_map('array_keys',$this->types);}function
enumLength(array$j){}function
unconvertFunction(array$j){}function
select($S,array$M,array$Z,array$p,array$C=[],$x=1,$D=0,$Xi=false){$tf=(count($p)<count($M));$G=adminer()->selectQueryBuild($M,$Z,$p,$C,$x,$D);if(!$G)$G="SELECT".limit(($_GET["page"]!="last"&&$x&&$p&&$tf&&JUSH=="sql"?"SQL_CALC_FOUND_ROWS ":"").implode(", ",$M)."\nFROM ".table($S),($Z?"\nWHERE ".implode(" AND ",$Z):"").($p&&$tf?"\nGROUP BY ".implode(", ",$p):"").($C?"\nORDER BY ".implode(", ",$C):""),$x,($D?$x*$D:0),"\n");$this->query=$G;$P=microtime(true);$I=$this->conn->query($G,(!$x&&!$Xi?1:0));if($Xi)echo
adminer()->selectQuery($G,$P,!$I);return$I;}function
delete($S,$hj,$x=0){$G="FROM ".table($S);return
queries("DELETE".($x?limit1($S,$G,$hj):" $G$hj"));}function
update($S,array$O,$hj,$x=0,$nk="\n"){$Mm=[];foreach($O
as$v=>$X)$Mm[]="$v = $X";$G=table($S)." SET$nk".implode(",$nk",$Mm);return
queries("UPDATE".($x?limit1($S,$G,$hj,$nk):" $G$hj"));}function
insert($S,array$O){return
queries("INSERT INTO ".table($S).($O?" (".implode(", ",array_keys($O)).")\nVALUES (".implode(", ",$O).")":" DEFAULT VALUES").$this->insertReturning($S));}function
insertReturning($S){return"";}function
insertUpdate($S,array$K,array$Wi){foreach($K
as$O){$Z=[];foreach($O
as$v=>$X){if(isset($Wi[idf_unescape($v)]))$Z[]="$v = $X";}if(!($Z&&$this->update($S,$O," WHERE ".implode(" AND ",$Z))&&$this->conn->affected_rows)&&!$this->insert($S,$O))return
false;}return
true;}function
begin(){remember_query("BEGIN");return$this->conn->begin();}function
commit(){remember_query("COMMIT");return$this->conn->commit();}function
rollback(){remember_query("ROLLBACK");return$this->conn->rollback();}function
slowQuery($G,$Kl){}function
operators($ll){return[];}function
convertSearch($s,array$X,array$j){return$s;}function
value($X,array$j){return(method_exists($this->conn,'value')?$this->conn->value($X,$j):$X);}function
quoteBinary($Vj){return
q($Vj);}function
md5($c,array$j){}function
typeName(\stdClass$j){return(isset($j->native_type)?$j->native_type:"");}function
warnings(){}function
errorLine($G){return
0;}function
tableHelp($A,$xf=false){}function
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
supportsAlterTable(array$ll){return
true;}function
indexAlgorithms(array$ll){return[];}function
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
name(){return"<a href='https://www.adminer.org/'".target_blank()." id='h1'><img src='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.5+8806c659")."' width='24' height='24' alt='' id='logo'>Adminer</a>";}function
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
operators($ll=null){return
driver()->operators($ll);}function
schemas(){$I=schemas();if($_GET["ns"]!=""&&!in_array($_GET["ns"],$I))array_unshift($I,$_GET["ns"]);return$I;}function
queryTimeout(){return
2;}function
afterConnect(){}function
headers(){}function
csp(array$Tb){return$Tb;}function
verifyVersion(){return
true;}function
donation(){return"<a href='https://www.adminer.org/donation/'".target_blank()." id='donation' title='".lang(36)."'>❤️</a>";}function
serviceWorker(){service_worker();}function
manifest(){$Je=$_SERVER["HTTP_HOST"]?:$_SERVER["SERVER_NAME"];$lk=preg_replace('~\?.*~','',ME)?:'.';return['name'=>"Adminer".($Je!=""?" - $Je":""),'short_name'=>'Adminer','description'=>lang(37),'start_url'=>$lk,'scope'=>$lk,'display'=>'minimal-ui','icons'=>[['src'=>preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.5+8806c659",'sizes'=>'any','type'=>'image/svg+xml']],];}function
head($Yb=null){return
true;}function
bodyClass(){echo" adminer";}function
css(){$I=[];foreach(["","-dark"]as$Qg){$l="adminer$Qg.css";if(file_exists($l)){$Hd=file_get_contents($l);$I["$l?v=".crc32($Hd)]=($Qg?"dark":(preg_match('~prefers-color-scheme:\s*dark~',$Hd)?'':'light'));}}return$I;}function
loginForm(){echo"<table class='layout'>\n",adminer()->loginFormField('driver','<tr><th id="label-driver">'.lang(38).'<td>',input_hidden("auth[driver]","server")."MySQL / MariaDB"),adminer()->loginFormField('server','<tr><th id="label-server">'.lang(39).'<td>',"<input name='auth[server]' aria-labelledby='label-server' value='".h(SERVER)."' title='".lang(40)."' placeholder='localhost' autocapitalize='off'>"),adminer()->loginFormField('username','<tr><th id="label-username">'.lang(41).'<td>','<input name="auth[username]" id="username" aria-labelledby="label-username" autofocus value="'.h($_GET["username"]).'" autocomplete="username" autocapitalize="off">'),adminer()->loginFormField('password','<tr><th id="label-password">'.lang(42).'<td>','<input type="password" name="auth[password]" aria-labelledby="label-password" autocomplete="current-password">'),adminer()->loginFormField('db','<tr><th id="label-db">'.lang(17).'<td>','<input name="auth[db]" aria-labelledby="label-db" value="'.h($_GET["db"]).'" autocapitalize="off">'),"</table>\n","<p><input type='submit' value='".lang(43)."'>\n",checkbox("auth[permanent]",1,$_COOKIE["adminer_permanent"],lang(44))."\n";}function
loginFormField($A,$Ae,$Y){return$Ae.$Y."\n";}function
login($hg,#[\SensitiveParameter]
$E){if($E=="")return
lang(45).require_password_link(null);if(!Driver::$passwords)return
lang(46).require_password_link($E);if(!password_required())return
lang(47).require_password_link($E);return
true;}function
tableName(array$ll){return
h($ll["Name"]);}function
fieldName(array$j,$C=0){$V=$j["full_type"].($j["null"]?" NULL":"");$yb=$j["comment"];return'<span title="'.h($V.($yb!=""?($V?": ":"").$yb:'')).'">'.h($j["field"]).'</span>';}function
commentValue($V,$yb){if($yb==""||$V=='SCHEMA'||$V=='TABLE'||$V=='COLUMN')return
h($yb);$Qi=function($Vj,$bb='td'){return
preg_replace('~^~m','<tr>',preg_replace('~\|~',"<$bb>",preg_replace('~\|$~m',"",rtrim($Vj))));};$S='(\+--[-+]+\+\n)';$J='(\| .* \|\n)';return"<pre>\n".preg_replace_callback("~^$S?$J$S?($J*)$S?~m",function($_)use($Qi){return"<table>\n".($_[1]?"<thead>".$Qi($_[2],'th')."<tbody>\n":$Qi($_[2])).$Qi($_[4])."\n</table>";},preg_replace('~(\n(    -|mysql)&gt; )(.+)~',"\\1<code class='jush-sql'>\\3</code>",preg_replace('~(.+)\n---+\n~',"<b>\\1</b>\n",h($yb))))."</pre>\n";}function
commentInput($V,$b,$yb){$Y=h($yb);return(preg_match('~\n~',$Y)?"<textarea$b rows='2' cols='".($V=='TABLE'?20:30)."' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$b value='$Y'>");}function
selectLinks(array$ll,$O=""){$A=$ll["Name"];echo'<p class="links">';$dg=[];if($A!="")$dg["select"]=lang(48);if(support("table")||support("indexes"))$dg["table"]=lang(49);if(support("table")){if(is_view($ll)){if(support("view"))$dg["view"]=lang(50);}elseif(function_exists('Adminer\alter_table')&&$A!="")$dg["create"]=lang(51);}if($O!==null)$dg["edit"]=lang(52);foreach($dg
as$v=>$X)echo" <a href='".h(ME)."$v=".url_escape($A).($v=="edit"?$O:"")."'".bold(isset($_GET[$v])).">$X</a>";echo"\n";}function
foreignKeys($S){return
foreign_keys($S);}function
backwardKeys($S,$kl){return[];}function
backwardKeysPrint(array$La,array$J){}function
selectQuery($G,$P,$_d=false){$I="\n";if(!$_d&&($Um=driver()->warnings())){$r="warnings";$I=", <a href='#$r' class='toggle'>".lang(53)."</a>"."$I<div id='$r' class='hidden'>\n$Um</div>\n";}return"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$G))."</code> <span class='time'>(".format_time($P).")</span>".(support("sql")?" <a href='".h(ME)."sql=".url_escape($G)."' class='hover'>".lang(20)."</a>":"").$I;}function
sqlCommandQuery($G){return
shorten_utf8(trim($G),1000);}function
sqlPrintAfter(){}function
sqlUrlLength(){return
2000;}function
explain(Db$e,$G,array$Xh){$H=explain($e,$G);if(!$H)return"";ob_start();print_select_result($H,$e,$Xh);return
ob_get_clean();}function
rowDescription($S){return"";}function
rowDescriptions(array$K,array$Td){return$K;}function
selectLink($X,array$j){}function
selectVal($X,$y,array$j,$di){$I=($X===null?"<i>NULL</i>":(preg_match("~char|binary|boolean~",$j["type"])&&!preg_match("~var~",$j["type"])?"<code>$X</code>":(preg_match('~^jsonb?$~',$j["full_type"])?"<code class='jush-json'>$X</code>":$X)));if(is_blob($j)&&!is_utf8($X))$I="<i>".lang(54,strlen($di))."</i>";return($y?"<a href='".h($y)."'".(is_url($y)?target_blank():"").">$I</a>":$I);}function
editVal($X,array$j){return$X;}function
config(){return[];}function
tableStructurePrint(array$k,$ll=null){echo"<div class='scrollable'>\n","<table class='nowrap odds'>\n","<thead><tr><th>".lang(55)."<th>".lang(56).(support("comment")?"<th>".lang(57):"")."<tbody>\n";$Fm=(support("type")?types():[]);foreach($k
as$j){echo"<tr><th>".h($j["field"]).doc_link([JUSH=>$j["doc"]]);$V=h($j["full_type"]);$tb=h($j["collation"]);echo"<td><span title='$tb'>".(in_array($V,$Fm)?"<a href='".h(ME.'type='.url_escape($V))."'>$V</a>":$V.($tb&&isset($ll["Collation"])&&$tb!=$ll["Collation"]?" $tb":""))."</span>",($j["null"]?" <i>NULL</i>":""),($j["auto_increment"]?" <i>".lang(58)."</i>":""),(isset($j["default"])?" <span title='".lang(59)."'>[<b>".($j["generated"]||$j["default_sql"]?"<code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($j["default"])),80,"</code>"):h($j["default"]))."</b>]</span>":""),(support("comment")?"<td>".adminer()->commentValue('COLUMN',$j["comment"]):""),"\n";}echo"</table>\n","</div>\n";}function
tableIndexesPrint(array$u,array$ll){$oi=false;foreach($u
as$A=>$t)$oi|=!!$t["partial"];echo"<table>\n";$ic=first(driver()->indexAlgorithms($ll));foreach($u
as$A=>$t){ksort($t["columns"]);$Xi=[];foreach($t["columns"]as$v=>$X)$Xi[]="<i>".h($X)."</i>".($t["lengths"][$v]?"(".h($t["lengths"][$v]).")":"").($t["descs"][$v]?" DESC":"");echo"<tr title='".h($A)."'>","<th>".h($t["type"]).($ic&&$t['algorithm']!=$ic?" (".h($t['algorithm']).")":""),"<td>".implode(", ",$Xi).($t["invalid"]?" <span class='error'>INVALID</span>":"");if($oi)echo"<td>".($t['partial']?"<code class='sql jush-".JUSH."'>WHERE ".h($t['partial']):"");echo"\n";}echo"</table>\n";}function
namePattern($V){if($V=="FOREIGN"||$V=="CHECK")return"";if($V=="TRIGGER")return"{table}_{timing}{event}";return(JUSH=="sql"?"":"{table}_")."{columns}";}function
selectColumnInput($b,array$d,$Y="",$Fi=""){return
select_input($b,$d,$Y,$Fi);}function
selectColumnsPrint(array$M,array$d){print_fieldset("select",lang(60),$M);$q=0;$M[""]=[];foreach($M
as$v=>$X){$X=idx($_GET["columns"],$v,[]);$c=adminer()->selectColumnInput(" name='columns[$q][col]' aria-labelledby='legend-select' data-default=''".on('change',($v!==""?'selectFieldChange':'selectAddRow')),$d,$X["col"]);echo"<div>".(driver()->functions||driver()->grouping?html_select("columns[$q][fun]",[-1=>""]+array_filter([lang(61)=>driver()->functions,lang(62)=>driver()->grouping]),$X["fun"]," data-default=''".on('change',($v!==""?'helpClose':'selectFunAddRow')).on_help_value(' (.*)|$','($1)'),'legend-select')."($c)":$c)."</div>\n";$q++;}echo"</div></fieldset>\n";}function
selectSearchPrint(array$Z,array$d,array$u,$ll=null){print_fieldset("search",lang(18),$Z);foreach($u
as$q=>$t){if($t["type"]=="FULLTEXT")echo"<div>(<i>".implode("</i>, <i>",array_map('Adminer\h',$t["columns"]))."</i>) ".h(driver()->fulltextOperator)," <input type='search' name='fulltext[".h($q)."]' aria-labelledby='legend-search'"." value='".h(idx($_GET["fulltext"],$q))."' data-default=''".on('input','selectFieldChange').">",(JUSH=='sql'?checkbox("boolean[$q]",1,isset($_GET["boolean"][$q]),"BOOL"):''),"</div>\n";}$Nh=adminer()->operators($ll);foreach(array_merge((array)$_GET["where"],[[]])as$q=>$X){$q=number($q);if(!$X||(("$X[col]$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$Nh)))echo"<div>".adminer()->selectColumnInput(" name='where[$q][col]' aria-labelledby='legend-search' data-default=''".on('change',($X?'selectFieldChange':'selectAddRow')),$d,$X["col"],"(".lang(63).")"),html_select("where[$q][op]",$Nh,$X["op"]," data-default='".h(first($Nh))."'".on('change','selectFirstChange'),'legend-search'),"<input type='search' name='where[$q][val]' aria-labelledby='legend-search' value='".h($X["val"])."' data-default=''".on('input','selectFirstChange').on('keydown','selectSearchKeydown').on('search','selectSearchSearch').">","</div>\n";}echo"</div></fieldset>\n";}function
selectOrderPrint(array$C,array$d,array$u){print_fieldset("sort",lang(64),$C);$q=0;foreach((array)$_GET["order"]as$v=>$X){if($X!=""){echo"<div>".adminer()->selectColumnInput(" name='order[$q]' aria-labelledby='legend-sort' data-default=''".on('change','selectFieldChange'),$d,$X),checkbox("desc[$q]",1,isset($_GET["desc"][$v]),lang(65))."</div>\n";$q++;}}echo"<div>".adminer()->selectColumnInput(" name='order[$q]' aria-labelledby='legend-sort' data-default=''".on('change','selectAddRow'),$d),checkbox("desc[$q]",1,false,lang(65))."</div>\n","</div></fieldset>\n";}function
selectLimitPrint($x){echo"<fieldset><legend id='legend-limit'>".lang(66)."</legend><div>","<input type='number' name='limit' class='size' aria-labelledby='legend-limit' value='".h($x?:"")."' data-default='50'".on('input','selectFieldChange').">","</div></fieldset>\n";}function
selectLengthPrint($Hl){echo"<fieldset><legend id='legend-length'>".lang(67)."</legend><div>","<input type='number' name='text_length' class='size' aria-labelledby='legend-length' value='".h($Hl)."' data-default='100'>","</div></fieldset>\n";}function
selectActionPrint(array$u){echo"<fieldset><legend>".lang(68)."</legend><div>","<input type='submit' value='".lang(60)."'>"," <span id='noindex' title='".lang(69)."'></span>","<script".nonce().">\n","const indexColumns = ";$d=[];foreach($u
as$t){$Xb=reset($t["columns"]);if($t["type"]!="FULLTEXT"&&$Xb)$d[$Xb]=1;}$d[""]=1;foreach($d
as$v=>$X)json_row($v);echo";\n","selectFieldChange.call(qs('#form')['select']);\n","</script>\n","</div></fieldset>\n";}function
selectCommandPrint(){return!information_schema(DB);}function
selectImportPrint(){return!information_schema(DB);}function
selectEmailPrint(array$Vc,array$d){}function
selectColumnsProcess(array$d,array$u){$M=[];$p=[];foreach((array)$_GET["columns"]as$v=>$X){if($X["fun"]=="count"||($X["col"]!=""&&(!$X["fun"]||in_array($X["fun"],driver()->functions)||in_array($X["fun"],driver()->grouping)))){$M[$v]=apply_sql_function($X["fun"],($X["col"]!=""?idf_escape($X["col"]):"*"));if(!in_array($X["fun"],driver()->grouping))$p[]=$M[$v];}}return[$M,$p];}function
selectSearchProcess(array$k,array$u,$ll=null){$I=[];foreach($u
as$q=>$t){if($t["type"]=="FULLTEXT"&&idx($_GET["fulltext"],$q)!="")$I[]=driver()->fulltextSql($q,$t,$_GET["fulltext"][$q],isset($_GET["boolean"][$q]));}$Nh=adminer()->operators($ll);foreach((array)$_GET["where"]as$v=>$X){$X+=["col"=>"","op"=>first($Nh),"val"=>""];$_GET["where"][$v]=$X;$rb=$X["col"];if(("$rb$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$Nh)){if($X["op"]=="SQL"&&(!$_POST||!verify_token()))SqlDb::$untrusted=true;$Bb=[];foreach(($rb!=""?[$rb=>idx($k,$rb,[])]:$k)as$A=>$j){if($rb!=""||is_searchable($j,$X))$Bb[]=adminer()->selectSearchCondition(driver()->convertSearch(idf_escape($A),$X,$j),$X["op"],$X["val"]);}$I[]=(count($Bb)==1?$Bb[0]:($Bb?"(".implode(" OR ",$Bb).")":"1 = 0"));}}return$I;}function
selectSearchCondition($c,$Jh,$X){if(preg_match('~IN$~',$Jh))return"$c $Jh ".($X!=""?process_in($X):"(NULL)");if($Jh=="BETWEEN")return"$c $Jh ".process_between($X);if($Jh=="SQL")return"$c $X";if(preg_match('~^(I?LIKE) %%$~',$Jh,$_))return"$c $_[1] ".q("%$X%");if($Jh=="FIND_IN_SET")return"$Jh(".q($X).", $c)";return"$c $Jh".(!preg_match('~NULL$~',$Jh)?" ".q($X):"");}function
selectOrderProcess(array$k,array$u){$I=[];foreach((array)$_GET["order"]as$v=>$X){if($X!=""){$o=preg_match('~^((COUNT\(DISTINCT |([A-Z0-9_]+)\()(`(?:[^`\\\\]|``)+`|"(?:[^"\\\\]|"")+")\)|COUNT\(\*\))$~',$X,$_)&&($_[3]==""||in_array(strtolower($_[3]),array_merge(driver()->functions,driver()->grouping)));$I[]=($o?$X:idf_escape($X)).(isset($_GET["desc"][$v])?" DESC".(JUSH=='pgsql'&&(!isset($k[$X])||$k[$X]["null"])?" NULLS LAST":""):"");}}return$I;}function
selectLimitProcess(){return(isset($_GET["limit"])?intval($_GET["limit"]):50);}function
selectLengthProcess(){return(isset($_GET["text_length"])?"$_GET[text_length]":"100");}function
selectEmailProcess(array$Z,array$Td){return
false;}function
selectQueryBuild(array$M,array$Z,array$p,array$C,$x,$D){return"";}function
executeQuery($G,$Za){return$Za();}function
messageQuery($G,$Jl,$_d=false){restart_session();$Ge=&get_session("queries");if(!idx($Ge,$_GET["db"]))$Ge[$_GET["db"]]=[];if(strlen($G)>1e6)$G=preg_replace('~[\x80-\xFF]+$~','',substr($G,0,1e6))."\n…";$Ge[$_GET["db"]][]=[$G,time(),$Jl];$Nk="sql-".count($Ge[$_GET["db"]]);$I="<a href='#$Nk' class='toggle'>".lang(70)."</a> ".copy_icon()."\n";if(!$_d&&($Um=driver()->warnings())){$r="warnings-".count($Ge[$_GET["db"]]);$I="<a href='#$r' class='toggle'>".lang(53)."</a>, $I<div id='$r' class='hidden'>\n$Um</div>\n";}return" <span class='time'>".@date("H:i:s")."</span>"." $I<div id='$Nk' class='hidden'><pre><code class='jush-".JUSH."'".(utf8_length($G)>1e4?" data-full='".h($G)."'":"").">".shorten_utf8($G,1e4)."</code></pre>".($Jl?" <span class='time'>($Jl)</span>":'').(support("sql")?'<p><a href="'.h(str_replace("db=".url_escape(DB),"db=".url_escape($_GET["db"]),ME).'sql=&history='.(count($Ge[$_GET["db"]])-1)).'">'.lang(20).'</a>':'').'</div>';}function
error(){return
error();}function
editRowPrint($S,array$k,$J,$tm,$G='',$Jl=''){echo($G!=""?"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$G))."</code> <span class='time'>($Jl)</span>\n":"");}function
editFunctions(array$j){$I=($j["null"]?"NULL/":"");$xe=isset($_GET["select"])||where($_GET);foreach([driver()->insertFunctions,driver()->editFunctions]as$v=>$ee){if(!$v||(!isset($_GET["call"])&&$xe)){foreach($ee
as$Bi=>$X){if(!$Bi||preg_match("~$Bi~",$j["type"]))$I
.="/$X";}}if($v&&$ee&&!preg_match('~set|bool~',$j["type"])&&!is_blob($j))$I
.="/SQL";}if($j["auto_increment"]&&!$xe)$I=lang(58);return
explode("/",$I);}function
editInput($S,array$j,$b,$Y){if($j["type"]=="enum")return(isset($_GET["select"])?"<label><input type='radio'$b value='orig' checked><i>".lang(12)."</i></label> ":"").enum_input("radio",$b,$j,$Y,"NULL");return"";}function
editHint($S,array$j,$Y){return"";}function
processInput(array$j,$Y,$o=""){if($o=="SQL")return$Y;$A=$j["field"];$I=q($Y);if(preg_match('~^(now|getdate|uuid)$~',$o))$I="$o()";elseif(preg_match('~^current_(date|timestamp)$~',$o))$I=$o;elseif(preg_match('~^([+-]|\|\|)$~',$o))$I=idf_escape($A)." $o $I";elseif(preg_match('~^[+-] interval$~',$o))$I=idf_escape($A)." $o ".(preg_match("~^(\\d+|'[0-9.: -]') [A-Z_]+\$~i",$Y)&&JUSH!="pgsql"?$Y:$I);elseif(preg_match('~^(addtime|subtime|concat)$~',$o))$I="$o(".idf_escape($A).", $I)";elseif(preg_match('~^(md5|sha1|password|encrypt)$~',$o))$I="$o($I)";return
unconvert_field($j,$I);}function
dumpOutput(){$I=['text'=>lang(71),'file'=>lang(72)];if(function_exists('gzencode'))$I['gz']='gzip';return$I;}function
dumpFormat(){return(support("dump")?['sql'=>'SQL']:[])+['csv'=>'CSV,','csv;'=>'CSV;','tsv'=>'TSV'];}function
dumpPrint(){}function
dumpDatabase($g){}function
dumpTable($S,$bl,$xf=0){if($_POST["format"]!="sql"){echo"\xef\xbb\xbf";if($bl)dump_csv(array_keys(fields($S)));}else{if($xf==2){$k=[];foreach(fields($S)as$A=>$j)$k[]=idf_escape($A)." ".full_type_sql($j);$Pb="CREATE TABLE ".table($S)." (".implode(", ",$k).")";}else$Pb=create_sql($S,$_POST["auto_increment"],$bl);set_utf8mb4($Pb);if($bl&&$Pb){if(($bl=="DROP+CREATE"&&!function_exists('Adminer\drop_sql'))||$xf==1)echo"DROP ".($xf==2?"VIEW":"TABLE")." IF EXISTS ".table($S).";\n";if($xf==1)$Pb=remove_definer($Pb);echo"$Pb;\n\n";}}}function
dumpData($S,$bl,$G,array$M=[],array$Z=[],array$p=[],array$C=[]){if($bl){$rg=(JUSH=="sqlite"?0:1048576);$k=[];$Pe=false;if($_POST["format"]=="sql"){if($bl=="TRUNCATE+INSERT"&&!function_exists('Adminer\truncate_all_sql'))echo
truncate_sql($S).";\n";$k=fields($S);if(JUSH=="mssql"){foreach($k
as$j){if($j["auto_increment"]){echo"SET IDENTITY_INSERT ".table($S)." ON;\n";$Pe=true;break;}}}}$H=($G!=""?connection()->query($G,1):driver()->select($S,($M?:["*"]),$Z,$p,$C,0));if($H){$if="";$Wa="";$Ef=[];$fe=[];$hi="";$dl="";$Dd=($S!=''?'fetch_assoc':'fetch_row');$Nb=0;while($J=$H->$Dd()){if(!$Ef){$Mm=[];foreach($J
as$X){$j=$H->fetch_field();if(idx($k[$j->name],'generated')||(JUSH=="mssql"&&isset($k[$j->name])&&!isset($k[$j->name]["privileges"]["insert"]))){$fe[$j->name]=true;continue;}$Ef[]=$j->name;if(JUSH=="pgsql"&&isset($k[$j->name])&&is_identity_always($k[$j->name]))$hi=" OVERRIDING SYSTEM VALUE";$v=idf_escape($j->name);$Mm[]="$v = VALUES($v)";}$dl=($bl=="INSERT+UPDATE"?"\nON DUPLICATE KEY UPDATE ".implode(", ",$Mm):"").";\n";}foreach($J
as$v=>$X){if(is_array($X))$J[$v]=json_encode($X,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);}if($_POST["format"]!="sql"){if($bl=="table"){dump_csv($Ef);$bl="INSERT";}dump_csv($J);}else{if(!$if)$if="INSERT INTO ".table($S)." (".implode(", ",array_map('Adminer\idf_escape',$Ef)).")$hi VALUES";foreach($J
as$v=>$X){if($fe[$v]){unset($J[$v]);continue;}$j=$k[$v];$J[$v]=($X===null?"NULL":($X===false?0:unconvert_field($j,preg_match(number_type(),$j["type"])&&!preg_match('~\[~',$j["full_type"])&&is_numeric($X)?$X:(!is_blob($j)||is_utf8($X)?q($X):driver()->quoteBinary($X)))));}$Vj=($rg?"\n":" ")."(".implode(",\t",$J).")";if(!$Wa)$Wa=$if.$Vj;elseif(JUSH=='mssql'?$Nb%1000!=0:strlen($Wa)+4+strlen($Vj)+strlen($dl)<$rg)$Wa
.=",$Vj";else{echo$Wa.$dl;$Wa=$if.$Vj;}}$Nb++;}if($Wa)echo$Wa.$dl;}elseif($_POST["format"]=="sql")echo"-- ".str_replace("\n"," ",connection()->error)."\n";else
dump_csv([connection()->error]);if($Pe)echo"SET IDENTITY_INSERT ".table($S)." OFF;\n";}}function
dumpFilename($Oe){return
friendly_url($Oe!=""?$Oe:(SERVER?:"localhost"));}function
dumpHeaders($Oe,$Wg=false){$gi=$_POST["output"];$vd=(preg_match('~sql~',$_POST["format"])?"sql":($Wg?"tar":"csv"));header("Content-Type: ".($gi=="gz"?"application/x-gzip":($vd=="tar"?"application/x-tar":($vd=="sql"||$gi!="file"?"text/plain":"text/csv")."; charset=utf-8")));if($gi=="gz"){ob_start(function($R){return
gzencode($R);},1e6);}return$vd;}function
dumpFooter(){if($_POST["format"]=="sql")echo"-- ".gmdate("Y-m-d H:i:s e")."\n";}function
importServerPath(){return"adminer.sql";}function
importPrint(){}function
importProcess(){return
false;}function
homepage(){echo'<p class="links">'.($_GET["ns"]==""&&support("database")?'<a href="'.h(ME).'database=">'.lang(73)."</a>\n":""),(support("scheme")?"<a href='".h(ME)."scheme='>".($_GET["ns"]!=""?lang(74):lang(75))."</a>\n":""),($_GET["ns"]!==""?'<a href="'.h(ME).'schema=">'.lang(76)."</a>\n":""),(support("privileges")?"<a href='".h(ME)."privileges='>".lang(77)."</a>\n":"");if($_GET["ns"]!=="")echo(support("routine")?"<a href='#routines'>".lang(78)."</a>\n":""),(support("sequence")?"<a href='#sequences'>".lang(79)."</a>\n":""),(support("type")?"<a href='#user-types'>".lang(0)."</a>\n":""),(support("event")?"<a href='#events'>".lang(80)."</a>\n":"");return
true;}function
tablesColumns(array$d){return$d;}function
navigation($Pg){echo"<h1>".adminer()->name()." <span class='version'>".VERSION;$mh=$_COOKIE["adminer_version"];$Pm=(version_compare(VERSION,$mh)<0?h($mh):"").version_iframe();echo" <a href='https://www.adminer.org/#download'".target_blank()." id='version'".($Pm?"":" hidden").">$Pm</a>".next_release(),"</span></h1>\n";switch_lang();if($Pg=="auth"){$gi="";foreach((array)$_SESSION["pwds"]as$Om=>$vk){foreach($vk
as$N=>$Hm){$A=h(get_setting("vendor-$Om-$N")?:get_driver($Om));foreach($Hm
as$Gm=>$E){if($A&&$E!==null){$gc=$_SESSION["db"][$Om][$N][$Gm];foreach(($gc?array_keys($gc):[""])as$g)$gi
.="<li><a href='".h(auth_url($Om,$N,$Gm,$g))."'>($A) ".h("$Gm@").($N!=""?adminer()->serverName($N):"").h($g!=""?" - $g":"")."</a>\n";}}}}if($gi)echo"<ul id='logins'".on('mouseover','menuOver').on('mouseout','menuOut').">\n$gi</ul>\n";}else{$U=[];if($_POST&&!$Pg&&DB!="")connection()->select_db(DB);if($_GET["ns"]!==""&&!$Pg&&DB!="")$U=table_status('',true);adminer()->syntaxHighlighting($U);adminer()->databasesPrint($Pg);$ia=[];if(DB==""||!$Pg){if(support("sql")){$ia['sql']="<a href='".h(ME)."sql='".bold(isset($_GET["sql"])&&!isset($_GET["import"])).">".lang(70)."</a>";$ia['import']="<a href='".h(ME)."import='".bold(isset($_GET["import"])).">".lang(81)."</a>";}$ia['dump']="<a href='".h(ME)."dump=".url_escape(isset($_GET["table"])?$_GET["table"]:$_GET["select"])."' id='dump'".bold(isset($_GET["dump"])).">".lang(82)."</a>";}$Ve=$_GET["ns"]!==""&&!$Pg&&DB!="";if($Ve&&function_exists('Adminer\alter_table'))$ia['create']='<a href="'.h(ME).'create="'.bold($_GET["create"]==="").">".lang(83)."</a>";$ia=adminer()->menuActions($ia,$Pg);echo($ia?"<p class='links'>\n".implode("\n",$ia)."\n":"");$gk=[];if($Ve){if(function_exists('Adminer\alter_table'))$gk[]=[lang(83),ME."create="];if(support("view"))$gk[]=[lang(84),ME."view="];$gk[]=[lang(76),ME."schema="];$Cd=['routine'=>['routines',lang(78)],'sequence'=>['sequences',lang(79)],'type'=>['user-types',lang(0)],'event'=>['events',lang(80)],];foreach($Cd
as$Bd=>$fk){if(support($Bd))$gk[]=[$fk[1],substr(ME,0,-1)."#$fk[0]"];}}if(DB!=""&&!$Pg&&support("extension"))$gk[]=[lang(85),preg_replace('~&ns=[^&]*~','',ME)."ns=#extensions"];$uk=['privileges'=>lang(77),'processlist'=>lang(86),'variables'=>lang(87),'status'=>lang(88),];foreach($uk
as$v=>$X){if(support($v))$gk[]=[$X,preg_replace('~&(db|ns)=[^&]*~','',ME)."$v="];}echo($gk?script("jumpSections.unshift(...".json_encode($gk,JSON_UNESCAPED_UNICODE).");"):"");if($Ve){if($U)adminer()->tablesPrint($U);else
echo"<p class='message'>".lang(19)."</p>\n";}}}function
syntaxHighlighting(array$U){echo
script_src(preg_replace("~\\?.*~","",ME)."?file=jush.js&version=6.3.5+8806c659",true);$Sg=preg_replace('~<(?=/script)~i','<\\',Driver::jushModule());echo($Sg?script("addEventListener('DOMContentLoaded', () => {\n$Sg\n});"):"");if(support("sql")){echo"<script".nonce().">\n";if($U){$dg=[];foreach($U
as$S=>$V)$dg[]=js_escape_re($S);echo"var jushLinks = { ".JUSH.":";json_row(js_escape(ME).(support("table")?"table":"select").'=$&','/\b(?<!\$)('.implode('|',$dg).')(?!\$)\b/g',false);$Pk=["sql","check","event","procedure","trigger","view","type","table","processlist"];if(support("routine")&&array_intersect_key($_GET,array_flip($Pk))){foreach(routines()as$J)json_row(js_escape(ME).'function='.url_escape($J["SPECIFIC_NAME"]).'&name=$&','/\b'.js_escape_re($J["ROUTINE_NAME"]).'(?=["`\]]?\()/g',false);}json_row('');echo"};\n";foreach(["bac","bra","sqlite_quo","mssql_bra"]as$X)echo"jushLinks.$X = jushLinks.".JUSH.";\n";if(array_intersect_key($_GET,array_flip(["sql","check","event","procedure","trigger","view"]))){$Wk=(isset($_GET["trigger"])?['INSERT INTO','UPDATE','DELETE FROM']:(isset($_GET["check"])?[]:(isset($_GET["view"])?['SELECT']:null)));$Ha=Driver::jushAutocomplete($U,$Wk);echo($Ha?"addEventListener('DOMContentLoaded', () => { autocompleter = $Ha; });\n":"");}}echo"</script>\n";}echo
script("syntaxHighlighting('".doc_version()."', '".connection()->flavor."');");}function
databasesPrint($Pg){if(support("single_db"))return;$f=adminer()->databases();if(DB&&$f&&!in_array(DB,$f))array_unshift($f,DB);echo"<form>\n<p id='dbs'>\n";hidden_fields_get();$dc=on('mousedown','dbMouseDown').on('change','dbChange');echo"<label title='".lang(17)."'>".lang(89).": ".($f?html_select("db",[""=>""]+group_system($f),DB,$dc):"<input name='db' value='".h(DB)."' autocapitalize='off' size='19'>\n")."</label>","<input type='submit' value='".lang(31)."'".($f?" class='hidden'":"").">\n";foreach(["import","sql","schema","dump","privileges"]as$X){if(isset($_GET[$X])){echo
input_hidden($X);break;}}echo"</p></form>\n";}function
menuActions(array$ia,$Pg){return$ia;}function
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
__construct($Ji){$Ic=SqlDriver::$drivers;$Ce=" href='https://www.adminer.org/plugins/#use'".target_blank();if($Ji===null){$Ji=[];$Pa="adminer-plugins";if(is_dir($Pa)){foreach(glob("$Pa/*.php")as$l){$Id=SqlDriver::$drivers;$this->includeOnce($l);foreach(array_diff_key(SqlDriver::$drivers,$Id)as$r=>$A)$this->driverFiles[$r]=$l;}}if(file_exists("$Pa.php")){$Xe=$this->includeOnce("$Pa.php");if(is_array($Xe)){foreach($Xe
as$v=>$Gi)$Ji[is_object($Gi)?get_class($Gi):$v]=$Gi;}else$this->error
.=lang(90,"<b>$Pa.php</b>",$Ce)."<br>";}foreach(get_declared_classes()as$pb){if(!$Ji[$pb]&&(preg_match('~^Adminer\w~i',$pb)||is_subclass_of($pb,'Adminer\Plugin'))){$wj=new
\ReflectionClass($pb);$Fb=$wj->getConstructor();if($Fb&&$Fb->getNumberOfRequiredParameters())$this->error
.=lang(91,$Ce,"<b>$pb</b>","<b>$Pa.php</b>")."<br>";else$Ji[$pb]=new$pb;}}}$nf=array_filter($Ji,function($Gi){return!is_object($Gi);});if($nf){$this->error
.=lang(92,$Ce)."<br>";$Ji=array_diff_key($Ji,$nf);}$hl=get_setting("plugins","adminer_config");foreach($Ji
as$v=>$Gi){if($Gi
instanceof
Plugin&&$Gi::$optional){$Uk=idx($hl,get_class($Gi));if($Uk!==null?!$Uk:!$Gi->enabled){$this->disabled[]=$Gi;unset($Ji[$v]);}}}$this->drivers=array_diff_key(SqlDriver::$drivers,$Ic);$this->plugins=$Ji;$la=new
Adminer;$Ji[]=$la;$wj=new
\ReflectionObject($la);foreach($wj->getMethods()as$Lg){foreach($Ji
as$Gi){$A=$Lg->getName();if(method_exists($Gi,$A))$this->hooks[$A][]=$Gi;}}}function
includeOnce($l){return
include_once"./$l";}static
function
pluginName($Gi){return
preg_replace('~^ Adminer\\\\? ~','',preg_replace('~[A-Z]~',' $0',get_class($Gi)));}static
function
describe($Gi){$rc=(method_exists($Gi,'description')?$Gi->description():"");if(!$rc){$wj=new
\ReflectionObject($Gi);if(preg_match('~^/[\s*]+(.+?)(?:\s*\*/)?$~m',$wj->getDocComment(),$_))$rc=$_[1];}$ak=(method_exists($Gi,'screenshot')?$Gi->screenshot():"");return
h($rc).($ak?($rc?" ":"")."(<a href='".h($ak)."'".target_blank().">".lang(93)."</a>)":"");}static
function
checksum($l){$Hd=str_replace("\r","",file_get_contents($l));$Hd=preg_replace('~\n\tprotected \$translations = array\(.*?\n\t\);~s','',$Hd);return
dechex(crc32($Hd));}function
checksums(){$Jd=array_values($this->driverFiles);foreach($this->plugins
as$Gi){$wj=new
\ReflectionObject($Gi);$Jd[]=$wj->getFileName();}$I=[];foreach($Jd
as$l)$I[basename($l,'.php')]=self::checksum($l);return$I;}static
function
officialChecksums(){return['adminer.js'=>'a0599090','backward-keys'=>'1c017d59','before-unload'=>'9674d220','config'=>'bd5d79e5','dark-switcher'=>'8c201319','database-hide'=>'e304a899','designs'=>'c0a56b18','donation'=>'365aa745','dump-alter'=>'896b579e','dump-bz2'=>'c0d6de78','dump-date'=>'512aad63','dump-json'=>'f8aa6b99','dump-xml'=>'aedd2d3a','dump-zip'=>'96882e78','edit-foreign'=>'d04a0ac8','edit-textarea'=>'a178d7d9','editor-setup'=>'a7dc3a37','editor-views'=>'5c12b185','enum-option'=>'e9005cb0','file-upload'=>'c73ea1dd','foreign-system'=>'634ce119','frames'=>'b0e1d11a','highlight-codemirror'=>'ada4b569','highlight-monaco'=>'95cf93b3','highlight-prism'=>'19933b19','import-csv'=>'ecdf0092','login-ip'=>'57ce81f5','login-otp'=>'d8ae9ea2','login-passkey'=>'c14ec766','login-password-less'=>'e150daac','login-reverse-proxy'=>'24558ea2','login-servers'=>'3bf04d85','login-ssl'=>'c49b04dc','login-table'=>'f3b6e8e','menu-links'=>'55b9b15c','name-patterns'=>'84c10d09','remote-color'=>'c5e74631','row-numbers'=>'aed57871','select-email'=>'c33a2661','select-expression'=>'d743138e','select-foreign'=>'2c6bb6c3','select-image'=>'19dd2499','slugify'=>'7b422f0e','sql-gemini'=>'d65d01df','sql-log'=>'b9aa4ea6','sql-url-length'=>'cd70f1a0','table-indexes-structure'=>'e0b1433','table-structure'=>'f71ec61b','tables-filter'=>'2729bf7','timeout'=>'9e9bce60','version-github'=>'cd5337db','version-noverify'=>'966937e9','clickhouse'=>'86349dfc','elastic'=>'bd58c6f1','firebird'=>'43b76aae','igdb'=>'f5829009','imap'=>'bf453795','mongo'=>'5ba1893c','redis'=>'5ffa6741','simpledb'=>'b32161b0',];}function
__call($A,array$mi){$_a=[];foreach($mi
as$v=>$X)$_a[]=&$mi[$v];$I=null;foreach($this->hooks[$A]as$Gi){$Y=call_user_func_array([$Gi,$A],$_a);if($Y!==null){if(!self::$append[$A])return$Y;$I=$Y+(array)$I;}}return$I;}}abstract
class
Plugin{static$optional=false;var$enabled=true;protected$translations=[];function
disable(){$this->enabled=false;return$this;}function
description(){return$this->lang('');}function
screenshot(){return"";}protected
function
lang($s,$uh=null){$_a=func_get_args();$_a[0]=idx($this->translations[LANG],$s)?:$s;return
call_user_func_array('Adminer\lang_format',$_a);}}class
Password{private$password_hash;private$password_matches=null;function
__construct($yi){$this->password_hash=$yi;}function
description(){return
lang(94);}function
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
attach(array$N,$Gm,#[\SensitiveParameter]
$E){mysqli_report(MYSQLI_REPORT_OFF);$Ki=$N["port"];$Xc=("$N[host]$Ki$N[socket]"=="");$Tk=adminer()->connectSsl();$Cm=($Tk&&($Tk['key']||$Tk['cert']||$Tk['ca']||isset($Tk['verify'])));if($Cm)$this->ssl_set($Tk['key'],$Tk['cert'],$Tk['ca'],'','');$I=@$this->real_connect((!$Xc?$N["host"]:ini_get("mysqli.default_host")),(!$Xc||$Gm!=""?$Gm:ini_get("mysqli.default_user")),(!$Xc||$Gm.$E!=""?$E:ini_get("mysqli.default_pw")),null,($Ki!=""?intval($Ki):ini_get("mysqli.default_port")),($Ki!=""?null:$N["socket"]),($Cm?($Tk['verify']!==false?MYSQLI_CLIENT_SSL:64):0));$this->options(MYSQLI_OPT_LOCAL_INFILE,0);return($I?'':$this->error);}function
set_charset($fb){if($this->send_charset($fb))return
true;$this->send_charset('utf8');return$this->query("SET NAMES $fb");}private
function
send_charset($fb){return
adminer()->executeQuery("SET NAMES $fb",function()use($fb){return
parent::set_charset($fb);});}function
select_db($cc){return
adminer()->executeQuery("USE ".idf_escape($cc),function()use($cc){return
parent::select_db($cc);});}function
query($G,$Ij=MYSQLI_STORE_RESULT){return
adminer()->executeQuery($G,function()use($G,$Ij){return
parent::query($G,$Ij);});}function
multi_query($G){return
adminer()->executeQuery($G,function()use($G){return
parent::multi_query($G);});}function
next_result(){return
self::more_results()&&(parent::next_result()||$this->errno);}function
quote($R){return"'".$this->escape_string($R)."'";}function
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
attach(array$N,$Gm,#[\SensitiveParameter]
$E){if(ini_bool("mysql.allow_local_infile"))return
lang(95,"'mysql.allow_local_infile'","MySQLi","PDO_MySQL");$Ki="$N[port]$N[socket]";$A=$N["host"].($Ki!=""?":$Ki":"");$this->link=@mysql_connect(($A!=""?$A:ini_get("mysql.default_host")),($A.$Gm!=""?$Gm:ini_get("mysql.default_user")),($A.$Gm.$E!=""?$E:ini_get("mysql.default_password")),true,131072);if(!$this->link)return
mysql_error();$this->server_info=mysql_get_server_info($this->link);return'';}function
set_charset($fb){return$this->send_charset($fb)||$this->send_charset('utf8');}private
function
send_charset($fb){return
adminer()->executeQuery("SET NAMES $fb",function()use($fb){return
mysql_set_charset($fb,$this->link);});}function
quote($R){return"'".mysql_real_escape_string($R,$this->link)."'";}function
select_db($cc){return
adminer()->executeQuery("USE ".idf_escape($cc),function()use($cc){return
mysql_select_db($cc,$this->link);});}function
query($G,$km=false){$H=adminer()->executeQuery($G,function()use($G,$km){return@($km?mysql_unbuffered_query($G,$this->link):mysql_query($G,$this->link));});$this->error="";if(!$H){$this->errno=mysql_errno($this->link);$this->error=mysql_error($this->link);return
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
attach(array$N,$Gm,#[\SensitiveParameter]
$E){$B=[\PDO::MYSQL_ATTR_LOCAL_INFILE=>false];if(isset($_GET["select"]))$B[1012]=false;$Tk=adminer()->connectSsl();if($Tk){if($Tk['key'])$B[\PDO::MYSQL_ATTR_SSL_KEY]=$Tk['key'];if($Tk['cert'])$B[\PDO::MYSQL_ATTR_SSL_CERT]=$Tk['cert'];if($Tk['ca'])$B[\PDO::MYSQL_ATTR_SSL_CA]=$Tk['ca'];if(isset($Tk['verify']))$B[\PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT]=$Tk['verify'];}$Je=$N["host"];$Ki=$N["port"];$Dk=$N["socket"];return$this->dsn("mysql:charset=utf8".($Je!=""?";host=$Je":'').($Ki!=""?";port=$Ki":($Dk!=""?";unix_socket=$Dk":"")),$Gm,$E,$B);}function
set_charset($fb){return$this->query("SET NAMES $fb");}function
select_db($cc){return$this->query("USE ".idf_escape($cc));}function
query($G,$km=false){$this->pdo->setAttribute(\PDO::MYSQL_ATTR_USE_BUFFERED_QUERY,!$km);return
parent::query($G,$km);}}}class
Driver
extends
SqlDriver{static$extensions=["MySQLi","MySQL","PDO_MySQL"];static$jush="sql";static$serverSocket=true;var$unsigned=["unsigned","zerofill","unsigned zerofill"];var$functions=["char_length","date","from_unixtime","lower","round","floor","ceil","sec_to_time","time_to_sec","upper"];var$grouping=["avg","count","count distinct","group_concat","max","min","sum"];var$partitionBy=["HASH","LINEAR HASH","KEY","LINEAR KEY","RANGE","LIST"];function
operators($ll){return["=","<",">","<=",">=","!=","&","LIKE","LIKE %%","REGEXP","IN","BETWEEN","FIND_IN_SET","IS NULL","NOT LIKE","NOT REGEXP","NOT IN","IS NOT NULL","SQL"];}static
function
connect($N,$Gm,#[\SensitiveParameter]
$E){$e=parent::connect($N,$Gm,$E);if(is_string($e)){if(function_exists('iconv')&&!is_utf8($e)&&strlen($Vj=iconv("windows-1252","utf-8//IGNORE",$e))>strlen($e))$e=$Vj;return$e;}$e->set_charset(charset($e));$e->query("SET sql_quote_show_create = 1, autocommit = 1");$e->flavor=(preg_match('~MariaDB~',$e->server_info)?'maria':'mysql');add_driver(DRIVER,($e->flavor=='maria'?"MariaDB":"MySQL"));return$e;}function
__construct(Db$e){parent::__construct($e);$this->types=[lang(96)=>["tinyint"=>3,"smallint"=>5,"mediumint"=>8,"int"=>10,"bigint"=>20,"decimal"=>66,"float"=>12,"double"=>21],lang(97)=>["date"=>10,"datetime"=>19,"timestamp"=>19,"time"=>10,"year"=>4],lang(98)=>["char"=>255,"varchar"=>65535,"tinytext"=>255,"text"=>65535,"mediumtext"=>16777215,"longtext"=>4294967295],lang(99)=>["enum"=>65535,"set"=>64],lang(100)=>["bit"=>20,"binary"=>255,"varbinary"=>65535,"tinyblob"=>255,"blob"=>65535,"mediumblob"=>16777215,"longblob"=>4294967295],lang(101)=>["geometry"=>0,"point"=>0,"linestring"=>0,"polygon"=>0,"multipoint"=>0,"multilinestring"=>0,"multipolygon"=>0,"geometrycollection"=>0],];$this->insertFunctions=["char"=>"md5/sha1/password/encrypt/uuid","binary"=>"md5/sha1","date|time"=>"now",];$this->editFunctions=[number_type()=>"+/-","date"=>"+ interval/- interval","time"=>"addtime/subtime","char|text"=>"concat",];if(min_version('5.7.8',10.2,$e))$this->types[lang(98)]["json"]=4294967295;if(min_version('',10.7,$e)){$this->types[lang(98)]["uuid"]=128;$this->insertFunctions['uuid']='uuid';}if(min_version('',10.5,$e)){$this->types[lang(102)]["inet6"]=39;if(min_version('','10.10',$e))$this->types[lang(102)]["inet4"]=15;}if(min_version(9,11.7,$e))$this->types[lang(96)]["vector"]=16383;if(min_version(5.7,10.2,$e))$this->generated=["STORED","VIRTUAL"];}function
unconvertFunction(array$j){return(preg_match("~binary~",$j["type"])?"<code class='jush-sql'>UNHEX</code>":($j["type"]=="bit"?doc_link(['sql'=>'bit-value-literals.html'],"<code>b''</code>"):($j["type"]=="vector"?"<code class='jush-sql'>".($this->conn->flavor=='maria'?"VEC_FromText":"STRING_TO_VECTOR")."</code>":(preg_match("~geom|point|linestring|polygon~",$j["type"])?"<code class='jush-sql' title='SRID=4326;POINT(1 2)'>".(min_version(8)?"ST_":"")."GeomFromText</code>":""))));}function
insert($S,array$O){return($O?parent::insert($S,$O):queries("INSERT INTO ".table($S)." ()\nVALUES ()"));}function
insertUpdate($S,array$K,array$Wi){$d=array_keys(reset($K));$Si="INSERT INTO ".table($S)." (".implode(", ",$d).") VALUES\n";$Mm=[];foreach($d
as$v)$Mm[$v]="$v = VALUES($v)";$dl="\nON DUPLICATE KEY UPDATE ".implode(", ",$Mm);$Mm=[];$w=0;foreach($K
as$O){$Y="(".implode(", ",$O).")";if($Mm&&(strlen($Si)+$w+strlen($Y)+strlen($dl)>1e6)){if(!queries($Si.implode(",\n",$Mm).$dl))return
false;$Mm=[];$w=0;}$Mm[]=$Y;$w+=strlen($Y)+2;}return
queries($Si.implode(",\n",$Mm).$dl);}function
slowQuery($G,$Kl){if(min_version('5.7.8','10.1.2')){if($this->conn->flavor=='maria')return"SET STATEMENT max_statement_time=$Kl FOR $G";elseif(preg_match('~^(SELECT\b)(.+)~is',$G,$_))return"$_[1] /*+ MAX_EXECUTION_TIME(".($Kl*1000).") */ $_[2]";}}function
convertColumn($s,array$j){if(preg_match("~binary~",$j["type"]))return"HEX($s)";if($j["type"]=="bit")return"BIN($s + 0)";if($j["type"]=="vector")return($this->conn->flavor=='maria'?"VEC_ToText":"VECTOR_TO_STRING")."($s)";if(preg_match("~geom|point|linestring|polygon~",$j["type"])){$Si=(min_version(8)?"ST_":"");$Sk=$Si."SRID($s)";return"CONCAT(IF($Sk, CONCAT('SRID=', $Sk, ';'), ''), $Si"."AsWKT($s))";}return"";}function
convertSearch($s,array$X,array$j){return($this->convertColumn($s,$j)?:(preg_match('~'.text_type().'~',$j["type"])&&!preg_match("~^utf8~",$j["collation"])&&preg_match('~[\x80-\xFF]~',$X['val'])?"CONVERT($s USING ".charset($this->conn).")":$s));}function
typeName(\stdClass$j){$A=parent::typeName($j);if($A!=""){$jm=["TINY"=>"tinyint","SHORT"=>"smallint","LONG"=>"int","INT24"=>"mediumint","LONGLONG"=>"bigint","NEWDECIMAL"=>"decimal","VAR_STRING"=>"varchar","STRING"=>"char",];return
idx($jm,$A,strtolower($A));}$jm=["decimal","tinyint","smallint","int","float","double",7=>"timestamp","bigint","mediumint","date","time","datetime","year",15=>"varchar","bit",242=>"vector",245=>"json","decimal","enum","set","tinytext","mediumtext","longtext","text","varchar","char","geometry",];$I=idx($jm,$j->type,"");return($j->charsetnr==63?str_replace(["text","varchar","char"],["blob","varbinary","binary"],$I):$I);}function
quoteBinary($Vj){return"X".q(bin2hex($Vj));}function
md5($c,array$j){if(is_blob($j)||preg_match('~'.text_type().'~',$j["type"]))return"MD5(".(is_blob($j)||preg_match("~^utf8~",$j["collation"])?$c:"CONVERT($c USING ".charset($this->conn).")").")";}function
warnings(){$H=$this->conn->query("SHOW WARNINGS");if($H&&$H->num_rows){ob_start();print_select_result($H);return
ob_get_clean();}}function
errorLine($G){return(preg_match('~ at line (\d+)$~',$this->conn->error,$_)?(int)$_[1]:0);}function
tableHelp($A,$xf=false){$jg=($this->conn->flavor=='maria');if(information_schema(DB))return
strtolower(str_replace("_","-",DB)."-".($jg?"$A-table/":str_replace("_","-",$A)."-table.html"));if(DB=="sys")return($jg?"sys-schema/":strtolower("sys-".str_replace("_","-",preg_replace('~^x\$~','',$A)).".html"));if(DB=="mysql")return($jg?"mysql$A-table/":"system-schema.html");}function
partitionsInfo($S){$Zd="FROM information_schema.PARTITIONS WHERE TABLE_SCHEMA = ".q(DB)." AND TABLE_NAME = ".q($S);$H=$this->conn->query("SELECT PARTITION_METHOD, PARTITION_EXPRESSION, PARTITION_ORDINAL_POSITION $Zd ORDER BY PARTITION_ORDINAL_POSITION DESC LIMIT 1");$J=($H?$H->fetch_row():null);if(!$J)return[];$I=[];list($I["partition_by"],$I["partition"],$I["partitions"])=$J;$ui=get_key_vals("SELECT PARTITION_NAME, PARTITION_DESCRIPTION $Zd AND PARTITION_NAME != '' ORDER BY PARTITION_ORDINAL_POSITION");$I["partition_names"]=array_keys($ui);$I["partition_values"]=array_values($ui);return$I;}function
checkConstraints($S){$I=parent::checkConstraints($S);return($this->conn->flavor=='maria'?$I:array_map('stripslashes',$I));}function
hasCStyleEscapes(){static$Xa;if($Xa===null){$Ok=get_val("SHOW VARIABLES LIKE 'sql_mode'",1,$this->conn);$Xa=(strpos($Ok,'NO_BACKSLASH_ESCAPES')===false);}return$Xa;}function
hasEstimatedRows(){return
true;}function
isSystem($g,$L=""){return
information_schema($g,$L)||in_array($g,["mysql","sys"]);}function
lineComment(){return"#|-- ";}function
blockComment(){return'/\*(?!'.($this->conn->flavor=='maria'?'M?':'').'(?:!|\z))';}function
quoteStart(){return"`|".parent::quoteStart();}function
quoteEnd($P){return($P=='`'?'`':parent::quoteEnd($P));}function
engines(){$I=[];foreach(get_rows("SHOW ENGINES")as$J){if(preg_match("~YES|DEFAULT~",$J["Support"]))$I[]=$J["Engine"];}return$I;}function
indexAlgorithms(array$ll){return(preg_match('~^(MEMORY|NDB)$~',$ll["Engine"])?["HASH","BTREE"]:[]);}}function
idf_escape($s){return"`".str_replace("`","``",$s)."`";}function
table($s){return
idf_escape($s);}function
get_databases($Qd){$I=get_session("dbs");if($I===null){$G="SELECT SCHEMA_NAME FROM information_schema.SCHEMATA ORDER BY SCHEMA_NAME";$P=microtime(true);$I=($Qd?slow_query($G):get_vals($G));if(microtime(true)-$P>0.1){restart_session();set_session("dbs",$I);stop_session();}}return$I;}function
limit($G,$Z,$x,$Ah=0,$nk=" "){return" $G$Z".($x?$nk."LIMIT $x".($Ah?" OFFSET $Ah":""):"");}function
limit1($S,$G,$Z,$nk="\n"){return
limit($G,$Z,1,0,$nk);}function
db_collation($g,array$ub){static$I;if($I===null)$I=get_key_vals("SELECT SCHEMA_NAME, DEFAULT_COLLATION_NAME FROM information_schema.SCHEMATA");return$I[$g];}function
logged_user(){return
get_val("SELECT CURRENT_USER()");}function
tables_list(){return
get_key_vals("SELECT TABLE_NAME, TABLE_TYPE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ORDER BY TABLE_NAME");}function
count_tables(array$f){$I=[];foreach($f
as$g)$I[$g]=count(get_vals("SHOW TABLES IN ".idf_escape($g)));return$I;}function
table_status($A="",$Ad=false){$I=[];$G="SELECT ENGINE AS Engine, TABLE_NAME AS Name, TABLE_COMMENT AS Comment FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ".($A!=""?"AND TABLE_NAME = ".q($A):"ORDER BY Name");$L=[];foreach(($Ad?[]:get_rows($G))as$J)$L[$J["Name"]]=$J;$Vi=null;foreach(get_rows($Ad?$G:"SHOW TABLE STATUS".($A!=""?" LIKE ".q(addcslashes($A,"%_\\")):""))as$J){$di=idx($L,$J["Name"]);if($di){if($J["Comment"]!==$di["Comment"]&&$J["Comment"]!==$Vi)$J["Error"]=$J["Comment"];$Vi=$J["Comment"];$J["Comment"]=$di["Comment"];$J["Engine"]=$di["Engine"];}if($J["Engine"]=="InnoDB")$J["Comment"]=preg_replace('~(?:(.+); )?InnoDB free: .*~','\1',$J["Comment"]);if(!isset($J["Engine"]))$J["Comment"]="";if($A!="")$J["Name"]=$A;$I[$J["Name"]]=$J;}return$I;}function
is_view(array$T){return$T["Engine"]===null;}function
fk_support(array$T){return
preg_match('~InnoDB|IBMDB2I'.(min_version(5.6)?'|NDB':'').'~i',$T["Engine"]);}function
parse_type($be){preg_match('~^([^( ]+)(?:\((.+)\))?( unsigned)?( zerofill)?$~',$be,$_);return[$_[1],$_[2],ltrim($_[3].$_[4])];}function
fields($S){$jg=(connection()->flavor=='maria');$I=[];foreach(get_rows("SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ".q($S)." ORDER BY ORDINAL_POSITION")as$J){$j=$J["COLUMN_NAME"];$V=$J["COLUMN_TYPE"];$ge=$J["GENERATION_EXPRESSION"];$yd=$J["EXTRA"];preg_match('~^(VIRTUAL|PERSISTENT|STORED)~',$yd,$fe);list($im,$w,$rm)=parse_type($V);$h=$J["COLUMN_DEFAULT"];$kc=false;if($h!=""){$nj=$jg;if($jg)$kc=!preg_match("~^('(?:[^'\\\\]|\\\\.|'')*'|NULL|[-+]?[\\d.]+)$~s",$h);elseif(preg_match('~text|json~',$im)||preg_match('~\bDEFAULT_GENERATED\b~',$yd)){$h=stripslashes($h);$nj=preg_match("~^(_\\w+)?('(?:[^'\\\\]|\\\\.|'')*')$~s",$h,$_);if($nj)$h=$_[2];else$kc=true;}elseif(preg_match("~^[bx]'[\\da-f]*'$~i",$h))$kc=true;if($nj)$h=($h=="NULL"?null:(preg_match("~^'.*'$~s",$h)?stripslashes(idf_unescape($h)):$h));if(preg_match('~binary~',$im)&&preg_match("~^(?:0x(\\w*)|x'(\\w*)')$~",$h,$_)){$h=pack("H*",$_[1].idx($_,2));$kc=false;}}$I[$j]=["field"=>$j,"full_type"=>$V,"type"=>$im,"length"=>$w,"unsigned"=>$rm,"default"=>($fe?($jg?$ge:stripslashes($ge)):$h),"default_sql"=>(!$fe&&$kc),"null"=>($J["IS_NULLABLE"]=="YES"),"auto_increment"=>($yd=="auto_increment"),"on_update"=>(preg_match('~\bon update current_timestamp\b~i',$yd)?"CURRENT_TIMESTAMP":""),"collation"=>$J["COLLATION_NAME"],"privileges"=>array_flip(explode(",","$J[PRIVILEGES],where,order")),"comment"=>$J["COLUMN_COMMENT"],"primary"=>($J["COLUMN_KEY"]=="PRI"),"generated"=>($fe[1]=="PERSISTENT"?"STORED":$fe[1]),"srid"=>$J["SRS_ID"],];}return$I;}function
indexes($S,$Db=null){$I=[];foreach(get_rows("SHOW INDEX FROM ".table($S),$Db)as$J){$A=$J["Key_name"];$I[$A]["type"]=($A=="PRIMARY"?"PRIMARY":($J["Index_type"]=="FULLTEXT"?"FULLTEXT":($J["Non_unique"]?(preg_match('~^(SPATIAL|VECTOR)$~',$J["Index_type"])?$J["Index_type"]:"INDEX"):"UNIQUE")));$I[$A]["columns"][]=$J["Column_name"];$I[$A]["lengths"][]=($J["Index_type"]=="SPATIAL"?null:$J["Sub_part"]);$I[$A]["descs"][]=null;$I[$A]["algorithm"]=$J["Index_type"];}return$I;}function
foreign_keys($S){static$Bi='(?:`(?:[^`]|``)+`|"(?:[^"]|"")+")';$I=[];$Qb=get_val("SHOW CREATE TABLE ".table($S),1);if($Qb){preg_match_all("~CONSTRAINT ($Bi) FOREIGN KEY ?\\(((?:$Bi,? ?)+)\\) REFERENCES ($Bi)(?:\\.($Bi))? \\(((?:$Bi,? ?)+)\\)(?: ON DELETE (".driver()->onActions."))?(?: ON UPDATE (".driver()->onActions."))?~",$Qb,$lg,PREG_SET_ORDER);foreach($lg
as$_){preg_match_all("~$Bi~",$_[2],$Hk);preg_match_all("~$Bi~",$_[5],$_l);$I[idf_unescape($_[1])]=["db"=>idf_unescape($_[4]!=""?$_[3]:$_[4]),"table"=>idf_unescape($_[4]!=""?$_[4]:$_[3]),"source"=>array_map('Adminer\idf_unescape',$Hk[0]),"target"=>array_map('Adminer\idf_unescape',$_l[0]),"on_delete"=>($_[6]?:"RESTRICT"),"on_update"=>($_[7]?:"RESTRICT"),];}}return$I;}function
view($A){return["select"=>preg_replace('~^(?:[^`]|`[^`]*`)*\s+AS\s+~isU','',get_val("SHOW CREATE VIEW ".table($A),1))];}function
collations(){$I=[];foreach(get_rows("SHOW COLLATION")as$J)$I[$J["Charset"]][]=$J["Collation"];ksort($I);foreach($I
as$v=>$X)sort($I[$v]);return$I;}function
information_schema($g,$L=""){return($g=="information_schema")||(min_version(5.5)&&$g=="performance_schema");}function
error(){return
h(preg_replace('~^You have an error.*syntax to use~U',"Syntax error",connection()->error));}function
create_database($g,$tb){return
queries("CREATE DATABASE ".idf_escape($g).($tb?" COLLATE ".q($tb):""));}function
drop_databases(array$f){$I=apply_queries("DROP DATABASE",$f,'Adminer\idf_escape');restart_session();set_session("dbs",null);return$I;}function
rename_database($A,$tb){$I=false;if(create_database($A,$tb)){$U=[];$Rm=[];foreach(tables_list()as$S=>$V){if($V=='VIEW')$Rm[]=$S;else$U[]=$S;}$I=(!$U&&!$Rm)||move_tables($U,$Rm,$A);drop_databases($I?[DB]:[]);}return$I;}function
auto_increment(){$Ga=" PRIMARY KEY";if($_GET["create"]!=""&&$_POST["auto_increment_col"]){foreach(indexes($_GET["create"])as$t){if(in_array($_POST["fields"][$_POST["auto_increment_col"]]["orig"],$t["columns"],true)){$Ga="";break;}if($t["type"]=="PRIMARY")$Ga=" UNIQUE";}}return" AUTO_INCREMENT$Ga";}function
alter_table($S,$A,array$k,array$Sd,$yb,$ad,$tb,$Fa,$ti){$va=[];foreach($k
as$j){if($j[1]){$h=$j[1][3];if(preg_match('~ GENERATED~',$h)){$j[1][3]=(connection()->flavor=='maria'?"":$j[1][2]);$j[1][2]=$h;}$va[]=($S!=""?($j[0]!=""?"CHANGE ".idf_escape($j[0]):"ADD"):" ")." ".implode($j[1]).($S!=""?$j[2]:"");}else$va[]="DROP ".idf_escape($j[0]);}$va=array_merge($va,$Sd);$Q=($yb!==null?" COMMENT=".q($yb):"").($ad?" ENGINE=".q($ad):"").($tb?" COLLATE ".q($tb):"").($Fa!=""?" AUTO_INCREMENT=$Fa":"");if($ti){$ui=[];if($ti["partition_by"]=='RANGE'||$ti["partition_by"]=='LIST'){foreach($ti["partition_names"]as$v=>$X){$Y=$ti["partition_values"][$v];$ui[]="\n  PARTITION ".idf_escape($X)." VALUES ".($ti["partition_by"]=='RANGE'?"LESS THAN":"IN").($Y!=""?" ($Y)":" MAXVALUE");}}$Q
.="\nPARTITION BY $ti[partition_by]($ti[partition])";if($ui)$Q
.=" (".implode(",",$ui)."\n)";elseif($ti["partitions"])$Q
.=" PARTITIONS ".(+$ti["partitions"]);}elseif($ti===null)$Q
.="\nREMOVE PARTITIONING";if($S=="")return
queries("CREATE TABLE ".table($A)." (\n".implode(",\n",$va)."\n)$Q");if($S!=$A)$va[]="RENAME TO ".table($A);if($Q)$va[]=ltrim($Q);return($va?queries("ALTER TABLE ".table($S)."\n".implode(",\n",$va)):true);}function
alter_indexes($S,$va){$db=[];foreach($va
as$X)$db[]=($X[2]=="DROP"?"\nDROP INDEX ".idf_escape($X[1]):"\nADD $X[0] ".($X[0]=="PRIMARY"?"KEY ":"").($X[1]!=""?idf_escape($X[1])." ":"")."(".implode(", ",$X[2]).")");return
queries("ALTER TABLE ".table($S).implode(",",$db));}function
truncate_tables(array$U){return
apply_queries("TRUNCATE TABLE",$U);}function
drop_views(array$Rm){return
queries("DROP VIEW ".implode(", ",array_map('Adminer\table',$Rm)));}function
drop_tables(array$U){return
queries("DROP TABLE ".implode(", ",array_map('Adminer\table',$U)));}function
move_tables(array$U,array$Rm,$_l){$Bj=[];foreach($U
as$S)$Bj[]=table($S)." TO ".idf_escape($_l).".".table($S);if(!$Bj||queries("RENAME TABLE ".implode(", ",$Bj))){$oc=[];foreach($Rm
as$S)$oc[table($S)]=view($S);connection()->select_db($_l);$g=idf_escape(DB);foreach($oc
as$A=>$Qm){if(!queries("CREATE VIEW $A AS ".str_replace(" $g."," ",$Qm["select"]))||!queries("DROP VIEW $g.$A"))return
false;}return
true;}return
false;}function
copy_tables(array$U,array$Rm,$_l){queries("SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO'");foreach($U
as$S){$A=($_l==DB?table("copy_$S"):idf_escape($_l).".".table($S));if(($_POST["overwrite"]&&!queries("\nDROP TABLE IF EXISTS $A"))||!queries("CREATE TABLE $A LIKE ".table($S))||!queries("INSERT INTO $A SELECT * FROM ".table($S)))return
false;foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")))as$J){$am=$J["Trigger"];list($kd,$wh)=trigger_event($J);if(!queries("CREATE TRIGGER ".($_l==DB?idf_escape("copy_$am"):idf_escape($_l).".".idf_escape($am))." $J[Timing] $kd".($wh!=""?" $wh":"")." ON $A FOR EACH ROW\n$J[Statement];"))return
false;}}foreach($Rm
as$S){$A=($_l==DB?table("copy_$S"):idf_escape($_l).".".table($S));$Qm=view($S);if(($_POST["overwrite"]&&!queries("DROP VIEW IF EXISTS $A"))||!queries("CREATE VIEW $A AS $Qm[select]"))return
false;}return
true;}function
trigger_event(array$J){$md=explode(",",$J["Event"]);$I=[];foreach(["DELETE","INSERT","UPDATE"]as$kd){if(in_array($kd,$md))$I[]=$kd;}$I=implode(" OR ",$I);if(in_array("UPDATE",$md)&&min_version('','12.0.1')&&preg_match('~\s(?:BEFORE|AFTER)\s+(.+?)\s+ON\s~is',get_val("SHOW CREATE TRIGGER ".idf_escape($J["Trigger"]),2),$_)&&preg_match('~\bOF\s+(.+)~is',$_[1],$wh))return["$I OF",$wh[1]];return[$I,""];}function
trigger($A,$S){if($A=="")return[];$K=get_rows("SHOW TRIGGERS WHERE `Trigger` = ".q($A));$I=reset($K);if($I)list($I["Event"],$I["Of"])=trigger_event($I);return($I?:[]);}function
triggers($S){$I=[];foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")))as$J){list($kd)=trigger_event($J);$I[$J["Trigger"]]=[$J["Timing"],$kd];}return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER"],"Event"=>(min_version('','12.0.1')?["INSERT","UPDATE","UPDATE OF","DELETE","INSERT OR UPDATE","INSERT OR UPDATE OF","DELETE OR INSERT","DELETE OR UPDATE","DELETE OR UPDATE OF","DELETE OR INSERT OR UPDATE","DELETE OR INSERT OR UPDATE OF",]:["INSERT","UPDATE","DELETE"]),"Type"=>["FOR EACH ROW"],];}function
routine($A,$V){$K=get_rows("SELECT PARAMETER_NAME, DTD_IDENTIFIER, PARAMETER_MODE, COLLATION_NAME".(support("routine_default")?", PARAMETER_DEFAULT":"")."
FROM information_schema.PARAMETERS
WHERE SPECIFIC_SCHEMA = DATABASE() AND ROUTINE_TYPE = '$V' AND SPECIFIC_NAME = ".q($A)."
ORDER BY ORDINAL_POSITION");$k=[];foreach($K
as$J){$be=$J["DTD_IDENTIFIER"];list($im,$w,$rm)=parse_type($be);$k[]=["field"=>$J["PARAMETER_NAME"],"type"=>$im,"length"=>$w,"unsigned"=>$rm,"null"=>true,"full_type"=>$be,"inout"=>($V=="FUNCTION"?"":$J["PARAMETER_MODE"]),"collation"=>$J["COLLATION_NAME"],"default"=>$J["PARAMETER_DEFAULT"],];}$I=connection()->query("SELECT
	ROUTINE_COMMENT comment,
	ROUTINE_DEFINITION definition,
	LOWER(EXTERNAL_LANGUAGE) language,
	IF(DEFINER = CURRENT_USER(), '', DEFINER) definer,
	IF(IS_DETERMINISTIC = 'YES', 'DETERMINISTIC', 'NOT DETERMINISTIC') is_deterministic,
	SQL_DATA_ACCESS data_access,
	CONCAT('SQL SECURITY ', SECURITY_TYPE) security
FROM information_schema.ROUTINES
WHERE ROUTINE_SCHEMA = DATABASE() AND ROUTINE_TYPE = '$V' AND ROUTINE_NAME = ".q($A))->fetch_assoc();if(!$I)return[];if($I['language']!='javascript'&&preg_match('~^[^\'"]+(?=[\'"])~',$I['definition'],$_)){$Pb=get_val("SHOW CREATE $V ".idf_escape($A),2);$F=strpos($Pb,"\n$_[0]");if($F)$I['definition']=substr($Pb,$F+1);}$I['options']=["DEFINER"=>$I['definer'],"DETERMINISTIC"=>$I['is_deterministic'],"SQL_DATA_ACCESS"=>$I['data_access'],"SQL_SECURITY"=>$I['security'],"COMMENT"=>$I['comment'],];if($k&&$k[0]['field']=='')$I['returns']=array_shift($k);$I['fields']=$k;return$I;}function
routines(){return
get_rows("SELECT SPECIFIC_NAME, ROUTINE_NAME, ROUTINE_TYPE, DTD_IDENTIFIER FROM information_schema.ROUTINES WHERE ROUTINE_SCHEMA = DATABASE()");}function
routine_languages(){return(min_version(9,99)?["sql"=>"sql","javascript"=>"js"]:[]);}function
routine_options($Nj){return["DEFINER"=>[],"DETERMINISTIC"=>["NOT DETERMINISTIC","DETERMINISTIC"],"SQL_DATA_ACCESS"=>["CONTAINS SQL","NO SQL","READS SQL DATA","MODIFIES SQL DATA"],"SQL_SECURITY"=>["SQL SECURITY DEFINER","SQL SECURITY INVOKER"],"COMMENT"=>[],];}function
routine_id($A,array$J){return
idf_escape($A);}function
last_id($H){return
get_val("SELECT LAST_INSERT_ID()");}function
explain(Db$e,$G){return$e->query("EXPLAIN ".(min_version(5.7)?"":"PARTITIONS ").$G);}function
found_rows(array$T,array$Z){return($Z||$T["Engine"]!="InnoDB"?null:$T["Rows"]);}function
create_sql($S,$Fa,$bl){$I=get_val("SHOW CREATE TABLE ".table($S),1);$I=preg_replace('~(?<=^CREATE TABLE )`(?:[^`]|``)+`~',addcslashes(table($S),'\\$'),$I);if(!$Fa)$I=preg_replace('~(\n\)[^\n]*?) AUTO_INCREMENT=\d+~','\1',$I);return$I;}function
truncate_sql($S){return"TRUNCATE ".table($S);}function
use_sql($cc,$bl=""){$A=idf_escape($cc);$I="";if(preg_match('~CREATE~',$bl)&&($Pb=get_val("SHOW CREATE DATABASE $A",1))){set_utf8mb4($Pb);if($bl=="DROP+CREATE")$I="DROP DATABASE IF EXISTS $A;\n";$I
.="$Pb;\n";}return$I."USE $A";}function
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
unconvert_field(array$j,$I){if(preg_match("~binary~",$j["type"]))$I="UNHEX($I)";if($j["type"]=="bit")$I="CONVERT(b$I, UNSIGNED)";if($j["type"]=="vector")$I=(connection()->flavor=='maria'?"VEC_FromText":"STRING_TO_VECTOR")."($I)";if(preg_match("~geom|point|linestring|polygon~",$j["type"])){$Sk=+$j["srid"];if(preg_match("~^'SRID=(\\d+);(.*)~is",$I,$_)){$Sk=$_[1];$I="'$_[2]";}$I=(min_version(8)?"ST_":"")."GeomFromText($I, $Sk)";}return$I;}function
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
set_schema($L,$Db=null){return
true;}function
schema_comment($L){return"";}function
set_schema_comment($L,$yb){return
true;}}define('Adminer\JUSH',Driver::$jush);define('Adminer\SERVER',"".$_GET[DRIVER]);define('Adminer\DB',"$_GET[db]");define('Adminer\ME',preg_replace('~\?.*~','',relative_uri()).'?'.(sid()?SID.'&':'').($_GET["ext"]?"ext=".url_escape($_GET["ext"]).'&':'').(isset($_GET[DRIVER])?DRIVER."=".url_escape(SERVER).'&':'').(isset($_GET["username"])?"username=".url_escape($_GET["username"]).'&':'').(isset($_GET["db"])?'db='.url_escape(DB).'&'.(isset($_GET["ns"])?"ns=".url_escape($_GET["ns"])."&":""):''));if(isset($_GET["manifest"])){header("Content-Type: application/manifest+json; charset=utf-8");header("Cache-Control: no-cache");echo
json_encode(adminer()->manifest(),JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);exit;}function
page_header($Ml,$i="",$Va=[],$Nl="",$qh=false,$Ec=""){if($qh){header("HTTP/1.1 404 Not Found");$i=($i?:lang(103));}page_headers();if(is_ajax()&&$i){page_messages($i);exit;}if(!ob_get_level())ob_start('ob_gzhandler',4096);$Ol=$Ml.($Nl!=""?": $Nl":"");$Pl=strip_tags($Ol.(SERVER!=""&&SERVER!="localhost"?h(" - ".SERVER):"")." - ".adminer()->name());echo'<!DOCTYPE html>
<html lang=\'',LANG,'\' dir=\'',lang(104),'\' class=\'',lang(104),' nojs\'>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="robots" content="noindex">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>',$Pl,'</title>
<link rel="stylesheet" href="',h(preg_replace("~\\?.*~","",ME)."?file=default.css&version=6.3.5+8806c659"),'">
';$Ub=adminer()->css();if(is_int(key($Ub)))$Ub=array_fill_keys($Ub,'light');$ve=in_array('light',$Ub)||in_array('',$Ub);$se=in_array('dark',$Ub)||in_array('',$Ub);$Yb=($ve?($se?null:false):($se?:null));$_g=" media='(prefers-color-scheme: dark)'";if($Yb!==false)echo"<link rel='stylesheet'".($Yb?"":$_g)." href='".h(preg_replace("~\\?.*~","",ME)."?file=dark.css&version=6.3.5+8806c659")."'>\n";echo"<meta name='color-scheme' content='".($Yb===null?"light dark":($Yb?"dark":"light"))."'>\n",script_src(preg_replace("~\\?.*~","",ME)."?file=functions.js&version=6.3.5+8806c659");if(adminer()->head($Yb))echo"<link rel='icon' href='data:image/gif;base64,"."R0lGODlhEAAQAJEAAAQCBPz+/PwCBAROZCH5BAEAAAAALAAAAAAQABAAAAI2hI+pGO1rmghihiUdvUBnZ3XBQA7f05mOak1RWXrNq5nQWHMKvuoJ37BhVEEfYxQzHjWQ5qIAADs='>\n","<link rel='apple-touch-icon' href='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.5+8806c659")."'>\n";if(adminer()->manifest())echo"<link rel='manifest' href='".h(preg_replace('~\?.*~','',ME)."?manifest=")."' crossorigin='use-credentials'>\n";foreach($Ub
as$ym=>$Qg){$b=($Qg=='dark'&&!$Yb?$_g:($Qg=='light'&&$se?" media='(prefers-color-scheme: light)'":""));echo"<link rel='stylesheet'$b href='".h($ym)."'>\n";}echo"\n<body class='";adminer()->bodyClass();echo"'>\n",script((isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"onload = partial(verifyVersion, '".VERSION."');\n")."
const offlineMessage = '".js_escape(lang(105))."';
const numberFormat = '".js_escape(lang(6))."';
const numberDigits = '".js_escape(lang(7))."';
const urlSeparators = '".js_escape(ini_get("arg_separator.input"))."';"),"<div id='help' class='jush-".JUSH." jsonly hidden'".on('mouseover','helpKeep').on('mouseout','helpMouseout')."></div>\n",($Va!==null?"<div aria-owns='breadcrumb jump-form'></div>\n":""),"<div id='content' role='main'>\n","<span id='menuopen' class='jsonly'".on('click','menuToggle')."><button title='".lang(106)."' class='icon icon-move' aria-expanded='false'></button></span>\n";if($Va!==null){$Af=(class_exists('Adminer\Db')&&connection());$y=substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1);echo'<p id="breadcrumb" role="navigation">'.($Af?jump_input():'').'<a href="'.h($y?:".").'">'.get_driver(DRIVER).'</a> » ';$y=substr(preg_replace('~&(db|ns)=[^&]*~','',ME),0,-1);$N=adminer()->serverName(SERVER);$N=($N!=""?$N:lang(39));if($Va===false)echo"$N\n";else{echo"<a href='".h($y.(DB!=""&&support("single_db")?"&db=":""))."' accesskey='1' title='Alt+Shift+1'>$N</a> » ";$fk="";if(is_string($Va)){$fk=$Va;$Va=[];}if($_GET["ns"]!=""||(DB!=""&&is_array($Va))){$ec="$y&db=".url_escape(DB).(support("scheme")?"&ns=":"").(support("single_table")?"&select=":"");echo'<a href="'.h($ec.($_GET["ns"]==""?$fk:"")).'">'.h(DB).'</a> » ';}if(is_array($Va)){if($_GET["ns"]!="")echo'<a href="'.h(substr(ME,0,-1).$fk).'">'.h($_GET["ns"]).'</a> » ';foreach($Va
as$v=>$X){$qc=(is_array($X)?$X[1]:h($X));if($qc!="")echo"<a href='".h(ME."$v=").url_escape(is_array($X)?$X[0]:$X)."'>$qc</a> » ";}}echo"$Ml\n";}if($Af){echo"<form id='jump-form'>\n";hidden_fields_get();echo(DB!=""?input_hidden("db",DB):""),(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""),"</form>\n",script("jumpSetup();");}}echo"<h2 id='title'>$Ol$Ec</h2>\n","<div id='ajaxstatus' role='status' class='jsonly'></div>\n";restart_session();page_messages($i);adminer()->serviceWorker();$f=&get_session("dbs");if(DB!=""&&$f&&!in_array(DB,$f,true))$f=null;stop_session();define('Adminer\PAGE_HEADER',1);ob_flush();flush();if($qh){page_footer($qh===true?"":$qh);exit;}}function
service_worker(){$zj=has_passwords();$qb=($zj?"navigator.serviceWorker.register('".js_escape(preg_replace('~\?.*~','',ME)."?file=worker.js&version=6.3.5+8806c659")."', {scope: location.pathname}).catch(() => {});":"navigator.serviceWorker.getRegistration().then(registration => registration && registration.unregister());
	caches.keys().then(keys => keys.forEach(key => key.startsWith('adminer-') && caches.delete(key)));");echo
script("if (navigator.serviceWorker) {\n\t$qb\n}");}function
has_passwords(){foreach((array)$_SESSION["pwds"]as$vk){foreach($vk
as$Hm){foreach($Hm
as$E){if($E!==null)return
true;}}}return
false;}function
page_headers(){header("Content-Type: text/html; charset=utf-8");header("Cache-Control: no-cache");header("X-Frame-Options: deny");header("X-XSS-Protection: 0");header("X-Content-Type-Options: nosniff");header("Referrer-Policy: origin-when-cross-origin");foreach(adminer()->csp(csp())as$Tb){$ze=[];foreach($Tb
as$v=>$X)$ze[]="$v $X";header("Content-Security-Policy: ".implode("; ",$ze));}adminer()->headers();}function
csp(){return[["script-src"=>"'self' 'unsafe-inline' 'nonce-".get_nonce()."' 'strict-dynamic'","connect-src"=>"'self' https://www.adminer.org","frame-src"=>"https://www.adminer.org","object-src"=>"'none'","base-uri"=>"'none'","form-action"=>"'self'",],];}function
design_checksums(){$Dm=[];foreach(array_keys(adminer()->css())as$ym)$Dm[preg_replace('~\?.*~','',$ym)]=true;$I=[];foreach(["adminer.css","adminer-dark.css"]as$l){if($Dm[$l]&&file_exists($l)){preg_match('~^/\* Adminer design ([-\w]+) \*/~',file_get_contents($l),$_);$I[$l]=[(string)$_[1],Plugins::checksum($l)];}}return$I;}function
official_design_checksums(){return['adminer-dark/adminer-dark.css'=>'a26bcd7b','brade/adminer.css'=>'be4161f0','bueltge/adminer.css'=>'1a8f00b4','cpanel/adminer.css'=>'59ce604e','dracula/adminer-dark.css'=>'cfaf61dd','esterka/adminer.css'=>'1f805f36','flat/adminer.css'=>'49a61af9','galkaev/adminer-dark.css'=>'16c46f94','haeckel/adminer.css'=>'147a3565','hever/adminer.css'=>'c9d1d11c','konya/adminer.css'=>'2b409696','lavender-light/adminer.css'=>'bf03f5d7','lucas-sandery/adminer.css'=>'6596353','mancave/adminer-dark.css'=>'d9169f12','mvt/adminer.css'=>'ebd3afdc','nette/adminer.css'=>'a8babfc5','ng9/adminer.css'=>'488583cf','nicu/adminer.css'=>'bded6cdf','pappu687/adminer.css'=>'b58d128c','paranoiq/adminer.css'=>'64d27e5','pepa-linha/adminer.css'=>'baf25f0','pokorny/adminer.css'=>'ee9eea6d','price/adminer.css'=>'81be9a85','rmsoft/adminer.css'=>'6cd4a237','rmsoft_blue-dark/adminer.css'=>'32102a8','rmsoft_blue/adminer.css'=>'7d8d5b18','win98/adminer.css'=>'d20077a7',];}function
version_iframe(){return(isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"<noscript><iframe sandbox src='https://www.adminer.org/version/?current=".VERSION."&amp;noscript=1'></iframe></noscript>");}function
next_release(){$nh=(int)$_COOKIE["adminer_next"];if($nh<=0)return"";$Og=max(0,floor(($nh-time())/60));$Ob=($Og>=48*60?floor($Og/24/60)." d":($Og>=60?floor($Og/60)." h":"$Og min"));$Ml=lang(107).": ".gmdate("Y-m-d H:i",$nh)." UTC";return" <a href='https://www.adminer.org/#download'".target_blank()." id='next-release' title='$Ml'>⏳ $Ob</a>";}function
get_nonce(){static$ph;if(!$ph)$ph=base64_encode(rand_string());return$ph;}function
page_messages($i){$xm=preg_replace('~^[^?]*~','',$_SERVER["REQUEST_URI"]);$Gg=idx($_SESSION["messages"],$xm);if($Gg){echo"<div class='message'>".implode("</div>\n<div class='message'>",$Gg)."</div>".script("messagesPrint();");unset($_SESSION["messages"][$xm]);}if($i)echo"<div class='error'>$i</div>\n";if(adminer()->error)echo"<div class='error'>".adminer()->error."</div>\n";}function
page_footer($Pg=""){echo"</div>\n\n<div id='foot' class='foot'>\n<div id='menu' role='navigation' aria-label='".lang(106)."'>\n";adminer()->navigation($Pg);echo"</div>\n";if($Pg!="auth")echo'<form method="post">
<p class="logout">
<span title="',lang(41),'">',h($_GET["username"])."\n",'</span>
<input type=\'submit\' name=\'logout\' value=\'',lang(108),'\' id=\'logout\'>
',adminer()->donation()."\n",input_token(),'</form>
';echo"</div>\n\n",script("setupSubmitHighlight(document);");}function
int32($Yg){while($Yg>=2147483648)$Yg-=4294967296;while($Yg<=-2147483649)$Yg+=4294967296;return(int)$Yg;}function
long2str(array$W,$Tm){$Vj='';foreach($W
as$X)$Vj
.=pack('V',$X);if($Tm)return
substr($Vj,0,end($W));return$Vj;}function
str2long($Vj,$Tm){$W=array_values(unpack('V*',str_pad($Vj,4*ceil(strlen($Vj)/4),"\0")));if($Tm)$W[]=strlen($Vj);return$W;}function
xxtea_mx($dn,$cn,$el,$Cf){return
int32((($dn>>5&0x7FFFFFF)^$cn<<2)+(($cn>>3&0x1FFFFFFF)^$dn<<4))^int32(($el^$cn)+($Cf^$dn));}function
encrypt_string($Yk,$v){if($Yk=="")return"";$v=array_values(unpack("V*",pack("H*",md5($v))));$W=str2long($Yk,true);$Yg=count($W)-1;$dn=$W[$Yg];$cn=$W[0];$ej=floor(6+52/($Yg+1));$el=0;while($ej-->0){$el=int32($el+0x9E3779B9);$Nc=$el>>2&3;for($ii=0;$ii<$Yg;$ii++){$cn=$W[$ii+1];$Xg=xxtea_mx($dn,$cn,$el,$v[$ii&3^$Nc]);$dn=int32($W[$ii]+$Xg);$W[$ii]=$dn;}$cn=$W[0];$Xg=xxtea_mx($dn,$cn,$el,$v[$ii&3^$Nc]);$dn=int32($W[$Yg]+$Xg);$W[$Yg]=$dn;}return
long2str($W,false);}function
decrypt_string($Yk,$v){if($Yk=="")return"";if(!$v)return
false;$v=array_values(unpack("V*",pack("H*",md5($v))));$W=str2long($Yk,false);$Yg=count($W)-1;$dn=$W[$Yg];$cn=$W[0];$ej=floor(6+52/($Yg+1));$el=int32($ej*0x9E3779B9);while($el){$Nc=$el>>2&3;for($ii=$Yg;$ii>0;$ii--){$dn=$W[$ii-1];$Xg=xxtea_mx($dn,$cn,$el,$v[$ii&3^$Nc]);$cn=int32($W[$ii]-$Xg);$W[$ii]=$cn;}$dn=$W[$Yg];$Xg=xxtea_mx($dn,$cn,$el,$v[$ii&3^$Nc]);$cn=int32($W[0]-$Xg);$W[0]=$cn;$el=int32($el-0x9E3779B9);}return
long2str($W,true);}$Ei=[];if($_COOKIE["adminer_permanent"]){foreach(explode(" ",$_COOKIE["adminer_permanent"])as$X){list($v)=explode(":",$X);$Ei[$v]=$X;}}function
add_invalid_login(){$Na=get_temp_dir()."/adminer-invalid";foreach(glob("$Na*")?:[$Na]as$l){$n=file_open_lock($l);if($n)break;}if(!$n)$n=file_open_lock("$Na-".rand_string());if(!$n)return;$pf=json_decode(stream_get_contents($n),true);$Jl=time();if($pf){foreach($pf
as$qf=>$X){if($X[0]<$Jl)unset($pf[$qf]);}}$nf=&$pf[adminer()->bruteForceKey()];if(!$nf)$nf=[$Jl+30*60,0];$nf[1]++;file_write_unlock($n,json_encode($pf));}function
check_invalid_login(array&$Ei){$pf=[];foreach(glob(get_temp_dir()."/adminer-invalid*")as$l){$n=file_open_lock($l);if($n){$pf=json_decode(stream_get_contents($n),true);file_unlock($n);break;}}$v=adminer()->bruteForceKey();$nf=idx($pf,$v,[]);$oh=($nf[1]>29?$nf[0]-time():0);if($oh>0){$i=lang(109,ceil($oh/60));if($_SERVER["HTTP_X_FORWARDED_FOR"]!=""&&$v==$_SERVER["REMOTE_ADDR"])$i
.='<br>'.lang(110,'<b>login-reverse-proxy</b>'," href='https://www.adminer.org/plugins/?version=".VERSION."'".target_blank());auth_error($i,$Ei,false);}}function
password_required(){static$I;if($I===null){$I=(bool)get_session("password_required");if(!$I){$Sb=adminer()->credentials();$I=!is_object(Driver::connect($Sb[0],$Sb[1],""));if($I)set_session("password_required",true);}}return$I;}function
require_password_link($E){$Ug="<a href='https://www.adminer.org/password/'".target_blank().">".lang(111)."</a>";if(!function_exists('password_hash'))return" $Ug";$Hi=($E!==null?$E:base64_encode(substr(hex2bin(rand_string()),0,12)));$ye=password_hash($Hi,PASSWORD_DEFAULT);$l="adminer-plugins.php";$rd=file_exists("adminer-plugins.php");if($rd)$lf=($E!==null?lang(112,"<b>$l</b>"):lang(113,"<b>$l</b>","<b>$Hi</b>"));else{$l="<button name='password_less' value='".h($ye)."' class='link'>$l</button>";$lf=($E!==null?lang(114,$l):lang(115,$l,"<b>$Hi</b>"));}$bg="\t<a>new</a> Adminer\\Password(<span class='jush-apo'>'".h($ye)."'</span>),";$I="<p>$lf
<pre><code class='jush'>".($rd?$bg:"&lt;?php\n<a>return</a> <a>array</a>(\n$bg\n);")."</code></pre>
<p>$Ug
";return" <a href='#password-less' class='toggle'>".lang(116)."</a>
<div id='password-less' class='hidden'>".($rd?$I:"<form method='post'>\n".$I.input_token()."</form>")."</div>";}if(preg_match('~^[-\w$./]+$~',$_POST["password_less"])&&verify_token()){header("Content-Type: application/octet-stream");header("Content-Disposition: attachment; filename=adminer-plugins.php");echo"<?php\nreturn array(\n\tnew Adminer\\Password('$_POST[password_less]'),\n);\n";exit;}$Ea=$_POST["auth"];if($Ea&&(!adminer()->verifyLoginToken()||verify_token())){session_regenerate_id();$Om=$Ea["driver"];$N=$Ea["server"];$Gm=$Ea["username"];$E=(string)$Ea["password"];$g=$Ea["db"];set_password($Om,$N,$Gm,$E);$_SESSION["db"][$Om][$N][$Gm][$g]=true;if($Ea["permanent"]){$v=implode("-",array_map('base64_encode',[$Om,$N,$Gm,$g]));$Yi=adminer()->permanentLogin(true);$Ei[$v]="$v:".base64_encode($Yi?encrypt_string($E,$Yi):"");cookie("adminer_permanent",implode(" ",$Ei));}if(!array_diff(array_keys($_POST),["auth","token"])||$Om!=DRIVER||$N!=SERVER||$Gm!==$_GET["username"]||$g!=DB)redirect(auth_url($Om,$N,$Gm,$g));}elseif($_POST["logout"]&&(!$_SESSION["token"]||verify_token())){Driver::disconnect();foreach(["pwds","db","dbs","queries"]as$v)set_session($v,null);unset_permanent($Ei);redirect(substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1),lang(117).' '.lang(118," href='https://www.adminer.org/donation/'".target_blank()));}elseif($Ei&&!$_SESSION["pwds"]){session_regenerate_id();$Yi=adminer()->permanentLogin();foreach($Ei
as$v=>$X){list(,$ob)=explode(":",$X);list($Om,$N,$Gm,$g)=array_map('base64_decode',explode("-",$v));set_password($Om,$N,$Gm,decrypt_string(base64_decode($ob),$Yi));$_SESSION["db"][$Om][$N][$Gm][$g]=true;}}function
unset_permanent(array&$Ei){foreach($Ei
as$v=>$X){list($Om,$N,$Gm,$g)=array_map('base64_decode',explode("-",$v));if($Om==DRIVER&&$N==SERVER&&$Gm==$_GET["username"]&&$g==DB)unset($Ei[$v]);}cookie("adminer_permanent",implode(" ",$Ei));}function
auth_error($i,array&$Ei,$of=true){$wk=session_name();if(isset($_GET["username"])){header("HTTP/1.1 403 Forbidden");if(($_COOKIE[$wk]||$_GET[$wk])&&!$_SESSION["token"])$i=lang(119);elseif($of&&($E=get_password())!==null){restart_session();add_invalid_login();if($E===false)$i
.=($i?'<br>':'').lang(120,target_blank(),'<code>permanentLogin()</code>');set_password(DRIVER,SERVER,$_GET["username"],null);unset_permanent($Ei);}}if(!$_COOKIE[$wk]&&$_GET[$wk]&&ini_bool("session.use_only_cookies"))$i=lang(121);$mi=session_get_cookie_params();cookie("adminer_key",($_COOKIE["adminer_key"]?:rand_string()),$mi["lifetime"]);if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();page_header(lang(43),$i,null);echo"<form method='post'>\n","<div>";if($_SERVER["HTTP_SEC_FETCH_SITE"]=="same-origin"&&hidden_fields($_POST,["auth","token"]))echo"<p class='message'>".lang(122)."\n";echo
input_token(),"</div>\n";adminer()->loginForm();echo"</form>\n";page_footer("auth");exit;}if(isset($_GET["username"])&&!class_exists('Adminer\Db')){unset($_SESSION["pwds"][DRIVER]);unset_permanent($Ei);page_header(lang(123),lang(124,implode(", ",Driver::$extensions)),false);page_footer("auth");exit;}$e='';if(isset($_GET["username"])&&is_string(get_password())){check_invalid_login($Ei);$Sb=adminer()->credentials();$e=Driver::connect($Sb[0],$Sb[1],$Sb[2]);if(is_object($e)){Db::$instance=$e;Driver::$instance=new
Driver($e);if($e->flavor)save_settings(["vendor-".DRIVER."-".SERVER=>get_driver(DRIVER)]);}}$hg=null;if(!is_object($e)||($hg=adminer()->login($_GET["username"],get_password()))!==true){$i=(is_string($e)?nl_br(h($e)):(is_string($hg)?$hg:lang(32))).(preg_match('~^ | $~',get_password())?'<br>'.lang(125):'');auth_error($i,$Ei);}if($_POST["logout"]&&$_SESSION["token"]&&!verify_token()){page_header(lang(108),lang(126));page_footer("db");exit;}if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();stop_session(true);$i='';if($_POST){if(!verify_token()){header("HTTP/1.1 403 Forbidden");$i=lang(126).' '.lang(127);}}elseif($_SERVER["REQUEST_METHOD"]=="POST"){header("HTTP/1.1 413 Content Too Large");$i=lang(128,"<b>post_max_size</b>");if(isset($_GET["sql"]))$i
.=' '.lang(129);}function
print_select_result($H,$Db=null,array$Xh=[],&$x=0,&$Oc=false){$dg=[];$u=[];$d=[];$U=[];$Wi=[];$Sc=[];$jm=[];$I=[];$Rg=$Oc;$Oc=false;for($q=0;(!$x||$q<$x)&&is_array($J=$H->fetch_row());$q++){if(!$q){echo"<div class='scrollable'>\n","<table class='nowrap odds'".($Rg?on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown'):"").">\n","<thead><tr>";for($zf=0;$zf<count($J);$zf++){$j=$H->fetch_field();$A=$j->name;$S=(isset($j->table)?$j->table:"");$Wh=(isset($j->orgtable)?$j->orgtable:"");$Vh=(isset($j->orgname)?$j->orgname:$A);$im=driver()->typeName($j);if($Xh&&JUSH=="sql")$dg[$zf]=($A=="table"?"table=":($A=="possible_keys"?"indexes=":null));elseif($Wh!=""){$ra=($S!=""?$S:$Wh);if($S!="")$I[$S]=$Wh;if(!isset($u[$ra])){if(!isset($Wi[$Wh])){$Wi[$Wh]=[];foreach(indexes($Wh,$Db)as$t){if($t["type"]=="PRIMARY"){$Wi[$Wh]=array_flip($t["columns"]);break;}}}$U[$ra]=$Wh;$u[$ra]=$Wi[$Wh];$d[$ra]=$Wi[$Wh];}if(isset($d[$ra][$Vh])){unset($d[$ra][$Vh]);$u[$ra][$Vh]=$zf;$dg[$zf]=$ra;}elseif($Rg&&isset($j->orgname)&&$j->db==DB&&!is_blob(["type"=>$im]))$Sc[$zf]=[$ra,$Vh,preg_match('~text|json|lob~',$im)];}$jm[$zf]=$im;echo"<th title='".h(trim(($Wh!=""?"$Wh.$Vh":($j->name!=$Vh?$Vh:""))." ".$im))."'>".h($A).($Xh?doc_link(['sql'=>"explain-output.html#explain_".strtolower($A),'mariadb'=>"explain/#the-columns-in-explain-select",]):"");}foreach($Sc
as$zf=>$bb){if($d[$bb[0]])unset($Sc[$zf]);}echo"<tbody>\n";}$Qe=[];foreach($u
as$ra=>$t){if($t&&!$d[$ra]){$s="";foreach($t
as$rb=>$zf){if($J[$zf]===null){$s=null;break;}$s
.="&where[".url_escape(bracket_escape($rb))."]=".url_escape($J[$zf]);}$Qe[$ra]=$s;}}echo"<tr>";foreach($J
as$v=>$X){$y="";if(isset($dg[$v])){if($Xh&&JUSH=="sql"){$S=$J[array_search("table=",$dg)];$y=ME.$dg[$v].url_escape($Xh[$S]!=""?$Xh[$S]:$S);}elseif(idx($Qe,$dg[$v])!==null)$y=ME."edit=".url_escape($U[$dg[$v]]).$Qe[$dg[$v]];}$Le=select_value($X,$y,['type'=>(preg_match('~binary~',$jm[$v])?'blob':$jm[$v])],null);$b="";$bb=idx($Sc,$v);if($bb&&idx($Qe,$bb[0])!==null&&is_utf8($X)){$Oc=true;$b=" data-name='".h("val[".bracket_escape($U[$bb[0]])."][".bracket_escape(substr($Qe[$bb[0]],1))."][".bracket_escape($bb[1])."]")."' data-text='".($bb[2]?1:0)."'".(html_entity_decode(strip_tags($Le),ENT_QUOTES,"UTF-8")!==$X?" data-value='".h($X)."'":"");}echo"<td".(preg_match(number_type(),$jm[$v])?" class='number'":"")."$b>$Le";}}$x=$q;echo($q?"</table>\n</div>":"<p class='message'>".lang(22))."\n";return$I;}function
textarea($A,$Y,$K=10,$vb=80,$Bf=JUSH,$gd=0,$Lf=""){echo"<textarea name='".h($A)."' rows='$K' cols='$vb' class='sqlarea jush-".h($Bf)."' spellcheck='false' wrap='off'".($gd?" data-error-line='$gd'":"").($Lf?" aria-labelledby='$Lf'":"").">\n";if(is_array($Y)){foreach($Y
as$X)echo
h($X[0])."\n\n\n";}else
echo
h($Y);echo"</textarea>";}function
select_input($b,array$B,$Y="",$Fi=""){if($B&&$Y!=""&&!isset($B[$Y]))$B=[$Y=>$Y]+$B;$zl=($B?"select":"input");return"<$zl$b".($B?"><option value=''>$Fi".optionlist($B,$Y,true)."</select>":" size='10' value='".h($Y)."' placeholder='$Fi'>");}function
json_row($v,$X=null,$jd=true){static$Nd=true;if($Nd)echo"{";if($v!=""){echo($Nd?"":",")."\n\t\"".addcslashes($v,"\r\n\t\"\\/").'": '.($X!==null?($jd?'"'.addcslashes($X,"\r\n\"\\/").'"':$X):'null');$Nd=false;}else{echo"\n}\n";$Nd=true;}}function
flat_collations(){$ub=collations();return(is_array(reset($ub))?call_user_func_array('array_merge',array_values($ub)):$ub);}function
edit_type($v,array$j,array$ub,array$Ud=[],array$zd=[]){$V=(string)$j["type"];echo"<td><select name='".h($v)."[type]' class='type' aria-labelledby='label-type'".on_help_value().">";if($V&&!array_key_exists($V,driver()->types())&&!isset($Ud[$V])&&!in_array($V,$zd))$zd[]=$V;$Zk=driver()->structuredTypes();if($Ud)$Zk[lang(130)]=$Ud;echo
optionlist(array_merge($zd,$Zk),$V),"</select><td>","<input name='".h($v)."[length]' value='".h($j["length"])."' size='3'".(!$j["length"]&&preg_match('~var(char|binary)$~',$V)?" class='required'":"")." aria-labelledby='label-length'>","<td class='options'>",($ub?"<input list='collations' name='".h($v)."[collation]'".option_types($V,'('.text_type().')$')." value='".h($j["collation"])."' placeholder='(".lang(131).")'>":''),(driver()->unsigned?"<select name='".h($v)."[unsigned]'".option_types($V,'^$|'.number_type()).'><option>'.optionlist(driver()->unsigned,$j["unsigned"]).'</select>':''),(isset($j['on_update'])?"<select name='".h($v)."[on_update]'".option_types($V,'timestamp|datetime').'>'.optionlist([""=>"(".lang(132).")","CURRENT_TIMESTAMP"],(preg_match('~^CURRENT_TIMESTAMP~i',$j["on_update"])?"CURRENT_TIMESTAMP":$j["on_update"])).'</select>':''),($Ud?"<select name='".h($v)."[on_delete]'".option_types($V,'`')."><option value=''>(".lang(133).")".optionlist(explode("|",driver()->onActions),$j["on_delete"])."</select>":"");}function
option_types($V,$jm){return" data-types='".h($jm)."'".(preg_match("~$jm~",$V)?"":" class='hidden'");}function
process_length($w){if(JUSH=="mssql"&&preg_match('~^\s*\(?\s*max\s*\)?\s*$~i',$w))return"(max)";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*(\d+)\s+(CHAR|BYTE)\s*\)?\s*$~i',$w,$_))return"($_[1] ".strtoupper($_[2]).")";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*\*\s*,\s*(-?\d+)\s*\)?\s*$~',$w,$_))return"(*,$_[1])";$dd=driver()->enumLength;return(preg_match("~^\\s*\\(?\\s*$dd(?:\\s*,\\s*$dd)*+\\s*\\)?\\s*\$~",$w)&&preg_match_all("~$dd~",$w,$lg)?"(".implode(",",$lg[0]).")":preg_replace('~^[0-9].*~','(\0)',preg_replace('~[^-0-9,+()[\]]~','',$w)));}function
process_in($X){$X=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$X);$nj="'(?:[^']|'')*+'";$yf=(preg_match("~^\\s*$nj(?:\\s*,\\s*$nj)*+\\s*\$~",$X)&&preg_match_all("~$nj~",$X,$lg)?array_map('Adminer\idf_unescape',$lg[0]):array_map('trim',explode(",",$X)));return"(".implode(", ",array_map('Adminer\q',$yf)).")";}function
process_between($X){$nj="('(?:[^']|'')*+')";$pj=(preg_match("~^\\s*$nj\\s+AND\\s+$nj\\s*\$~i",$X,$_)?[idf_unescape($_[1]),idf_unescape($_[2])]:preg_split('~\s+AND\s+~i',trim($X)));return(count($pj)==2?q($pj[0])." AND ".q($pj[1]):"NULL AND NULL");}function
process_type(array$j,$sb="COLLATE"){return" ".(is_user_type($j["type"])?idf_escape($j["type"]):$j["type"]).process_length($j["length"]).(preg_match(number_type(),$j["type"])&&in_array($j["unsigned"],driver()->unsigned)?" $j[unsigned]":"").(preg_match('~'.text_type().'~',$j["type"])&&$j["collation"]?" $sb ".(JUSH=="mssql"&&preg_match('~^\w+$~',$j["collation"])?$j["collation"]:q($j["collation"])):"");}function
process_field(array$j,array$gm){return[idf_escape(trim($j["field"])),process_type($gm),($j["null"]?" NULL":" NOT NULL"),default_value($j),(preg_match('~timestamp|datetime~',$j["type"])&&$j["on_update"]?" ON UPDATE $j[on_update]".process_length($j["length"]):(preg_match('~'.geometry_type().'~',$j["type"])&&$j["srid"]!=""?" SRID ".number($j["srid"]):"")),(support("comment")&&$j["comment"]!=""?" COMMENT ".q($j["comment"]):""),($j["auto_increment"]?auto_increment():null),];}function
default_value(array$j){if($j["default"]===null)return"";$h=str_replace("\r","",$j["default"]);$fe=$j["generated"];$R=!preg_match('~]$~',$j["length"])&&(preg_match('~char|binary|text|clob|json|enum|set|String~',$j["type"])||driver()->enumLength($j));$ni=(JUSH=="sqlite"||(JUSH=="sql"&&$j["default_sql"]&&!preg_match("~^(current_timestamp(\\(\\d*\\))?|[bx]'[\\da-f]*')$~i",$h)));return(in_array($fe,driver()->generated)?(JUSH=="mssql"?" AS ($h)".($fe=="VIRTUAL"?"":" $fe"):" GENERATED ALWAYS AS ($h) $fe"):(preg_match('~^GENERATED ~i',$h)?" $h":" DEFAULT ".(!$j["default_sql"]&&($R||preg_match('~^(?![a-z])~i',$h))?(JUSH=="sql"&&preg_match('~text|json~',$j["type"])?"(".q($h).")":q($h)):($ni?"($h)":$h))));}function
edit_fields(array$k,array$ub,$V="TABLE",array$Ud=[]){$k=array_values($k);$jc=(($_POST?$_POST["defaults"]:get_setting("defaults"))?"":" class='hidden'");$zb=(($_POST?$_POST["comments"]:get_setting("comments"))?"":" class='hidden'");echo"<thead><tr>\n",($V=="PROCEDURE"?"<td>":""),"<th id='label-name'>".($V=="TABLE"?lang(134):lang(135)),"<th id='label-type'>".lang(56)."<textarea id='enum-edit' rows='4' cols='12' wrap='off' hidden></textarea>".script("qs('#enum-edit').onblur = editingLengthBlur;"),"<th id='label-length'>".lang(136),"<th>".lang(137);if($V!="TABLE"&&support("routine_default"))echo"<th id='label-default'>".lang(59);if($V=="TABLE")echo"<th id='label-null'>NULL\n","<th><input type='radio' name='auto_increment_col' value=''><abbr id='label-ai' title='".lang(58)."'>A_I</abbr>",doc_link(['sql'=>"example-auto-increment.html",'mariadb'=>"auto_increment/",]),"<th id='label-default'$jc>".lang(59),(support("comment")?"<th id='label-comment'$zb>".lang(57):"");$Qf=!support("move_col");echo"<td>".icon("plus","add[".($Qf?count($k):0)."]","+",lang(138),($Qf?on('click','editingAddLastRow'):"")),"<tbody".on('click','editingClick').on('input','editingInput').on('keydown','editingKeydown').">\n";foreach($k
as$q=>$j){$q++;$Yh=$j[($_POST?"orig":"field")];$xc=(isset($_POST["add"][$q-1])||(isset($j["field"])&&!idx($_POST["drop_col"],$q)))&&(support("drop_col")||$Yh=="");echo"<tr".($xc?"":" hidden").">\n",($V=="PROCEDURE"?"<td>".html_select("fields[$q][inout]",explode("|",driver()->inout),$j["inout"]):"")."<th>",(support("move_col")?icon("move","","↕",lang(139))." ":"");if($xc)echo"<input name='fields[$q][field]' value='".h($j["field"])."' data-maxlength='64' autocapitalize='off' aria-labelledby='label-name'".(isset($_POST["add"][$q-1])?" autofocus":"").">";echo
input_hidden("fields[$q][orig]",$Yh);edit_type("fields[$q]",$j,$ub,$Ud);if($V!="TABLE"&&support("routine_default"))echo"<td><input name='fields[$q][default]' value='".h($j["default"])."' aria-labelledby='label-default'>";if($V=="TABLE"){echo(JUSH=="sql"&&min_version(8,99)?"<input type='number' name='fields[$q][srid]'".option_types((string)$j["type"],geometry_type())." value='".h($j["srid"])."' min='0' placeholder='(SRID)' title='SRID'>":""),"<td><label class='block'>".checkbox("fields[$q][null]",1,$j["null"],"","","","label-null")."</label>","<td><label class='block'><input type='radio' name='auto_increment_col' value='$q'".($j["auto_increment"]?" checked":"")." aria-labelledby='label-ai'></label>","<td$jc>".html_select("fields[$q][generated]",array_merge(["","DEFAULT","DEFAULT SQL"],driver()->generated),$j["generated"],"","label-default")." ";$b=" name='fields[$q][default]' aria-labelledby='label-default'";$Y=h($j["default"]);echo(preg_match('~\n~',$j["default"])?"<textarea$b rows='2' cols='30' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$b value='$Y'>");if(support("comment")){$b=" name='fields[$q][comment]' data-maxlength='".(min_version(5.5)?1024:255)."' aria-labelledby='label-comment'";echo"<td$zb>".adminer()->commentInput('COLUMN',$b,$j["comment"]);}}echo"<td>",(support("move_col")?icon("plus","add[$q]","+",lang(138))." ":""),($Yh==""||support("drop_col")?icon("cross","drop_col[$q]","x",lang(140)):"");}}function
process_fields(array&$k){if($_POST["add"]){$k=array_values($k);array_splice($k,key($_POST["add"]),0,[[]]);}return$_POST["add"]||$_POST["drop_col"];}function
drop_create($Jc,$Pb,$Kc,$El,$Lc,$z,$Fg,$Dg,$Eg,$Eh,$jh){if($_POST["drop"])query_redirect($Jc,$z,$Fg);elseif($Eh=="")query_redirect($Pb,$z,$Eg);elseif(support("transaction_ddl")){driver()->begin();queries_redirect($z,$Dg,queries($Jc)&&queries($Pb)&&driver()->commit());driver()->rollback();}elseif($Eh!=$jh){$Rb=queries($Pb);queries_redirect($z,$Dg,$Rb&&queries($Jc));if($Rb&&$Kc)queries($Kc);}else
queries_redirect($z,$Dg,queries($El)&&queries($Lc)&&queries($Jc)&&queries($Pb));}function
create_trigger($Hh,array$J){$Ll=" $J[Timing] $J[Event]".(preg_match('~ OF~',$J["Event"])?" $J[Of]":"");return"CREATE TRIGGER ".idf_escape($J["Trigger"]).(JUSH=="mssql"?$Hh.$Ll:$Ll.$Hh).preg_replace('~[\s;]+$~',''," $J[Type]\n$J[Statement]").";";}function
q_dollar($R){$pc='$$';while(strpos($R.$pc,$pc)!=strlen($R))$pc='$_'.substr($pc,1);return$pc.$R.$pc;}function
routine_collate($tb){static$gb=[];if($tb&&!$gb){foreach(collations()as$fb=>$Lm){foreach((array)$Lm
as$X)$gb[$X]=$fb;}}return($gb[$tb]?"CHARACTER SET ".q($gb[$tb])." ":"")."COLLATE";}function
create_routine($Nj,array$J){$O=[];$k=$J["fields"];ksort($k);foreach($k
as$j){if($j["field"]!=""){$gf=(preg_match("~^(".driver()->inout.")\$~",$j["inout"])?$j["inout"]:"");$h=(support("routine_default")&&$j["default"]!=""?(JUSH=="mssql"?" = ":" DEFAULT ").$j["default"]:"");$O[]="\n  ".(JUSH=="mssql"?"@$j[field]".process_type($j).$h.($gf?" $gf":""):($gf?"$gf ":"").idf_escape($j["field"]).process_type($j,routine_collate($j["collation"])).$h);}}$mc="";$B=[];foreach(routine_options($Nj)as$v=>$Mm){$Y=idx($J["options"],$v,"");if($v=="DEFINER")$mc=($Y?" $v=".implode("@",array_map('Adminer\q',explode("@",$Y,2))):"");elseif(!$Mm){if($Y!="")$B[]="$v ".q($Y);}elseif($Y!=reset($Mm)&&in_array($Y,$Mm))$B[]=$Y;}$Of=$J["language"];$nc=preg_replace('~[\s;]+$~','',$J["definition"]);$Fc=(JUSH=="pgsql"||($Of&&$Of!="sql"));$li=($O?implode(",",$O)."\n":"");return"CREATE$mc $Nj ".table(trim($J["name"])).(JUSH=="mssql"&&$Nj=="PROCEDURE"?rtrim($li):" ($li)").($Nj=="FUNCTION"?"\nRETURNS".process_type($J["returns"],routine_collate($J["returns"]["collation"])):"").($Of?" LANGUAGE $Of":"").($B?"\n".implode(" ",$B):"").($Fc?" AS ".q_dollar("\n".trim($nc)."\n"):(JUSH=="mssql"?"\nAS":"")."\n$nc;");}function
remove_definer($G){$mc=implode("@",array_map('Adminer\idf_escape',explode("@",logged_user(),2)));return
preg_replace('(^([A-Z =]+) DEFINER='.preg_quote($mc).')','\1',$G);}function
object_name($V,$S,array$d){return
str_replace(["{table}","{columns}"],[$S,implode("_",$d)],adminer()->namePattern($V));}function
format_foreign_key(array$m,$A=""){$g=$m["db"];$rh=$m["ns"];return($A!=""?" CONSTRAINT ".idf_escape($A):"")." FOREIGN KEY (".implode(", ",array_map('Adminer\idf_escape',$m["source"])).") REFERENCES ".($g!=""&&$g!=$_GET["db"]?idf_escape($g).".":"").($rh!=""&&$rh!=$_GET["ns"]?idf_escape($rh).".":"").idf_escape($m["table"])." (".implode(", ",array_map('Adminer\idf_escape',$m["target"])).")".(preg_match("~^(".driver()->onActions.")\$~",$m["on_delete"])?" ON DELETE $m[on_delete]":"").(preg_match("~^(".driver()->onActions.")\$~",$m["on_update"])?" ON UPDATE $m[on_update]":"").($m["deferrable"]?" $m[deferrable]":"");}function
tar_file($l,$Ql){$I=pack("a100a8a8a8a12a12",$l,644,0,0,decoct($Ql->size),decoct(time()));$lb=8*32;for($q=0;$q<strlen($I);$q++)$lb+=ord($I[$q]);$I
.=sprintf("%06o\0 ",$lb);echo$I,str_repeat("\0",512-strlen($I));$Ql->send();echo
str_repeat("\0",511-($Ql->size+511)%512);}function
doc_version(){$tk=connection()->server_info;if(JUSH=='oracle'){preg_match('~(?:.* |^)(\d+)\.\d+\.\d+\.\d+\.\d+~s',$tk,$_);return($_[1]>=18?$_[1]:"19");}$yj=(JUSH=='sql'||connection()->flavor=='cockroach'?'~^\d+\.\d+~':'~^\d\.?\d~');$Pm=(preg_match($yj,$tk,$_)?$_[0]:"");if(JUSH=='mssql')return($Pm>=15?"sql-server-ver$Pm":($Pm==12?"azuresqldb-current":"sql-server-2017"));return$Pm;}function
doc_link(array$Ai,$Fl="📖"){$Pm=doc_version();$zm=['sql'=>"https://dev.mysql.com/doc/refman/$Pm/en/",'sqlite'=>"https://www.sqlite.org/",'pgsql'=>"https://www.postgresql.org/docs/".(connection()->flavor=='cockroach'?"current":$Pm)."/",'mssql'=>"https://learn.microsoft.com/en-us/sql/",'oracle'=>"https://docs.oracle.com/en/database/oracle/oracle-database/$Pm/",];if(connection()->flavor=='maria'){$zm['sql']="https://mariadb.com/kb/en/";$Ai['sql']=($Ai['mariadb']?:str_replace(".html","/",$Ai['sql']));}if(connection()->flavor=='cockroach'&&$Ai['cockroach']){$zm['pgsql']="https://docs.cockroachlabs.com/docs/v$Pm/";$Ai['pgsql']=$Ai['cockroach'];}return($Ai[JUSH]?" <a href='".h($zm[JUSH].$Ai[JUSH].(JUSH=='mssql'?"?view=$Pm":""))."'".target_blank()." class='doc' title='".lang(141)."'>$Fl</a>":"");}function
db_size($g){if(!connection()->select_db($g))return"?";$I=0;foreach(table_status()as$T)$I+=$T["Data_length"]+$T["Index_length"];return
adminer()->formatSizeValue($I);}function
set_utf8mb4($Pb){static$O=false;if(!$O&&preg_match('~\butf8mb4~i',$Pb)){$O=true;echo"SET NAMES ".charset(connection()).";\n\n";}}if(DB==""&&isset($_GET["ns"]))redirect(remove_from_uri('ns'),null,301);if(!(DB!=""?connection()->select_db(DB):isset($_GET["sql"])||isset($_GET["dump"])||isset($_GET["database"])||isset($_GET["processlist"])||isset($_GET["privileges"])||isset($_GET["user"])||isset($_GET["variables"])||$_GET["script"]=="connect")){if(DB!=""||$_GET["refresh"]){restart_session();set_session("dbs",null);}if(DB!="")page_header(lang(17).": ".h(DB),adminer()->error(),true,"","db");else{if(!isset($_GET["db"])&&support("single_db")){$f=adminer()->databases();if($f)redirect(ME."db=".url_escape($f[0]));}if($_POST["db"]&&!$i)queries_redirect(substr(ME,0,-1),lang(142),drop_databases($_POST["db"]));page_header(lang(143),$i,false);echo"<p class='links'>\n";foreach(['database'=>lang(144),'privileges'=>lang(77),'processlist'=>lang(86),'variables'=>lang(87),'status'=>lang(88),]as$v=>$X){if(support($v))echo"<a href='".h(ME)."$v='>$X</a>\n";}echo"<p>".lang(145,get_driver(DRIVER),"<b>".h(connection()->server_info)."</b>","<b>".connection()->extension."</b>")."\n","<p>".lang(146,"<b>".h(logged_user())."</b>")."\n";$f=adminer()->databases();$Ld=$_GET["filter"];if($Ld!=""){foreach($f
as$v=>$g){if(stripos($g,$Ld)===false)unset($f[$v]);}}if($f){$Zj=support("scheme");echo"<form method='post'>\n","<table class='checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n","<thead><tr>".(support("database")?"<td class='hover'>":"")."<th".(JUSH!='mssql'?" aria-sort='ascending'":"").">".lang(17).(get_session("dbs")!==null?" - <a href='".h(ME)."refresh=1'>".lang(147)."</a>":"")."<th>".lang(148)."<th>".lang(149)."<th>".lang(150)." - <a href='".h(ME)."dbsize=1'".on('click','ajaxSetHtml',ME."script=connect").">".lang(151)."</a>"."<tbody>\n";$f=($_GET["dbsize"]?count_tables($f):array_flip($f));$q=0;foreach($f
as$g=>$U){$Mj=h(preg_replace('~&db=[^&]*~','',ME))."db=".url_escape($g);$r="db-".($q++);echo"<tr>".(support("database")?"<td class='hover'>".checkbox("db[]",$g,in_array($g,(array)$_POST["db"]),"","","",$r):""),"<th><a href='$Mj' id='$r'>".h($g)."</a>";$tb=h(db_collation($g,[]));echo"<td>".(support("database")?"<a href='$Mj".($Zj?"&amp;ns=":"")."&amp;database=' title='".lang(73)."'>$tb</a>":$tb),"<td align='right'><a href='$Mj&amp;schema=' id='tables-".h($g)."' title='".lang(76)."'>".($_GET["dbsize"]?format_number($U):"?")."</a>","<td align='right' id='size-".h($g)."'>".($_GET["dbsize"]?db_size($g):"?"),"\n";}echo"</table>\n",(support("database")?"<div class='footer'><div>\n"."<fieldset><legend>".lang(152)." <span id='selected'></span></legend><div>\n"."<input type='hidden' name='all' value=''".on('click','countDbs').">\n"."<input type='submit' name='drop' value='".lang(153)."'".confirm().">\n"."</div></fieldset>\n"."</div></div>\n":""),input_token(),"</form>\n",script("tableCheck();");}$la=adminer();$Ji=($la
instanceof
Plugins?$la->plugins:[]);$Ic=($la
instanceof
Plugins?$la->drivers:[]);$uc=design_checksums();if($Ji||$Ic||$uc){$mb=($la
instanceof
Plugins?$la->checksums():[]);$yh=Plugins::officialChecksums();$um=function($ym){return" (<a href='$ym'".target_blank()." class='update'>".VERSION."</a>)";};$Ii=function($Hd)use($mb,$yh,$um){return($mb[$Hd]&&$yh[$Hd]&&$mb[$Hd]!==$yh[$Hd]?$um("https://www.adminer.org/plugins/?version=".VERSION):"");};echo"<div class='plugins'>\n","<h3>".lang(154)."</h3>\n<ul>\n";foreach($Ji
as$Gi){$wj=new
\ReflectionObject($Gi);$rc=Plugins::describe($Gi);echo"<li><b>".h(Plugins::pluginName($Gi))."</b>".($rc!=""?": $rc":"").$Ii(basename((string)$wj->getFileName(),'.php'))."\n";}foreach($Ic
as$r=>$A)echo"<li><b>".h($r)."</b>: ".h($A).$Ii(basename((string)$la->driverFiles[$r],'.php'))."\n";if($uc){$_h=official_design_checksums();foreach($uc
as$l=>$tc){list($A,$lb)=$tc;$zh=$_h["$A/$l"];echo"<li><b>".h($l)."</b>".h($A?": $A":"").($zh&&$zh!==$lb?$um("https://www.adminer.org/?version=".VERSION."#extras"):"")."\n";}}echo"</ul>\n";adminer()->pluginsLinks();echo"</div>\n";}}page_footer("db");exit;}adminer()->afterConnect();class
TmpFile{private$handler;var$size=0;function
__construct(){$this->handler=tmpfile();}function
write($Hb){$this->size+=strlen($Hb);fwrite($this->handler,$Hb);}function
send(){fseek($this->handler,0);fpassthru($this->handler);fclose($this->handler);}}if($_GET["select"]!=""&&($_POST["edit"]||$_POST["clone"])&&!$_POST["save"])$_GET["edit"]=$_GET["select"];if(isset($_GET["callf"]))$_GET["call"]=$_GET["callf"];if(isset($_GET["function"]))$_GET["procedure"]=$_GET["function"];if(isset($_GET["download"])){$a=$_GET["download"];$k=fields($a);header("Content-Type: application/octet-stream");$Mm=array_merge((array)$_GET["where"],(array)$_GET["val"]);header("Content-Disposition: attachment; filename=".friendly_url("$a-".implode("_",$Mm)).".".friendly_url($_GET["field"]));$M=[idf_escape($_GET["field"])];$H=driver()->select($a,$M,[where($_GET,$k)],$M);$J=($H?$H->fetch_row():[]);echo
driver()->value($J[0],$k[$_GET["field"]]);exit;}elseif(isset($_GET["table"])){$a=$_GET["table"];$k=fields($a);if(!$k)$i=adminer()->error();$T=table_status1($a);$A=adminer()->tableName($T);$i=$i?:h($T["Error"]);page_header(($k&&is_view($T)?$T['Engine']=='materialized view'?lang(155):lang(156):lang(157)).": ".($A!=""?$A:h($a)),$i,[],"",(!$k&&driver()->primary==""),($k?doc_link([JUSH=>driver()->tableHelp($a,is_view($T))]):""));$Lj=[];foreach($k
as$v=>$j)$Lj+=$j["privileges"];adminer()->selectLinks($T,(isset($Lj["insert"])||!support("table")?"":null));$yb=$T["Comment"];if($yb!="")echo"<p class='nowrap'>".lang(57).": ".adminer()->commentValue('TABLE',$yb)."\n";if($k)adminer()->tableStructurePrint($k,$T);function
tables_links(array$U){echo"<ul>\n";foreach($U
as$J){$y=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($J["ns"]),ME);echo"<li><a href='".h($y."table=".url_escape($J["table"]))."'>".($J["ns"]!=$_GET["ns"]?"<b>".h($J["ns"])."</b>.":"").h($J["table"])."</a>";}echo"</ul>\n";}$ef=driver()->inheritsFrom($a);if($ef){echo"<h3>".lang(158)."</h3>\n";tables_links($ef);}if(support("indexes")&&driver()->supportsIndex($T)){echo"<div>\n","<h3 id='indexes'>".lang(159)."</h3>\n";$u=indexes($a);if($u)adminer()->tableIndexesPrint($u,$T);if(driver()->supportsAlterIndex($T))echo'<p class="links hover"><a href="'.h(ME).'indexes='.url_escape($a).'">'.lang(160)."</a>\n";echo"</div>\n";}if(!is_view($T)&&driver()->supportsAlterTable($T)){if(fk_support($T)){echo"<div>\n","<h3 id='foreign-keys'>".lang(130)."</h3>\n";$Ud=foreign_keys($a);$wa=function_exists('Adminer\alter_table');if($Ud){echo"<table>\n","<thead><tr><th>".lang(161)."<th>".lang(162)."<th>".lang(133)."<th>".lang(132).($wa?"<td class='hover'>":"")."<tbody>\n";$q=0;foreach($Ud
as$A=>$m){$r="fk-".($q++);echo"<tr".(!is_int($A)?" title='".h($A)."'":"").">","<th id='$r'><i>".implode("</i>, <i>",array_map('Adminer\h',$m["source"]))."</i>";$y=($m["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($m["db"]),ME):($m["ns"]!=""?preg_replace('~&ns=[^&]*~',"&ns=".url_escape($m["ns"]),ME):ME));echo"<td><a href='".h($y."table=".url_escape($m["table"]))."'>".($m["db"]!=""&&$m["db"]!=DB?"<b>".h($m["db"])."</b>.":"").($m["ns"]!=""&&$m["ns"]!=$_GET["ns"]?"<b>".h($m["ns"])."</b>.":"").h($m["table"])."</a>","(<i>".implode("</i>, <i>",array_map('Adminer\h',$m["target"]))."</i>)","<td>".h($m["on_delete"]),"<td>".h($m["on_update"]),($wa?'<td class="hover"><a href="'.h(ME.'foreign='.url_escape($a).'&name='.url_escape($A)).'"'." id='$r-alter' aria-labelledby='$r-alter $r'>".lang(163).'</a>':''),"\n";}echo"</table>\n";}echo($wa?'<p class="links hover"><a href="'.h(ME).'foreign='.url_escape($a).'">'.lang(164)."</a>\n":''),"</div>\n";}if(support("check")){echo"<div>\n","<h3 id='checks'>".lang(165)."</h3>\n";$ib=driver()->checkConstraints($a);if($ib){echo"<table>\n";$q=0;foreach($ib
as$v=>$X){$r="check-".($q++);echo"<tr".($v!=$X?" title='".h($v)."'":"").">","<td id='$r'><code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($X)),80,"</code>"),"<td class='hover'><a href='".h(ME.'check='.url_escape($a).'&name='.url_escape($v))."' id='$r-alter' aria-labelledby='$r-alter $r'>".lang(163)."</a>","\n";}echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'check='.url_escape($a).'">'.lang(166)."</a>\n","</div>\n";}}if(support(is_view($T)?"view_trigger":"trigger")&&driver()->supportsAlterTable($T)){echo"<div>\n","<h3 id='triggers'>".lang(167)."</h3>\n";$dm=triggers($a);if($dm){echo"<table>\n";$q=0;foreach($dm
as$v=>$X){$r="trigger-".($q++);echo"<tr valign='top'><td>".h($X[0])."<td>".h($X[1])."<th id='$r'>".h($v)."<td class='hover'><a href='".h(ME.'trigger='.url_escape($a).'&name='.url_escape($v))."' id='$r-alter' aria-labelledby='$r-alter $r'>".lang(163)."</a>";$Nj=$X[2];if($Nj){$Pj=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($Nj["ns"]),ME).'function='.url_escape($Nj["function"]).'&name='.url_escape($Nj["name"]);echo", <a href='".h($Pj)."' title='".h($Nj["name"])."' id='$r-function' aria-labelledby='$r-function $r'>".lang(168)."</a>";}echo"\n";}echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'trigger='.url_escape($a).'">'.lang(169)."</a>\n","</div>\n";}$zk=driver()->shadowTables($a);if($zk){echo"<h3 id='shadow-tables'>".lang(170)."</h3>\n";tables_links($zk);}$df=driver()->inheritedTables($a);if($df){echo"<h3 id='partitions'>".lang(171)."</h3>\n";$pi=driver()->partitionsInfo($a);if($pi)echo"<p><code class='sql jush-".JUSH."'>BY ".h("$pi[partition_by]($pi[partition])")."</code>\n";tables_links($df);}}elseif(isset($_GET["schema"])){page_header(lang(76),"",[],h(DB.($_GET["ns"]?".$_GET[ns]":"")));function
schema_column($S,array$vj,array&$d){if(!isset($d[$S])){$d[$S]=0;foreach((array)idx($vj,$S)as$A=>$xj){if($A!=$S)$d[$S]=max($d[$S],schema_column($A,$vj,$d)+1);}}return$d[$S];}function
type_class($V){foreach(['char'=>'text','date'=>'time|year','binary'=>'blob','enum'=>'set',]as$v=>$X){if(preg_match("~$v|$X~",$V))return" class='$v'";}}$ql=[];$sl=[];$rl=[];$Ed=[];$da=($_GET["schema"]?:$_COOKIE["adminer_schema-".str_replace(".","_",DB)]);preg_match_all('~([^:]+):([-0-9.]+)x([-0-9.]+)(_|$)~',$da,$lg,PREG_SET_ORDER);foreach($lg
as$q=>$_){$ql[$_[1]]=[(float)$_[2],(float)$_[3]];$sl[]="\n\t'".js_escape($_[1])."': [ $_[2], $_[3] ]";}$L=[];$vj=[];$Ud=[];$ta=driver()->allFields();$De=[];$tl=[];foreach(table_status('',true)as$S=>$T){if(!is_view($T)){if(adminer()->tableName($T)!=""&&!$T["dependent"])$tl[$S]=$T;else$De[$S]=true;}}foreach($tl
as$S=>$T){$F=0;$L[$S]["fields"]=[];foreach($ta[$S]as$j){$F+=1.25;$Ed[$S][$j["field"]]=$F;$L[$S]["fields"][$j["field"]]=$j;}foreach(adminer()->foreignKeys($S)as$X){if($X["db"]==""&&$X["ns"]==""&&!$De[$X["table"]]){$Ud[$S][]=$X;$vj[$X["table"]][$S]=[];}}}$d=[];$je=[];$bn=[];$oe=[];foreach(array_keys($L)as$A)schema_column($A,$vj,$d);arsort($d);foreach($d
as$A=>$c){$Mg=null;foreach((array)idx($Ud,$A)as$X){if($X["table"]!=$A&&$L[$X["table"]])$Mg=($Mg===null?$d[$X["table"]]:min($Mg,$d[$X["table"]]));}$d[$A]=max($c,(int)$Mg-1);}$vl=[];foreach($L
as$A=>$S){$c=$d[$A];$je[$c][]=$A;$Il=.75*strlen($A);foreach($S["fields"]as$j)$Il=max($Il,.65*strlen($j["field"]));$vl[$A]=ceil($Il)+1;$bn[$c]=max(idx($bn,$c,0),$vl[$A]);}foreach($Ud
as$A=>$Lm){foreach($Lm
as$X){$ne=$d[$A]+(idx($d,$X["table"],$d[$A])>$d[$A]?1:0);$oe[$ne]=idx($oe,$ne,0)+1;}}ksort($je);$Be=0;$an=0;$wb=0;$Ui=null;$ol=[];foreach($je
as$c=>$U){if($Ui!==null){$wb=round($wb+$bn[$Ui]+1.7+idx($oe,$c,0)*.1,1);$C=[];foreach($U
as$A){$el=0;$Nb=0;$gh=array_keys((array)idx($vj,$A));foreach((array)idx($Ud,$A)as$X)$gh[]=$X["table"];foreach($gh
as$Zg){if($L[$Zg]&&$d[$Zg]<$c){$el+=$L[$Zg]["pos"][0];$Nb++;}}$C[$A]=($Nb?$el/$Nb:$Be);}asort($C);$U=array_keys($C);}$Tl=0;foreach($U
as$A){$F=1.25*count($L[$A]["fields"]);$L[$A]["pos"]=($ql[$A]?:[$Tl,$wb]);$ol[$A]=$L[$A]["pos"][1];$Tl+=2.5+$F;$Be=max($Be,$L[$A]["pos"][0]+2.5+$F);$an=max($an,round($L[$A]["pos"][1]+$bn[$c],1));if(!$ql[$A])$rl[]="\n\t'".js_escape($A)."': [ ".$L[$A]["pos"][0].", ".$L[$A]["pos"][1]." ]";}$Ui=$c;}$Uf=[];$Oa=[];foreach($Ud
as$A=>$Lm){foreach($Lm
as$X){$Al=idx($ol,$X["table"],$ol[$A]);$Ik=$ol[$A]+$bn[$d[$A]];$Kj=($Al-1>$Ik);$Sf=($Kj?$Ik+1:min($ol[$A],$Al)-1);$Na=idx($Oa,(string)$Sf,0);$Oa[(string)$Sf]=$Na+1;$Sf=round($Kj?min($Sf+$Na*.1,$Al-1):$Sf-$Na*.1,1);while($Uf[(string)$Sf])$Sf-=.0001;$L[$A]["references"][$X["table"]][(string)$Sf]=[$X["source"],$X["target"]];$vj[$X["table"]][$A][(string)$Sf]=$X["target"];$Uf[(string)$Sf]=true;}}echo'<div id="schema" style="height: ',$Be,'em; width: ',$an,'em;">
<script',nonce(),'>
const tablePos = {',implode(",",$sl)."\n",'};
const tablePosDefault = {',implode(",",$rl)."\n",'};
const em = qs(\'#schema\').offsetHeight / ',$Be,';
document.onmousemove = schemaMousemove;
document.onmouseup = event => schemaMouseup(event, \'',js_escape(DB),'\');
</script>
';foreach($L
as$A=>$S){echo"<div class='table'".on('mousedown','schemaMousedown')." style='top: ".$S["pos"][0]."em; left: ".$S["pos"][1]."em; width: ".$vl[$A]."em;'>",'<a href="'.h(ME).'table='.url_escape($A).'"><b>'.h($A)."</b></a>";foreach($S["fields"]as$j){$X='<span'.type_class($j["type"]).' title="'.h($j["type"].($j["length"]?"($j[length])":"").($j["null"]?" NULL":'')).'">'.h($j["field"]).'</span>';echo"<br>".($j["primary"]?"<i>$X</i>":$X);}foreach((array)$S["references"]as$Bl=>$xj){foreach($xj
as$Sf=>$sj){$Tf=$Sf-$S["pos"][1];$bl=($Tf>0?"left: 100%; width: calc($Tf"."em - 100%)":"left: $Tf"."em");$an=($Tf>0?"100%":(-$Tf)."em");$q=0;foreach($sj[0]as$Hk)echo"\n<div class='references' title='".h($Bl)."' id='refs$Sf-".($q++)."' style='$bl"."; top: ".$Ed[$A][$Hk]."em; padding-top: .5em;'>"."<div style='border-top: 1px solid gray; width: $an;'></div></div>";}}foreach((array)$vj[$A]as$Bl=>$xj){foreach($xj
as$Sf=>$Cl){$Tf=$Sf-$S["pos"][1];$q=0;foreach($Cl
as$_l)echo"\n<div class='references arrow' title='".h($Bl)."' id='refd$Sf-".($q++)."' style='left: $Tf"."em; top: ".$Ed[$A][$_l]."em;'>"."<div style='height: .5em; border-bottom: 1px solid gray; width: ".(-$Tf)."em;'></div>"."</div>";}}echo"\n</div>\n";}foreach($L
as$A=>$S){foreach((array)$S["references"]as$Bl=>$xj){if($L[$Bl]){foreach($xj
as$Sf=>$sj){$Ng=$Be;$tg=-10;foreach($sj[0]as$v=>$Hk){$Li=$S["pos"][0]+$Ed[$A][$Hk];$Mi=$L[$Bl]["pos"][0]+$Ed[$Bl][$sj[1][$v]];$Ng=min($Ng,$Li,$Mi);$tg=max($tg,$Li,$Mi);}echo"<div class='references' id='refl$Sf' style='left: $Sf"."em; top: $Ng"."em; padding: .5em 0;'><div style='border-right: 1px solid gray; margin-top: 1px; height: ".($tg-$Ng)."em;'></div></div>\n";}}}}echo'</div>
<p class="links"><a href="',h(ME."schema=".url_escape($da)),'" id="schema-link">',lang(172),'</a>
';}elseif(isset($_GET["dump"])){$a=$_GET["dump"];if($_POST&&!$i){$h=["auto_increment"=>''];foreach(["type","routine","event","trigger"]as$gl){if(support($gl))$h[$gl."s"]='';}save_settings(array_intersect_key($_POST+$h,array_flip(["output","format","db_style","schema_style","table_style","data_style"])+$h),"adminer_export");$sa=(DB==""||$_GET["ns"]==="");$U=array_flip((array)$_POST["tables"])+array_flip((array)$_POST["data"]);$vd=dump_headers((count($U)==1?key($U):DB),($sa||count($U)>1));$vf=preg_match('~sql~',$_POST["format"]);if($vf){echo"-- Adminer ".VERSION." ".get_driver(DRIVER)." ".str_replace("\n"," ",connection()->server_info)." dump\n\n";if(JUSH=="sql"){echo"SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
".($_POST["data_style"]?"SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';
":"")."
";connection()->query("SET time_zone = '+00:00'");connection()->query("SET sql_mode = ''");}}$bl=$_POST["db_style"];$f=[DB];if(DB==""){$f=$_POST["databases"];if(is_string($f))$f=explode("\n",rtrim(str_replace("\r","",$f),"\n"));}foreach((array)$f
as$g){adminer()->dumpDatabase($g);if(connection()->select_db($g)){if($vf&&$bl)echo
use_sql($g,$bl).";\n\n";foreach(($_GET["ns"]===""?(array)$_POST["schemas"]:(DB!=""||!support("scheme")?[""]:adminer()->schemas()))as$L){if($L!=""){if(DB==""&&information_schema(DB,$L))continue;set_schema($L);}if($vf&&$_POST["schema_style"]&&function_exists('Adminer\use_schema_sql'))echo
use_schema_sql($_GET["ns"],$_POST["schema_style"]).";\n\n";$Xk=($_POST["table_style"]||$_POST["data_style"]?table_status('',true):[]);$ud=[];$bc=[];foreach($Xk
as$A=>$T){if($sa||in_array($A,(array)$_POST["tables"]))$ud[$A]=$T;if($sa||in_array($A,(array)$_POST["data"]))$bc[$A]=$T;}if($vf){if($_POST["table_style"]=="DROP+CREATE"&&function_exists('Adminer\drop_sql'))echo
drop_sql($ud);if($_POST["data_style"]=="TRUNCATE+INSERT"&&function_exists('Adminer\truncate_all_sql')){$em=[];foreach($bc
as$A=>$T){if(!is_view($T)&&!($_POST["table_style"]=="DROP+CREATE"&&isset($ud[$A])))$em[]=$A;}echo
truncate_all_sql($em);}$fi="";if($_POST["types"]){foreach(types()as$r=>$V){$nc=type_definition($r);$vh=($nc["kind"]=='d'?"DOMAIN":"TYPE");if($nc["definition"])$fi
.=($bl!='DROP+CREATE'?"DROP $vh IF EXISTS ".table($V).";;\n":"")."CREATE $vh ".table($V)." $nc[definition];\n\n";else$fi
.="-- Could not export type ".preg_replace('~[\r\n]+~',' ',$V)."\n\n";}}if($_POST["routines"]){foreach(routines()as$J){$A=$J["ROUTINE_NAME"];$Nj=$J["ROUTINE_TYPE"];$cf=routine($J["SPECIFIC_NAME"],$Nj);if($cf["definition"]!=""){$Pb=create_routine($Nj,["name"=>$A]+$cf);set_utf8mb4($Pb);$fi
.=($bl!='DROP+CREATE'?"DROP $Nj IF EXISTS ".table($A).";;\n":"")."$Pb;\n\n";}else$fi
.="-- Could not export ".strtolower($Nj)." ".preg_replace('~[\r\n]+~',' ',$A)."\n\n";}}if($_POST["events"]){foreach(get_rows("SHOW EVENTS",null,"-- ")as$J){$Pb=remove_definer(get_val("SHOW CREATE EVENT ".idf_escape($J["Name"]),3));set_utf8mb4($Pb);$fi
.=($bl!='DROP+CREATE'?"DROP EVENT IF EXISTS ".idf_escape($J["Name"]).";;\n":"")."$Pb;;\n\n";}}echo($fi&&JUSH=='sql'?"DELIMITER ;;\n\n$fi"."DELIMITER ;\n\n":$fi);}if($_POST["table_style"]||$_POST["data_style"]){$Rm=[];$ui=[];$kj=[];foreach($Xk
as$A=>$T){if(isset($Xk[$T["partition_of"]]))$ui[$T["partition_of"]][]=$A;else$kj[]=$A;}$Uh=[];while($kj){$A=array_shift($kj);$Uh[$A]=$Xk[$A];$kj=array_merge((array)$ui[$A],$kj);}foreach($Uh
as$A=>$T){$S=array_key_exists($A,$ud);$Zb=(array_key_exists($A,$bc)&&!array_intersect((array)$ui[$A],array_keys($bc)));if($S||$Zb){$Ql=null;if($vd=="tar"){$Ql=new
TmpFile;ob_start([$Ql,'write'],1e5);}adminer()->dumpTable($A,($S?$_POST["table_style"]:""),(is_view($T)?2:0));if(is_view($T))$Rm[]=$A;elseif($Zb){$k=fields($A);$M=["*"];$Kb=convert_fields($k,$k);if($Kb)$M[]=substr($Kb,2);adminer()->dumpData($A,$_POST["data_style"],"",$M);}if($vf&&$_POST["triggers"]&&$S&&($dm=trigger_sql($A)))echo"\nDELIMITER ;;\n$dm\nDELIMITER ;\n";if($vd=="tar"){ob_end_flush();tar_file((DB!=""?"":"$g/")."$A.csv",$Ql);}elseif($vf)echo"\n";}}if($vf&&$_POST["table_style"]&&function_exists('Adminer\foreign_keys_sql')){foreach($ud
as$A=>$T){if(!is_view($T))echo
foreign_keys_sql($A);}}if($vf){foreach($Rm
as$Qm)adminer()->dumpTable($Qm,$_POST["table_style"],1);}if($vd=="tar")echo
pack("x1024");}}}}adminer()->dumpFooter();exit;}page_header(lang(82),$i,($_GET["export"]!=""?["table"=>$_GET["export"]]:[]),h(DB));echo'
<form method="post">
<table class="layout">
';$fc=['','USE','DROP+CREATE','CREATE'];$Xj=(JUSH=="mssql"?['','DROP+CREATE','CREATE']:$fc);$ul=['','DROP+CREATE','CREATE'];$ac=['','TRUNCATE+INSERT','INSERT'];if(JUSH=="sql")$ac[]='INSERT+UPDATE';$J=get_settings("adminer_export");if(!$J)$J=["output"=>"text","format"=>"sql","db_style"=>(DB!=""?"":"CREATE"),"schema_style"=>"","table_style"=>"DROP+CREATE","data_style"=>"INSERT"];echo"<tr><th>".lang(173)."<td>".html_radios("output",adminer()->dumpOutput(),$J["output"])."\n","<tr><th>".lang(174)."<td>".html_radios("format",adminer()->dumpFormat(),$J["format"])."\n",(JUSH=="sqlite"?"":"<tr><th>".lang(17)."<td>".html_select('db_style',$fc,$J["db_style"]).(support("type")?checkbox("types",1,$J["types"],lang(0)):"").(support("routine")?checkbox("routines",1,$J["routines"],lang(78)):"").(support("event")?checkbox("events",1,$J["events"],lang(80)):"")),(function_exists('Adminer\use_schema_sql')?"<tr><th>".lang(16)."<td>".html_select('schema_style',$Xj,$J["schema_style"]):""),"<tr><th>".lang(149)."<td>".html_select('table_style',$ul,$J["table_style"]).checkbox("auto_increment",1,$J["auto_increment"],lang(58)).(support("trigger")?checkbox("triggers",1,$J["triggers"],lang(167)):""),"<tr><th>".lang(175)."<td>".html_select('data_style',$ac,$J["data_style"]),'</table>
';adminer()->dumpPrint();echo'<p><input type=\'submit\' value=\'',lang(82),'\'>
',input_token(),'
<table',on('click','dumpClick'),'>
';$Ti=[];if($_GET["ns"]===""&&support("scheme")){echo"<thead><tr><th style='text-align: left;'>","<label class='block'><input type='checkbox' id='check-schemas' checked class='jsonly' title='".lang(176)."'".on('click','formCheck','^schemas\[').">".lang(16)."</label>","<tbody>\n";foreach(adminer()->schemas()as$L){if(!information_schema(DB,$L))echo"<tr><td>".checkbox("schemas[]",$L,true,$L,"","block")."\n";}}elseif(DB!=""){$jb=($a!=""?"":" checked");echo"<thead><tr>","<th style='text-align: left;'><label class='block'><input type='checkbox' id='check-tables'$jb class='jsonly' title='".lang(176)."'".on('click','formCheck','^tables\[').">".lang(157)."</label>","<th style='text-align: right;'><label class='block'>".lang(175)."<input type='checkbox' id='check-data'$jb class='jsonly' title='".lang(176)."'".on('click','formCheck','^data\[')."></label>","<tbody>\n";$Rm="";$xl=tables_list();foreach($xl
as$A=>$V){$Si=preg_replace('~_.*~','',$A);$jb=($a==""||$a==(substr($a,-1)=="%"?"$Si%":$A));$Xi="<tr><td>".checkbox("tables[]",$A,$jb,$A,"","block");if($V!==null&&!preg_match('~table~i',$V))$Rm
.="$Xi\n";else
echo"$Xi<td align='right'><label class='block'><span id='Rows-".h($A)."'></span>".checkbox("data[]",$A,$jb)."</label>\n";$Ti[$Si]++;}echo$Rm;if($xl)echo
script("ajaxSetHtml('".js_escape(ME)."script=db');");}else{$f=adminer()->databases();echo"<thead><tr><th style='text-align: left;'>","<label class='block'>".($f?"<input type='checkbox' id='check-databases'".($a==""?" checked":"")." class='jsonly' title='".lang(176)."'".on('click','formCheck','^databases\[').">":"").lang(17)."</label>","<tbody>\n";if($f){foreach($f
as$g){if(!information_schema($g)){$Si=preg_replace('~_.*~','',$g);echo"<tr><td>".checkbox("databases[]",$g,$a==""||$a=="$Si%",$g,"","block")."\n";$Ti[$Si]++;}}}else
echo"<tr><td><textarea name='databases' rows='10' cols='20'></textarea>";}echo'</table>
</form>
';$Nd=true;foreach($Ti
as$v=>$X){if($v!=""&&$X>1){echo($Nd?"<p>":" ")."<a href='".h(ME)."dump=".url_escape("$v%")."'>".h($v)."</a>";$Nd=false;}}}elseif(isset($_GET["privileges"])){page_header(lang(77));echo'<p class="links"><a href="'.h(ME).'user=">'.lang(177)."</a>";$H=connection()->query("SELECT User, Host FROM mysql.".(DB==""?"user":"db WHERE ".q(DB)." LIKE Db")." ORDER BY Host, User");$he=$H;if(!$H)$H=connection()->query("SELECT SUBSTRING_INDEX(CURRENT_USER, '@', 1) AS User, SUBSTRING_INDEX(CURRENT_USER, '@', -1) AS Host");echo"<form><p>\n";hidden_fields_get();echo
input_hidden("db",DB),($he?"":input_hidden("grant")),"<table class='odds'>\n","<thead><tr><th>".lang(41)."<th>".lang(39)."<td class='hover'><tbody>\n";$q=0;while($J=$H->fetch_assoc()){$r="user-".($q++);echo"<tr><td id='$r'>".h($J["User"]),"<td id='$r-host'>".h($J["Host"]),'<td class="hover"><a href="'.h(ME.'user='.url_escape($J["User"]).'&host='.url_escape($J["Host"])).'"'." id='$r-edit' aria-labelledby='$r-edit $r $r-host'>".lang(20)."</a>\n";}if(!$he||DB!="")echo"<tr><td><input name='user' autocapitalize='off'>","<td><input name='host' value='localhost' autocapitalize='off'>","<td class='hover'><input type='submit' value='".lang(20)."'>\n";echo"</table>\n","</form>\n";}elseif(isset($_GET["sql"])){$cg=driver()->lineComment();$Jk="(?:\\s|\xEF\xBB\xBF|".driver()->blockComment()."[\s\S]*?\\*/|(?:$cg)[^\n]*\n?|--\r?\n)";$Rk="~^(?:$Jk|;)*+(ATTACH|VACUUM\\b.*\\bINTO)\\b~is";if(!$i&&$_POST["export"]&&JUSH=="sqlite"&&preg_match($Rk,$_POST["query"],$_)!==0)$i=lang(178,preg_match('~ATTACH~i',$_[1])?'ATTACH':'VACUUM INTO');if(!$i&&$_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers("sql");if($_POST["format"]=="sql")echo"$_POST[query]\n";else{adminer()->dumpTable("","");adminer()->dumpData("","table",$_POST["query"]);adminer()->dumpFooter();}exit;}if(!$i&&$_POST["val"]){$oa=0;$cl=true;$cb=[];$Uj=0;foreach($_POST["val"]as$K)$Uj+=count($K);$Qa=$Uj>1&&driver()->begin();foreach($_POST["val"]as$ml=>$K){$S=bracket_escape($ml,true);$k=fields($S);$nl=indexes($S);foreach($K
as$s=>$J){parse_str(bracket_escape($s,true),$Z);$mm=[];foreach($Z["where"]as$v=>$X)$mm[bracket_escape($v,true)]=$X;if(!$k||$Z["null"]||array_diff_key($mm,$k)||!unique_array($mm,$nl)){$cl=false;break
2;}$O=[];$M=[];foreach($J
as$Df=>$X){$v=bracket_escape($Df,true);$j=idx($k,$v);if(!$j){$cl=false;break
3;}$O[idf_escape($v)]=(preg_match('~char|text~',$j["type"])||$X!=""?adminer()->processInput($j,$X):"NULL");$M[$Df]=$v;}$jj=where($Z,$k);if(!driver()->update($S,$O," WHERE $jj",0," ")){$cl=false;break
2;}$oa+=connection()->affected_rows;$d=[];foreach($M
as$v)$d[]=idf_escape($v);$vm=driver()->select($S,$d,[$jj],$d);$kh=($vm?$vm->fetch_row():[]);$zf=0;foreach($M
as$Df=>$v){$j=$k[$v];$al=['type'=>(preg_match('~binary~',$j["type"])?'blob':$j["type"])];$cb["val[$ml][$s][$Df]"]=select_value(idx($kh,$zf++),"",$al,null);}}}if($Qa&&$cl)$cl=driver()->commit();queries_redirect(null,lang(179,$oa),$cl);if($Qa&&!$cl)driver()->rollback();page_headers();page_messages($i);foreach($cb
as$A=>$X)echo"<div data-name='".h($A)."' hidden>$X</div>\n";exit;}restart_session();$He=&get_session("queries");$Ge=&$He[DB];if(!$i&&$_POST["clear"]){$Ge=[];redirect(remove_from_uri("history"));}stop_session();$ma=get_settings("adminer_import");if($_POST&&$ma)save_settings($ma,"adminer_import");page_header((isset($_GET["import"])?lang(81):lang(70)),$i);$gd=0;function
query_error_line($Fl,$Ah,$G,$bg){return
substr_count(substr($Fl,0,$Ah),"\n")+($bg?:substr_count(substr($G,0,strspn($G," \t\r\n")),"\n")+1);}if(!$i&&$_POST&&!(isset($_GET["import"])&&adminer()->importProcess())){$pc=driver()->delimiter;$n=false;$l="";if(!isset($_GET["import"]))$G=$_POST["query"];elseif($_POST["webfile"]){$Mk=adminer()->importServerPath();$Mk=(file_exists($Mk)?$Mk:"compress.zlib://$Mk.gz");$l=basename($Mk);$n=@fopen($Mk,"rb");$G=($n?fread($n,1e6):false);}else{$G=get_file("sql_file",true,$pc);$l=implode(", ",(array)$_FILES["sql_file"]["name"]);}if(is_string($G)){if(($Ag=ini_bytes("memory_limit"))!="-1")ini_set("memory_limit",max($Ag,strval(2*strlen($G)+memory_get_usage()+8e6)));if($G!=""&&strlen($G)<1e6){$ej=$G.(preg_match("~$pc\\s*\$~",$G)?"":$pc);if(!$Ge||first(end($Ge))!=$ej){restart_session();$Ge[]=[$ej,time()];set_session("queries",$He);stop_session();}}$Ah=0;$ij=0;$Xc=true;$Mb=false;$Hg=false;$Db=connect();if($Db&&DB!=""){$Db->select_db(DB);if($_GET["ns"]!="")set_schema($_GET["ns"],$Db);}$xb=0;$hd=[];$mj=driver()->quoteStart();$Ul=microtime(true);while($G!=""){if(!$Ah&&preg_match("~^$Jk*+DELIMITER\\s+(\\S+)~i",$G,$_)){$pc=preg_quote($_[1]);$G=substr($G,strlen($_[0]));$ij+=strlen($_[0]);}elseif(!$Ah&&JUSH=='pgsql'&&preg_match("~^($Jk*+COPY\\s+)[^;]+\\s+FROM\\s+stdin;~i",$G,$_)){$pc="\n\\\\\\.\r?\n";$Mb=true;$Ah=strlen($_[0]);}elseif(!$Ah&&JUSH=='pgsql'&&preg_match("~^$Jk*+\\\\connect[ \t][^\n]*~",$G,$_)){$pc="\n";$Hg=true;$Ah=strlen($_[0]);}else{preg_match("($pc\\s*|$mj|\$)",$G,$_,PREG_OFFSET_CAPTURE,$Ah);list($Wd,$F)=$_[0];if(!$Wd&&$n&&!feof($n))$G
.=fread($n,1e5);else{if(!$Wd&&rtrim($G)=="")break;$Ah=$F+strlen($Wd);if($Wd&&!preg_match("(^$pc)",$Wd)){$lj=driver()->quoteEnd($Wd);while(preg_match("($lj|\$)s",$G,$_,PREG_OFFSET_CAPTURE,$Ah)){$Vj=$_[0][0];if(!$Vj&&$n&&!feof($n))$G
.=fread($n,1e5);else{$Ah=$_[0][1]+strlen($Vj);if(!$_[1])break;}}}else{$ej=substr($G,0,$F+($Mb?3:0));$G=substr($G,$Ah);$fj=$ij;$ij+=$Ah;$Ah=0;if($Mb||$Hg){$pc=driver()->delimiter;$Mb=false;$Hg=false;}$qb="<code class='jush-".JUSH."'>".adminer()->sqlCommandQuery($ej)."</code>";if(preg_match("~^$Jk*+\$~",$ej)){echo($_POST["only_errors"]?"":"<pre>$qb</pre>\n");continue;}$Xc=false;$xb++;$Xi="<pre id='sql-$xb'>$qb</pre>\n";if(JUSH=="sqlite"&&preg_match($Rk,$ej,$_)!==0){echo$Xi,"<p class='error'>".lang(178,preg_match('~ATTACH~i',$_[1])?'ATTACH':'VACUUM INTO')."\n";$hd[]=" <a href='#sql-$xb'>$xb</a>";if(!$gd&&!isset($_GET["import"]))$gd=query_error_line($_POST["query"],$fj,$ej,0);if($_POST["error_stops"])break;}else{if(!$_POST["only_errors"]){echo$Xi;ob_flush();flush();}$P=microtime(true);if(JUSH=="pgsql"&&preg_match("~^$Jk*+\\\\connect\\s+(\"(?:[^\"]|\"\")+\"|[^\\s\";]+)\\s*;*\\s*\$~",$ej,$_)){$g=idf_unescape($_[1]);if(connection()->select_db($g)){if($Db)$Db->select_db($g);echo($_POST["only_errors"]?"":"<p class='message'>".lang(17).": ".h($g)." <span class='time'>(".format_time($P).")</span>\n");continue;}}elseif(connection()->multi_query($ej)&&$Db&&preg_match("~^$Jk*+USE\\b~i",$ej))$Db->query($ej);do{$H=connection()->store_result();if(connection()->error){echo($_POST["only_errors"]?$Xi:""),"<p class='error'>".lang(180).(connection()->errno?" (".connection()->errno.")":"").": ".adminer()->error()."\n";$hd[]=" <a href='#sql-$xb'>$xb</a>";if(!$gd&&!isset($_GET["import"]))$gd=query_error_line($_POST["query"],$fj,$ej,driver()->errorLine($ej));if($_POST["error_stops"])break
2;}else{$y=ME."sql=".url_escape(trim($ej));$Jl=" <span class='time'>(".format_time($P).")</span>".(strlen($y)<adminer()->sqlUrlLength()-100?" <a href='".h($y)."'>".lang(20)."</a>":"");$oa=connection()->affected_rows;$Um=($_POST["only_errors"]?"":driver()->warnings());$Vm="warnings-$xb";if($Um)$Jl
.=", <a href='#$Vm' class='toggle'>".lang(53)."</a>";$sd="";$td="explain-$xb";if(is_object($H)){$x=$_POST["limit"];$th=$x;$Oc=!$_POST["only_errors"];if($Oc)echo"<form method='post'>\n";$Xh=print_select_result($H,$Db,[],$th,$Oc);if(!$_POST["only_errors"]){$th=max($H->num_rows,$th);echo"<p class='sql-footer'>".($th?($x&&$th>$x?lang(181,$x):"").lang(182,$th):""),$Jl;if($Db&&preg_match("~^($Jk|\\()*+SELECT\\b~i",$ej)&&($sd=adminer()->explain($Db,$ej,$Xh))!="")echo", <a href='#$td' class='toggle'>Explain</a>";if($Oc)echo", <input type='submit' name='save' value='".lang(24)."' class='jsonly' disabled"." title='".lang(183)."'".on('click','sqlSave',lang(27)).">";$r="export-$xb";echo", <a href='#$r' class='toggle'>".lang(82)."</a><span id='$r' class='hidden'>: ".html_select("output",adminer()->dumpOutput(),$ma["output"])." ".html_select("format",adminer()->dumpFormat(),$ma["format"]).input_hidden("query",$ej)."<input type='submit' name='export' value='".lang(82)."'".($x?"":on('click','sqlExport')).">".input_token()."</span>\n"."</form>\n";}}else{if(preg_match("~^$Jk*+(CREATE|DROP|ALTER)$Jk++(DATABASE|SCHEMA)\\b~i",$ej)){restart_session();set_session("dbs",null);stop_session();}if(!$_POST["only_errors"])echo"<p class='message' title='".h(connection()->info)."'>".lang(184,$oa)."$Jl\n";}echo($Um?"<div id='$Vm' class='hidden'>\n$Um</div>\n":""),($sd!=""?"<div id='$td' class='hidden explain'>\n$sd</div>\n":"");}$P=microtime(true);}while(connection()->next_result());}}}}}if($Xc)echo"<p class='message'>".lang(185)."\n";else{$We=connection()->inTransaction();driver()->rollback();if($We)echo"<pre><code class='jush-".JUSH."'>ROLLBACK".(JUSH=="mssql"?" TRANSACTION":"")." -- Adminer</code></pre>\n";if($_POST["only_errors"])echo"<p class='message'>".($l!=""?"<b>".h($l).":</b> ":"").lang(186,$xb-count($hd))," <span class='time'>(".format_time($Ul).")</span>\n";elseif($hd&&$xb>1)echo"<p class='error'>".lang(180).": ".implode("",$hd)."\n";}}else
echo"<p class='error'>".upload_error($G)."\n";}echo'
<form method="post" enctype="multipart/form-data" id="form"';$wm="";if(!isset($_GET["import"]))echo
on('submit','sqlSubmit',remove_from_uri("sql|limit|error_stops|only_errors|history"),adminer()->sqlUrlLength());else
echo
on_upload_progress($wm);echo'>
';$pd="<input type='submit' value='".lang(187)."' title='Ctrl+Enter'>";if(!isset($_GET["import"])){$ej=$_GET["sql"];if($_POST)$ej=$_POST["query"];elseif($_GET["history"]=="all")$ej=$Ge;elseif($_GET["history"]!="")$ej=idx($Ge[$_GET["history"]],0);echo"<p>";textarea("query",$ej,20,80,JUSH,$gd,"title");echo($_POST?"":script("qs('textarea').focus();")),"<p>";adminer()->sqlPrintAfter();echo"$pd\n","<label>".lang(188).": <input type='number' name='limit' class='size' value='".h($_POST?$_POST["limit"]:$_GET["limit"])."'></label>\n";}else{$pe=(extension_loaded("zlib")?"[.gz]":"");echo"<fieldset><legend>".lang(189)."</legend><div>",($wm?input_hidden(ini_get("session.upload_progress.name"),$wm):""),"<label for='sql-file'>SQL$pe</label>: ".file_input(" name='sql_file[]' id='sql-file' multiple","\n$pd"),($wm?" <progress class='jsonly hidden' max='1' value='0'></progress>":""),"</div></fieldset>\n";$Te=adminer()->importServerPath();if($Te)echo"<fieldset><legend>".lang(190)."</legend><div>",lang(191,"<code>".h($Te)."$pe</code>")," <input type='submit' name='webfile' value='".lang(192)."'>","</div></fieldset>\n";adminer()->importPrint();echo"<p>";}echo
checkbox("error_stops",1,($_POST?$_POST["error_stops"]:isset($_GET["import"])||$_GET["error_stops"]),lang(193))."\n",checkbox("only_errors",1,($_POST?$_POST["only_errors"]:isset($_GET["import"])||$_GET["only_errors"]),lang(194))."\n",input_token();if(!isset($_GET["import"])&&$Ge){print_fieldset("history",lang(195),$_GET["history"]!="");for($X=end($Ge);$X;$X=prev($Ge)){$v=key($Ge);list($ej,$Jl,$Tc)=$X;$r="history-$v";echo'<div><a href="'.h(ME."sql=&history=$v")."\" class='hover' id='$r' aria-labelledby='$r $r-query'>".lang(20)."</a>"." <span class='time' title='".@date('Y-m-d',$Jl)."'>".@date("H:i:s",$Jl)."</span>"." <code class='sql jush-".JUSH."' id='$r-query'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim(preg_replace("~^(?:$cg).*~m",'',$ej))),80,"</code>").($Tc?" <span class='time'>($Tc)</span>":"")."</div>\n";}echo"<input type='submit' name='clear' value='".lang(196)."'>\n","<a href='".h(ME."sql=&history=all")."'>".lang(197)."</a>\n","</div></fieldset>\n";}echo'</form>
';}elseif(isset($_GET["edit"])){$a=$_GET["edit"];$k=fields($a);$Z=(isset($_GET["select"])?($_POST["check"]&&count($_POST["check"])==1?where_check($_POST["check"][0],$k):""):where($_GET,$k));$tm=(isset($_GET["select"])?$_POST["edit"]:$Z);foreach($k
as$A=>$j){if((!$tm&&!isset($j["privileges"]["insert"]))||adminer()->fieldName($j)=="")unset($k[$A]);}if($_POST&&!$i&&!isset($_GET["select"])){$z=relative_uri((string)$_POST["referer"]);if($_POST["insert"])$z=($tm?null:relative_uri());elseif(!preg_match('~^.+&select=.+$~',$z))$z=ME."select=".url_escape($a);$u=indexes($a);$nm=unique_array($_GET["where"],$u);$jj="\nWHERE $Z";if(isset($_POST["delete"]))queries_redirect($z,lang(198),driver()->delete($a,$jj,$nm?0:1));else{$O=[];foreach($k
as$A=>$j){$X=process_input($j);if($X!==false&&$X!==null)$O[idf_escape($A)]=$X;}if($tm){if(!$O)redirect($z);queries_redirect($z,lang(199),driver()->update($a,$O,$jj,$nm?0:1));if(is_ajax()){page_headers();page_messages($i);exit;}}else{$H=driver()->insert($a,$O);$Rf=($H?last_id($H):0);queries_redirect($z,lang(200,($Rf?" $Rf":"")),$H);}}}$J=null;$G="";$Jl="";if($Z){$M=[];$jk=["*"];foreach($k
as$A=>$j){if(isset($j["privileges"]["select"])){$Ba=($_POST["clone"]&&$j["auto_increment"]?"''":convert_field($j));$c=($Ba?"$Ba AS ":"").idf_escape($A);$M[]=$c;if($Ba)$jk[]=$c;}}$J=[];if(!support("table")){$M=["*"];$jk=$M;}if($M){$P=microtime(true);$H=driver()->select($a,$M,[$Z],$M,[],(isset($_GET["select"])?2:1));$G=str_replace("SELECT ".implode(", ",$M),"SELECT ".implode(", ",$jk),driver()->query);$Jl=format_time($P);if(!$H)$i=adminer()->error();else{$J=$H->fetch_assoc();if(!$J)$J=false;}if(isset($_GET["select"])&&(!$J||$H->fetch_assoc()))$J=null;}}if(!$k&&driver()->primary!=""){if(!$Z){$H=driver()->select($a,["*"],[],["*"]);$J=($H?$H->fetch_assoc():false);if(!$J)$J=[driver()->primary=>""];}if($J){foreach($J
as$v=>$X){if(!$Z)$J[$v]=null;$k[$v]=["field"=>$v,"null"=>($v!=driver()->primary),"auto_increment"=>($v==driver()->primary)];}}}if($_POST["save"]){$Ni=[];foreach((array)$_POST["fields"]as$v=>$X)$Ni[bracket_escape($v,true)]=$X;$J=$Ni+($J?$J:[]);}edit_form($a,$k,$J,$tm,$i,$G,$Jl);}elseif(isset($_GET["create"])){function
referencable_primary($lk){$I=[];foreach(table_status('',true)as$pl=>$S){if($pl!=$lk&&!$S["dependent"]&&fk_support($S)){foreach(fields($pl)as$j){if($j["primary"]){if($I[$pl]){unset($I[$pl]);break;}$I[$pl]=$j;}}}}return$I;}$a=$_GET["create"];$ri=driver()->partitionBy;$vi=($ri&&$a!=""?driver()->partitionsInfo($a):[]);$uj=referencable_primary($a);$Ud=[];foreach($uj
as$pl=>$j)$Ud[str_replace("`","``",$pl)."`".str_replace("`","``",$j["field"])]=$pl;$ai=[];$T=[];$qh=false;if($a!=""){$ai=fields($a);$T=table_status1($a);$qh=(count($T)<2);}$wa=($a==""||driver()->supportsAlterTable($T));$J=$_POST;$J["fields"]=(array)$J["fields"];if($J["auto_increment_col"])$J["fields"][$J["auto_increment_col"]]["auto_increment"]=true;if($_POST&&!$i)save_settings(["comments"=>$_POST["comments"],"defaults"=>$_POST["defaults"]]);if($_POST&&!process_fields($J["fields"])&&!$i){if($_POST["drop"])queries_redirect(substr(ME,0,-1),lang(201),drop_tables([$a]));else{$k=[];$ta=[];$_m=false;$Sd=[];$Zh=reset($ai);$qa=" FIRST";foreach($J["fields"]as$j){$m=$Ud[$j["type"]];$gm=($m!==null?$uj[$m]:$j);if($j["field"]!=""){if(!$j["generated"])$j["default"]=null;$j["default_sql"]=($j["generated"]=="DEFAULT SQL");$cj=process_field($j,$gm);$ta[]=[$j["orig"],$cj,$qa];if(!$Zh||$cj!==process_field($Zh,$Zh)){$k[]=[$j["orig"],$cj,$qa];if($j["orig"]!=""||$qa||(JUSH=="sqlite"&&$j["comment"]!=""))$_m=true;}if($m!==null)$Sd[idf_escape($j["field"])]=($a!=""&&JUSH!="sqlite"?"ADD":" ").format_foreign_key(['table'=>$Ud[$j["type"]],'source'=>[$j["field"]],'target'=>[$gm["field"]],'on_delete'=>$j["on_delete"],],object_name("FOREIGN",trim($J["name"]),[$j["field"]]));$qa=" AFTER ".idf_escape($j["field"]);}elseif($j["orig"]!=""){$_m=true;$k[]=[$j["orig"]];}if($j["orig"]!=""){$Zh=next($ai);if(!$Zh)$qa="";}}$ti=[];if(in_array($J["partition_by"],$ri)){foreach($J
as$v=>$X){if(preg_match('~^partition~',$v))$ti[$v]=$X;}foreach($ti["partition_names"]as$v=>$A){if($A==""){unset($ti["partition_names"][$v]);unset($ti["partition_values"][$v]);}}$ti["partition_names"]=array_values($ti["partition_names"]);$ti["partition_values"]=array_values($ti["partition_values"]);if($ti==$vi)$ti=[];}elseif(preg_match("~partitioned~",$T["Create_options"]))$ti=null;$Cg=lang(202);if($a==""){cookie("adminer_engine",$J["Engine"]);$Cg=lang(203);}$A=trim($J["name"]);$z=ME.(support("table")?"table=":"select=").url_escape($A);$yb=($J["Comment"]!=$T["Comment"]?$J["Comment"]:null);$ad=($J["Engine"]&&$J["Engine"]!=$T["Engine"]?$J["Engine"]:"");$H=alter_table($a,$A,(JUSH=="sqlite"&&($_m||$Sd||$yb!==null||$ad)?$ta:$k),$Sd,$yb,$ad,($J["Collation"]&&$J["Collation"]!=$T["Collation"]?$J["Collation"]:""),($J["Auto_increment"]!=""?number($J["Auto_increment"]):""),$ti);if($H&&!Queries::$queries&&$a!=""&&!$k&&!$Sd)redirect($z);queries_redirect($z,$Cg,$H);}}$Vk=($a!=""?"alter":"create");page_header(($a!=""?lang(51):lang(83)),$i,["table"=>$a],h($a),$qh,doc_link(['sql'=>"$Vk-table.html",'mariadb'=>($a!=""?"$Vk-table":""),]));if(!$_POST){$jm=driver()->types();$J=["Engine"=>$_COOKIE["adminer_engine"],"fields"=>[["field"=>"","type"=>(isset($jm["int"])?"int":(isset($jm["integer"])?"integer":"")),"on_update"=>""]],"partition_names"=>[""],];if($a!=""){$J=$T;$J["name"]=$a;$J["fields"]=[];if(!$_GET["auto_increment"])$J["Auto_increment"]="";foreach($ai
as$j){if($j["generated"])$j["default"]=ltrim($j["default"]);$j["generated"]=$j["generated"]?:(isset($j["default"])?($j["default_sql"]?"DEFAULT SQL":"DEFAULT"):"");$J["fields"][]=$j;}if($ri){$J+=$vi;$J["partition_names"][]="";$J["partition_values"][]="";}}}$ub=flat_collations();$bd=driver()->engines();foreach($bd
as$ad){if(!strcasecmp($ad,$J["Engine"])){$J["Engine"]=$ad;break;}}$og=max_input_vars(13,20);if($og){$De=(count($J["fields"])>$og?"":" hidden");echo"<p".($De?" id='max-fields' data-columns='$og'":"")." class='error$De'>".max_input_vars_error()."\n";}echo'
<form method="post" id="form">
<p>
';if(support("columns")||$a==""){echo
lang(204).": <input name='name'".($a==""&&!$_POST?" autofocus":"")." data-maxlength='64' value='".h($J["name"])."' autocapitalize='off'>\n",(!$wa?h($T["Engine"])."\n":($bd?html_select("Engine",[""=>"(".lang(205).")"]+$bd,$J["Engine"],on('change','helpClose').on_help_value())."\n":""));if($ub)echo"<datalist id='collations'>".optionlist($ub)."</datalist>\n",(preg_match("~sqlite|mssql~",JUSH)?"":"<input list='collations' name='Collation' value='".h($J["Collation"])."' placeholder='(".lang(131).")'>\n");echo"<input type='submit' value='".lang(24)."'>\n";}if(support("columns")&&$wa){echo"<div class='scrollable'>\n","<table id='edit-fields' class='nowrap'>\n";edit_fields($J["fields"],$ub,"TABLE",$Ud);echo"</table>\n",script("editFields();"),"</div>\n<p>\n",lang(58).": <input type='number' name='Auto_increment' class='size' value='".h($J["Auto_increment"])."'>\n",checkbox("defaults",1,($_POST?$_POST["defaults"]:get_setting("defaults")),lang(206),on('click','columnShowClick',6),"jsonly");$_b=($_POST?$_POST["comments"]:get_setting("comments"));if(support("comment")){echo
checkbox("comments",1,$_b,lang(57),on('click','editingCommentsClick',true),"jsonly").' ';$b=" name='Comment' data-maxlength='".(min_version(5.5)?2048:60)."'".($_b?"":" class='hidden'");echo
adminer()->commentInput('TABLE',$b,$J["Comment"]);}echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';}echo'
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(153),'\'',confirm(lang(207,$a)),'>
';if($ri&&(JUSH=='sql'||$a=="")){$si=preg_match('~RANGE|LIST~',$J["partition_by"]);print_fieldset("partition",lang(208),$J["partition_by"]);echo"<p>".html_select("partition_by",array_merge([""],$ri),$J["partition_by"],on('change','partitionByChange').on_help_value('.','PARTITION BY $&'))."\n","(<input name='partition' value='".h($J["partition"])."'>)\n",lang(209).": <input type='number' name='partitions' class='size".($si||!$J["partition_by"]?" hidden":"")."' value='".h($J["partitions"])."'>\n","<table id='partition-table'".($si?"":" class='hidden'").">\n","<thead><tr><th>".lang(210)."<th>".lang(211)."<tbody>\n";foreach($J["partition_names"]as$v=>$X)echo'<tr>','<td><input name="partition_names[]" value="'.h($X).'" autocapitalize="off"'.($v==count($J["partition_names"])-1?on('input','partitionNameChange'):'').'>','<td><input name="partition_values[]" value="'.h(idx($J["partition_values"],$v)).'">';echo"</table>\n</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["indexes"])){$a=$_GET["indexes"];$bf=["PRIMARY","UNIQUE","INDEX"];$T=table_status1($a,true);$Ze=driver()->indexAlgorithms($T);if(preg_match('~MyISAM|M?aria'.(min_version(5.6,'10.0.5')?'|InnoDB':'').'~i',$T["Engine"]))$bf[]="FULLTEXT";if(preg_match('~MyISAM|M?aria'.(min_version(5.7,'10.2.2')?'|InnoDB':'').'~i',$T["Engine"]))$bf[]="SPATIAL";if(min_version('',11.7)&&preg_match('~MyISAM|InnoDB~i',$T["Engine"]))$bf[]="VECTOR";$u=indexes($a);$k=fields($a);$Wi=[];if(JUSH=="mongo"){$Wi=$u["_id_"];unset($bf[0]);unset($u["_id_"]);}$J=$_POST;if($J)save_settings(["index_options"=>$J["options"]]);if($_POST&&!$i&&!$_POST["add"]&&!$_POST["drop_col"]){$va=[];foreach($J["indexes"]as$t){$A=$t["name"];if(in_array($t["type"],$bf)){$d=[];$Yf=[];$sc=[];$Lh=[];$af=(support("partial_indexes")?$t["partial"]:"");$Ye=(in_array($t["algorithm"],$Ze)?$t["algorithm"]:"");$O=[];ksort($t["columns"]);foreach($t["columns"]as$v=>$c){if($c!=""){$w=idx($t["lengths"],$v);$qc=idx($t["descs"],$v);$Kh=idx($t["opclasses"],$v);$O[]=($k[$c]?idf_escape($c):$c).($w?"(".(+$w).")":"").($Kh!=""?" ".idf_escape($Kh):"").($qc?" DESC":"");$d[]=$c;$Yf[]=($w?:null);$sc[]=$qc;$Lh[]="$Kh";}}$qd=$u[$A];if($qd){ksort($qd["columns"]);ksort($qd["lengths"]);ksort($qd["descs"]);if($t["type"]==$qd["type"]&&array_values($qd["columns"])===$d&&(!$qd["lengths"]||array_values($qd["lengths"])===$Yf)&&array_values($qd["descs"])===$sc&&(!$qd["opclasses"]||array_values($qd["opclasses"])===$Lh)&&$qd["partial"]==$af&&(!$Ze||$qd["algorithm"]==$Ye)&&!$qd["invalid"]){unset($u[$A]);continue;}}if($d)$va[]=[$t["type"],$A,$O,$Ye,$af];}}foreach($u
as$A=>$qd)$va[]=[$qd["type"],$A,"DROP"];if(!$va)redirect(ME."table=".url_escape($a));queries_redirect(ME."table=".url_escape($a),lang(212),alter_indexes($a,$va));}page_header(lang(159),$i,["table"=>$a],h($a),false,doc_link(['sql'=>"create-index.html",]));$Gd=array_keys($k);if($_POST["add"]){foreach($J["indexes"]as$v=>$t){if($t["columns"][count($t["columns"])]!="")$J["indexes"][$v]["columns"][]="";}$t=end($J["indexes"]);if($t["type"]||array_filter($t["columns"],'strlen'))$J["indexes"][]=["columns"=>[1=>""]];}if(!$J){foreach($u
as$v=>$t){$u[$v]["name"]=$v;$u[$v]["columns"][]="";}$u[]=["columns"=>[1=>""]];$J["indexes"]=$u;}$Yf=(JUSH=="sql"||JUSH=="mssql");$Lh=driver()->indexOpclasses();$_k=($_POST?$_POST["options"]:get_setting("index_options"));$ch=[];foreach($bf
as$V)$ch[$V]=str_replace("{table}",$a,adminer()->namePattern($V));echo'
<form method="post">
<div class="scrollable">
<table class="nowrap odds">
<thead><tr>
<th id="label-type">',lang(213);$Re=" class='idxopts".($_k?"":" hidden")."'";if($Ze)echo"<th id='label-algorithm'$Re>".lang(214).doc_link(['sql'=>'create-index.html#create-index-storage-engine-index-types','mariadb'=>'storage-engine-index-types/',]);echo'<th><input type="submit" hidden>',lang(215).($Yf?"<span$Re> (".lang(216).")</span>":"");if($Yf||support("descidx"))echo
checkbox("options",1,$_k,lang(137),on('click','indexOptionsShow'),"jsonly")."\n";echo'<th id="label-name">',lang(217);if(support("partial_indexes"))echo"<th id='label-condition'$Re>".lang(218);echo'<td><noscript>',icon("plus","add[0]","+",lang(138)),'</noscript>
<tbody>
';if($Wi){echo"<tr><td>PRIMARY<td>";foreach($Wi["columns"]as$v=>$c)echo
select_input(" disabled",array_combine($Gd,$Gd),$c),"<label><input disabled type='checkbox'>".lang(65)."</label> ";echo"<td><td>\n";}$zf=1;foreach($J["indexes"]as$t){if(!$_POST["drop_col"]||$zf!=key($_POST["drop_col"])){echo"<tr><td>".html_select("indexes[$zf][type]",[-1=>""]+$bf,$t["type"],on('change','indexesChangeType',$ch),"label-type");if($Ze)echo"<td$Re>".html_select("indexes[$zf][algorithm]",array_merge([""],$Ze),$t['algorithm'],"","label-algorithm");echo"<td>";ksort($t["columns"]);$q=1;foreach($t["columns"]as$v=>$c){echo"<span>".select_input(" name='indexes[$zf][columns][$q]' title='".lang(55)."'".on('change','indexesChangeColumn',$ch),($k&&($c==""||$k[$c])?array_combine($Gd,$Gd):[]),$c)," <span$Re>",($Yf?"<input type='number' name='indexes[$zf][lengths][$q]' class='size' value='".h(idx($t["lengths"],$v))."' title='".lang(136)."'>":"");if($Lh){$Kh=idx($t["opclasses"],$v);echo
html_select("indexes[$zf][opclasses][$q]",[""=>"(".lang(219).")"]+array_combine($Lh,$Lh)+($Kh!=""?[$Kh=>$Kh]:[]),$Kh),'';}echo(support("descidx")?checkbox("indexes[$zf][descs][$q]",1,idx($t["descs"],$v),lang(65)):""),"<br>","</span></span>";$q++;}echo"<td><input name='indexes[$zf][name]' value='".h($t["name"])."' autocapitalize='off' aria-labelledby='label-name'>\n";if(support("partial_indexes"))echo"<td$Re><input name='indexes[$zf][partial]' value='".h($t["partial"])."' autocapitalize='off' aria-labelledby='label-condition'>\n";echo"<td>".icon("cross","drop_col[$zf]","x",lang(140),on('click','editingRemoveRow','indexes$1[type]')),(idx($u[$t["name"]],"invalid")?" <span class='error'>INVALID</span>":""),"\n";}$zf++;}echo'</table>
</div>
<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if(support("concurrent_indexes"))echo
checkbox("concurrently",1,$_POST["concurrently"],"concurrently").''."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["database"])){$J=$_POST;if($_POST&&!$i&&!$_POST["add"]){$A=trim($J["name"]);if($_POST["drop"]){$_GET["db"]="";queries_redirect(remove_from_uri("db|database"),lang(220),drop_databases([DB]));}elseif($A!==DB){if(DB!=""){$_GET["db"]=$A;queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($A),lang(221),rename_database($A,(string)$J["collation"]));}else{$f=explode("\n",str_replace("\r","",$A));$cl=true;$Pf="";foreach($f
as$g){if(count($f)==1||$g!=""){if(!create_database($g,(string)$J["collation"]))$cl=false;$Pf=$g;}}restart_session();set_session("dbs",null);queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($Pf),lang(222),$cl);}}else{if(!$J["collation"])redirect(substr(ME,0,-1));query_redirect("ALTER DATABASE ".idf_escape($A).(preg_match('~^[a-z0-9_]+$~i',$J["collation"])?" COLLATE $J[collation]":""),substr(ME,0,-1),lang(223));}}$Vk=(DB!=""?"alter":"create");page_header(DB!=""?lang(73):lang(144),$i,[],h(DB),false,doc_link(['sql'=>"$Vk-database.html",'mariadb'=>(DB!=""?"":"$Vk-database"),]));$ub=collations();$A=DB;if($_POST)$A=$J["name"];elseif(DB!="")$J["collation"]=db_collation(DB,$ub);elseif(JUSH=="sql"){foreach(get_vals("SHOW GRANTS")as$he){if(preg_match('~ ON (`(([^\\\\`]|``|\\\\.)*)%`\.\*)?~',$he,$_)&&$_[1]){$A=stripcslashes(idf_unescape("`$_[2]`"));break;}}}echo'
<form method="post">
<p>
',($_POST["add"]||strpos($A,"\n")?"<textarea autofocus name='name' rows='10' cols='40'>\n".h($A).'</textarea><br>':'<input name="name" autofocus value="'.h($A).'" data-maxlength="64" autocapitalize="off">')."\n",($ub?"<datalist id='collations'>".optionlist(flat_collations())."</datalist>"."<input list='collations' name='collation' value='".h($J["collation"])."' placeholder='(".lang(131).")'>".doc_link(['sql'=>"charset-charsets.html",'mariadb'=>"supported-character-sets-and-collations/",]):"")."\n",'<input type=\'submit\' value=\'',lang(24),'\'>
';if(DB!="")echo"<input type='submit' name='drop' value='".lang(153)."'".confirm(lang(207,DB)).">\n";elseif(!$_POST["add"]&&$_GET["db"]=="")echo
icon("plus","add[0]","+",lang(138))."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["call"])){$ca=($_GET["name"]?:$_GET["call"]);$Sj=(isset($_GET["callf"])?"FUNCTION":"PROCEDURE");$Nj=routine($_GET["call"],$Sj);$wf=(idx($Nj["returns"],"type")=="trigger");page_header(($wf?lang(167):lang(224)).": ".h($ca),$i,"#routines","",!$Nj,(isset($_GET["callf"])?"":doc_link(['sql'=>"call.html",])));$Ue=[];$fi=[];foreach($Nj["fields"]as$q=>$j){if(substr($j["inout"],-3)=="OUT"&&JUSH=='sql')$fi[$q]="@".idf_escape($j["field"])." AS ".idf_escape($j["field"]);if(!$j["inout"]||preg_match('~^(IN|OUTPUT)~',$j["inout"]))$Ue[]=$q;}if(!$i&&$_POST){$Ya=[];foreach($Nj["fields"]as$v=>$j){$X="";if(in_array($v,$Ue)){$X=process_input($j);if($X===false)$X="''";if(isset($fi[$v]))connection()->query("SET @".idf_escape($j["field"])." = $X");}if(isset($fi[$v]))$Ya[]="@".idf_escape($j["field"]);elseif(in_array($v,$Ue))$Ya[]=$X;}$_a=implode(", ",$Ya);$G=(isset($_GET["callf"])||JUSH!="mssql"?(isset($_GET["callf"])?"SELECT ":"CALL ").(idx($Nj["returns"],"type")=="record"?"* FROM ":"").table($ca)."($_a)":"EXEC ".table($ca).($_a!=""?" $_a":""));$P=microtime(true);$H=connection()->multi_query($G);$oa=connection()->affected_rows;echo
adminer()->selectQuery($G,$P,!$H);if(!$H)echo"<p class='error'>".adminer()->error()."\n";else{$Db=connect();if($Db)$Db->select_db(DB);do{$H=connection()->store_result();if(is_object($H))print_select_result($H,$Db);elseif(connection()->error)echo"<p class='error'>".adminer()->error()."\n";else
echo"<p class='message'>".lang(225,$oa)." <span class='time'>".@date("H:i:s")."</span>\n";}while(connection()->next_result());if($fi)print_select_result(connection()->query("SELECT ".implode(", ",$fi)));}}if($wf){$dm=driver()->routineTriggers($_GET["call"]);if($dm){echo"<table>\n";foreach($dm
as$q=>$J){$r="trigger-$q";$y=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($J["ns"]),ME);echo"<tr><th id='$r'>".h($J["trigger"])."<td><a href='".h($y."table=".url_escape($J["table"])."#triggers")."'>".($J["ns"]!=$_GET["ns"]?"<b>".h($J["ns"])."</b>.":"").h($J["table"])."</a>"."<td class='hover'><a href='".h($y."trigger=".url_escape($J["table"])."&name=".url_escape($J["trigger"]))."'"." id='$r-alter' aria-labelledby='$r-alter $r'>".lang(163)."</a>\n";}echo"</table>\n";}}else{echo'<form method="post">
';if($Ue){echo"<table class='layout'>\n";foreach($Ue
as$v){$j=$Nj["fields"][$v];$A=$j["field"];echo"<tr><th id='label-field-$v'>".adminer()->fieldName($j);$Y=idx($_POST["fields"],$A);$o=idx($_POST["function"],$A,"");if($Y!=""){if($j["type"]=="set")$Y=implode(",",$Y);}$h=$j["default"];if(!$_POST&&$h!=""){$ab='(:::?[\w ]+)?';if(preg_match("~^N?('(?:[^'\\\\]|'')*')$ab\$~",$h,$_))$Y=idf_unescape($_[1]);elseif(preg_match("~^([-+]?[\\d.]+)$ab\$~",$h,$_))$Y=$_[1];elseif(preg_match("~^NULL$ab\$~i",$h))$o="NULL";else{$Y=$h;$o="SQL";}}input($j,$Y,$o,false,false,"label-field-$v");echo"\n";}echo"</table>\n";}echo'<p>
<input type=\'submit\' value=\'',lang(224),'\'>
',input_token(),'</form>
';}echo'
',adminer()->commentValue($Sj,$Nj['comment']);}elseif(isset($_GET["foreign"])){$a=$_GET["foreign"];$A=$_GET["name"];$J=$_POST;if($_POST&&!$i&&!$_POST["add"]&&!$_POST["change"]&&!$_POST["change-js"]){if(!$_POST["drop"]){$J["source"]=array_filter($J["source"],'strlen');ksort($J["source"]);$_l=[];foreach($J["source"]as$v=>$X)$_l[$v]=$J["target"][$v];$J["target"]=$_l;}$Qa=false;if(JUSH=="sqlite")$H=recreate_table($a,$a,[],[],[" $A"=>($J["drop"]?"":" ".format_foreign_key($J))]);else{$Eb=$J["constraint"];$va="ALTER TABLE ".table($a);$Jc="$va DROP ".(JUSH=="sql"?"FOREIGN KEY ":"CONSTRAINT ").idf_escape($A?:'');if($J["drop"])$H=queries($Jc);else{$ja=" ADD".format_foreign_key($J,$Eb);if($A=="")$H=queries($va.$ja);elseif(JUSH=="pgsql"||(JUSH=="sql"&&$Eb!=$A))$H=queries("$Jc,$ja");else{$Qa=support("transaction_ddl")&&driver()->begin();$H=($Qa||idx(foreign_keys($a),$A)?queries($Jc):true)&&queries($va.$ja)&&(!$Qa||driver()->commit());}}}queries_redirect(ME."table=".url_escape($a),($J["drop"]?lang(226):($A!=""?lang(227):lang(228))),$H);if($Qa)driver()->rollback();if(!$J["drop"])$i=lang(229);}$qh=false;if(!$_POST&&$A!=""){$Ud=foreign_keys($a);$J=idx($Ud,$A,[]);$qh=!$J;}$bh=str_replace("{table}",$a,adminer()->namePattern("FOREIGN"));$eh="^".str_replace('\{columns\}','.*',preg_quote($bh))."$";page_header(($A!=""?lang(230):lang(164)),$i,["table"=>$a],h($A!=""?$A:$a),$qh,doc_link(['sql'=>"innodb-foreign-key-constraints.html",'mariadb'=>"foreign-keys/",]));if($_POST){ksort($J["source"]);if($_POST["change"]||$_POST["change-js"])$J["target"]=[];else$J["source"][]="";}elseif($A!=""){$J["source"][]="";$J["constraint"]=$A;}else{$J["table"]=$a;$J["source"]=[""];$J["constraint"]=str_replace("{columns}","",$bh);}echo'
<form method="post">
';$Hk=array_keys(fields($a));if($J["db"]!="")connection()->select_db($J["db"]);$bi=null;if($J["ns"]!=""){$bi=get_schema();set_schema($J["ns"]);}$tj=array_keys(array_filter(table_status('',true),function(array$T){return!$T["dependent"]&&fk_support($T);}));$_l=array_keys(fields(in_array($J["table"],$tj)?$J["table"]:reset($tj)));$b=on('change','foreignChange');echo"<p><label>".lang(231).": ".html_select("table",$tj,$J["table"],$b)."</label>\n";if(JUSH!="sqlite"){$kk=($J["db"]!=""?$J["db"]:DB);$gc=[];foreach(adminer()->databases()as$g){if(!driver()->isSystem($g)||$g==$kk||$g==DB)$gc[]=$g;}echo"<label>".lang(89).": ".html_select("db",$gc,$kk,$b)."</label>";}if($J["db"]!="")connection()->select_db(DB);echo
input_hidden("change-js"),'<noscript><p><input type=\'submit\' name=\'change\' value=\'',lang(232),'\'></noscript>
<table',on('change','foreignName',$eh,$bh),'>
<thead><tr><th id="label-source">',lang(161),'<th id="label-target">',lang(162),'<tbody>
';$zf=0;foreach($J["source"]as$v=>$X){echo"<tr>","<td>".html_select("source[".(+$v)."]",[-1=>""]+$Hk,$X,($zf==count($J["source"])-1?on('change','foreignAddRow'):""),"label-source"),"<td>".html_select("target[".(+$v)."]",$_l,idx($J["target"],$v),"","label-target");$zf++;}echo'</table>
<p>
<label>',lang(133),': ',html_select("on_delete",[-1=>""]+explode("|",driver()->onActions),$J["on_delete"]),'</label>
<label>',lang(132),': ',html_select("on_update",[-1=>""]+explode("|",driver()->onActions),$J["on_update"]),'</label>
',(support("deferrable")?html_select("deferrable",['NOT DEFERRABLE','DEFERRABLE','DEFERRABLE INITIALLY DEFERRED'],$J["deferrable"]):''),'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
<noscript><p><input type=\'submit\' name=\'add\' value=\'',lang(233),'\'></noscript>
';if($A!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(153),'\'',confirm(lang(207,$A)),'>
';if(JUSH!="sqlite"){print_fieldset("options",lang(137),$J["constraint"]!=$A&&!preg_match("($eh)",$J["constraint"]));echo"<label>".lang(217).": <input name='constraint' value='".h($J["constraint"])."' autocapitalize='off'></label>\n","</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["view"])){$a=$_GET["view"];$J=$_POST;$ci="VIEW";if(JUSH=="pgsql"&&$a!=""){$Q=table_status1($a);$ci=strtoupper($Q["Engine"]);}if($_POST&&!$i){$A=trim($J["name"]);$Ba=" AS\n$J[select]";$z=ME."table=".url_escape($A);$Cg=lang(234);$V=($_POST["materialized"]?"MATERIALIZED VIEW":"VIEW");if(!$_POST["drop"]&&$a==$A&&JUSH!="sqlite"&&$V=="VIEW"&&$ci=="VIEW")query_redirect((JUSH=="mssql"?"ALTER":"CREATE OR REPLACE")." VIEW ".table($A).$Ba,$z,$Cg);else{$Dl="adminer_".uniqid();drop_create("DROP $ci ".table($a),"CREATE $V ".table($A).$Ba,"DROP $V ".table($A),"CREATE $V ".table($Dl).$Ba,"DROP $V ".table($Dl),($_POST["drop"]?substr(ME,0,-1):$z),lang(235),$Cg,lang(236),$a,$A);}}$qh=false;if(!$_POST&&$a!=""){$J=view($a);$qh=!$J["select"];$J["name"]=$a;$J["materialized"]=($ci!="VIEW");if(!$i)$i=adminer()->error();}page_header(($a!=""?lang(50):lang(84)),$i,["table"=>$a],h($a),$qh,doc_link(['sql'=>"create-view.html",]));echo'
<form method="post">
<p>',lang(217),': <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off">
',(support("materializedview")?" ".checkbox("materialized",1,$J["materialized"],lang(155)):""),'<p>';textarea("select",$J["select"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(153),'\'',confirm(lang(207,$a)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["event"])){$aa=$_GET["event"];$mf=["YEAR","QUARTER","MONTH","DAY","HOUR","MINUTE","WEEK","SECOND","YEAR_MONTH","DAY_HOUR","DAY_MINUTE","DAY_SECOND","HOUR_MINUTE","HOUR_SECOND","MINUTE_SECOND"];$Xk=["ENABLED"=>"ENABLE","DISABLED"=>"DISABLE","SLAVESIDE_DISABLED"=>"DISABLE ON SLAVE"];$J=$_POST;if($_POST&&!$i){if($_POST["drop"])query_redirect("DROP EVENT ".idf_escape($aa),substr(ME,0,-1),lang(237));elseif(in_array($J["INTERVAL_FIELD"],$mf)&&isset($Xk[$J["STATUS"]])){$Wj="\nON SCHEDULE ".($J["INTERVAL_VALUE"]?"EVERY ".q($J["INTERVAL_VALUE"])." $J[INTERVAL_FIELD]".($J["STARTS"]?" STARTS ".q($J["STARTS"]):"").($J["ENDS"]?" ENDS ".q($J["ENDS"]):""):"AT ".q($J["STARTS"]))." ON COMPLETION".($J["ON_COMPLETION"]?"":" NOT")." PRESERVE";queries_redirect(substr(ME,0,-1),($aa!=""?lang(238):lang(239)),queries(($aa!=""?"ALTER EVENT ".idf_escape($aa).$Wj.($aa!=$J["EVENT_NAME"]?"\nRENAME TO ".idf_escape($J["EVENT_NAME"]):""):"CREATE EVENT ".idf_escape($J["EVENT_NAME"]).$Wj)."\n".$Xk[$J["STATUS"]]." COMMENT ".q($J["EVENT_COMMENT"]).rtrim(" DO\n$J[EVENT_DEFINITION]",";").";"));}}$qh=false;if(!$J&&$aa!=""){$K=get_rows("SELECT * FROM information_schema.EVENTS WHERE EVENT_SCHEMA = ".q(DB)." AND EVENT_NAME = ".q($aa));$qh=!$K;$J=reset($K);}page_header(($aa!=""?lang(240).": ".h($aa):lang(241)),$i,"#events","",$qh,doc_link(['sql'=>"create-event.html"]));echo'
<form method="post">
<table class="layout">
<tr><th>',lang(217),'<td><input name="EVENT_NAME" value="',h($J["EVENT_NAME"]),'" data-maxlength="64" autocapitalize="off">
<tr><th title="datetime">',lang(242),'<td><input name="STARTS" value="',h("$J[EXECUTE_AT]$J[STARTS]"),'">
<tr><th title="datetime">',lang(243),'<td><input name="ENDS" value="',h($J["ENDS"]),'">
<tr><th>',lang(244),'<td><input type="number" name="INTERVAL_VALUE" value="',h($J["INTERVAL_VALUE"]),'" class="size"> ',html_select("INTERVAL_FIELD",$mf,$J["INTERVAL_FIELD"]),'<tr><th>',lang(88),'<td>',html_select("STATUS",$Xk,$J["STATUS"]),'<tr><th>',lang(57),'<td><input name="EVENT_COMMENT" value="',h($J["EVENT_COMMENT"]),'" data-maxlength="64">
<tr><th><td>',checkbox("ON_COMPLETION","PRESERVE",$J["ON_COMPLETION"]=="PRESERVE",lang(245)),'</table>
<p>';textarea("EVENT_DEFINITION",$J["EVENT_DEFINITION"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($aa!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(153),'\'',confirm(lang(207,$aa)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["procedure"])){$ca=($_GET["name"]?:$_GET["procedure"]);$Nj=(isset($_GET["function"])?"FUNCTION":"PROCEDURE");$J=$_POST;$J["fields"]=(array)$J["fields"];if($_POST&&!process_fields($J["fields"])&&!$i){foreach($J["fields"]as$v=>$j){if($j["field"]=="")unset($J["fields"][$v]);}$Fh=routine($_GET["procedure"],$Nj);$Dh=($Fh?routine_id($ca,$Fh):"");$ih=routine_id($J["name"],$J);$Pb=create_routine($Nj,$J);$z=substr(ME,0,-1);$Cg=lang(246);$k=$J["fields"];ksort($k);$k=array_values($k);$Aj=false;if(JUSH=="pgsql"&&$Fh){foreach($Fh["fields"]as$q=>$j){if($j["default"]!=""&&$k[$q]["default"]==""){$Aj=true;break;}}}if(!$_POST["drop"]&&$Dh==$ih&&!$Aj&&connection()->flavor!="mysql")queries_redirect($z,$Cg,queries(substr_replace($Pb,(JUSH=="mssql"?' OR ALTER':' OR REPLACE'),6,0)));else{$Dl="adminer_".uniqid();drop_create("DROP $Nj $Dh",$Pb,"DROP $Nj $ih",create_routine($Nj,["name"=>$Dl]+$J),"DROP $Nj ".routine_id($Dl,$J),$z,lang(247),$Cg,lang(248),$ca,$J["name"]);}}$qh=false;if(!$_POST&&$ca!=""){$J=routine($_GET["procedure"],$Nj);$qh=!$J;$J["name"]=$ca;}$Qj=strtolower($Nj);page_header(($ca!=""?(isset($_GET["function"])?lang(168):lang(249)).": ".h($ca):(isset($_GET["function"])?lang(250):lang(251))),$i,"#routines","",$qh,doc_link(['sql'=>"create-procedure.html",'mariadb'=>"create-$Qj/",]));if(!$_POST&&$ca=="")$J["language"]="sql";$ub=(JUSH=="sql"?flat_collations():[]);$Oj=routine_languages();echo($ub?"<datalist id='collations'>".optionlist($ub)."</datalist>":""),'
<form method="post" id="form">
<p>',lang(217),': <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off">
',($Oj?"<label>".lang(30).": ".html_select("language",array_keys($Oj),$J["language"],on('change','routineLanguage',$Oj))."</label>\n":""),'<input type=\'submit\' value=\'',lang(24),'\'>
<div class="scrollable">
<table id="edit-fields" class="nowrap">
';edit_fields($J["fields"],$ub,$Nj);if(isset($_GET["function"])){echo"<tr><td>".lang(252);edit_type("returns",(array)$J["returns"],$ub,[],(JUSH=="pgsql"?["void","trigger"]:[]));}echo'</table>
',script("editFields();"),'</div>
<p>';textarea("definition",$J["definition"],20,80,($Oj[$J["language"]]?:JUSH));echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($ca!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(153),'\'',confirm(lang(207,$ca)),'>
';$Rj=routine_options($Nj);if($Rj){$Rh=false;foreach($Rj
as$v=>$Mm){$h=($Mm?reset($Mm):"");$J["options"][$v]=idx($J["options"],$v,$h);if($J["options"][$v]!=$h)$Rh=true;}print_fieldset("options",lang(137),$Rh);echo"<table class='layout'>\n";foreach($Rj
as$v=>$Mm){$Gf="label-option-$v";$Ml=str_replace("_"," ",$v);$M=[];foreach($Mm
as$Y)$M[$Y]=(strpos($Y,"$Ml ")===0?substr($Y,strlen($Ml)+1):$Y);echo"<tr><th id='$Gf'>$Ml<td>".($M?html_select("options[$v]",$M,$J["options"][$v],"",$Gf):"<input name='options[$v]' value='".h($J["options"][$v])."' aria-labelledby='$Gf' autocapitalize='off'>")."\n";}echo"</table>\n</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["check"])){$a=$_GET["check"];$A="$_GET[name]";$J=$_POST;if($J&&!$i){$z=ME."table=".url_escape($a);$Fg=lang(253);$Dg=lang(254);$Eg=lang(255);if(JUSH=="sqlite"&&!(min_version(3.53)&&($A==""||idx(driver()->checkConstraints($a),$A)!=$A))){$ja=($J["drop"]?"":($J["name"]!=""?"CONSTRAINT ".idf_escape($J["name"])." ":"")."CHECK ($J[clause])");queries_redirect($z,($J["drop"]?$Fg:($A!=""?$Dg:$Eg)),recreate_table($a,$a,[],[],[],"",[],"$A",$ja));}else{$va="ALTER TABLE ".table($a);$hb=" CHECK ($J[clause])";$Dl="adminer_".uniqid();drop_create("$va DROP CONSTRAINT ".idf_escape($A),"$va ADD".($J["name"]!=""?" CONSTRAINT ".idf_escape($J["name"]):"").$hb,"$va DROP CONSTRAINT ".idf_escape($J["name"]),"$va ADD CONSTRAINT ".idf_escape($Dl).$hb,"$va DROP CONSTRAINT ".idf_escape($Dl),$z,$Fg,$Dg,$Eg,$A,$J["name"]);}}$qh=false;if(!$J){$kb=driver()->checkConstraints($a);$qh=($A!=""&&!$kb[$A]);$J=["name"=>($A==""?object_name("CHECK",$a,[]):($kb[$A]!=$A?$A:"")),"clause"=>$kb[$A]];}page_header(($A!=""?lang(256):lang(166)),$i,["table"=>$a],h($A!=""?$A:$a),$qh,doc_link(['sql'=>"create-table-check-constraints.html",'mariadb'=>"constraint/",]));echo'
<form method="post">
<p><label>',lang(217),': <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off"></label>
<p>';textarea("clause",$J["clause"]);echo'<p><input type=\'submit\' value=\'',lang(24),'\'>
';if($A!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(153),'\'',confirm(lang(207,$A)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["trigger"])){$a=$_GET["trigger"];$A="$_GET[name]";$cm=trigger_options();$J=trigger($A,$a);$qh=($A!=""&&!$J);$bh=str_replace("{table}",$a,adminer()->namePattern("TRIGGER"));$J+=["Trigger"=>strtr($bh,["{timing}"=>"b","{event}"=>"i","{columns}"=>"","{type}"=>"row"])];if($_POST){if(!$i&&in_array($_POST["Timing"],$cm["Timing"])&&in_array($_POST["Event"],$cm["Event"])&&in_array($_POST["Type"],$cm["Type"])){$Hh=" ON ".table($a);$Jc="DROP TRIGGER ".idf_escape($A).(JUSH=="pgsql"?$Hh:"");$z=ME."table=".url_escape($a);if($_POST["drop"])query_redirect($Jc,$z,lang(257));else{if($A!="")queries($Jc);queries_redirect($z,($A!=""?lang(258):lang(259)),queries(create_trigger($Hh,$_POST)));if($A!="")queries(create_trigger($Hh,$J+["Type"=>reset($cm["Type"])]));}}$J=$_POST;}page_header(($A!=""?lang(260):lang(169)),$i,["table"=>$a],h($A!=""?$A:$a),$qh,doc_link(['sql'=>"create-trigger.html",]));$eh=strtr(preg_quote($bh),['\{timing\}'=>'[abi]','\{event\}'=>'[iud]*','\{columns\}'=>'.*','\{type\}'=>'(row|statement)']);$bm=on('change','triggerChange',"^$eh$",$bh);$xh=on('input','triggerChange',"^$eh$",$bh);echo'
<form method="post" id="form">
<table class="layout">
<tr><th>',lang(261),'<td>',html_select("Timing",$cm["Timing"],$J["Timing"],$bm),'<tr><th>',lang(262),'<td>',html_select("Event",$cm["Event"],$J["Event"],$bm),(in_array("UPDATE OF",$cm["Event"])?" <input name='Of' value='".h($J["Of"])."' class='hidden'$xh>":""),'<tr><th>',lang(56),'<td>',html_select("Type",$cm["Type"],$J["Type"],$bm),'<tr><th>',lang(217),'<td><input name="Trigger" value="',h($J["Trigger"]),'" data-maxlength="64" autocapitalize="off">
</table>
',script("fire(qs('#form')['Timing'], 'change');"),'<p>';textarea("Statement",$J["Statement"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($A!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(153),'\'',confirm(lang(207,$A)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["user"])){function
grant($he,array$aj,$d,$Hh){if(!$aj)return
true;if($aj==["ALL PRIVILEGES","GRANT OPTION"])return($he=="GRANT"?queries("$he ALL PRIVILEGES$Hh WITH GRANT OPTION"):queries("$he ALL PRIVILEGES$Hh")&&queries("$he GRANT OPTION$Hh"));return
queries("$he ".preg_replace('~(GRANT OPTION)\([^)]*\)~','\1',implode("$d, ",$aj).$d).$Hh);}function
queries_password($Vd,$Em,$xi){remember_query(sprintf($Vd,$Em,"<password>"));return
connection()->query(sprintf($Vd,$Em,q($xi)));}$ea=$_GET["user"];$aj=[""=>["All privileges"=>""]];foreach(get_rows("SHOW PRIVILEGES")as$J){foreach(explode(",",($J["Privilege"]=="Grant option"?"":$J["Context"]))as$Ib)$aj[$Ib=="File access on server"?"Server Admin":$Ib][$J["Privilege"]]=$J["Comment"];}unset($aj["Server Admin"]["Usage"]);foreach($aj["Tables"]as$v=>$X)unset($aj["Databases"][$v]);$hh=[];if($_POST){foreach($_POST["objects"]as$v=>$X)$hh[$X]=(array)$hh[$X]+idx($_POST["grants"],$v,[]);}$ie=[];$H=(isset($_GET["host"])?connection()->query("SHOW GRANTS FOR ".q($ea)."@".q($_GET["host"])):null);$qh=(isset($_GET["host"])&&!$H);if($H){while($J=$H->fetch_row()){if(preg_match('~GRANT (.*) ON (.*) TO ~',$J[0],$_)&&preg_match_all('~ *([^(,]*[^ ,(])( *\([^)]+\))?~',$_[1],$lg,PREG_SET_ORDER)){foreach($lg
as$X){if($X[1]!="USAGE")$ie["$_[2]$X[2]"][$X[1]]=true;if(preg_match('~ WITH GRANT OPTION~',$J[0]))$ie["$_[2]$X[2]"]["GRANT OPTION"]=true;}}}}if($_POST&&!$i){$Gh=(isset($_GET["host"])?q($ea)."@".q($_GET["host"]):"''");if($_POST["drop"])query_redirect("DROP USER $Gh",ME."privileges=",lang(263));else{$lh=q($_POST["user"])."@".q($_POST["host"]);$xi=$_POST["pass"];$Rb=false;$H=true;if($Gh!=$lh){$Rb=queries_password("CREATE USER %s IDENTIFIED BY ".($_POST["hashed"]?"PASSWORD %s":"%s"),$lh,$xi);$H=$Rb;}elseif($xi!="")$H=queries_password("SET PASSWORD FOR %s = ".(min_version(8,99)||$_POST["hashed"]?"%s":"PASSWORD(%s)"),$lh,$xi);if($H){$Jj=[];foreach($hh
as$vh=>$he){if(isset($_GET["grant"]))$he=array_filter($he);$he=array_keys($he);if(isset($_GET["grant"]))$Jj=array_diff(array_keys(array_filter($hh[$vh],'strlen')),$he);elseif($Gh==$lh){$Ch=array_keys((array)$ie[$vh]);$Jj=array_diff($Ch,$he);$he=array_diff($he,$Ch);unset($ie[$vh]);}if(preg_match('~^(.+)\s*(\(.*\))?$~U',$vh,$_)&&(!grant("REVOKE",$Jj,$_[2]," ON $_[1] FROM $lh")||!grant("GRANT",$he,$_[2]," ON $_[1] TO $lh"))){$H=false;break;}}}if($H&&isset($_GET["host"])){if($Gh!=$lh)queries("DROP USER $Gh");elseif(!isset($_GET["grant"])){foreach($ie
as$vh=>$Jj){if(preg_match('~^(.+)(\(.*\))?$~U',$vh,$_))grant("REVOKE",array_keys($Jj),$_[2]," ON $_[1] FROM $lh");}}}if($H&&!Queries::$queries)redirect(ME."privileges=");queries_redirect(ME."privileges=",(isset($_GET["host"])?lang(264):lang(265)),$H);if($Rb)connection()->query("DROP USER $lh");}}page_header((isset($_GET["host"])?lang(41).": ".h("$ea@$_GET[host]"):lang(177)),$i,["privileges"=>['',lang(77)]],"",$qh,doc_link(['sql'=>"grant.html",'mariadb'=>"grant"]));$J=$_POST;if($J)$ie=$hh;else{$J=$_GET+["host"=>get_val("SELECT SUBSTRING_INDEX(CURRENT_USER, '@', -1)")];$ie[(DB==""||$ie?"":idf_escape(addcslashes(DB,"%_\\"))).".*"]=[];}echo'<form method="post">
<table class="layout">
<tr><th>',lang(39),'<td><input name="host" data-maxlength="60" value="',h($J["host"]),'" autocapitalize="off">
<tr><th>',lang(41),'<td><input name="user" data-maxlength="80" value="',h($J["user"]),'" autocapitalize="off">
<tr><th>',lang(42),'<td><input name="pass" id="pass" value="',h($J["pass"]),'" autocomplete="new-password">
',($J["hashed"]?"":script("typePassword(qs('#pass'));")),(min_version(8,99)?"":checkbox("hashed",1,$J["hashed"],lang(266),on('click','hashedClick'))),'</table>

',"<table class='odds'>\n","<thead><tr><th colspan='2'>".lang(77);$q=0;foreach($ie
as$vh=>$he){echo'<th>'.($vh!="*.*"?"<input name='objects[$q]' value='".h($vh)."' size='10' autocapitalize='off'>":input_hidden("objects[$q]","*.*")."*.*");$q++;}echo"<tbody>\n";foreach([""=>"","Server Admin"=>lang(39),"Databases"=>lang(17),"Tables"=>lang(157),"Procedures"=>lang(267),]as$Ib=>$qc){foreach((array)$aj[$Ib]as$Zi=>$yb){echo"<tr><td".($qc?">$qc<td":" colspan='2'").' lang="en" title="'.h($yb).'">'.h($Zi);$q=0;foreach($ie
as$vh=>$he){$A="'grants[$q][".h(strtoupper($Zi))."]'";$Y=$he[strtoupper($Zi)];if($Ib=="Server Admin"&&$vh!=(isset($ie["*.*"])?"*.*":".*"))echo"<td>";elseif(isset($_GET["grant"]))echo"<td><select name=$A><option><option value='1'".($Y?" selected":"").">".lang(268)."<option value='0'".($Y=="0"?" selected":"").">".lang(269)."</select>";else
echo"<td align='center'><label class='block'>","<input type='checkbox' name=$A value='1'".($Y?" checked":"").($Zi=="All privileges"?" id='grants-$q-all'":($Zi=="Grant option"?"":on('click','grantsClick',"grants-$q-all"))).">","</label>";$q++;}}}echo"</table>\n",'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if(isset($_GET["host"]))echo'<input type=\'submit\' name=\'drop\' value=\'',lang(153),'\'',confirm(lang(207,"$ea@$_GET[host]")),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["processlist"])){if(support("kill")){if($_POST&&!$i){$Ff=0;foreach((array)$_POST["kill"]as$X){if(adminer()->killProcess($X))$Ff++;}queries_redirect(ME."processlist=",lang(270,$Ff),$Ff||!$_POST["kill"]);}}page_header(lang(86),$i);echo'
<form method="post">
<div class="scrollable">
<table class="nowrap checkable odds"',on('click','tableClick').on('dblclick','tableClick'),'>
';$q=-1;foreach(adminer()->processList()as$q=>$J){if(!$q){echo"<thead><tr lang='en'>".(support("kill")?"<td class='hover'>":"");foreach($J
as$v=>$X)echo"<th>$v".doc_link(['sql'=>"show-processlist.html#processlist_".strtolower($v),]);echo"<tbody>\n";}$Ne=(JUSH=="sql"?"Id":"pid");echo"<tr>".(support("kill")?"<td class='hover'>".checkbox("kill[]",$J[$Ne],0,"","","","process-$q"):"");foreach($J
as$v=>$X)echo"<td".($v==$Ne?" id='process-$q'":"").">".($X!=""&&((JUSH=="sql"&&$v=="Info"&&preg_match("~Query|Killed~",$J["Command"]))||(JUSH=="pgsql"&&$v=="query")||(JUSH=="oracle"&&$v=="sql_text"))?"<code class='sql jush-".JUSH."' data-full='".h($X)."'>".shorten_utf8($X,100,"</code>").' <a href="'.h(($J["db"]!=""?preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($J["db"])."&":ME)."sql=".url_escape($X)).'">'.lang(271).'</a>'.' '.copy_icon():h($X));echo"\n";}echo'</table>
</div>
<p>
',script("copyCode(qsl('table'));");if(support("kill"))echo
format_number($q+1)."/".lang(272,max_connections()),"<p><input type='submit' value='".lang(273)."'>\n";echo
input_token(),'</form>
',script("tableCheck();");}elseif($_GET["select"]!=""){$a=$_GET["select"];$T=table_status1($a);$u=indexes($a);$k=fields($a);$Ud=column_foreign_keys($a);$Bh=$T["Oid"];$Lj=[];$d=[];$ck=[];$Th=[];$Hl=null;foreach($k
as$v=>$j){$A=adminer()->fieldName($j);$dh=html_entity_decode(strip_tags($A),ENT_QUOTES);if(isset($j["privileges"]["select"])&&$A!=""){$d[$v]=$dh;if(is_shortable($j))$Hl=adminer()->selectLengthProcess();}if(isset($j["privileges"]["where"])&&$A!="")$ck[$v]=$dh;if(isset($j["privileges"]["order"])&&$A!="")$Th[$v]=$dh;$Lj+=$j["privileges"];}list($M,$p)=adminer()->selectColumnsProcess($d,$u);$M=array_unique($M);$p=array_unique($p);$tf=count($p)<count($M);$Z=adminer()->selectSearchProcess($k,$u,$T);$C=adminer()->selectOrderProcess($k,$u);if($tf){$C=array_values(array_filter($C,function($X)use($M){return
in_array(preg_replace('~ DESC( NULLS LAST)?$~','',$X),$M);}));}$x=adminer()->selectLimitProcess();if($_GET["val"]&&is_ajax()){header("Content-Type: text/plain; charset=utf-8");foreach($_GET["val"]as$om=>$J){$rb=bracket_escape(key($J),true);$Ba=convert_field($k[$rb]);$M=[$Ba?:idf_escape($rb)];$Z[]=where_check(bracket_escape($om,true),$k);$I=driver()->select($a,$M,$Z,$M);if($I)echo
first($I->fetch_row());}exit;}$Wi=$qm=[];foreach($u
as$t){if($t["type"]=="PRIMARY"){$Wi=array_flip($t["columns"]);$qm=($M?$Wi:[]);foreach($qm
as$v=>$X){if(in_array(idf_escape($v),$M))unset($qm[$v]);}break;}}if($Bh&&!$Wi){$Wi=$qm=[$Bh=>0];$u[]=["type"=>"PRIMARY","columns"=>[$Bh]];}if($_POST&&!$i){$Xm=$Z;if(!$_POST["all"]&&is_array($_POST["check"])){$kb=[];foreach($_POST["check"]as$hb)$kb[]=where_check($hb,$k);$Xm[]="((".implode(") OR (",$kb)."))";}$Zm=$Xm;$Xm=($Xm?"\nWHERE ".implode(" AND ",$Xm):"");if($_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers($a);adminer()->dumpTable($a,"");$ik=($M?:["*"]);$Kb=convert_fields($d,$k,$M);if($Kb)$ik[]=substr($Kb,2);$G="";if(is_array($_POST["check"])&&!$Wi){$Zd=implode(", ",$ik)."\nFROM ".table($a);$le=($p&&$tf?"\nGROUP BY ".implode(", ",$p):"").($C?"\nORDER BY ".implode(", ",$C):"");$lm=[];foreach($_POST["check"]as$X)$lm[]="(SELECT".limit($Zd,"\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$k).$le,1).")";$G=implode(" UNION ALL ",$lm);}adminer()->dumpData($a,"table",$G,$ik,$Zm,($tf?$p:[]),$C);adminer()->dumpFooter();exit;}if(!adminer()->selectEmailProcess($Z,$Ud)){if($_POST["save"]||$_POST["delete"]){$H=true;$oa=0;$Qa=false;$O=[];if(!$_POST["delete"]){foreach($k
as$A=>$X){$s=bracket_escape($A);if(isset($_POST["fields"][$s])||$_FILES["fields-$s"]){$X=process_input($k[$A]);if($X!==null&&($_POST["clone"]||$X!==false))$O[idf_escape($A)]=($X!==false?$X:idf_escape($A));}}}if($_POST["delete"]||$O){$G=($_POST["clone"]?"INTO ".table($a)." (".implode(", ",array_keys($O)).")\nSELECT ".implode(", ",$O)."\nFROM ".table($a):"");if($_POST["all"]||($Wi&&is_array($_POST["check"]))||$tf){$H=($_POST["delete"]?driver()->delete($a,$Xm):($_POST["clone"]?queries("INSERT $G$Xm".driver()->insertReturning($a)):driver()->update($a,$O,$Xm)));$oa=connection()->affected_rows;if(is_object($H))$oa+=$H->num_rows;}else{$Qa=count((array)$_POST["check"])>1&&driver()->begin();foreach((array)$_POST["check"]as$X){$Wm="\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$k);$H=($_POST["delete"]?driver()->delete($a,$Wm,1):($_POST["clone"]?queries("INSERT".limit1($a,$G,$Wm)):driver()->update($a,$O,$Wm,1)));if(!$H)break;$oa+=connection()->affected_rows;}if($Qa&&$H&&!driver()->commit())$H=false;}}$Cg=lang(179,$oa);if($_POST["clone"]&&$H&&$oa==1){$Rf=last_id($H);if($Rf)$Cg=lang(200," $Rf");}queries_redirect(remove_from_uri($_POST["all"]&&$_POST["delete"]?"page|next":""),$Cg,$H);if($Qa)driver()->rollback();if(!$_POST["delete"]){$Ni=(array)$_POST["fields"];edit_form($a,array_intersect_key($k,$Ni),$Ni,!$_POST["clone"],$i);page_footer();exit;}}elseif(!$_POST["import"]){$H=true;$oa=0;$Qa=count((array)$_POST["val"])>1&&driver()->begin();foreach((array)$_POST["val"]as$om=>$J){$O=[];foreach($J
as$v=>$X){$v=bracket_escape($v,true);$O[idf_escape($v)]=(preg_match('~char|text|string~',$k[$v]["type"])||$X!=""?adminer()->processInput($k[$v],$X):"NULL");}$H=driver()->update($a,$O," WHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check(bracket_escape($om,true),$k),($tf||$Wi?0:1)," ");if(!$H)break;$oa+=connection()->affected_rows;}if($Qa)$H=$H&&driver()->commit();queries_redirect(remove_from_uri(),lang(179,$oa),$H);if($Qa)driver()->rollback();}else{save_settings(["format"=>$_POST["separator"]],"adminer_import");$Hd=get_file("csv_file",true);if(!is_string($Hd))$i=upload_error($Hd);elseif(!preg_match('~~u',$Hd))$i=lang(274);else{$vb=array_keys($k);$nk=($_POST["separator"]=="csv"?",":($_POST["separator"]=="tsv"?"\t":";"));$Vb=parse_csv($Hd,$nk);$oa=count($Vb);driver()->begin();$K=[];foreach($Vb
as$v=>$Mm){if(!$v&&(driver()->primary!=""||!array_diff($Mm,$vb))){$vb=$Mm;$oa--;}else{$O=[];foreach($Mm
as$q=>$rb){$j=idx($k,$vb[$q],["null"=>true]);$O[idf_escape($vb[$q])]=($rb==""&&$j["null"]?"NULL":q(csv_value($rb)));}$K[]=$O;}}$H=(!$K||driver()->insertUpdate($a,$K,$Wi));if($H)driver()->commit();queries_redirect(remove_from_uri("page|next"),lang(275,$oa),$H);driver()->rollback();}}}}$pl=adminer()->tableName($T);if(is_ajax()){page_headers();ob_start();}else
page_header(lang(60).": $pl",$i,[],"",(!$k&&support("table")),($k?doc_link([JUSH=>driver()->tableHelp($a,is_view($T))]):""));$O=null;if(isset($Lj["insert"])||!support("table")){$O="";foreach((array)$_GET["where"]as$X){$Y=$X["val"];if(is_array($Y))$Y=(count($Y)==1&&preg_match('~^val-(.*)~s',reset($Y),$_)?$_[1]:"");if($X["col"]!=""&&$Y!=""&&($X["op"]=="="||(!$X["op"]&&(is_array($X["val"])||!preg_match('~[_%]~',$Y)))))$O
.="&set[".url_escape(bracket_escape($X["col"]))."]=".url_escape($Y);}}adminer()->selectLinks($T,$O);if(!$d&&support("table"))echo"<p class='error'>".lang(276)."\n";else{echo"<form id='form'>\n","<div hidden>";hidden_fields_get();echo(DB!=""?input_hidden("db",DB).(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""):""),input_hidden("select",$a),"</div>\n";adminer()->selectColumnsPrint($M,$d);adminer()->selectSearchPrint($Z,$ck,$u,$T);adminer()->selectOrderPrint($C,$Th,$u);adminer()->selectLimitPrint($x);if($Hl!==null)adminer()->selectLengthPrint($Hl);adminer()->selectActionPrint($u);$Lk=[];foreach((array)$_GET["where"]as$X){if($X["op"]=="SQL")$Lk[]=$X["val"];}$Qk=($Lk&&$_SERVER["HTTP_SEC_FETCH_SITE"]!="same-origin"?hash_hmac('sha256',json_encode([$a,$Lk]),$_SESSION["token"]):"");echo($Qk?input_hidden("sql_sig",$Qk):""),"</form>\n";if($Qk&&$_GET["sql_sig"]!==$Qk){echo"<p class='error'>".lang(126).' '.lang(127)."\n";page_footer();exit;}$D=$_GET["page"];$Xd=null;if($D=="last"){$Xd=get_val(count_rows($a,$Z,$tf,$p));$D=floor(max(0,intval($Xd)-1)/$x);}$hk=$M;$ke=$p;if(!$hk){$hk[]="*";$Kb=convert_fields($d,$k,$M);if($Kb)$hk[]=substr($Kb,2);}foreach($M
as$v=>$X){$j=$k[idf_unescape($X)];if($j&&($Ba=convert_field($j)))$hk[$v]="$Ba AS $X";}if(JUSH=="pgsql"||JUSH=="mssql"){foreach((array)$_GET["columns"]as$v=>$X){if(isset($hk[$v])&&$X["fun"])$hk[$v].=" AS ".idf_escape(apply_sql_function($X["fun"],($X["col"]!=""?$X["col"]:"*")));}}if(!$tf&&$qm){foreach($qm
as$v=>$X){$hk[]=idf_escape($v);if($ke)$ke[]=idf_escape($v);}}$H=driver()->select($a,$hk,$Z,$ke,$C,$x,$D,true);if(!is_object($H))echo"<p class='error'>".(adminer()->error()?:lang(33))."\n";else{$Wc=[];$K=[];while($J=$H->fetch_assoc()){if($D&&JUSH=="oracle")unset($J["RNUM"]);$K[]=$J;}$we=($x&&(support("cursor")?$_GET["next"]!="":count($K)>=$x));if(is_ajax()&&$we)header("X-Next-Page: ".pagination_href($D+1));if($_GET["modify"]&&$K){$ug=max_input_vars(count($K[0])+1,20);echo($ug&&count($K)>$ug?"<p class='error'>".max_input_vars_error()."\n":"");}echo"<form method='post' enctype='multipart/form-data'".on_upload_progress($wm).">\n";if($_GET["page"]!="last"&&$x&&$p&&$tf&&JUSH=="sql")$Xd=get_val(" SELECT FOUND_ROWS()");if(!$K)echo"<p class='message'>".lang(22)."\n";else{$Ma=adminer()->backwardKeys($a,$pl);$Hj=[];reset($M);foreach($K[0]as$v=>$X){if(!isset($qm[$v])){$X=idx($_GET["columns"],key($M))?:[];$Hj[$v]=["fun"=>$X["fun"],"col"=>($M?$X["col"]:$v)];next($M);}}echo"<div class='scrollable'>","<table id='table' class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown').">\n","<thead><tr>".(!$p&&$M?"":"<td class='hover check sticky'><input type='checkbox' id='all-page' class='jsonly' title='".lang(277)."'".on('click','formCheck','^check').">");$fh=[];$qj=1;foreach($Hj
as$v=>$X){$j=$k[$X["col"]];$A=($j?adminer()->fieldName($j,$qj):($X["fun"]?($X["col"]!=""?h($X["col"]):"*"):h($v)));if($A!=""){$qj++;$fh[$v]=$A;$c=idf_escape($v);$Ke=remove_from_uri('(order|desc)[^=]*|page|next').'&order[0]='.url_escape($v);$qc="&desc[0]=1";$Ek=preg_replace('~ DESC( NULLS LAST)?$~','',$C[0]);$Gk=($Ek==$c||$Ek==$v);echo"<th id='th[".h(bracket_escape($v))."]'".($Gk?" aria-sort='".($Ek==$C[0]?"ascending":"descending")."'":"").">";$de=apply_sql_function(h($X["fun"]),$A);$Fk=isset($j["privileges"]["order"])||$X["fun"];echo($Fk?"<a href='".h($Ke.($Gk&&$Ek==$C[0]?$qc:''))."'>$de</a>":$de),doc_link([JUSH=>idx($j,"doc")]);$Bg=($Fk?"<a href='".h($Ke.$qc)."' title='".lang(65)."' class='text'> ↓</a>":'');if(!$X["fun"]&&isset($j["privileges"]["where"]))$Bg
.="<a href='#fieldset-search' title='".lang(18)."' class='text jsonly'".on('click','selectSearch',$v)."> =</a>";echo($Bg?"<span class='column'>$Bg</span>":"");}}$Yf=[];if($_GET["modify"]){foreach($K
as$J){foreach($J
as$v=>$X)$Yf[$v]=max($Yf[$v],min(40,utf8_length((string)$X)));}}$Fe=[];$Ee=[];foreach((array)$_GET["where"]as$X){$X+=["col"=>"","op"=>"","val"=>""];$rb=$X["col"];$bk=$X["val"];if(!is_array($bk)&&($bk!=""||preg_match('~NULL$~',$X["op"]))&&(!$X["op"]||in_array($X["op"],adminer()->operators($T)))){$ag=strtr(preg_quote($bk),["%"=>".*?","_"=>"."]);$Ci=["LIKE %%"=>$ag,"ILIKE %%"=>$ag,"REGEXP"=>$bk]+(JUSH=="pgsql"?["~"=>$bk,"~*"=>$bk]:[])+($rb!=""?[]:["="=>'^'.preg_quote($bk).'\z',"IN"=>'^(?:'.implode("|",array_map('preg_quote',array_map('trim',explode(",",$bk)))).')\z',"LIKE"=>"^$ag\\z","ILIKE"=>"^$ag\\z","FIND_IN_SET"=>'(?<=^|,)'.preg_quote($bk).'(?=,|\z)',]);foreach(($rb!=""?[$rb=>$k[$rb]]:$k)as$A=>$j){if($rb!=""||is_searchable($j,$X)){$Jh=$X["op"]?:(!preg_match('~'.text_type().'~',$j["type"])?"IN":(preg_match('~%~',$bk)?"LIKE":"LIKE %%"));if(isset($Ci[$Jh])){$nb=preg_match('~^ILIKE|\*$~',$Jh)||($Jh!="~"&&preg_match('~^(sql|mssql|sqlite)$~',JUSH));$Fe[$A][]="(?".($nb?"i":"").":$Ci[$Jh])";}elseif($Jh=="IS NULL"&&$rb=="")$Ee[$A]=true;}}}}echo($Ma?"<th>".lang(278):"")."<tbody>\n";$Gl=h(remove_from_uri("text_length")."&text_length=");if(is_ajax())ob_end_clean();foreach(adminer()->rowDescriptions($K,$Ud)as$Yg=>$J){$nm=unique_array($K[$Yg],$u);$ue=($nm||$tf);if(!$nm){$nm=[];foreach($K[$Yg]as$v=>$X){if(!in_array(idx(idx($Hj,$v,[]),"fun"),driver()->grouping))$nm[$v]=$X;}}$om="";$q=0;foreach($nm
as$v=>$X){$Gj=idx($Hj,$v,[]);if($M&&$Gj&&!isset($k[$Gj["col"]]))continue;$de=idx($Gj,"fun","");$rb=($de?$Gj["col"]:$v);$j=(array)$k[$rb];$sf=is_blob($j);if(!$de&&strlen($X)>64&&driver()->md5(idf_escape($rb),$j)){$de="md5";$X=md5($sf?(string)driver()->value($X,$j):$X);}if($de){$om
.="&fun[$q]=".url_escape($de)."&col[$q]=".url_escape($rb).($X!==null?"&val[$q]=".url_escape($X===false?"f":$X):"");$q++;}else$om
.="&".($X!==null?"where[".url_escape(bracket_escape($rb))."]=".url_escape($X===false?"f":$X):"null[]=".url_escape($rb));}$s=bracket_escape($om);$Hf=function($v)use($s){$r="val[$s][".bracket_escape($v)."]";return(preg_match('~\s~',$r)?"":h($r));};$If=array_filter(array_map($Hf,($ue?array_keys(array_intersect_key($nm,$fh)):[])));if(!$If&&$fh)$If=array_filter([$Hf(key($fh))]);$If=implode(" ",$If);echo"<tr>".(!$p&&$M?"":"<td class='hover check sticky'>".($tf||information_schema(DB)?"":"<a href='".h(ME."edit=".url_escape($a).$om)."' class='edit'".($If?" id='edit-$Yg' aria-labelledby='edit-$Yg $If'":"").">".lang(279)."</a> ").checkbox("check[]",substr($om,1),in_array(substr($om,1),(array)$_POST["check"]),"","","",$If));foreach($J
as$v=>$X){if(isset($fh[$v])){$de=$Hj[$v]["fun"];$rb=$Hj[$v]["col"];$j=(array)$k[$v];if($X!=""&&(!isset($Wc[$v])||$Wc[$v]!=""))$Wc[$v]=(is_mail($X)?$fh[$v]:"");$y="";if(is_blob($j)&&$X!="")$y=ME.'download='.url_escape($a).'&field='.url_escape($v).$om;if(!$y&&$X!==null){foreach((array)$Ud[$v]as$m){if(count($Ud[$v])==1||end($m["source"])==$v){$y="";foreach($m["source"]as$q=>$Hk)$y
.=where_link($q,$m["target"][$q],$K[$Yg][$Hk]);$y=($m["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($m["db"]),ME):ME).'select='.url_escape($m["table"]).$y;if($m["ns"]!="")$y=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($m["ns"]),$y);if(count($m["source"])==1)break;}}}if($de=="count"&&$rb==""){$y=ME."select=".url_escape($a);$q=0;foreach((array)$_GET["where"]as$W){if(!array_key_exists($W["col"],$nm))$y
.=where_link($q++,$W["col"],$W["val"],$W["op"]);}foreach($nm
as$Cf=>$W){if(idx(idx($Hj,$Cf,[]),"fun")){$y="";break;}$y
.=where_link($q++,$Cf,$W);}}$Le=select_value($X,$y,$j,$Hl,($de?[]:idx($Fe,$v,[])));if($X===null&&!$de&&isset($Ee[$v]))$Le="<mark>$Le</mark>";$s=bracket_escape($om);$r=h("val[$s][".bracket_escape($v)."]");$Pi=idx(idx($_POST["val"],$s),bracket_escape($v));$tm=idx($j["privileges"],"update")&&!is_identity_always($j);$Rc=$K[$Yg][$v];$Sc=!is_array($J[$v])&&!is_blob($j)&&is_utf8($Rc)&&!$de&&!$j["generated"]&&$tm;$V=($de=="min"||$de=="max"?$k[$rb]["type"]:$j["type"]);$Fl=preg_match('~text|json|lob~',$V);$uf=preg_match(number_type(),$V)||preg_match('~^(avg|ceil|char_length|count|count distinct|floor|len|length|round|sum|time_to_sec)$~',$de);echo"<td id='$r'".($uf&&($X===null||is_numeric(strip_tags($Le))||$V=="money")?" class='number'":"");if(($_GET["modify"]&&$Sc&&$Rc!==null)||$Pi!==null){$qe=h($Pi!==null?$Pi:$Rc);echo">".($Fl?"<textarea name='$r' cols='30' rows='".(substr_count($Rc,"\n")+1)."'>\n$qe</textarea>":"<input name='$r' value='$qe' size='$Yf[$v]'>");}else{$ig=(strpos($Le,"<i>…</i>")!==false);if($ig&&!$de&&$j&&$X===$Rc)$Le=preg_replace('~<i>…</i>((</\w+>)*)$~',"\\1<a href='".addcslashes($Gl,'\\$')."'".on('click','selectLoadText').">…</a>",$Le);$Qc=adminer()->editVal($Rc,$j);echo($tm?" data-text='".($ig?2:($Fl?1:0))."'".($Sc?"":" data-warning='".lang(280)."'").($Sc&&!$ig&&html_entity_decode(strip_tags($Le),ENT_QUOTES,"UTF-8")!==$Qc?" data-value='".h($Qc)."'":""):"").">$Le";}}}if($Ma)echo"<td>";adminer()->backwardKeysPrint($Ma,$K[$Yg]);echo"</tr>\n";}if(is_ajax())exit;echo"</table>\n","</div>\n";}if(!is_ajax()){$na=get_settings("adminer_import");if($K||$D||$we){$od=true;if($_GET["page"]!="last"){if(!$x||(count($K)<$x&&($K||!$D)))$Xd=($D?$D*$x:0)+count($K);elseif(JUSH!="sql"||!$tf){$Xd=($tf?null:found_rows($T,$Z));$od=!driver()->hasEstimatedRows();if($Xd===null||(!$od&&$Xd<max(1e4,2*($D+1)*$x))){$Xd=first(slow_query(count_rows($a,$Z,$tf,$p)));$od=true;}}}if(!support("cursor"))$we=(($Xd===false?count($K)+1:$Xd-$D*$x)>$x);$ji=($x&&($we||$D));if($ji)echo($we?'<p><a href="'.h(pagination_href($D+1)).'" class="loadmore"'.on('click','selectLoadMore',lang(281)).'>'.lang(282).'</a>':''),"\n";echo"<div class='footer'><div>\n";if($ji){$sg=($Xd===false?$D+($K?(count($K)>=$x?2:1):0):floor(($Xd-1)/$x));echo"<fieldset><legend>".lang(283)."</legend>";if(!support("cursor")){echo
pagination(0,$D).($D>5?" …":"");for($q=max(1,$D-4);$q<min($sg,$D+5);$q++)echo
pagination($q,$D);if($sg>0)echo($D+5<$sg?" …":""),($od&&$Xd!==false?pagination($sg,$D):" <a href='".h(remove_from_uri("page")."&page=last")."' title='~$sg'>".lang(284)."</a>");}else
echo
pagination(0,$D).($D>1?" …":""),($D?pagination($D,$D):""),($we?pagination($D+1,$D)." …":"");echo"</fieldset>\n";}echo"<fieldset>","<legend>".lang(285)."</legend>";$yc=($od?"":"~ ").$Xd;$Gf=($Xd!==false?($od?"":"~ ").lang(182,$Xd):"");echo
checkbox("all",1,0,$Gf,on('click','countRows',$yc))."\n","</fieldset>\n";if(adminer()->selectCommandPrint())echo'<fieldset',($_GET["modify"]?'':" title='".lang(183)."'"),'>
<legend><a href=\'',h($_GET["modify"]?remove_from_uri("modify"):relative_uri()."&modify=1"),'\'>',lang(286),'</a></legend><div>
<input type=\'submit\' id=\'save\' value=\'',lang(24),'\'',($_GET["modify"]||$_POST["val"]?'':" class='jsonly' disabled"),'>
</div></fieldset>

<fieldset><legend>',lang(152),' <span id="selected"></span></legend><div>
<input type=\'submit\' name=\'edit\' value=\'',lang(20),'\'>
',(support("sql")?"<input type='submit' name='clone' value='".lang(271)."'>\n":""),'<input type=\'submit\' name=\'delete\' value=\'',lang(28),'\'',confirm(),'>
</div></fieldset>
';$Vd=adminer()->dumpFormat();foreach((array)$_GET["columns"]as$c){if($c["fun"]||($c["col"]!=""&&!isset($k[$c["col"]]))){unset($Vd['sql']);break;}}if($Vd){print_fieldset("export",lang(82)." <span id='selected2'></span>");$gi=adminer()->dumpOutput();echo($gi?html_select("output",$gi,$na["output"])." ":""),html_select("format",$Vd,$na["format"])," <input type='submit' name='export' value='".lang(82)."'>\n","</div></fieldset>\n";}adminer()->selectEmailPrint(array_filter($Wc,'strlen'),$d);echo"</div></div>\n";}if(adminer()->selectImportPrint())echo"<p>","<a href='#import' class='toggle'>".lang(81)."</a>","<span id='import'".($_POST["import"]?"":" class='hidden'").">: ",($wm?input_hidden(ini_get("session.upload_progress.name"),$wm):""),file_input(" name='csv_file'"," ".html_select("separator",["csv"=>"CSV,","csv;"=>"CSV;","tsv"=>"TSV"],$na["format"])." <input type='submit' name='import' value='".lang(81)."'>".($wm?" <progress class='jsonly hidden' max='1' value='0'></progress>":"")),"</span>";echo
input_token(),"</form>\n",(!$p&&$M?"":script("tableCheck();"));}}}if(is_ajax()){ob_end_clean();exit;}}elseif(isset($_GET["variables"])){$Q=isset($_GET["status"]);page_header($Q?lang(88):lang(87));$Nm=($Q?adminer()->showStatus():adminer()->showVariables());if(!$Nm)echo"<p class='message'>".lang(22)."\n";else{echo"<table>\n";foreach($Nm
as$J){echo"<tr>";$v=array_shift($J);echo"<th><code class='jush-".JUSH.($Q?"status":"set")."'>".h($v)."</code>";foreach($J
as$X)echo"<td>".nl_br(h($X));}echo"</table>\n";}}elseif(isset($_GET["script"])){header("Content-Type: application/json; charset=utf-8");if($_GET["script"]=="db"){$fl=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];foreach(table_status()as$A=>$T){json_row("Comment-$A",h($T["Comment"]).($T["Error"]?" <span class='error'>".h($T["Error"])."</span>":""));if(!is_view($T)||preg_match('~materialized~i',$T["Engine"])){foreach(["Engine","Collation"]as$v)json_row("$v-$A",h($T[$v]));foreach(array_keys($fl+["Auto_increment"=>0,"Rows"=>0])as$v){if(array_key_exists($v,$T))json_row("$v-$A",format_status($T,$v));if($T[$v]!=""&&isset($fl[$v]))$fl[$v]+=($T["Engine"]!="InnoDB"||$v!="Data_free"?$T[$v]:0);}}}if(function_exists('Adminer\db_status'))$fl=db_status();foreach($fl
as$v=>$X)json_row("sum-$v",adminer()->formatSizeValue($X));json_row("");}else{foreach(count_tables(adminer()->databases(false))as$g=>$X){json_row("tables-$g",format_number($X));json_row("size-$g",db_size($g));}json_row("");}exit;}else{if(!isset($_GET["select"])&&support("single_table")){$U=tables_list();if($U)redirect(ME.(support("table")?"table=":"select=").url_escape(key($U)));}$zg=ME.(isset($_GET["select"])?"select=&":"");$yl=array_merge((array)$_POST["tables"],(array)$_POST["views"]);if($yl&&!$i&&!$_POST["search"]){$H=true;$Cg="";if(JUSH=="sql"&&$_POST["tables"]&&count($_POST["tables"])>1&&($_POST["drop"]||$_POST["truncate"]||$_POST["copy"]))queries("SET foreign_key_checks = 0");if($_POST["truncate"]){if($_POST["tables"])$H=truncate_tables($_POST["tables"]);$Cg=lang(287);}elseif($_POST["move"]){$H=move_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$Cg=lang(288);}elseif($_POST["copy"]){$H=copy_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$Cg=lang(289);}elseif($_POST["drop"]){if($_POST["views"])$H=drop_views($_POST["views"]);if($H&&$_POST["tables"])$H=drop_tables($_POST["tables"]);$Cg=lang(290);}elseif(JUSH=="sqlite"&&$_POST["check"]){foreach((array)$_POST["tables"]as$S){foreach(get_rows("PRAGMA integrity_check(".q($S).")")as$J)$Cg
.="<b>".h($S)."</b>: ".h($J["integrity_check"])."<br>";}}elseif(JUSH=="mssql"&&$_POST["check"]){foreach((array)$_POST["tables"]as$S){foreach(get_rows("DBCC CHECKTABLE (".q(table($S)).") WITH TABLERESULTS")as$J)$Cg
.="<b>".h($S)."</b>: ".h($J["MessageText"])."<br>";}}elseif(JUSH!="sql"){$H=(JUSH=="sqlite"?queries("VACUUM"):apply_queries("VACUUM".($_POST["optimize"]?" ANALYZE":""),(array)$_POST["tables"]));$Cg=lang(291);}elseif(!$_POST["tables"])$Cg=lang(19);elseif($H=queries(($_POST["optimize"]?"OPTIMIZE":($_POST["check"]?"CHECK":($_POST["repair"]?"REPAIR":"ANALYZE")))." TABLE ".implode(", ",array_map('Adminer\idf_escape',$_POST["tables"])))){while($J=$H->fetch_assoc())$Cg
.="<b>".h($J["Table"])."</b>: ".h($J["Msg_text"])."<br>";}queries_redirect(relative_uri(),$Cg,$H);}page_header(($_GET["ns"]==""?lang(17).": ".h(DB):lang(16).": ".h($_GET["ns"])),$i,true);if(adminer()->homepage()){if($_GET["ns"]!==""){$C=$_GET["order"];$ae=($C||support("fast_status"));echo"<div>\n","<h3 id='tables-views'>".lang(292)."</h3>\n";$xl=($ae?table_status():tables_list());$Ld=$_GET["filter"];if($Ld!=""){foreach($xl
as$S=>$Q){if(stripos("$S",$Ld)===false)unset($xl[$S]);}}if(!$xl)echo"<p class='message'>".lang(19)."\n";else{echo"<form method='post'>\n";if(support("table")){echo"<fieldset><legend>".lang(15)." <span id='selected2'></span></legend><div>";$Jh=idx($_POST,"op",JUSH=="elastic"?"should":"LIKE %%");echo
html_select("op",adminer()->operators(),$Jh);$G=($_POST?$_POST["query"]:$_GET["query"]);echo" <input type='search' name='query' value='".h($G!=""?$G:$Ld)."'".on('keydown','submitKeydown','search').">"," <input type='submit' name='search' value='".lang(18)."'>\n","</div></fieldset>\n";if(!$i&&(!$_POST||$_POST["search"])&&$G!="")search_tables($G,$Jh);}echo"<div class='scrollable'>\n","<table class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n",'<thead><tr>','<td class="hover"><input id="check-all" type="checkbox" class="jsonly" title="'.lang(176).'"'.on('click','formCheck','^(tables|views)\[').'>';$d=["Name"=>(support("table")||support("indexes")?[lang(157),"table",lang(49)]:[lang(157)]),"Engine"=>[lang(293).doc_link(['sql'=>'storage-engines.html'])],];$ub=collations();if($ub)$d["Collation"]=[lang(148).doc_link(['sql'=>'charset-charsets.html','mariadb'=>'supported-character-sets-and-collations/'])];if(function_exists('Adminer\alter_table'))$d["Data_length"]=[lang(294).doc_link(['sql'=>'show-table-status.html',]),"create",lang(51),];if(support("indexes"))$d["Index_length"]=[lang(295).doc_link(['sql'=>'show-table-status.html',]),"indexes",lang(160),];$d["Data_free"]=[lang(296).doc_link(['sql'=>'show-table-status.html']),"edit",lang(52)];if(function_exists('Adminer\alter_table'))$d["Auto_increment"]=[lang(58).doc_link(['sql'=>'example-auto-increment.html','mariadb'=>'auto_increment/']),"auto_increment=1&create",lang(51),];$d["Rows"]=[lang(297).doc_link(['sql'=>'show-table-status.html',]),"select",lang(48),];if(support("comment"))$d["Comment"]=[lang(57).doc_link(['sql'=>'show-table-status.html',]),];$d=adminer()->tablesColumns($d);$ah=$d["Name"];unset($d["Name"]);echo'<th class="sticky"'.(!$C&&!preg_match('~^(sqlite|mongo)$~',JUSH)?" aria-sort='ascending'":'').'><a href="'.h(substr($zg,0,-1))."\">$ah[0]</a>";$Ca=['Engine','Collation','Comment'];foreach($d
as$v=>$c)echo"<th".($C==$v?" aria-sort='".(in_array($v,$Ca)?"ascending":"descending")."'":"")."><a href='".h($zg)."order=$v'>$c[0]</a>";echo"<tbody>\n";if($C){uasort($xl,function($ga,$Ja)use($C,$Ca){$I=($ga[$C]<$Ja[$C]?-1:($ga[$C]>$Ja[$C]?1:0));return(in_array($C,$Ca)?$I:-$I);});}$U=0;$fl=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];$q=0;foreach($xl
as$A=>$Q){$Qm=($ae?is_view($Q):$Q!==null&&!preg_match('~table|sequence~i',$Q));$Q=($ae?$Q:['Engine'=>$Q]);$r="table-".($q++);echo'<tr><td class="hover">'.checkbox(($Qm?"views[]":"tables[]"),$A,in_array("$A",$yl,true),"","","",$r),'<th class="sticky">'.($ah[1]?"<a href='".h(ME."$ah[1]=").url_escape($A)."' title='$ah[2]' id='$r'>".h($A).'</a>':h($A));if($Qm&&!preg_match('~materialized~i',$Q['Engine'])){$Ml=lang(156);echo'<td colspan="'.(count($d)-($d["Rows"]?1:0)-($d["Comment"]?1:0)).'">'.(support("view")?"<a href='".h(ME)."view=".url_escape($A)."' title='".lang(50)."'>$Ml</a>":$Ml);if($d["Rows"])echo"<td align='right'><a href='".h(ME)."select=".url_escape($A)."' title='".lang(48)."'>?</a>";if($d["Comment"])echo'<td>'.h($Q['Comment']);}else{if($ae){foreach(array_keys($fl)as$v)$fl[$v]+=($Q["Engine"]!="InnoDB"||$v!="Data_free"?idx($Q,$v):0);}foreach($d
as$v=>$c){$r=" id='$v-".h($A)."'";echo($c[1]?"<td align='right'>".($v=="Index_length"&&$Q["invalid_index"]?"<span class='error'>INVALID</span> ":"")."<a href='".h(ME."$c[1]=").url_escape($A)."'$r title='$c[2]'>".format_status($Q,$v)."</a>":"<td$r>".h(idx($Q,$v,'?')).($v=="Comment"&&$Q["Error"]?" <span class='error'>".h($Q["Error"])."</span>":""));}$U++;}echo"\n";}echo"<tr><td class='hover'><th class='sticky'>".lang(272,count($xl)),($d["Engine"]?"<td>".h(JUSH=="sql"?get_val("SELECT @@default_storage_engine"):""):""),($d["Collation"]?"<td>".h(db_collation(DB,$ub)):'');if($ae&&function_exists('Adminer\db_status'))$fl=db_status();foreach($fl
as$v=>$el)echo($d[$v]?"<td align='right' id='sum-$v'>".($ae?adminer()->formatSizeValue($el):""):"");echo"\n","</table>\n",($ae?'':script("ajaxSetHtml('".js_escape(ME)."script=db');")),"</div>\n";if(!information_schema(DB)){$Jm="<input type='submit' value='".lang(298)."'".on_help("VACUUM")."> ";$Oh="<input type='submit' name='optimize' value='".lang(299)."'".on_help(JUSH=="sql"?"OPTIMIZE TABLE":"VACUUM ANALYZE")."> ";$Xi=(JUSH=="sqlite"?$Jm."<input type='submit' name='check' value='".lang(300)."'".on_help("PRAGMA integrity_check")."> ":(JUSH=="pgsql"?$Jm.$Oh:(JUSH=="mssql"?"<input type='submit' name='check' value='".lang(300)."'".on_help("DBCC CHECKTABLE")."> ":(JUSH=="sql"?"<input type='submit' value='".lang(301)."'".on_help("ANALYZE TABLE")."> ".$Oh."<input type='submit' name='check' value='".lang(300)."'".on_help("CHECK TABLE")."> "."<input type='submit' name='repair' value='".lang(302)."'".on_help("REPAIR TABLE")."> ":"")))).(function_exists('Adminer\truncate_tables')?"<input type='submit' name='truncate' value='".lang(303)."'".confirm().on_help(JUSH=="sqlite"?"DELETE":"TRUNCATE".(JUSH=="pgsql"?"":" TABLE"))."> ":"").(function_exists('Adminer\drop_tables')?"<input type='submit' name='drop' value='".lang(153)."'".confirm().on_help("DROP TABLE").">":"");echo($Xi?"<div class='footer'><div>\n<fieldset><legend>".lang(152)." <span id='selected'></span></legend><div>$Xi\n</div></fieldset>\n":"");$f=(support("scheme")?adminer()->schemas():adminer()->databases());if(count($f)!=1&&function_exists('Adminer\move_tables')){echo"<fieldset><legend>".lang(304)." <span id='selected3'></span></legend><div>";$g=(isset($_POST["target"])?$_POST["target"]:(support("scheme")?$_GET["ns"]:DB));echo($f?html_select("target",$f,$g):'<input name="target" value="'.h($g).'" autocapitalize="off">'),"</label> <input type='submit' name='move' value='".lang(139)."'>",(support("copy")?" <input type='submit' name='copy' value='".lang(29)."'> ".checkbox("overwrite",1,$_POST["overwrite"],lang(305)):""),"</div></fieldset>\n";}echo"<input type='hidden' name='all' value=''".on('click','countTables',$U).">\n",input_token(),"</div></div>\n";}echo"</form>\n",script("tableCheck();");}echo(function_exists('Adminer\alter_table')?"<p class='links hover'><a href='".h(ME)."create='>".lang(83)."</a>\n":''),(support("view")?"<a href='".h(ME)."view='>".lang(84)."</a>\n":""),"</div>\n";if(support("routine")){echo"<div>\n","<h3 id='routines'>".lang(78)."</h3>\n";$Tj=routines();if($Tj){echo"<table class='odds'>\n",'<thead><tr><th>'.lang(217).'<th>'.lang(56).'<th>'.lang(252)."<td class='hover'><tbody>\n";foreach($Tj
as$q=>$J){$r="routine-$q";$A=($J["SPECIFIC_NAME"]==$J["ROUTINE_NAME"]?"":"&name=".url_escape($J["ROUTINE_NAME"]));echo'<tr>',"<th id='$r'><a href=\"".h(ME.($J["ROUTINE_TYPE"]!="PROCEDURE"?'callf=':'call=').url_escape($J["SPECIFIC_NAME"]).$A).'"'.' title="'.($J["DTD_IDENTIFIER"]=="trigger"?lang(167):lang(224)).'">'.h($J["ROUTINE_NAME"]).'</a>','<td>'.h($J["ROUTINE_TYPE"]),'<td>'.h($J["DTD_IDENTIFIER"]),'<td class="hover"><a href="'.h(ME.($J["ROUTINE_TYPE"]!="PROCEDURE"?'function=':'procedure=').url_escape($J["SPECIFIC_NAME"]).$A).'"'." id='$r-alter' aria-labelledby='$r-alter $r'>".lang(163)."</a>";}echo"</table>\n";}echo'<p class="links hover">'.(support("procedure")?'<a href="'.h(ME).'procedure=">'.lang(251).'</a>':'').'<a href="'.h(ME).'function=">'.lang(250)."</a>\n","</div>\n";}if(support("event")){echo"<div>\n","<h3 id='events'>".lang(80)."</h3>\n";$K=get_rows("SHOW EVENTS");if($K){echo"<table>\n","<thead><tr><th>".lang(217)."<th>".lang(306)."<th>".lang(242)."<th>".lang(243)."<td class='hover'><tbody>\n";foreach($K
as$q=>$J){$r="event-$q";echo"<tr>","<th id='$r'>".h($J["Name"]),"<td>".($J["Execute at"]?lang(307)."<td>".h($J["Execute at"]):lang(244)." ".h($J["Interval value"])." ".h($J["Interval field"])."<td>".h($J["Starts"])),"<td>".h($J["Ends"]),'<td class="hover"><a href="'.h(ME).'event='.url_escape($J["Name"])."\" id='$r-alter' aria-labelledby='$r-alter $r'>".lang(163).'</a>';}echo"</table>\n";$ld=get_val("SELECT @@event_scheduler");if($ld&&$ld!="ON")echo"<p class='error'><code class='jush-sqlset'>event_scheduler</code>: ".h($ld)."\n";}echo'<p class="links hover"><a href="'.h(ME).'event=">'.lang(241)."</a>\n","</div>\n";}}}}page_footer();