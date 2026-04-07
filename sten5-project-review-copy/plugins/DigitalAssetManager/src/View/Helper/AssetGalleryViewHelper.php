<?php
// 🍋 Improved AssetGalleryViewHelper with Gallery Block Fade during Filter!

// And 🛠️ Dynamic FileBrowser Modal Launcher system!

declare(strict_types=1);

namespace DigitalAssetManager\View\Helper;

use Cake\View\Helper;
use Cake\Utility\Text;

class AssetGalleryViewHelper extends Helper
{
    protected array $_defaultConfig = [];

    public function render(array $assets, string $attachModel = '', int $attachForeignKey = 0): string
    {
        if (empty($assets)) {
            return '<div class="alert alert-info">No assets found.</div>';
        }

        $output = '<style>
        .asset-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            transition: all 0.3s ease-in-out;
        }
        .asset-card img {
            transition: transform 0.3s ease-in-out;
        }
        .asset-card:hover img {
            transform: scale(1.03);
        }
        .badge-asset-type {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(0,0,0,0.6);
            color: #fff;
            font-size: 0.7rem;
            padding: 0.25em 0.5em;
            border-radius: 0.25rem;
        }
        .filter-bar {
            margin-bottom: 1rem;
        }
        .filter-btn.active {
            background-color: #0d6efd;
            color: #fff;
            border-color: #0d6efd;
        }
        .asset-item {
            transition: all 0.3s ease-in-out;
        }
        #filter-spinner {
            display: none;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 9999;
        }
        .asset-gallery {
            transition: opacity 0.4s ease;
        }
        .modal.fade .modal-dialog {
            transition: transform 0.3s ease-out;
            transform: translateY(-50px);
        }
        .modal.show .modal-dialog {
            transform: translateY(0);
        }
        </style>';

        // // Modal Structure
        // $output .= '<div class="modal fade" id="fileBrowserModal" tabindex="-1" aria-labelledby="fileBrowserModalLabel" aria-hidden="true">';
        $output .= '  <div class="modal-dialog modal-xl">';
        $output .= '    <div class="modal-content">';
        $output .= '      <div class="modal-header">';
        $output .= '        <h5 class="modal-title" id="fileBrowserModalLabel">Select Asset</h5>';
        $output .= '        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        $output .= '      </div>';
        $output .= '      <div class="modal-body">';

        // Filter Bar and Spinner
        $output .= '<div class="position-relative">';
        $output .= '<div class="filter-bar">';
        $output .= '  <button class="btn btn-sm btn-outline-primary me-1 filter-btn active" data-filter="all">All</button>';
        $output .= '  <button class="btn btn-sm btn-outline-primary me-1 filter-btn" data-filter="image">Images</button>';
        $output .= '  <button class="btn btn-sm btn-outline-primary me-1 filter-btn" data-filter="audio">Audio</button>';
        $output .= '  <button class="btn btn-sm btn-outline-primary me-1 filter-btn" data-filter="video">Video</button>';
        $output .= '</div>';
        $output .= '<div id="filter-spinner"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
        $output .= '</div>';

        $output .= '<div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 asset-gallery">';

        foreach ($assets as $asset) {
            $media = $asset->media_asset ?? null;
            $thumbUrl = h($media->thumbnail_path ?? $media->path ?? '');
            $filename = h($media->filename ?? 'Unknown File');
            $id = (int)$asset->id;
            $typeBadge = '';
            $typeClass = '';

            if (!empty($asset->asset_type_id)) {
                if ($asset->asset_type_id == 6) {
                    $typeBadge = '<span class="badge-asset-type">Image</span>';
                    $typeClass = 'filter-image';
                } elseif ($asset->asset_type_id == 4) {
                    $typeBadge = '<span class="badge-asset-type">Audio</span>';
                    $typeClass = 'filter-audio';
                } elseif ($asset->asset_type_id == 5) {
                    $typeBadge = '<span class="badge-asset-type">Video</span>';
                    $typeClass = 'filter-video';
                }
            }

            $output .= '<div class="col asset-item ' . $typeClass . '">';
            $output .= '  <div class="card h-100 shadow-sm border-0 position-relative asset-card">';

            if (!empty($thumbUrl)) {
                $output .= '    ' . $typeBadge;
                $output .= '    <img src="/files/' . $thumbUrl . '" class="card-img-top img-fluid rounded-top" alt="' . $filename . '" style="object-fit: cover; height: 200px;">';
            }

            $output .= '    <div class="card-body p-2">';
            $output .= '      <h6 class="card-title text-truncate" title="' . $filename . '">' . Text::truncate($filename, 40) . '</h6>';
            $output .= '    </div>';

            $output .= '    <div class="card-footer bg-light p-2 text-center">';
            $output .= '      <button class="btn btn-primary btn-sm w-100 attach-asset-button"';
            $output .= ' data-asset-id="' . $id . '"';
            if (!empty($attachModel)) {
                $output .= ' data-attach-model="' . h($attachModel) . '"';
            }
            if (!empty($attachForeignKey)) {
                $output .= ' data-attach-foreign-key="' . $attachForeignKey . '"';
            }
            if (!empty($attachTable)) {
                $output .= ' data-attach-table="' . $attachTable . '"';
            }
            $output .= '>Attach</button>';
            $output .= '    </div>';

            $output .= '  </div>';
            $output .= '</div>';
        }

        $output .= '</div>'; // end row

        $output .= '      </div>'; // modal-body
        $output .= '    </div>'; // modal-content
        $output .= '  </div>'; // modal-dialog
        // $output .= '</div>'; // modal

        // JS to handle filtering + modal launching
        $output .= '<script>
        $(document).ready(function() {
          $(".filter-btn").click(function() {
            $(".filter-btn").removeClass("active");
            $(this).addClass("active");
            var filter = $(this).data("filter");
            $("#filter-spinner").fadeIn(200);
            $(".asset-gallery").css("opacity", "0.5");

            setTimeout(function() {
              if (filter === "all") {
                $(".asset-item").show();
              } else {
                $(".asset-item").hide();
                $(".filter-" + filter).show();
              }
              $("#filter-spinner").fadeOut(200);
              $(".asset-gallery").css("opacity", "1");
            }, 300);
          });
          // $(document).on("click", ".launch-filebrowser", function (e) {
          //     e.preventDefault();
          //     var target = $(this).data("target") || "#fileBrowserModal";
          //     var modalElement = document.querySelector(target);

          //     if (modalElement && modalElement.classList.contains("modal")) {
          //       var modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
          //       modalInstance.show();
          //     } else {
          //       console.error("Modal not found or invalid:", target);
          //     }
          //   });
        });
        </script>';

        return $output;
    }
}
