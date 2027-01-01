import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import * as maplibregl from 'maplibre-gl';
import 'maplibre-gl/dist/maplibre-gl.css';

const SVS_LOCATION_PIN_COLOR = '#EF4444';


const sites = {
  kokopo: {
    id: 'kokopo', short: 'KOKOPO', title: 'SVS Kokopo', region: 'Branch site · East New Britain',
    lat: -4.3452134, lng: 152.3045279, building: 'branch', pinColor: 'SVS_LOCATION_PIN_COLOR', starlinkLabel: 'SVS Kokopo Starlink', router: 'WireGuard VPN client',
    subnet: '192.168.20.0/24',
    description: 'Starlink is the branch WAN. The Starlink router runs in bypass mode and hands the connection to a MikroTik WireGuard client.'
  },
  hagen: {
    id: 'hagen', short: 'HAGEN', title: 'SVS Hagen', region: 'Branch site · Western Highlands',
    lat: -5.8602167, lng: 144.2263705, building: 'branch', pinColor: 'SVS_LOCATION_PIN_COLOR', starlinkLabel: 'SVS Hagen Starlink', router: 'WireGuard VPN client',
    subnet: '192.168.30.0/24',
    description: 'Starlink provides the branch WAN. A bypass-mode Starlink router feeds the Hagen MikroTik, which forms the WireGuard client tunnel to Lae Head Office.'
  },
  lae: {
    id: 'lae', short: 'LAE HO', title: 'SVS Head Office', region: 'Central hub · Lae, Morobe',
    lat: -6.7377059, lng: 146.9873815, building: 'office', pinColor: 'SVS_LOCATION_PIN_COLOR', starlinkLabel: 'SVS HO Starlink', router: 'WireGuard VPN server / central hub',
    subnet: 'Servers 192.168.10.0/24 · Office 192.168.11.0/24 · Wi-Fi 192.168.12.0/24',
    description: 'Lae Head Office hosts the larger MikroTik RB1100AHx4 Dude Edition. It terminates both branch WireGuard tunnels and routes traffic between Kokopo and Hagen.'
  }
};
const SVS_LOCATION_PIN_PATH='M11 19.9451C6.50005 19.4476 3 15.6326 3 11C3 6.02944 7.02944 2 12 2C16.9706 2 21 6.02944 21 11C21 15.6326 17.5 19.4476 13 19.9451V24H11V19.9451Z';
let activeSite = sites.kokopo;
let satelliteMapInstance = null;
let svsMapLayersReady = false;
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
  byId('infra-model-kind').textContent = site.building === 'office'
    ? 'HEAD OFFICE / CENTRAL HUB MODEL'
    : site.id === 'hagen' ? 'HIGHLANDS BRANCH / CONCEPT MODEL' : 'BRANCH SITE / CONCEPT MODEL';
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
let renderer, camera, scene, controls, modelRoot, buildingRoot, animatedPath, signalDots = [], resizeObserver;
let autoRotate = true;
let autoRotateBeforeInterior = true;
let navigationMode = 'orbit';
let playerAvatar = null;
let playerYaw = 0, playerPitch = -0.04;
let playerPosition = new THREE.Vector3(0,.08,1.28);
let lookPointerId = null, lookPointerLast = null;
let cameraTweenFrame = null;
let selectedEquipment = null, equipmentHelper = null;
let rackIndicators = [];
const movementInput = {forward:0,backward:0,left:0,right:0,sprint:false};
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

