<?php defined('BASEPATH') OR exit('No direct script access allowed.');
function number_to_word( $num = '' ){
    $number = $num;
    $decimal = round($number - ($no = floor($number)), 2) * 100;
    $hundred = null;
    $digits_length = strlen($no);
    $i = 0;
    $str = array();
    $words = array(0 => '', 1 => 'One', 2 => 'Two',
        3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',
        7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
        10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
        13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
        16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
        19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
        40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
        70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety');
    $digits = array('', 'Hundred','Thousand','Lakh', 'Crore');
    while( $i < $digits_length ) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += $divider == 10 ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? ' ' : null; //remove s ''
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
        } else $str[] = null;
    }
    $Rupees = implode('', array_reverse($str));
    $paise = ($decimal) ? "." . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
    return ($Rupees ? $Rupees . 'Only ' : '') . $paise;
}
function getHeight($image) {
    if (function_exists('getimagesize') && file_exists($image)) {
        $sizes = @getimagesize($image);
        return isset($sizes[1]) ? $sizes[1] : 0;
    }
    return 0;
}
/* Function to get image width */
function getWidth($image) {
    if (function_exists('getimagesize') && file_exists($image)) {
        $sizes = @getimagesize($image);
        return isset($sizes[0]) ? $sizes[0] : 0;
    }
    return 0;
}
function convert_image_new($convFile){
    if (!extension_loaded('gd') || !function_exists('imagecreatefromstring') || !function_exists('imagecreatetruecolor')) {
        return false;
    }
    if (!file_exists($convFile)) return false;
    $content = @file_get_contents($convFile);
    if ($content === false) return false;
    $input = @imagecreatefromstring($content);
    if (!$input) return false;
    $sizes = @getimagesize($convFile);
    if (!$sizes || !isset($sizes[0]) || !isset($sizes[1])) {
        imagedestroy($input);
        return false;
    }
    $width = $sizes[0];
    $height = $sizes[1];
    $output = imagecreatetruecolor($width, $height);
    $white = imagecolorallocate($output, 255, 255, 255);
    imagefilledrectangle($output, 0, 0, $width, $height, $white);
    imagecopy($output, $input, 0, 0, 0, 0, $width, $height);
    imagedestroy($input);
    return $output; //imagejpeg($output, $output_file);
}
/* Function to resize image */
function resizeImageNew($image,$width,$height,$scale, $ext) {
    if (!extension_loaded('gd') || !function_exists('imagecreatetruecolor') || !file_exists($image)) {
        return $image;
    }
    $newImageWidth = ceil($width * $scale);
    $newImageHeight = ceil($height * $scale);
    if ($newImageWidth <= 0 || $newImageHeight <= 0) return $image;
    $newImage = imagecreatetruecolor($newImageWidth,$newImageHeight);
    $source = false;
    switch (strtolower($ext)) {
        case 'jpg':
        case 'jpeg':
            if (function_exists('imagecreatefromjpeg')) $source = @imagecreatefromjpeg($image);
            break;
        case 'gif':
            if (function_exists('imagecreatefromgif')) $source = @imagecreatefromgif($image);
            break;
        case 'png':
            if (function_exists('imagecreatefrompng')) $source = @imagecreatefrompng($image);
            break;
    }
    if (!$source) {
        imagedestroy($newImage);
        return $image;
    }
    $srcWidth = imagesx($source);
    $srcHeight = imagesy($source);
    imagecopyresampled($newImage,$source,0,0,0,0,$newImageWidth,$newImageHeight,$srcWidth,$srcHeight);
    switch (strtolower($ext)) {
        case 'jpg':
        case 'jpeg':
            if (function_exists('imagejpeg')) @imagejpeg($newImage,$image,90);
            break;
        case 'png':
            if (function_exists('imagepng')) @imagepng($newImage,$image,9);
            break;
        default:
            if (function_exists('imagejpeg')) @imagejpeg($newImage,$image,90);
            break;
    }
    imagedestroy($source);
    imagedestroy($newImage);
    return $image;
}
function compress($source, $destination, $quality)
{
    if (!extension_loaded('gd') || !function_exists('imagecreatefromjpeg')) {
        @copy($source, $destination);
        return $destination;
    }
    $info = @getimagesize($source);
    if (!$info || !isset($info['mime'])) {
        @copy($source, $destination);
        return $destination;
    }
    $image = false;
    if ($info['mime'] == 'image/jpeg' && function_exists('imagecreatefromjpeg'))
        $image = @imagecreatefromjpeg($source);
    elseif ($info['mime'] == 'image/gif' && function_exists('imagecreatefromgif'))
        $image = @imagecreatefromgif($source);
    elseif ($info['mime'] == 'image/png' && function_exists('imagecreatefrompng'))
        $image = @imagecreatefrompng($source);

    if ($image !== false && $image !== null) {
        if (function_exists('imagejpeg')) {
            @imagejpeg($image, $destination, $quality);
        } else {
            @copy($source, $destination);
        }
        imagedestroy($image);
    } else {
        @copy($source, $destination);
    }
    return $destination;
}
function make_thumb($src, $dest, $desired_width) {
    if (!extension_loaded('gd') || !function_exists('imagecreatefromjpeg') || !function_exists('imagecreatetruecolor')) {
        @copy($src, $dest);
        return;
    }
    /* read the source image */
    $info = @getimagesize($src);
    if (!$info) {
        @copy($src, $dest);
        return;
    }
    $mime = isset($info['mime']) ? $info['mime'] : '';
    $source_image = false;
    if ($mime == 'image/jpeg' && function_exists('imagecreatefromjpeg')) {
        $source_image = @imagecreatefromjpeg($src);
    } elseif ($mime == 'image/png' && function_exists('imagecreatefrompng')) {
        $source_image = @imagecreatefrompng($src);
    } elseif ($mime == 'image/gif' && function_exists('imagecreatefromgif')) {
        $source_image = @imagecreatefromgif($src);
    } else {
        if (function_exists('imagecreatefromjpeg')) {
            $source_image = @imagecreatefromjpeg($src);
        }
    }
    if (!$source_image) {
        @copy($src, $dest);
        return;
    }
    $width = imagesx($source_image);
    $height = imagesy($source_image);
    if ($width <= 0) {
        @copy($src, $dest);
        imagedestroy($source_image);
        return;
    }
    /* find the "desired height" of this thumbnail, relative to the desired width  */
    $desired_height = floor($height * ($desired_width / $width));
    if ($desired_height <= 0) $desired_height = 1;
    /* create a new, "virtual" image */
    $virtual_image = imagecreatetruecolor($desired_width, $desired_height);
    /* copy source image at a resized size */
    imagecopyresampled($virtual_image, $source_image, 0, 0, 0, 0, $desired_width, $desired_height, $width, $height);
    /* create the physical thumbnail image to its destination */
    if (function_exists('imagejpeg')) {
        @imagejpeg($virtual_image, $dest);
    } else {
        @copy($src, $dest);
    }
    imagedestroy($source_image);
    imagedestroy($virtual_image);
}
function create_thumbAll($image1_path, $dest, $box=300){
    if (!extension_loaded('gd')) {
        @copy($image1_path, $dest);
        return;
    }
    $info = @getimagesize($image1_path);
    if (!$info) {
        @copy($image1_path, $dest);
        return;
    }
    list($width1, $height1, $image1_type) = $info;
    $image2_path = $dest;
    // make image smaller if doesn't fit to the box 
    if ($width1 > $box || $height1 > $box){
        // set the largest dimension
        $width2 = $height2 = $box;
        // calculate smaller thumb dimension (proportional)
        if ($width1 < $height1) $width2  = round(($box / $height1) * $width1);
        else                    $height2 = round(($box / $width1) * $height1);
        // set image type, blending and set functions for gif, jpeg and png
        $img = '';
        switch($image1_type){
            case IMAGETYPE_PNG:  $img = 'png';  $blending = false; break;
            case IMAGETYPE_GIF:  $img = 'gif';  $blending = true;  break;
            case IMAGETYPE_JPEG: $img = 'jpeg'; break;
        }
        if (!$img) {
            @copy($image1_path, $image2_path);
            return;
        }
        $imagecreate = "imagecreatefrom$img";
        $imagesave   = "image$img";
        if (!function_exists($imagecreate) || !function_exists($imagesave) || !function_exists('imagecreatetruecolor')) {
            @copy($image1_path, $image2_path);
            return;
        }
        // initialize image from the file
        $image1 = @$imagecreate($image1_path);
        if (!$image1) {
            @copy($image1_path, $image2_path);
            return;
        }
        // create a new true color image with dimensions $width2 and $height2
        $image2 = imagecreatetruecolor($width2, $height2);
        // preserve transparency for PNG and GIF images
        if ($img == 'png' || $img == 'gif'){
          // allocate a color for thumbnail
            $background = imagecolorallocate($image2, 0, 0, 0);
            // define a color as transparent 
            imagecolortransparent($image2, $background);
            // set the blending mode for thumbnail
            imagealphablending($image2, $blending);
            // set the flag to save alpha channel  
            imagesavealpha($image2, true); 
        }
        // save thumbnail image to the file
        imagecopyresampled($image2, $image1, 0, 0, 0, 0, $width2, $height2, $width1, $height1);
        @$imagesave($image2, $image2_path);
        imagedestroy($image1);
        imagedestroy($image2);
    }
    // else just copy the image
    else @copy($image1_path, $image2_path);
}
function square_crop($src_image, $dest_image, $thumb_size = 64, $jpg_quality = 90)
{
    if (!extension_loaded('gd') || !function_exists('imagecreatetruecolor')) {
        @copy($src_image, $dest_image);
        return true;
    }
    // Get dimensions of existing image
    $image = @getimagesize($src_image);
    // Check for valid dimensions
    if( !$image || $image[0] <= 0 || $image[1] <= 0 ) {
        @copy($src_image, $dest_image);
        return false;
    }
    // Determine format from MIME-Type
    $image['format'] = strtolower(preg_replace('/^.*?\//', '', $image['mime']));
    $image_data = false;
    // Import image
    switch( $image['format'] ) {
        case 'jpg':
        case 'jpeg':
            if (function_exists('imagecreatefromjpeg')) {
                $image_data = @imagecreatefromjpeg($src_image);
            }
        break;
        case 'png':
            if (function_exists('imagecreatefrompng')) {
                $image_data = @imagecreatefrompng($src_image);
            }
        break;
        case 'gif':
            if (function_exists('imagecreatefromgif')) {
                $image_data = @imagecreatefromgif($src_image);
            }
        break;
        default:
            @copy($src_image, $dest_image);
            return false;
        break;
    }
    // Verify import
    if( $image_data == false ) {
        @copy($src_image, $dest_image);
        return false;
    }
    // Calculate measurements
    if( $image[0] > $image[1] ) {
        // For landscape images
        $x_offset = ($image[0] - $image[1]) / 2;
        $y_offset = 0;
        $square_size = $image[0] - ($x_offset * 2);
    } else {
        // For portrait and square images
        $x_offset = 0;
        $y_offset = ($image[1] - $image[0]) / 2;
        $square_size = $image[1] - ($y_offset * 2);
    }
    // Resize and crop
    $canvas = imagecreatetruecolor($thumb_size, $thumb_size);
    if( imagecopyresampled(
        $canvas,
        $image_data,
        0,
        0,
        $x_offset,
        $y_offset,
        $thumb_size,
        $thumb_size,
        $square_size,
        $square_size
    )) {
        // Create thumbnail
        $result = false;
        $ext = strtolower(preg_replace('/^.*\./', '', $dest_image));
        switch( $ext ) {
            case 'jpg':
            case 'jpeg':
                if (function_exists('imagejpeg')) {
                    $result = @imagejpeg($canvas, $dest_image, $jpg_quality);
                }
            break;
            case 'png':
                if (function_exists('imagepng')) {
                    $result = @imagepng($canvas, $dest_image);
                }
            break;
            case 'gif':
                if (function_exists('imagegif')) {
                    $result = @imagegif($canvas, $dest_image);
                }
            break;
        }
        imagedestroy($canvas);
        imagedestroy($image_data);
        if (!$result) {
            @copy($src_image, $dest_image);
        }
        return $result;
    } else {
        imagedestroy($canvas);
        imagedestroy($image_data);
        @copy($src_image, $dest_image);
        return false;
    }
}
function slugify($text)
{
  // replace non letter or digits by -
  $text = preg_replace('~[^\pL\d]+~u', '-', $text);
  // transliterate
  $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
  // remove unwanted characters
  $text = preg_replace('~[^-\w]+~', '', $text);
  // trim
  $text = trim($text, '-');
  // remove duplicate -
  $text = preg_replace('~-+~', '-', $text);
  // lowercase
  $text = strtolower($text);
  if (empty($text)) {
    return 'n-a';
  }
  return $text;
}
function send_mail($email="inquiry@venusproducts.in",$message="",$subject="",$attachment="")
{
    $ci = &get_instance();
    $ci->load->library('phpmailer_lib');
    $mail = $ci->phpmailer_lib->load();
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'YOURGMAIL@gmail.com';		/////////////
    $mail->Password = 'YOURPASSWORD';   			/////////////            
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;
    $mail->setFrom('inquiry@venusproducts.in', $subject);	/////////////  
    if($attachment !=""){           
        $mail->addAttachment($attachment); 
    }
    $mail->addAddress($email);    
    $mail->Subject = $subject;
    $mail->IsHTML(true);
    $mail->Body = $message; 
    if(!$mail->send())
    {
        echo 'Error';
        echo  'Mailer Error: '. $mail->ErrorInfo; exit;
        return false;
    }
    else
    {                
        return true;
    }  
}
function products_by_category($cid)
{
    $ci = &get_instance();
    $temp = array();
    $prod = $ci->db->select('p.*,s.name as category')->where("p.isdelete",0)->where("p.status",1)->where('p.collectiontype',$cid)->from('product p')->join('category s', 'p.collectiontype = s.id','left')->get()->result_array();
    foreach ($prod as $key => $v)
    {
        $v['images'] = $ci->db->select('*')->where("product_id",$v['id'])->from('product_image')->get()->result_array();
        $v['price_list'] = $ci->db->select('*')->where("product_id",$v['id'])->from('product_price')->get()->result_array();
        $temp[] = $v;
    }
    return  $temp;
}
function get_product_images($pid)
{
	 $ci = &get_instance();
	 $prod_images = array();
	 $prod_images = $ci->db->select('p.image_name')->where("p.product_id",$pid)->from('product_image p')->get()->result_array();    
      return  $prod_images;
}
function common_testimonials()
{
    $ci = &get_instance();
    $ci->db->select('*');
    $ci->db->where("status",1);
    $ci->db->where("homepage",1);
    $res = $ci->db->from('testimonial')->get()->result_array();
    return  $res;
}
function DailyRateChangerDetails()
{
    $ci = &get_instance();
    $ci->db->select('*');
    $ci->db->where("status",1);
    $res = $ci->db->from('dailyratechanger')->get()->row_array();
    return  $res;
}
function WebsiteInformation()
{
    $ci = &get_instance();
    $ci->db->select('*');
    $ci->db->where("status",1);
    $ci->db->where("id",1);
    $res = $ci->db->from('admin')->get()->row_array();
    return  $res;
}
function CollectionDetails()
{
    $ci = &get_instance();
    $ci->db->select('*');
    $ci->db->where("status",1);
    $res = $ci->db->from('category')->get()->result_array();
    return  $res;
}
function CategoryDetails()
{
    $ci = &get_instance();
    $ci->db->select('*');
    $ci->db->where("status",1);
    $res = $ci->db->from('sub_category')->get()->result_array();
    return  $res;
}
function GenderDetails()
{
    $ci = &get_instance();
    $ci->db->select('t.*,s.name as category_name');
    $ci->db->where("t.status",1);
    $ci->db->from('trending t');
    $ci->db->join('category s', 't.category_id = s.id');
    $res = $ci->db->get()->result_array();
    return  $res;
}
function TestimonialDetails()
{
    $ci = &get_instance();
    $ci->db->select('*');
    $ci->db->where("status",1);
    $res = $ci->db->from('testimonial')->get()->result_array();
    return  $res;
}
function PriceRangeDetails()
{
    $ci = &get_instance();
    $ci->db->select('*');
    $ci->db->where("status",1);
    $res = $ci->db->from('product_pricerange')->get()->result_array();
    return  $res;
}
function WelcomeNoteDetails()
{
    $ci = &get_instance();
    $ci->db->select('*');
    $ci->db->where("status",1);
    $ci->db->limit(1);
    $res = $ci->db->from('welcomenote')->get()->row_array();
    return  $res;
}
function FooterGalleryDetails($limit=0)
{
    $ci = &get_instance();
    $ci->db->select('*');
    $ci->db->order_by('rand()');
    if($limit!=0){
        $ci->db->limit($limit);    
    }    
    $res = $ci->db->from('photo_gallery_detail')->get()->result_array();
    return  $res;
}
function CategoryLimitedDetails($limit=0)
{
    $ci = &get_instance();
    $ci->db->select('*');
    $ci->db->order_by('rand()');
    $ci->db->where("status",1);
    if($limit!=0){
        $ci->db->limit($limit);    
    }  
    $res = $ci->db->from('sub_category')->get()->result_array();
    return  $res;
}
function OfferImageSingleDetails()
{
    $ci = &get_instance();
    $ci->db->select('*');
    $ci->db->where("status",1);
    $ci->db->order_by('id','DESC');
    $ci->db->limit(1);
    $res = $ci->db->from('offerzone')->get()->row_array();
    return  $res;
}
function get_admin($uid)
{
    $ci = &get_instance();
    $query = $ci->db->query("SELECT u.* FROM admin u WHERE u.id='".$uid."' ");
    $u = $query->row_array();
    return $u;
}
function create_slug($string){
   $slug=preg_replace('/[^A-Za-z0-9-]+/', '-', strtolower($string));
   return $slug;
}
function isActive_offers()
{
    $ci = &get_instance();
    $query = $ci->db->query("SELECT u.* FROM offer_cover u WHERE u.id = 1");
    $u = $query->row_array();
    return $u;
}
function moneyFormatIndia($amount)
{
    $amount = round($amount,2);
    $amountArray =  explode('.', $amount);
    if(count($amountArray)==1)
    {
        $int = $amountArray[0];
        $des=00;
    }
    else {
        $int = $amountArray[0];
        $des=$amountArray[1];
    }
    if(strlen($des)==1)
    {
        $des=$des."0";
    }
    if($int>=0)
    {
        $int = numFormatIndia( $int );
        $themoney = $int.".".$des;
    }
    else
    {
        $int=abs($int);
        $int = numFormatIndia( $int );
        $themoney= "-".$int.".".$des;
    }   
    return $themoney;
}
function numFormatIndia($num)
{
    $explrestunits = "";
    if(strlen($num)>3)
    {
        $lastthree = substr($num, strlen($num)-3, strlen($num));
        $restunits = substr($num, 0, strlen($num)-3); // extracts the last three digits
        $restunits = (strlen($restunits)%2 == 1)?"0".$restunits:$restunits; // explodes the remaining digits in 2's formats, adds a zero in the beginning to maintain the 2's grouping.
        $expunit = str_split($restunits, 2);
        for($i=0; $i<sizeof($expunit); $i++) {
            // creates each of the 2's group and adds a comma to the end
            if($i==0) {
                $explrestunits .= (int)$expunit[$i].","; // if is first value , convert into integer
            } else {
                $explrestunits .= $expunit[$i].",";
            }
        }
        $thecash = $explrestunits.$lastthree;
    } else {
        $thecash = $num;
    }
    return $thecash; // writes the final format where $currency is the currency symbol.
}

