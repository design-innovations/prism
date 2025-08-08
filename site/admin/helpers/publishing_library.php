<?php

include_once('BetterDOMDocument.php');

class publishing_XML {

	private $dom = null;
	private static $instance = null;

	private function __construct($xml_file) {
		$xmlfile_temp = fopen( $xml_file, 'r');
		$xmlfile_temp_text = fread($xmlfile_temp, filesize( $xml_file ));
		fclose($xmlfile_temp);

		$this->dom = new BetterDOMDocument($xmlfile_temp_text);
	}

	public static function getInstance($xml_file = '')
	{
		// Singleton
		if (!isset(self::$instance)) {
			self::$instance = new static($xml_file);
		}
		return self::$instance;
	}

	public function open_xml( $xml_file ) {
		$xmlfile_temp = fopen( $xml_file, 'r');
		$xmlfile_temp_text = fread($xmlfile_temp, filesize( $xml_file ));
		fclose($xmlfile_temp);
	}

	public function createAcronym($string, $onlyCapitals = false) {
		$output = null;
		$token  = strtok($string, ' ');
		while ($token !== false) {
			$character = mb_substr($token, 0, 1);
			if ($onlyCapitals and mb_strtoupper($character) !== $character) {
				$token = strtok(' ');
				continue;
			}
			$output .= $character;
			$token = strtok(' ');
		}
		return $output;
	}

	 /**
     * Format State
     *
     * Note: Does not format addresses, only states. $input should be as exact as possible, problems
     * will probably arise in long strings, example 'I live in Kentukcy' will produce Indiana.
     *
     * @example echo myClass::format_state( 'Florida', 'abbr'); // FL
     * @example echo myClass::format_state( 'we\'re from georgia' ) // Georgia
     *
     * @param  string $input  Input to be formatted
     * @param  string $format Accepts 'abbr' to output abbreviated state, default full state name.
     * @return string          Formatted state on success,
     */
    static function format_state( $input, $format = '' ) {
        if( ! $input || empty( $input ) )
            return;

        $states = array (
            'AL' => 'Alabama',
            'AK' => 'Alaska',
            'AZ' => 'Arizona',
            'AR' => 'Arkansas',
            'CA' => 'California',
            'CO' => 'Colorado',
            'CT' => 'Connecticut',
            'DE' => 'Delaware',
            'DC' => 'Washington DC',
            'FL' => 'Florida',
            'GA' => 'Georgia',
            'HI' => 'Hawaii',
            'ID' => 'Idaho',
            'IL' => 'Illinois',
            'IN' => 'Indiana',
            'IA' => 'Iowa',
            'KS' => 'Kansas',
            'KY' => 'Kentucky',
            'LA' => 'Louisiana',
            'ME' => 'Maine',
            'MD' => 'Maryland',
            'MA' => 'Massachusetts',
            'MI' => 'Michigan',
            'MN' => 'Minnesota',
            'MS' => 'Mississippi',
            'MO' => 'Missouri',
            'MT' => 'Montana',
            'NE' => 'Nebraska',
            'NV' => 'Nevada',
            'NH' => 'New Hampshire',
            'NJ' => 'New Jersey',
            'NM' => 'New Mexico',
            'NY' => 'New York',
            'NC' => 'North Carolina',
            'ND' => 'North Dakota',
            'OH' => 'Ohio',
            'OK' => 'Oklahoma',
            'OR' => 'Oregon',
            'PA' => 'Pennsylvania',
            'PR' => 'Puerto Rico',
            'RI' => 'Rhode Island',
            'SC' => 'South Carolina',
            'SD' => 'South Dakota',
            'TN' => 'Tennessee',
            'TX' => 'Texas',
            'UT' => 'Utah',
            'VT' => 'Vermont',
            'VI' => 'Virgin Islands',
            'VA' => 'Virginia',
            'WA' => 'Washington',
            'WV' => 'West Virginia',
            'WI' => 'Wisconsin',
            'WY' => 'Wyoming',
        );

        foreach( $states as $abbr => $name ) {
            if ( preg_match( "/\b($name)\b/", ucwords( strtolower( $input ) ), $match ) )  {
                if( 'abbr' == $format ){
                    return $abbr;
                }
                else return $name;
            }
            elseif( preg_match("/\b($abbr)\b/", strtoupper( $input ), $match) ) {
                if( 'abbr' == $format ){
                    return $abbr;
                }
                else return $name;
            }
        }
        return;
    }

	public function my_ucwords($str, $is_name=false) {
		// exceptions to standard case conversion
		if ($is_name) {
			$all_uppercase = '';
			$all_lowercase = 'De La|De Las|Der|Van De|Van Der|Vit De|Von|Or|And';
		} else {
			// addresses, essay titles ... and anything else
			$all_uppercase = 'Po|Rr|Se|Sw|Ne|Nw';
			$all_lowercase = 'A|And|As|By|In|Of|Or|To';
		}
		$prefixes = 'Mc';
		$suffixes = "'S";

		// captialize all first letters
		//$str = preg_replace('/\\b(\\w)/e', 'strtoupper("$1")', strtolower(trim($str)));

		if ($all_uppercase) {
			// capitalize acronymns and initialisms e.g. PHP
			$str = preg_replace("/\\b($all_uppercase)\\b/e", 'strtoupper("$1")', $str);
		}

		if ($all_lowercase) {
			// decapitalize short words e.g. and
			if ($is_name) {
				// all occurences will be changed to lowercase
				$str = preg_replace("/\\b($all_lowercase)\\b/e", 'strtolower("$1")', $str);
			} else {
				// first and last word will not be changed to lower case (i.e. titles)
				$str = preg_replace("/(?<=\\W)($all_lowercase)(?=\\W)/e", 'strtolower("$1")', $str);
			}
		}
		if ($prefixes) {
			// capitalize letter after certain name prefixes e.g 'Mc'
			$str = preg_replace("/\\b($prefixes)(\\w)/e", '"$1".strtoupper("$2")', $str);
		}
		if ($suffixes) {
			// decapitalize certain word suffixes e.g. 's
			$str = preg_replace("/(\\w)($suffixes)\\b/e", '"$1".strtolower("$2")', $str);
		}

		return $str;
	}

	public function jats_xml() {
		$jats_xml = '';
		if ( !isset( $this->dom->xpathSingle('//metadata')->nodeValue ) ) {
			$jats_xml = '1';
		}
		return $jats_xml;
	}

	public function volume( $value = '' ) {
		$volume = $this->dom->xpathSingle('//article/front/article-meta/volume')->nodeValue;
		$volume_leading = sprintf( '%02d', $volume );

		if ( $value == 'leading_zero') {
			return $volume_leading;
		} else {
			return $volume;
		}
	}

	public function issue() {
		$issue = $this->dom->xpathSingle('//article/front/article-meta/issue')->nodeValue;
		$issue_leading = sprintf( '%02d', $issue );

		if ( $value == 'leading_zero') {
			return $issue_leading;
		} else {
			return $issue;
		}
	}

	public function fpage() {
		return $this->dom->xpathSingle('//article/front/article-meta/fpage')->nodeValue;
	}

	public function lpage() {
		return $this->dom->xpathSingle('//article/front/article-meta/lpage')->nodeValue;
	}

	public function pages( $type = '' ) {
		$fpage = $lpage = '';
		if ( '' !== self::fpage() ) {
			$range = self::fpage();
		}
		if ( '' !== self::lpage() ) {
			$range .= "-" . self::lpage();
		}

		if ( $type == 'fpage') {
			return self::fpage();
		}
		if ( $type == 'lpage') {
			return self::lpage();
		}
		if ( $type == 'leading_zero_fpage') {
			return sprintf( '%03d', self::fpage() );
		}
		if ( $type == 'leading_zero_lpage') {
			return sprintf( '%03d', self::lpage() );
		}
		if ( $type == 'range') {
			return $range;
		}
	}

	public function keywords() {
		$keywords = $separator = '';

		if ( self::jats_xml() ) {
			$path = $this->dom->xpath('//article/front/article-meta/kwd-group/kwd');
		} else {
			$path = $this->dom->xpath('//metadata/classinfo/keyword');
		}
		foreach ( $path as $key => $keyword ) {
			if ( $key > 0 ) {
				$keywords .= ' • ';
			}
			$keywords .= ucfirst( $keyword->nodeValue );
		}
		return $keywords;
	}

	public function custom_meta() {
		$meta = '';
		if ( self::jats_xml() ) {
			foreach ( $this->dom->xpath('//article/front/article-meta/custom-meta-group/custom-meta') as $key => $meta_info ) {
				$meta_name = $meta_info->getElementsByTagName( "meta-name" )->item(0)->nodeValue;
				$meta_value = $meta_info->getElementsByTagName( "meta-value" )->item(0)->nodeValue;
				$meta .= "<strong>" .$meta_name . ":</strong> " . $meta_value . "\r\n";
			}
		}
		return $meta;
	}

	public function article_title() {
		if ( self::jats_xml() ) {
			$title = $this->dom->xpathSingle('//article/front/article-meta/title-group/article-title')->nodeValue;
		} else {
			$title = $this->dom->xpathSingle('//metadata/articleinfo/article-title')->nodeValue;
		}
		//$title = self::my_ucwords( $title );

		return $title;
	}

	public function article_type() {
		if ( self::jats_xml() ) {
			$journal = self::journal_title();
			if ( $journal == 'Tomography') {
				$type = trim( $this->dom->xpathSingle('//article/front/article-meta/article-categories/subj-group[@subj-group-type="heading"]')->nodeValue );
			} else {
				$type = trim( $this->dom->xpathSingle('//article/front/article-meta/article-categories/subj-group[@subj-group-type="Article Type"]')->nodeValue );
			}
		} else {
			$type = $this->dom->xpathSingle('//metadata/classinfo/manuscript-type')->nodeValue;
		}
		if ( $type == 'Original Article') {
			$type = 'Original Research Article';
		}
		if ( $type == 'Review Article') {
			$type = 'State-of-the-Art Review';
		}
		return $type;
	}

	public function short_title() {
		if ( self::jats_xml() ) {
			return $this->dom->xpathSingle('//article/front/article-meta/title-group/alt-title[@alt-title-type="running-head"]')->nodeValue;
		} else {
			return $this->dom->xpathSingle('//metadata/articleinfo/short-title')->nodeValue;
		}
	}

	public function article_id() {
		if ( self::jats_xml() ) {
			return $this->dom->xpathSingle('//article/front/article-meta/article-id[@pub-id-type="publisher-id"]')->nodeValue;
		} else {
			return $this->dom->xpathSingle('//metadata/articleinfo/manuscript-number')->nodeValue;
		}
	}

	public function identity( $type = '' ) {
		$email = $journal = $url = $si_email = $si_email_full = '';

		$journal 		= self::journal_title('title');
		$si_email 		= 'postmaster@scienceinternational.org';
		$si_email_full 	= '<postmaster@scienceinternational.org>';

		if ( $journal == 'AORTA Journal') {
			$email 			= 'aorta@scienceinternational.org';
			$journal 		= 'AORTA Journal';
			$url 			= 'http://aorta.scienceinternational.org/';
		}
		if ( $journal == 'Arrhythmia Grand Rounds') {
			$email 			= 'agr@scienceinternational.org';
			$journal 		= 'Arrhythmia Grand Rounds';
			$url 			= 'http://www.arrhythmiagr.com/';
		}
		if ( $journal == 'Journal of Structural Heart Disease') {
			$email 			= 'jshd@scienceinternational.org';
			$journal 		= 'Journal of Structural Heart Disease';
			$url 			= 'http://www.structuralheartdisease.org/';
		}
		if ( $journal == 'Journal of Clinically Innovative Cardiology') {
			$email 			= 'jcic@scienceinternational.org';
			$journal 		= 'Journal of Clinically Innovative Cardiology';
			$url 			= 'http://www.jcicardiology.org/';
		}

		if ( $type == 'si_email' ) {
			return $si_email;
		}
		if ( $type == 'si_email_full' ) {
			return $si_email_full;
		}
		if ( $type == 'email' ) {
			return $email;
		}
		if ( $type == 'url' ) {
			return $url;
		}
		if ( $type == 'journal' ) {
			return $journal;
		}
	}