function addBoxLegacy(parent, w, h, d, x, y, z, material, cast = true) {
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
  const facade=ownedMat('#d9ded1',.92);
  const shadedFacade=ownedMat('#aeb9ad',.94);
  const fascia=ownedMat('#202b28',.62,.12);
  const windowFrame=ownedMat('#e9ede4',.48,.08);
  const concrete=ownedMat('#aeb8ad',.96);
  const timber=ownedMat('#755b43',.78);
  const warmMetal=ownedMat('#aebbb4',.34,.65);
  const darkGlass=new THREE.MeshPhysicalMaterial({color:'#416d70',roughness:.18,metalness:.28,transmission:.08});
  modelOwnedMaterials.push(darkGlass);

  // Main masonry shell and raised foundation.
  addBox(parent,5.12,2.82,4.24,0,1.48,0,wallMat);
  addBox(parent,5.3,.24,4.42,0,.16,0,shadedFacade);
  addBox(parent,5.42,.12,4.55,0,.045,0,concrete,false);
  addBox(parent,5.22,.1,4.32,0,2.83,0,trimMat,false);

  // Front and rear gable ends.
  const gableShape=new THREE.Shape();
  gableShape.moveTo(-2.56,0);gableShape.lineTo(0,1.48);gableShape.lineTo(2.56,0);gableShape.closePath();
  const gableGeo=new THREE.ShapeGeometry(gableShape);
  for(const z of [-2.13,2.13]){
    const gable=new THREE.Mesh(gableGeo,facade);
    gable.position.set(0,2.84,z);
    if(z<0)gable.rotation.y=Math.PI;
    gable.castShadow=true;gable.receiveShadow=true;parent.add(gable);
    // Gable bargeboards frame the roof silhouette.
    for(const side of [-1,1]){
      const beam=new THREE.Mesh(new THREE.BoxGeometry(3.36,.105,.105),fascia);
      beam.position.set(side*1.32,3.59,z+(z>0?.035:-.035));
      beam.rotation.z=side===-1?.49:-.49;
      beam.castShadow=true;parent.add(beam);
    }
  }

  // Dark standing-seam roof with eaves, ridge cap and fine seam ribs.
  const roofLeft=new THREE.Mesh(new THREE.BoxGeometry(3.18,.19,4.72),roofMat);
  roofLeft.position.set(-1.34,3.56,0);roofLeft.rotation.z=.49;roofLeft.castShadow=true;roofLeft.receiveShadow=true;parent.add(roofLeft);
  const roofRight=new THREE.Mesh(new THREE.BoxGeometry(3.18,.19,4.72),roofMat);
  roofRight.position.set(1.34,3.56,0);roofRight.rotation.z=-.49;roofRight.castShadow=true;roofRight.receiveShadow=true;parent.add(roofRight);
  const ridge=new THREE.Mesh(new THREE.CylinderGeometry(.09,.09,4.82,10),fascia);
  ridge.rotation.x=Math.PI/2;ridge.position.set(0,4.21,0);parent.add(ridge);
  for(const side of [-1,1]){
    for(let seam=0;seam<7;seam++){
      const x=side*(.24+seam*.39);
      const rib=new THREE.Mesh(new THREE.BoxGeometry(.026,.035,4.62),fascia);
      rib.position.set(x,4.19-Math.abs(x)*.49,0);
      rib.rotation.z=-side*.49;
      rib.castShadow=true;parent.add(rib);
    }
    const gutter=new THREE.Mesh(new THREE.CylinderGeometry(.055,.055,4.78,10),warmMetal);
    gutter.rotation.x=Math.PI/2;gutter.position.set(side*2.88,2.95,0);parent.add(gutter);
    const downpipe=new THREE.Mesh(new THREE.CylinderGeometry(.045,.045,2.75,9),warmMetal);
    downpipe.position.set(side*2.83,1.48,1.92);parent.add(downpipe);
  }

  // Front entrance porch, canopy and two support columns.
  addBox(parent,2.15,.15,1.12,0,2.73,2.73,roofMat);
  addBox(parent,2.28,.1,1.18,0,2.82,2.72,fascia);
  for(const x of [-.92,.92]){
    addBox(parent,.16,2.65,.16,x,1.36,3.16,windowFrame);
    addBox(parent,.22,.14,.22,x,.13,3.16,concrete,false);
    addBox(parent,.22,.12,.22,x,2.68,3.16,concrete,false);
  }
  addBox(parent,1.05,.18,1.32,0,.11,2.78,concrete,false);
  addBox(parent,1.2,.14,.48,0,.055,3.52,concrete,false);

  // Recessed front door with casing, transom and handle.
  addBox(parent,1.04,2.02,.12,0,1.05,2.19,darkMat,false);
  addBox(parent,1.16,2.15,.09,0,1.11,2.16,windowFrame,false);
  addBox(parent,.82,1.78,.055,0,1.05,2.255,darkMat,false);
  addBox(parent,.22,.34,.035,.25,1.42,2.292,warmMetal,false);
  const knob=new THREE.Mesh(new THREE.SphereGeometry(.045,12,10),warmMetal);
  knob.position.set(.32,.98,2.32);parent.add(knob);
  addBox(parent,1.12,.32,.07,0,2.22,2.2,darkGlass,false);

  // Front windows: recessed glazing, four-piece frames, mullions and projecting sills.
  for(const x of [-1.52,1.52]){
    addBox(parent,1.04,.9,.065,x,1.78,2.18,darkGlass,false);
    addBox(parent,1.14,.09,.13,x,2.27,2.18,windowFrame,false);
    addBox(parent,1.14,.09,.13,x,1.29,2.18,windowFrame,false);
    addBox(parent,.09,1.0,.13,x-.56,1.78,2.18,windowFrame,false);
    addBox(parent,.09,1.0,.13,x+.56,1.78,2.18,windowFrame,false);
    addBox(parent,.045,.88,.08,x,1.78,2.235,fascia,false);
    addBox(parent,1.26,.13,.28,x,1.22,2.28,concrete,false);
    addBox(parent,.9,.05,.05,x,1.78,2.28,windowFrame,false);
  }

  // Side elevation windows and louvres.
  for(const z of [-1.15,.65]){
    addBox(parent,.08,.72,.92,2.58,1.76,z,darkGlass,false);
    addBox(parent,.1,.82,.09,2.62,1.76,z-.5,windowFrame,false);
    addBox(parent,.1,.82,.09,2.62,1.76,z+.5,windowFrame,false);
    for(let slat=0;slat<4;slat++)addBox(parent,.045,.035,.82,2.65,1.48+slat*.18,z,fascia,false);
  }

  // Roof-mounted Starlink terminal with a rigid mast and visible mounting foot.
  addBox(parent,.38,.1,.38,.55,4.17,.1,warmMetal);
  addDish(parent,3.62);

  // Exterior service light, entry step and equipment conduit.
  addBox(parent,.2,.26,.1,-.83,2.12,2.22,fascia,false);
  const lamp=new THREE.Mesh(new THREE.BoxGeometry(.11,.14,.035),new THREE.MeshBasicMaterial({color:'#f6df9a'}));
  lamp.position.set(-.83,2.12,2.29);parent.add(lamp);
  const conduit=new THREE.Mesh(new THREE.CylinderGeometry(.035,.035,1.75,8),warmMetal);
  conduit.position.set(2.61,1.05,-1.7);parent.add(conduit);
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
}
function clearModelLegacy() {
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
function buildModelLegacy(site) {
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

let interiorRoot = null;
let interiorMode = false;
let satelliteLinks = [];
let siteTrees = [];
let modelOwnedMaterials = [];
const raycaster = new THREE.Raycaster();
const pointerNdc = new THREE.Vector2();
let modelPointerStart = null;

function ownedMat(color, roughness = .7, metalness = 0) {
  const value = new THREE.MeshStandardMaterial({color,roughness,metalness});
  modelOwnedMaterials.push(value);
  return value;
}
function addBox(parent,w,h,d,x,y,z,material,cast=true) {
  const mesh = new THREE.Mesh(new THREE.BoxGeometry(w,h,d),material);
  mesh.position.set(x,y,z);
  mesh.castShadow=cast;
  mesh.receiveShadow=true;
  if (material === wallMat) mesh.userData.selectableBuilding=true;
  parent.add(mesh);
  return mesh;
}
function makeLabel(textValue, color = '#dce8df', background = '#1c2a20') {
  const labelCanvas=document.createElement('canvas');
  labelCanvas.width=512; labelCanvas.height=128;
  const ctx=labelCanvas.getContext('2d');
  ctx.fillStyle=background;
  ctx.globalAlpha=.94;
  ctx.beginPath();
  ctx.roundRect(8,8,496,112,16);
  ctx.fill();
  ctx.globalAlpha=1;
  ctx.fillStyle=color;
  let fontSize=42;
  ctx.font='700 '+fontSize+'px Arial, sans-serif';
  while(ctx.measureText(textValue).width>458 && fontSize>22){
    fontSize-=2;
    ctx.font='700 '+fontSize+'px Arial, sans-serif';
  }
  ctx.textAlign='center';
  ctx.textBaseline='middle';
  ctx.fillText(textValue,256,66);
  const texture=new THREE.CanvasTexture(labelCanvas);
  texture.colorSpace=THREE.SRGBColorSpace;
  const sprite=new THREE.Sprite(new THREE.SpriteMaterial({map:texture,transparent:true,depthWrite:false}));
  sprite.scale.set(2.5,.62,1);
  sprite.userData.ownedTexture=texture;
  return sprite;
}
function addTree(parent,x,z,scale=1) {
  const tree=new THREE.Group();
  tree.position.set(x,0,z);
  tree.scale.setScalar(scale);
  const trunk=new THREE.Mesh(new THREE.CylinderGeometry(.12,.18,1.1,10),ownedMat('#795e42'));
  trunk.position.y=.55; trunk.castShadow=true; tree.add(trunk);
  const foliageMat=ownedMat('#66815f',.9);
  const lower=new THREE.Mesh(new THREE.ConeGeometry(.72,1.35,12),foliageMat);
  lower.position.y=1.38; lower.castShadow=true; tree.add(lower);
  const upper=new THREE.Mesh(new THREE.ConeGeometry(.52,1.2,12),foliageMat);
  upper.position.y=2.08; upper.castShadow=true; tree.add(upper);
  parent.add(tree);
  siteTrees.push(tree);
}
function addSatelliteModel(parent,dishPoint,phase,radius) {
  const group=new THREE.Group();
  const body=new THREE.Mesh(new THREE.BoxGeometry(.72,.26,.82),ownedMat('#d7dedc',.34,.65));
  body.castShadow=true; group.add(body);
  const solarMaterial=ownedMat('#29465b',.28,.55);
  for(const side of [-1,1]) {
    const wing=new THREE.Mesh(new THREE.BoxGeometry(1.18,.055,.82),solarMaterial);
    wing.position.x=side*.94;
    wing.castShadow=true;
    group.add(wing);
    for(let row=0;row<4;row++) {
      const cell=new THREE.Mesh(new THREE.BoxGeometry(.018,.012,.76),ownedMat('#83a4b5',.3,.3));
      cell.position.set(side*.94+ (row-1.5)*.24,.04,0);
      group.add(cell);
    }
  }
  const antenna=new THREE.Mesh(new THREE.CylinderGeometry(.045,.045,.32,10),ownedMat('#c8d0ce',.25,.65));
  antenna.position.set(0,.25,.02); group.add(antenna);
  const badge=makeLabel('STARLINK SATELLITE','#eff9ff','#1a3040');
  badge.position.set(0,.62,0); group.add(badge);
  parent.add(group);

  const beamGeometry=new THREE.BufferGeometry();
  const beamCount=26;
  beamGeometry.setAttribute('position',new THREE.BufferAttribute(new Float32Array(beamCount*3),3));
  beamGeometry.setDrawRange(0,beamCount);
  const beam=new THREE.Line(beamGeometry,new THREE.LineBasicMaterial({color:'#8cd8ff',transparent:true,opacity:.76}));
  beam.frustumCulled=false;
  parent.add(beam);
  const pulse=new THREE.Mesh(new THREE.SphereGeometry(.095,12,10),new THREE.MeshBasicMaterial({color:'#d4f2ff'}));
  parent.add(pulse);
  satelliteLinks.push({group,beam,beamGeometry,beamCount,pulse,dishPoint,phase,radius});
}
function updateSatelliteLinks(elapsed) {
  satelliteLinks.forEach(link=>{
    const angle=elapsed*.105+link.phase;
    link.group.position.set(Math.cos(angle)*link.radius,13.2+Math.sin(angle*1.35)*1.4,Math.sin(angle)*link.radius*.72);
    link.group.lookAt(link.dishPoint);
    const satellitePosition=link.group.position.clone();
    const middle=new THREE.Vector3(
      (satellitePosition.x+link.dishPoint.x)*.5,
      Math.max(satellitePosition.y,link.dishPoint.y)+1.6,
      (satellitePosition.z+link.dishPoint.z)*.5
    );
    const curve=new THREE.QuadraticBezierCurve3(satellitePosition,middle,link.dishPoint);
    const points=curve.getPoints(link.beamCount-1);
    const attribute=link.beamGeometry.getAttribute('position');
    points.forEach((point,index)=>attribute.setXYZ(index,point.x,point.y,point.z));
    attribute.needsUpdate=true;
    link.beamGeometry.computeBoundingSphere();
    link.pulse.position.copy(curve.getPoint((elapsed*.24+link.phase*.12)%1));
  });
}
function addServerRack(parent,x,z,label,scale=1) {
  const rack=new THREE.Group();rack.position.set(x,.1,z);rack.scale.setScalar(scale);
  const frame=ownedMat('#69747a',.34,.8),front=ownedMat('#171d22',.52,.28);
  const metal=ownedMat('#aeb7b8',.38,.65),server=ownedMat('#303b42',.38,.5),vent=ownedMat('#10171b',.5,.25);
  addBox(rack,1.04,2.45,.82,0,1.28,0,frame);
  addBox(rack,.9,2.27,.07,0,1.28,.43,front);
  addBox(rack,.045,2.28,.08,-.43,1.28,.47,metal,false);
  addBox(rack,.045,2.28,.08,.43,1.28,.47,metal,false);
  for(let unit=0;unit<7;unit++){
    const y=.34+unit*.29;
    addBox(rack,.78,.205,.075,0,y,.5,server,false);
    addBox(rack,.58,.018,.012,0,y+.045,.545,metal,false);
    for(let drive=0;drive<4;drive++){
      addBox(rack,.105,.072,.018,-.24+drive*.125,y-.035,.552,vent,false);
      addBox(rack,.018,.045,.012,-.24+drive*.125,y-.035,.565,metal,false);
    }
    for(let ventLine=0;ventLine<4;ventLine++)addBox(rack,.13,.012,.012,-.35,y-.055+ventLine*.032,.552,metal,false);
    for(let led=0;led<3;led++){
      const indicator=new THREE.Mesh(new THREE.SphereGeometry(.022,8,8),new THREE.MeshBasicMaterial({color:led===0?'#70e19b':'#72b9ec',transparent:true,opacity:.9}));
      indicator.position.set(.27-led*.075,y,.57);rack.add(indicator);rackIndicators.push({mesh:indicator,phase:unit*.37+led*.52});
    }
  }
  for(let row=0;row<11;row++)addBox(rack,.012,.075,.012,-.47,.34+row*.18,-.02,metal,false);
  addBox(rack,.12,1.95,.12,.49,1.25,-.18,vent,false);
  for(let outlet=0;outlet<6;outlet++)addBox(rack,.035,.045,.025,.49,.48+outlet*.27,-.105,metal,false);
  const rackLabel=makeLabel(label,'#e8f2ed','#27352f');
  rackLabel.scale.set(1.15,.28,1);rackLabel.position.set(0,2.66,.52);rack.add(rackLabel);
  rack.userData.deviceInfo={title:label,category:'Server rack',details:'Illustrative rack with seven equipment positions, drive bays, status indicators and a side-mounted power distribution unit. Production hostnames and confidential configurations are not shown.'};
  parent.add(rack);return rack;
}
function addRouterPanel(parent,x,y,z,title,kind='mikrotik') {
  const device=new THREE.Group();
  device.position.set(x,y,z);
  const white=kind==='starlink'?ownedMat('#e6e8e3',.3,.15):ownedMat('#252e34',.38,.55);
  addBox(device,1.05,.22,.5,0,0,0,white);
  for(let port=0;port<5;port++) {
    addBox(device,.09,.07,.025,-.34+port*.17,-.01,.265,ownedMat('#11191e',.4,.25),false);
  }
  for(let led=0;led<3;led++) {
    const light=new THREE.Mesh(new THREE.SphereGeometry(.025,8,8),ownedMat(led===0?'#94db9e':'#80bde2',.25));
    light.position.set(-.38+led*.1,.09,.27);device.add(light);
  }
  const label=makeLabel(title,'#e9f1eb','#26342d');
  label.scale.set(1.5,.36,1);label.position.set(0,.27,.12);device.add(label);
  device.userData.deviceInfo={
    title,category:kind==='starlink'?'Starlink router':'Network equipment',
    details:kind==='starlink'
      ? 'Illustrative bypass-mode Starlink router handing the WAN connection to the branch MikroTik gateway.'
      : 'Illustrative MikroTik network device. Production configuration, management addresses, keys and routing details are intentionally omitted.'
  };
  parent.add(device);
  return device;
}
function addCable(parent,points,color='#85b6c7') {
  const curve=new THREE.CatmullRomCurve3(points.map(point=>new THREE.Vector3(...point)));
  const cable=new THREE.Mesh(new THREE.TubeGeometry(curve,28,.024,7,false),ownedMat(color,.38,.25));
  parent.add(cable);
  for(const offset of [.16,.66]){
    const packet=new THREE.Mesh(new THREE.SphereGeometry(.055,10,8),new THREE.MeshBasicMaterial({color}));
    parent.add(packet);signalDots.push({mesh:packet,curve,offset,speed:.24});
  }
  return cable;
}
function buildInterior(site) {
  interiorRoot=new THREE.Group();interiorRoot.visible=false;modelRoot.add(interiorRoot);
  const floorMat=ownedMat('#c4cbc1',.88),roomWall=ownedMat('#b8c4bb',.92);
  const roomTrim=ownedMat('#71837a',.72),lightMat=ownedMat('#d9edc9',.28,.08);
  addBox(interiorRoot,4.5,.09,3.6,0,.06,-.08,floorMat,false);
  addBox(interiorRoot,4.5,2.82,.09,0,1.48,-1.88,roomWall,false);
  addBox(interiorRoot,.09,2.82,3.6,-2.2,1.48,-.08,roomWall,false);
  addBox(interiorRoot,.09,2.82,3.6,2.2,1.48,-.08,roomWall,false);
  addBox(interiorRoot,4.3,.08,.08,0,2.78,-1.77,roomTrim,false);
  for(const x of [-1.2,0,1.2]){
    addBox(interiorRoot,.72,.045,.16,x,2.73,-.95,lightMat,false);
    const lamp=new THREE.PointLight('#d8edce',.32,3.2,2);lamp.position.set(x,2.55,-.85);interiorRoot.add(lamp);
  }
  if(site.building==='office'){
    const rackA=addServerRack(interiorRoot,-1.55,.16,'SERVER RACK A',.9);
    const rackB=addServerRack(interiorRoot,0,.16,'NETWORK CORE',.9);
    const rackC=addServerRack(interiorRoot,1.55,.16,'STORAGE / UPS',.9);
    rackA.userData.deviceInfo.details='Illustrative head-office server rack with seven rack positions, drive bays, status LEDs and cable management. No production hostnames or operational details are shown.';
    rackB.userData.deviceInfo.details='Illustrative central network rack representing distribution equipment serving office users and both branch VPN tunnels.';
    rackC.userData.deviceInfo.details='Illustrative storage and UPS rack. Battery status and server health are visual animations, not live SVS telemetry.';
    addRouterPanel(interiorRoot,-1.15,2.35,1.05,'MIKROTIK RB1100AHx4');
    addRouterPanel(interiorRoot,1.05,2.35,1.05,'CORE SWITCH','mikrotik');
    addCable(interiorRoot,[[-1.15,2.18,.8],[-1.15,1.7,.6],[-.55,1.45,.45],[0,1.25,.45]],'#85b6c7');
    addCable(interiorRoot,[[1.05,2.18,.8],[1.05,1.7,.65],[.55,1.45,.45],[0,1.25,.45]],'#a9cc85');
    addCable(interiorRoot,[[0,1.2,.45],[.75,1.12,.5],[1.5,1.15,.4]],'#e2bc83');
    const patchMat=ownedMat('#27343a',.44,.45);
    addBox(interiorRoot,2.7,.28,.22,0,2.92,-1.45,patchMat);
    for(let port=0;port<12;port++)addBox(interiorRoot,.105,.1,.035,-1.1+port*.2,2.92,-1.31,ownedMat(port%3===0?'#84dba4':'#8bb5d0',.35,.2),false);
    const pdu=addBox(interiorRoot,.2,2.08,.12,2.02,1.35,-.12,roomTrim);
    pdu.userData.deviceInfo={title:'Rack power distribution',category:'Power',details:'Illustrative vertical rack PDU with monitored outlet indicators. Electrical feeds and load values are not connected to live systems.'};
  }else{
    const branchRack=addServerRack(interiorRoot,-1.05,-.05,'BRANCH NETWORK',.86);
    branchRack.userData.deviceInfo.details='Illustrative branch network rack containing local switching and gateway equipment.';
    addRouterPanel(interiorRoot,.95,1.65,1.1,'MIKROTIK VPN CLIENT');
    addRouterPanel(interiorRoot,.95,1.18,1.1,'STARLINK BYPASS','starlink');
    addCable(interiorRoot,[[-.6,1.4,.46],[0,1.4,.55],[.7,1.58,.9]],'#85b6c7');
    addCable(interiorRoot,[[.7,1.24,.9],[.2,.95,.75],[-.65,.95,.45]],'#a9cc85');
    addCable(interiorRoot,[[-1.05,.65,.35],[-.3,.62,.75],[.5,.62,.85]],'#e2bc83');
  }
  const roomTitle=makeLabel(site.building==='office'?'LAE HO · SERVER ROOM':'BRANCH NETWORK EQUIPMENT','#eff6ed','#24352a');
  roomTitle.scale.set(2.5,.54,1);roomTitle.position.set(0,3.28,-1.53);interiorRoot.add(roomTitle);
}
function addPalmTree(parent,x,z,scale=1) {
  const palm=new THREE.Group();
  palm.position.set(x,0,z);palm.scale.setScalar(scale);
  const trunkCurve=new THREE.CatmullRomCurve3([
    new THREE.Vector3(0,0,0),new THREE.Vector3(.08,.85,0),
    new THREE.Vector3(.18,1.75,.02),new THREE.Vector3(.12,2.7,.04)
  ]);
  const trunk=new THREE.Mesh(new THREE.TubeGeometry(trunkCurve,18,.15,9,false),ownedMat('#806146',.94));
  trunk.castShadow=true;trunk.receiveShadow=true;palm.add(trunk);
  const crown=new THREE.Group();crown.position.set(.12,2.68,.04);palm.add(crown);
  for(let i=0;i<9;i++){
    const angle=i/9*Math.PI*2;
    const direction=new THREE.Vector3(Math.cos(angle),-.42+((i%3)-1)*.055,Math.sin(angle));
    const length=1.6+(i%3)*.16;
    const leaf=new THREE.Mesh(new THREE.ConeGeometry(.13,length,7,2),ownedMat(i%2?'#397a50':'#4d8b57',.92));
    leaf.position.copy(direction.clone().multiplyScalar(length*.42));
    leaf.quaternion.setFromUnitVectors(new THREE.Vector3(0,1,0),direction.clone().normalize());
    leaf.castShadow=true;crown.add(leaf);
  }
  const coconuts=new THREE.Mesh(new THREE.SphereGeometry(.18,10,8),ownedMat('#7c6840',.9));
  coconuts.position.set(0,-.05,0);crown.add(coconuts);
  parent.add(palm);siteTrees.push(palm);
  return palm;
}

function addTerrainBackdrop(parent) {
  const width=42,depth=38,columns=54,rows=48;
  const positions=[],colors=[],indices=[];
  const forest=new THREE.Color('#45634a');
  const grass=new THREE.Color('#718254');
  for(let row=0;row<=rows;row++){
    for(let col=0;col<=columns;col++){
      const x=(col/columns-.5)*width;
      const z=(row/rows-.5)*depth;
      const waves=Math.sin(x*.31+z*.13)*.42+Math.cos(z*.39-x*.16)*.28+Math.sin((x+z)*.72)*.11;
      // Keep the site/compound ground low-relief. Real mountain ranges come
      // from the regional DEM, not a synthetic ridge ring around each city.
      const height=-.52+waves*.025;
      positions.push(x,height,z);
      const patch=(Math.sin(x*.57+z*.34)*.5+.5);
      const color=forest.clone().lerp(grass,Math.max(0,Math.min(1,patch*.72)));
      colors.push(color.r,color.g,color.b);
      if(col<columns&&row<rows){
        const a=row*(columns+1)+col,b=a+1,c=a+columns+1,d=c+1;
        indices.push(a,c,b,b,c,d);
      }
    }
  }
  const geometry=new THREE.BufferGeometry();
  geometry.setAttribute('position',new THREE.Float32BufferAttribute(positions,3));
  geometry.setAttribute('color',new THREE.Float32BufferAttribute(colors,3));
  geometry.setIndex(indices);geometry.computeVertexNormals();
  const terrain=new THREE.Mesh(geometry,new THREE.MeshStandardMaterial({vertexColors:true,roughness:1,flatShading:true}));
  terrain.position.y=-.04;terrain.receiveShadow=true;parent.add(terrain);
}

function addCompoundFence(parent) {
  const concrete=ownedMat('#b5bbb0',.96);
  const postMat=ownedMat('#4a5b4b',.78);
  const railMat=ownedMat('#7a8a75',.82);
  const capMat=ownedMat('#263630',.56,.12);
  const posts=[];
  for(let x=-5.35;x<=5.36;x+=1.05){
    if(Math.abs(x)<.95)continue;posts.push([x,-4.12]);
    posts.push([x,4.12]);
  }
  for(let z=-3.1;z<=3.11;z+=1.05){posts.push([-5.35,z]);posts.push([5.35,z]);}
  posts.forEach(([x,z])=>{
    addBox(parent,.12,.88,.12,x,.28,z,postMat);
    addBox(parent,.18,.1,.18,x,.75,z,trimMat,false);
  });
  const segments=[[-5.35,-4.12,5.35,-4.12],[-5.35,4.12,-.9,4.12],[.9,4.12,5.35,4.12],[-5.35,-4.12,-5.35,4.12],[5.35,-4.12,5.35,4.12]];
  segments.forEach(([x1,z1,x2,z2])=>{
    const dx=x2-x1,dz=z2-z1,length=Math.hypot(dx,dz),angle=Math.atan2(dz,dx);
    for(const y of [.18,.57]){
      const rail=new THREE.Mesh(new THREE.BoxGeometry(length,.07,.07),railMat);
      rail.position.set((x1+x2)/2,y,(z1+z2)/2);rail.rotation.y=-angle;parent.add(rail);
    }
  });
  // Open entrance gate with two illuminated masonry pillars.
  for(const x of [-.96,.96]){
    addBox(parent,.28,1.15,.28,x,.35,4.12,concrete);
    addBox(parent,.38,.12,.38,x,.98,4.12,capMat);
    const light=new THREE.Mesh(new THREE.SphereGeometry(.075,10,8),new THREE.MeshBasicMaterial({color:'#d9f1ad'}));
    light.position.set(x,1.08,4.12);parent.add(light);
  }
}

function addBollard(parent,x,z) {
  const metal=ownedMat('#394b4a',.38,.7);
  const base=ownedMat('#263630',.56,.12);
  addBox(parent,.28,.11,.28,x,.055,z,base,false);
  const body=new THREE.Mesh(new THREE.CylinderGeometry(.075,.095,.62,10),metal);
  body.position.set(x,.39,z);body.castShadow=true;parent.add(body);
  const glow=new THREE.Mesh(new THREE.SphereGeometry(.095,10,8),new THREE.MeshBasicMaterial({color:'#e4f3c2'}));
  glow.position.set(x,.72,z);parent.add(glow);
}

function buildKokopoCompound() {
  const concrete=ownedMat('#b5bbb0',.96);
  addTerrainBackdrop(modelRoot);
  addBox(modelRoot,11.2,.22,8.7,0,-.17,0,groundMat);
  // Subtle perimeter kerb creates a raised site pad.
  const kerb=ownedMat('#b5b8a6',.96);
  addBox(modelRoot,11.35,.12,.18,0,-.05,4.31,kerb,false);
  addBox(modelRoot,11.35,.12,.18,0,-.05,-4.31,kerb,false);
  addBox(modelRoot,.18,.12,8.6,-5.57,-.05,0,kerb,false);
  addBox(modelRoot,.18,.12,8.6,5.57,-.05,0,kerb,false);
  buildingRoot=new THREE.Group();
  buildingRoot.name='SVS Kokopo building shell';
  modelRoot.add(buildingRoot);
  addHouse(buildingRoot);
  addCompoundFence(modelRoot);
  // Entry walkway and a small service driveway along the west elevation.
  addBox(modelRoot,1.65,.075,2.35,0,-.015,3.25,concrete,false);
  addBox(modelRoot,1.25,.065,4.3,-3.9,-.02,.15,ownedMat('#888f86',.98),false);
  for(let i=0;i<6;i++)addBox(modelRoot,1.24,.018,.08,-3.9,.018,-1.6+i*.55,ownedMat('#c5c6b9',.98),false);
  // Tropical palms, small shrubs and landscape rocks.
  addPalmTree(modelRoot,-4.35,-2.72,.8);
  addPalmTree(modelRoot,4.38,-2.68,.82);
  addPalmTree(modelRoot,-4.35,2.7,.74);
  addPalmTree(modelRoot,4.35,2.72,.78);
  for(const [x,z,scale] of [[-3.15,-3.2,.6],[3.15,-3.15,.64],[-3.2,3.22,.58],[3.2,3.22,.6]]){
    const shrub=new THREE.Mesh(new THREE.IcosahedronGeometry(.34,1),ownedMat('#5b875b',.96));
    shrub.position.set(x,.19,z);shrub.scale.set(1,.62,.85);shrub.castShadow=true;modelRoot.add(shrub);
    addBox(modelRoot,.62,.08,.62,x,.02,z,concrete,false);
  }
  addBollard(modelRoot,-1.48,3.42);
  addBollard(modelRoot,1.48,3.42);
  const sign=makeLabel('SVS KOKOPO · BRANCH SITE','#f1f6ee','#1b3026');
  sign.scale.set(3.1,.66,1);sign.position.set(-2.2,1.05,4.18);modelRoot.add(sign);
}

function addHighlandsPine(parent,x,z,scale=1) {
  const tree=new THREE.Group();tree.position.set(x,0,z);tree.scale.setScalar(scale);
  const trunk=new THREE.Mesh(new THREE.CylinderGeometry(.12,.2,2.65,9),ownedMat('#654b36',.96));
  trunk.position.y=1.32;trunk.castShadow=true;tree.add(trunk);
  const needles=ownedMat('#355b49',.94);
  for(let tier=0;tier<4;tier++){
    const crown=new THREE.Mesh(new THREE.ConeGeometry(1.0-tier*.16,1.55-tier*.1,10,2),needles);
    crown.position.y=1.5+tier*.62;crown.castShadow=true;crown.receiveShadow=true;tree.add(crown);
  }
  parent.add(tree);siteTrees.push(tree);return tree;
}

function buildHighlandsCompound() {
  addTerrainBackdrop(modelRoot);
  const concrete=ownedMat('#aab4aa',.96);
  const retaining=ownedMat('#777f78',.98);
  const wall=ownedMat('#a9b5a8',.9);
  const roof=ownedMat('#303d3b',.58,.16);
  const trim=ownedMat('#d0d7cb',.7);
  const glass=ownedMat('#527c7b',.22,.32);
  const dark=ownedMat('#263b35',.55,.12);

  // Raised terrace and stepped retaining edges, distinct from the Kokopo site.
  addBox(modelRoot,12.3,.28,9.7,0,-.2,0,concrete);
  addBox(modelRoot,12.55,.34,.26,0,-.05,4.84,retaining);
  addBox(modelRoot,12.55,.34,.26,0,-.05,-4.84,retaining);
  addBox(modelRoot,.26,.34,9.6,-6.15,-.05,0,retaining);
  addBox(modelRoot,.26,.34,9.6,6.15,-.05,0,retaining);

  buildingRoot=new THREE.Group();
  buildingRoot.name='SVS Hagen highlands branch shell';
  modelRoot.add(buildingRoot);
  // Broad, raised highlands branch block with a steep metal roof and sheltered porch.
  addBox(buildingRoot,5.7,2.72,4.7,0,1.46,0,wall);
  addBox(buildingRoot,5.86,.24,4.86,0,.12,0,retaining);
  addBox(buildingRoot,5.95,.12,4.94,0,2.85,0,trim);
  const roofA=new THREE.Mesh(new THREE.BoxGeometry(3.45,.2,5.25),roof);
  roofA.position.set(-1.45,3.58,0);roofA.rotation.z=.55;roofA.castShadow=true;buildingRoot.add(roofA);
  const roofB=new THREE.Mesh(new THREE.BoxGeometry(3.45,.2,5.25),roof);
  roofB.position.set(1.45,3.58,0);roofB.rotation.z=-.55;roofB.castShadow=true;buildingRoot.add(roofB);
  const ridge=new THREE.Mesh(new THREE.CylinderGeometry(.1,.1,5.35,10),dark);
  ridge.rotation.x=Math.PI/2;ridge.position.set(0,4.43,0);buildingRoot.add(ridge);
  for(const side of [-1,1]){
    const fascia=new THREE.Mesh(new THREE.BoxGeometry(3.65,.12,.13),dark);
    fascia.position.set(side*1.5,3.54,2.62);fascia.rotation.z=-side*.55;buildingRoot.add(fascia);
    for(let seam=0;seam<5;seam++){
      const x=side*(.38+seam*.43);
      const rib=new THREE.Mesh(new THREE.BoxGeometry(.035,.035,5.12),trim);
      rib.position.set(x,4.28-Math.abs(x)*.55,0);rib.rotation.z=-side*.55;buildingRoot.add(rib);
    }
  }
  // Recessed double windows, front door and canopy.
  addBox(buildingRoot,2.5,.16,1.42,0,2.72,2.92,roof);
  for(const x of [-1.08,1.08]){
    addBox(buildingRoot,.16,2.55,.18,x,1.3,3.42,trim);
    addBox(buildingRoot,1.0,.92,.07,x,1.82,2.39,glass);
    addBox(buildingRoot,1.08,.08,.1,x,2.33,2.39,trim);
    addBox(buildingRoot,1.08,.08,.1,x,1.31,2.39,trim);
    addBox(buildingRoot,.075,1.1,.1,x-.55,1.82,2.39,trim);
    addBox(buildingRoot,.075,1.1,.1,x+.55,1.82,2.39,trim);
  }
  addBox(buildingRoot,1.0,2.0,.12,0,1.08,2.42,dark);
  addBox(buildingRoot,.15,.36,.04,.31,1.1,2.5,trim);
  for(const z of [-1.25,.45]){
    addBox(buildingRoot,.08,.85,1.0,2.88,1.74,z,glass);
    for(let slat=0;slat<4;slat++)addBox(buildingRoot,.1,.045,.94,2.94,1.42+slat*.2,z,dark,false);
  }
  addDish(buildingRoot,3.65);

  // PNG highlands-style conifers, shrubs, concrete steps and perimeter fencing.
  for(const [x,z,scale] of [[-5.1,-3.7,.88],[-5.2,3.6,.82],[5.05,-3.65,.94],[5.1,3.65,.84],[0,-5.7,.78]])addHighlandsPine(modelRoot,x,z,scale);
  for(const [x,z] of [[-3.6,-3.7],[3.65,-3.7],[-3.6,3.65],[3.65,3.65]]){
    const shrub=new THREE.Mesh(new THREE.IcosahedronGeometry(.34,1),ownedMat('#52775c',.98));
    shrub.position.set(x,.2,z);shrub.scale.set(1,.58,.9);modelRoot.add(shrub);
  }
  addBox(modelRoot,2.1,.12,2.0,0,-.02,3.85,concrete,false);
  for(let step=0;step<4;step++)addBox(modelRoot,1.9,.12,.36,0,-.02+step*.13,4.35+step*.39,retaining,false);
  addCompoundFence(modelRoot);
  const siteLabel=makeLabel('SVS HAGEN · HIGHLANDS BRANCH','#eff6ee','#263a2e');
  siteLabel.scale.set(2.95,.62,1);siteLabel.position.set(0,.92,4.77);modelRoot.add(siteLabel);
}

function buildLaeOfficeCompound() {
  addTerrainBackdrop(modelRoot);
  const concrete=ownedMat('#aeb8b0',.94);
  const paving=ownedMat('#707b77',.97);
  const trim=ownedMat('#d1d9d2',.58,.2);
  addBox(modelRoot,13.4,.28,10.8,0,-.2,0,concrete);
  addBox(modelRoot,13.55,.12,10.95,0,-.06,0,ownedMat('#d0d3c7',.96),false);

  buildingRoot=new THREE.Group();
  buildingRoot.name='SVS Lae Head Office tower shell';
  modelRoot.add(buildingRoot);
  addOffice(buildingRoot);
  // Add continuous vertical sun-breakers and facade bands to the existing tower.
  for(let side of [-1,1]){
    for(let fin=0;fin<4;fin++){
      const x=side*(2.05+fin*.22);
      addBox(buildingRoot,.08,7.55,.14,x,4.05,2.42,trim,false);
    }
    addBox(buildingRoot,.14,7.8,.14,side*2.8,4.05,2.33,ownedMat('#263b3b',.58,.18),false);
  }
  for(let floor=0;floor<6;floor++){
    const y=1.1+floor*1.05;
    addBox(buildingRoot,5.5,.045,.12,0,y+.49,2.4,trim,false);
  }
  // Roof plant screen and compact ventilation units near the Starlink terminal.
  const plant=ownedMat('#7d8c87',.82);
  addBox(buildingRoot,2.05,.55,1.45,-1.45,8.75,-1.05,plant);
  addBox(buildingRoot,2.14,.1,1.54,-1.45,9.08,-1.05,roofMat);
  for(let unit=0;unit<3;unit++){
    addBox(buildingRoot,.42,.28,.38,-2.05+unit*.6,9.24,-1.05,trim);
    addBox(buildingRoot,.28,.035,.24,-2.05+unit*.6,9.4,-1.05,roofMat,false);
  }

  // Head office forecourt, reception stairs, access ramp and illuminated columns.
  addBox(modelRoot,2.8,.12,2.3,0,-.005,3.7,paving,false);
  for(let tier=0;tier<4;tier++)addBox(modelRoot,2.7,.13,.42,0,.02+tier*.13,4.65+tier*.42,concrete,false);
  addBox(modelRoot,.12,.13,3.2,-2.8,.02,1.4,concrete,false);
  addBox(modelRoot,.12,.13,3.2,2.8,.02,1.4,concrete,false);
  for(const x of [-3.35,3.35]){
    addBox(modelRoot,.28,3.2,.28,x,1.4,2.6,trim);
    addBox(modelRoot,.42,.14,.42,x,3.06,2.6,ownedMat('#293b39',.42,.28));
    const light=new THREE.Mesh(new THREE.BoxGeometry(.2,.12,.2),new THREE.MeshBasicMaterial({color:'#f2dfa9'}));
    light.position.set(x,3.14,2.6);modelRoot.add(light);
  }
  addBox(modelRoot,13.5,.38,.18,0,.12,-5.35,concrete);
  addBox(modelRoot,.18,.38,10.7,-6.65,.12,0,concrete);
  addBox(modelRoot,.18,.38,10.7,6.65,.12,0,concrete);
  for(const x of [-4.9,4.9]){
    addBox(modelRoot,1.2,.12,1.2,x,.02,3.25,ownedMat('#5e7a61',.96),false);
    addTree(modelRoot,x,3.15,.62);
  }
  addBox(modelRoot,1.8,.12,1.5,-4.6,.02,-3.5,paving,false);
  const siteLabel=makeLabel('SVS LAE · HEAD OFFICE / VPN HUB','#f1f7f1','#233630');
  siteLabel.scale.set(3.45,.66,1);siteLabel.position.set(0,.9,5.2);modelRoot.add(siteLabel);
}

function clearModel() {
  if(modelRoot) {
    scene.remove(modelRoot);
    const sharedMaterials=[wallMat,roofMat,glassMat,trimMat,darkMat,dishMat,groundMat];
    modelRoot.traverse(object=>{
      if(object.geometry)object.geometry.dispose();
      if(object.material) {
        const materials=Array.isArray(object.material)?object.material:[object.material];
        materials.forEach(material=>{
          if(!sharedMaterials.includes(material)) {
            if(material.map)material.map.dispose();
            material.dispose();
          }
        });
      }
    });
  }
  modelOwnedMaterials=[];
  modelRoot=new THREE.Group();
  scene.add(modelRoot);
  buildingRoot=null;
  signalDots=[];
  satelliteLinks=[];
  siteTrees=[];
  interiorRoot=null;
  interiorMode=false;
  wallMat.transparent=false;wallMat.opacity=1;wallMat.depthWrite=true;wallMat.needsUpdate=true;
  roofMat.transparent=false;roofMat.opacity=1;roofMat.depthWrite=true;roofMat.needsUpdate=true;
  glassMat.transparent=false;glassMat.opacity=1;glassMat.depthWrite=true;glassMat.needsUpdate=true;
}
function buildModel(site) {
  clearModel();
  rackIndicators=[];
  playerAvatar=null;
  equipmentHelper=null;
  selectedEquipment=null;
  navigationMode='orbit';
  resetMovementInput();
  updateNavigationButtons();
  if(site.id==='kokopo') {
    buildKokopoCompound();
  } else if(site.id==='hagen') {
    buildHighlandsCompound();
  } else {
    buildLaeOfficeCompound();
  }
  const dishY=site.building==='office'?8.66:4.28;
  const dishPoint=new THREE.Vector3(.55,dishY,.1);
  const routerZ=-.3;
  const cableEnd=new THREE.Vector3(3.55,site.building==='office'?.9:.48,routerZ);
  const curve=new THREE.CatmullRomCurve3([
    dishPoint,
    new THREE.Vector3(1.2,dishY+.6,-.1),
    new THREE.Vector3(2.1,dishY*.48,0),
    cableEnd
  ]);
  modelRoot.add(new THREE.Mesh(new THREE.TubeGeometry(curve,48,.027,8,false),ownedMat('#6d8660',.44)));
  for(let i=0;i<3;i++) {
    const dot=new THREE.Mesh(new THREE.SphereGeometry(.075,12,10),new THREE.MeshBasicMaterial({color:'#c3ef9d'}));
    modelRoot.add(dot);signalDots.push({mesh:dot,curve,offset:i/3});
  }
  const groundRing=new THREE.Mesh(new THREE.TorusGeometry(1.2,.025,8,50),ownedMat('#92aa7d'));
  groundRing.rotation.x=Math.PI/2;groundRing.position.set(0,.02,0);modelRoot.add(groundRing);
  buildInterior(site);
  [0,1,2].forEach(i=>addSatelliteModel(modelRoot,dishPoint,i*2.1+0.4,8.3+i*.35));
}
function setBuildingShellOpacity(opacity) {
  if(!buildingRoot)return;
  buildingRoot.traverse(object=>{
    if(!object.isMesh||!object.material)return;
    const materials=Array.isArray(object.material)?object.material:[object.material];
    materials.forEach(material=>{
      if(material.userData.infraShellBase===undefined){
        material.userData.infraShellBase={
          opacity:material.opacity,
          transparent:material.transparent,
          depthWrite:material.depthWrite
        };
      }
      const base=material.userData.infraShellBase;
      const ghosted=opacity<1;
      material.transparent=ghosted?true:base.transparent;
      material.opacity=ghosted?opacity:base.opacity;
      material.depthWrite=ghosted?false:base.depthWrite;
      material.needsUpdate=true;
    });
  });
}
function setInteriorMode(open,animate=true) {
  if(!interiorRoot||!camera||!controls)return;
  interiorMode=!!open;
  interiorRoot.visible=interiorMode;
  setBuildingShellOpacity(interiorMode?.14:1);
  if(interiorMode) {
    autoRotateBeforeInterior=autoRotate;
    autoRotate=false;controls.autoRotate=false;
    byId('infra-rotate-toggle').classList.remove('active');
    byId('infra-rotate-toggle').textContent='Auto rotation: off';
    // Move the inspection camera inside the building so the front door does not block the equipment.
    animateCameraTo(activeSite.building==='office'?[.25,3.2,6.0]:[.25,2.55,5.7],activeSite.building==='office'?[0,2.0,-.45]:[0,1.15,-.45],animate?1500:0);
  } else {
    autoRotate=autoRotateBeforeInterior;
    controls.autoRotate=autoRotate;
    byId('infra-rotate-toggle').classList.toggle('active',autoRotate);
    byId('infra-rotate-toggle').textContent='Auto rotation: '+(autoRotate?'on':'off');
    if(activeSite.building==='office')animateCameraTo([13.2,10.8,15.8],[0,4.0,0],animate?1300:0);
    else animateCameraTo([10.8,8.2,12.8],[0,1.9,0],animate?1200:0);
  }
  byId('infra-explore-interior').textContent=interiorMode?'Exterior view':'Explore interior';
  byId('infra-explore-interior').classList.toggle('active',interiorMode);
}
function resetMovementInput(){
  Object.keys(movementInput).forEach(key=>movementInput[key]=false);
  document.querySelectorAll('[data-walk-move].pressed').forEach(button=>button.classList.remove('pressed'));
}
function updateNavigationButtons(){
  canvas.dataset.navigationMode=navigationMode;
  document.querySelectorAll('[data-navigation-mode]').forEach(button=>{
    button.classList.toggle('active',button.dataset.navigationMode===navigationMode);
    button.setAttribute('aria-pressed',String(button.dataset.navigationMode===navigationMode));
  });
  const pad=byId('infra-walk-pad');if(pad)pad.hidden=navigationMode==='orbit';
  const hint=byId('infra-navigation-hint');
  if(hint)hint.textContent=navigationMode==='first-person'
    ? 'Walk: WASD / arrow keys or touch pad. Drag the scene to look around. Tap equipment to inspect.'
    : navigationMode==='third-person'
      ? 'Follow camera: move with WASD / arrow keys or touch pad. Drag to rotate the view.'
      : 'Orbit: drag to rotate, pinch or scroll to zoom. Choose First person or Third person to explore.';
}
function ensurePlayerAvatar(){
  if(playerAvatar||!modelRoot)return;
  playerAvatar=new THREE.Group();playerAvatar.name='SVS walkthrough avatar';
  const uniform=ownedMat('#263b32',.74),trim=ownedMat('#d0d9d0',.58),skin=ownedMat('#c69b7a',.84);
  const torso=new THREE.Mesh(new THREE.CapsuleGeometry(.23,.58,4,8),uniform);torso.position.y=1.03;torso.castShadow=true;playerAvatar.add(torso);
  const head=new THREE.Mesh(new THREE.SphereGeometry(.17,12,10),skin);head.position.y=1.57;head.castShadow=true;playerAvatar.add(head);
  for(const side of [-1,1]){
    const arm=new THREE.Mesh(new THREE.CapsuleGeometry(.07,.42,3,7),trim);arm.position.set(side*.31,1.05,0);arm.rotation.z=side*.1;playerAvatar.add(arm);
    const leg=new THREE.Mesh(new THREE.CapsuleGeometry(.085,.42,3,7),darkMat);leg.position.set(side*.12,.39,0);playerAvatar.add(leg);
  }
  playerAvatar.visible=false;modelRoot.add(playerAvatar);
}
function setSelectedEquipment(target){
  let object=target;while(object&&!object.userData.deviceInfo)object=object.parent;
  if(!object||!object.userData.deviceInfo)return false;
  selectedEquipment=object;
  if(equipmentHelper){modelRoot.remove(equipmentHelper);equipmentHelper.geometry?.dispose();equipmentHelper.material?.dispose();}
  equipmentHelper=new THREE.BoxHelper(object,0x84cc16);
  equipmentHelper.material.depthTest=false;equipmentHelper.material.transparent=true;equipmentHelper.material.opacity=.98;equipmentHelper.renderOrder=999;
  modelRoot.add(equipmentHelper);
  const info=object.userData.deviceInfo;
  byId('infra-equipment-title').textContent=info.title;
  byId('infra-equipment-category').textContent=info.category||'Infrastructure equipment';
  byId('infra-equipment-description').textContent=info.details||'Illustrative equipment model; no live production configuration is exposed.';
  byId('infra-equipment-info').hidden=false;
  return true;
}
function inspectEquipmentAtPointer(event){
  if(!interiorRoot||!camera)return false;
  const rect=canvas.getBoundingClientRect();if(!rect.width||!rect.height)return false;
  pointerNdc.x=((event.clientX-rect.left)/rect.width)*2-1;
  pointerNdc.y=-((event.clientY-rect.top)/rect.height)*2+1;
  raycaster.setFromCamera(pointerNdc,camera);
  for(const hit of raycaster.intersectObject(interiorRoot,true)){if(setSelectedEquipment(hit.object))return true;}
  return false;
}
function createNavigationMode(mode){
  if(mode==='orbit'){
    navigationMode='orbit';resetMovementInput();
    if(playerAvatar)playerAvatar.visible=false;
    controls.enabled=true;controls.autoRotate=autoRotate;
    if(interiorMode)setInteriorMode(false,true);else resetModel();
    updateNavigationButtons();return;
  }
  if(!camera||!controls||!modelRoot)return;
  if(cameraTweenFrame!==null){cancelAnimationFrame(cameraTweenFrame);cameraTweenFrame=null;}
  navigationMode=mode;if(!interiorMode)setInteriorMode(true,false);
  autoRotate=false;controls.autoRotate=false;controls.enabled=false;
  ensurePlayerAvatar();playerPosition.set(0,.08,1.38);playerYaw=0;playerPitch=-.16;resetMovementInput();
  if(playerAvatar)playerAvatar.visible=mode==='third-person';
  updateNavigationButtons();updateWalkCamera();
}
function updateWalkCamera(){
  canvas.dataset.navigationMode=navigationMode;
  canvas.dataset.walkPosition=playerPosition.x.toFixed(2)+','+playerPosition.y.toFixed(2)+','+playerPosition.z.toFixed(2);
  if(navigationMode==='orbit'||!camera||!controls)return;
  if(navigationMode==='first-person'){
    camera.position.set(playerPosition.x,playerPosition.y+1.58,playerPosition.z);
    const direction=new THREE.Vector3(Math.sin(playerYaw)*Math.cos(playerPitch),Math.sin(playerPitch),-Math.cos(playerYaw)*Math.cos(playerPitch));
    camera.lookAt(camera.position.clone().add(direction));
  }else{
    const distance=3.25;
    camera.position.set(playerPosition.x-Math.sin(playerYaw)*distance,playerPosition.y+2.15,playerPosition.z+Math.cos(playerYaw)*distance);
    camera.lookAt(playerPosition.x,playerPosition.y+1.08,playerPosition.z);
    if(playerAvatar){playerAvatar.position.set(playerPosition.x,playerPosition.y,playerPosition.z);playerAvatar.rotation.y=playerYaw;}
  }
}
function walkPositionBlocked(x,z){
  if(x < -1.98 || x > 1.98 || z < -1.52 || z > 1.43)return true;
  const obstacles=activeSite.building==='office'
    ? [{x:-1.55,z:.16,halfW:.51,halfD:.47},{x:0,z:.16,halfW:.51,halfD:.47},{x:1.55,z:.16,halfW:.51,halfD:.47}]
    : [{x:-1.05,z:-.05,halfW:.49,halfD:.45}];
  const radius=.2;
  return obstacles.some(box=>x>box.x-box.halfW-radius&&x<box.x+box.halfW+radius&&z>box.z-box.halfD-radius&&z<box.z+box.halfD+radius);
}
function updateWalkNavigation(delta){
  if(navigationMode==='orbit'||!camera||!controls)return;
  let forward=(movementInput.forward?1:0)-(movementInput.backward?1:0);
  let strafe=(movementInput.right?1:0)-(movementInput.left?1:0);
  if(!forward&&!strafe){updateWalkCamera();return;}
  const magnitude=Math.hypot(forward,strafe)||1;forward/=magnitude;strafe/=magnitude;
  const speed=movementInput.sprint?2.65:1.85;
  const fx=Math.sin(playerYaw),fz=-Math.cos(playerYaw),rx=Math.cos(playerYaw),rz=Math.sin(playerYaw);
  const dx=(fx*forward+rx*strafe)*speed*delta,dz=(fz*forward+rz*strafe)*speed*delta;
  const nx=playerPosition.x+dx;if(!walkPositionBlocked(nx,playerPosition.z))playerPosition.x=nx;
  const nz=playerPosition.z+dz;if(!walkPositionBlocked(playerPosition.x,nz))playerPosition.z=nz;
  updateWalkCamera();
}
function closeEquipmentInfo(){
  byId('infra-equipment-info').hidden=true;
  if(equipmentHelper){modelRoot.remove(equipmentHelper);equipmentHelper.geometry?.dispose();equipmentHelper.material?.dispose();equipmentHelper=null;}
  selectedEquipment=null;
}
document.querySelectorAll('[data-navigation-mode]').forEach(button=>button.addEventListener('click',()=>createNavigationMode(button.dataset.navigationMode)));
document.querySelectorAll('[data-walk-move]').forEach(button=>{
  const direction=button.dataset.walkMove;
  const down=event=>{event.preventDefault();movementInput[direction]=true;button.classList.add('pressed');};
  const up=event=>{event.preventDefault();movementInput[direction]=false;button.classList.remove('pressed');};
  button.addEventListener('pointerdown',down);
  ['pointerup','pointercancel','pointerleave','lostpointercapture'].forEach(name=>button.addEventListener(name,up));
});
byId('infra-equipment-close').addEventListener('click',closeEquipmentInfo);
document.addEventListener('keydown',event=>{
  const target=event.target;if(target&&(target.tagName==='INPUT'||target.tagName==='TEXTAREA'||target.isContentEditable))return;
  const mapping={KeyW:'forward',ArrowUp:'forward',KeyS:'backward',ArrowDown:'backward',KeyA:'left',ArrowLeft:'left',KeyD:'right',ArrowRight:'right'};
  const movement=mapping[event.code];
  if(movement&&navigationMode!=='orbit'){event.preventDefault();movementInput[movement]=true;}
  if(event.code==='ShiftLeft'||event.code==='ShiftRight')movementInput.sprint=true;
  if(event.code==='Escape'&&navigationMode!=='orbit')createNavigationMode('orbit');
});
document.addEventListener('keyup',event=>{
  const mapping={KeyW:'forward',ArrowUp:'forward',KeyS:'backward',ArrowDown:'backward',KeyA:'left',ArrowLeft:'left',KeyD:'right',ArrowRight:'right'};
  const movement=mapping[event.code];if(movement)movementInput[movement]=false;
  if(event.code==='ShiftLeft'||event.code==='ShiftRight')movementInput.sprint=false;
});
function releaseWalkPadPointers(){
  document.querySelectorAll('[data-walk-move].pressed').forEach(button=>{
    movementInput[button.dataset.walkMove]=false;
    button.classList.remove('pressed');
  });
}
document.addEventListener('pointerup',releaseWalkPadPointers,true);
document.addEventListener('pointercancel',releaseWalkPadPointers,true);
window.addEventListener('blur',resetMovementInput);
function animateCameraTo(position,target,duration=1200) {
  if(!camera||!controls)return;
  if(cameraTweenFrame!==null){cancelAnimationFrame(cameraTweenFrame);cameraTweenFrame=null;}
  const fromPosition=camera.position.clone();
  const fromTarget=controls.target.clone();
  const toPosition=new THREE.Vector3(...position);
  const toTarget=new THREE.Vector3(...target);
  controls.enabled=false;
  const start=performance.now();
  const step=(now)=>{
    const raw=duration===0?1:Math.min(1,(now-start)/duration);
    const eased=raw*raw*(3-2*raw);
    camera.position.lerpVectors(fromPosition,toPosition,eased);
    controls.target.lerpVectors(fromTarget,toTarget,eased);
    controls.update();
    if(raw<1)cameraTweenFrame=requestAnimationFrame(step);
    else{cameraTweenFrame=null;controls.enabled=navigationMode==='orbit';}
  };
  cameraTweenFrame=requestAnimationFrame(step);
}
function enterBuildingInterior() {
  setInteriorMode(!interiorMode,true);
}
byId('infra-explore-interior').addEventListener('click',enterBuildingInterior);
canvas.addEventListener('pointerdown',event=>{
  if(navigationMode!=='orbit'){
    lookPointerId=event.pointerId;lookPointerLast={x:event.clientX,y:event.clientY,startX:event.clientX,startY:event.clientY};
    canvas.setPointerCapture?.(event.pointerId);return;
  }
  modelPointerStart={x:event.clientX,y:event.clientY};
});
canvas.addEventListener('pointermove',event=>{
  if(navigationMode==='orbit'||lookPointerId!==event.pointerId||!lookPointerLast)return;
  const dx=event.clientX-lookPointerLast.x,dy=event.clientY-lookPointerLast.y;
  lookPointerLast.x=event.clientX;lookPointerLast.y=event.clientY;
  playerYaw-=dx*.006;playerPitch=Math.max(-.72,Math.min(.48,playerPitch-dy*.0045));updateWalkCamera();
});
const finishCanvasPointer=event=>{
  if(navigationMode!=='orbit'&&lookPointerId===event.pointerId&&lookPointerLast){
    const distance=Math.hypot(event.clientX-lookPointerLast.startX,event.clientY-lookPointerLast.startY);
    lookPointerId=null;lookPointerLast=null;if(distance<8)inspectEquipmentAtPointer(event);return;
  }
  if(!modelPointerStart)return;
  const distance=Math.hypot(event.clientX-modelPointerStart.x,event.clientY-modelPointerStart.y);
  modelPointerStart=null;if(distance>7||!camera||!modelRoot)return;
  if(interiorMode){inspectEquipmentAtPointer(event);return;}
  const rect=canvas.getBoundingClientRect();
  pointerNdc.x=((event.clientX-rect.left)/rect.width)*2-1;pointerNdc.y=-((event.clientY-rect.top)/rect.height)*2+1;
  raycaster.setFromCamera(pointerNdc,camera);
  const hit=raycaster.intersectObject(modelRoot,true).find(item=>item.object.userData.selectableBuilding);
  if(hit)enterBuildingInterior();
};
canvas.addEventListener('pointerup',finishCanvasPointer);
canvas.addEventListener('pointercancel',finishCanvasPointer);


try {
  renderer = new THREE.WebGLRenderer({canvas,antialias:true,alpha:false,powerPreference:'high-performance'});
  const compactHardware=window.matchMedia('(max-width: 760px)').matches || (navigator.hardwareConcurrency||8)<6;
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1,compactHardware?1.65:2));
  renderer.shadowMap.enabled = true;
  renderer.shadowMap.type = THREE.PCFSoftShadowMap;
  renderer.outputColorSpace = THREE.SRGBColorSpace;
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.12;
  scene = new THREE.Scene();
  scene.background = new THREE.Color('#a9c8d2');
  scene.fog = new THREE.FogExp2('#b8c9bd',.018);
  camera = new THREE.PerspectiveCamera(42,1,.1,120);
  camera.position.set(10.8,8.2,12.8);
  scene.add(new THREE.HemisphereLight('#e8f5ff','#51634b',1.75));
  const keyLight = new THREE.DirectionalLight('#fff1d6',3.05);
  keyLight.position.set(9,16,7); keyLight.castShadow=true;
  keyLight.shadow.mapSize.set(compactHardware?1024:2048,compactHardware?1024:2048);
  keyLight.shadow.camera.left=-18;keyLight.shadow.camera.right=18;keyLight.shadow.camera.top=18;keyLight.shadow.camera.bottom=-18;
  keyLight.shadow.bias=-.00035;keyLight.shadow.normalBias=.025;scene.add(keyLight);
  const fillLight = new THREE.DirectionalLight('#a8d5e3',.95);
  fillLight.position.set(-9,8,-8);scene.add(fillLight);
  const rimLight = new THREE.DirectionalLight('#d5f0c9',.55);
  rimLight.position.set(2,7,12);scene.add(rimLight);
  controls = new OrbitControls(camera,renderer.domElement);
  controls.enableDamping = true;
  controls.dampingFactor = .055;
  controls.minDistance = 4.8;
  controls.maxDistance = 32;
  controls.maxPolarAngle = Math.PI/2.015;
  controls.target.set(0,1.9,0);
  controls.autoRotate = true;
  controls.autoRotateSpeed = .48;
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
    const delta=Math.min(clock.getDelta(),.05),elapsed=clock.elapsedTime;
    if(navigationMode==='orbit')controls.update();else updateWalkNavigation(delta);
    signalDots.forEach(({mesh,curve,offset,speed=.15})=>mesh.position.copy(curve.getPoint((elapsed*speed+offset)%1)));
    rackIndicators.forEach(({mesh,phase})=>{
      const pulse=.65+Math.max(0,Math.sin(elapsed*2.6+phase))*.35;
      mesh.scale.setScalar(.72+pulse*.35);mesh.material.opacity=pulse;
    });
    if(equipmentHelper)equipmentHelper.update();
    updateSatelliteLinks(elapsed);
    renderer.render(scene,camera);
    const fallbackArt=byId('infra-3d-fallback');
    if(fallbackArt && !fallbackArt.hidden)fallbackArt.hidden=true;
  });
} catch (error) {
  byId('infra-model-kind').textContent = '3D preview unavailable in this browser';
  const fallbackNote=document.createElement('div'); fallbackNote.className='infra-webgl-note'; fallbackNote.textContent='Interactive 3D unavailable; site illustration remains visible.'; modelWrap.appendChild(fallbackNote);
  console.error('SVS 3D model:',error);
}