function getCustomerDetails($uid)
{    
      $ci = &get_instance();
      $ci->db->select("u.*,c.name as country_name,s.name as state_name");
      $ci->db->from('users u');
      $ci->db->join('own_countries c', 'u.country = c.id', 'left');
      $ci->db->join('own_states s', 'u.state = s.id', 'left');
      $ci->db->where("u.id",$uid);
      $query = $ci->db->get();
      $res = $query->row_array();
      return  $res;
}

function getCustomerAddress($uid)
{    
      $ci = &get_instance();
      $ci->db->select("d.*,c.name as country_name,s.name as state_name");
      $ci->db->from('billing_address d');
      $ci->db->join('billing_country c', 'd.country = c.id');
      $ci->db->join('billing_state s', 'd.state = s.id');
      $ci->db->where("d.customer_id",$uid);
      $query = $ci->db->get();
      $res = $query->result_array();
      return  $res;
}
function getSeoDetails($page)
{    
    $ci = &get_instance();
    $ci->db->select("*");
    $ci->db->from('seo');
    $ci->db->where("page",$page);
    $ci->db->where("status",1);
    $query = $ci->db->get();
    $res = $query->row_array();
    if(empty($res)) {
        $res = array(
            'seotitle' => '',
            'seodescription' => '',
            'seokeywords' => ''
        );
    }
    return $res;
}
//////
function is_login_user_front()
{
    $ci = &get_instance();
    if ($ci->session->userdata('user_front_session') ) 
    {
        return 1;
    } else {
        return 0;
    }
}
function get_shipping_by_state($state="")
{
    $ci = &get_instance();
    if($state=="")
    {
        $state = $ci->session->userdata('user_front_session')['state'];
    }
    $sc = 0;
    $query = $ci->db->query("SELECT u.shipping_charge FROM own_states u WHERE u.id='".$state."' ");
    $u = $query->row_array();
    $sc = $u['shipping_charge'];
    return $sc;
}
function get_order_series()
{
    $ci = &get_instance();
    $query = $ci->db->query("SELECT series FROM customer_bill WHERE series!=0 order by series  desc limit 1");
    $res = $query->row_array();
    if(!empty($res))
    {
            $new_series = $res['series']  + 1;
            $newpatient_id = $res['series']  + 1;                    
            if($newpatient_id<10)
            {
                 $newpatient_id = "0000".$newpatient_id;
            }
            else if($newpatient_id<100)
            {
                $newpatient_id = "000".$newpatient_id;
            }
            else if($newpatient_id<1000)
            {
                $newpatient_id = "00".$newpatient_id;
            }
            else if($newpatient_id<10000)
            {
                $newpatient_id = "0".$newpatient_id;
            }
            else
            { 
                 $newpatient_id = $res[0]['series'];
            }
            $data['order_no'] = $new_series;
            $data['order_no_disp'] = $newpatient_id;
    }
    else
    {
        $data['order_no'] = 1;
        $data['order_no_disp'] = "00001";
    }
    return $data;
}

