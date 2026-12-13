<?php
namespace TrxWcext\Core\Utils;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * File system utilities.
 *
 * Utilities for manipulation with files
 *
 * @since 1.0
 */
class Files {

	/**
	 * Return path or url to the file/folder in the child or parent theme
	 *
	 * Check if file/folder present in the child theme and return path (url) to it.
	 * Else - return path (url) to file in the main theme dir (if present).
	 * Else - return path (url) to file in the plugin dir.
	 *
	 * @param (string) file - relative path to the file in the plugin directory
	 * @param (boolean) return_url - if true - URL is returned, else - local path
	 * 
	 * @return (string) return_dir - path or URL to the file
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function get_file_dir( $file, $return_url = false ) {
		if ( $file[0] == '/' ) $file = substr( $file, 1 );
		$theme_dir = get_template_directory() . '/' . TRX_WCEXT_BASE . '/';
		$theme_url = get_template_directory_uri() . '/' . TRX_WCEXT_BASE . '/';
		$child_dir = get_stylesheet_directory() . '/' . TRX_WCEXT_BASE . '/';
		$child_url = get_stylesheet_directory_uri() . '/' . TRX_WCEXT_BASE . '/';
		$dir = '';
		if ( $theme_dir != $child_dir && file_exists( "{$child_dir}{$file}" ) ) {
			$dir = sprintf( '%1$s%2$s', $return_url ? $child_url : $child_dir, $file );
		} else if ( file_exists( "{$theme_dir}{$file}" ) ) {
			$dir = sprintf( '%1$s%2$s', $return_url ? $theme_url : $theme_dir, $file );
		} else if ( file_exists( sprintf( '%1$s%2$s', TRX_WCEXT_DIR, $file ) ) ) {
			$dir = sprintf( '%1$s%2$s', $return_url ? TRX_WCEXT_URL : TRX_WCEXT_DIR, $file );
		}
		return apply_filters( $return_url ? 'trx_wcext_filter/get_file_url' : 'trx_wcext_filter/get_file_dir', $dir, $file );
	}


	/**
	 * Return url to the file/folder in the child or parent theme
	 *
	 * Check if file/folder present in the child theme and return url.
	 * Else - return url to file in the main theme dir (if present).
	 * Else - return url to file in the plugin dir.
	 *
	 * @param (string) file - relative path to the file in the plugin directory
	 * 
	 * @return (string) return_url - URL to the file
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function get_file_url( $file ) {
		return $this->get_file_dir( $file, true );
	}


	/**
	 * Return file extension
	 *
	 * Return file extension from full name/path
	 *
	 * @param (string) file - path to the file
	 * 
	 * @return (string) ext - extension of the file (if present) or empty string
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function get_file_ext( $file ) {
		if ( strpos( $file, '?' ) !== false ) {
			$file = substr( $file, 0, strpos( $file, '?' ) );
		}
		$ext = pathinfo( $file, PATHINFO_EXTENSION );
		return empty( $ext ) ? '' : $ext;
	}


	/**
	 * Return file name
	 *
	 * Return file name from full name/path
	 *
	 * @param (string) file - path to the file
	 * @param (boolean) without_ext - return a file name without extension
	 * 
	 * @return (string) name - name of the file (if present) or empty string
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function get_file_name( $file, $without_ext = true ) {
		if ( strpos( $file, '?' ) !== false ) {
			$file = substr( $file, 0, strpos( $file, '?' ) );
		}
		$parts = pathinfo( $file );
		return ! empty( $parts['filename'] ) && $without_ext ? $parts['filename'] : $parts['basename'];
	}


	/**
	 * Return folder path (or url) in the child theme (if present) or in the main theme
	 * 
	 * @param string $folder	Folder name (or path relative to the theme folder)
	 * @param bool $return_url	Return URL (true) or path (false)
	 * 
	 * @return string			Folder path (or url)
	 */
	function get_folder_dir( $folder, $return_url = false ) {
		if ( $folder[0] == '/' ) {
			$folder = substr( $folder, 1 );
		}
		$theme_dir = get_template_directory() . '/' . TRX_WCEXT_BASE . '/';
		$theme_url = get_template_directory_uri() . '/' . TRX_WCEXT_BASE . '/';
		$child_dir = get_stylesheet_directory() . '/' . TRX_WCEXT_BASE . '/';
		$child_url = get_stylesheet_directory_uri() . '/' . TRX_WCEXT_BASE . '/';
		$dir = '';
		if ( $theme_dir != $child_dir && is_dir( $child_dir . $folder ) ) {
			$dir = ( $return_url ? $child_url : $child_dir ) . $folder;
		} else if ( is_dir( $theme_dir . $folder ) ) {
			$dir = ( $return_url ? $theme_url : $theme_dir ) . $folder;
		} else if ( is_dir( TRX_WCEXT_DIR . $folder ) ) {
			$dir = ( $return_url ? TRX_WCEXT_URL : TRX_WCEXT_DIR ) . $folder;
		}
		return apply_filters( 'trx_wcext_filter/get_folder_dir', $dir, $folder, $return_url );
	}