	public function doi( $value = '' ) {
		$doi_prefix = $strip_id = $doi_alias_prefix = '';
		$journal = self::journal_title();
		$id = self::article_id();
		if ( ( $journal == 'AORTA') || ( $journal == 'Aorta' ) ) {
			$doi_base_prefix = '10.12945/j.aorta';
			$doi_prefix = 'https://doi.org/10.12945/j.aorta.' . date("Y") . '.';
			if ( self::jats_xml() ) {
				$strip_id = str_replace( 'A.', '', str_replace ( '-', '.', substr_replace( $id, "", 5, -3 ) ) );
			} else {
				$strip_id = str_replace("AORTA-00", "", self::article_id());
			}
		}
		if ( $journal == 'Arrhythmia Grand Rounds') {
			$doi_base_prefix = '10.12945/j.agr';
			$doi_prefix = 'https://doi.org/10.12945/j.agr.' . date("Y") . '.';
			$strip_id = str_replace("AGR-00", "", self::article_id());
		}
		if ( $journal == 'Journal of Structural Heart Disease') {
			$doi_base_prefix = '10.12945/j.jshd.' . date('Y') . '.';
			$doi_alias_prefix = 'j.jshd.' . date('Y') . '.';
			if ( self::jats_xml() ) {
				$doi_prefix = 'https://doi.org/10.12945/j.jshd.' . date("Y") . '.';
				$id_year = substr( $id, 7, 2 );
				$id_article_number = substr( $id, -3, 3 );
				$strip_id = $id_article_number . '.' . $id_year;
			} else {
				$doi_prefix = 'https://doi.org/10.12945/j.jshd.' . date("Y");
				$strip_id = '.' . str_replace( '-', '.', str_replace("JSHD-00", "", self::article_id()) );
			}
		}
		if ( $journal == 'Tomography') {
			$doi_base_prefix = '10.18383/j.tom.' . date('Y') . '.';
			$doi_alias_prefix = 'j.tom.' . date('Y') . '.';
			if ( self::jats_xml() ) {
				$doi_prefix = 'https://doi.org/10.18383/j.tom.' . date("Y") . '.';
				$id_year = substr( $id, 7, 2 );
				$id_article_number = '00' . substr( $id, -3, 3 );
				$strip_id = $id_article_number;
			} else {
				$doi_prefix = 'https://doi.org/10.18383/j.tom.' . date("Y");
				$strip_id = '.' . str_replace( '-', '.', str_replace("TOM-00", "", self::article_id()) );
			}
		}
		if ( $journal == 'Interventional Cardiology Grand Rounds') {
			$doi_base_prefix = '10.12945/j.icgr';
			$doi_prefix = 'https://doi.org/10.12945/j.icgr.' . date("Y") . '.';
			$strip_id = str_replace("ICGR-00", "", self::article_id());
		}

		$doi = $doi_prefix . $strip_id;
		$alias_doi = $doi_alias_prefix . $strip_id;
		$short_doi = $doi_base_prefix . $strip_id;

		if ( $value == 'doi_base') {
			return $doi_base_prefix;
		} elseif ( $value == 'short') {
			return $short_doi;
		} elseif ( $value == 'alias') {
			return $alias_doi;
		} else {
			return $doi;
		}
	}

	public function received_date( $value = '' ) {
		if ( self::jats_xml() ) {
			$day = $this->dom->xpathSingle('//article/front/article-meta/history/date[@date-type="received"]/day')->nodeValue;
			$month = $this->dom->xpathSingle('//article/front/article-meta/history/date[@date-type="received"]/month')->nodeValue;
			$year = $this->dom->xpathSingle('//article/front/article-meta/history/date[@date-type="received"]/year')->nodeValue;
			$month_name = date('F', strtotime("2000-$month-01"));
			$date = $month_name . " " . $day . ", " . $year;
			if ( $value == 'day') {
				return $day;
			} elseif ( $value == 'month') {
				return $month;
			} elseif ( $value == 'month_name') {
				return $month_name;
			} elseif ( $value == 'year') {
				return $year;
			} else {
				return $date;
			}
		} else {
			$date = $this->dom->xpathSingle('//metadata/history/received-date')->nodeValue;
			$date_parts = explode("/", $date);
			$jd_day = cal_to_jd(CAL_GREGORIAN,$date_parts[0], $date_parts[1], $date_parts[2]);
			if ( $value == 'day') {
				return $date_parts[1];
			} elseif ( $value == 'month') {
				return $date_parts[0];
			} elseif ( $value == 'month_name') {
				return jdmonthname($jd_day, 1);
			} elseif ( $value == 'year') {
				return $date_parts[2];
			} else {
				return $date;
			}
		}
	}

	public function accepted_date($value = '') {
		if ( self::jats_xml() ) {
			$day = $this->dom->xpathSingle('//article/front/article-meta/history/date[@date-type="accepted"]/day')->nodeValue;
			$month = $this->dom->xpathSingle('//article/front/article-meta/history/date[@date-type="accepted"]/month')->nodeValue;
			$year = $this->dom->xpathSingle('//article/front/article-meta/history/date[@date-type="accepted"]/year')->nodeValue;
			$month_name = date('F', strtotime("2000-$month-01"));
			$date = $month_name . " " . $day . ", " . $year;
			if ( $value == 'day') {
				return $day;
			} elseif ( $value == 'month') {
				return $month;
			} elseif ( $value == 'month_name') {
				return $month_name;
			} elseif ( $value == 'year') {
				return $year;
			} else {
				return $date;
			}
		} else {
			$date = $this->dom->xpathSingle('//metadata/history/accepted-date')->nodeValue;
			$date_parts = explode("/", $date);
			$jd_day = cal_to_jd(CAL_GREGORIAN,$date_parts[0], $date_parts[1], $date_parts[2]);
			if ( $value == 'day') {
				return $date_parts[1];
			} elseif ( $value == 'month') {
				return $date_parts[0];
			} elseif ( $value == 'month_name') {
				return jdmonthname($jd_day, 1);
			} elseif ( $value == 'year') {
				return $date_parts[2];
			} else {
				return $date;
			}
		}
	}
	public function publish_date($value = '') {
		if ( self::jats_xml() ) {
			$day = $this->dom->xpathSingle('//article/front/article-meta/pub-date[@pub-type="epub"]/day')->nodeValue;
			$month = $this->dom->xpathSingle('//article/front/article-meta/pub-date[@pub-type="epub"]/month')->nodeValue;
			$month_name = date('F', strtotime("2000-$month-01"));
			$year = $this->dom->xpathSingle('//article/front/article-meta/pub-date[@pub-type="epub"]/year')->nodeValue;
			if ( isset( $this->dom->xpathSingle('//article/front/article-meta/pub-date[@pub-type="ppub"]/month')->nodeValue ) ) {
				$day = '';
				$month = $this->dom->xpathSingle('//article/front/article-meta/pub-date[@pub-type="ppub"]/month')->nodeValue;
				$month_name = date('F', strtotime("2000-$month-01"));
				$year = $this->dom->xpathSingle('//article/front/article-meta/pub-date[@pub-type="ppub"]/year')->nodeValue;
			}
			$date = $month . " " . $day . ", " . $year;
			if ( $value == 'day') {
				return $day;
			} elseif ( $value == 'month') {
				return $month;
			} elseif ( $value == 'month_name') {
				return $month_name;
			} elseif ( $value == 'year') {
				return $year;
			} elseif ( $value == 'month_year') {
				return $month_name . " " . $year;
			} else {
				return $date;
			}
		}
	}

	public function conflict_of_interest() {
		if ( self::jats_xml() ) {
			$cof = 'Conflict of interest unknown.';
		} else {
			$cof = $this->dom->xpathSingle('//metadata/authorgrp/first-author/conflict-of-interest')->nodeValue;
		}
		if ( $cof == '' ) {
			$cof = "The authors have no conflict of interest relevant to this publication.";
		}
		return $cof;
	}

	public function abstract_text() {
		if ( self::jats_xml() ) {
			return $this->dom->xpathSingle('//article/front/article-meta/abstract')->nodeValue;
		} else {
			return $this->dom->xpathSingle('//metadata/abstract')->nodeValue;
		}
	}

	/* Journal variables */

	public function journal_title( $type = '' ) {
		$journal_title = '';

		if ( self::jats_xml() ) {
			$journal_title = $this->dom->xpathSingle('//article/front/journal-meta/journal-title-group/journal-title')->nodeValue;
		} else {
			$journal_title = $this->dom->xpathSingle('//metadata/articleinfo/journal-title')->nodeValue;
		}

		if ( $journal_title == 'AORTA') {
			if ( $type == 'hwp') {
				$journal_title = 'aorta';
			} elseif ( $type == 'publisher-id') {
				$journal_title = 'AORTA';
			} elseif ( $type == 'abbrev') {
				$journal_title = 'Aorta';
			} elseif ( $type == 'cite') {
				$journal_title = 'AORTA(Stamford)';
			} else {
				$journal_title = 'Aorta';
			}
		}
		if ( $journal_title == 'Journal of Structural Heart Disease') {
			if ( $type == 'hwp') {
				$journal_title = 'jshd';
			} elseif ( $type == 'publisher-id') {
				$journal_title = 'JSHD';
			} elseif ( $type == 'abbrev') {
				$journal_title = 'JSHD';
			} elseif ( $type == 'cite') {
				$journal_title = 'Structural Heart Disease';
			} else {
				$journal_title = 'Journal of Structural Heart Disease';
			}
		}
		if ( $journal_title == 'Tomography') {
			if ( $type == 'hwp') {
				$journal_title = 'tom';
			} elseif ( $type == 'publisher-id') {
				$journal_title = 'TOMOG';
			} elseif ( $type == 'abbrev') {
				$journal_title = 'Tomography';
			} elseif ( $type == 'cite') {
				$journal_title = 'Tomography';
			} else {
				$journal_title = 'Tomography';
			}
		}
		return $journal_title;
	}

	/* Publisher variables */

	public function publisher_info( $type = '' ) {
		if ( self::jats_xml() ) {
			$journal = self::journal_title();
		} else {
			$journal = $this->dom->xpathSingle('//metadata/articleinfo/journal-title')->nodeValue;
		}
		$publisher_info = '';
		if ( $journal == 'AORTA') {
			if ( $type == 'issn') {
				$publisher_info = '2325-4637';
			}
		}
		if ( $journal == 'Arrhythmia Grand Rounds') {
			if ( $type == 'issn') {
				$publisher_info = '2326-4012';
			}
		}
		if ( $journal == 'Journal of Structural Heart Disease') {
			if ( $type == 'issn') {
				$publisher_info = '2326-4004';
			}
		}
		if ( $journal == 'Interventional Cardiology Grand Rounds') {
			if ( $type == 'issn') {
				$publisher_info = '2381-2389';
			}
		}

		if ( $type == 'name') {
			$publisher_info = 'Science International Corporation';
		}
		if ( $type == 'location') {
			$publisher_info = 'Stamford, Connecticut';
		}
		if ( $type == 'copyright-holder') {
			$publisher_info = 'Science International Corp.';
		}
		if ( $type == 'copyright-year') {
			$publisher_info = date("Y");
		}
		return $publisher_info;
	}

