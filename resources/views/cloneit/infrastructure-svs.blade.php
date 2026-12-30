@extends('cloneit.layout')

@push('styles')
<link href="https://unpkg.com/maplibre-gl@6.23.1/dist/maplibre-gl.css" rel="stylesheet">
@endpush

@section('content')
<div class="infra-page">
  <section class="infra-hero" id="infra-top">
    <div class="infra-container infra-hero-grid">
      <div>
        <div class="infra-crumb"><a href="/#projects">Portfolio / Projects</a> &nbsp;·&nbsp; SVS Network Infrastructure</div>
        <h1>Infrastructure <span>— SVS</span></h1>
        <p class="infra-hero-copy">A connected-site overview of Super Value Stores’ Starlink WAN installations and WireGuard network. Explore the Kokopo and Hagen branch gateways, the Lae Head Office VPN hub, their installation coordinates, and a navigable 3D site model.</p>
        <div class="infra-hero-actions">
          <a class="infra-light-btn" href="#site-preview">Explore 3D installations <i class="ri-arrow-down-line" aria-hidden="true"></i></a>
          <a class="infra-quiet-btn" href="#network-topology">View network topology <i class="ri-arrow-down-line" aria-hidden="true"></i></a>
        </div>
      </div>
      <div class="infra-metrics" aria-label="Network summary">
        <div class="infra-metric"><b>03</b><span>INSTALLATION SITES</span></div>
        <div class="infra-metric"><b>02</b><span>WIREGUARD TUNNELS</span></div>
        <div class="infra-metric"><b>01</b><span>CENTRAL VPN HUB</span></div>
      </div>
    </div>
  </section>

  <section class="infra-section" id="site-preview">
    <div class="infra-container">
      <div class="infra-section-head">
        <div><div class="infra-kicker">01 / Site installation preview</div><h2>Explore each installation in 3D.</h2></div>
        <p>Select a site to switch between a branch-house model and the Lae Head Office tower. Drag to orbit, scroll or pinch to zoom, and use the floating labels to follow the Starlink-to-router connection and the WireGuard direction.</p>
      </div>
      <div class="infra-preview-grid">
        <div class="infra-stage-panel">
          <div class="infra-stage-top"><b>Interactive 3D installation model</b><span id="infra-model-kind">BRANCH SITE / CONCEPT MODEL</span></div>
          <div class="infra-site-switch" role="group" aria-label="Select installation site">
            <button type="button" data-site="kokopo" aria-pressed="true">Kokopo branch</button>
            <button type="button" data-site="lae" aria-pressed="false">Lae Head Office</button>
            <button type="button" data-site="hagen" aria-pressed="false">Hagen branch</button>
          </div>
          <div class="infra-model-wrap">
            <canvas id="infra-model-canvas" aria-label="Navigable 3D model of the selected SVS Starlink installation"></canvas>
            <div class="infra-model-grain"></div>
            <div class="infra-float-callout infra-float-top" id="infra-callout-top"><b>01 · STARLINK DISH → SATELLITE WAN</b><small>Roof-mounted satellite terminal</small></div>
            <div class="infra-float-callout infra-float-bottom" id="infra-callout-bottom"><b>02 · MIKROTIK → WIREGUARD CLIENT</b><small>Branch gateway tunnels to Lae HO</small></div>
          </div>
          <div class="infra-model-controls">
            <button type="button" id="infra-rotate-toggle" class="active">Auto rotation: on</button>
            <button type="button" id="infra-reset-view">Reset camera</button>
            <span>Drag to orbit · Scroll or pinch to zoom · Touch supported</span>
          </div>
        </div>

        <aside class="infra-site-panel" aria-live="polite">
          <div class="infra-live-label"><i></i> Selected installation</div>
          <h3 id="infra-site-name">SVS Kokopo</h3>
          <div class="infra-site-kind" id="infra-site-kind">Branch site · East New Britain</div>
          <p class="infra-site-description" id="infra-site-description">Starlink is the branch WAN. The Starlink router runs in bypass mode and hands the connection to a MikroTik WireGuard client.</p>
          <div class="infra-data-row"><span>Coordinates</span><b id="infra-coordinates">-4.3452134, 152.3045279</b></div>
          <div class="infra-data-row"><span>Router role</span><b id="infra-router-role">WireGuard VPN client</b></div>
          <div class="infra-data-row"><span>LAN subnet</span><b id="infra-subnet">192.168.20.0/24</b></div>
          <div class="infra-map-actions">
            <a href="https://www.google.com/maps/@?api=1&amp;map_action=pano&amp;viewpoint=-4.3452134%2C152.3045279&amp;heading=0&amp;pitch=0&amp;fov=85" id="infra-street-view" target="_blank" rel="noopener">Open Street View <i class="ri-external-link-line" aria-hidden="true"></i></a>
            <a class="secondary" href="https://www.google.com/maps/@?api=1&amp;map_action=map&amp;center=-4.3452134%2C152.3045279&amp;zoom=18&amp;basemap=satellite" id="infra-satellite-link" target="_blank" rel="noopener">Satellite imagery <i class="ri-map-2-line" aria-hidden="true"></i></a>
          </div>
          <div class="infra-note">Street View opens Google’s nearest panorama for these coordinates when imagery is available. It may fall back to a map if that point has no panorama. The 3D building is a navigable concept model, not a survey-grade reconstruction.</div>
        </aside>
      </div>
    </div>
  </section>

  <section class="infra-section" id="installation-map">
    <div class="infra-container">
      <div class="infra-section-head">
        <div><div class="infra-kicker">02 / Geographic installation map</div><h2>Satellite view across the three sites.</h2></div>
        <p>Use the map to zoom from the regional view into each installation. The satellite basemap is terrain-tilted in 3D; the dashed overlays show logical VPN relationships, not physical cable or radio paths.</p>
      </div>
      <div class="infra-map-panel">
        <div class="infra-map-header"><b>SVS site locations · Papua New Guinea</b><span>Satellite imagery · 3D terrain</span></div>
        <div class="infra-map-controls" role="group" aria-label="Map controls">
          <button type="button" data-map-site="all" class="active">All sites</button>
          <button type="button" data-map-site="kokopo">Kokopo</button>
          <button type="button" data-map-site="lae">Lae HO</button>
          <button type="button" data-map-site="hagen">Hagen</button>
          <button type="button" id="infra-map-tilt">3D tilt: on</button>
        </div>
        <div id="infra-map" role="application" aria-label="3D satellite map showing SVS Kokopo, Lae Head Office, and Hagen installations"></div>
        <div class="infra-map-attribution">Satellite tiles: <a href="https://www.esri.com/en-us/arcgis/products/arcgis-world-imagery" target="_blank" rel="noopener">Esri World Imagery</a>. Terrain elevation tiles: <a href="https://maplibre.org/" target="_blank" rel="noopener">MapLibre demo terrain</a>. VPN lines are illustrative overlays. Select a numbered pin to inspect a site.</div>
      </div>
    </div>
  </section>

  <section class="infra-section" id="network-topology">
    <div class="infra-container">
      <div class="infra-section-head">
        <div><div class="infra-kicker">03 / Network topology</div><h2>Original SVS network diagram.</h2></div>
        <p>The supplied high-resolution vector topology is preserved below. It documents the WAN links, branch VPN clients, Lae hub, inter-branch routing, subnet ranges, and reachability design.</p>
      </div>
      <div class="infra-topology-panel">
        <img src="{{ asset('images/svs_network_topology_monochrome.svg') }}" alt="SVS Kokopo and Hagen Starlink branch networks connected to the Lae Head Office MikroTik WireGuard hub" loading="lazy">
        <div class="infra-topology-foot"><span>SVS network infrastructure · monochrome SVG · scalable vector diagram</span><a href="{{ asset('images/svs_network_topology_monochrome.svg') }}" download>Download original SVG <i class="ri-download-line" aria-hidden="true"></i></a></div>
      </div>
    </div>
  </section>

  <section class="infra-section" id="routing-design">
    <div class="infra-container">
      <div class="infra-section-head">
        <div><div class="infra-kicker">04 / Routing and equipment</div><h2>How the sites connect.</h2></div>
        <p>Both branches form WireGuard client tunnels to the larger MikroTik at Lae Head Office. Branch-to-branch traffic is routed through the central hub.</p>
      </div>
      <div class="infra-info-grid">
        <article class="infra-info-card"><span class="infra-card-number">01 · BRANCH WAN</span><h3>Starlink in bypass mode</h3><p>Each branch receives internet connectivity from its Starlink dish and Starlink router. The router passes the WAN connection to the branch MikroTik gateway.</p></article>
        <article class="infra-info-card"><span class="infra-card-number">02 · VPN CLIENTS</span><h3>Kokopo and Hagen MikroTik</h3><p>Each branch MikroTik initiates a bidirectional WireGuard tunnel to the Lae Head Office VPN hub, providing access to the head-office networks.</p></article>
        <article class="infra-info-card"><span class="infra-card-number">03 · CENTRAL HUB</span><h3>MikroTik RB1100AHx4</h3><p>The Lae Head Office RB1100AHx4 Dude Edition is the larger rackmount WireGuard server and routes traffic between the two branch LANs.</p></article>
      </div>
      <div class="infra-subnet-grid" style="margin-top:14px">
        <article class="infra-subnet-card"><span>KOKOPO LAN</span><b>192.168.20.0/24</b><small>Reachable from all Lae HO subnets.</small></article>
        <article class="infra-subnet-card"><span>LAE HEAD OFFICE</span><b>192.168.10.0/24</b><small>Servers · plus 192.168.11.0/24 Office and 192.168.12.0/24 Wi-Fi.</small></article>
        <article class="infra-subnet-card"><span>HAGEN LAN</span><b>192.168.30.0/24</b><small>Reachable from all Lae HO subnets.</small></article>
      </div>
      <div class="infra-bottom-note"><b>Addressing note:</b> These are the example subnets shown in the supplied topology drawing. Replace them with the deployed network ranges if the live configuration differs. The map’s dashed lines illustrate logical WireGuard connectivity, not a physical route.</div>
    </div>
  </section>

  <div class="infra-container infra-back-row"><a href="/#projects"><i class="ri-arrow-left-line" aria-hidden="true"></i> Back to selected projects</a><a href="#infra-top">Back to top <i class="ri-arrow-up-line" aria-hidden="true"></i></a></div>