function resetModel() {
  if (!camera || !controls) return;
  if(navigationMode!=='orbit'){createNavigationMode('orbit');return;}
  if(interiorMode)setInteriorMode(false,true);
  else if(activeSite.building==='office')animateCameraTo([13.2,10.8,15.8],[0,4.0,0],1050);
  else animateCameraTo([10.8,8.2,12.8],[0,1.9,0],900);
}
function selectSite(id, moveMap = true) {
  if(navigationMode!=='orbit')createNavigationMode('orbit');
  closeEquipmentInfo();
  const site = sites[id] || sites.kokopo;
  activeSite = site;
  refreshSitePanel(site);
  if (scene) buildModel(site);
  resetModel();
  byId('infra-explore-interior').textContent='Explore interior';
  byId('infra-explore-interior').classList.remove('active');
  document.querySelectorAll('[data-map-site]').forEach(button => {
    button.classList.toggle('active',button.dataset.mapSite===id);
  });
  document.querySelectorAll('.infra-map-marker').forEach(marker => {
    marker.classList.toggle('is-active',marker.dataset.siteId===id);
  });
  const mapInstance=satelliteMapInstance || window.svsMap;
  if(svsGameWorldActive){
    svsWorldActiveSite=site.id;
    focusSVSWorldSite(site.id,true);
  }else if(moveMap && mapInstance){
    svsWorldActiveSite=site.id;
    mapInstance.flyTo({center:[site.lng,site.lat],zoom:15.8,pitch:66,bearing:-18,duration:1500});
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


async function initializeSatelliteMap() {
  const mapStatus=byId('infra-map-status');
  const mapContainer=byId('infra-map');
  try {
    const map=new maplibregl.Map({
      container:'infra-map',
      center:[147.25,-5.35],
      zoom:4.85,
      minZoom:3.5,
      // PNG site imagery is natively populated to about z19; cap at 18.5 to avoid blank/overscaled closeups.
      maxZoom:18.5,
      maxPitch:82,
      pitch:54,
      bearing:-17,
      antialias:true,
      // The Three.js terrain renderer samples this live satellite canvas as its ground texture.
      canvasContextAttributes:{antialias:true},
      attributionControl:{compact:true},
      style:{
        version:8,
        glyphs:'https://tiles.openfreemap.org/fonts/{fontstack}/{range}.pbf',
        sources:{
          satellite:{
            type:'raster',
            tiles:['https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'],
            tileSize:256,
            // Verified Esri imagery around all three SVS sites is available through z17.
            // At z18–19 Esri returns HTTP 200 placeholder tiles, so overscale real z17 imagery.
            maxzoom:17,
            attribution:'Imagery © Esri, Maxar, Earthstar Geographics; place and building data © OpenStreetMap contributors / OpenFreeMap and contributors'
          },
          terrainSource:{
            type:'raster-dem',
            tiles:['https://s3.amazonaws.com/elevation-tiles-prod/terrarium/{z}/{x}/{y}.png'],
            tileSize:256,
            maxzoom:15,
            encoding:'terrarium',
            attribution:'Terrain © AWS Elevation Tiles / Mapzen'
          },
        },
        layers:[
          {id:'satellite-imagery',type:'raster',source:'satellite',paint:{
            'raster-opacity':1,
            'raster-fade-duration':0,
            'raster-contrast':0.06,
            'raster-saturation':0.04,
            'raster-brightness-min':0.015,
            'raster-brightness-max':0.985
          }}
        ]
      }
    });
    satelliteMapInstance=map;
    window.svsMap=map;
    map.addControl(new maplibregl.NavigationControl({visualizePitch:true}),'top-right');
    map.addControl(new maplibregl.ScaleControl({unit:'metric'}),'bottom-left');

    const markerButtons=[];
    map.on('load',()=>{
      // Reassert the shared map handle after MapLibre completes initialization.
      satelliteMapInstance=map;
      window.svsMap=map;
      window.__SVS_MAP__=map;
      try {
        map.setTerrain({source:'terrainSource',exaggeration:1.65});
      } catch(terrainError) {
        console.warn('SVS terrain layer unavailable:',terrainError);
      }

      try {
        map.addLayer({
          id:'svs-terrain-hillshade',
          type:'hillshade',
          source:'terrainSource',
          paint:{
            'hillshade-illumination-direction':315,
            'hillshade-illumination-altitude':42,
            'hillshade-exaggeration':0.38,
            'hillshade-shadow-color':'#263b35',
            'hillshade-highlight-color':'#edf4df',
            'hillshade-accent-color':'#728b78'
          }
        });
      } catch(hillshadeError) {
        console.warn('SVS hillshade layer unavailable:',hillshadeError);
      }

      try {
        map.setSky({
          'sky-color':'#8fc8f1',
          'sky-horizon-blend':0.42,
          'horizon-color':'#eaf3ef',
          'horizon-fog-blend':0.22,
          'fog-color':'#d5e3e5',
          'fog-ground-blend':0.12,
          'atmosphere-blend':['interpolate',['linear'],['zoom'],0,1,7,0.85,11,0.25,14,0]
        });
        map.setFog({
          range:[0.8,10],
          color:'#dce9e8',
          'horizon-blend':0.16,
          'space-color':'#14283a',
          'star-intensity':0
        });
      } catch(atmosphereError) {
        console.warn('SVS atmospheric sky/fog unavailable:',atmosphereError);
      }

      map.addSource('osm-fallback',{type:'raster',tiles:['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],tileSize:256,attribution:'© OpenStreetMap contributors'});
      map.addLayer({
        id:'osm-fallback-layer',type:'raster',source:'osm-fallback',
        paint:{'raster-opacity':1,'raster-fade-duration':0}
      },'satellite-imagery');

      // OpenFreeMap vector tiles add mapped towns, waterways, roads and building footprints
      // on top of the Esri satellite layer. Building heights appear where OSM has height data.
      map.addSource('openfreemap',{type:'vector',url:'https://tiles.openfreemap.org/planet'});
      map.addLayer({
        id:'svs-place-labels',
        source:'openfreemap',
        'source-layer':'place',
        type:'symbol',
        minzoom:4,
        layout:{
          'text-field':['coalesce',['get','name:en'],['get','name']],
          'text-font':['Noto Sans Regular'],
          'text-size':['interpolate',['linear'],['zoom'],4,10,11,14,15,17],
          'text-max-width':8,
          'text-padding':3
        },
        paint:{
          'text-color':'#fffef4',
          'text-halo-color':'rgba(15,24,20,.9)',
          'text-halo-width':1.6
        }
      });
      map.addLayer({
        id:'svs-water-polygons',
        source:'openfreemap',
        'source-layer':'water',
        type:'fill',
        paint:{'fill-color':'#338bb6','fill-opacity':.2}
      });
      map.addLayer({
        id:'svs-waterways',
        source:'openfreemap',
        'source-layer':'waterway',
        type:'line',
        minzoom:7,
        paint:{'line-color':'#68c4e8','line-width':['interpolate',['linear'],['zoom'],7,1,15,3.2],'line-opacity':.82}
      });
      map.addLayer({
        id:'svs-road-casing',
        source:'openfreemap',
        'source-layer':'transportation',
        type:'line',
        minzoom:9,
        layout:{'line-cap':'round','line-join':'round'},
        paint:{
          'line-color':'rgba(24,38,35,.78)',
          'line-width':['interpolate',['linear'],['zoom'],9,.8,13,1.8,17,5.2,20,8],
          'line-opacity':.58
        }
      });
      map.addLayer({
        id:'svs-roads',
        source:'openfreemap',
        'source-layer':'transportation',
        type:'line',
        minzoom:9,
        layout:{'line-cap':'round','line-join':'round'},
        paint:{
          'line-color':['match',['get','class'],
            'motorway','#f3c27d',
            'trunk','#f5d19a',
            'primary','#f5d9a6',
            'secondary','#f1e2bd',
            'tertiary','#e8e3d4',
            'minor','#e3e2d8',
            'service','#d9ddd3',
            '#e8e4d8'
          ],
          'line-width':['interpolate',['linear'],['zoom'],
            9,.35,12,.8,15,1.65,18,3.2,20,4.2
          ],
          'line-opacity':.96
        }
      });
      map.addLayer({
        id:'svs-3d-buildings',
        source:'openfreemap',
        'source-layer':'building',
        type:'fill-extrusion',
        minzoom:13.2,
        // Include mapped footprints even when OSM has no height tags. The
        // Three.js builder assigns a conservative low-rise fallback height.
        paint:{
          'fill-extrusion-color':['match',['get','building'],
            'industrial','#8f9b91',
            'warehouse','#9aa79a',
            'commercial','#c6c7b5',
            'retail','#c7c4b2',
            'apartments','#b7c1b0',
            'house','#c8cbb7',
            'residential','#c4c8b7',
            '#aebcae'
          ],
          'fill-extrusion-height':['to-number',['coalesce',['get','render_height'],['get','height'],['*',['to-number',['coalesce',['get','building:levels'],['get','levels'],1]],3]],3],
          'fill-extrusion-base':['to-number',['coalesce',['get','render_min_height'],['get','min_height'],0],0],
          'fill-extrusion-opacity':.94,
          'fill-extrusion-vertical-gradient':true
        }
      });
      map.addLayer({
        id:'svs-road-labels',
        source:'openfreemap',
        'source-layer':'transportation_name',
        type:'symbol',
        minzoom:14.2,
        layout:{
          'symbol-placement':'line',
          'text-field':['coalesce',['get','name:en'],['get','name']],
          'text-font':['Noto Sans Regular'],
          'text-size':['interpolate',['linear'],['zoom'],14,9,18,12,21,14],
          'text-max-angle':35,
          'text-padding':3
        },
        paint:{
          'text-color':'#fff8dc',
          'text-halo-color':'rgba(22,32,28,.92)',
          'text-halo-width':1.5
        }
      });

      // VPN route endpoints reuse the same WGS84 longitude/latitude pairs as the site pins.
      const siteCoordinate=site=>[site.lng,site.lat];
      const siteCoordinates={
        kokopo:siteCoordinate(sites.kokopo),
        hagen:siteCoordinate(sites.hagen),
        lae:siteCoordinate(sites.lae)
      };
      map.addSource('vpn-lines',{type:'geojson',data:{
        type:'FeatureCollection',
        features:[
          {type:'Feature',properties:{name:'Kokopo ↔ Lae HO WireGuard'},geometry:{type:'LineString',coordinates:[siteCoordinates.kokopo,siteCoordinates.lae]}},
          {type:'Feature',properties:{name:'Hagen ↔ Lae HO WireGuard'},geometry:{type:'LineString',coordinates:[siteCoordinates.hagen,siteCoordinates.lae]}}
        ]
      }});
      // Draw the two WireGuard legs as a high-contrast route above the map's
      // raster, terrain, road, water and building layers so they remain visible at every zoom.
      map.addLayer({
        id:'vpn-lines-casing',type:'line',source:'vpn-lines',
        minzoom:3,
        layout:{'line-cap':'round','line-join':'round','visibility':'visible'},
        paint:{
          'line-color':'#fff7f7',
          'line-width':['interpolate',['linear'],['zoom'],3,7,6,8,12,9,18,11],
          'line-opacity':.98,
          'line-dasharray':[2,2]
        }
      });
      map.addLayer({
        id:'vpn-lines-layer',type:'line',source:'vpn-lines',
        minzoom:3,
        layout:{'line-cap':'round','line-join':'round','visibility':'visible'},
        paint:{
          'line-color':'#ef3038',
          'line-width':['interpolate',['linear'],['zoom'],3,4.5,6,5,12,6,18,7.5],
          'line-opacity':1,
          'line-dasharray':[2,2]
        }
      });
      // A subtle continuous red underlay guarantees a readable connection between
      // Kokopo → Lae HO and Lae HO → Hagen even when dash segments fall between pixels.
      map.addLayer({
        id:'vpn-lines-visible-core',type:'line',source:'vpn-lines',
        minzoom:3,
        layout:{'line-cap':'round','line-join':'round','visibility':'visible'},
        paint:{
          'line-color':'#ef3038',
          'line-width':['interpolate',['linear'],['zoom'],3,2.4,6,2.8,12,3.5,18,4.5],
          'line-opacity':.98
        }
      });
      // Explicitly promote the route stack above every style layer.
      map.moveLayer('vpn-lines-casing');
      map.moveLayer('vpn-lines-visible-core');
      map.moveLayer('vpn-lines-layer');
      map.setLayoutProperty('vpn-lines-casing','visibility','visible');
      map.setLayoutProperty('vpn-lines-visible-core','visibility','visible');
      map.setLayoutProperty('vpn-lines-layer','visibility','visible');

      // SVG overlay keeps the logical WireGuard links visible over pitched 3D terrain.
      // It uses MapLibre's live projection, so each endpoint stays aligned to its site pin.
      const routeSvgNamespace='http://www.w3.org/2000/svg';
      const routeOverlay=document.createElementNS(routeSvgNamespace,'svg');
      routeOverlay.setAttribute('class','infra-vpn-route-overlay');
      routeOverlay.setAttribute('aria-hidden','true');
      routeOverlay.style.position='absolute';
      routeOverlay.style.inset='0';
      routeOverlay.style.width='100%';
      routeOverlay.style.height='100%';
      routeOverlay.style.overflow='hidden';
      routeOverlay.style.pointerEvents='none';
      routeOverlay.style.zIndex='0';
      const routeSegments=[
        {id:'kokopo-to-lae',coordinates:[siteCoordinates.kokopo,siteCoordinates.lae]},
        {id:'hagen-to-lae',coordinates:[siteCoordinates.hagen,siteCoordinates.lae]}
      ];
      const routeSvgPaths=routeSegments.map(segment=>{
        const group=document.createElementNS(routeSvgNamespace,'g');
        group.setAttribute('data-route-id',segment.id);
        const casing=document.createElementNS(routeSvgNamespace,'path');
        casing.setAttribute('fill','none');
        casing.setAttribute('stroke','#fff7f7');
        casing.setAttribute('stroke-width','9');
        casing.setAttribute('stroke-linecap','round');
        casing.setAttribute('stroke-linejoin','round');
        casing.setAttribute('stroke-dasharray','12 8');
        casing.setAttribute('opacity','.98');
        const red=document.createElementNS(routeSvgNamespace,'path');
        red.setAttribute('fill','none');
        red.setAttribute('stroke','#ef3038');
        red.setAttribute('stroke-width','5.5');
        red.setAttribute('stroke-linecap','round');
        red.setAttribute('stroke-linejoin','round');
        red.setAttribute('stroke-dasharray','12 8');
        red.setAttribute('opacity','1');
        group.append(casing,red);
        routeOverlay.appendChild(group);
        return {segment,casing,red};
      });
      // Insert after the WebGL canvas so the SVG is visible; markers are appended afterwards and stay on top.
      map.getCanvasContainer().appendChild(routeOverlay);
      const updateRouteOverlay=()=>{
        const width=map.getContainer().clientWidth;
        const height=map.getContainer().clientHeight;
        if(!width||!height)return;
        routeOverlay.setAttribute('viewBox','0 0 '+width+' '+height);
        routeSvgPaths.forEach(({segment,casing,red})=>{
          const pathData=segment.coordinates.map((coordinate,index)=>{
            const point=map.project(coordinate);
            return (index===0?'M ':'L ')+point.x.toFixed(2)+' '+point.y.toFixed(2);
          }).join(' ');
          casing.setAttribute('d',pathData);
          red.setAttribute('d',pathData);
        });
      };
      map.on('render',updateRouteOverlay);
      map.on('resize',updateRouteOverlay);
      map.on('move',updateRouteOverlay);
      map.once('idle',updateRouteOverlay);
      updateRouteOverlay();

      const siteMapMarkers=[];
      Object.values(sites).forEach((site,index)=>{
        const marker=document.createElement('button');
        marker.type='button';
        marker.className='infra-map-marker';
        marker.style.zIndex='3';
        marker.dataset.siteId=site.id;
        marker.classList.toggle('is-active',site.id===activeSite.id);
        marker.style.setProperty('--infra-pin-color',site.pinColor);
        marker.style.color=site.pinColor;
        marker.innerHTML='<svg class="infra-map-pin" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11 19.9451C6.50005 19.4476 3 15.6326 3 11C3 6.02944 7.02944 2 12 2C16.9706 2 21 6.02944 21 11C21 15.6326 17.5 19.4476 13 19.9451V24H11V19.9451Z"></path></svg>';
        marker.title=site.starlinkLabel+' · '+site.lat.toFixed(7)+', '+site.lng.toFixed(7);
        marker.setAttribute('aria-label','Select '+site.starlinkLabel+' location');
        marker.addEventListener('click',()=>{
          markerButtons.forEach(button=>button.classList.toggle('is-active',button===marker));
          selectSite(site.id,false);
        });
        markerButtons.push(marker);
        const mapMarker=new maplibregl.Marker({element:marker,anchor:'bottom',offset:[0,0]})
          .setLngLat([site.lng,site.lat])
          .setPopup(new maplibregl.Popup({offset:20}).setHTML(
            '<strong>'+site.starlinkLabel+'</strong><br>'+site.region+'<br><small>'+site.lat.toFixed(7)+', '+site.lng.toFixed(7)+'</small>'
          )).addTo(map);
        siteMapMarkers.push({marker:mapMarker,site});
      });
      const syncSiteMarkerAltitudes=()=>{
        siteMapMarkers.forEach(({marker,site})=>{
          if(typeof marker.setAltitude!=='function')return;
          const elevation=map.queryTerrainElevation([site.lng,site.lat],{exaggerated:false});
          if(Number.isFinite(elevation))marker.setAltitude(elevation);
        });
      };
      map.on('idle',syncSiteMarkerAltitudes);
      map.on('moveend',syncSiteMarkerAltitudes);
      syncSiteMarkerAltitudes();
      svsMapLayersReady=true;
      map.resize();
      map.fitBounds([[sites.hagen.lng,sites.hagen.lat],[sites.kokopo.lng,sites.kokopo.lat]],{
        padding:{top:48,bottom:48,left:48,right:48},duration:650,maxZoom:5.25,pitch:52
      });
      // The map is intentionally hidden while the 3D world is the default.
      // Waiting for MapLibre's idle event here can deadlock startup because a
      // hidden map may never reach a paint/idle cycle. Initialize Three.js as
      // soon as the style is loaded; its own container is already visible.
      if(svsGameWorldActive){
        mapStatus.dataset.state='loading';
        mapStatus.textContent='Preparing the realistic 3D regional world…';
        requestAnimationFrame(()=>requestAnimationFrame(()=>{
          if(svsGameWorldActive)setSVSGameWorldMode(true);
        }));
      }else{
        mapStatus.dataset.state='ready';
        mapStatus.textContent='Satellite imagery ready · 3D terrain enabled · mapped buildings, rivers and roads appear where source data exists.';
      }
      byId('infra-map-buildings').classList.add('active');
    });
    map.on('error',event=>{
      // A transient error for one tile must never switch off the full satellite
      // layer. The OSM underlay fills uncovered tile areas without removing imagery.
      console.warn('SVS map tile or vector source:',event.error||event);
    });
    map.on('idle',()=>{
      if(mapStatus.dataset.state==='loading') {
        mapStatus.dataset.state='ready';
        mapStatus.textContent='Map ready · satellite imagery, terrain and geographic overlays are loading as you zoom.';
      }
    });

    document.querySelectorAll('[data-map-site]').forEach(button=>button.addEventListener('click',()=>{
      const id=button.dataset.mapSite;
      document.querySelectorAll('[data-map-site]').forEach(item=>item.classList.toggle('active',item===button));
      if(svsGameWorldActive){
        if(id==='all')focusSVSWorldSite('all',true);
        else selectSite(id,false);
        return;
      }
      if(id==='all') {
        map.fitBounds([[sites.hagen.lng,sites.hagen.lat],[sites.kokopo.lng,sites.kokopo.lat]],{
          padding:{top:52,bottom:52,left:48,right:48},
          duration:950,maxZoom:5.25,pitch:52,bearing:-17
        });
      } else {
        const site=sites[id];
        selectSite(id,false);
        map.flyTo({center:[site.lng,site.lat],zoom:16.4,pitch:68,bearing:-18,duration:1600});
      }
    }));
    byId('infra-map-tilt').addEventListener('click',()=>{
      if(svsGameWorldActive&&svsGameWorld){
        const tilted=byId('infra-map-tilt').classList.contains('active');
        const world=svsGameWorld;
        if(tilted){
          world.controls.maxPolarAngle=.12;
          world.camera.position.set(world.controls.target.x,world.controls.target.y+world.cameraDistance,world.controls.target.z+.01);
        }else{
          world.controls.maxPolarAngle=Math.PI*.492;
          world.camera.position.set(world.controls.target.x+world.cameraDistance*.46,world.controls.target.y+world.cameraDistance*.72,world.controls.target.z+world.cameraDistance*.72);
        }
        world.controls.update();
        byId('infra-map-tilt').textContent='3D tilt: '+(tilted?'off':'on');
        byId('infra-map-tilt').classList.toggle('active',!tilted);
        return;
      }
      const tilted=map.getPitch()<20;
      map.easeTo({pitch:tilted?62:0,bearing:tilted?-18:0,duration:850});
      byId('infra-map-tilt').textContent='3D tilt: '+(tilted?'on':'off');
      byId('infra-map-tilt').classList.toggle('active',tilted);
    });
    byId('infra-map-buildings').addEventListener('click',()=>{
      const visible=map.getLayoutProperty('svs-3d-buildings','visibility')!=='none';
      map.setLayoutProperty('svs-3d-buildings','visibility',visible?'none':'visible');
      if(svsGameWorldActive&&svsGameWorld){
        svsGameWorld.buildings.visible=!visible;
        map.redraw();
        if(svsGameWorld.terrainTexture){
          map.once('idle',()=>{if(svsGameWorld?.terrainTexture)svsGameWorld.terrainTexture.needsUpdate=true;});
        }
      }
      byId('infra-map-buildings').textContent='3D buildings: '+(visible?'off':'on');
      byId('infra-map-buildings').classList.toggle('active',!visible);
    });
    byId('infra-map-globe').addEventListener('click',()=>{
      if(svsGameWorldActive)return;
      const current=map.getProjection()?.type||'mercator';
      const globe=current!=='globe';
      map.setProjection({type:globe?'globe':'mercator'});
      map.easeTo({pitch:globe?28:56,duration:950});
      byId('infra-map-globe').textContent='Globe view: '+(globe?'on':'off');
      byId('infra-map-globe').classList.toggle('active',globe);
    });
  } catch(error) {
    console.error('SVS MapLibre initialisation failed:',error);
    mapStatus.dataset.state='error';
    mapStatus.textContent='The interactive map could not be started in this browser. Open the current site in Google satellite view or Street View using the site links above.';
    mapContainer.innerHTML='<div class="infra-map-fallback"><b>Map unavailable in this browser</b><span>Google satellite and Street View links remain available for each installation.</span><a href="'+satelliteUrl(activeSite)+'" target="_blank" rel="noopener">Open '+activeSite.title+' satellite view ↗</a></div>';
  }
}
initializeSatelliteMap();


refreshSitePanel(activeSite);


/* -------------------------------------------------------------------------
 * SVS REALISTIC 3D SATELLITE WORLD
 *
 * Three.js renders a true orbitable terrain mesh. The mesh uses the live
 * Esri satellite map canvas as its texture and samples AWS Terrarium elevation
 * through MapLibre. Real OpenFreeMap building footprints are extruded into
 * 3D meshes at site zoom levels; roads, rivers, coastlines and vegetation
 * remain aligned to the satellite texture.
 * ---------------------------------------------------------------------- */
let svsGameWorld=null;
let svsGameWorldActive=true;
let svsWorldBuildToken=0;
let svsWorldActiveSite='all';

const SVS_WORLD_SIZE=640;
const SVS_MERCATOR_RADIUS=6378137;
const svsMercatorX=lng=>SVS_MERCATOR_RADIUS*lng*Math.PI/180;
const svsMercatorY=lat=>SVS_MERCATOR_RADIUS*Math.log(Math.tan(Math.PI/4+lat*Math.PI/360));
const svsLatitudeFromMercator=y=>(2*Math.atan(Math.exp(y/SVS_MERCATOR_RADIUS))-Math.PI/2)*180/Math.PI;

// Natural Earth 1:110m country outline (public-domain geography). These four
// polygons include mainland New Guinea, New Britain, New Ireland, Bougainville
// and the principal outlying island groups of Papua New Guinea.
const SVS_PNG_RINGS=[
 [[141.00021,-2.600151],[142.735247,-3.289153],[144.583971,-3.861418],[145.27318,-4.373738],[145.829786,-4.876498],[145.981922,-5.465609],[147.648073,-6.083659],[147.891108,-6.614015],[146.970905,-6.721657],[147.191874,-7.388024],[148.084636,-8.044108],[148.734105,-9.104664],[149.306835,-9.071436],[149.266631,-9.514406],[150.038728,-9.684318],[149.738798,-9.872937],[150.801628,-10.293687],[150.690575,-10.582713],[150.028393,-10.652476],[149.78231,-10.393267],[148.923138,-10.280923],[147.913018,-10.130441],[147.135443,-9.492444],[146.567881,-8.942555],[146.048481,-8.067414],[144.744168,-7.630128],[143.897088,-7.91533],[143.286376,-8.245491],[143.413913,-8.983069],[142.628431,-9.326821],[142.068259,-9.159596],[141.033852,-9.117893],[141.017057,-5.859022],[141.00021,-2.600151]],
 [[152.640017,-3.659983],[153.019994,-3.980015],[153.140038,-4.499983],[152.827292,-4.766427],[152.638673,-4.176127],[152.406026,-3.789743],[151.953237,-3.462062],[151.384279,-3.035422],[150.66205,-2.741486],[150.939965,-2.500002],[151.479984,-2.779985],[151.820015,-2.999972],[152.239989,-3.240009],[152.640017,-3.659983]],
 [[151.30139,-5.840728],[150.754447,-6.083763],[150.241197,-6.317754],[149.709963,-6.316513],[148.890065,-6.02604],[148.318937,-5.747142],[148.401826,-5.437756],[149.298412,-5.583742],[149.845562,-5.505503],[149.99625,-5.026101],[150.139756,-5.001348],[150.236908,-5.53222],[150.807467,-5.455842],[151.089672,-5.113693],[151.647881,-4.757074],[151.537862,-4.167807],[152.136792,-4.14879],[152.338743,-4.312966],[152.318693,-4.867661],[151.982796,-5.478063],[151.459107,-5.56028],[151.30139,-5.840728]],
 [[154.759991,-5.339984],[155.062918,-5.566792],[155.547746,-6.200655],[156.019965,-6.540014],[155.880026,-6.819997],[155.599991,-6.919991],[155.166994,-6.535931],[154.729192,-5.900828],[154.514114,-5.139118],[154.652504,-5.042431],[154.759991,-5.339984]]
];
function svsPointInRing(lng,lat,ring){
 let inside=false;
 for(let i=0,j=ring.length-1;i<ring.length;j=i++){
   const xi=ring[i][0],yi=ring[i][1],xj=ring[j][0],yj=ring[j][1];
   const crosses=((yi>lat)!==(yj>lat))&&(lng<(xj-xi)*(lat-yi)/(yj-yi||1e-12)+xi);
   if(crosses)inside=!inside;
 }
 return inside;
}
function svsIsPointInPNG(lng,lat){
 return SVS_PNG_RINGS.some(ring=>svsPointInRing(lng,lat,ring));
}

function updateSVSWorldFocusLabel(id='all'){
  const label=byId('infra-world-focus-label');
  if(!label)return;
  if(id==='all'){
    label.textContent='PAPUA NEW GUINEA · NATIONAL 3D OVERVIEW';
    return;
  }
  const site=sites[id];
  label.textContent=site
    ? site.title.toUpperCase()+' · REAL SATELLITE TERRAIN'
    : 'PAPUA NEW GUINEA · REGIONAL OVERVIEW';
}

function makeSVSWorldLabel(textValue){
  const canvas=document.createElement('canvas');
  canvas.width=640;canvas.height=144;
  const ctx=canvas.getContext('2d');
  ctx.fillStyle='rgba(9,22,29,.86)';
  ctx.beginPath();ctx.roundRect(7,7,626,130,22);ctx.fill();
  ctx.strokeStyle='rgba(232,245,236,.26)';ctx.lineWidth=3;ctx.stroke();
  ctx.fillStyle='#f7fbf6';ctx.font='700 42px Arial,sans-serif';
  ctx.textAlign='center';ctx.textBaseline='middle';ctx.fillText(textValue,320,73,580);
  const texture=new THREE.CanvasTexture(canvas);
  texture.colorSpace=THREE.SRGBColorSpace;
  const sprite=new THREE.Sprite(new THREE.SpriteMaterial({map:texture,transparent:true,depthWrite:false}));
  sprite.scale.set(22,5,1);
  sprite.userData.disposeTexture=texture;
  return sprite;
}

function disposeSVSWorldGroup(group){
  if(!group)return;
  group.traverse(object=>{
    if(object.geometry)object.geometry.dispose();
    if(object.material){
      const materials=Array.isArray(object.material)?object.material:[object.material];
      materials.forEach(material=>{
        if(material.map)material.map.dispose();
        material.dispose();
      });
    }
  });
  group.clear();
}

const SVS_WORLD_CIRCUMFERENCE=40075016.6856;
const SVS_PROVINCE_WIDTHS={kokopo:180000,lae:235000,hagen:125000};

function makeSVSWorldBounds(centerLng,centerLat,widthMeters,verticalMultiplier=4.2){
  const centerX=svsMercatorX(centerLng),centerY=svsMercatorY(centerLat);
  const latitudeScale=Math.max(.2,Math.cos(centerLat*Math.PI/180));
  const span=widthMeters/latitudeScale;
  const westX=centerX-span/2,eastX=centerX+span/2;
  const southY=centerY-span/2,northY=centerY+span/2;
  const horizontalScale=SVS_WORLD_SIZE/span;
  return {
    westX,eastX,southY,northY,spanX:span,spanY:span,centerX,centerY,
    width:SVS_WORLD_SIZE,depth:SVS_WORLD_SIZE,horizontalScale,
    verticalScale:horizontalScale*verticalMultiplier,
    groundWidthMeters:widthMeters,centerLng,centerLat
  };
}

function worldMercatorBounds(map,siteId='all'){
  const site=sites[siteId];
  if(site)return makeSVSWorldBounds(site.lng,site.lat,SVS_PROVINCE_WIDTHS[siteId]||140000,4.2);

  // Fit the whole PNG land outline, not merely the area around three branches.
  const coordinates=SVS_PNG_RINGS.flat();
  const xs=coordinates.map(([lng])=>svsMercatorX(lng));
  const ys=coordinates.map(([,lat])=>svsMercatorY(lat));
  const minX=Math.min(...xs),maxX=Math.max(...xs);
  const minY=Math.min(...ys),maxY=Math.max(...ys);
  const centerX=(minX+maxX)/2,centerY=(minY+maxY)/2;
  const centerLat=svsLatitudeFromMercator(centerY);
  const span=Math.max(maxX-minX,maxY-minY)*1.08;
  const westX=centerX-span/2,eastX=centerX+span/2;
  const southY=centerY-span/2,northY=centerY+span/2;
  const horizontalScale=SVS_WORLD_SIZE/span;
  return {
    westX,eastX,southY,northY,spanX:span,spanY:span,centerX,centerY,
    width:SVS_WORLD_SIZE,depth:SVS_WORLD_SIZE,horizontalScale,
    // Slightly stronger relief at national scale keeps PNG's central range,
    // volcanic ridges and coastal highlands legible from the eagle-eye view.
    // Moderate relief exaggeration preserves the PNG mountain ranges while
    // keeping comparatively flat towns from looking like steep hill fields.
    verticalScale:horizontalScale*2.4,
    groundWidthMeters:span*Math.cos(centerLat*Math.PI/180),
    centerLng:centerX/SVS_MERCATOR_RADIUS*180/Math.PI,centerLat
  };
}

function svsSiteDetailBounds(siteId){
  const site=sites[siteId];
  return site?makeSVSWorldBounds(site.lng,site.lat,18000,4.2):null;
}
function svsSiteCityBounds(siteId){
  const site=sites[siteId];
  return site?makeSVSWorldBounds(site.lng,site.lat,2000,4.2):null;
}
function svsSiteFocusBounds(siteId){
  const site=sites[siteId];
  return site?makeSVSWorldBounds(site.lng,site.lat,500,4.2):null;
}
function worldProject(bounds,lng,lat){
  const mx=svsMercatorX(lng),my=svsMercatorY(lat);
  return {
    x:(mx-bounds.centerX)*bounds.horizontalScale,
    z:-(my-bounds.centerY)*bounds.horizontalScale,
    u:(mx-bounds.westX)/bounds.spanX,
    v:(my-bounds.southY)/bounds.spanY
  };
}

const svsTerrariumTileCache=new Map();
let svsTerrariumTileZoom=0;

async function fetchSVSWorldTile(url,timeoutMs=18000){
  const controller=new AbortController();
  const timeout=window.setTimeout(()=>controller.abort(),timeoutMs);
  try{
    return await fetch(url,{mode:'cors',cache:'force-cache',signal:controller.signal});
  }finally{
    window.clearTimeout(timeout);
  }
}

function svsTerrariumTileCoordinate(lng,lat,zoom){
  const count=2**zoom;
  const clampedLat=Math.max(-85.05112878,Math.min(85.05112878,lat));
  const latitudeRadians=clampedLat*Math.PI/180;
  const x=(lng+180)/360*count;
  const y=(1-Math.asinh(Math.tan(latitudeRadians))/Math.PI)/2*count;
  return {x,y,tileX:Math.floor(x),tileY:Math.floor(y)};
}

async function loadSVSTerrariumTiles(bounds,map,token,zoomOverride=null){
  const zoom=zoomOverride??Math.max(9,Math.min(13,Math.round(
    Math.log2(SVS_WORLD_CIRCUMFERENCE*6.2/Math.max(1000,bounds.groundWidthMeters||100000))
  )));
  const westLng=bounds.westX/SVS_MERCATOR_RADIUS*180/Math.PI;
  const eastLng=bounds.eastX/SVS_MERCATOR_RADIUS*180/Math.PI;
  const southLat=svsLatitudeFromMercator(bounds.southY);
  const northLat=svsLatitudeFromMercator(bounds.northY);
  const nw=svsTerrariumTileCoordinate(westLng,northLat,zoom);
  const se=svsTerrariumTileCoordinate(eastLng,southLat,zoom);
  const minX=Math.max(0,Math.min(nw.tileX,se.tileX)),maxX=Math.min(2**zoom-1,Math.max(nw.tileX,se.tileX));
  const minY=Math.max(0,Math.min(nw.tileY,se.tileY)),maxY=Math.min(2**zoom-1,Math.max(nw.tileY,se.tileY));
  const totalTiles=(maxX-minX+1)*(maxY-minY+1),requests=[];
  for(let x=minX;x<=maxX;x++)for(let y=minY;y<=maxY;y++){
    const key=zoom+'/'+x+'/'+y;
    if(!svsTerrariumTileCache.has(key))requests.push({x,y,key});
  }
  let failedTiles=0;
  const failedTileKeys=[];
  for(let i=0;i<requests.length;i+=12){
    await Promise.allSettled(requests.slice(i,i+12).map(async tile=>{
      if(token!==null&&token!==svsWorldBuildToken)return;
      try{
        const url='https://s3.amazonaws.com/elevation-tiles-prod/terrarium/'+zoom+'/'+tile.x+'/'+tile.y+'.png';
        const response=await fetchSVSWorldTile(url,12000);
        if(!response.ok)throw new Error('AWS Terrarium tile request failed ('+response.status+')');
        const bitmap=await createImageBitmap(await response.blob());
        const tileCanvas=document.createElement('canvas');
        tileCanvas.width=bitmap.width;tileCanvas.height=bitmap.height;
        const ctx=tileCanvas.getContext('2d',{willReadFrequently:true});
        ctx.drawImage(bitmap,0,0);
        const image=ctx.getImageData(0,0,bitmap.width,bitmap.height);
        svsTerrariumTileCache.set(tile.key,{width:bitmap.width,height:bitmap.height,data:image.data});
        bitmap.close?.();
      }catch(error){
        failedTiles++;
        if(failedTileKeys.length<8)failedTileKeys.push(tile.key);
        // Missing tiles fall back to MapLibre's live DEM query at sample time.
        // A single timeout must not cancel the entire 3D world build.
        console.warn('SVS elevation tile unavailable; using live terrain fallback for '+tile.key,error?.message||error);
      }
    }));
  }
  if(token!==null&&token!==svsWorldBuildToken)return {zoom,loaded:0,tiles:totalTiles,failed:requests.length};
  return {
    zoom,loaded:requests.length-failedTiles,tiles:totalTiles,
    failed:failedTiles,failedKeys:failedTileKeys
  };
}

const SVS_MAX_REAL_IMAGERY_ZOOM=17;
const svsSatelliteBitmapCache=new Map();

function svsTileRangeForBounds(bounds,zoom){
  const westLng=bounds.westX/SVS_MERCATOR_RADIUS*180/Math.PI;
  const eastLng=bounds.eastX/SVS_MERCATOR_RADIUS*180/Math.PI;
  const southLat=svsLatitudeFromMercator(bounds.southY);
  const northLat=svsLatitudeFromMercator(bounds.northY);
  const nw=svsTerrariumTileCoordinate(westLng,northLat,zoom);
  const se=svsTerrariumTileCoordinate(eastLng,southLat,zoom);
  const minX=Math.max(0,Math.min(nw.tileX,se.tileX)),maxX=Math.min(2**zoom-1,Math.max(nw.tileX,se.tileX));
  const minY=Math.max(0,Math.min(nw.tileY,se.tileY)),maxY=Math.min(2**zoom-1,Math.max(nw.tileY,se.tileY));
  return {minX,maxX,minY,maxY,columns:maxX-minX+1,rows:maxY-minY+1};
}

async function loadSVSSatelliteTexture(bounds,token,preferredZoom=null,maxTiles=225){
  let zoom=Math.min(preferredZoom??17,SVS_MAX_REAL_IMAGERY_ZOOM);
  let range=svsTileRangeForBounds(bounds,zoom);
  while(range.columns*range.rows>maxTiles&&zoom>9){zoom--;range=svsTileRangeForBounds(bounds,zoom);}
  while(range.columns*range.rows<Math.max(36,Math.floor(maxTiles*.55))&&zoom<SVS_MAX_REAL_IMAGERY_ZOOM){
    const candidate=svsTileRangeForBounds(bounds,zoom+1);
    if(candidate.columns*candidate.rows>maxTiles)break;
    zoom++;range=candidate;
  }
  const canvas=document.createElement('canvas');
  canvas.width=range.columns*256;canvas.height=range.rows*256;
  const ctx=canvas.getContext('2d',{alpha:false});
  ctx.fillStyle='#607a73';ctx.fillRect(0,0,canvas.width,canvas.height);
  const tiles=[];
  for(let x=range.minX;x<=range.maxX;x++)for(let y=range.minY;y<=range.maxY;y++)tiles.push({x,y,key:zoom+'/'+x+'/'+y});
  let failedTiles=0;
  const failedTileKeys=[];
  for(let i=0;i<tiles.length;i+=12){
    await Promise.allSettled(tiles.slice(i,i+12).map(async tile=>{
      if(token!==null&&token!==svsWorldBuildToken)return;
      try{
        let bitmap=svsSatelliteBitmapCache.get(tile.key);
        if(!bitmap){
          const urls=[
            'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/'+zoom+'/'+tile.y+'/'+tile.x,
            'https://services.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/'+zoom+'/'+tile.y+'/'+tile.x
          ];
          let lastError=null;
          for(const url of urls){
            try{
              const response=await fetchSVSWorldTile(url,12000);
              if(!response.ok)throw new Error('Esri imagery tile returned HTTP '+response.status);
              bitmap=await createImageBitmap(await response.blob());
              break;
            }catch(error){lastError=error;}
          }
          if(!bitmap)throw lastError||new Error('No satellite tile source responded.');
          svsSatelliteBitmapCache.set(tile.key,bitmap);
          if(svsSatelliteBitmapCache.size>700){
            const oldest=svsSatelliteBitmapCache.keys().next().value;
            svsSatelliteBitmapCache.get(oldest)?.close?.();
            svsSatelliteBitmapCache.delete(oldest);
          }
        }
        ctx.drawImage(bitmap,(tile.x-range.minX)*256,(tile.y-range.minY)*256,256,256);
      }catch(error){
        failedTiles++;
        if(failedTileKeys.length<8)failedTileKeys.push(tile.key);
        // Keep the prefilled terrain tone for a missed tile rather than
        // rejecting the complete satellite mosaic or exposing a black patch.
        console.warn('SVS satellite tile unavailable; retaining terrain fallback for '+tile.key,error?.message||error);
      }
    }));
  }
  if(token!==null&&token!==svsWorldBuildToken)return null;
  return {
    canvas,zoom,minX:range.minX,minY:range.minY,
    columns:range.columns,rows:range.rows,tiles:tiles.length,
    failed:failedTiles,failedKeys:failedTileKeys
  };
}

function svsSatelliteTextureUV(imagery,lng,lat){
  const point=svsTerrariumTileCoordinate(lng,lat,imagery.zoom);
  return {u:(point.x-imagery.minX)/imagery.columns,v:1-(point.y-imagery.minY)/imagery.rows};
}
function sampleSVSElevation(map,lng,lat,zoom=0){
  const selectedZoom=zoom||svsTerrariumTileZoom;
  if(selectedZoom){
    const coordinate=svsTerrariumTileCoordinate(lng,lat,selectedZoom);
    const tile=svsTerrariumTileCache.get(selectedZoom+'/'+coordinate.tileX+'/'+coordinate.tileY);
    if(tile){
      const px=Math.max(0,Math.min(tile.width-1,(coordinate.x-coordinate.tileX)*tile.width));
      const py=Math.max(0,Math.min(tile.height-1,(coordinate.y-coordinate.tileY)*tile.height));
      const x0=Math.floor(px),y0=Math.floor(py),x1=Math.min(tile.width-1,x0+1),y1=Math.min(tile.height-1,y0+1);
      const tx=px-x0,ty=py-y0;
      const at=(x,y)=>{const offset=(y*tile.width+x)*4;return tile.data[offset]*256+tile.data[offset+1]+tile.data[offset+2]/256-32768;};
      const top=at(x0,y0)*(1-tx)+at(x1,y0)*tx;
      const bottom=at(x0,y1)*(1-tx)+at(x1,y1)*tx;
      return Math.max(0,top*(1-ty)+bottom*ty);
    }
  }
  const value=map?.queryTerrainElevation?.([lng,lat]);
  return Number.isFinite(value)?Math.max(0,value/1.65):0;
}

function addSVSWorldSiteMarker(parent,site,bounds,map,demZoom){
  const point=worldProject(bounds,site.lng,site.lat);
  if(Math.abs(point.x)>bounds.width*.55||Math.abs(point.z)>bounds.depth*.55)return null;
  const ground=sampleSVSElevation(map,site.lng,site.lat,demZoom)*bounds.verticalScale;
  const group=new THREE.Group();
  group.position.set(point.x,ground,point.z);
  group.userData.worldSiteId=site.id;

  // Render the exact supplied SVG silhouette as a high-resolution billboard.
  // The bottom of the SVG is anchored directly to this site's exact GPS point.
  const pinGroup=new THREE.Group();
  const pinCanvas=document.createElement('canvas');
  pinCanvas.width=240;pinCanvas.height=240;
  const pinContext=pinCanvas.getContext('2d');
  pinContext.clearRect(0,0,pinCanvas.width,pinCanvas.height);
  pinContext.scale(10,10);
  pinContext.fillStyle=site.pinColor;
  pinContext.fill(new Path2D(SVS_LOCATION_PIN_PATH));
  const pinTexture=new THREE.CanvasTexture(pinCanvas);
  pinTexture.colorSpace=THREE.SRGBColorSpace;
  pinTexture.minFilter=THREE.LinearMipmapLinearFilter;
  pinTexture.magFilter=THREE.LinearFilter;
  pinTexture.generateMipmaps=true;
  pinTexture.anisotropy=4;
  pinTexture.needsUpdate=true;
  const pinMaterial=new THREE.MeshBasicMaterial({
    map:pinTexture,transparent:true,depthTest:false,depthWrite:false,
    toneMapped:false,side:THREE.DoubleSide
  });
  const pinSprite=new THREE.Mesh(new THREE.PlaneGeometry(1.8,1.8),pinMaterial);
  pinSprite.position.y=.9;
  pinSprite.renderOrder=110;
  pinSprite.frustumCulled=false;
  pinGroup.add(pinSprite);
  pinGroup.userData.baseHeight=1.8;
  group.add(pinGroup);

  const label=makeSVSWorldLabel(site.starlinkLabel.toUpperCase());
  label.position.set(0,3.35,0);
  label.scale.set(17,3.8,1);
  group.add(label);
  parent.add(group);
  return {group,label,pinGroup,point:{x:point.x,y:ground,z:point.z}};
}

function updateSVSVPNRouteQuality(world,cameraDistance){
  if(!world?.vpnRouteGroup||!world.vpnRouteSpecs?.length)return;
  const height=Math.max(1,world.canvas?.clientHeight||600);
  const halfFov=THREE.MathUtils.degToRad((world.camera?.fov||48)*.5);
  const worldPerPixel=(2*Math.max(.000001,cameraDistance)*Math.tan(halfFov))/height;
  // Keep the route hairline-thin at every zoom while sizing in screen space.
  const radius=Math.max((world.bounds?.horizontalScale||.0001)*.11,worldPerPixel*.72);
  if(world.vpnLineRadius&&Math.abs(radius/world.vpnLineRadius-1)<.09)return;
  world.vpnLineRadius=radius;
  world.vpnRouteGroup.children.forEach(child=>child.geometry?.dispose());
  world.vpnRouteGroup.clear();
  world.vpnPulses=[];
  world.vpnRouteSpecs.forEach(({curve})=>{
    const casing=new THREE.Mesh(
      new THREE.TubeGeometry(curve,420,radius*1.65,12,false),
      world.vpnRouteMaterials.casing
    );
    casing.name='White anti-alias casing for WireGuard route';
    casing.renderOrder=100;
    casing.frustumCulled=false;
    world.vpnRouteGroup.add(casing);
    const route=new THREE.Mesh(
      new THREE.TubeGeometry(curve,420,radius,12,false),
      world.vpnRouteMaterials.route
    );
    route.name='High-definition red WireGuard route';
    route.renderOrder=101;
    route.frustumCulled=false;
    world.vpnRouteGroup.add(route);
    // Three packets move in both directions to show live bidirectional
    // WireGuard transmission between each branch and the Lae hub.
    for(const direction of [1,-1]){
      for(let pulse=0;pulse<3;pulse++){
        const mesh=new THREE.Mesh(
          new THREE.SphereGeometry(radius*2.05,20,14),
          world.vpnRouteMaterials.pulse
        );
        mesh.renderOrder=102;
        mesh.frustumCulled=false;
        world.vpnRouteGroup.add(mesh);
        world.vpnPulses.push({mesh,curve,phase:pulse/3,direction});
      }
    }
  });
  world.vpnRouteGroup.visible=true;
}

const svsOSMBuildingCache=new Map();

async function fetchSVSOSMMapFeatures(lng,lat,radiusMeters,token){
  const radius=Math.max(650,Math.min(1800,radiusMeters||1750));
  const latitudeDelta=radius/110540;
  const longitudeDelta=radius/(111320*Math.max(.2,Math.cos(lat*Math.PI/180)));
  const west=lng-longitudeDelta,south=lat-latitudeDelta;
  const east=lng+longitudeDelta,north=lat+latitudeDelta;
  const bbox=[west,south,east,north].map(value=>value.toFixed(6)).join(',');
  const url='https://api.openstreetmap.org/api/0.6/map?bbox='+bbox;
  const controller=new AbortController();
  const timeout=window.setTimeout(()=>controller.abort(),28000);
  try{
    const response=await fetch(url,{mode:'cors',cache:'force-cache',signal:controller.signal,
      headers:{'Accept':'application/xml'}});
    if(!response.ok)throw new Error('OpenStreetMap map API returned HTTP '+response.status);
    const xmlText=await response.text();
    if(token!==svsWorldBuildToken)return [];
    const xml=new DOMParser().parseFromString(xmlText,'application/xml');
    const parseError=xml.querySelector('parsererror');
    if(parseError)throw new Error('OpenStreetMap returned invalid XML.');
    const remark=xml.querySelector('remark')?.textContent?.trim();
    if(remark)throw new Error('OpenStreetMap map API: '+remark);
    const nodes=new Map();
    xml.querySelectorAll('node').forEach(node=>{
      const id=node.getAttribute('id');
      const lon=Number(node.getAttribute('lon')),latitude=Number(node.getAttribute('lat'));
      if(id&&Number.isFinite(lon)&&Number.isFinite(latitude))nodes.set(id,{lon,lat:latitude});
    });
    const features=[];
    xml.querySelectorAll('way').forEach(way=>{
      const tags={};
      way.querySelectorAll('tag').forEach(tag=>{
        const key=tag.getAttribute('k');
        if(key)tags[key]=tag.getAttribute('v')||'';
      });
      if(!tags.building&&!tags.highway)return;
      const geometry=[];
      way.querySelectorAll('nd').forEach(ref=>{
        const point=nodes.get(ref.getAttribute('ref'));
        if(point)geometry.push(point);
      });
      const minimum=tags.building?4:2;
      if(geometry.length<minimum)return;
      features.push({type:'way',id:Number(way.getAttribute('id'))||way.getAttribute('id'),tags,geometry});
    });
    return features;
  }finally{
    window.clearTimeout(timeout);
  }
}

async function fetchSVSBuildingFootprints(site,token){
  if(!site)return [];
  if(svsOSMBuildingCache.has(site.id))return svsOSMBuildingCache.get(site.id);
  try{
    // A 1.75 km radius yields a compact 3.5 km city extract. It includes
    // nearby buildings and streets without the multi-megabyte 8 km Overpass
    // query that was returning gateway timeouts in the live browser.
    const features=await fetchSVSOSMMapFeatures(site.lng,site.lat,1750,token);
    if(token!==svsWorldBuildToken)return [];
    svsOSMBuildingCache.set(site.id,features);
    return features;
  }catch(error){
    console.warn('SVS OSM city building and road data unavailable:',site.id,error);
    return [];
  }
}

function addSVSWorldRoads(map,parent,bounds,osmRoads,demZoom,maxRoads=2400){
  const group=new THREE.Group();
  group.name='OpenStreetMap road network draped over 3D terrain';
  const batches=new Map();
  const widthByType={
    motorway:12,trunk:10,primary:8.5,secondary:7.2,tertiary:6.2,
    unclassified:5.2,residential:5,living_street:4.6,service:3.6,
    track:2.8,cycleway:1.8,footway:1.45,path:1.25
  };
  const bucketByType=type=>
    ['motorway','trunk','primary','secondary'].includes(type)?'major':
    ['tertiary','unclassified','residential','living_street'].includes(type)?'local':
    ['service','track'].includes(type)?'service':'path';
  const styles={
    major:{color:'#48514c',opacity:.9},
    local:{color:'#656d64',opacity:.86},
    service:{color:'#77786a',opacity:.82},
    path:{color:'#a8a994',opacity:.78}
  };
  let count=0;
  const unit=Math.max(.00005,bounds.horizontalScale);
  for(const element of osmRoads||[]){
    if(count>=maxRoads)break;
    const type=String(element.tags?.highway||'').toLowerCase();
    const coordinates=(element.geometry||[]).map(node=>[Number(node.lon),Number(node.lat)]);
    if(coordinates.length<2||coordinates.some(pair=>!Number.isFinite(pair[0])||!Number.isFinite(pair[1])))continue;
    const projected=coordinates.map(pair=>worldProject(bounds,pair[0],pair[1]));
    const centerX=projected.reduce((sum,p)=>sum+p.x,0)/projected.length;
    const centerZ=projected.reduce((sum,p)=>sum+p.z,0)/projected.length;
    if(Math.abs(centerX)>bounds.width*.54||Math.abs(centerZ)>bounds.depth*.54)continue;
    const bucket=bucketByType(type);
    if(!batches.has(bucket))batches.set(bucket,{positions:[],indices:[]});
    const batch=batches.get(bucket);
    const halfWidth=Math.max(unit*.58,(widthByType[type]||4.5)*unit*.5);
    for(let i=0;i<projected.length-1;i++){
      const a=projected[i],b=projected[i+1];
      const dx=b.x-a.x,dz=b.z-a.z,length=Math.hypot(dx,dz);
      if(length<unit*.3)continue;
      const nx=-dz/length,nz=dx/length;
      const aY=sampleSVSElevation(map,coordinates[i][0],coordinates[i][1],demZoom)*bounds.verticalScale+bounds.verticalScale*.28;
      const bY=sampleSVSElevation(map,coordinates[i+1][0],coordinates[i+1][1],demZoom)*bounds.verticalScale+bounds.verticalScale*.28;
      const start=batch.positions.length/3;
      batch.positions.push(
        a.x+nx*halfWidth,aY,a.z+nz*halfWidth,
        a.x-nx*halfWidth,aY,a.z-nz*halfWidth,
        b.x+nx*halfWidth,bY,b.z+nz*halfWidth,
        b.x-nx*halfWidth,bY,b.z-nz*halfWidth
      );
      batch.indices.push(start,start+2,start+1,start+1,start+2,start+3);
    }
    count++;
  }
  for(const [bucket,batch] of batches){
    if(!batch.indices.length)continue;
    const geometry=new THREE.BufferGeometry();
    geometry.setAttribute('position',new THREE.Float32BufferAttribute(batch.positions,3));
    geometry.setIndex(batch.indices);
    geometry.computeVertexNormals();
    const style=styles[bucket];
    const material=new THREE.MeshBasicMaterial({
      color:style.color,transparent:true,opacity:style.opacity,
      side:THREE.DoubleSide,depthWrite:false,polygonOffset:true,polygonOffsetFactor:-1
    });
    const mesh=new THREE.Mesh(geometry,material);
    mesh.name='Mapped '+bucket+' roads';
    mesh.renderOrder=5;
    group.add(mesh);
  }
  parent.add(group);
  return {group,count};
}

function addSVSWorldBuildingRoofTextures(map,parent,bounds,osmBuildings,demZoom,imagery){
  const group=new THREE.Group();
  group.name='Satellite-textured roof surfaces for mapped buildings';
  const texture=new THREE.CanvasTexture(imagery.canvas);
  texture.colorSpace=THREE.SRGBColorSpace;
  texture.anisotropy=4;
  texture.minFilter=THREE.LinearMipmapLinearFilter;
  texture.magFilter=THREE.LinearFilter;
  texture.generateMipmaps=true;
  texture.needsUpdate=true;
  const material=new THREE.MeshBasicMaterial({
    map:texture,side:THREE.DoubleSide,depthWrite:true,
    polygonOffset:true,polygonOffsetFactor:-2,polygonOffsetUnits:-2
  });
  let count=0;
  const unit=Math.max(.00005,bounds.horizontalScale);
  for(const element of osmBuildings||[]){
    const tags=element.tags||{};
    const rawGeometry=(element.geometry||[]).map(node=>[Number(node.lon),Number(node.lat)]);
    if(rawGeometry.length<4||rawGeometry.some(pair=>!Number.isFinite(pair[0])||!Number.isFinite(pair[1])))continue;
    const coordinates=rawGeometry[0][0]===rawGeometry[rawGeometry.length-1][0]&&
      rawGeometry[0][1]===rawGeometry[rawGeometry.length-1][1]
      ?rawGeometry.slice(0,-1):rawGeometry;
    if(coordinates.length<3)continue;
    const projected=coordinates.map(pair=>worldProject(bounds,pair[0],pair[1]));
    const uvs=coordinates.map(pair=>svsSatelliteTextureUV(imagery,pair[0],pair[1]));
    if(uvs.some(uv=>uv.u<0||uv.u>1||uv.v<0||uv.v>1))continue;
    const width=Math.max(...projected.map(p=>p.x))-Math.min(...projected.map(p=>p.x));
    const depth=Math.max(...projected.map(p=>p.z))-Math.min(...projected.map(p=>p.z));
    if(width<unit*2||depth<unit*2)continue;
    const kind=String(tags.building||'yes').toLowerCase();
    const rawHeight=parseFloat(String(tags.height||tags['building:height']||''));
    const levels=parseFloat(String(tags['building:levels']||tags.levels||''));
    const height=Number.isFinite(rawHeight)&&rawHeight>0?rawHeight:
      Number.isFinite(levels)&&levels>0?levels*3:
      (kind==='warehouse'||kind==='industrial'?7.5:
       kind==='commercial'||kind==='retail'?6.5:
       kind==='apartments'||kind==='office'?12:
       kind==='school'||kind==='hospital'?8:4.8);
    const heightWorld=Math.max(unit*1.2,Math.max(3.2,Math.min(68,height))*unit*1.8);
    const lng=coordinates.reduce((sum,p)=>sum+p[0],0)/coordinates.length;
    const lat=coordinates.reduce((sum,p)=>sum+p[1],0)/coordinates.length;
    const base=sampleSVSElevation(map,lng,lat,demZoom)*bounds.verticalScale;
    const roofY=base+heightWorld+unit*.2;
    const contour=projected.map(point=>new THREE.Vector2(point.x,-point.z));
    const triangles=THREE.ShapeUtils.triangulateShape(contour,[]);
    if(!triangles.length)continue;
    const positions=new Float32Array(projected.length*3);
    const roofUvs=new Float32Array(projected.length*2);
    projected.forEach((point,index)=>{
      positions[index*3]=point.x;positions[index*3+1]=roofY;positions[index*3+2]=point.z;
      roofUvs[index*2]=uvs[index].u;roofUvs[index*2+1]=uvs[index].v;
    });
    const geometry=new THREE.BufferGeometry();
    geometry.setAttribute('position',new THREE.BufferAttribute(positions,3));
    geometry.setAttribute('uv',new THREE.BufferAttribute(roofUvs,2));
    geometry.setIndex(triangles.flat());
    geometry.computeVertexNormals();
    const roof=new THREE.Mesh(geometry,material);
    roof.name='Satellite-textured mapped building roof';
    roof.renderOrder=6;
    roof.userData.osmBuildingId=element.id;
    group.add(roof);
    count++;
  }
  parent.add(group);
  return {group,count,texture};
}

function applySVSSiteRoofDetail(detail){
  const world=svsGameWorld;
  if(!world||!detail||detail.roofDetailGroup||!detail.focusImagery||!detail.buildings?.length)return;
  const parent=world.siteBuildingGroups?.[detail.site.id]||world.buildings;
  const result=addSVSWorldBuildingRoofTextures(
    satelliteMapInstance,parent,world.bounds,detail.buildings,
    detail.focusDem?.zoom||detail.cityDem?.zoom||world.terrainStats?.demZoom||8,
    detail.focusImagery
  );
  detail.roofDetailGroup=result.group;
  world.roofDetailCount=(world.roofDetailCount||0)+result.count;
}

function addSVSWorldBuildings(map,parent,bounds,osmBuildings,demZoom,maxBuildings=1800){
  const group=new THREE.Group();group.name='OSM building footprints rendered as detailed 3D structures';
  const walls=[
    new THREE.MeshStandardMaterial({color:'#b8b9ad',roughness:.88}),
    new THREE.MeshStandardMaterial({color:'#d1c9b6',roughness:.9}),
    new THREE.MeshStandardMaterial({color:'#9ca9a1',roughness:.92}),
    new THREE.MeshStandardMaterial({color:'#ddd9c9',roughness:.86}),
    new THREE.MeshStandardMaterial({color:'#a8b4b0',roughness:.9})
  ];
  const roofs=[
    new THREE.MeshStandardMaterial({color:'#788b91',roughness:.74,metalness:.12}),
    new THREE.MeshStandardMaterial({color:'#9a7560',roughness:.82,metalness:.04}),
    new THREE.MeshStandardMaterial({color:'#727d78',roughness:.78,metalness:.16}),
    new THREE.MeshStandardMaterial({color:'#b4a58b',roughness:.82}),
    new THREE.MeshStandardMaterial({color:'#536b75',roughness:.64,metalness:.22})
  ];
  const glass=new THREE.MeshStandardMaterial({color:'#315b68',roughness:.24,metalness:.22,emissive:'#122b34',emissiveIntensity:.12});
  const ventMat=new THREE.MeshStandardMaterial({color:'#52615d',roughness:.68,metalness:.18});
  const seen=new Set();let added=0;
  const unit=Math.max(.00005,bounds.horizontalScale);
  for(const element of osmBuildings||[]){
    if(added>=maxBuildings)break;
    const tags=element.tags||{},geometry=element.geometry||[];
    if(geometry.length<4)continue;
    const coordinates=geometry.map(node=>[Number(node.lon),Number(node.lat)]);
    if(coordinates.some(pair=>!Number.isFinite(pair[0])||!Number.isFinite(pair[1])))continue;
    const projected=coordinates.map(pair=>worldProject(bounds,pair[0],pair[1]));
    const cx=projected.reduce((sum,p)=>sum+p.x,0)/projected.length;
    const cz=projected.reduce((sum,p)=>sum+p.z,0)/projected.length;
    if(Math.abs(cx)>bounds.width*.52||Math.abs(cz)>bounds.depth*.52)continue;
    const dedupe=Math.round(cx/unit*.25)+':'+Math.round(cz/unit*.25);
    if(seen.has(dedupe))continue;seen.add(dedupe);
    const minX=Math.min(...projected.map(p=>p.x)),maxX=Math.max(...projected.map(p=>p.x));
    const minZ=Math.min(...projected.map(p=>p.z)),maxZ=Math.max(...projected.map(p=>p.z));
    const width=maxX-minX,depth=maxZ-minZ,area=width*depth;
    // Scale the footprint cutoff to the regional map scale so ordinary houses
    // are not discarded merely because the whole PNG region is shown at once.
    if(area<Math.pow(unit*2.1,2)||area>Math.pow(unit*650,2))continue;

    const kind=String(tags.building||'yes').toLowerCase();
    const rawHeight=parseFloat(String(tags.height||tags['building:height']||''));
    const levels=parseFloat(String(tags['building:levels']||tags.levels||''));
    let height=Number.isFinite(rawHeight)&&rawHeight>0?rawHeight:
      Number.isFinite(levels)&&levels>0?levels*3:
      (kind==='warehouse'||kind==='industrial'?7.5:
       kind==='commercial'||kind==='retail'?6.5:
       kind==='apartments'||kind==='office'?12:
       kind==='school'||kind==='hospital'?8:4.8);
    height=Math.max(3.2,Math.min(68,height));
    const heightWorld=Math.max(unit*1.2,height*unit*1.8);
    const shape=new THREE.Shape();
    projected.forEach((point,index)=>index===0?shape.moveTo(point.x,-point.z):shape.lineTo(point.x,-point.z));
    shape.closePath();
    const buildingGeometry=new THREE.ExtrudeGeometry(shape,{depth:heightWorld,bevelEnabled:false,curveSegments:1,steps:1});
    buildingGeometry.rotateX(-Math.PI/2);
    const lng=coordinates.reduce((sum,p)=>sum+p[0],0)/coordinates.length;
    const lat=coordinates.reduce((sum,p)=>sum+p[1],0)/coordinates.length;
    const base=sampleSVSElevation(map,lng,lat,demZoom)*bounds.verticalScale;
    const wall=walls[added%walls.length],roof=roofs[(added*3+(kind==='warehouse'?2:0))%roofs.length];
    const mesh=new THREE.Mesh(buildingGeometry,[wall,roof]);
    mesh.position.y=base;mesh.castShadow=true;mesh.receiveShadow=true;
    mesh.userData.osmBuildingId=element.id;mesh.userData.buildingKind=kind;group.add(mesh);

    const roofWidth=Math.max(unit*.55,width*.9),roofDepth=Math.max(unit*.55,depth*.9);
    const roofSlab=new THREE.Mesh(new THREE.BoxGeometry(roofWidth,Math.max(unit*.28,heightWorld*.065),roofDepth),roof);
    roofSlab.position.set(cx,base+heightWorld+unit*.08,cz);roofSlab.castShadow=true;roofSlab.receiveShadow=true;group.add(roofSlab);

    // Add small scale-aware facade glazing to commercial, office and taller
    // residential footprints; avoid fixed-size details that dwarf tiny houses.
    if(height>=8&&Math.max(width,depth)>unit*5){
      for(let edge=0;edge<projected.length-1;edge++){
        const a=projected[edge],b=projected[edge+1],dx=b.x-a.x,dz=b.z-a.z,length=Math.hypot(dx,dz);
        if(length<unit*2.8)continue;
        const count=Math.min(6,Math.max(1,Math.floor(length/(unit*7))));
        const angle=Math.atan2(-dz,dx),nx=dz/length,nz=-dx/length;
        const paneWidth=Math.max(unit*.55,Math.min(length/count*.38,Math.max(width,depth)*.22));
        const paneHeight=Math.max(unit*.55,heightWorld*.12);
        const paneDepth=Math.max(.000025,unit*.045);
        const floors=Math.min(3,Math.max(1,Math.floor(height/3.2)-1));
        for(let wi=0;wi<count;wi++)for(let floor=0;floor<floors;floor++){
          const fraction=(wi+.5)/count;
          const pane=new THREE.Mesh(new THREE.BoxGeometry(paneWidth,paneHeight,paneDepth),glass);
          pane.position.set(
            a.x+dx*fraction+nx*paneDepth,
            base+heightWorld*(.22+floor*.22),
            a.z+dz*fraction+nz*paneDepth
          );
          pane.rotation.y=angle;group.add(pane);
        }
      }
    }
    if((kind==='warehouse'||kind==='industrial')&&Math.max(width,depth)>unit*10){
      const alongX=width>=depth;
      const ridge=new THREE.Mesh(new THREE.BoxGeometry(
        alongX?width*.82:Math.max(unit*.5,depth*.075),
        Math.max(unit*.65,heightWorld*.16),
        alongX?Math.max(unit*.5,width*.075):depth*.82
      ),roofs[(added+4)%roofs.length]);
      ridge.position.set(cx,base+heightWorld+unit*.35,cz);ridge.castShadow=true;group.add(ridge);
      const vent=new THREE.Mesh(new THREE.BoxGeometry(unit*.7,unit*.5,unit*.7),ventMat);
      vent.position.set(cx,base+heightWorld+unit*.65,cz);group.add(vent);
    }
    added++;
  }
  parent.add(group);
  return {group,count:added};
}

function sampleSVSLandOpacity(values,segments,x,y,size){
  if(!values||!segments)return 1;
  const gx=x/(size-1)*segments,gy=y/(size-1)*segments;
  const x0=Math.floor(gx),y0=Math.floor(gy);
  const x1=Math.min(segments,x0+1),y1=Math.min(segments,y0+1);
  const tx=gx-x0,ty=gy-y0,stride=segments+1;
  const at=(px,py)=>values[py*stride+px]||0;
  const top=at(x0,y0)*(1-tx)+at(x1,y0)*tx;
  const bottom=at(x0,y1)*(1-tx)+at(x1,y1)*tx;
  return top*(1-ty)+bottom*ty;
}

function makeSVSWorldEdgeAlphaTexture(landOpacity,segments){
  const canvas=document.createElement('canvas');
  canvas.width=512;canvas.height=512;
  const context=canvas.getContext('2d');
  const image=context.createImageData(canvas.width,canvas.height);
  const feather=canvas.width*.065;
  for(let y=0;y<canvas.height;y++){
    for(let x=0;x<canvas.width;x++){
      const edge=Math.min(x,y,canvas.width-1-x,canvas.height-1-y);
      const t=Math.max(0,Math.min(1,edge/feather));
      const edgeAlpha=t*t*(3-2*t);
      const land=sampleSVSLandOpacity(landOpacity,segments,x,y,canvas.width);
      const landAlpha=Math.max(0,Math.min(1,(land-.025)/.72));
      const value=Math.round(edgeAlpha*landAlpha*255);
      const offset=(y*canvas.width+x)*4;
      image.data[offset]=value;
      image.data[offset+1]=value;
      image.data[offset+2]=value;
      image.data[offset+3]=255;
    }
  }
  context.putImageData(image,0,0);
  const texture=new THREE.CanvasTexture(canvas);
  texture.needsUpdate=true;
  return texture;
}

function makeSVSDetailAlphaTexture(landOpacity,segments){
  const canvas=document.createElement('canvas');canvas.width=256;canvas.height=256;
  const context=canvas.getContext('2d');
  const image=context.createImageData(canvas.width,canvas.height);
  const feather=canvas.width*.055;
  for(let y=0;y<canvas.height;y++){
    for(let x=0;x<canvas.width;x++){
      const edge=Math.min(x,y,canvas.width-1-x,canvas.height-1-y);
      const edgeT=Math.max(0,Math.min(1,edge/feather));
      const edgeAlpha=edgeT*edgeT*(3-2*edgeT);
      const land=sampleSVSLandOpacity(landOpacity,segments,x,y,canvas.width);
      const landAlpha=Math.max(0,Math.min(1,(land-.025)/.72));
      const value=Math.round(edgeAlpha*landAlpha*255);
      const offset=(y*canvas.width+x)*4;
      image.data[offset]=value;
      image.data[offset+1]=value;
      image.data[offset+2]=value;
      image.data[offset+3]=255;
    }
  }
  context.putImageData(image,0,0);
  const texture=new THREE.CanvasTexture(canvas);texture.needsUpdate=true;
  return texture;
}

function makeSVSOceanTexture(){
  const canvas=document.createElement('canvas');canvas.width=512;canvas.height=512;
  const context=canvas.getContext('2d');
  // The ocean material repeats over a large plane. A diagonal gradient is
  // not tileable and caused visible blue square blocks at regional scale.
  context.fillStyle='#28677d';
  context.fillRect(0,0,canvas.width,canvas.height);
  context.globalAlpha=.12;
  context.strokeStyle='#a5d4dd';
  context.lineWidth=1.25;
  for(let row=-1;row<=8;row++){
    context.beginPath();
    const base=row*64+32;
    const phase=row*Math.PI/4;
    for(let x=0;x<=512;x+=4){
      const cycle=(x/512)*Math.PI*2;
      const y=base+Math.sin(cycle*2+phase)*1.8+Math.sin(cycle*3+phase*.5)*.75;
      if(x===0)context.moveTo(x,y);else context.lineTo(x,y);
    }
    context.stroke();
  }
  context.globalAlpha=1;
  const texture=new THREE.CanvasTexture(canvas);
  texture.colorSpace=THREE.SRGBColorSpace;
  texture.wrapS=THREE.RepeatWrapping;texture.wrapT=THREE.RepeatWrapping;
  texture.repeat.set(10,10);texture.needsUpdate=true;
  return texture;
}

function addSVSOceanSurface(world,parent,bounds){
  // Keep a broad coastal horizon without letting an oversized sea plane
  // dominate the view when the camera is tilted close to street or water level.
  const extent=Math.max(bounds.width,bounds.depth)*3.2;
  const texture=makeSVSOceanTexture();
  const material=new THREE.MeshStandardMaterial({map:texture,color:'#b8d5da',roughness:.38,metalness:.12,side:THREE.DoubleSide});
  const ocean=new THREE.Mesh(new THREE.PlaneGeometry(extent,extent),material);
  ocean.name='Continuous ocean surface surrounding the masked coastline';
  ocean.rotation.x=-Math.PI/2;ocean.position.y=-.42;
  ocean.receiveShadow=true;ocean.renderOrder=-1;
  parent.add(ocean);
}

function addSVSHighResolutionDetailPatch(map,world,parent,provinceBounds,detailBounds,dem,imagery){
  const compact=window.matchMedia('(max-width:760px)').matches||(navigator.hardwareConcurrency||8)<6;
  const cityScale=(detailBounds.groundWidthMeters||0)<=2500;
  // Use enough terrain vertices to preserve fine contours at district and
  // street scale when the higher-resolution DEM and imagery tiles arrive.
  const cols=cityScale?(compact?420:720):(compact?260:360),rows=cols;
  const positions=new Float32Array((cols+1)*(rows+1)*3);
  const uvs=new Float32Array((cols+1)*(rows+1)*2);
  const landOpacity=new Float32Array((cols+1)*(rows+1));let vertex=0;
  for(let row=0;row<=rows;row++){
    const fy=row/rows,mercY=detailBounds.northY-fy*detailBounds.spanY,lat=svsLatitudeFromMercator(mercY);
    for(let col=0;col<=cols;col++){
      const fx=col/cols,mercX=detailBounds.westX+fx*detailBounds.spanX;
      const lng=mercX/SVS_MERCATOR_RADIUS*180/Math.PI;
      const point=worldProject(provinceBounds,lng,lat);
      const elevation=sampleSVSElevation(map,lng,lat,dem.zoom);
      // The 1:110m country outline misses real low coastal ground around
      // Lae and Kokopo. Positive Terrarium elevation identifies those land
      // cells; retain the outline for near-sea-level DEM noise.
      const outlineLand=svsIsPointInPNG(lng,lat);
      // A camera-following satellite patch represents both land and water.
      // Do not reuse the coarse national coastline mask here: it omits Lae's
      // low coastal ground and makes the local satellite city patch transparent.
      landOpacity[vertex]=1;
      positions[vertex*3]=point.x;positions[vertex*3+1]=elevation*provinceBounds.verticalScale+(cityScale ? .095 : .045);positions[vertex*3+2]=point.z;
      const uv=svsSatelliteTextureUV(imagery,lng,lat);
      uvs[vertex*2]=uv.u;uvs[vertex*2+1]=uv.v;vertex++;
    }
  }
  const indices=[];
  for(let row=0;row<rows;row++)for(let col=0;col<cols;col++){
    const a=row*(cols+1)+col,b=a+1,c=a+(cols+1),d=c+1;indices.push(a,c,b,b,c,d);
  }
  const geometry=new THREE.BufferGeometry();
  geometry.setAttribute('position',new THREE.BufferAttribute(positions,3));
  geometry.setAttribute('uv',new THREE.BufferAttribute(uvs,2));
  geometry.setIndex(indices);geometry.computeVertexNormals();
  const texture=new THREE.CanvasTexture(imagery.canvas);
  texture.colorSpace=THREE.SRGBColorSpace;texture.anisotropy=world.renderer.capabilities.getMaxAnisotropy();
  texture.minFilter=THREE.LinearMipmapLinearFilter;texture.magFilter=THREE.LinearFilter;texture.generateMipmaps=true;texture.needsUpdate=true;
  const alphaMap=makeSVSDetailAlphaTexture(landOpacity,cols);
  const material=new THREE.MeshStandardMaterial({map:texture,alphaMap,transparent:true,depthWrite:false,roughness:.94,metalness:0,side:THREE.DoubleSide,polygonOffset:true,polygonOffsetFactor:-1});
  const patch=new THREE.Mesh(geometry,material);
  patch.name=cityScale?'Ultra-HD city and SVS site satellite/elevation detail':'High-resolution SVS district satellite/elevation detail';
  patch.renderOrder=cityScale?4:3;patch.castShadow=true;patch.receiveShadow=true;parent.add(patch);
  world.detailTexture=texture;world.detailAlphaTexture=alphaMap;
  return patch;
}
function addSVSWorldSatellite(parent,sitePosition,index,cameraDistance,groundMax){
  const group=new THREE.Group();
  const bodyMaterial=new THREE.MeshStandardMaterial({color:'#e1e8e8',roughness:.34,metalness:.48});
  const panelMaterial=new THREE.MeshStandardMaterial({color:'#245c83',roughness:.3,metalness:.5,emissive:'#102a42',emissiveIntensity:.16});
  const edgeMaterial=new THREE.MeshStandardMaterial({color:'#8fc2d8',roughness:.38,metalness:.42});
  const body=new THREE.Mesh(new THREE.BoxGeometry(5.2,1.9,3.6),bodyMaterial);
  body.castShadow=true;group.add(body);
  for(const side of [-1,1]){
    const panel=new THREE.Mesh(new THREE.BoxGeometry(10,.18,5.6),panelMaterial);
    panel.position.x=side*8.2;panel.castShadow=true;group.add(panel);
    const edge=new THREE.Mesh(new THREE.BoxGeometry(10.1,.08,.12),edgeMaterial);
    edge.position.set(side*8.2,.14,0);group.add(edge);
  }
  const dish=new THREE.Mesh(new THREE.SphereGeometry(.82,16,12),new THREE.MeshStandardMaterial({color:'#f0f4f1',roughness:.28,metalness:.34}));
  dish.position.set(0,1.4,2.05);group.add(dish);

  const radius=Math.max(16,Math.min(34,cameraDistance*.047));
  const height=groundMax+Math.max(76,cameraDistance*.16)+index*12;
  const track=new THREE.Mesh(
    new THREE.TorusGeometry(radius,.2,5,80),
    new THREE.MeshBasicMaterial({color:'#9ed8ed',transparent:true,opacity:.25})
  );
  track.rotation.x=Math.PI/2;
  track.position.set(sitePosition.x,height,sitePosition.z);
  parent.add(track);
  parent.add(group);

  const beamGeometry=new THREE.BufferGeometry();
  beamGeometry.setAttribute('position',new THREE.BufferAttribute(new Float32Array(6),3));
  const beam=new THREE.Line(beamGeometry,new THREE.LineBasicMaterial({color:'#83d9ff',transparent:true,opacity:.55}));
  parent.add(beam);
  return {group,beam,sitePosition,radius,height,phase:index*2.1};
}

async function createSVSRealWorldTerrain(map,world,token){
  // Build one regional terrain scene containing all three sites. Each city has
  // its own high-resolution satellite/elevation overlay and cached OSM buildings.
  const provinceBounds=worldMercatorBounds(map,'all');
  // The national-scale base is intentionally lightweight; the z17/z16 city
  // patches provide the close-up clarity around each SVS installation.
  // Keep the first national overview deliberately lightweight. The selected
  // city is upgraded with higher-zoom imagery and DEM as soon as the camera
  // settles, so users do not wait for a country-wide high-detail mosaic.
  const [baseDem,baseImagery]=await Promise.all([
    loadSVSTerrariumTiles(provinceBounds,map,token,7),
    loadSVSSatelliteTexture(provinceBounds,token,8,64)
  ]);
  if(token!==svsWorldBuildToken) return null;
  if(!baseImagery)throw new Error('The regional Esri satellite mosaic could not be prepared.');

  // Prepare empty per-city records now; city imagery/elevation mosaics load
  // after the regional scene is interactive so camera controls are never blocked.
  const siteDetails=Object.values(sites).map(site=>({
    site,cityBounds:svsSiteCityBounds(site.id),cityDem:null,cityImagery:null,
    focusBounds:svsSiteFocusBounds(site.id),focusDem:null,focusImagery:null,
    focusPatch:null,focusPromise:null,roofDetailGroup:null,buildings:[],roads:[]
  }));

  const compact=window.matchMedia('(max-width:760px)').matches||(navigator.hardwareConcurrency||8)<6;
  // Dense geometry lets the satellite drape follow real ridges and valleys
  // instead of looking like a low-poly slab at the national eagle-eye scale.
  const cols=compact?400:640,rows=cols;
  const positions=new Float32Array((cols+1)*(rows+1)*3),uvs=new Float32Array((cols+1)*(rows+1)*2),indices=[];
  const landOpacity=new Float32Array((cols+1)*(rows+1));
  let vertex=0,minElevation=Infinity,maxElevation=-Infinity;
  for(let row=0;row<=rows;row++){
    const fy=row/rows,mercY=provinceBounds.northY-fy*provinceBounds.spanY,lat=svsLatitudeFromMercator(mercY);
    for(let col=0;col<=cols;col++){
      const fx=col/cols,mercX=provinceBounds.westX+fx*provinceBounds.spanX;
      const lng=mercX/SVS_MERCATOR_RADIUS*180/Math.PI;
      const elevation=sampleSVSElevation(map,lng,lat,baseDem.zoom);
      minElevation=Math.min(minElevation,elevation);maxElevation=Math.max(maxElevation,elevation);
      // The 1:110m country outline misses real low coastal ground around
      // Lae and Kokopo. Positive Terrarium elevation identifies those land
      // cells; retain the outline for near-sea-level DEM noise.
      const outlineLand=svsIsPointInPNG(lng,lat);
      landOpacity[vertex]=(elevation>0.35||(outlineLand&&elevation>-.5))?1:0;
      positions[vertex*3]=(mercX-provinceBounds.centerX)*provinceBounds.horizontalScale;
      positions[vertex*3+1]=elevation*provinceBounds.verticalScale;
      positions[vertex*3+2]=-(mercY-provinceBounds.centerY)*provinceBounds.horizontalScale;
      const uv=svsSatelliteTextureUV(baseImagery,lng,lat);
      uvs[vertex*2]=uv.u;uvs[vertex*2+1]=uv.v;vertex++;
    }
  }
  for(let row=0;row<rows;row++)for(let col=0;col<cols;col++){
    const a=row*(cols+1)+col,b=a+1,c=a+(cols+1),d=c+1;indices.push(a,c,b,b,c,d);
  }
  const geometry=new THREE.BufferGeometry();
  geometry.setAttribute('position',new THREE.BufferAttribute(positions,3));
  geometry.setAttribute('uv',new THREE.BufferAttribute(uvs,2));
  geometry.setIndex(indices);geometry.computeVertexNormals();
  const texture=new THREE.CanvasTexture(baseImagery.canvas);
  texture.colorSpace=THREE.SRGBColorSpace;
  texture.anisotropy=world.renderer.capabilities.getMaxAnisotropy();
  texture.minFilter=THREE.LinearMipmapLinearFilter;texture.magFilter=THREE.LinearFilter;
  texture.generateMipmaps=true;texture.needsUpdate=true;
  const worldEdgeAlpha=makeSVSWorldEdgeAlphaTexture(landOpacity,cols);
  const terrainMaterial=new THREE.MeshStandardMaterial({
    map:texture,alphaMap:worldEdgeAlpha,transparent:true,depthWrite:false,
    roughness:.98,metalness:0,side:THREE.DoubleSide
  });
  const terrain=new THREE.Mesh(geometry,terrainMaterial);
  terrain.name='Cached all-sites Esri satellite terrain over AWS elevation data';
  terrain.castShadow=true;
  terrain.receiveShadow=true;

  world.scene.remove(world.contentGroup);disposeSVSWorldGroup(world.contentGroup);
  world.contentGroup=new THREE.Group();
  addSVSOceanSurface(world,world.contentGroup,provinceBounds);
  world.contentGroup.add(terrain);world.scene.add(world.contentGroup);
  world.bounds=provinceBounds;
  world.cameraDistance=Math.max(provinceBounds.width,provinceBounds.depth);
  world.terrainTexture=texture;
  world.terrainStats={minElevation,maxElevation,demZoom:baseDem.zoom};
  world.imageryStats={zoom:baseImagery.zoom,tiles:baseImagery.tiles};
  world.detailTiles=0;
  world.siteData={};

  // Store all three target regions before any background requests start.
  for(const detail of siteDetails)world.siteData[detail.site.id]=detail;
  world.cityDetailCount=0;
  world.cityDetailLoadComplete=false;
  world.cityDetailZoom=0;

  world.sitePositions={};
  Object.values(sites).forEach(siteData=>{
    const detail=world.siteData[siteData.id];
    const marker=addSVSWorldSiteMarker(
      world.contentGroup,siteData,provinceBounds,map,
      detail?.cityDem?.zoom||baseDem.zoom
    );
    if(marker)world.sitePositions[siteData.id]=marker;
  });

  // Keep each city's buildings in its own hidden/showable group. This lets
  // camera focus switch cities without rebuilding any geometry.
  world.buildings=new THREE.Group();
  world.buildings.name='Cached building collections for Kokopo, Lae HO and Hagen';
  world.siteBuildingGroups={};
  world.buildingCount=0;
  world.footprintSites=0;
  world.roadCount=0;
  world.roofDetailCount=0;
  world.focusDetailCount=0;
  world.buildingLoadComplete=false;
  world.contentGroup.add(world.buildings);

  // Fetch OpenStreetMap footprints after the terrain and imagery are already
  // interactive. The 3D camera must never wait for a slow Overpass response.
  world.buildingsPromise=(async()=>{
    const results=await Promise.allSettled(
      siteDetails.map(detail=>fetchSVSBuildingFootprints(detail.site,token))
    );
    if(token!==svsWorldBuildToken||svsGameWorld!==world)return;
    results.forEach((result,index)=>{
      const detail=siteDetails[index];
      const features=result.status==='fulfilled'&&Array.isArray(result.value)?result.value:[];
      if(result.status==='rejected'){
        console.warn('SVS city buildings and roads unavailable:',detail.site.id,result.reason);
      }
      const buildingWays=features.filter(item=>item.tags?.building&&Array.isArray(item.geometry)&&item.geometry.length>=4);
      const roadWays=features.filter(item=>item.tags?.highway&&Array.isArray(item.geometry)&&item.geometry.length>=2);
      detail.buildings=buildingWays;
      detail.roads=roadWays;
      const siteGroup=new THREE.Group();
      siteGroup.name='Cached 3D map features · '+detail.site.title;
      const demZoom=detail.cityDem?.zoom||baseDem.zoom;
      const built=addSVSWorldBuildings(
        map,siteGroup,provinceBounds,buildingWays,demZoom,1800
      );
      const roadLayer=addSVSWorldRoads(
        map,siteGroup,provinceBounds,roadWays,demZoom,2400
      );
      world.buildings.add(siteGroup);
      siteGroup.visible=world.activeSite==='all'||world.activeSite===detail.site.id;
      world.siteBuildingGroups[detail.site.id]=siteGroup;
      world.buildingCount+=built.count;
      world.roadCount+=roadLayer.count;
      detail.renderedBuildingCount=built.count;
      detail.renderedRoadCount=roadLayer.count;
      detail.featureDemZoom=demZoom;
      if(buildingWays.length)world.footprintSites++;
      applySVSSiteRoofDetail(detail);
    });
    world.buildingLoadComplete=true;
    if(world.buildStats){
      world.buildStats.buildings=world.buildingCount;
      world.buildStats.footprintSites=world.footprintSites;
      world.buildStats.roads=world.roadCount;
    }
    const status=byId('infra-map-status');
    refreshSVSCachedWorldStatus(world);
    world.renderer.render(world.scene,world.camera);
  })().catch(error=>{
    console.warn('SVS background building preload failed:',error);
    world.buildingLoadComplete=true;
    const status=byId('infra-map-status');
    refreshSVSCachedWorldStatus(world);
  });

  const highestTerrain=maxElevation*provinceBounds.verticalScale;
  world.satellites=Object.values(world.sitePositions).map((sitePosition,index)=>
    addSVSWorldSatellite(world.contentGroup,sitePosition.point,index,world.cameraDistance,highestTerrain)
  );
  world.clouds=[];
  const cloudMaterial=new THREE.MeshStandardMaterial({
    color:'#f6fbf8',roughness:1,transparent:true,opacity:.32,depthWrite:false
  });
  const cloudGeometry=new THREE.SphereGeometry(1,12,8),cloudCount=14;
  for(let n=0;n<cloudCount;n++){
    const cloud=new THREE.Group(),size=Math.max(4,Math.min(19,world.cameraDistance*.018));
    for(let puff=0;puff<5;puff++){
      const mesh=new THREE.Mesh(cloudGeometry,cloudMaterial);
      mesh.position.set((puff-2)*size*.45,(puff%2)*size*.08,Math.sin(puff*1.6)*size*.18);
      mesh.scale.set(size*.52,size*.17,size*.34);cloud.add(mesh);
    }
    cloud.position.set(
      (n/(cloudCount-1||1)-.5)*provinceBounds.width*.86,
      Math.max(38,maxElevation*provinceBounds.verticalScale+world.cameraDistance*.10),
      Math.sin(n*1.7)*provinceBounds.depth*.32
    );
    world.contentGroup.add(cloud);world.clouds.push({cloud,speed:.16+n*.009});
  }

  world.vpnPulses=[];
  const vpnRouteGroup=new THREE.Group();
  vpnRouteGroup.name='Always-visible high-definition WireGuard route overlays';
  vpnRouteGroup.renderOrder=100;
  world.contentGroup.add(vpnRouteGroup);
  world.vpnRouteGroup=vpnRouteGroup;
  world.vpnRouteSpecs=[];
  world.vpnRouteMaterials={
    casing:new THREE.MeshBasicMaterial({
      color:'#fff7f7',transparent:true,opacity:.98,depthTest:false,
      depthWrite:false,toneMapped:false
    }),
    route:new THREE.MeshBasicMaterial({
      color:'#ef3038',transparent:true,opacity:1,depthTest:false,
      depthWrite:false,toneMapped:false
    }),
    pulse:new THREE.MeshBasicMaterial({
      color:'#fffafa',transparent:true,opacity:1,depthTest:false,
      depthWrite:false,toneMapped:false
    })
  };
  // Three elevated, smoothly arcing links form the branch VPN triangle:
  // Lae ↔ Kokopo, Lae ↔ Hagen and Hagen ↔ Kokopo. Each quadratic arc rises
  // above the terrain so the red route reads clearly over ridges and valleys.
  [['lae','kokopo'],['lae','hagen'],['hagen','kokopo']].forEach(([from,to],index)=>{
    const fromSite=sites[from],toSite=sites[to];
    const fromMarker=world.sitePositions?.[from];
    const toMarker=world.sitePositions?.[to];
    if(!fromSite||!toSite||!fromMarker||!toMarker)return;
    const start=new THREE.Vector3(
      fromMarker.point.x,fromMarker.point.y,fromMarker.point.z
    );
    const end=new THREE.Vector3(
      toMarker.point.x,toMarker.point.y,toMarker.point.z
    );
    const midpoint=start.clone().lerp(end,.5);
    const midpointLng=(fromSite.lng+toSite.lng)*.5;
    const midpointLat=(fromSite.lat+toSite.lat)*.5;
    const terrainY=sampleSVSElevation(
      map,midpointLng,midpointLat,baseDem.zoom
    )*provinceBounds.verticalScale;
    const horizontalDistance=Math.hypot(end.x-start.x,end.z-start.z);
    const arcHeight=THREE.MathUtils.clamp(horizontalDistance*.085,4.5,15);
    const control=new THREE.Vector3(
      midpoint.x,
      Math.max(terrainY,(start.y+end.y)*.5)+arcHeight*2,
      midpoint.z
    );
    const curve=new THREE.QuadraticBezierCurve3(start,control,end);
    world.vpnRouteSpecs.push({from,to,curve,index});
  });
  updateSVSVPNRouteQuality(world,world.camera.position.distanceTo(world.controls.target));

  // Start city overlays in the background. The regional world and camera can
  // be used immediately; each branch's HD imagery is added as soon as it lands.
  world.cityDetailsPromise=Promise.resolve();
  world.cityDetailLoadComplete=true;
  world.cityDetailCount=0;

  world.contentGroup.traverse(object=>{
    if(object.isSprite&&object.userData.disposeTexture)world.ownedTextures.push(object.userData.disposeTexture);
  });
  world.terrainTexture=texture;
  return {
    regionKm:Math.round(provinceBounds.groundWidthMeters/1000),
    elevationRange:Math.round(Math.max(0,maxElevation-minElevation)),
    buildings:world.buildingCount,
    imageryZoom:baseImagery.zoom,
    cityImageryZoom:world.cityDetailZoom,
    imageryTiles:baseImagery.tiles,
    detailTiles:world.detailTiles,
    cityCount:world.cityDetailCount,
    footprintSites:world.footprintSites
  };
}

function svsWorldTargetLngLat(world){
  const bounds=world.bounds,target=world.controls.target;
  const mercatorX=bounds.centerX+target.x/bounds.horizontalScale;
  const mercatorY=bounds.centerY-target.z/bounds.horizontalScale;
  return {
    lng:mercatorX/SVS_MERCATOR_RADIUS*180/Math.PI,
    lat:svsLatitudeFromMercator(mercatorY)
  };
}

function svsApproxDistanceMeters(lngA,latA,lngB,latB){
  const latitude=(latA+latB)*.5*Math.PI/180;
  return Math.hypot((lngA-lngB)*111320*Math.cos(latitude),(latA-latB)*110540);
}

function svsIsNearKnownSVSSite(lng,lat,radius=4400){
  return Object.values(sites).some(site=>
    svsApproxDistanceMeters(lng,lat,site.lng,site.lat)<radius
  );
}

function refreshSVSWorldSiteGroundAnchors(world,map,demZoom){
  if(!world?.sitePositions||!world.bounds)return;
  let activeGroundDelta=0;
  Object.values(sites).forEach(site=>{
    const marker=world.sitePositions[site.id];
    if(!marker?.group||!marker.point)return;
    const nextY=sampleSVSElevation(map,site.lng,site.lat,demZoom)*world.bounds.verticalScale;
    const delta=nextY-marker.point.y;
    marker.group.position.y=nextY;
    marker.point.y=nextY;
    if(world.activeSite===site.id)activeGroundDelta=delta;
  });
  // Keep the selected camera target attached to the same GPS point as the pin.
  if(activeGroundDelta){
    world.controls.target.y+=activeGroundDelta;
    world.camera.position.y+=activeGroundDelta;
    world.controls.update();
  }
  // The red logical VPN lines terminate at the updated terrain-height anchors.
  (world.vpnRouteSpecs||[]).forEach(spec=>{
    const from=world.sitePositions[spec.from]?.point;
    const to=world.sitePositions[spec.to]?.point;
    if(!from||!to||!spec.curve)return;
    const start=new THREE.Vector3(from.x,from.y,from.z);
    const end=new THREE.Vector3(to.x,to.y,to.z);
    const midpoint=start.clone().lerp(end,.5);
    const fromSite=sites[spec.from],toSite=sites[spec.to];
    const terrainY=sampleSVSElevation(map,(fromSite.lng+toSite.lng)*.5,(fromSite.lat+toSite.lat)*.5,demZoom)*world.bounds.verticalScale;
    const distance=Math.hypot(end.x-start.x,end.z-start.z);
    const arcHeight=THREE.MathUtils.clamp(distance*.085,4.5,15);
    spec.curve.v0.copy(start);
    spec.curve.v1.set(midpoint.x,Math.max(terrainY,(start.y+end.y)*.5)+arcHeight*2,midpoint.z);
    spec.curve.v2.copy(end);
  });
  if(world.vpnRouteGroup){
    world.vpnLineRadius=0;
    updateSVSVPNRouteQuality(world,world.camera.position.distanceTo(world.controls.target));
  }
  world.renderer?.render(world.scene,world.camera);
}

function rebuildSVSSiteFeaturesForElevation(world,siteId,demZoom,imagery){
  const detail=world?.siteData?.[siteId];
  if(!world||!detail||detail.featureDemZoom===demZoom)return;
  const buildings=detail.buildings||[],roads=detail.roads||[];
  if(!buildings.length&&!roads.length)return;
  const previous=world.siteBuildingGroups?.[siteId];
  const previousBuildings=detail.renderedBuildingCount||0;
  const previousRoads=detail.renderedRoadCount||0;
  if(previous){
    world.buildings.remove(previous);
    disposeSVSWorldGroup(previous);
  }
  const group=new THREE.Group();
  group.name='High-resolution terrain-aligned features · '+detail.site.title;
  const buildingLayer=addSVSWorldBuildings(
    satelliteMapInstance,group,world.bounds,buildings,demZoom,1800
  );
  const roadLayer=addSVSWorldRoads(
    satelliteMapInstance,group,world.bounds,roads,demZoom,2600
  );
  if(imagery&&buildings.length){
    addSVSWorldBuildingRoofTextures(
      satelliteMapInstance,group,world.bounds,buildings,demZoom,imagery
    );
  }
  world.buildings.add(group);
  group.visible=world.activeSite==='all'||world.activeSite===siteId;
  world.siteBuildingGroups[siteId]=group;
  detail.featureDemZoom=demZoom;
  detail.renderedBuildingCount=buildingLayer.count;
  detail.renderedRoadCount=roadLayer.count;
  world.buildingCount=Math.max(0,world.buildingCount-previousBuildings+buildingLayer.count);
  world.roadCount=Math.max(0,world.roadCount-previousRoads+roadLayer.count);
  if(world.buildStats){
    world.buildStats.buildings=world.buildingCount;
    world.buildStats.roads=world.roadCount;
  }
  refreshSVSCachedWorldStatus(world);
}

async function fetchSVSViewportMapFeatures(lng,lat,radius,token){
  try{
    // The official OSM map endpoint is CORS-enabled and returns node geometry
    // in one bounded extract. Keep on-demand camera queries smaller than the
    // initial site window so street-level detail stays responsive while panning.
    return await fetchSVSOSMMapFeatures(lng,lat,Math.max(700,Math.min(1600,radius)),token);
  }catch(error){
    console.warn('SVS on-demand OpenStreetMap features unavailable:',error);
    return [];
  }
}

async function loadSVSViewportMapFeatures(world,center,radius,demZoom,imagery,token,areaKey){
  if(!world||token!==svsWorldBuildToken||svsIsNearKnownSVSSite(center.lng,center.lat))return;
  if(!world.viewportFeatureGroups)world.viewportFeatureGroups=new Map();
  for(const entry of world.viewportFeatureGroups.values()){
    if(entry.group)entry.group.visible=false;
  }
  const cached=world.viewportFeatureGroups.get(areaKey);
  if(cached){
    if(cached.group)cached.group.visible=true;
    if(cached.promise)await cached.promise;
    return;
  }
  const entry={group:null,promise:null,buildings:0,roads:0};
  world.viewportFeatureGroups.set(areaKey,entry);
  entry.promise=(async()=>{
    const features=await fetchSVSViewportMapFeatures(center.lng,center.lat,radius,token);
    if(token!==svsWorldBuildToken||svsGameWorld!==world)return;
    const buildingWays=features.filter(item=>item.tags?.building&&item.geometry?.length>=4);
    const roadWays=features.filter(item=>item.tags?.highway&&item.geometry?.length>=2);
    if(!buildingWays.length&&!roadWays.length)return;
    const group=new THREE.Group();
    group.name='Cached 3D roads and buildings · '+areaKey;
    const buildingLayer=addSVSWorldBuildings(
      satelliteMapInstance,group,world.bounds,buildingWays,demZoom,1800
    );
    const roadLayer=addSVSWorldRoads(
      satelliteMapInstance,group,world.bounds,roadWays,demZoom,2600
    );
    if(imagery&&buildingWays.length){
      addSVSWorldBuildingRoofTextures(
        satelliteMapInstance,group,world.bounds,buildingWays,demZoom,imagery
      );
    }
    world.buildings.add(group);
    entry.group=group;
    entry.buildings=buildingLayer.count;
    entry.roads=roadLayer.count;
    group.visible=world.viewportFeatureKey===areaKey;
    world.dynamicBuildingCount=(world.dynamicBuildingCount||0)+buildingLayer.count;
    world.dynamicRoadCount=(world.dynamicRoadCount||0)+roadLayer.count;
    refreshSVSCachedWorldStatus(world);
    world.renderer.render(world.scene,world.camera);
  })().catch(error=>{
    console.warn('SVS nearby roads/buildings unavailable:',error);
    world.viewportFeatureGroups.delete(areaKey);
  }).finally(()=>{entry.promise=null;});
  await entry.promise;
}

function svsViewportDetailSnapshot(world){
  const center=svsWorldTargetLngLat(world);
  if(center.lng<140.4||center.lng>156.6||center.lat<-12||center.lat>-1)return null;
  const distance=world.camera.position.distanceTo(world.controls.target);
  const verticalWorld=2*distance*Math.tan(THREE.MathUtils.degToRad(world.camera.fov*.5));
  const aspect=Math.max(.55,world.camera.aspect||1);
  const verticalMeters=verticalWorld/world.bounds.horizontalScale;
  const horizontalMeters=verticalMeters*aspect;
  const visibleMeters=Math.max(verticalMeters,horizontalMeters);
  // Keep a slim overscan margin: an oversized city patch forces the imagery
  // loader to drop a zoom level just to stay inside its tile budget.
  const patchWidth=Math.max(650,Math.min(120000,visibleMeters*1.25));
  if(visibleMeters>180000)return null;
  const metersPerPixel=patchWidth/Math.max(720,world.canvas.clientWidth||1024);
  const zoom=THREE.MathUtils.clamp(Math.round(Math.log2(
    156543.03392*Math.cos(center.lat*Math.PI/180)/Math.max(.15,metersPerPixel)
  ))+1,10,SVS_MAX_REAL_IMAGERY_ZOOM);
  // Use a near-native elevation level. The old zoom-3 offset kept city
  // topography on coarse 100m+ cells even while imagery was already zoomed in.
  const demZoom=THREE.MathUtils.clamp(zoom-1,11,15);
  const bounds=makeSVSWorldBounds(center.lng,center.lat,patchWidth,4.2);
  const tileRange=svsTileRangeForBounds(bounds,zoom);
  const areaKey=zoom+':'+tileRange.minX+':'+tileRange.minY+':'+tileRange.maxX+':'+tileRange.maxY;
  return {center,patchWidth,zoom,demZoom,bounds,areaKey,radius:Math.min(2600,Math.max(850,patchWidth*.62))};
}

async function loadSVSViewportDetail(world,snapshot){
  if(!world||!snapshot||!world.isBuilt)return;
  const sequence=(world.visibleDetailRequest||0)+1;
  world.visibleDetailRequest=sequence;
  // City detail uses its own lifetime, not the country build token. A city
  // patch remains valid while the same world is on screen, even if the
  // country cache token was advanced by another initialization event.
  const detailGeneration=world.detailGeneration||0;
  const token=null;
  world.viewportFeatureKey=snapshot.areaKey;
  const compact=window.matchMedia('(max-width:760px)').matches||(navigator.hardwareConcurrency||8)<6;
  const maxImageryTiles=Number.isFinite(snapshot.maxImageryTiles)?snapshot.maxImageryTiles:(compact?128:192);
  const [demResult,imageryResult]=await Promise.allSettled([
    loadSVSTerrariumTiles(snapshot.bounds,satelliteMapInstance,token,snapshot.demZoom),
    loadSVSSatelliteTexture(snapshot.bounds,token,snapshot.zoom,maxImageryTiles)
  ]);
  if(svsGameWorld!==world||(world.detailGeneration||0)!==detailGeneration||world.visibleDetailRequest!==sequence){
    if(svsGameWorld===world&&world.visibleDetailRequest===sequence){
      world.visibleDetailText='Satellite detail refresh was interrupted; select the site again to retry.';
      refreshSVSCachedWorldStatus(world);
    }
    return;
  }
  let imagery=imageryResult.status==='fulfilled'?imageryResult.value:null;
  if(!imagery){
    const fallbackZoom=Math.max(9,snapshot.zoom-1);
    console.warn('SVS viewport imagery retrying at lower zoom:',snapshot.zoom,imageryResult.reason);
    try{imagery=await loadSVSSatelliteTexture(snapshot.bounds,token,fallbackZoom,maxImageryTiles);}
    catch(error){console.warn('SVS viewport imagery unavailable:',error);}
  }
  if(svsGameWorld!==world||(world.detailGeneration||0)!==detailGeneration||world.visibleDetailRequest!==sequence)return;
  if(!imagery){
    world.visibleDetailText='HD imagery unavailable for this area; the country satellite layer remains visible.';
    refreshSVSCachedWorldStatus(world);
    return;
  }
  const dem=demResult.status==='fulfilled'
    ?demResult.value
    :{zoom:world.terrainStats?.demZoom||8,tiles:0};
  refreshSVSWorldSiteGroundAnchors(world,satelliteMapInstance,dem.zoom);
  const patch=addSVSHighResolutionDetailPatch(
    satelliteMapInstance,world,world.contentGroup,world.bounds,snapshot.bounds,dem,imagery
  );
  const nearbySite=Object.values(sites)
    .map(site=>({site,distance:svsApproxDistanceMeters(
      snapshot.center.lng,snapshot.center.lat,site.lng,site.lat
    )}))
    .sort((a,b)=>a.distance-b.distance)[0];
  if(nearbySite&&nearbySite.distance<6000){
    rebuildSVSSiteFeaturesForElevation(world,nearbySite.site.id,dem.zoom,imagery);
  }
  const oldPatch=world.visibleDetailPatch;
  world.visibleDetailPatch=patch;
  world.visibleDetailBounds=snapshot.bounds;
  world.visibleDetailImagery=imagery;
  world.visibleDetailKey=snapshot.areaKey;
  world.visibleDetailZoom=imagery.zoom||snapshot.zoom;
  world.visibleDetailText='Live HD terrain detail · Esri zoom '+world.visibleDetailZoom+' · camera-following tiles';
  if(oldPatch&&oldPatch!==patch){
    world.contentGroup.remove(oldPatch);
    if(oldPatch.geometry)oldPatch.geometry.dispose();
    const materials=Array.isArray(oldPatch.material)?oldPatch.material:[oldPatch.material];
    materials.forEach(material=>{
      material.map?.dispose?.();material.alphaMap?.dispose?.();material.dispose();
    });
  }
  world.renderer.render(world.scene,world.camera);
  refreshSVSCachedWorldStatus(world);
  if(snapshot.patchWidth<65000){
    loadSVSViewportMapFeatures(
      world,snapshot.center,snapshot.radius,dem.zoom,imagery,svsWorldBuildToken,snapshot.areaKey
    );
  }
}

function scheduleSVSViewportDetail(world,force=false){
  if(!world||!world.isBuilt)return;
  // A selected branch owns the pending local satellite/DEM patch. OrbitControls
  // emits change events throughout camera fly-to; a generic viewport request
  // must not increment visibleDetailRequest and cancel that site-focus load.
  if(world.pendingSiteDetailRequest)return;
  const snapshot=svsViewportDetailSnapshot(world);
  if(!snapshot)return;
  if(!force&&world.visibleDetailBounds&&world.visibleDetailZoom){
    const current=world.visibleDetailBounds;
    const dx=Math.abs(snapshot.bounds.centerX-current.centerX)/current.spanX;
    const dy=Math.abs(snapshot.bounds.centerY-current.centerY)/current.spanY;
    if(dx<.31&&dy<.31&&Math.abs(snapshot.zoom-world.visibleDetailZoom)<1)return;
  }
  if(world.visibleDetailTimer)window.clearTimeout(world.visibleDetailTimer);
  world.visibleDetailTimer=window.setTimeout(()=>{
    world.visibleDetailTimer=null;
    // A queued generic viewport timer may have been created before a branch
    // was selected. Re-check here as well, or it can supersede the site patch.
    if(world.pendingSiteDetailRequest)return;
    const latest=svsViewportDetailSnapshot(world);
    if(!latest)return;
    if(!force&&world.visibleDetailKey===latest.areaKey)return;
    loadSVSViewportDetail(world,latest);
  },180);
}

function ensureSVSSiteFocusDetail(siteId){
  const world=svsGameWorld;
  const site=sites[siteId];
  if(!world||!world.isBuilt||!site)return;
  // Always load a georeferenced city mosaic for the selected installation.
  // This avoids relying on a country-scale camera snapshot and guarantees
  // that the first Lae/Kokopo/Hagen view has real local satellite imagery.
  // Keep the focused-site patch close to the actual 6.5 km camera footprint.
  // A 12 km square with z14 DEM and a 64-tile imagery budget gives all three
  // cities a complete high-detail mosaic without a large sequential tile queue.
  const patchWidth=12000;
  const bounds=makeSVSWorldBounds(site.lng,site.lat,patchWidth,4.2);
  const zoom=15,demZoom=14;
  const range=svsTileRangeForBounds(bounds,zoom);
  const areaKey='site-focus:'+site.id+':'+zoom+':'+range.minX+':'+range.minY+':'+range.maxX+':'+range.maxY;
  if(world.visibleDetailKey===areaKey||world.pendingSiteDetailRequest===areaKey)return;
  if(world.visibleDetailTimer){window.clearTimeout(world.visibleDetailTimer);world.visibleDetailTimer=null;}
  world.pendingSiteDetailRequest=areaKey;
  world.visibleDetailText='Loading '+site.starlinkLabel+' local satellite imagery · Esri zoom '+zoom+'…';
  refreshSVSCachedWorldStatus(world);
  loadSVSViewportDetail(world,{
    center:{lng:site.lng,lat:site.lat},patchWidth,zoom,demZoom,bounds,areaKey,maxImageryTiles:64,
    radius:Math.min(2600,Math.max(850,patchWidth*.62))
  }).catch(error=>{
    console.warn('SVS site-focus satellite detail failed:',site.id,error);
    if(world.pendingSiteDetailRequest===areaKey){
      world.pendingSiteDetailRequest=null;
      world.visibleDetailText='HD city imagery unavailable for '+site.starlinkLabel+'; country satellite layer retained.';
      refreshSVSCachedWorldStatus(world);
    }
  }).finally(()=>{
    if(world.pendingSiteDetailRequest===areaKey)world.pendingSiteDetailRequest=null;
  });
}


function refreshSVSCachedWorldStatus(world){
  if(!world||!world.isBuilt||!world.buildStats)return;
  const status=byId('infra-map-status');
  if(!status)return;
  const stats=world.buildStats;
  const cityText='whole-country terrain with camera-following HD coverage';
  const totalBuildings=world.buildingCount+(world.dynamicBuildingCount||0);
  const totalRoads=(world.roadCount||0)+(world.dynamicRoadCount||0);
  const buildingText=world.buildingLoadComplete
    ? (totalBuildings.toLocaleString()+' mapped 3D buildings cached · '+totalRoads.toLocaleString()+' mapped roads')
    : 'OpenStreetMap buildings and roads loading in background';
  const detailText=world.visibleDetailText||'HD satellite detail streams as you pan and zoom across PNG';
  status.dataset.state='ready';
  status.textContent='Cached Papua New Guinea 3D world · '+stats.regionKm+' km country view · '+buildingText+' · '+cityText+' · '+detailText+' · map tiles cache as you explore.';
}

function animateSVSWorldCamera(world,position,target,animate=true){
  const startPosition=world.camera.position.clone();
  const startTarget=world.controls.target.clone();
  world.cameraTweenToken=(world.cameraTweenToken||0)+1;
  const token=world.cameraTweenToken;
  if(!animate){
    world.camera.position.copy(position);
    world.controls.target.copy(target);
    world.controls.update();
    world.renderer.render(world.scene,world.camera);
    if(world.isBuilt){
      if(world.activeSite&&world.activeSite!=='all')ensureSVSSiteFocusDetail(world.activeSite);
      else scheduleSVSViewportDetail(world,true);
    }
    return;
  }
  const started=performance.now(),duration=1350;
  const frame=now=>{
    if(!svsGameWorld||world.cameraTweenToken!==token)return;
    const raw=Math.min(1,(now-started)/duration);
    const eased=raw<.5?4*raw*raw*raw:1-Math.pow(-2*raw+2,3)/2;
    world.camera.position.lerpVectors(startPosition,position,eased);
    world.controls.target.lerpVectors(startTarget,target,eased);
    world.controls.update();
    world.renderer.render(world.scene,world.camera);
    if(raw<1)requestAnimationFrame(frame);
    else if(world.isBuilt){
      if(world.activeSite&&world.activeSite!=='all')ensureSVSSiteFocusDetail(world.activeSite);
      else scheduleSVSViewportDetail(world,true);
    }
  };
  requestAnimationFrame(frame);
}

function initializeSVSGameWorld(){
  if(svsGameWorld)return svsGameWorld;
  const container=byId('infra-game-world');
  const canvas=byId('infra-game-world-canvas');
  const compact=window.matchMedia('(max-width:760px)').matches||(navigator.hardwareConcurrency||8)<6;
  const renderer=new THREE.WebGLRenderer({
    canvas,antialias:true,alpha:false,powerPreference:'high-performance'
  });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio||1,compact?1.8:2));
  renderer.shadowMap.enabled=true;
  renderer.shadowMap.type=THREE.PCFSoftShadowMap;
  renderer.outputColorSpace=THREE.SRGBColorSpace;
  renderer.toneMapping=THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure=1.04;

  const scene=new THREE.Scene();
  scene.background=new THREE.Color('#8bb5c8');
  scene.fog=new THREE.FogExp2('#9bb8be',.00016);

  const hemisphere=new THREE.HemisphereLight('#e9f4ff','#405b42',1.55);
  scene.add(hemisphere);
  const sun=new THREE.DirectionalLight('#fff2d9',2.65);
  sun.position.set(-190,280,160);
  sun.castShadow=true;
  sun.shadow.mapSize.set(compact?1024:2048,compact?1024:2048);
  sun.shadow.camera.left=-360;sun.shadow.camera.right=360;
  sun.shadow.camera.top=320;sun.shadow.camera.bottom=-320;
  sun.shadow.normalBias=.04;
  scene.add(sun);
  const fill=new THREE.DirectionalLight('#85c6e8',.62);
  fill.position.set(190,130,-180);scene.add(fill);

  const camera=new THREE.PerspectiveCamera(48,1,.004,6000);
  const controls=new OrbitControls(camera,canvas);
  controls.enableDamping=true;
  controls.dampingFactor=.075;
  controls.enablePan=true;
  controls.panSpeed=1.18;
  controls.mouseButtons={
    LEFT:THREE.MOUSE.PAN,
    MIDDLE:THREE.MOUSE.DOLLY,
    RIGHT:THREE.MOUSE.ROTATE
  };
  controls.touches={
    ONE:THREE.TOUCH.PAN,
    TWO:THREE.TOUCH.DOLLY_PAN
  };
  controls.minPolarAngle=.08;
  controls.maxPolarAngle=Math.PI*.492;
  controls.minDistance=.008;
  controls.maxDistance=1400;
  controls.screenSpacePanning=true;
  controls.listenToKeyEvents(window);

  const world={
    renderer,scene,camera,controls,container,canvas,
    contentGroup:new THREE.Group(),
    buildings:new THREE.Group(),
    clouds:[],sitePositions:{},vpnPulses:[],bounds:null,
    terrainTexture:null,terrainStats:null,ownedTextures:[],
    cameraDistance:520,activeSite:'all',buildToken:0,detailGeneration:0,
    isBuilt:false,buildPromise:null,buildStats:null,siteData:{},cameraTweenToken:0,pendingFocus:null,
    siteBuildingGroups:{},buildingCount:0,footprintSites:0,buildingLoadComplete:false,buildingsPromise:null,
    cityDetailCount:0,cityDetailLoadComplete:false,cityDetailZoom:0,cityDetailsPromise:null,
    roadCount:0,roofDetailCount:0,focusDetailCount:0,vpnRouteGroup:null,
    visibleDetailPatch:null,visibleDetailBounds:null,visibleDetailImagery:null,
    visibleDetailKey:null,visibleDetailZoom:0,visibleDetailRequest:0,
    visibleDetailTimer:null,visibleDetailText:null,viewportFeatureKey:null,
    viewportFeatureGroups:new Map(),dynamicBuildingCount:0,dynamicRoadCount:0
  };
  scene.add(world.contentGroup);
  svsGameWorld=world;
  // Refresh camera-following HD DEM/imagery after OrbitControls settles,
  // including damping after a drag, wheel zoom, pinch or camera tilt.
  controls.addEventListener('change',()=>scheduleSVSViewportDetail(world));
  controls.addEventListener('end',()=>scheduleSVSViewportDetail(world,true));

  const clock=new THREE.Clock();
  renderer.setAnimationLoop(()=>{
    if(!svsGameWorldActive||!svsGameWorld)return;
    const delta=Math.min(clock.getDelta(),.05),elapsed=clock.elapsedTime;
    controls.update();
    if(world.bounds){
      const limit=world.bounds.width*.57;
      const clampedX=THREE.MathUtils.clamp(controls.target.x,-limit,limit);
      const clampedZ=THREE.MathUtils.clamp(controls.target.z,-limit,limit);
      const shiftX=clampedX-controls.target.x,shiftZ=clampedZ-controls.target.z;
      if(shiftX||shiftZ){
        controls.target.x=clampedX;controls.target.z=clampedZ;
        camera.position.x+=shiftX;camera.position.z+=shiftZ;
      }
    }
    let cameraDistance=camera.position.distanceTo(controls.target);

    // Keep the eye above the real ground/sea surface when the user tilts
    // almost horizontally. Without this guard the orbit camera can dip below
    // a coastal slope or the ocean plane and render only the dark underside.
    if(world.bounds){
      const cameraMercatorX=world.bounds.centerX+camera.position.x/world.bounds.horizontalScale;
      const cameraMercatorY=world.bounds.centerY-camera.position.z/world.bounds.horizontalScale;
      const cameraLng=cameraMercatorX/SVS_MERCATOR_RADIUS*180/Math.PI;
      const cameraLat=svsLatitudeFromMercator(cameraMercatorY);
      let minimumCameraY=-.34; // remain above the ocean surface at y = -0.42
      const groundElevation=sampleSVSElevation(
        satelliteMapInstance,cameraLng,cameraLat,world.terrainStats?.demZoom||7
      );
      const cameraIsLand=groundElevation>0.35||
        (svsIsPointInPNG(cameraLng,cameraLat)&&groundElevation>-.5);
      if(cameraIsLand){
        const clearance=Math.max(.00015,cameraDistance*.00035);
        minimumCameraY=groundElevation*world.bounds.verticalScale+clearance;
      }
      if(camera.position.y<minimumCameraY){
        camera.position.y=minimumCameraY;
        controls.update();
        cameraDistance=camera.position.distanceTo(controls.target);
      }
    }

    // Use a camera-relative clipping range: a fixed 0.004 near plane clips
    // close terrain and building faces when the user reaches street-level zoom.
    // A tighter far plane at city zoom also improves depth precision.
    const desiredNear=Math.max(.00008,cameraDistance*.00055);
    const desiredFar=Math.max(220,cameraDistance*8);
    if(Math.abs(camera.near-desiredNear)>Math.max(.00001,camera.near*.12)||
       Math.abs(camera.far-desiredFar)>Math.max(1,camera.far*.12)){
      camera.near=desiredNear;
      camera.far=desiredFar;
      camera.updateProjectionMatrix();
    }

    const showRegionalContext=world.activeSite==='all'&&cameraDistance>world.cameraDistance*.16;
    const viewportHeight=Math.max(1,world.canvas?.clientHeight||600);
    const worldPerPixel=(2*Math.max(.000001,cameraDistance)*
      Math.tan(THREE.MathUtils.degToRad(camera.fov*.5)))/viewportHeight;
    const pinScale=Math.max(
      (world.bounds?.horizontalScale||.0001)*.45,
      worldPerPixel*36/1.58
    );
    // Pins and VPN paths stay visible over terrain and roof meshes at all zoom levels.
    if(world.vpnRouteGroup)world.vpnRouteGroup.visible=true;
    updateSVSVPNRouteQuality(world,cameraDistance);
    Object.values(world.sitePositions||{}).forEach(marker=>{
      if(marker.pinGroup){
        marker.pinGroup.scale.setScalar(pinScale);
        marker.pinGroup.quaternion.copy(camera.quaternion);
      }
      marker.group.visible=cameraDistance>.000001;
      if(marker.label)marker.label.visible=cameraDistance>world.cameraDistance*.025;
    });
    world.clouds.forEach(({cloud,speed})=>{
      cloud.visible=showRegionalContext&&cameraDistance>26;
      if(cloud.visible){
        cloud.position.x+=speed*delta;
        if(world.bounds&&cloud.position.x>world.bounds.width*.58)cloud.position.x=-world.bounds.width*.58;
      }
    });
    world.vpnPulses?.forEach(({mesh,curve,phase,direction=1})=>{
      const progress=(elapsed*.24+phase)%1;
      mesh.position.copy(curve.getPoint(direction>0?progress:1-progress));
    });
    world.satellites?.forEach(({group,beam,sitePosition,radius,height,phase})=>{
      group.visible=showRegionalContext;
      beam.visible=showRegionalContext;
      if(!showRegionalContext)return;
      const angle=elapsed*.22+phase;
      group.position.set(sitePosition.x+Math.cos(angle)*radius,height+Math.sin(angle*1.3)*4,sitePosition.z+Math.sin(angle)*radius);
      group.rotation.set(Math.sin(angle)*.08,angle*.72,Math.cos(angle)*.06);
      const points=beam.geometry.attributes.position.array;
      points[0]=group.position.x;points[1]=group.position.y;points[2]=group.position.z;
      points[3]=sitePosition.x;points[4]=sitePosition.y+5;points[5]=sitePosition.z;
      beam.geometry.attributes.position.needsUpdate=true;
      beam.geometry.computeBoundingSphere();
    });
    renderer.render(scene,camera);
  });

  canvas.addEventListener('webglcontextlost',event=>{
    event.preventDefault();
    const status=byId('infra-map-status');
    if(status){
      status.dataset.state='warning';
      status.textContent='3D graphics paused by the browser. Restoring the satellite terrain renderer…';
    }
  });
  canvas.addEventListener('webglcontextrestored',()=>{
    world.resize?.();
    const status=byId('infra-map-status');
    if(status&&world.isBuilt){
      status.dataset.state='ready';
      refreshSVSCachedWorldStatus(world);
    }
  });

  const resize=()=>{
    const width=container.clientWidth,height=container.clientHeight;
    if(!width||!height)return;
    renderer.setSize(width,height,false);
    camera.aspect=width/height;
    camera.updateProjectionMatrix();
    renderer.render(scene,camera);
  };
  world.resize=resize;
  world.resizeObserver=new ResizeObserver(resize);
  world.resizeObserver.observe(container);
  requestAnimationFrame(resize);
  return world;
}

async function rebuildSVSRealWorld(id='all',animate=true){
  const map=satelliteMapInstance;
  if(!map||!svsGameWorldActive)return null;
  const world=initializeSVSGameWorld();
  world.activeSite=id;svsWorldActiveSite=id;

  // A single all-sites scene is retained for the life of this page. Site
  // changes only call focusSVSWorldSite and never clear or reconstruct terrain.
  if(world.isBuilt){
    focusSVSWorldSite(id,animate);
    return world.buildStats;
  }
  if(world.buildPromise){
    world.pendingFocus=id;
    return world.buildPromise;
  }

  const token=++svsWorldBuildToken;
  world.buildToken=token;
  world.detailGeneration=(world.detailGeneration||0)+1;
  const status=byId('infra-map-status');
  status.dataset.state='loading';
  status.textContent='Loading one cached 3D world: regional terrain, three city tiles and mapped buildings…';

  world.buildPromise=(async()=>{
    const result=await createSVSRealWorldTerrain(map,world,token);
    if(token!==svsWorldBuildToken||!result)return null;
    world.isBuilt=true;
    world.buildStats=result;
    refreshSVSCachedWorldStatus(world);
    world.resize();
    const focusId=world.pendingFocus||id||'all';
    world.pendingFocus=null;
    focusSVSWorldSite(focusId,animate);
    return result;
  })();

  try{
    return await world.buildPromise;
  }catch(error){
    console.error('SVS cached 3D world failed:',error);
    status.dataset.state='error';
    status.textContent='The cached 3D world could not be prepared. Check the network connection and try again.';
    return null;
  }finally{
    world.buildPromise=null;
  }
}

function focusSVSWorldSite(id='all',animate=true){
  const world=svsGameWorld;
  svsWorldActiveSite=sites[id]?id:'all';
  updateSVSWorldFocusLabel(svsWorldActiveSite);
  document.querySelectorAll('[data-map-site]').forEach(button=>{
    button.classList.toggle('active',button.dataset.mapSite===svsWorldActiveSite);
  });
  if(!world){
    if(svsGameWorldActive)rebuildSVSRealWorld(svsWorldActiveSite,animate);
    return;
  }
  world.activeSite=svsWorldActiveSite;
  Object.entries(world.siteBuildingGroups||{}).forEach(([siteId,group])=>{
    group.visible=svsWorldActiveSite==='all'||siteId===svsWorldActiveSite;
  });
  if(!world.isBuilt){
    world.pendingFocus=svsWorldActiveSite;
    if(svsGameWorldActive)rebuildSVSRealWorld(svsWorldActiveSite,animate);
    return;
  }

  let target,position;
  if(svsWorldActiveSite==='all'){
    target=new THREE.Vector3(
      0,
      Math.max(0,(world.terrainStats?.maxElevation||0)*world.bounds.verticalScale*.18),
      0
    );
    const direction=new THREE.Vector3(.58,.72,.49).normalize();
    position=target.clone().add(direction.multiplyScalar(world.cameraDistance*.82));
    world.controls.minDistance=Math.max(.008,world.bounds.horizontalScale*22);
    world.controls.maxDistance=world.cameraDistance*3.1;
    world.controls.maxPolarAngle=Math.PI*.492;
    world.camera.near=Math.max(.004,world.bounds.horizontalScale*.22);
  }else{
    const marker=world.sitePositions[svsWorldActiveSite];
    if(!marker){console.warn('SVS site marker unavailable:',svsWorldActiveSite);return;}
    target=new THREE.Vector3(marker.point.x,marker.point.y,marker.point.z);
    // Frame the whole city and the surrounding mountain/coastal landscape,
    // rather than dropping the camera onto the branch building. This is
    // expressed as visible ground coverage, so it stays consistent on mobile
    // portrait and desktop landscape viewports.
    const site=sites[svsWorldActiveSite];
    const latitudeScale=Math.max(.2,Math.cos((site?.lat||0)*Math.PI/180));
    // Bring the city into a useful close-up immediately while leaving enough
    // surrounding ground visible to read its coastline and nearby highlands.
    const visibleGroundHeight=6500;
    const halfFov=THREE.MathUtils.degToRad(world.camera.fov*.5);
    const focusDistance=(visibleGroundHeight*world.bounds.horizontalScale/latitudeScale)/
      (2*Math.tan(halfFov));
    const direction=new THREE.Vector3(.58,.76,.52).normalize();
    position=target.clone().add(direction.multiplyScalar(focusDistance));
    world.controls.minDistance=Math.max(.008,world.bounds.horizontalScale*9);
    world.controls.maxDistance=world.cameraDistance*2.4;
    world.controls.maxPolarAngle=Math.PI*.49;
    world.camera.near=Math.max(.004,world.bounds.horizontalScale*.22);
  }
  world.camera.far=6000;
  world.camera.updateProjectionMatrix();
  animateSVSWorldCamera(world,position,target,animate);
  if(svsWorldActiveSite!=='all')ensureSVSSiteFocusDetail(svsWorldActiveSite);
}

function setSVSWorldMapView(id='all',animate=true){
  return rebuildSVSRealWorld(id,animate);
}



function zoomSVSWorld(multiplier){
  const world=svsGameWorld;
  if(!world)return;
  const offset=world.camera.position.clone().sub(world.controls.target);
  if(offset.lengthSq()<1e-8)return;
  const nextDistance=THREE.MathUtils.clamp(
    offset.length()*multiplier,
    world.controls.minDistance,
    world.controls.maxDistance
  );
  offset.setLength(nextDistance);
  world.camera.position.copy(world.controls.target).add(offset);
  world.controls.update();
  world.renderer.render(world.scene,world.camera);
  scheduleSVSViewportDetail(world);
}

function tiltSVSWorld(delta){
  const world=svsGameWorld;
  if(!world)return;
  const offset=world.camera.position.clone().sub(world.controls.target);
  const spherical=new THREE.Spherical().setFromVector3(offset);
  spherical.phi=THREE.MathUtils.clamp(spherical.phi+delta,.055,Math.PI*.492);
  offset.setFromSpherical(spherical);
  world.camera.position.copy(world.controls.target).add(offset);
  world.controls.update();
  world.renderer.render(world.scene,world.camera);
}

function setSVSGameWorldMode(enabled){
  svsGameWorldActive=!!enabled;
  const game=byId('infra-game-world');
  const mapContainer=byId('infra-map');
  const button=byId('infra-world-mode');
  const status=byId('infra-map-status');
  const map=satelliteMapInstance;

  game.hidden=!svsGameWorldActive;
  mapContainer.classList.toggle('infra-map-source-hidden',svsGameWorldActive);
  button.classList.toggle('active',svsGameWorldActive);
  button.setAttribute('aria-pressed',String(svsGameWorldActive));
  button.textContent=svsGameWorldActive?'Satellite map':'3D game world';
  byId('infra-map-globe').disabled=svsGameWorldActive;

  if(svsGameWorldActive){
    const world=initializeSVSGameWorld();
    world.resize();
    if(!map){
      status.dataset.state='loading';
      status.textContent='Waiting for satellite terrain sources…';
      return;
    }
    if(world.isBuilt){
      status.dataset.state='ready';
      status.textContent='Cached 3D world ready · select any site to move the camera without reloading terrain.';
      world.renderer.render(world.scene,world.camera);
      return;
    }
    rebuildSVSRealWorld(svsWorldActiveSite||'all',false);
  }else{
    status.dataset.state=svsGameWorld?.isBuilt?'ready':'loading';
    status.textContent=svsGameWorld?.isBuilt
      ? '3D city terrain remains cached in this page. Return to 3D game world without reloading tiles.'
      : 'Satellite map active · 3D terrain data can continue caching in the background.';
    if(map){
      mapContainer.classList.remove('infra-map-source-hidden');
      map.resize();
      if(svsMapLayersReady)map.easeTo({pitch:54,bearing:-17,duration:650});
    }
    byId('infra-map-globe').disabled=false;
    svsGameWorld?.renderer.render(svsGameWorld.scene,svsGameWorld.camera);
  }
}



byId('infra-world-mode').addEventListener('click',()=>setSVSGameWorldMode(!svsGameWorldActive));
byId('infra-world-reset').addEventListener('click',()=>focusSVSWorldSite('all'));
byId('infra-world-zoom-in').addEventListener('click',()=>zoomSVSWorld(.72));
byId('infra-world-zoom-out').addEventListener('click',()=>zoomSVSWorld(1.38));
byId('infra-world-tilt-up').addEventListener('click',()=>tiltSVSWorld(-.085));
byId('infra-world-tilt-down').addEventListener('click',()=>tiltSVSWorld(.085));
window.addEventListener('resize',()=>{
  satelliteMapInstance?.resize();
  svsGameWorld?.resize();
});