function check_in_wishlist($pro_id,$user_id)
{    
    $ci = &get_instance();
    $ci->db->select("id");
    $ci->db->from('customer_favorite_products');
    $ci->db->where("customer_id",$user_id);
    $ci->db->where("products_id",$pro_id);
    $ci->db->where("status",1);
    $query = $ci->db->get();
    $res = $query->row_array();
    if(empty($res))
    {
        return 0;
    }else
    {
        return  1;
    }
}

function get_wishlist()
{
    $ci = &get_instance();
    $tcount = $ci->db->select('*')->from('customer_favorite_products')->where('customer_id',$ci->session->userdata('user_front_session')['id'])->get()->result_array();
    return $tcount;
}

function get_product_rating($pid="")
{
    $tmp['tot_customer'] = 0;
    $tmp['rating'] = 0;
    $ci = &get_instance();
    if($pid=="")
    {
        return $tmp;
    }else{
        $tcount = $ci->db->select('COUNT(id) as tot_cust')->from('product_reviews')->where('status',1)->where('product_id',$pid)->get()->row_array();
        $rev_tot = $ci->db->select('SUM(rating) as tot_rating')->from('product_reviews')->where('status',1)->where('product_id',$pid)->get()->row_array();
        $tot_cust = (!empty($tcount) && isset($tcount['tot_cust'])) ? (int)$tcount['tot_cust'] : 0;
        $tot_rating = (!empty($rev_tot) && isset($rev_tot['tot_rating'])) ? (float)$rev_tot['tot_rating'] : 0;
        $tot_rat = ($tot_cust > 0) ? round($tot_rating / $tot_cust) : 0;
        $tmp['tot_customer'] = $tot_cust;
        $tmp['rating'] = $tot_rat;
        return $tmp;
    }
    
}