</div>
@endsection

@push('scripts')
<script type="importmap">
{"imports":{"three":"https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js"}}
</script>
<script src="https://unpkg.com/maplibre-gl@6.23.1/dist/maplibre-gl.js"></script>
<script type="module">
import * as THREE from 'three';
import { OrbitControls } from 'https://cdn.jsdelivr.net/npm/three@0.160.0/examples/jsm/controls/OrbitControls.js';

const sites = {
  kokopo: {
    id: 'kokopo', short: 'KOKOPO', title: 'SVS Kokopo', region: 'Branch site · East New Britain',
    lat: -4.3452134, lng: 152.3045279, building: 'branch', router: 'WireGuard VPN client',
    subnet: '192.168.20.0/24',
    description: 'Starlink is the branch WAN. The Starlink router runs in bypass mode and hands the connection to a MikroTik WireGuard client.'
  },
  hagen: {
    id: 'hagen', short: 'HAGEN', title: 'SVS Hagen', region: 'Branch site · Western Highlands',
    lat: -5.8602167, lng: 144.2263705, building: 'branch', router: 'WireGuard VPN client',
    subnet: '192.168.30.0/24',
    description: 'Starlink provides the branch WAN. A bypass-mode Starlink router feeds the Hagen MikroTik, which forms the WireGuard client tunnel to Lae Head Office.'
  },
  lae: {
    id: 'lae', short: 'LAE HO', title: 'SVS Head Office', region: 'Central hub · Lae, Morobe',
    lat: -6.7377059, lng: 146.9873815, building: 'office', router: 'WireGuard VPN server / central hub',
    subnet: 'Servers 192.168.10.0/24 · Office 192.168.11.0/24 · Wi-Fi 192.168.12.0/24',
    description: 'Lae Head Office hosts the larger MikroTik RB1100AHx4 Dude Edition. It terminates both branch WireGuard tunnels and routes traffic between Kokopo and Hagen.'
  }
};
let activeSite = sites.kokopo;
const byId = (id) => document.getElementById(id);
const streetUrl = (site) => 'https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=' + site.lat + '%2C' + site.lng + '&heading=0&pitch=0&fov=85';
const satelliteUrl = (site) => 'https://www.google.com/maps/@?api=1&map_action=map&center=' + site.lat + '%2C' + site.lng + '&zoom=18&basemap=satellite';

