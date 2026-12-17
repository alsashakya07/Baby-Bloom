# Baby Bloom — Photo Sources

All 20 images are real photos found via image search on 2026-12-17, downloaded,
verified as JPEGs, resized/cropped (products 800×800, hero 1600×800) and visually
checked. No images were AI-generated. No licence was stated in any search result;
these are product/lifestyle photos taken from the source pages listed below —
replace any image if its rights status is a concern.

| # | Product / image | File | Source page URL | Image host |
|---|---|---|---|---|
| 1 | Soft Cotton Baby Romper Set | products/soft-cotton-baby-romper-set.jpg | https://shopee.vn/Phiên-Bản-Hàn-Quốc-Mùa-Hè-Không-Tay-Sơ-Sinh-Áo-Liền-Quần-Mỏng-Phong-Cách-Cho-Bé-Ren-Áo-Liền-Quần-Bé-Gái-Thỏ-Thêu-Áo-Liền-Quần-ZVC9-i.450701658.55257505164 | down-vn.img.susercontent.com |
| 2 | Baby Winter Fleece Jacket | products/baby-winter-fleece-jacket.jpg | https://lhoperations.com/?l=69177414 | m.media-amazon.com |
| 3 | Newborn Baby Sleep Suit (Pack of 3) | products/newborn-baby-sleep-suit-pack-of-3.jpg | https://www.faire.com/discover/finn | cdn.faire.com |
| 4 | Baby Cotton Onesie - 5 Pack | products/baby-cotton-onesie-5-pack.jpg | (no source page returned by search) | images.rawpixel.com (EXIF: © Rawpixel Ltd.) |
| 5 | Wooden Rattle & Teether Set | products/wooden-rattle-teether-set.jpg | https://reach.dog/shop/brefined/products/beech-rattle-baby-teeth-toy | cdn.shopify.com |
| 6 | Soft Plush Teddy Bear 40cm | products/soft-plush-teddy-bear-40cm.jpg | https://littleberrybutton.co.uk/shop-all/play | images.squarespace-cdn.com |
| 7 | Musical Baby Mobile | products/musical-baby-mobile.jpg | https://www.flybyfly.com.au/ | flybyfly.com.au (Shopify CDN) |
| 8 | Stacking Rings Toy | products/stacking-rings-toy.jpg | https://www.desertcart.id/brand/infunbebe | m.media-amazon.com |
| 9 | Anti-Colic Baby Feeding Bottle 240ml | products/anti-colic-baby-feeding-bottle-240ml.jpg | (no source page returned by search) | img06.weeecdn.com |
| 10 | Silicone Baby Bib Set (Pack of 4) | products/silicone-baby-bib-set-pack-of-4.jpg | https://mushie.com/products/silicone-baby-bib | mushie.com (Shopify CDN) |
| 11 | Baby Feeding Bowl & Spoon Set | products/baby-feeding-bowl-spoon-set.jpg | https://www.homemate.com.mt/product/baby-silicone-bowl-with-spoon-5-assorted-colours | homemate.com.mt |
| 12 | Baby Gentle Lotion 200ml | products/baby-gentle-lotion-200ml.jpg | https://dev-pharmacy.apollopharmacy.in/shop-by-brand/johnson-johnson | m237.apollo247.com |
| 13 | Baby Massage Oil 100ml | products/baby-massage-oil-100ml.jpg | https://www.mall.cz/i/138464817/2000/2000 | www.mall.cz |
| 14 | Baby Soap Bar - Gentle (Pack of 3) | products/baby-soap-bar-gentle-pack-of-3.jpg | (no source page returned by search) | down-tw.img.susercontent.com |
| 15 | Baby Diapers Medium - 40 Pack | products/baby-diapers-medium-40-pack.jpg | https://parenting.firstcry.ae/articles/20-exclusive-newborn-baby-gift-ideas/ | cdn.cdnparenting.com |
| 16 | Baby Wet Wipes - 80 Sheets (Pack of 3) | products/baby-wet-wipes-80-sheets-pack-of-3.jpg | (no source page returned by search) | down-th.img.susercontent.com |
| 17 | Baby Carry Cot / Bassinet | products/baby-carry-cot-bassinet.jpg | https://www.desertcart.nz/products/603818922-kidcouno-carry-cot-portable-baby-bassinet-for-newborns-infants-toddlers-travel-bed-for-babies-compatible-with-uno-stroller-khaki-twill | m.media-amazon.com |
| 18 | Baby Blanket - Soft Fleece | products/baby-blanket-soft-fleece.jpg | https://www.kilimall.co.ke/listing/1001653618-Super-Soft-Baby-Shawl-Blanket | img.kilimall.com |
| 19 | Baby Bath Tub with Support | products/baby-bath-tub-with-support.jpg | https://www.samueljohnston.com/collections/bath-time-hygiene | samueljohnston.com (Shopify CDN) |
| — | Hero banner | banners/hero.jpg | https://parenthood.my/parenting/when-do-babies-start-smiling-2/ | parenthood.my |

## Notes

- ProductSeeder.php now seeds each product image as `products/<slug>.jpg`
  (the slug Laravel's `Str::slug()` generates from the product name), replacing
  the old `products/placeholder-N.jpg` paths.
- DatabaseSeeder.php hero path is unchanged: `banners/hero.jpg`.
- The lotion photo was replaced on 2026-12-17: it now shows a Johnson's baby
  lotion bottle clearly labelled 200 ml, matching the seeded product.
- The massage-oil photo was replaced on 2026-12-17: it now shows a Mustela
  baby massage oil bottle clearly labelled 100 ml. It is still a branded
  bottle, like the other real product photos.
- The hero source was 856×700px, upscaled to 1600×800; it is slightly soft but
  usable, with clean space on the left for banner text.