function getFirmDetails()
{
	$ci = &get_instance();
    $ci->db->select("name,email,mo_number,firm_name,slogan,address,cemail,contactno,facebook,twitter,instagram,instagram,linkedin,website,youtube,pinterest,");
    $ci->db->from('admin');
    $ci->db->where("id",1);
    $query = $ci->db->get();
    $res = $query->row_array();
	return $res;
}	

function SliderSettings()
{
    $ci = &get_instance();
    if (!$ci->db->table_exists('slider_settings')) {
        $ci->db->query("CREATE TABLE IF NOT EXISTS `slider_settings` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `title_font_family` varchar(100) DEFAULT 'Playfair Display',
          `title_font_size` varchar(50) DEFAULT '44px',
          `subtitle_font_family` varchar(100) DEFAULT 'Inter',
          `subtitle_font_size` varchar(50) DEFAULT '22px',
          `desc_font_size` varchar(50) DEFAULT '15px',
          `updated_at` datetime DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");
        $ci->db->query("INSERT INTO `slider_settings` (`title_font_family`, `title_font_size`, `subtitle_font_family`, `subtitle_font_size`, `desc_font_size`, `updated_at`) VALUES ('Playfair Display', '44px', 'Inter', '22px', '15px', NOW());");
    }

    $res = $ci->db->from('slider_settings')->get()->row_array();
    if (empty($res)) {
        $ci->db->query("INSERT INTO `slider_settings` (`title_font_family`, `title_font_size`, `subtitle_font_family`, `subtitle_font_size`, `desc_font_size`, `updated_at`) VALUES ('Playfair Display', '44px', 'Inter', '22px', '15px', NOW());");
        $res = array(
            'title_font_family' => 'Playfair Display',
            'title_font_size'   => '44px',
            'subtitle_font_family' => 'Inter',
            'subtitle_font_size'   => '22px',
            'desc_font_size'       => '15px'
        );
    }
    return $res;
}

function ManufacturingSectionDetails()
{
    $ci = &get_instance();
    if (!$ci->db->table_exists('manufacturing_section')) {
        $ci->db->query("CREATE TABLE IF NOT EXISTS `manufacturing_section` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `badge_title` varchar(255) DEFAULT '100% Herbal Products & Private Label Manufacturer',
          `main_heading` varchar(255) DEFAULT 'Third Party & Custom Product Manufacturing',
          `sub_heading` varchar(255) DEFAULT 'Trusted Manufacturer of High-Quality Ayurvedic & Herbal Products Across India',
          `content_p1` text,
          `content_p2` text,
          `image` varchar(255) DEFAULT 'third-party.jpg',
          `badge_left_title` varchar(100) DEFAULT 'GMP Certified',
          `badge_left_sub` varchar(100) DEFAULT '100% Quality Assured',
          `badge_right_title` varchar(100) DEFAULT '35+ Years Trust',
          `badge_right_sub` varchar(100) DEFAULT 'Established 1987',
          `stat1_val` varchar(50) DEFAULT '500+',
          `stat1_label` varchar(100) DEFAULT 'Satisfied Clients',
          `stat2_val` varchar(50) DEFAULT '200+',
          `stat2_label` varchar(100) DEFAULT 'Herbal Formulations',
          `stat3_val` varchar(50) DEFAULT '35+',
          `stat3_label` varchar(100) DEFAULT 'Years of Trust',
          `stat4_val` varchar(50) DEFAULT '100%',
          `stat4_label` varchar(100) DEFAULT 'GMP Quality',
          `pillar1_title` varchar(150) DEFAULT 'FDA Approved Formulations',
          `pillar1_desc` varchar(255) DEFAULT 'Complying with strict allopathic protocols, toxicity & stability studies.',
          `pillar2_title` varchar(150) DEFAULT 'Scientific R&D Excellence',
          `pillar2_desc` varchar(255) DEFAULT 'Average 6 to 8 years of research & hospital clinical trials per product.',
          `pillar3_title` varchar(150) DEFAULT 'Swadeshi & Natural Pillars',
          `pillar3_desc` varchar(255) DEFAULT 'Supporting Atmanirbhar Bharat with 100% pure herbal ingredients.',
          `pillar4_title` varchar(150) DEFAULT 'Turnkey Entrepreneurship',
          `pillar4_desc` varchar(255) DEFAULT 'One-stop contract manufacturing partner for new & growing brands.',
          `status` tinyint(1) DEFAULT 1,
          `updated_at` datetime DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

        $ci->db->query("INSERT INTO `manufacturing_section` (`id`, `badge_title`, `main_heading`, `sub_heading`, `content_p1`, `image`, `status`, `updated_at`) VALUES (1, '100% Herbal Products & Private Label Manufacturer', 'Third Party & Custom Product Manufacturing', 'Trusted Manufacturer of High-Quality Ayurvedic & Herbal Products Across India', 'We, Venus Products (Established 1987), are a leading GMP Certified Sole Proprietorship firm instrumental in manufacturing and wholesaling a comprehensive assortment of Herbal Hair Products, Ayurvedic Syrups, Tablets, Churans, and ointments across India and international markets.', 'third-party.jpg', 1, NOW());");
    }

    $res = $ci->db->from('manufacturing_section')->where('id', 1)->get()->row_array();
    if (empty($res)) {
        $ci->db->query("INSERT INTO `manufacturing_section` (`id`, `badge_title`, `main_heading`, `sub_heading`, `content_p1`, `image`, `status`, `updated_at`) VALUES (1, '100% Herbal Products & Private Label Manufacturer', 'Third Party & Custom Product Manufacturing', 'Trusted Manufacturer of High-Quality Ayurvedic & Herbal Products Across India', 'We, Venus Products (Established 1987), are a leading GMP Certified Sole Proprietorship firm instrumental in manufacturing and wholesaling a comprehensive assortment of Herbal Hair Products, Ayurvedic Syrups, Tablets, Churans, and ointments across India and international markets.', 'third-party.jpg', 1, NOW());");
        $res = $ci->db->from('manufacturing_section')->where('id', 1)->get()->row_array();
    }
    return $res;
}

function AboutCompanyDetails()
{
    $ci = &get_instance();
    if (!$ci->db->table_exists('about_company')) {
        $ci->db->query("CREATE TABLE IF NOT EXISTS `about_company` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `hero_badge` varchar(255) DEFAULT 'Authentic Swadeshi Ayurveda Since 1987',
          `hero_title` varchar(255) DEFAULT 'About Venus Products',
          `story_badge` varchar(255) DEFAULT '100% Herbal & Ayurvedic Products',
          `story_heading` varchar(255) DEFAULT 'Venus Products — GMP Certified Wellness Pioneer',
          `story_p1` text DEFAULT NULL,
          `story_p2` text DEFAULT NULL,
          `story_p3` text DEFAULT NULL,
          `story_image` varchar(255) DEFAULT 'third-party.jpg',
          `image_badge_text` varchar(150) DEFAULT 'GMP Certified • Est. 1987',
          `highlight_1` varchar(100) DEFAULT '6–8 Years Clinical R&D',
          `highlight_2` varchar(100) DEFAULT 'FDA Approved Formulations',
          `highlight_3` varchar(100) DEFAULT 'Pan-India & Global Exports',
          `vision_title` varchar(150) DEFAULT 'Our Vision',
          `vision_p1` text DEFAULT NULL,
          `vision_p2` text DEFAULT NULL,
          `mission_title` varchar(150) DEFAULT 'Our Mission',
          `mission_p1` text DEFAULT NULL,
          `mission_pillar_intro` varchar(255) DEFAULT 'With the theme of Atmanirbhar Bharat, we stand firm on two pillars:',
          `mission_pillar_1` varchar(100) DEFAULT 'Swadeshi',
          `mission_pillar_2` varchar(100) DEFAULT '100% Natural',
          `mission_footer` varchar(255) DEFAULT 'Our commitment is to work towards the betterment of Human Life through the goodness of Ayurveda.',
          `updated_at` datetime DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");
    }

    $res = $ci->db->from('about_company')->where('id', 1)->get()->row_array();
    if (empty($res)) {
        $default_data = array(
            'id'                   => 1,
            'hero_badge'           => 'Authentic Swadeshi Ayurveda Since 1987',
            'hero_title'           => 'About Venus Products',
            'story_badge'          => '100% Herbal & Ayurvedic Products',
            'story_heading'        => 'Venus Products — GMP Certified Wellness Pioneer',
            'story_p1'             => 'We, Venus Products, are a Sole Proprietorship Firm established in 1987, instrumental in manufacturing and wholesaling a comprehensive assortment of Herbal Hair Products, Ayurvedic Syrups, Ayurvedic Tablets, Ayurvedic Churans, and ointments across India and international markets.',
            'story_p2'             => 'We have forayed into the Pharmaceutical Industry with a noble vision of serving mankind with highly effective Herbal Ayurvedic Medicines. Our formulations — including Herbal Hair Growth Products, Arthritis Oil & Capsule, Cough Syrup, Urinary Stone Syrup, Liver Tonic, Family Health Tonic, Gastritis Syrup & Capsule, and Piles Capsule — undergo stringent quality testing for effectiveness, purity, and safety.',
            'story_p3'             => 'Our products conform to allopathic protocols of drug development — from toxicity and stability studies to Phase I–IV clinical studies, with an average of 6 to 8 years of research and clinical trials at leading hospitals.',
            'story_image'          => 'third-party.jpg',
            'image_badge_text'     => 'GMP Certified • Est. 1987',
            'highlight_1'          => '6–8 Years Clinical R&D',
            'highlight_2'          => 'FDA Approved Formulations',
            'highlight_3'          => 'Pan-India & Global Exports',
            'vision_title'         => 'Our Vision',
            'vision_p1'            => 'At Venus Products we honor ourselves with our supreme ability to provide quality Ayurvedic products for our customers and clients. We only manufacture Ayurvedic products that are approved by FDA and manufactured under the best techniques.',
            'vision_p2'            => 'With the help of our extremely qualified and skilled R&D team, we offer an exclusive range of effective, affordable, and safest Ayurvedic products — making us one of the top Ayurvedic manufacturers in Gujarat and India.',
            'mission_title'        => 'Our Mission',
            'mission_p1'           => 'Venus Products offers a one-stop solution to all those willing to take a shot at entrepreneurship in healthcare. We firmly believe in creating job opportunities and making authentic Ayurvedic products accessible to as many people as possible.',
            'mission_pillar_intro' => 'With the theme of Atmanirbhar Bharat, we stand firm on two pillars:',
            'mission_pillar_1'     => 'Swadeshi',
            'mission_pillar_2'     => '100% Natural',
            'mission_footer'       => 'Our commitment is to work towards the betterment of Human Life through the goodness of Ayurveda.',
            'updated_at'           => date('Y-m-d H:i:s')
        );
        $ci->db->insert('about_company', $default_data);
        $res = $ci->db->from('about_company')->where('id', 1)->get()->row_array();
    }
    return $res;
}

function EnsureComboOffersTable()
{
    $ci = &get_instance();
    if (!$ci->db->table_exists('combo_offers')) {
        $ci->db->query("CREATE TABLE IF NOT EXISTS `combo_offers` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `title` varchar(255) NOT NULL,
          `subtitle` varchar(255) DEFAULT NULL,
          `product1_id` int(11) NOT NULL,
          `product2_id` int(11) NOT NULL,
          `combo_price` decimal(10,2) NOT NULL DEFAULT 0.00,
          `old_price` decimal(10,2) DEFAULT 0.00,
          `sort_order` int(11) DEFAULT 0,
          `status` tinyint(1) DEFAULT 1,
          `created_at` datetime DEFAULT current_timestamp(),
          `updated_at` datetime DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");
    }
}

function SpecialComboOffers()
{
    $ci = &get_instance();
    EnsureComboOffersTable();

    // 1. Check Admin-managed dynamic combos first
    $admin_combos = $ci->db->from('combo_offers')
                           ->where('status', 1)
                           ->order_by('sort_order', 'ASC')
                           ->order_by('id', 'DESC')
                           ->get()
                           ->result_array();

    $combos = array();
    if (!empty($admin_combos)) {
        foreach ($admin_combos as $ac) {
            $p1 = $ci->db->select('p.*, c.slug as cate_slug')
                         ->from('product p')
                         ->join('category c', 'c.id=p.collectiontype', 'LEFT')
                         ->where('p.id', $ac['product1_id'])
                         ->get()->row_array();
            $p2 = $ci->db->select('p.*, c.slug as cate_slug')
                         ->from('product p')
                         ->join('category c', 'c.id=p.collectiontype', 'LEFT')
                         ->where('p.id', $ac['product2_id'])
                         ->get()->row_array();

            if (empty($p1) || empty($p2)) {
                continue;
            }

            $img1_rec = $ci->Crud_Model->getDatafromtablewhere('product_image', array('product_id' => $p1['id']), 'ASC');
            $img2_rec = $ci->Crud_Model->getDatafromtablewhere('product_image', array('product_id' => $p2['id']), 'ASC');

            $img1 = !empty($img1_rec[0]['image_name']) ? base_url().'uploads/product/thumbnails/'.$img1_rec[0]['image_name'] : base_url().'assest/frontend/images/products/product-image-1-1.jpg';
            $img2 = !empty($img2_rec[0]['image_name']) ? base_url().'uploads/product/thumbnails/'.$img2_rec[0]['image_name'] : base_url().'assest/frontend/images/products/product-image-2-1.jpg';

            $price1_rec = $ci->Crud_Model->getDatafromtablewhere('product_price', array('product_id' => $p1['id']), 'ASC');
            $price2_rec = $ci->Crud_Model->getDatafromtablewhere('product_price', array('product_id' => $p2['id']), 'ASC');

            $p1_price = (!empty($price1_rec[0]['new_price']) && (float)$price1_rec[0]['new_price'] > 0) ? (float)$price1_rec[0]['new_price'] : 200;
            $p2_price = (!empty($price2_rec[0]['new_price']) && (float)$price2_rec[0]['new_price'] > 0) ? (float)$price2_rec[0]['new_price'] : 200;

            $combo_new = (float)$ac['combo_price'];
            $combo_old = (!empty($ac['old_price']) && (float)$ac['old_price'] > $combo_new) ? (float)$ac['old_price'] : round($p1_price + $p2_price);
            if ($combo_old <= $combo_new) {
                $combo_old = round($combo_new * 1.25);
            }
            $save = max(0, $combo_old - $combo_new);

            $sub = !empty($ac['subtitle']) ? trim($ac['subtitle']) : (trim($p1['name']) . ' + ' . trim($p2['name']));

            $combos[] = array(
                'id'           => $ac['id'],
                'title'        => $ac['title'],
                'subtitle'     => $sub,
                'price'        => $combo_new,
                'old_price'    => $combo_old,
                'save_amount'  => $save,
                'img1'         => $img1,
                'img2'         => $img2,
                'prod1_url'    => base_url().'product/'.$p1['cate_slug'].'/'.$p1['slug'],
                'prod2_url'    => base_url().'product/'.$p2['cate_slug'].'/'.$p2['slug'],
                'is_admin'     => true
            );
        }
        if (!empty($combos)) {
            return $combos;
        }
    }

    // 2. Fallback: auto-pair active products if no admin combos are configured
    $all_products = $ci->db->select('p.*, c.slug as cate_slug')
                           ->from('product p')
                           ->join('category c', 'c.id=p.collectiontype', 'LEFT')
                           ->where('p.isdelete', '0')
                           ->where('p.status', '1')
                           ->limit(6)
                           ->get()
                           ->result_array();

    $combos = array();
    if (!empty($all_products) && count($all_products) >= 2) {
        $combo_names = array(
            'KesaCare & Vitality Combo',
            'Digestive Health Pack',
            'Family Wellness Pack',
            'Herbal Beauty & Health Duo'
        );

        for ($i = 0; $i < count($all_products); $i += 2) {
            if (isset($all_products[$i+1])) {
                $p1 = $all_products[$i];
                $p2 = $all_products[$i+1];

                $img1_rec = $ci->Crud_Model->getDatafromtablewhere('product_image', array('product_id' => $p1['id']), 'ASC');
                $img2_rec = $ci->Crud_Model->getDatafromtablewhere('product_image', array('product_id' => $p2['id']), 'ASC');
                
                $img1 = !empty($img1_rec[0]['image_name']) ? base_url().'uploads/product/thumbnails/'.$img1_rec[0]['image_name'] : base_url().'assest/frontend/images/products/product-image-1-1.jpg';
                $img2 = !empty($img2_rec[0]['image_name']) ? base_url().'uploads/product/thumbnails/'.$img2_rec[0]['image_name'] : base_url().'assest/frontend/images/products/product-image-2-1.jpg';

                $price1_rec = $ci->Crud_Model->getDatafromtablewhere('product_price', array('product_id' => $p1['id']), 'ASC');
                $price2_rec = $ci->Crud_Model->getDatafromtablewhere('product_price', array('product_id' => $p2['id']), 'ASC');

                $price1 = (!empty($price1_rec[0]['new_price']) && (float)$price1_rec[0]['new_price'] > 0) ? (float)$price1_rec[0]['new_price'] : 200;
                $price2 = (!empty($price2_rec[0]['new_price']) && (float)$price2_rec[0]['new_price'] > 0) ? (float)$price2_rec[0]['new_price'] : 200;

                $raw_old1 = (!empty($price1_rec[0]['old_price'])) ? (float)$price1_rec[0]['old_price'] : 0;
                $raw_old2 = (!empty($price2_rec[0]['old_price'])) ? (float)$price2_rec[0]['old_price'] : 0;

                $old1 = ($raw_old1 > $price1) ? $raw_old1 : round($price1 * 1.25);
                $old2 = ($raw_old2 > $price2) ? $raw_old2 : round($price2 * 1.25);

                $combo_new = round(($price1 + $price2) * 0.85); // 15% Special Combo Discount
                $combo_old = round($old1 + $old2);
                if ($combo_old <= $combo_new) {
                    $combo_old = round($combo_new * 1.25);
                }
                $save = $combo_old - $combo_new;

                $c_name_idx = count($combos);
                $custom_name = isset($combo_names[$c_name_idx]) ? $combo_names[$c_name_idx] : (trim($p1['name']) . ' & ' . trim($p2['name']) . ' Combo');

                $combos[] = array(
                    'id' => $p1['id'],
                    'title' => $custom_name,
                    'subtitle' => trim($p1['name']) . ' + ' . trim($p2['name']),
                    'price' => $combo_new,
                    'old_price' => $combo_old,
                    'save_amount' => $save,
                    'img1' => $img1,
                    'img2' => $img2,
                    'prod1_url' => base_url().'product/'.$p1['cate_slug'].'/'.$p1['slug'],
                    'prod2_url' => base_url().'product/'.$p2['cate_slug'].'/'.$p2['slug']
                );
            }
        }
    }

    if (empty($combos)) {
        // Fallback default combo cards matching reference screenshot
        $combos = array(
            array(
                'id' => 1,
                'title' => 'KesaCare Hair Care Combo',
                'subtitle' => 'Kesavin Hair Oil + Fenil Herbal Shampoo',
                'price' => 399,
                'old_price' => 480,
                'save_amount' => 81,
                'img1' => base_url().'assest/frontend/images/products/product-image-1-1.jpg',
                'img2' => base_url().'assest/frontend/images/products/product-image-2-1.jpg',
                'prod1_url' => base_url().'our-products',
                'prod2_url' => base_url().'our-products'
            ),
            array(
                'id' => 2,
                'title' => 'Digestive Care Wellness Pack',
                'subtitle' => 'Pruthvi Churna + Venuliv Syrup',
                'price' => 360,
                'old_price' => 440,
                'save_amount' => 80,
                'img1' => base_url().'assest/frontend/images/products/product-image-3-1.jpg',
                'img2' => base_url().'assest/frontend/images/products/product-image-4-1.jpg',
                'prod1_url' => base_url().'our-products',
                'prod2_url' => base_url().'our-products'
            ),
            array(
                'id' => 3,
                'title' => 'Family Wellness Essential Combo',
                'subtitle' => 'Venutone Syrup + Venugesic Gel',
                'price' => 350,
                'old_price' => 430,
                'save_amount' => 80,
                'img1' => base_url().'assest/frontend/images/products/product-image-5-1.jpg',
                'img2' => base_url().'assest/frontend/images/products/product-image-6-1.jpg',
                'prod1_url' => base_url().'our-products',
                'prod2_url' => base_url().'our-products'
            )
        );
    }
    return $combos;
}

?>