function refreshSitePanel(site) {
  byId('infra-site-name').textContent = site.title;
  byId('infra-site-kind').textContent = site.region;
  byId('infra-site-description').textContent = site.description;
  byId('infra-coordinates').textContent = site.lat.toFixed(7) + ', ' + site.lng.toFixed(7);
  byId('infra-router-role').textContent = site.router;
  byId('infra-subnet').textContent = site.subnet;
  byId('infra-street-view').href = streetUrl(site);
  byId('infra-satellite-link').href = satelliteUrl(site);
  byId('infra-model-kind').textContent = site.building === 'office' ? 'HEAD OFFICE / CENTRAL HUB MODEL' : 'BRANCH SITE / CONCEPT MODEL';
  byId('infra-callout-top').innerHTML = site.building === 'office'
    ? '<b>01 · STARLINK DISH → INTERNET WAN</b><small>Head Office roof terminal</small>'
    : '<b>01 · STARLINK DISH → SATELLITE WAN</b><small>Roof-mounted satellite terminal</small>';
  byId('infra-callout-bottom').innerHTML = site.building === 'office'
    ? '<b>02 · RB1100AHx4 → WIREGUARD HUB</b><small>VPN server · both branch tunnels</small>'
    : '<b>02 · MIKROTIK → WIREGUARD CLIENT</b><small>Bidirectional tunnel to Lae HO</small>';
  document.querySelectorAll('[data-site]').forEach(button => {
    button.setAttribute('aria-pressed', String(button.dataset.site === site.id));
  });
}