	public function url() {
		$journal = self::journal_title();
		$url = '';
		if ( $journal == 'AORTA') {
			$url = 'http://aorta.scienceinternational.org/';
		}
		if ( $journal == 'Arrhythmia Grand Rounds') {
			$url = 'http://arrhythmiagr.com/';
		}
		if ( $journal == 'Journal of Structural Heart Disease') {
			$url = 'http://structuralheartdisease.org/';
		}
		if ( $journal == 'Tomography') {
			$url = 'http://tomography.org/';
		}
		return $url;
	}

	public function filename() {
		$journal = self::journal_title();
		$url = '';
		if ( $journal == 'AORTA') {
			$strip_id = str_replace("A-", "", self::article_id());
			$url = 'aorta-v#-i#-fpage-' . $strip_id;
		}
		if ( $journal == 'Arrhythmia Grand Rounds') {
			$strip_id = str_replace("AGR-0", "", self::article_id());
			$url = 'agr-v#-i#-fpage-' . $strip_id;
		}
		if ( $journal == 'Journal of Structural Heart Disease') {
			$strip_id = str_replace("JSHD-0", "", self::article_id());
			$url = 'jshd-v#-i#-fpage-' . $strip_id;
		}
		return $url;
	}

	/* Author variables */

	public function corresponding_author( $type = '' ) {
		$corresp_full_name = '';
		if ( self::jats_xml() ) {
			$corresp_firstname = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/contrib[@corresp="yes"]/name/given-names')->nodeValue;
			$corresp_middlename = '';
			$corresp_lastname = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/contrib[@corresp="yes"]/name/surname')->nodeValue;
			$corresp_suffix = '';
			$corresp_title = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/contrib[@corresp="yes"]/degrees')->nodeValue;
			$corresp_institution = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[1][@id = "aff1"]/institution')->nodeValue;
			$corresp_dept = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[1][@id = "aff1"]/institution[@content-type="dept"]')->nodeValue;
			$corresp_email = $this->dom->xpathSingle('///article/front/article-meta/contrib-group/contrib[@corresp="yes"]/email')->nodeValue;
			$corresp_address1 = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[1][@id = "aff1"]/addr-line[@content-type="addrline1"]')->nodeValue;
			$corresp_address2 = '';
			$corresp_address3 = '';
			$corresp_city = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[1][@id = "aff1"]/addr-line[@content-type="city"]')->nodeValue;
			$corresp_state = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[1][@id = "aff1"]/addr-line[@content-type="state"]')->nodeValue;
			if ( strlen( $corresp_state) == 2 ) {
				$corresp_state = self::format_state( $corresp_state );
			}
			$corresp_country = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[1][@id = "aff1"]/country')->nodeValue;
			if ( $corresp_country == 'UNITED STATES' ) {
				$corresp_country = "USA";
			}
			$corresp_zipcode = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[1][@id = "aff1"]/addr-line[@content-type="zipcode"]')->nodeValue;
			$corresp_phone = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[1][@id = "aff1"]/phone[@content-type="primary"]')->nodeValue;
			$corresp_fax = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[1][@id = "aff1"]/fax')->nodeValue;
		} else {
			$corresp_firstname = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-firstname')->nodeValue;
			$corresp_middlename = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-middlename')->nodeValue;
			if ( !strpos( $corresp_middlename, '.' ) && ( $corresp_middlename !== '' ) ) {
				if ( count( $corresp_middlename ) <= 1 ) {
					$corresp_middlename = $corresp_middlename . '.';
				}
			}
			$corresp_lastname = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-lastname')->nodeValue;
			$corresp_suffix = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-suffix')->nodeValue;
			$corresp_title = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-title')->nodeValue;
			$corresp_institution = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-institution')->nodeValue;
			$corresp_dept = '';
			$corresp_email = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-email')->nodeValue;
			$corresp_address1 = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-address-1')->nodeValue;
			$corresp_address2 = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-address-2')->nodeValue;
			$corresp_address3 = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-address-3')->nodeValue;
			$corresp_city = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-city')->nodeValue;
			$corresp_state = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-state')->nodeValue;
			if ( strlen( $corresp_state) == 2 ) {
				$corresp_state = self::format_state( $corresp_state );
			}
			$corresp_country = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-country')->nodeValue;
			if ( $corresp_country == 'United States' ) {
				$corresp_country = "USA";
			}
			$corresp_zipcode = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-zipcode')->nodeValue;
			$corresp_phone = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-phone')->nodeValue;
			$corresp_fax = $this->dom->xpathSingle('//metadata/corrinfo/corresponding-author-fax')->nodeValue;
		}

		if ( $corresp_country == 'USA' ) {
			if ( strpos( $corresp_phone, '-' ) ) {
				$corresp_format_phone = '+1 ' . str_replace('-', ' ', $corresp_phone);
			} else {
				$corresp_format_phone = '+1 ' . substr($corresp_phone, 0, 3) . ' ' . substr($corresp_phone, 3, 3) . ' ' . substr($corresp_phone,6);
			}
		} else {
			if ( strpos( $corresp_phone, '-' ) ) {
				$corresp_format_phone = '+' . str_replace('-', ' ', $corresp_phone);
			} else {
				$corresp_format_phone = '+' . substr($corresp_phone, 0, 2) . ' ' . substr($corresp_phone, 2, 1) . ' ' . substr($corresp_phone,4);
			}
		}

		if ( $type == 'firstname' ) {
			return $corresp_firstname;
		}
		if ( $type == 'middlename' ) {
			return $corresp_middlename;
		}
		if ( $type == 'lastname' ) {
			return $corresp_lastname;
		}
		if ( $type == 'suffix' ) {
			return $corresp_suffix;
		}
		if ( $type == 'title' ) {
			return $corresp_title;
		}
		if ( $type == 'institution' ) {
			return $corresp_institution;
		}
		if ( $type == 'email' ) {
			return $corresp_email;
		}
		if ( $type == 'address1' ) {
			return $corresp_address1;
		}
		if ( $type == 'address2' ) {
			return $corresp_address2;
		}
		if ( $type == 'address3' ) {
			return $corresp_address3;
		}
		if ( $type == 'city' ) {
			return $corresp_city;
		}
		if ( $type == 'state' ) {
			return $corresp_state;
		}
		if ( $type == 'country' ) {
			return $corresp_country;
		}
		if ( $type == 'zipcode' ) {
			return $corresp_zipcode;
		}
		if ( $type == 'phone' ) {
			return $corresp_phone;
		}
		if ( $type == 'fax' ) {
			return $corresp_fax;
		}

		// Assign aff-id to author
		$affiliations = $aff = '';
		//$affiliations = self::affiliations('array');

		$corresp_institution = self::corresponding_author('institution');
		$first_author_institution = self::first_author('institution');
		foreach ( $this->dom->xpath('//metadata/authorgrp/other-author') as $key => $author ) {
			$other_author_institution = $author->getElementsByTagName( "other-author-institution" )->item(0)->nodeValue;
			$other_institutions[] = $other_author_institution;
		}
		$first_and_corresp_institutions = array( $corresp_institution, $first_author_institution );
		$reindexed = array_values( array_unique( array_merge( $first_and_corresp_institutions, $other_institutions ) ) );

		$affiliations = $reindexed;

		foreach ( $affiliations as $key => $institution ) {
			if ( $corresp_institution == $institution ) {
				$aff = ( $key + 1 );
				break;
			}
		}

		// Create initials
		$initial_middle_name = $corresp_firstname;
		if ( $corresp_middlename !== '' ) {
			$initial_middle_name .= ' ' . $corresp_middlename;
		}
		$initials = self::createAcronym($initial_middle_name);
		if ( $type == 'first_initials' ) {
			return $initials;
		}

		if ( $type == 'formatted_phone' ) {
			return $corresp_format_phone;
		}

		// Format Fax
		if ( $corresp_country == 'USA' ) {
			$corresp_format_fax = '+1 ' . substr($corresp_fax, 0, 3) . ' ' . substr($corresp_fax, 3, 3) . '-' . substr($corresp_fax,6);
		} else {
			$corresp_format_fax = '+' . substr($corresp_fax, 0, 2) . ' ' . substr($corresp_fax, 2, 1) . '-' . substr($corresp_fax,4);
		}
		if ( $type == 'formatted_fax' ) {
			return $corresp_format_fax;
		}

		if ( $corresp_country == 'USA' ) {
			if ( strpos( $corresp_fax, '-' ) ) {
				$corresp_format_fax = '+1 ' . str_replace('-', ' ', $corresp_fax);
			} else {
				$corresp_format_fax = '+1 ' . substr($corresp_fax, 0, 3) . ' ' . substr($corresp_fax, 3, 3) . ' ' . substr($corresp_fax,6);
			}
		} else {
			if ( strpos( $corresp_fax, '-' ) ) {
				$corresp_format_fax = '+' . str_replace('-', ' ', $corresp_phone);
			} else {
				$corresp_format_fax = '+' . substr($corresp_fax, 0, 2) . ' ' . substr($corresp_fax, 2, 1) . ' ' . substr($corresp_fax,4);
			}
		}

		// Format full name
		if ( $corresp_firstname !== '' ) {
			$corresp_full_name = $corresp_firstname;
		}
		if ( $corresp_middlename !== '' ) {
			$corresp_full_name .= ' ' . $corresp_middlename;
		}
		if ( $corresp_lastname !== '' ) {
			$corresp_full_name .= ' ' . $corresp_lastname;
		}
		if ( $corresp_suffix !== '' ) {
			$corresp_full_name .= ' ' . $corresp_suffix;
		}
		if ( $type == 'full_name' ) {
			return $corresp_full_name;
		}

		// Format given name
		if ( $corresp_firstname !== '' ) {
			$corresp_given_name = $corresp_firstname;
		}
		if ( $corresp_middlename !== '' ) {
			$corresp_given_name .= ' ' . $corresp_middlename;
		}

		// Format full contact information for corresponding author
		if ( $type == 'contact' ) {
			$corresp_full_contact = $corresp_full_name;
			if ( self::jats_xml() ) {
				$corresp_full_contact .= ', ' . $corresp_title . "\r\n";
			} else {
				$corresp_full_contact .= "\r\n";
			}
			if ( self::jats_xml() ) {
				$corresp_full_contact .= $corresp_dept . "\r\n";
			}
			$corresp_full_contact .= $corresp_institution . "\r\n";
			$corresp_full_contact .= $corresp_address1 . "\r\n";
			if ( $corresp_address2 !== '' ) {
				$corresp_full_contact .= $corresp_address2;
			}
			if ( $corresp_address3 !== '' ) {
				$corresp_full_contact .= ', ' . $corresp_address3;
			}
			if ( $corresp_city !== '' ) {
				if ( self::jats_xml() ) {
					$corresp_full_contact .= $corresp_city;
				} else {
					$corresp_full_contact .= ', ' . $corresp_city;
				}
			}
			if ( $corresp_state !== '' ) {
				$corresp_full_contact .= ', ' . $corresp_state;
			}
			if ( $corresp_country !== '' ) {
				$corresp_full_contact .= ', ' . $corresp_country;
			}
			$corresp_full_contact .= "\r\n";
			$corresp_full_contact .= 'Tel: ' . $corresp_format_phone . ', Fax: ' . $corresp_format_fax . ', Email: ' . $corresp_email;

			return $corresp_full_contact;
		}

		$output = " - surname: " . $corresp_lastname . "\r\n";
		$output .= "   given-names: " . $corresp_given_name . "\r\n";
		$output .= "   first-initial: " . $initials . "\r\n";
		$output .= "   cor-id: 1\r\n";
		$output .= "   degrees: \r\n";
		$output .= "   role: \r\n";
		$output .= "   aff-id: " . $aff . "\r\n";
		$output .= "   corresp: true\r\n";
		$output .= "   institution: " . $corresp_institution . "\r\n";
		$output .= "   department: " . $corresp_dept . "\r\n";
		$output .= "   addr-line: " . $corresp_address1 . "\r\n";
		$output .= "   addr-line2: " . $corresp_address2 . "\r\n";
		$output .= "   addr-line3: " . $corresp_address3 . "\r\n";
		$output .= "   city: " . $corresp_city . "\r\n";
		$output .= "   state: " . $corresp_state . "\r\n";
		$output .= "   country: " . $corresp_country . "\r\n";
		$output .= "   postal-code: " . $corresp_zipcode . "\r\n";
		$output .= "   phone: " . $corresp_format_phone . "\r\n";
		$output .= "   fax: " . $corresp_format_fax . "\r\n";
		$output .= "   email: " . $corresp_email . "\r\n";
		$output .= "   uri: \r\n";

		if ( $type == 'list' ) {
			return $output;
		}

	}

