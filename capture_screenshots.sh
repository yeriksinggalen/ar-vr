#!/bin/zsh

OUT_DIR="/Volumes/Data/KARYA INOVASI/SC AR&VR"
mkdir -p "$OUT_DIR"

# array of "url filename"
set -A pages \
  "http://127.0.0.1:8002/ visitor_home.png" \
  "http://127.0.0.1:8002/destinations visitor_browse_destinations.png" \
  "http://127.0.0.1:8002/destinations/sample-panorama visitor_panorama.png" \
  "http://127.0.0.1:8002/destinations/sample-3d visitor_3d_model.png" \
  "http://127.0.0.1:8002/booking/sample visitor_booking.png" \
  "http://127.0.0.1:8002/chatbot visitor_chatbot.png" \
  "http://127.0.0.1:8002/admin admin_dashboard.png" \
  "http://127.0.0.1:8002/admin/content admin_manage_content.png" \
  "http://127.0.0.1:8002/analytics admin_analytics.png" \
  "http://127.0.0.1:8002/admin/upload admin_upload_media.png"

for entry in "${pages[@]}"; do
  set -- $entry
  url=$1
  file=$2
  echo "Capturing $url -> $OUT_DIR/$file"
  /Applications/Google\ Chrome.app/Contents/MacOS/Google\ Chrome \
    --headless \
    --disable-gpu \
    --no-sandbox \
    --window-size=1280,2000 \
    --screenshot="$OUT_DIR/$file" \
    "$url"
  if [[ $? -ne 0 ]]; then
    echo "Failed to capture $url"
  fi
done