const canvas = byId('infra-model-canvas');
const modelWrap = canvas.parentElement;
let renderer, camera, scene, controls, modelRoot, animatedPath, signalDots = [], resizeObserver;
let autoRotate = true;
const clock = new THREE.Clock();

function mat(color, roughness = .7, metalness = 0) {
  return new THREE.MeshStandardMaterial({ color, roughness, metalness });
}
const wallMat = mat('#e7e8df');
const roofMat = mat('#515b50');
const glassMat = new THREE.MeshStandardMaterial({color:'#6f8a7b', roughness:.22, metalness:.35});
const trimMat = mat('#aab5a4', .48);
const darkMat = mat('#242a27', .5, .18);
const dishMat = new THREE.MeshStandardMaterial({color:'#fbfcf8', roughness:.32, metalness:.12});
const groundMat = mat('#dbe1d5');

function addBox(parent, w, h, d, x, y, z, material, cast = true) {
  const mesh = new THREE.Mesh(new THREE.BoxGeometry(w,h,d), material);
  mesh.position.set(x,y,z);
  mesh.castShadow = cast;
  mesh.receiveShadow = true;
  parent.add(mesh);
  return mesh;
}
function addDish(parent, y) {
  const mast = new THREE.Mesh(new THREE.CylinderGeometry(.055,.075,.62,16), darkMat);
  mast.position.set(.55,y+.2,.1);
  parent.add(mast);
  const dish = new THREE.Mesh(new THREE.CylinderGeometry(.5,.5,.1,48), dishMat);
  dish.position.set(.55,y+.58,.1);
  dish.rotation.z = -.48;
  dish.rotation.x = .16;
  dish.castShadow = true;
  parent.add(dish);
  const hub = new THREE.Mesh(new THREE.SphereGeometry(.07,16,12), trimMat);
  hub.position.set(.55,y+.63,.1);
  parent.add(hub);
}
function addRouterRack(parent, x, z, hub = false) {
  const rack = new THREE.Group();
  rack.position.set(x,.08,z);
  parent.add(rack);
  addBox(rack, hub ? 1.35 : 1.02, hub ? 1.05 : .72, .7, 0, hub ? .57 : .4, 0, darkMat);
  const frontZ = .36;
  for (let i=0;i<(hub?4:3);i++) {
    addBox(rack, hub ? 1.03 : .76, .055, .025, 0, (hub? .85 : .62) - i*.17, frontZ, trimMat, false);
  }
  for (let i=0;i<5;i++) {
    const led = new THREE.Mesh(new THREE.SphereGeometry(.025,8,8), mat(i%2 ? '#a8c77d' : '#e0d89b',.3));
    led.position.set(-.37+i*.18, hub ? .4 : .24, .39);
    rack.add(led);
  }
  return rack;
}
function addHouse(parent) {
  addBox(parent, 5.1, 2.8, 4.2, 0, 1.47, 0, wallMat);
  // Front and rear gable ends.
  const gableShape = new THREE.Shape();
  gableShape.moveTo(-2.55,0); gableShape.lineTo(0,1.48); gableShape.lineTo(2.55,0); gableShape.closePath();
  const gableGeo = new THREE.ShapeGeometry(gableShape);
  for (const z of [-2.11,2.11]) {
    const gable = new THREE.Mesh(gableGeo, wallMat);
    gable.position.set(0,2.87,z);
    if (z < 0) gable.rotation.y = Math.PI;
    parent.add(gable);
  }
  const roofLeft = new THREE.Mesh(new THREE.BoxGeometry(3.05,.16,4.6), roofMat);
  roofLeft.position.set(-1.33,3.54,0); roofLeft.rotation.z = .49; roofLeft.castShadow = true; parent.add(roofLeft);
  const roofRight = new THREE.Mesh(new THREE.BoxGeometry(3.05,.16,4.6), roofMat);
  roofRight.position.set(1.33,3.54,0); roofRight.rotation.z = -.49; roofRight.castShadow = true; parent.add(roofRight);
  // Front windows and door, kept simple and architectural.
  addBox(parent,.82,.78,.08,-1.45,1.75,2.16,glassMat,false);
  addBox(parent,.82,.78,.08,1.45,1.75,2.16,glassMat,false);
  addBox(parent,.9,1.92,.1,0,.98,2.18,darkMat,false);
  addDish(parent,3.62);
  addRouterRack(parent,3.55,-.3,false);
}
function addOffice(parent) {
  addBox(parent,5.25,7.8,4.3,0,3.93,0,wallMat);
  addBox(parent,5.45,.22,4.5,0,7.95,0,trimMat);
  for (let floor=0;floor<6;floor++) {
    const y = 1.1 + floor*1.05;
    for (let col=0;col<3;col++) {
      const x = -1.65 + col*1.65;
      addBox(parent,.94,.66,.06,x,y,2.19,glassMat,false);
      addBox(parent,.94,.66,.06,x,y,-2.19,glassMat,false);
    }
    addBox(parent,.06,.92,.06,0,y,2.24,trimMat,false);
  }
  addBox(parent,5.35,.12,4.4,0,.28,0,roofMat);
  // Antenna / Starlink dish on the roof and the central hub rack.
  addDish(parent,8.0);
  addRouterRack(parent,3.55,-.15,true);
}
function clearModel() {
  if (modelRoot) {
    scene.remove(modelRoot);
    modelRoot.traverse(obj => {
      if (obj.geometry) obj.geometry.dispose();
      if (obj.material && !Array.isArray(obj.material)) {
        if (![wallMat,roofMat,glassMat,trimMat,darkMat,dishMat,groundMat].includes(obj.material)) obj.material.dispose();
      }
    });
  }
  modelRoot = new THREE.Group();
  scene.add(modelRoot);
  signalDots = [];
}
function buildModel(site) {
  clearModel();
  const platform = addBox(modelRoot,11.2,.22,8.7,0,-.17,0,groundMat);
  const buildingBaseY = .02;
  if (site.building === 'office') {
    addOffice(modelRoot);
  } else {
    addHouse(modelRoot);
  }
  // Site markers, paving, shrubs, and a visual cable path to the router.
  addBox(modelRoot,1.5,.09,.9,-3.8,-.035,2.4,trimMat,false);
  const shrubMat = mat('#839576');
  for (const [x,z] of [[-4.5,-2.8],[4.5,-2.7],[-4.6,2.8],[4.4,2.7]]) {
    const shrub = new THREE.Mesh(new THREE.SphereGeometry(.34,12,10),shrubMat);
    shrub.position.set(x,.22,z); shrub.scale.y=.75; modelRoot.add(shrub);
  }
  const dishY = site.building === 'office' ? 8.66 : 4.28;
  const routerZ = -.3;
  const start = new THREE.Vector3(.55,dishY,.1);
  const end = new THREE.Vector3(3.55,site.building === 'office' ? .9 : .48,routerZ);
  const curve = new THREE.CatmullRomCurve3([start,new THREE.Vector3(1.2,dishY+.6,-.1),new THREE.Vector3(2.1,dishY*.48,0),end]);
  const cable = new THREE.Mesh(new THREE.TubeGeometry(curve,48,.027,8,false),mat('#6d8660'));
  modelRoot.add(cable);
  for (let i=0;i<3;i++) {
    const dot = new THREE.Mesh(new THREE.SphereGeometry(.075,12,10),new THREE.MeshBasicMaterial({color:'#b9e58b'}));
    modelRoot.add(dot);
    signalDots.push({mesh:dot,curve,offset:i/3});
  }
  const label = new THREE.Group();
  const badge = addBox(label,2.25,.08,.46,0,0,0,mat('#26382b'));
  label.position.set(-3.3,.38,-3.1);
  modelRoot.add(label);
  const groundRing = new THREE.Mesh(new THREE.TorusGeometry(1.2,.025,8,50),mat('#92aa7d'));
  groundRing.rotation.x=Math.PI/2; groundRing.position.set(0,.02,0); modelRoot.add(groundRing);
}
try {
  renderer = new THREE.WebGLRenderer({canvas,antialias:true,alpha:true});
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1,2));
  renderer.shadowMap.enabled = true;
  renderer.shadowMap.type = THREE.PCFSoftShadowMap;
  renderer.outputColorSpace = THREE.SRGBColorSpace;
  scene = new THREE.Scene();
  scene.background = new THREE.Color('#edf0e9');
  scene.fog = new THREE.Fog('#edf0e9',18,34);
  camera = new THREE.PerspectiveCamera(39,1,.1,100);
  camera.position.set(10,8,12);
  scene.add(new THREE.HemisphereLight('#ffffff','#7d8977',2.05));
  const keyLight = new THREE.DirectionalLight('#fff7e7',2.6);
  keyLight.position.set(8,13,8); keyLight.castShadow=true; keyLight.shadow.mapSize.set(1024,1024); scene.add(keyLight);
  const fillLight = new THREE.DirectionalLight('#cbd9c1',.8); fillLight.position.set(-8,6,-7); scene.add(fillLight);
  controls = new OrbitControls(camera,renderer.domElement);
  controls.enableDamping = true;
  controls.dampingFactor = .055;
  controls.minDistance = 6;
  controls.maxDistance = 24;
  controls.maxPolarAngle = Math.PI/2.04;
  controls.target.set(0,2.2,0);
  controls.autoRotate = true;
  controls.autoRotateSpeed = .72;
  buildModel(activeSite);
  function resizeModel() {
    const width=modelWrap.clientWidth, height=modelWrap.clientHeight;
    if (!width || !height) return;
    renderer.setSize(width,height,false);
    camera.aspect=width/height;
    camera.updateProjectionMatrix();
  }
  resizeObserver = new ResizeObserver(resizeModel);
  resizeObserver.observe(modelWrap);
  resizeModel();
  renderer.setAnimationLoop(() => {
    const elapsed=clock.getElapsedTime();
    controls.update();
    signalDots.forEach(({mesh,curve,offset}) => mesh.position.copy(curve.getPoint((elapsed*.15+offset)%1)));
    renderer.render(scene,camera);
  });
} catch (error) {
  byId('infra-model-kind').textContent = '3D preview unavailable in this browser';
  modelWrap.insertAdjacentHTML('beforeend','<div class="infra-note" style="position:absolute;left:18px;right:18px;bottom:15px;background:#fff;padding:12px">Enable WebGL or open this page in a browser that supports 3D graphics to explore the model.</div>');
  console.error('SVS 3D model:',error);
}

