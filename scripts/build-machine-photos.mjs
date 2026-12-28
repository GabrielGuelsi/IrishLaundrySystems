// Machine photos carry different amounts of blank margin, so machines shown side by side came out
// in different sizes. This writes a copy of each one cropped to the machine itself.
// Output: public/images/_t/<original path>.webp — used through App\Support\MachinePhoto.
//
// Run after adding or replacing a machine photo (sharp is not a project dependency):
//   npm i --no-save sharp && node scripts/build-machine-photos.mjs
import sharp from 'sharp';
import fs from 'fs';
import path from 'path';

const PUBLIC = path.resolve(import.meta.dirname, '..', 'public');
const CARDS = path.resolve(import.meta.dirname, '..', 'app', 'Support', 'EquipmentCards.php');

// The product cards (every photo named in EquipmentCards; ironers all share one shape and stay as they are)...
const src = fs.readFileSync(CARDS, 'utf8');
const folders = [...src.matchAll(/'(\/images\/pages\/[^']+\/)'/g)].map((m) => m[1]);
const refs = new Set();
for (const m of src.matchAll(/'([^']+\.(?:webp|jpe?g|png))'/gi)) {
    const name = decodeURIComponent(m[1]);
    for (const ref of name.startsWith('/') ? [name] : folders.map((d) => d + name)) {
        if (!/\/(ironers|logo)\//.test(ref)) refs.add(ref);
    }
}
for (const f of fs.readdirSync(path.join(PUBLIC, 'images/pages/finishing-equipment'))) {
    if (/^F[A-Z]+\d*.*\.jpe?g$/.test(f)) refs.add('/images/pages/finishing-equipment/' + f);
}
// ...and the machines in the other side-by-side rows.
for (const ref of [
    'accessories/dispenseringreycabinet.webp',
    'accessories/line6000-detergents.webp',
    'barrier-washers/line6000-barrier-washer.webp',
    'commercial-washers/WH6-27.webp',
    'commercial-washers/WS6 — Line 6000 High-Spin Washer.jpg',
    'commercial-washers/commercialwasher.webp',
    'dryers/TD6-14.webp',
    'dryers/TD6-14.jpg',
    'dryers/Tumble-dryers_Heat-Pump_1-2.PNG',
    'dryers/Tumble-dryers_Heat-Pump_1-1.webp',
    'dryers/line6000-tumble-dryer.webp',
    'dryers/myprotumbledryer.jpg',
    'drying-cabinets/DC6-4.jpg',
    'drying-cabinets/Drying Cabinets - Heat Pump 1LZS03.jpg',
    'drying-cabinets/Drying Cabinets - Heat PumpDC6-15WW.jpg',
    'drying-cabinets/Drying-cabinets_image.webp',
    'drying-cabinets/Standard Drying CabinetsDC6-14.jpg',
    'ironers/IB623_FRONT_NEW.jpg',
    'ironers/bed-230-ib623.jpg',
    'ironers/FFT6-WC.jpg',
    'ironers/FIT2B.jpg',
    'ironers/FPM-WC.jpg',
    'ironers/finishing-fit1.jpg',
    'ironers/flatwork-iv64821ffs.jpg',
    'ironers/roller-ic63316.jpg',
    'semi-professional/Domestic machines.png',
    'semi-professional/my pro zip.webp',
    'semi-professional/myPRO-8K-washer.webp',
    'semi-professional/myPROXL 12kg.webp',
    'semi-professional/mypro-dryer-td2-8.webp',
    'semi-professional/mypro-hp-front.webp',
    'semi-professional/myprozip-washer-dryer.webp',
    'wet-cleaning/WH6-27LAC.webp',
    'wet-cleaning/lagoon-advanced-care.webp',
]) refs.add('/images/pages/' + ref);
refs.add('/images/shared/drying_cabinetscards.jpg');
refs.add('/images/shared/line6000-ironer.webp');

let made = 0;
for (const ref of [...refs].sort()) {
    const file = path.join(PUBLIC, ref);
    if (!fs.existsSync(file)) continue;
    const { data, info } = await sharp(file).flatten({ background: '#fff' }).toColourspace('srgb').raw().toBuffer({ resolveWithObject: true });
    const { width: w, height: h, channels: c } = info;
    let l = w, r = -1, t = h, b = -1;
    for (let y = 0; y < h; y++) {
        for (let x = 0; x < w; x++) {
            const i = (y * w + x) * c;
            if (Math.min(data[i], data[i + 1], data[i + 2]) < 232) {
                if (x < l) l = x;
                if (x > r) r = x;
                if (y < t) t = y;
                if (y > b) b = y;
            }
        }
    }
    if (r < 0) continue;
    const dest = path.join(PUBLIC, 'images', '_t', ref.replace(/^\/images\//, '') + '.webp');
    fs.mkdirSync(path.dirname(dest), { recursive: true });
    await sharp(file).extract({ left: l, top: t, width: r - l + 1, height: b - t + 1 })
        .resize({ height: 640, withoutEnlargement: true }).webp({ quality: 90 }).toFile(dest);
    made++;
    console.log(`${ref}  ${w}x${h} -> ${r - l + 1}x${b - t + 1}`);
}

// Semi-Professional "Need More Capacity?": a Compact washer beside a Line 6000 washer, same height.
const T = path.join(PUBLIC, 'images', '_t', 'pages');
const H = 560, GAP = 40;
const pair = await Promise.all(['compact-washers-dryers/WP7-washer.webp.webp', 'commercial-washers/commercialwasher.webp.webp']
    .map((f) => sharp(path.join(T, f)).resize({ height: H }).toBuffer({ resolveWithObject: true })));
await sharp({ create: { width: pair[0].info.width + GAP + pair[1].info.width, height: H, channels: 4, background: '#ffffff00' } })
    .composite([{ input: pair[0].data, left: 0, top: 0 }, { input: pair[1].data, left: pair[0].info.width + GAP, top: 0 }])
    .webp({ quality: 90 }).toFile(path.join(T, 'semi-professional', 'compact-line6000-pair.webp'));
console.log(made + ' photos');