	public function authors( $type = '', $corresponding = '', $first = '' ) {
		if ( self::jats_xml() ) {
			$toc_authors = $author_markdown = $author_fullnames = $cite_names = $institution_list = $aff_list = $author_address1 = $author_address2 = $author_address3 = $institution_markdown = $author_list_indesign = $corresp_symbol = $comma = $institution_list_indesign = '';

			$journal = self::journal_title();

			foreach ( $this->dom->xpath('//article/front/article-meta/contrib-group/contrib[@contrib-type="author"]') as $key => $author ) {
				$author_position = $author_dept = $author_address1 = $author_address2 = $author_address3 = $author_city = $author_state = $author_zipcode = $author_phone = $author_fax = $author_aff_numbers = $is_corresp = '';
				$author_number = $key;
				$author_prefix = $author->getElementsByTagName( "prefix" )->item(0)->nodeValue;
				$author_firstname = $author->getElementsByTagName( "given-names" )->item(0)->nodeValue;
				$author_lastname = $author->getElementsByTagName( "surname" )->item(0)->nodeValue;
				$author_degrees = $author->getElementsByTagName( "degrees" )->item(0)->nodeValue;
				$author_email = $author->getElementsByTagName( "email" )->item(0)->nodeValue;
				$author_xref = $author->getElementsByTagName( "xref" );

				// Cycle through each xref
				foreach ( $author_xref as $i => $aff_id ) {
					if ( $aff_id->getAttribute('rid') == 'cor1' ) {
						continue;
					}
					$corresp_symbol = '';
					$author_aff = $aff_id->getAttribute('rid');
					$author_aff_number = substr( $author_aff, 3, 3 );
					if ( $i > 0 ) { $author_aff_numbers .= ","; }
					$author_aff_numbers .= $author_aff_number;
					if ( !in_array( $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/institution')->nodeValue, $author_institution ) ) {
						$author_institutions[ ( substr( $author_aff, 3, 3 ) ) ] = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/institution')->nodeValue;
						$author_institutions_dept[ ( substr( $author_aff, 3, 3 ) ) ] = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/institution[@content-type="dept"]')->nodeValue;
						$author_institutions_city[ ( substr( $author_aff, 3, 3 ) ) ] = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/addr-line[@content-type="city"]')->nodeValue;
						$author_institutions_state[ ( substr( $author_aff, 3, 3 ) ) ] = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/addr-line[@content-type="state"]')->nodeValue;
						$author_institutions_country[ ( substr( $author_aff, 3, 3 ) ) ] = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/country')->nodeValue;
						if ( $author_institutions_country[ ( substr( $author_aff, 3, 3 ) ) ] == 'UNITED STATES' ) {
							$author_institutions_country[ ( substr( $author_aff, 3, 3 ) ) ] = "USA";
						}
					}
					if ( $journal == 'Tomography') {
						$author_institutions[ ( substr( $author_aff, 3, 3 ) ) ] = substr( $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]')->nodeValue, 1 );
					}

					// Only corresponding author has full contact info
					if ( $author->getAttribute('corresp') == 'yes') {
						$is_corresp = 'yes';
						$corresp_author_firstname = $author_firstname;
						$corresp_author_lastname = $author_lastname;
						$corresp_author_email = $author_email;
						$author_position = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/institution[@content-type="position"]')->nodeValue;
						$author_dept = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/institution[@content-type="dept"]')->nodeValue;
						$author_address1 = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/addr-line[@content-type="addrline1"]')->nodeValue;
						$author_address2 = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/addr-line[@content-type="addrline2"]')->nodeValue;
						$author_address3 = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/addr-line[@content-type="addrline3"]')->nodeValue;
						$author_city = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/addr-line[@content-type="city"]')->nodeValue;
						$author_state = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/addr-line[@content-type="state"]')->nodeValue;
						$author_zipcode = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/addr-line[@content-type="zipcode"]')->nodeValue;
						$author_phone = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/phone[@content-type="primary"]')->nodeValue;
						$author_fax = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/fax')->nodeValue;
						$author_country = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="' . $author_aff . '"]/country')->nodeValue;
						if ( strtolower( $author_country ) == 'united states' ) {
							$author_country = "USA";
						}

						// Format phone and fax numbers
						if ( $author_country == 'USA' ) {
							if ( strpos( $author_phone, '-' ) ) {
								$author_phone = '+' . str_replace('-', ' ', $author_phone);
								$author_fax = '+' . str_replace('-', ' ', $author_fax);
							} /*else {
								$author_phone = '+' . substr($author_phone, 0, 3) . ' ' . substr($author_phone, 3, 3) . ' ' . substr($author_phone,6);
								$author_fax = '+' . substr($author_fax, 0, 3) . ' ' . substr($author_fax, 3, 3) . ' ' . substr($author_fax,6);
							}*/
						} else {
							if ( strpos( $author_phone, '-' ) ) {
								$author_phone = '+' . str_replace('-', ' ', $author_phone);
								$author_fax = '+' . str_replace('-', ' ', $author_fax);
							} /*else {
								$author_phone = '+' . substr($author_phone, 0, 2) . ' ' . substr($author_phone, 2, 1) . ' ' . substr($author_phone, 4);
								$author_fax = '+' . substr($author_fax, 0, 2) . ' ' . substr($author_fax, 2, 1) . ' ' . substr($author_fax, 4);
							}*/
						}

						// Combine
						$author_address_combined = $author_address1;
						if ( $author_address2 !== NULL ) {
							$author_address_combined = $author_address1 . ", " . $author_address2;
						}
						if ( $author_address3 !== NULL ) {
							$author_address_combined = $author_address_combined . ", " . $author_address3;
						}

						// Format contact info of corresponding author
						$corresp_contact = $author_firstname . ' ' . $author_lastname . ", " . $author_degrees . ". ";
						$corresp_contact .= $author_dept . ", ";
						$corresp_contact .= $author_institutions[ $author_aff_number ] . ", ";
						$corresp_contact .= $author_address1 . ', ';
						if ( $author_city !== '' ) {
							$corresp_contact .= $author_city . ", ";
						}
						if ( $author_state !== '') {
							$corresp_contact .= self::format_state( $author_state, 'abbr' ) . ", ";
						}
						$corresp_contact .= $author_zipcode . ", " . $author_country . ". ";
						$corresp_contact .= 'Tel.: +' . $author_phone . '; Fax: +' . $author_fax . "; E-Mail: <a href='mailto:" . $author_email . "'>" . $author_email . "</a>\r\n";

						$corresp_md1 = " formatted_corresp1: " . $author_firstname . ' ' . $author_lastname . ", " . $author_degrees . "\r\n";
						$corresp_md2 .= " formatted_corresp2: " . $author_dept . "\r\n";
						$corresp_md3 .= " formatted_corresp3: " . $author_institutions[ $author_aff_number ] . "\r\n";
						$corresp_md4 .= " formatted_corresp4: " . $author_address1 . ', ' . $author_city . ", " . self::format_state( $author_state, 'abbr' ) . " " . $author_zipcode . ", " . $author_country . "\r\n";
						$corresp_md5 .= " formatted_corresp5: " . $author_phone . '; ' . $author_fax . "; <a href='mailto:" . $author_email . "'>" . $author_email . "</a>\r\n";

						$corresp_indesign = "<corresp_first>" . $author_firstname . "</corresp_first> <corresp_last>" . $author_lastname . "</corresp_last>, <corresp_degrees>" . $author_degrees . "</corresp_degrees> <corresp_department>" . $author_dept . "</corresp_department> <corresp_affiliation>" . $author_institutions[ $author_aff_number ] . "</corresp_affiliation> <corresp_address>" . $author_address_combined . ", " . $author_city . ", " . self::format_state( $author_state, 'abbr' ) . " " . $author_zipcode . ", " . $author_country . "</corresp_address> Tel. +<corresp_phone>" . $author_phone . "</corresp_phone>; Fax: +<corresp_fax>" . $author_fax . "</corresp_fax>; E-Mail: <corresp_email>" . $author_email . "</corresp_email>";

						$corresp_symbol = "*";
					}
					if ( $key >= 1 ) { $toc_authors .= ", "; }
					$toc_authors .=  $author_firstname . ' ' . $author_lastname;
				}
				// Create indesign formatting for first author at bottom of page
				if ( $key < 1 ) {
					$first_author_first_middle = explode( " ", $author_firstname );
					$first_author_middle_name_initials = self::createAcronym($first_author_first_middle[0]) . '. ';
					if ( count( $first_author_first_middle ) > 1) {
						$first_author_middle_name_initials .= self::createAcronym($first_author_first_middle[1]) . '. ';
					}
					if ( count( $first_author_first_middle ) > 2) {
						$first_author_middle_name_initials .= self::createAcronym($first_author_first_middle[2]) . '. ';
					}
					if ( count( $first_author_first_middle ) > 3) {
						$first_author_middle_name_initials .= self::createAcronym($first_author_first_middle[3]) . '. ';
					}
					$first_author_indesign = $author_lastname . ' ' . $first_author_middle_name_initials;
				}
				if ( $key == 1 ) {
					$first_author_indesign .= 'et al.';
				}

				// Create email list
				if ( $key >= 1 ) { $author_emails .= ", "; }
				$author_emails .= $author_email;

				// Create Markdown
				$author_markdown .= " - surname: " . $author_lastname . "\r\n";
				$author_markdown .= "   given-names: " . $author_firstname . "\r\n";
				$author_markdown .= "   first-initial: " . self::createAcronym($author_firstname) . "\r\n";
				$author_markdown .= "   degrees: " . $author_degrees . "\r\n";
				$author_markdown .= "   aff-id: " . $author_aff_number . "\r\n";
				if ( $author->getAttribute('corresp') == 'yes') {
					$author_markdown .= "   primary-author: 1\r\n";
					$author_markdown .= "   cor-id: 1\r\n";
					$author_markdown .= "   corresp: true\r\n";
					$author_markdown .= "   institution: " . $author_institutions[$author_aff_number] . "\r\n";
					$author_markdown .= "   department: " . $author_institutions_dept[$author_aff_number] . "\r\n";
					$author_markdown .= "   addr-line: " . $author_address1 . "\r\n";
					$author_markdown .= "   addr-line2: " . $author_address2 . "\r\n";
					$author_markdown .= "   addr-line3: " . $author_address3 . "\r\n";
					$author_markdown .= "   city: " . $author_institutions_city[$author_aff_number] . "\r\n";
					$author_markdown .= "   state: " . $author_institutions_state[$author_aff_number] . "\r\n";
					$author_markdown .= "   country: " . $author_institutions_country[$author_aff_number] . "\r\n";
					$author_markdown .= "   postal-code: " . $author_zipcode . "\r\n";
					$author_markdown .= "   phone: " . $author_phone . "\r\n";
					$author_markdown .= "   fax: " . $author_fax . "\r\n";
					$author_markdown .= "   email: " . $author_email . "\r\n";
					$author_markdown .= "   uri: \r\n";
				}

				// Create full names
				if ( $key >= 1 ) { $author_fullnames .= ", "; $author_fullnames_degrees .= ", "; }
				$author_fullnames .=  $author_firstname . ' ' . $author_lastname;

				// Create list of author names, degrees and aff numbers
				if ( $journal == 'Tomography') {
					$author_fullnames_degrees .= $author_firstname . ' ' . $author_lastname . '<sup>' . $author_aff_numbers . '</sup>';
				} else {
					$author_fullnames_degrees .= $author_firstname . ' ' . $author_lastname . ', ' . $author_degrees . '<sup>' . $author_aff_numbers . '</sup>';
				}

				if ( $key >= 1 ) { $comma = ", "; }
$author_list_indesign .= $comma . "<authors_first>" . $author_firstname . "</authors_first> <authors_last>" . $author_lastname . "</authors_last>, <authors_degree>" . $author_degrees . "</authors_degree><authors_aff>" . $author_aff_numbers . $corresp_symbol . "</authors_aff>";

				// Create cite initials in name
				if ( $key >= 1 ) { $cite_names .= ", "; }
				$cite_names .=  $author_lastname . ' ' . self::createAcronym($author_firstname);
			}

			$corresp_contact_markdown = $corresp_md1 . $corresp_md2 . $corresp_md3 . $corresp_md4 . $corresp_md5;

			// Create list of institutions
			// Make sure keys are in correct order
			ksort( $author_institutions );
			foreach ( $author_institutions as $aff_number => $author_institution ) {
				if ( $aff_number == 0 ) {
					continue;
				}
				if ( $journal == 'Tomography') {
					$institution_list .= "<sup>" . $aff_number . "</sup> " . $author_institution . " ";
				} else {
					$institution_list .= "<sup>" . $aff_number . "</sup> ";
					if ( $author_institutions_dept[$aff_number] !== '' ) {
						$institution_list .= $author_institutions_dept[$aff_number] . ", ";
					}
					if ( $author_institution !== '' ) {
						$institution_list .= $author_institution . ", ";
					}
					if ( $author_institutions_city[$aff_number] !== '' ) {
						$institution_list .= $author_institutions_city[$aff_number] . ", ";
					}
					if ( $author_institutions_state[$aff_number] !== '' ) {
						$institution_list .= $author_institutions_state[$aff_number] . ", ";
					}
					$institution_list .= $author_institutions_country[$aff_number] . "\r\n";
					$institution_markdown .= " - aff: " . $author_institutions_dept[$aff_number] . ", " . $author_institution . ", " . $author_institutions_city[$aff_number] . ", " . $author_institutions_state[$aff_number] . ", " . $author_institutions_country[$aff_number] . "\r\n";
					$institution_markdown .= "   aff-id: " . $aff_number . "\r\n";
				}
				$institution_list_indesign .= "<aff_id>" . $aff_number . "</aff_id> <aff>";
				if ( $author_institutions_dept[$aff_number] !== '' ) {
					$institution_list_indesign .= $author_institutions_dept[$aff_number] . ", ";
				}
				if ( $author_institution !== '' ) {
					$institution_list_indesign .= htmlspecialchars( $author_institution, true ) . ", ";
				}
				if ( $author_institutions_city[$aff_number] !== '' ) {
					$institution_list_indesign .= $author_institutions_city[$aff_number] . ", ";
				}
				if ( $author_institutions_state[$aff_number] !== '' ) {
					$institution_list_indesign .= $author_institutions_state[$aff_number] . ", ";
				}
				$institution_list_indesign .= $author_institutions_country[$aff_number] . "</aff>\r\n";
			}

			if ( $type == 'author_markdown' ) {
				return $author_markdown;
			}
			if ( $type == 'corresp_contact_markdown' ) {
				return $corresp_contact_markdown;
			}
			if ( $type == 'institution_markdown' ) {
				return $institution_markdown;
			}
			if ( $type == 'cite_names' ) {
				return $cite_names;
			}
			if ( $type == 'author_fullnames' ) {
				return $author_fullnames;
			}
			if ( $type == 'author_fullnames_degrees' ) {
				return $author_fullnames_degrees;
			}
			if ( $type == 'indesign_authors' ) {
				return $author_list_indesign;
			}
			if ( $type == 'indesign_corresp' ) {
				return $corresp_indesign;
			}
			if ( $type == 'indesign_first_author_footer' ) {
				return $first_author_indesign;
			}
			if ( $type == 'indesign_institutions' ) {
				return $institution_list_indesign;
			}
			if ( $type == 'firstname' ) {
				return $author_firstname;
			}
			if ( $type == 'lastname' ) {
				return $author_lastname;
			}
			if ( $type == 'fullname' ) {
				return $author_fullname;
			}
			if ( $type == 'degrees' ) {
				return $author_degrees;
			}
			if ( $type == 'emails' ) {
				return $author_emails;
			}
			if ( $type == 'prefix' ) {
				return $author_prefix;
			}
			if ( $type == 'institutions' ) {
				return $institution_list;
			}
			if ( $type == 'email' ) {
				return $author_email;
			}
			if ( $type == 'markdown' ) {
				return $author_markdown;
			}
			if ( $type == 'corresp_contact' ) {
				return $corresp_contact;
			}
			if ( $type == 'corresp_firstname' ) {
				return $corresp_author_firstname;
			}
			if ( $type == 'corresp_lastname' ) {
				return $corresp_author_lastname;
			}
			if ( $type == 'corresp_email' ) {
				return $corresp_author_email;
			}
		}
		return $author_emails;
	}

