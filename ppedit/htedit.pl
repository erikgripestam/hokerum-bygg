#!/usr/bin/perl
$|=1;
##############################################################################
#
# CONFIGURATION VARIABLES
#
$admin_login   = '1312347';  # TO ACCESS htEdit itself
$admin_pass    = 'H56bGy7';  #

$script_dir    = ".";
$tpl_dir       = $script_dir;
$script_url    = "";
$html_base_dir = "/usr/local/home/1312347/www";  ## To control access. If set, you can't setup password
                      ## for directories upper than specified  
$crypt_pass  = 1; ## (1 - Encrypt, 0 - Save plain text) in .htpasswd

use CGI;
use CGI::Carp qw/fatalsToBrowser/;
use Cwd;
use File::Spec qw/catdir/;

$dir_delim = File::Spec->catdir('','');

%action_titles = (
    ''    =>      'Lista Lösenskyddade Kataloger',
    'add' =>      'Skydda Kataloger',
    'del' =>      'Ta bort Lösenordsskydd',
    'add_save' => 'Skyddade Kataloger',
    'edit_save'=> 'Ändrade Kataloger'
);

$q = new CGI;
$style = &load_file('style.css');
$header = &process_template('header.html');
$footer = &process_template('footer.html');

&check_auth;

print $q->header unless ($headers_printed);

$action = $q->param('action');
$action_title = $action_titles{$action};


if ($action eq 'add'){
     print &process_template('add_form.html');
} elsif ($action eq 'add_save'){            
    &add_save;
} elsif ($action eq 'edit'){            
     my $dir_config = &get_by_id($q->param('id'));
     $dir_config->{users} = &load_any_file(File::Spec->catdir($dir_config->{path},'.htpasswd'));
     print &process_template('edit_form.html', {%$dir_config, 
    'crypt_msg' => '<br><b>Bytte av krypterat lösenord.</b> Om du vill ändra, '.
    'ditt krypterade lösenord,ta bort den och skriv ett nytt lösenord så  ' .
    ' krypteras det på nytt när du klickar på Skapa.'.
    ''.
    ' '
    });
} elsif ($action eq 'edit_save'){            
    &edit_save;
} elsif ($action eq 'del'){            
    &del;
} elsif ($action eq 'browse_dir'){            
    &browse_dir;
} elsif ($action eq 'browse_files'){            
    &browse_files;
} else {
     $lines = '';
     foreach (@lines = &get_lines){
        $_->{files_d} = join(' ', @{$_->{files}});
        $lines .= &process_template('index_line.html', $_);        
     }
     print &process_template('index.html', {lines => $lines});   
}

sub get_by_id {
    my $id = shift;
    my $dir_config = undef;
    foreach (@lines = &get_lines){
       next unless ($_->{id} == $id);
       $_->{files} = join(' ', @{$_->{files}});
       $dir_config = $_;
       last;
    }
    return $dir_config;
}