	/**
	 * Return folder url in the child theme (if present) or in the main theme
	 * 
	 * @param string $folder	Folder name (or path relative to the theme folder)
	 * 
	 * @return string			Folder url
	 */
	function get_folder_url( $folder ) {
		return $this->get_folder_dir( $folder, true );
	}


	/**
	 * Return a content of the specified SVG-file
	 *
	 * @param string $svg  URL/path of the SVG-file
	 * 
	 * @return string      A content of the file
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function get_svg_from_file( $svg ) {
		if ( \TrxWcext\Plugin::instance()->html->is_url( $svg ) && ! \TrxWcext\Plugin::instance()->html->is_external_url( $svg ) ) {
			$svg_path = \TrxWcext\Plugin::instance()->html->url_to_local_path( $svg );
			if ( ! empty( $svg_path ) ) $svg = $svg_path;
		}
		$content = $this->fgc( $svg );
		preg_match( "#<\s*?svg\b[^>]*>(.*?)</svg\b[^>]*>#is", $content, $matches );
		return ! empty( $matches[0] )
					? str_replace( array( "\r", "\n" ), array( '', ' ' ), $matches[0] )
					: '';
	}


	/**
	 * Put data to the file
	 *
	 * Save data to the specified file (overwrite file or append data to the end of the file)
	 *
	 * @param (string) file - path to the file
	 * @param (string) data - data to save
	 * @param (int) flag - an operation type: 0 - overwrite, FILE_APPEND - append data
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function fpc( $file, $data, $flag = 0 ) {
		if ( ! empty( $file ) ) {
			$file = $this->prepare_path( $file );
			return file_put_contents( $file, $data, $flag );
		}
		return false;
	}


	/**
	 * Get data from the file
	 *
	 * Return content of the specified file as string
	 *
	 * @param (string) file - path to the file
	 * @param (boolean) unpack - unpack data if a file is an archive
	 * 
	 * @return (string) content - a file content as a string
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function fgc( $file, $unpack = false ) {
		$tmp_cont = '';
		if ( $this->is_url( $file ) ) { //&& ! $allow_url_fopen 
			$tmp_cont = $this->remote_get( $file );
		} else {
			$file = $this->prepare_path( $file );
			if ( file_exists( $file ) ) {
				$tmp_cont = file_get_contents( $file );
			}
		}
		if ( ! empty( $tmp_cont ) && $unpack && $this->get_file_ext( $file ) == 'zip' ) {
			$tmp_name = 'tmp-' . wp_rand() . '.zip';
			$tmp = wp_upload_bits( $tmp_name, null, $tmp_cont );
			if ( $tmp['error'] ) {
				$tmp_cont = '';
			} else {
				$this->unpack_archive( $tmp['file'], dirname( $tmp['file'] ) );
				$file_name = trailingslashit( dirname( $tmp['file'] ) ) . basename( $file, '.zip' ) . '.txt';
				$tmp_cont = $this->fgc( $file_name );
				wp_delete_file( $tmp['file'] );
				wp_delete_file( $file_name );
			}
		}
		return $tmp_cont;
	}


	/**
	 * Get array of rows from the file
	 *
	 * Return content of the specified file as array of rows
	 *
	 * @param (string) file - path to the file
	 * 
	 * @return (string) content - a file content as an array
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function fga( $file ) {
		$file = $this->prepare_path( $file );
		if ( file_exists( $file ) ) {
			return file( $file );
		}
		return array();
	}


	/**
	 * Replace '\' with '/' in the file/folder path
	 * 
	 * @param string $name		File/folder path
	 * 
	 * @return string			Safe path
	 */
	function prepare_path( $name ) {
		return str_replace( '\\', defined( 'DIRECTORY_SEPARATOR' ) ? DIRECTORY_SEPARATOR : '/', trim( $name ) );
	}