	public function first_author( $type = '' ) {
		$citation_authors = $toc_authors = $output = '';
		if ( self::jats_xml() ) {
			$first_author_firstname = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/contrib[@corresp="yes"]/name/given-names')->nodeValue;
			$first_author_middlename = '';
			$first_author_lastname = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/contrib[@corresp="yes"]/name/surname')->nodeValue;
			$first_author_suffix = '';
			$first_author_institution = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[1][@id = "aff1"]/institution')->nodeValue;
			$first_author_email = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/contrib[@corresp="yes"]/email')->nodeValue;
		} else {
			$first_author_firstname = $this->dom->xpathSingle('//metadata/authorgrp/first-author/first-author-firstname')->nodeValue;
			$first_author_middlename = $this->dom->xpathSingle('//metadata/authorgrp/first-author/first-author-middlename')->nodeValue;
			if ( !strpos( $first_author_middlename, '.' ) && ( $first_author_middlename !== '' ) ) {
				if ( count( $first_author_middlename ) <= 1 ) {
					$first_author_middlename = $first_author_middlename . '.';
				}
			}
			$first_author_lastname = $this->dom->xpathSingle('//metadata/authorgrp/first-author/first-author-lastname')->nodeValue;
			$first_author_suffix = $this->dom->xpathSingle('//metadata/authorgrp/first-author/first-author-suffix')->nodeValue;
			$first_author_institution = $this->dom->xpathSingle('//metadata/authorgrp/first-author/first-author-institution')->nodeValue;
			$first_author_email = $this->dom->xpathSingle('//metadata/authorgrp/first-author/first-author-email')->nodeValue;
		}

		$author_emails .= $first_author_email . ', ';

		if ( $type == 'firstname' ) {
			return $first_author_firstname;
		}
		if ( $type == 'middlename' ) {
			return $first_author_middlename;
		}
		if ( $type == 'lastname' ) {
			return $first_author_lastname;
		}
		if ( $type == 'emails' ) {
			return $author_emails;
		}
		if ( $type == 'suffix' ) {
			return $first_author_suffix;
		}
		if ( $type == 'institution' ) {
			return $first_author_institution;
		}
		if ( $type == 'email' ) {
			return $first_author_email;
		}

		// Assign aff-id to author
		$aff = '';
		$affiliations = self::affiliations('array');
		foreach ( $affiliations as $key => $institution ) {
			if ( $first_author_institution == $institution ) {
				$aff = ( $key + 1 );
				break;
			}
		}

		// Create initials
		$first_middle_name = $first_author_firstname;
		if ( $first_author_middlename !== '' ) {
			$first_middle_name .= ' ' . $first_author_middlename;
		}
		$initials = self::createAcronym($first_middle_name);
		if ( $type == 'first_initials' ) {
			return $initials;
		}

		// Format full name
		if ( $first_author_firstname !== '' ) {
			$first_author_full_name = $first_author_firstname;
		}
		if ( $first_author_middlename !== '' ) {
			$first_author_full_name .= ' ' . $first_author_middlename;
		}
		if ( $first_author_lastname !== '' ) {
			$first_author_full_name .= ' ' . $first_author_lastname;
		}
		if ( $first_author_suffix !== '' ) {
			$first_author_full_name .= ' ' . $first_author_suffix;
		}
		if ( $type == 'full_name' ) {
			return $first_author_full_name;
		}

		if ( $first_author_email == self::corresponding_author('email') ) {
			$output = self::corresponding_author('list');
			$output .= "   primary-author: 1\r\n";
		} else {
			$output = " - surname: " . $first_author_lastname . "\r\n";
			$output .= "   given-names: " . $first_middle_name . "\r\n";
			$output .= "   first-initial: " . $initials . "\r\n";
			$output .= "   degrees:\r\n";
			$output .= "   aff-id: " . $aff . "\r\n";
			$output .= "   primary-author: 1\r\n";
		}
		$citation_authors = $first_author_lastname . " " . $initials . ", ";
		$toc_authors = $first_author_full_name . ", ";

		if ( $type == 'toc_authors' ) {
			return $toc_authors;
		}

		if ( $type == 'citation_authors' ) {
			return $citation_authors;
		}

		if ( $type == 'list' ) {
			return $output;
		}

	}