function resetModel() {
  if (!camera || !controls) return;
  camera.position.set(10,8,12);
  controls.target.set(0,2.2,0);
  controls.update();
}
function selectSite(id, moveMap = true) {
  const site = sites[id] || sites.kokopo;
  activeSite = site;
  refreshSitePanel(site);
  if (scene) buildModel(site);
  resetModel();
  document.querySelectorAll('[data-map-site]').forEach(button => {
    button.classList.toggle('active',button.dataset.mapSite===id);
  });
  if (moveMap && window.svsMap) {
    window.svsMap.flyTo({center:[site.lng,site.lat],zoom:13.2,pitch:62,bearing:-18,duration:1300});
  }
}
document.querySelectorAll('[data-site]').forEach(button => button.addEventListener('click',() => selectSite(button.dataset.site)));
byId('infra-rotate-toggle').addEventListener('click',() => {
  autoRotate=!autoRotate;
  if (controls) controls.autoRotate=autoRotate;
  byId('infra-rotate-toggle').classList.toggle('active',autoRotate);
  byId('infra-rotate-toggle').textContent='Auto rotation: '+(autoRotate?'on':'off');
});
byId('infra-reset-view').addEventListener('click',resetModel);

if (window.maplibregl) {
  const map = new maplibregl.Map({
    container:'infra-map',
    center:[147.84,-5.65],
    zoom:5.15,
    pitch:56,
    bearing:-18,
    antialias:true,
    style:{
      version:8,
      sources:{
        satellite:{
          type:'raster',
          tiles:['https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'],
          tileSize:256,
          attribution:'Tiles © Esri — Sources: Esri, Maxar, Earthstar Geographics'
        },
        terrainSource:{
          type:'raster-dem',
          url:'https://demotiles.maplibre.org/terrain-tiles/tiles.json',
          tileSize:256,
          maxzoom:12
        }
      },
      layers:[{id:'satellite-imagery',type:'raster',source:'satellite'}]
    }
  });
  window.svsMap=map;
  map.addControl(new maplibregl.NavigationControl({visualizePitch:true}),'top-right');
  map.addControl(new maplibregl.ScaleControl({unit:'metric'}),'bottom-left');
  map.on('load',() => {
    map.setTerrain({source:'terrainSource',exaggeration:1.35});
    map.addSource('vpn-lines',{type:'geojson',data:{
      type:'FeatureCollection',
      features:[
        {type:'Feature',properties:{name:'Kokopo ↔ Lae HO WireGuard'},geometry:{type:'LineString',coordinates:[[sites.kokopo.lng,sites.kokopo.lat],[sites.lae.lng,sites.lae.lat]]}},
        {type:'Feature',properties:{name:'Hagen ↔ Lae HO WireGuard'},geometry:{type:'LineString',coordinates:[[sites.hagen.lng,sites.hagen.lat],[sites.lae.lng,sites.lae.lat]]}}
      ]
    }});
    map.addLayer({id:'vpn-lines-layer',type:'line',source:'vpn-lines',layout:{'line-cap':'round','line-join':'round'},paint:{'line-color':'#c8e6a4','line-width':3,'line-opacity':.92,'line-dasharray':[2,2]}});
    Object.values(sites).forEach((site,index) => {
      const marker=document.createElement('button');
      marker.type='button';
      marker.className='infra-map-marker';
      marker.textContent=String(index+1);
      marker.title=site.title+' · '+site.lat.toFixed(7)+', '+site.lng.toFixed(7);
      marker.addEventListener('click',() => selectSite(site.id));
      new maplibregl.Marker({element:marker,anchor:'center'}).setLngLat([site.lng,site.lat]).setPopup(new maplibregl.Popup({offset:18}).setHTML('<strong>'+site.title+'</strong><br>'+site.region)).addTo(map);
    });
    map.resize();
  });
  map.on('error',(event) => console.warn('SVS map tile:',event.error || event));
  document.querySelectorAll('[data-map-site]').forEach(button => button.addEventListener('click',() => {
    const id=button.dataset.mapSite;
    if (id==='all') {
      document.querySelectorAll('[data-map-site]').forEach(b=>b.classList.toggle('active',b===button));
      map.fitBounds([[sites.hagen.lng,sites.hagen.lat],[sites.kokopo.lng,sites.kokopo.lat]],{padding:70,duration:1200,maxZoom:6.3,pitch:50});
      return;
    }
    selectSite(id);
  }));
  byId('infra-map-tilt').addEventListener('click',() => {
    const tilt=map.getPitch()<20;
    map.easeTo({pitch:tilt?62:0,bearing:tilt?-18:0,duration:850});
    byId('infra-map-tilt').textContent='3D tilt: '+(tilt?'on':'off');
    byId('infra-map-tilt').classList.toggle('active',tilt);
  });
  document.querySelector('[data-map-site="all"]').addEventListener('click',() => {
    document.querySelectorAll('[data-map-site]').forEach(b=>b.classList.toggle('active',b.dataset.mapSite==='all'));
  });
} else {
  byId('infra-map').innerHTML='<div style="padding:30px;color:#fff">The satellite map library could not load. Use the site links above to open the coordinates in Google Maps.</div>';
}

refreshSitePanel(activeSite);
</script>
@endpush