	/**
	 * Remove unsafe characters from file/folder path
	 *
	 * Return a file path (url) without dangerous characters
	 *
	 * @param (string) name - path to the file
	 * 
	 * @return (string) name - a cleared file name
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function esc( $name ) {
		return str_replace( array( '\\', '~', '$', ':', ';', '+', '>', '<', '|', '"', "'", '`', "\xFF", "\x0A", "\x0D", '*', '?', '^' ), '/', trim( $name ) );
	}


	/**
	 * Get a file mode
	 *
	 * Return a file mode (file permissions supported by chmod)
	 *
	 * @param (string) filename - path to the file
	 * 
	 * @return (string) val - a file mode
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function getmod( $filename ) {
		$val = 0;
		$perms = fileperms( $filename );
		// Owner; User
		$val += ( ( $perms & 0x0100 ) ? 0x0100 : 0x0000 ); //Read
		$val += ( ( $perms & 0x0080 ) ? 0x0080 : 0x0000 ); //Write
		$val += ( ( $perms & 0x0040 ) ? 0x0040 : 0x0000 ); //Execute

		// Group
		$val += ( ( $perms & 0x0020 ) ? 0x0020 : 0x0000 ); //Read
		$val += ( ( $perms & 0x0010 ) ? 0x0010 : 0x0000 ); //Write
		$val += ( ( $perms & 0x0008 ) ? 0x0008 : 0x0000 ); //Execute

		// Global World
		$val += ( ( $perms & 0x0004 ) ? 0x0004 : 0x0000 ); //Read
		$val += ( ( $perms & 0x0002 ) ? 0x0002 : 0x0000 ); //Write
		$val += ( ( $perms & 0x0001 ) ? 0x0001 : 0x0000 ); //Execute

		// Misc
		$val += ( ( $perms & 0x40000 ) ? 0x40000 : 0x0000 ); //temporary file (01000000)
		$val += ( ( $perms & 0x80000 ) ? 0x80000 : 0x0000 ); //compressed file (02000000)
		$val += ( ( $perms & 0x100000 ) ? 0x100000 : 0x0000 ); //sparse file (04000000)
		$val += ( ( $perms & 0x0800 ) ? 0x0800 : 0x0000 ); //Hidden file (setuid bit) (04000)
		$val += ( ( $perms & 0x0400 ) ? 0x0400 : 0x0000 ); //System file (setgid bit) (02000)
		$val += ( ( $perms & 0x0200 ) ? 0x0200 : 0x0000 ); //Archive bit (sticky bit) (01000)

		return $val;
	}




	/**
	 * Get JSON from a remote file url via HTTP (cURL)
	 *
	 * Get JSON from specified url via HTTP (cURL) and return object or null
	 * 
	 * @param (string) url - URL of the file
	 * 
	 * @return (object) data - JSON data from the file
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function retrieve_json( $url ) {
		$data = '';
		$resp = trim( $this->remote_get( $url ) );
		if ( in_array( substr( $resp, 0, 1 ), array( '{', '[' ) ) ) {
			$data = json_decode( $resp, true );
		}
		return $data;
	}


	/**
	 * Delete a folder's tree
	 *
	 * Delete specified folder and it's subfolders
	 * 
	 * @param (string) dir - path to the folder
	 * @param (boolean) delete_root - true, if root folder also must be deleted
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function del_folder( $dir, $delete_root = true ) {
		$files = array();
		$dirs = array();
		$d = opendir( $dir );
		while ( ( $fname = readdir( $d ) ) !== false ) {
			if ( $fname == '.' || $fname == '..' ) {
				continue;
			}
			if ( is_dir( $dir . '/' . $fname ) ) {
				$dirs[] = $fname;
			} else {
				$files[] = $fname;
			}
		}
		closedir( $d );
		for ( $i = 0; $i < count( $files ); $i++ ) {
			wp_delete_file( $dir . '/' . $files[ $i ] );
		}
		for ( $i = 0; $i < count( $dirs ); $i++ ) {
			$this->del_folder( $dir . '/' . $dirs[ $i ] );
		}
		if ( $delete_root ) {
			rmdir( $dir ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir -- removing an empty temp dir already cleared above; WP_Filesystem has no direct equivalent here
		}
	}


	/**
	 * Get files list from the folder
	 *
	 * Get list of the files in the specified folder
	 * 
	 * @param (string) dir - path to the folder
	 * @param (string) relative_dir - (internal) dir to continue scan
	 * @param (array) allow_ext - return only files with specified extensions
	 * 
	 * @return (array) list - array (list) with files
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function scan_folder( $dir, $relative_dir = '', $allow_ext = array() ) {
		$list = array();
		$full_dir = $relative_dir . ( ! empty( $relative_dir ) && ! empty( $dir ) ? '/' : '') . $dir;
		if ( is_dir( $full_dir ) ) {
			$hdir = opendir( $full_dir );
			if ( $hdir ) {
				while ( ( $file = readdir( $hdir ) ) !== false ) {
					$pi = pathinfo( $full_dir . '/' . $file );
					if ( substr( $file, 0, 1) == '.' ) {
						continue;
					}
					if ( is_dir( $full_dir . '/' . $file ) ) {
						$list = array_merge( $list, $this->scan_folder( ( ! empty( $dir ) ? $dir . '/' : '') . $file, $relative_dir, $allow_ext ) );
					} else if ( empty( $allow_ext ) || in_array( $pi['extension'], $allow_ext ) ) {
						$list[] = ( ! empty( $dir ) ? $dir . '/' : '' ) . $file;
					}
				}
				closedir( $hdir );
			}
		}
		return $list;
	}


	/**
	 * Unpack archive
	 *
	 * Unpack archive to the specified folder
	 * 
	 * @param (string) arh_name - path to the archive
	 * @param (string) dest_folder - path to the destination folder
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function unpack_archive( $arh_name, $dest_folder ) {
		if ( class_exists( 'ZipArchive' ) ) {
			$zip = new ZipArchive;
			if ( $zip->open( $arh_name ) === true ) {
				$zip->extractTo( $dest_folder );
				// Restore date of each file
				$numFiles = $zip->numFiles;
				for ( $i=0; $i < $numFiles; $i++ ) {
					$info = $zip->statIndex( $i );
					$file = $dest_folder . '/' . $info['name'];
					if ( file_exists( $file ) || is_dir( $file ) ) {
						touch( $file, $info['mtime'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_touch -- restoring mtimes on files just extracted by ZipArchive; WP_Filesystem cannot set mtime
					}
				}
				$zip->close();
			}
		}
	}


	/**
	 * Pack archive
	 *
	 * Pack files from the specified folder to the archive
	 * 
	 * @param (string) arh_name - path to the archive
	 * @param (string) dest_folder - path to the destination folder
	 * @param (boolean|array) files - array with file paths to put in the archive. If specified - dest_folder is ignored
	 * 
	 * @return (boolean) rez - true if archive created successfully
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function pack_archive( $arh_name, $dest_folder, $files=false ) {
		$rez = false;
		if ( class_exists( 'ZipArchive' ) ) {
			$zip = new ZipArchive;
			if ( $zip->open( $arh_name, ZIPARCHIVE::CREATE ) === true ) {
				if ( is_array( $files) ) {										// Add to archive files from the list
					foreach( $files as $file ) {
						$zip->addFile( $file, str_replace( $dest_folder . '/', '', $file ) );
					}
				} else if ( is_dir( $dest_folder ) ) {							// Add to archive specified folder
					$files = $this->scan_folder( '', $dest_folder );
					foreach( $files as $file ) {
						$zip->addFile( $dest_folder . '/' . $file, $file );
					}
				} else {														// Add to archive single file
					$pi = pathinfo( $dest_folder );
					$zip->addFile( $dest_folder, $pi['basename'] );
				}
				$zip->close();
				$rez = true;
			}
		}
		return $rez;
	}

}