	public function other_authors( $type = '' ) {
		$separator = $output = $citation_authors = $toc_authors = $other_author_full_name = $other_institutions = $corresp_institution = $first_author_institution = $other_author_institution = $first_and_corresp_institutions = $reindexed = $author_emails = '';

		$other_institutions = array();

		// for some reason $affiliations = self::affiliations('array') causes a memory time out, so doing it the long way
		$corresp_institution = self::corresponding_author('institution');
		$first_author_institution = self::first_author('institution');
		if ( self::jats_xml() ) {
			foreach ( $this->dom->xpath('//article/front/article-meta/contrib-group/contrib[@contrib-type="author"]') as $key => $author ) {
				$other_author_rid = '';
				if ($key < 1) continue;
				$other_author_xref = $author->getElementsByTagName( "xref" );
				foreach ( $other_author_xref as $aff_id ) {
					$other_author_rid = $aff_id->getAttribute('rid');
				}
				$other_author_institution = $this->dom->xpathSingle('//article/front/article-meta/contrib-group/aff[@id="aff' . $key . '"]/institution')->nodeValue;
				$other_institutions[] = $other_author_institution;
			}
		} else {
			foreach ( $this->dom->xpath('//metadata/authorgrp/other-author') as $key => $author ) {
				$other_author_institution = $author->getElementsByTagName( "other-author-institution" )->item(0)->nodeValue;
				$other_institutions[] = $other_author_institution;
			}
		}
		$first_and_corresp_institutions = array( $corresp_institution, $first_author_institution );
		$reindexed = array_values( array_unique( array_merge( $first_and_corresp_institutions, $other_institutions ) ) );

 		if ( $this->dom->xpath('//metadata/authorgrp/other-author') !== '' ) {
			foreach ( $this->dom->xpath('//metadata/authorgrp/other-author') as $key => $author ) {
				$other_author_firstname = $author->getElementsByTagName( "other-author-firstname" )->item(0)->nodeValue;
				$other_author_middlename = $author->getElementsByTagName( "other-author-middlename" )->item(0)->nodeValue;
				if ( !strpos( $other_author_middlename, '.' ) && ( $other_author_middlename !== '' ) && ( strlen( $other_author_middlename ) < 2 ) ) {
					$other_author_middlename = $other_author_middlename . '.';
				}
				$other_author_lastname = $author->getElementsByTagName( "other-author-lastname" )->item(0)->nodeValue;
				$other_author_suffix = $author->getElementsByTagName( "other-author-suffix" )->item(0)->nodeValue;
				$other_author_institution = $author->getElementsByTagName( "other-author-institution" )->item(0)->nodeValue;
				$other_institutions[] = $other_author_institution;
				$other_author_email = $author->getElementsByTagName( "other-author-email" )->item(0)->nodeValue;

				foreach ( $reindexed as $key => $institution ) {
					if ( $other_author_institution == $institution ) {
						$aff = ( $key + 1 );
						break;
					}
				}

				// Create initials
				$initial_middle_name = $other_author_firstname;
				if ( $other_author_middlename !== '' ) {
					$initial_middle_name .= ' ' . $other_author_middlename;
				}
				$initials = self::createAcronym( $initial_middle_name );
				if ( $type == 'first_initials' ) {
					return $initials;
				}

				// Format full name
				if ( $other_author_firstname !== '' ) {
					$other_author_full_name = $other_author_firstname;
				}
				if ( $other_author_middlename !== '' ) {
					$other_author_full_name .= ' ' . $other_author_middlename;
				}
				if ( $other_author_lastname !== '' ) {
					$other_author_full_name .= ' ' . $other_author_lastname;
				}
				if ( $other_author_suffix !== '' ) {
					$other_author_full_name .= ' ' . $other_author_suffix;
				}

				if ( $other_author_email == self::corresponding_author('email') ) {
					$output .= self::corresponding_author('list');
				} else {
					$output .= " - surname: " . $other_author_lastname . "\r\n";
					$output .= "   given-names: " . $initial_middle_name . "\r\n";
					$output .= "   first-initial: " . $initials . "\r\n";
					$output .= "   degrees:\r\n";
					$output .= "   aff-id: " . $aff . "\r\n";
				}

				$toc_authors .= $other_author_full_name . ", ";
				$citation_authors .= $other_author_lastname . " " . $initials . ", ";
				$author_emails .= $other_author_email . ', ';
			}

			if ( $type == 'full_name' ) {
				return $other_author_full_name;
			}

			if ( $type == 'toc_authors' ) {
				return $toc_authors;
			}

			if ( $type == 'emails' ) {
				return $author_emails;
			}

			if ( $type == 'citation_authors' ) {
				return $citation_authors;
			}

			if ( $type == 'list' ) {
				return $output;
			}
		}
		if ( $type == 'institutions' ) {
			return $other_institutions;
		}
	}

	public function affiliations( $type = '' ) {
		$corresp_institution = self::corresponding_author('institution');
		$first_author_institution = self::first_author('institution');
		$other_authors_institution = self::other_authors('institutions');
		$first_and_corresp_institutions = array( $corresp_institution, $first_author_institution );
		$reindexed = array_values( array_unique( array_merge( $first_and_corresp_institutions, $other_authors_institution ) ) );

		if ( $type == 'array' ) {
			return $reindexed;
		}

		foreach ( $reindexed as $key => $institution ) {
			$full .= ( $key + 1 ) . " " . $institution . "\r\n";
		}
		if ( $type == 'full' ) {
			return $full;
		}

		$output = '';
		foreach ( $reindexed as $key => $institution ) {
			$output .= " - aff: " . $institution . "\r\n";
			$output .= "   aff-id: " . ( $key + 1 ) . "\r\n";
		}

		return $output;
	}

	public function manuscript_size( $type = '' ) {
		$output = $characters = $notes = $article_size = '';
		if ( self::jats_xml() ) {
			if ( isset( $this->dom->xpathSingle('//article/characters')->nodeValue ) && ( $this->dom->xpathSingle('//metadata/characters')->nodeValue !== '' ) ) {
				$characters = $this->dom->xpathSingle('//article/characters')->nodeValue;
			}
			if ( isset( $this->dom->xpathSingle('//article/size-notes')->nodeValue ) && ( $this->dom->xpathSingle('//metadata/size-notes')->nodeValue !== '' ) ) {
				$notes = $this->dom->xpathSingle('//article/size-notes')->nodeValue;
			}
			if ( isset( $this->dom->xpathSingle('//article/characters')->nodeValue ) && ( $this->dom->xpathSingle('//metadata/characters')->nodeValue !== '' ) ) {
				$article_size = round( ( ( $characters + 2464 ) / 4264 ), 0, PHP_ROUND_HALF_UP );
				$output = $article_size . " of content ($notes)";
			}
		} else {
			if ( isset( $this->dom->xpathSingle('//metadata/characters')->nodeValue ) && ( $this->dom->xpathSingle('//metadata/characters')->nodeValue !== '' ) ) {
				$characters = $this->dom->xpathSingle('//metadata/characters')->nodeValue;
			}
			if ( isset( $this->dom->xpathSingle('//metadata/size-notes')->nodeValue ) && ( $this->dom->xpathSingle('//metadata/size-notes')->nodeValue !== '' ) ) {
				$notes = $this->dom->xpathSingle('//metadata/size-notes')->nodeValue;
			}
			if ( isset( $this->dom->xpathSingle('//metadata/characters')->nodeValue ) && ( $this->dom->xpathSingle('//metadata/characters')->nodeValue !== '' ) ) {
				$article_size = round( ( ( $characters + 2464 ) / 4264 ), 0, PHP_ROUND_HALF_UP );
				$output = $article_size . " of content ($notes)";
			}
		}

		if ( $type == 'chars' ) {
			return $characters;
		}
		if ( $type == 'notes' ) {
			return $notes;
		}

		return $output;
	}

	public function email_activecollab( $type = '' ) {
		$output = $pages = '';
		$journal = strtolower( self::journal_title() );
		if ( $journal == 'aorta') {
			$email_address = 'notifications-119489+w6iy31ylw0@activecollab.com';
		}
		if ( $journal == 'arrhythmia grand rounds') {
			$email_address = 'notifications-119489+h5q0pqdeu6@activecollab.com';
		}
		if ( $journal == 'journal of structural heart disease') {
			$email_address = 'notifications-119489+vpv2d3tmns@activecollab.com';
		}
		if ( $journal == 'interventional cardiology grand rounds') {
			$email_address = 'notifications-119489+nudagtby9h@activecollab.com';
		}
		$id = $this->dom->xpathSingle('//metadata/articleinfo/manuscript-number')->nodeValue;
		if ( self::manuscript_size() !== '1()' ) {
			$pages = self::manuscript_size();
		}
		$author_in_title = self::corresponding_author('first_initials') . '. ' . self::corresponding_author('lastname');
		$author_full = self::corresponding_author('full_name');
		$author_email = self::corresponding_author('email');
		$title = $this->dom->xpathSingle('//metadata/articleinfo/article-title')->nodeValue;

		$subject = $id . ' (pages: ' . $pages . ') - ' . $author_in_title . ' - ' . $title;
		$subject = str_replace( ' ', '%20', $subject );
		$subject = str_replace( '&', 'and', $subject );

		$body = 'ID: ' . $id . '%0D%0ATitle: ' . $title . '%0D%0AAuthor: ' . $author_full . '%0D%0AEmail: ' . $author_email;
		$body = str_replace( ' ', '%20', $body );
		$body = str_replace( '&', 'and', $body );

		$output = '<a href="mailto:' . $email_address . '?subject=' . $subject . '&body=' . $body . '">Email Project to Active Collab</a>';

		return $output;
	}

	public function email( $type = '' ) {
		$output = $body = $pages = $article_type = $pages = '';
		$journal = strtolower( self::journal_title() );
		if ( $journal == 'aorta') {
			$email_address = 'designinnovations875_1153980000000204069@tasks.zohoprojects.com';
		}
		if ( $journal == 'arrhythmia grand rounds') {
			$email_address = 'notifications-119489+h5q0pqdeu6@activecollab.com';
		}
		if ( $journal == 'journal of structural heart disease') {
			if ( $type == "asana" ) {
				$email_address = 'x+75300665185743@mail.asana.com';
			} elseif ( $type == "zoho") {
				$email_address = 'designinnovations875_1153980000000181007@tasks.zohoprojects.com';
			} elseif ( $type == "teamwork") {
				$email_address = '161133_327620.tl1214433@tasks.teamwork.com';
			} else {
				$email_address = "jonathan1583.3bd8a7c@m.evernote.com";
			}
		}
		if ( $journal == 'interventional cardiology grand rounds') {
			$email_address = 'notifications-119489+nudagtby9h@activecollab.com';
		}
		if ( self::jats_xml() ) {
			$id = $this->dom->xpathSingle('//article/front/article-meta/article-id')->nodeValue;
		} else {
			$id = $this->dom->xpathSingle('//metadata/articleinfo/manuscript-number')->nodeValue;
		}
		if ( self::manuscript_size() !== '1()' ) {
			$pages = self::manuscript_size();
		}

		if ( self::jats_xml() ) {
			$author_in_title = self::corresponding_author('first_initials') . '. ' . self::corresponding_author('lastname');
			$author_full = self::corresponding_author('full_name');
			$author_email = self::corresponding_author('email');
			$article_type = self::article_type();
			$title = $this->dom->xpathSingle('//article/front/article-meta/title-group/article-title')->nodeValue;
		} else {
			$author_in_title = self::corresponding_author('first_initials') . '. ' . self::corresponding_author('lastname');
			$author_full = self::corresponding_author('full_name');
			$author_email = self::corresponding_author('email');
			$title = $this->dom->xpathSingle('//metadata/articleinfo/article-title')->nodeValue;
		}

		if ( $type == "teamwork") {
			if ( !empty($pages) ) {
				$pages = '#[' . $pages . ' pages]';
			}
			$subject = '(' . $id . ') ' . $title . ' [' . $author_in_title . '] #[' . $article_type . ']';
			$subject = str_replace( ' ', '%20', $subject );
			$subject = str_replace( '&', 'and', $subject );
		} else {
			$subject = $id . ' (pages: ' . $pages . ') - ' . $author_in_title . ' - ' . $title;
			$subject = str_replace( ' ', '%20', $subject );
			$subject = str_replace( '&', 'and', $subject );
		}
		if ( $type == "evernote" ) {
			$subject .= " ! @.Kanban #P04:JSHD#3-Soon#JSHD";
		}

		$body = 'ID: ' . $id . '%0D%0ATitle: ' . $title . '%0D%0AAuthor: ' . $author_full . '%0D%0AEmail: ' . $author_email . '%0D%0AKind: ' . $article_type . ' #[' . $article_type . '] %0D%0APages: ' . $pages;
		$body = str_replace( ' ', '%20', $body );
		$body = str_replace( '&', 'and', $body );

		if ( $type == "asana" ) {
			$output = '<a href="mailto:' . $email_address . '?subject=' . $subject . '&body=' . $body . '">Email Project to Asana</a>';
		} elseif ( $type == "zoho") {
			$output = '<a href="mailto:' . $email_address . '?subject=' . $subject . '&body=' . $body . '">Email Project to Zoho</a>';
		} elseif ( $type == "teamwork") {
			$output = '<a href="mailto:' . $email_address . '?subject=' . $subject . '&body=' . $body . '">Email Project to Teamwork</a>';
		} else {
			$output = '<a href="mailto:' . $email_address . '?subject=' . $subject . '&body=' . $body . '">Email Project to Evernote</a>';
		}

		return $output;
	}