##############################################################################
###############################################################################
sub browse_dir {
    my $dir             = $q->param('dir'); ##current
    my $init_dir        = $q->param('init_dir'); ## 0/1 (set if it open from old config)
RETRY:;
    $| = 1;
    $dir = $html_base_dir unless (length $dir);
    $dir = cwd()          unless (length $dir);
    $dir = &clean_path($dir);
    &error("You are not allowed to view $dir") unless &check_security($dir);
    my @dirs = split(/\Q$dir_delim\E/, $dir );
    my $dir_link = "";
    my $p = "";
    foreach (@dirs){
        next unless length;
        $p = length $p ? File::Spec->catdir($p, $_) : $_;
        if (&check_security($p)){
        $dir_link .= qq~<a href="htedit.pl?action=browse_dir&dir=$p"><b>$_</b></a>/~;
        } else {
        $dir_link .= qq~<b>$_</b>/~;
        }
    }

    unless (opendir(D, $dir)) {
         if ($init_dir){ ## start from current directory
            $init_dir = 0;
            $dir = ''; 
            goto RETRY; 
         } else {
             die("Kan inte öppna katalogen: $dir");
         }
    }
    print qq~
    <html><head><title>Välj Katalog</title>
        <style> 
            body,td,th,input { 
                font-family: 'Helvetica', sans-serif; 
                font-size: 0.8em; }
            td { background-color: #F0F0F0;}
        </style>
        <script>
            function clicked(rd){
                window.opener.browse_dir_clicked(rd.value);
                window.close();
            }
        </script>
    <body bgcolor=white>    
    <center>
    <b>Sökväg till Kataloger $dir_link</b>
    <table align=center bgcolor=#E0E0E0 cellpadding=3>
    <tr>
        <th>&nbsp;</th>
        <th>&nbsp;</th>
        <th>Kataloger</th>
        <th>Rättigheter</th>
        <th>Skapad</th>
    </tr>
~;

print qq~
    <tr>
        <td>&nbsp;</td>
        <td align=center><b>..</b></td>
        <td colspan=3><a href="htedit.pl?action=browse_dir&dir=$dir/..">.. <b>föregående Kataloger</b></td>
    </tr>   
    <form>
~
if &check_security("$dir/..");

    while ($fn = readdir(D)){
        my $file = File::Spec->catdir($dir, $fn);
        next unless (-d $file);
        my @stat = stat($file);
        next if ($fn =~ /^\.|\.\.$/);
        $mode  = &format_permissions($stat[2]);    
        $cdate = &format_date($stat[9]);
    print qq~
    <tr>
        <td><input type=radio name=dir value="$file" onclick='clicked(this)'></td>
        <td align=center><b>D</b></td>
        <td><a href="htedit.pl?action=browse_dir&dir=$file"><b>$fn</b></a></td>
        <td nowrap>$mode</td>
        <td nowrap>$cdate</td>
    </tr>
~;
    }
    close(D);
    print qq~
    </form>
    </table>
    </center>
    </body></html>
~;
}

##############################################################################
###############################################################################
sub browse_files {
    my $dir             = $q->param('dir');      ##current
    my %files;     
    $files{$_}++ foreach (split(/,/, $q->param('files')));
    my $init_dir        = $q->param('init_files'); ##0/1 (set if it open from old config)

RETRY:;
    $| = 1;
    $dir = cwd() unless (length $dir);
    $dir = &clean_path($dir);
    my @dirs = split(/\Q$dir_delim\E/, $dir );
    &error("You are not allowed to view $dir") unless &check_security($dir);

    my $dir_link = "";
    my $p = "";
    foreach (@dirs){
        next unless length;
        $p = length $p ? File::Spec->catdir($p, $_) : $_;
        $dir_link .= qq~<a href="htedit.pl?action=browse_dir&dir=$p"><b>$_</b></a>/~;
    }

    unless (opendir(D, $dir)) {
         if ($init_dir){ ## start from current directory
            $init_dir = 0;
            $dir = ''; 
            goto RETRY; 
         } else {
             die("Kan inte öppna katalogen: $dir");
         }
    }
    print qq~
    <html><head><title>Select Files</title>
        <style> 
            body,td,th,input { 
                font-family: 'Helvetica', sans-serif; 
                font-size: 0.8em; }
            td { background-color: #F0F0F0;}
        </style>
        <script>
            function do_select(){
                var frm = document.forms[0];
                var res = new Array();
                if (frm.elements['file'].length > 1){
                    for (var i=0;i<frm.elements['file'].length;i++){
                        alert(elem.name + ' ' + elem.value);
                        var elem = frm.elements['file'][i];
                        if (elem.checked) res.push(elem.value);
                    }
                } else if (frm.elements['file'] && frm.elements['file'].value.length) {
                    elem = frm.elements['file'];
                    if (elem.checked) res.push(elem.value);                   
                }
                res = res.join(',');
                window.opener.select_files_clicked(res);
                window.close();
            }
        </script>
    <body bgcolor=white>    
    <center>
    <b>Sökväg till kataloger $dir</b>
    <table align=center bgcolor=#E0E0E0 cellpadding=3>
    <tr>
        <th>&nbsp;</th>
        <th>&nbsp;</th>
        <th>Filer</th>
        <th>Rättigheter</th>
        <th>Storlek</th>
        <th>Skapad</th>
    </tr>
    <form>
~;
    while ($fn = readdir(D)){
        my $file = File::Spec->catdir($dir, $fn);
        next unless (-f $file);
        my @stat = stat($file);
        $mode  = &format_permissions($stat[2]);    
        $cdate = &format_date($stat[9]);
        $size = &format_size($stat[7]);
        $checked = exists $files{$fn} ? 'checked' : '';
    print qq~
    <tr>
        <td><input type=checkbox name=file value="$fn" $checked></td>
        <td align=center><b>F</b></td>
        <td><b>$fn</b></td>
        <td nowrap>$mode</td>
        <td nowrap>$size</td>
        <td nowrap>$cdate</td>
    </tr>
~;
    }
    close(D);
    print qq~
    </form>
    </table>
    <input type=button value=Select onclick='do_select()'>
    </center>
    </body></html>
~;
}


sub clean_path {
  my $dir = shift;
  my @dirs = split( /\Q$dir_delim\E/, $dir );
  my @d = ();
  my $skip = 0;
  foreach (reverse @dirs){
    if ($_ eq '..') {
        $skip++;
        next;
    }
    if ($_ eq '.') {
        next;
    }
    if ($skip) {
        $skip--;
        next;
    } else {
        unshift @d, $_;
    }
  }
  return File::Spec->catdir(@d);
}


sub format_permissions {
    my ($p) = @_;
    my $res = "--- --- ---";

    substr($res, -1, 1)='x' if ($p & 1);
    substr($res, -2, 1)='w' if ($p & 2);
    substr($res, -3, 1)='r' if ($p & 4);

    substr($res, -5, 1)='x' if ($p & 8);
    substr($res, -6, 1)='w' if ($p &16);
    substr($res, -7, 1)='r' if ($p &32);

    substr($res, -9, 1)='x' if ($p &64);
    substr($res,-10, 1)='w' if ($p &128);
    substr($res,-11, 1)='r' if ($p &256);

    return $res;
}

sub format_date { ## for file  
    my @t = localtime(shift);
    return sprintf("%02d-%02d-%04d", $t[3], $t[4], $t[5] + 1900);
}

sub format_size { ## for file  
    my $s = shift;
    return sprintf("%.2f K", $s/1024);
}


##############################################################################
##                        SUBROUTINES                                       ##
sub process_template {
    my $tpl_name = shift;
    my $v = shift;
    open(TEMPLATE_FILE, "$tpl_dir/$tpl_name") or die("Kan inte öppna HTML Template: $tpl_name");
    my $tpl = join('', <TEMPLATE_FILE>);
    close(TEMPLATE_FILE);
    $tpl =~ s/<%PERL:(.+?)%>/&get_common($1)/eg;
    $tpl =~ s/<%(.+?)%>/(defined $v->{$1})?$v->{$1}:""/eg;
    return $tpl;
}

sub get_common {
    my $v = shift;
    defined $$v ? $$v : '';
}

sub load_file {    
    my $fn = shift;
    open(FILE, "$tpl_dir/$fn") or die("Kan inte öppna fil: $fn");
    my $f = join('',<FILE>);
    close(FILE);
    return $f;
}

sub load_any_file {    
    my $fn = shift;
    open(FILE, "$fn") or die("kan inte öppna fil: $fn");
    my $f = join('',<FILE>);
    close(FILE);
    return $f;
}

sub get_lines {
    open(F, "<htedit.db") or die("Kan inte öppna fil htdb: $!");
    my @res = ();
    foreach (<F>){
        chomp;
        s/^\s+//; s/\s+$//;
        @a = split(/\|/);
        my $l = {
            'id'      => $a[0],
            'path'    => $a[1],
            'comment' => $a[2],
            'files' => [ @a[3 .. $#a] ]
        };
        push @res, $l;
    }
    close(F);
    return @res;
}

sub add_save {
    my $path     = $q->param('path');
    my $comment  = $q->param('comment');
    my $files    = $q->param('files');
    my $users    = $q->param('users');
    ## 
    ######## initial checks
    &error("Sökväg finns ej: $path") unless (-d $path);
    die("Security violation: $path") unless &check_security($path);
    my %users;
    foreach (split(/[\n]+/, $users)){
        s/^\s+//; s/\s+$//;
        next unless length;
        my ($l, $p) = split(/:/);   
        &error("Lösenord fattas för användare: '<i>$_</i>'. Var vänlig och använd'<i>:</i>' och däeeftermata in lösenord.")
        unless length $p;
        &error("Duplicate User: '$l'. Use another username or delete this line")
        if exists $users{$l};
        $users{$l} = $p;
    }    
    &error("Users list empty: please enter at least one") unless (keys %users);
    my @files = split(/,/, $files);
    foreach (@files){
        s/([^\w\d])/\\$1/g;
    }
    ####### now check directory for existsing and changed files
    ####### and also find used .htpasswd names
    $htaccess = File::Spec->catdir($path,'.htaccess');
    $htpasswd = File::Spec->catdir($path,'.htpasswd');
    if (-f $htaccess){
        &error(".htaccess fil finns i <i>$path</i> och kan inte skapas. Editera den.");
    }
    if (-f $htpasswd){
        &error(".htpasswd fil finns i <i>$path</i> och kan inte skapas. Editera den.");
    }

    ####### write .htaccess & .htpasswd file
    open(FA, ">$htaccess") or 
    error("Kan inte öppna <i>$htaccess</i> för att skriva ($!). 
    har felaktig rättigheter <i>$dir</i>
    ");
    unless (length $comment){
        $comment = "Protected_Area";
    }
    print FA 
qq~## HTEDIT - DELETE THIS LINE IF YOU EDIT THIS FILE!
## created with htEdit (http://cgi-central.net)
## comment: $comment
## path:    $path      
AuthName "$comment"
AuthType basic
~;
    if (@files){
        $file_list = join("|", @files);
        print FA qq~
## HTEDIT FILES: $files
## HTEDIT PASS:  $htpasswd
<FilesMatch "^$file_list\$">
    AuthUserFile $htpasswd
    require valid-user
</FilesMatch>
## END OF HTEDIT FILES: $files
~;
    } else {
        print FA qq~
## HTEDIT FILES: *
    AuthUserFile $htpasswd
    require valid-user
## END OF HTEDIT FILES: *
~;
    }
    print FA qq~
## END OF HTEDIT CODE
~;
    close(FA);    
    ######## write .htpasswd
    open(FP, ">$htpasswd") or 
    error("Kan inte öppna <i>$htpasswd</i> för att skriva ($!).
    <i>$dir</i>
    ");
    foreach $l (keys %users){
        my $hash = rand(1000000);
        print FP "$l:".($crypt_pass ? crypt($users{$l}, $hash) : $users{$l})."\n" ;
    }
    close(FP);
    ### save to database
    my $id = &get_next_id;

    open(DB, ">>$script_dir/htedit.db") or die("Kan inte öppna htedit.db för att skriva($!). Kolla rättigheter.");
    print DB "$id|$path|$comment|$files\n";
    close(DB);
    print &process_template("add_success.html", {htpasswd => $htpasswd, htaccess => $htaccess });
}

##############################################################################
##############################################################################
sub edit_save {
    my $id       = $q->param('id');
    my $users    = $q->param('users');
    ## 
    ######## initial checks
    my $dir_config = &get_by_id($id);
    &error("Kan inte hitta information om #$id") unless ($dir_config);
    my $path = $dir_config->{path};
    die("Security violation: $path") unless &check_security($path);
    &error("Sökväg finns ej: $path") unless (-d $path);

    my %users;
    foreach (split(/[\n]+/, $users)){
        s/^\s+//; s/\s+$//;
        next unless length;
        my ($l, $p) = split(/:/);   
        &error("Lösenord fattas för användare: '<i>$_</i>'. Var vänlig och använd '<i>:</i>'och därefter mata in lösenord.")
        unless length $p;
        &error("Duplicate User: '$l'. Use another username or delete this line")
        if exists $users{$l};
        $users{$l} = $p;
    }    
    &error("Users list empty: please enter at least one") unless (keys %users);

    $htpasswd = File::Spec->catdir($path,'.htpasswd');
    my %exists = ();
    ######## read .htpasswd
    open(FP, "<$htpasswd") or 
    error("Kan inte öppna <i>$htpasswd</i> för läsning innan uppdatering ($!).
    <i>$dir</i>
    Felaktig rättigheter.");
    while (<FP>){
        chomp;
        s/^\s+//; s/\s+$//;
        my ($l,$p) = split(/:/);
        $exists{$l} = $p;
    }
    close(FP);

    ######## write .htpasswd
    open(FP, ">$htpasswd") or 
    error("Kan inte öppna <i>$htpasswd</i> för att skriva ($!).
    <i>$dir</i>
    Felaktig rättighet.");
    foreach $l (keys %users){
        my $hash = rand(1000000);
        print FP "$l:".
        (($crypt_pass && $exists{$l} ne $users{$l})
            ? crypt($users{$l}, $hash):$users{$l})
                 ."\n" ;
    }
    close(FP);

    ##
    print &process_template("edit_success.html", {htpasswd => $htpasswd, htaccess => $htaccess });
}

##############################################################################
##############################################################################
sub del {
    my $id       = $q->param('id');
    ## 
    ######## initial checks
    my $dir_config = &get_by_id($id);
    &error("Kan inte hitta information #$id") unless ($dir_config);
    my $path = $dir_config->{path};
    &error("Sökväg finns ej: $path") unless (-d $path);
    die("Security violation: $path") unless &check_security($path);

    ##
    my $htaccess = "$path/.htaccess";
    my $htpasswd = "$path/.htpasswd";
    if (-f $htaccess){
        open(HA, "<$htaccess") or die("Kan inte öppna $htaccess");
        my $acc = join('', <HA>);
        close(HA);
        &error(".htaccess was changed after generation. You need to review it
        and delete manually if needed.") 
        unless ($acc =~ /^## HTEDIT.+?## END OF HTEDIT CODE\s*$/s );
        unlink($htaccess) or die("Kan inte ta bort $htaccess: $!");
    }

    if (-f $htpasswd){
        unlink($htpasswd) or die("Kan inte ta bort $htpasswd: $!");
    }

    open(DB, "<$script_dir/htedit.db") or die("Kan inte öppna  htedit.db för läsning: $!");
    my @db = <DB>;
    close(DB);
    open(DB, ">$script_dir/htedit.db") or die("Kan inte öppna htedit.db för läsnin: $!");
    foreach (@db){
        print DB $_ unless ($_ =~ /^\Q$id\E\|/);
    }
    close(DB);

    ##
    print &process_template("del_success.html", {htpasswd => $htpasswd, htaccess => $htaccess });
}

sub get_next_id {
    open(DB, "<$script_dir/htedit.db") or die("Kan inte öppna  htedit.db för läsning. Kolla rättigheterna.");   
    my $next_id = 0;
    while (<DB>){
        my ($id) = split(/\|/);
        $next_id = $id  if ($next_id < $id);
    }
    close(DB);
    return $next_id + 1;
}

sub error {
    print "<br><br><center><b><font color=red size=4>Fel har uppstått:</font></b><br><b>";
    print @_;
    print "</b><br>Var vänlig och gå tillbacka  <a href='javascript: history.back(-1)'>tillbaka</a> och fixa felet.</center>";
    exit;
}

sub check_security {
    my $d = &clean_path(shift);
    return 1 unless (length $html_base_dir); #all allowed
    return 0 if ($d =~ /\.\./); ### avoid any tricks
    return 0 unless ($d =~ /^\Q$html_base_dir\E/i); #d must beg with html_root_dir 
    return 0 if (length($d) < length($html_base_dir)); ## to any case :=)
    return 1;
}

sub check_auth {
    my $l = $q->cookie(-name =>'l_htedit');
    my $p = $q->cookie(-name =>'p_htedit');
    if (($l ne $admin_login) || ($p ne $admin_pass)){ #cookie fail
        my $ll = $q->param(-name=>'l');
        my $pp = $q->param(-name=>'p');
        if (($ll ne $admin_login) || ($pp ne $admin_pass)){ ## get fail
            $action_title = ' ';
            print $q->header;
            $header = &process_template('header.html');
            print &process_template('login_form.html');
            exit;
        } else { ## set right cookie - get ok
            my $cookie1 = $q->cookie(-name=>'l_htedit', -value=>$ll);
            my $cookie2 = $q->cookie(-name=>'p_htedit', -value=>$pp);    
            print $q->header(
                -cookie=>[$cookie1,$cookie2],
                -type  =>  'text/html'
            );
            $headers_printed++;
        }
    } 
    return 1;
}