	public function create_doi( $type = '' ) {
		$batch = '';
		$journal = self::journal_title();
		if ( $journal == 'AORTA') {
			$batch = 'siaorta0?0?';
		}
		if ( $journal == 'Arrhythmia Grand Rounds') {
			$batch = 'siagr0?0?';
		}
		if ( $journal == 'Journal of Structural Heart Disease') {
			$batch = 'sijshd0?0?';
		}

		$output = "
			<?xml version=\"1.0\" encoding=\"UTF-8\"?>
			<doi_batch version=\"4.3.5\" xmlns=\"http://www.crossref.org/schema/4.3.5\" xmlns:xsi=\"http://www.w3.org/2001/XMLSchema-instance\" xsi:schemaLocation=\"http://www.crossref.org/schema/4.3.5 http://www.crossref.org/schema/deposit/crossref4.3.5.xsd\">
			<head>
			  <doi_batch_id>$batch</doi_batch_id>
			  <timestamp>" . date('%Y%m%d%H%M%S') . "</timestamp>
			  <depositor>
			    <depositor_name>sint</depositor_name>
			    <email_address>jshroyer@scienceinternational.org</email_address>
			  </depositor>
			  <registrant>Science International, Corp.</registrant>
			</head>
			  <body>
			    <journal>
			      <journal_metadata>
			        <full_title>$journal</full_title>
			        <abbrev_title>" . self::journal_title('abbrev') . "</abbrev_title>
			        <issn media_type='electronic'>" . self::publisher_info('issn') . "</issn>
			        <doi_data>
			          <doi>" . self::doi() . "</doi>
			          <resource>" . self::url() . "</resource>
			        </doi_data>
			      </journal_metadata>
			      <journal_issue>
			        <publication_date media_type='online'>
			          <month>[month]</month>
			          <day>[day]</day>
			          <year>" . date("Y") . "</year>
			        </publication_date>
			        <journal_volume>
			          <volume>Volume</volume>
			        </journal_volume>
			        <issue>Issue</issue>
			        <doi_data>
			          <doi>" . self::doi('doi_base') . "</doi>
			          <resource>" . self::url() . "full-link</resource>
			        </doi_data>
			      </journal_issue>
			      <!-- ============== -->
			      <journal_article publication_type='full_text'>
			        <titles>
			          <title>" . self::article_title() . "</title>
			        </titles>
			        <contributors>
			          <person_name sequence='first' contributor_role='author'>
			            <given_name>$articles.given-name1$</given_name>
			            <surname>$articles.surname1$</surname>
			          </person_name>
			$if(articles.given-name2)$
			          <person_name sequence='additional' contributor_role='author'>
			            <given_name>$articles.given-name2$</given_name>
			            <surname>$articles.surname2$</surname>
			          </person_name>
			$endif$
			$if(articles.given-name3)$
			          <person_name sequence='additional' contributor_role='author'>
			            <given_name>$articles.given-name3$</given_name>
			            <surname>$articles.surname3$</surname>
			          </person_name>
			$endif$
			$if(articles.given-name4)$
			          <person_name sequence='additional' contributor_role='author'>
			            <given_name>$articles.given-name4$</given_name>
			            <surname>$articles.surname4$</surname>
			          </person_name>
			$endif$
			$if(articles.given-name5)$
			          <person_name sequence='additional' contributor_role='author'>
			            <given_name>$articles.given-name5$</given_name>
			            <surname>$articles.surname5$</surname>
			          </person_name>
			$endif$
			$if(articles.given-name6)$
			          <person_name sequence='additional' contributor_role='author'>
			            <given_name>$articles.given-name6$</given_name>
			            <surname>$articles.surname6$</surname>
			          </person_name>
			$endif$
			        </contributors>
			        <publication_date media_type='online'>
			          <month>$articles.pub-date-month$</month>
			          <day>$articles.pub-date-day$</day>
			          <year>$articles.pub-date-year$</year>
			        </publication_date>
			        <pages>
			          <first_page>$articles.first-page$</first_page>
			          <last_page>$articles.last-page$</last_page>
			        </pages>
			        <doi_data>
			          <doi>$articles.doi$</doi>
			          <resource>$articles.resource$</resource>
			        </doi_data>
			      </journal_article>
			$endfor$
			    </journal>
			  </body>
			</doi_batch>";
	}
	public function supplemental_info() {
		$figures = $supplemental = '';
		$figures =  "\r\n" . "<b>Figures</b>: " . "\r\n";
		foreach ( $this->dom->xpath('//metadata/digitalinfo/figure') as $key => $figure ) {
			$figures .= $figure->nodeValue . " was " . $figure->getAttribute('originalname') . "\r\n";
		}
		$figures .=  "\r\n" . "<b>Supplemental:</b> " . "\r\n";
		foreach ( $this->dom->xpath('//metadata/digitalinfo/supplemental-data') as $key => $supplemental ) {
			$figures .= $supplemental->nodeValue . " was " . $supplemental->getAttribute('originalname') . "\r\n";
		}
		return $figures;
	}

	public function author_queries() {
		$queries = $query = '';
		foreach ( $this->dom->xpath('//article/author-queries/query') as $key => $query ) {
			$queries .= '<Cell aid:table="cell" aid:crows="1" aid:ccols="1" aid:ccolwidth="87.10000000000002">AQ' . ($key + 1) . '</Cell><Cell aid:table="cell" aid:crows="1" aid:ccols="1" aid:ccolwidth="453.1000000000001"><query>' . $query->nodeValue . '</query></Cell>';
		}
		$queries = str_replace("'", "&apos;", $queries);

		return $queries;
	}

	public function article_url() {
		return $this->dom->xpathSingle('//article/article-url')->nodeValue;
	}

	public function proof_url() {
		return $this->dom->xpathSingle('//article/proof')->nodeValue;
	}

	public function pdf_path() {
		$single_pdf_url = 'media/vol' . self::volume() . '/issue' . self::issue() . '/pdf/jshd-' . self::volume('leading_zero') . '-' . self::pages('leading_zero_fpage') . '.pdf';

		return self::identity('url') . $single_pdf_url;
	}

	public function flipbook_path() {
		$single_pdf_url = 'media/vol' . self::volume() . '/issue' . self::issue() . '/flipbook';

		return self::identity('url') . $single_pdf_url;
	}

	public function videos( $type = '' ) {
		$title_limit = $output = $video = $video_list = '';
		foreach ( $this->dom->xpath('//article/videos/video') as $key => $video ) {
			$video_id = $video->getElementsByTagName( 'id' )->item(0)->nodeValue;
			if (strpos( $video_id, 'ppt') !== false ) {
				$id_prefix = 'ppt';
				$id_number_limit = "-1";
			}
			if (strpos( $id_prefix, 'pdf') !== false ) {
				$id_prefix = 'ppt';
				$id_number_limit = "-1";
			} else {
				$id_prefix = 'vid';
				$id_number_limit = "-2";
			}

			$title_limit = (strlen( self::article_title() ) > 45) ? substr( self::article_title(),0,42 ).'...' : self::article_title();
			$output .=  "Vol." . self::volume() . " Issue " . self::issue() . " Video " . ($key + 1) . ": " . $title_limit . "\r\n";
		    $output .=  "\r\n";
			$output .=  "Title: " . self::article_title() . "\r\n";
		    $output .=  "ID: " . self::article_id() . "\r\n";
		    $output .=  "Description: " . $video->getElementsByTagName( 'desc' )->item(0)->nodeValue . "\r\n";
		    $output .=  "\r\n";
		    $output .=  "View the journal at http://www.structuralheartdisease.org" . "\r\n";
			$output .=  "\r\n";
		    $output .=  "structural heart disease, heart, " . str_replace( " • ", ", ", self::keywords() ) . "\r\n";
			$output .=  "\r\n";
			$output .=  "Video DOI: https://doi.org/10.12945/" . self::doi("alias") . "." . $id_prefix . "." . substr( $video_id, $id_number_limit );
			$output .=  "\r\n";
			$output .=  "<hr>";
			$video_list .=  $video->getElementsByTagName( 'id' )->item(0)->nodeValue . ' | ' . $video->getElementsByTagName( 'url' )->item(0)->nodeValue . ' | ' . $video->getElementsByTagName( 'desc' )->item(0)->nodeValue . "\r\n";
			$indesign_videos .=  "Video " . ( $key + 1 ) . ": " . $video->getElementsByTagName( "desc" )->item(0)->nodeValue . ". View supplemental video at https://doi.org/10.12945/" . self::doi("alias") . "." . $id_prefix . "." . substr( $video_id, $id_number_limit ) . ".\r\n";
		}
		if ( $type == 'list') {
			return $video_list;
		}
		if ( $type == 'indesign_videos') {
			return $indesign_videos;
		}
		return $output;
	}
	public function proof_email( $type = '' ) {
		$bcc = '?';
		if ( self::journal_title('title') == 'AORTA Journal' ) {
			$bcc = '?bcc=bulat.ziganshin@yale.edu&';
		}
		if ( self::journal_title('title') == 'Journal of Structural Heart Disease' ) {
			$bcc = '?bcc=zhijazi@me.com&ziyad_hijazi@rush.edu&';
		}
		$content_screen = "
<p>Dear " . self::journal_title('title') . " Author:</p>
<p>The page proof of your article (#" . self::article_id() . "), which is scheduled for publication in " . self::journal_title() . ", is now available as a PDF for you to review and annotate (if necessary). Your article has been copyedited for grammar and spelling and for " . self::journal_title('title') . " style. This is the only set of proofs you will receive before your article is published.</p>
<p>You may download your PDF at the following location:</p>
<p><a href='" . self::proof_url() . "'>" . self::proof_url() . "</a></p>

  NOTE: You will only be able to annotate the file using Acrobat Reader 10.1.2 or later. The latest version can be downloaded free of charge at the following address: <a href='http://www.adobe.com/products/acrobat/readstep2.html'>http://www.adobe.com/products/acrobat/readstep2.html</a></p>
<p>After downloading the PDF proof of your manuscript, please follow these steps:</p>
<ul>
  <li>Review carefully the list of questions (author queries) that have arisen during preparation of your manuscript for publication and prepare responses to these queries. The queries are listed in sequential order, the corresponding numbers can be found in the margin close to the text that the query is referring to.</li>
  <li>Please check this manuscript proof thoroughly and compare it against the original submission to ensure accuracy.</li>
  <li>Double-check all drug dosages. Be aware that disk file conversions can introduce errors. The accuracy of all dosages is your responsibility.</li>
  <li>Please check all figure and tables with the corresponding legends to ensure accuracy.</li>
  <li>If you are happy with the proof as it currently stands, please email us (reply to this message) to confirm this and include responses to the author queries.</li>
  <li>If you have identified an error or any additional edits that need to be made within the proof of your manuscript, please use one of the following options to communicate those edits to us (please remember to include responses to the author queries as well):
	<ul>
	  <li>Option 1: Use the Adobe Reader annotations and markup tools to edit the PDF file and include all the edits and changes that need to be made within the manuscript (to read more about Adobe Reader annotations and markup tools click here).</li>
	  <li>Option 2: Include a list of requested changed in an email message to us (<a href='mailto:jshroyer@scienceinternational.org'>jshroyer@scienceinternational.org</a>). Please be as specific as possible. Include the page and line number to specify the exact location where a change is requested.</li>
	</ul>
  </li>
</ul>
<p><strong>We kindly ask you to respond to this message within 48 hours of receipt.</strong></p>
<p>Please note that we will not be able to proceed with manuscript publication until the author queries have been addressed.</p>
<p>Legal forms:</p>
<p>If any permissions for republished material are outstanding, please return them with your page proofs.</p>
<p>If you experience any technical difficulties accessing the file or submitting a response, please contact Jonathan Shroyer at <a href='mailto:jshroyer@scienceinternational.org'>jshroyer@scienceinternational.org</a>.</p>
<p>Thank you.</p>";
	$subject = str_replace( " ", "%20", self::journal_title() . " [MS #" . self::article_id() . "] — PDF Proof" );
	if ( self::jats_xml() ) {
		$email = '<a href="mailto:' . self::corresponding_author("email") . $cc . $bcc . 'subject=' . $subject . '">Send Email</a><br /><br />';
	} else {
		$email = '<a href="mailto:' . self::corresponding_author("email") . $cc . $bcc . 'subject=' . $subject . '">Send Email</a><br /><br />';
	}
	$email .= $content_screen;

	return $email;
	}

	public function proof_email_no_response( $type = '' ) {
		$cc = '?';
		if ( self::jats_xml() ) {
			if ( self::authors('emails') !== '' ) {
				$cc = '?cc=' . self::authors('emails');
			}
		} else {
			if ( self::author_emails() !== '' ) {
				$cc = '?cc=' . self::author_emails();
			}
		}
		$bcc = '';
		if ( self::journal_title('title') == 'AORTA Journal' ) {
			$bcc = '';
		}
		if ( self::journal_title('title') == 'Journal of Structural Heart Disease' ) {
			$bcc = '&bcc=zhijazi@me.com, ziyad_hijazi@rush.edu&';
		}
		if ( self::jats_xml() ) {
			$lastname = self::authors('corresp_lastname');
		} else {
			$lastname = self::corresponding_author('full_name');
		}

		date_default_timezone_set('America/Detroit');
		// 24-hour format of an hour without leading zeros (0 through 23)
		$Hour = date('G');

		if ( $Hour >= 5 && $Hour <= 11 ) {
		    $welcome = "Good Morning";
		} else if ( $Hour >= 12 && $Hour <= 18 ) {
		    $welcome = "Good Afternoon";
		} else if ( $Hour >= 19 || $Hour <= 4 ) {
		    $welcome = "Good Evening";
		}

		$content_screen = "
<p>" . $welcome . " Dr. " . $lastname . ",</p>
<p>We sent a proof of your article for " . self::journal_title() . " several days ago and never received a response. We are resending it again to all authors listed which provided an email address. Please provide a corrected proof back to us within 3 days.</p>
<p>Thank you.</p>
<p>-----------</p>
<p>Dear " . self::journal_title('title') . " Author:</p>
<p>The page proof of your article (#" . self::article_id() . "), which is scheduled for publication in " . self::journal_title() . ", is now available as a PDF for you to review and annotate (if necessary). Your article has been copyedited for grammar and spelling and for " . self::journal_title('title') . " style. This is the only set of proofs you will receive before your article is published.</p>
<p>You may download your PDF at the following location:</p>
<p><a href='" . self::proof_url() . "'>" . self::proof_url() . "</a></p>

  NOTE: You will only be able to annotate the file using Acrobat Reader 10.1.2 or later. The latest version can be downloaded free of charge at the following address: <a href='http://www.adobe.com/products/acrobat/readstep2.html'>http://www.adobe.com/products/acrobat/readstep2.html</a></p>
<p>After downloading the PDF proof of your manuscript, please follow these steps:</p>
<ul>
  <li>Review carefully the list of questions (author queries) that have arisen during preparation of your manuscript for publication and prepare responses to these queries. The queries are listed in sequential order, the corresponding numbers can be found in the margin close to the text that the query is referring to.</li>
  <li>Please check this manuscript proof thoroughly and compare it against the original submission to ensure accuracy.</li>
  <li>Double-check all drug dosages. Be aware that disk file conversions can introduce errors. The accuracy of all dosages is your responsibility.</li>
  <li>Please check all figure and tables with the corresponding legends to ensure accuracy.</li>
  <li>If you are happy with the proof as it currently stands, please email us (reply to this message) to confirm this and include responses to the author queries.</li>
  <li>If you have identified an error or any additional edits that need to be made within the proof of your manuscript, please use one of the following options to communicate those edits to us (please remember to include responses to the author queries as well):
	<ul>
	  <li>Option 1: Use the Adobe Reader annotations and markup tools to edit the PDF file and include all the edits and changes that need to be made within the manuscript (to read more about Adobe Reader annotations and markup tools click here).</li>
	  <li>Option 2: Include a list of requested changed in an email message to us (<a href='mailto:jshroyer@scienceinternational.org'>jshroyer@scienceinternational.org</a>). Please be as specific as possible. Include the page and line number to specify the exact location where a change is requested.</li>
	</ul>
  </li>
</ul>
<p><strong>We kindly ask you to respond to this message within 48 hours of receipt.</strong></p>
<p>Please note that we will not be able to proceed with manuscript publication until the author queries have been addressed.</p>
<p>Legal forms:</p>
<p>If any permissions for republished material are outstanding, please return them with your page proofs.</p>
<p>If you experience any technical difficulties accessing the file or submitting a response, please contact Jonathan Shroyer at   <a href='mailto:jshroyer@scienceinternational.org'> jshroyer@scienceinternational.org</a>.</p>
<p>Thank you.</p>";
	$subject = str_replace( " ", "%20", self::journal_title() . " [MS #" . self::article_id() . "] — PDF Proof" );
	if ( self::jats_xml() ) {
		$email = '<a href="mailto:' . self::authors("corresp_email") . $cc . $bcc . '&subject=' . $subject . '">Send Email</a><br /><br />';
	} else {
		$email = '<a href="mailto:' . self::corresponding_author("email") . $cc . $bcc . '&subject=' . $subject . '">Send Email</a><br /><br />';
	}
	$email .= $content_screen;

	return $email;
	}

function published_email( $type = '' ) {
	$cc = '?';
	if ( self::jats_xml() ) {
		if ( self::authors('emails') !== '' ) {
			$cc = '?cc=' . self::authors('emails');
		}
	} else {
		if ( self::author_emails() !== '' ) {
			$cc = '?cc=' . self::author_emails();
		}
	}
	$bcc = '';
	if ( self::journal_title('title') == 'AORTA Journal' ) {
		$bcc = '';
	}
	if ( self::journal_title('title') == 'Journal of Structural Heart Disease' ) {
		$bcc = '&bcc=zhijazi@me.com, ziyad_hijazi@rush.edu&';
	}
	if ( self::jats_xml() ) {
		$lastname = self::authors('corresp_lastname');
	} else {
		$lastname = self::corresponding_author('full_name');
	}

	date_default_timezone_set('America/Detroit');
	// 24-hour format of an hour without leading zeros (0 through 23)
	$Hour = date('G');

	if ( $Hour >= 5 && $Hour <= 11 ) {
		$welcome = "Good Morning";
	} else if ( $Hour >= 12 && $Hour <= 18 ) {
		$welcome = "Good Afternoon";
	} else if ( $Hour >= 19 || $Hour <= 4 ) {
		$welcome = "Good Evening";
	}

	$content_screen = "
	<p>" . $welcome . " Dr. " . $lastname . ",</p>
	<p>Your article &ldquo;<strong>" . self::article_title() . "</strong>&rdquo; has just been published in Volume " . self::volume() . ", Issue " . self::issue() . " of " . self::journal_title('title') . " and is available online at the " . self::journal_title('title') . " website:</p>
	<p><a href='" . self::article_url() . "'>" . self::article_url() . "</a></p>
	<p>" . self::journal_title('title') . " is an Open Access journal, therefore your manuscript is fully and freely accessible to any user.</p>
	<p>Please cite this manuscript as:</p>
	<p><strong>" . self::authors('cite_names') . ". " . self::article_title() . ". " . self::journal_title('cite') . ". " . self::publish_date('year') . ";" . self::volume() . "(" . self::issue() . "):" . self::pages('range') . ". DOI: <a href=\"" . self::doi() . "\">" .  self::doi() . "</a></strong></p>
	<p>The final PDF with high-resolution images is available at the following address:</p>
	<p><a href=\"" . self::pdf_path() . "\">" . self::pdf_path() . "</a></p>
	<p>You can also access the mobile version of this issue of " . self::journal_title('title') . " by following the link below. This version is convenient for accessing the journal from a mobile device (tablet, smartphone, etc.).</p>
	<p><a href=\"" . self::flipbook_path() . "\">" . self::flipbook_path() . "</a></p>
	<p>We encourage you to forward this email to your co-authors and interested colleagues, and mention your article and its DOI on your website or your social media profiles (please note that if the DOI website link is not active yet, it will be within 10 business days).</p>
	<p>Thank you for publishing in " . self::journal_title('title') . ". We appreciate your support and important contribution to the scientific literature. We look forward to collaborating with you and members of your research team in the future. </p>
	<p>Best Regards, </p>
	<p>Ziyad M. Hijazi, MD<br>
	Editor-in-Chief<br>
	Journal of Structural Heart Disease<br>
	Fax: +1 203 785 3346<br>
	Email: <a href=\"mailto:" . self::identity('email') . "\">" . self::identity('email') . "</a><br>
	Web: <a href=\"" . self::identity('url') . "\">" . self::identity('url') . "</a></p>
	<p><em>***If for some reason the links provided in this message do not work by clicking on them, please copy and paste them into your Internet browser</em></p>";
	$subject = str_replace( " ", "%20", "Congratulations: your manuscript in " . self::journal_title() . " has been published " . " (" . self::doi() . ")" );
	if ( self::jats_xml() ) {
		$email = '<a href="mailto:' . self::authors("corresp_email") . $cc . $bcc . '&subject=' . $subject . '">Send Email</a><br /><br />';
	} else {
		$email = '<a href="mailto:' . self::corresponding_author("email") . $cc . $bcc . '&subject=' . $subject . '">Send Email</a><br /><br />';
	}

	$email .= $content_screen;

	return $email;
}

}
