@extends('cloneit.layout')

@push('styles')
@endpush

@push('importmaps')
<script type="importmap">
{"imports":{"three":"https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js"}}
</script>
@endpush

@push('styles')
<link href="https://unpkg.com/maplibre-gl@6.23.1/dist/maplibre-gl.css" rel="stylesheet">
<style>

/* SVS project: use the exact theme tokens used by the CloneIT homepage. */
body.cv-site .infra-page{
  --infra-bg:var(--cv-page-bg,#f5f7f3);
  --infra-section:var(--cv-section-bg,#eff3ee);
  --infra-surface:var(--cv-surface,#fff);
  --infra-surface-soft:var(--cv-surface-soft,#e9efe8);
  --infra-text:var(--cv-text,#334238);
  --infra-heading:var(--cv-heading,#17251c);
  --infra-muted:var(--cv-muted,#59695e);
  --infra-subtle:var(--cv-subtle,#738176);
  --infra-accent:var(--cv-accent,#315b3e);
  --infra-accent-strong:var(--cv-accent-strong,#244b32);
  --infra-chip:var(--cv-chip-bg,#e8f0e8);
  --infra-chip-text:var(--cv-chip-text,#36543d);
  --infra-divider:var(--cv-divider,#dfe7df);
  --infra-shadow:var(--cv-shadow,0 8px 28px rgba(31,49,36,.055));
  color:var(--infra-text)!important;
  background:var(--infra-bg)!important;
}
body.cv-site .infra-page :is(.infra-hero,.infra-section){background:var(--infra-bg)!important;color:var(--infra-text)!important}
body.cv-site .infra-page :is(h1,h2,h3,h4,b,strong){color:var(--infra-heading)}
body.cv-site .infra-page .infra-hero h1{color:var(--infra-heading)!important}
body.cv-site .infra-page .infra-hero h1 span{color:var(--infra-accent)!important}
body.cv-site .infra-page .infra-crumb,
body.cv-site .infra-page .infra-crumb a,
body.cv-site .infra-page .infra-hero-copy{color:var(--infra-muted)!important}
body.cv-site .infra-page .infra-crumb a{border-bottom:1px solid var(--infra-divider)}
body.cv-site .infra-page .infra-metric b{color:var(--infra-heading)!important}
body.cv-site .infra-page .infra-metric span{color:var(--infra-muted)!important}
body.cv-site .infra-page .infra-metric{border-color:var(--infra-divider)!important}
body.cv-site .infra-page .infra-section{border-color:var(--infra-divider)!important}
body.cv-site .infra-page .infra-section-head h2{color:var(--infra-heading)!important}
body.cv-site .infra-page .infra-section-head p{color:var(--infra-muted)!important}
body.cv-site .infra-page .infra-kicker{color:var(--infra-accent)!important}
body.cv-site .infra-page :is(.infra-stage-panel,.infra-site-panel,.infra-map-panel,.infra-topology-panel,.infra-info-card){
  background:var(--infra-surface)!important;
  color:var(--infra-text)!important;
  border:1px solid var(--infra-divider)!important;
  box-shadow:var(--infra-shadow)!important;
}
body.cv-site .infra-page :is(.infra-stage-top,.infra-site-switch,.infra-model-controls,.infra-data-row){border-color:var(--infra-divider)!important}
body.cv-site .infra-page .infra-stage-top b{color:var(--infra-heading)!important}
body.cv-site .infra-page .infra-stage-top span{color:var(--infra-subtle)!important}
body.cv-site .infra-page .infra-site-panel h3{color:var(--infra-heading)!important}
body.cv-site .infra-page :is(.infra-site-kind,.infra-site-description,.infra-data-row span,.infra-note){color:var(--infra-muted)!important}
body.cv-site .infra-page .infra-data-row b{color:var(--infra-text)!important}
body.cv-site .infra-page .infra-live-label{color:var(--infra-accent)!important}
body.cv-site .infra-page :is(.infra-site-switch button,.infra-map-controls button,.infra-model-controls button){
  min-height:36px;
  color:var(--infra-chip-text)!important;
  background:var(--infra-chip)!important;
  border:1px solid var(--infra-divider)!important;
  border-radius:6px!important;
}
body.cv-site .infra-page :is(.infra-site-switch button[aria-pressed=true],.infra-map-controls button.active,.infra-model-controls button.active){
  color:var(--infra-surface)!important;
  background:var(--infra-accent-strong)!important;
  border-color:var(--infra-accent-strong)!important;
}
body.cv-site .infra-page .infra-model-controls span{color:var(--infra-subtle)!important}
body.cv-site .infra-page .infra-map-actions a{
  color:var(--infra-surface)!important;
  background:var(--infra-accent-strong)!important;
}
body.cv-site .infra-page .infra-map-actions a.secondary{
  color:var(--infra-chip-text)!important;
  background:var(--infra-chip)!important;
  border-color:var(--infra-divider)!important;
}
body.cv-site .infra-page .infra-float-callout{
  color:var(--infra-heading)!important;
  background:color-mix(in srgb,var(--infra-surface) 94%,transparent)!important;
  border-color:var(--infra-divider)!important;
}
body.cv-site .infra-page .infra-float-callout small{color:var(--infra-muted)!important}
body.cv-site .infra-page .infra-map-panel{padding:14px}
body.cv-site .infra-page .infra-map-header{color:var(--infra-heading)!important}
body.cv-site .infra-page .infra-map-header b{color:var(--infra-heading)!important}
body.cv-site .infra-page .infra-map-header span,
body.cv-site .infra-page .infra-map-attribution{color:var(--infra-muted)!important}
body.cv-site .infra-page .infra-map-attribution a{color:var(--infra-accent)!important}
body.cv-site .infra-page .infra-map-status{
  display:flex;align-items:center;gap:8px;min-height:30px;padding:7px 4px 1px;
  color:var(--infra-muted);font-size:9px;line-height:1.5;
}
body.cv-site .infra-page .infra-map-status:before{
  content:"";width:7px;height:7px;flex:0 0 7px;border-radius:50%;background:var(--infra-accent);
}
body.cv-site .infra-page .infra-map-status[data-state="error"]:before{background:#c77a69}
body.cv-site .infra-page .infra-topology-panel img{width:100%;height:auto;display:block}
body.cv-site .infra-page .infra-topology-foot{color:var(--infra-muted)!important}
body.cv-site .infra-page .infra-topology-foot a{color:var(--infra-accent)!important}
body.cv-site .infra-page .infra-info-card .infra-card-number{color:var(--infra-accent)!important}
body.cv-site .infra-page .infra-info-card p{color:var(--infra-muted)!important}
body.cv-site .infra-page .infra-subnet-card{
  color:var(--infra-text)!important;background:var(--infra-surface-soft)!important;border-color:var(--infra-divider)!important;
}
body.cv-site .infra-page .infra-subnet-card span,
body.cv-site .infra-page .infra-subnet-card small{color:var(--infra-muted)!important}
body.cv-site .infra-page .infra-subnet-card b{color:var(--infra-heading)!important}
body.cv-site .infra-page .infra-bottom-note{
  color:var(--infra-text)!important;background:var(--infra-surface-soft)!important;border-left-color:var(--infra-accent)!important;
}
body.cv-site .infra-page .infra-back-row,
body.cv-site .infra-page .infra-back-row a{color:var(--infra-muted)!important}
body.cv-site .infra-page .infra-back-row a:hover{color:var(--infra-accent)!important}
body.cv-site .infra-page .infra-model-wrap{
  background:radial-gradient(ellipse at 50% 42%,var(--infra-surface) 0,var(--infra-surface-soft) 78%)!important;
}
body.cv-site .infra-page .infra-model-grain{
  background:linear-gradient(125deg,rgba(255,255,255,.14),transparent 45%,rgba(0,0,0,.035))!important;
}
body.cv-site .infra-page #infra-map{width:100%;height:510px;border-radius:6px;overflow:hidden;background:var(--infra-surface-soft)}
body.cv-site .infra-page .infra-map-marker{
  width:38px;height:38px;border:2px solid #fff;border-radius:50%;background:var(--infra-accent-strong);
  color:var(--infra-surface);font-size:11px;font-weight:750;box-shadow:0 3px 14px rgba(0,0,0,.42);
}
body.cv-site .infra-page .infra-map-marker.is-active{background:#a9d477;color:#142014;border-color:#f4ffe8;transform:scale(1.15)}
body.cv-site .infra-page .maplibregl-popup-content{
  color:var(--infra-text);background:var(--infra-surface);font:12px/1.55 var(--sans);
  border:1px solid var(--infra-divider);border-radius:7px;padding:12px 14px;
}
body.cv-site .infra-page .maplibregl-popup-tip{border-top-color:var(--infra-surface);border-bottom-color:var(--infra-surface)}
body.cv-site .infra-page .maplibregl-ctrl-group{
  border:1px solid var(--infra-divider);background:var(--infra-surface);box-shadow:var(--infra-shadow);
}
body.cv-site .infra-page .maplibregl-ctrl-group button{background-color:var(--infra-surface)}
body.cv-site .infra-page .maplibregl-ctrl-group button+button{border-top-color:var(--infra-divider)}
body.cv-site .infra-page .maplibregl-ctrl-scale{color:var(--infra-heading);background:var(--infra-surface);border-color:var(--infra-divider)}
body.cv-site .infra-page .maplibregl-ctrl-attrib{color:var(--infra-text);background:var(--infra-surface)}
body.cv-site .infra-page .maplibregl-ctrl-attrib a{color:var(--infra-accent)}
body.cv-site .infra-page .infra-3d-caption{
  display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-top:9px;color:var(--infra-muted);font-size:9px;line-height:1.6;
}
body.cv-site .infra-page .infra-3d-caption i{color:var(--infra-accent)}
body.cv-site .infra-page .infra-exterior-hint{
  margin-left:auto;color:var(--infra-muted);font-size:8px;
}
@media (prefers-color-scheme:dark){
  body.cv-site .infra-page .infra-topology-panel img{filter:invert(.92) hue-rotate(180deg)}
  body.cv-site .infra-page .infra-model-wrap{
    background:radial-gradient(ellipse at 50% 42%,#34383e 0,#22262b 78%)!important;
  }
  body.cv-site .infra-page .infra-model-grain{
    background:linear-gradient(125deg,rgba(255,255,255,.04),transparent 45%,rgba(0,0,0,.15))!important;
  }
  body.cv-site .infra-page .maplibregl-ctrl-icon{filter:invert(1)}
}
@media (prefers-color-scheme:light){
  body.cv-site .infra-page .infra-topology-panel img{filter:none}
  body.cv-site .infra-page .maplibregl-ctrl-icon{filter:none}
}
@media(max-width:620px){
  body.cv-site .infra-page #infra-map{height:420px}
  body.cv-site .infra-page .infra-map-panel{padding:10px}
  body.cv-site .infra-page .infra-map-controls button,
  body.cv-site .infra-page .infra-site-switch button{min-height:40px;padding:9px 12px}
  body.cv-site .infra-page .infra-map-header{align-items:flex-start;flex-direction:column;gap:4px}
  body.cv-site .infra-page .infra-model-controls button{min-height:40px;padding:9px 12px}
  body.cv-site .infra-page .infra-exterior-hint{width:100%;margin-left:0}
}
@media(prefers-reduced-motion:reduce){
  body.cv-site .infra-page *{scroll-behavior:auto!important;animation-duration:.01ms!important;transition-duration:.01ms!important}
}


body.cv-site .infra-page .infra-map-fallback{
  min-height:330px;display:flex;flex-direction:column;align-items:center;justify-content:center;
  gap:12px;padding:28px;text-align:center;color:var(--infra-text);background:var(--infra-surface-soft);
}
body.cv-site .infra-page .infra-map-fallback b{font-size:15px;color:var(--infra-heading)}
body.cv-site .infra-page .infra-map-fallback span{max-width:430px;font-size:11px;line-height:1.7;color:var(--infra-muted)}
body.cv-site .infra-page .infra-map-fallback a{
  display:inline-flex;align-items:center;gap:7px;margin-top:4px;padding:11px 15px;
  color:var(--infra-surface)!important;background:var(--infra-accent-strong)!important;border-radius:6px;font-size:10px;font-weight:650;
}

</style>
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
            <button type="button" id="infra-explore-interior">Explore interior</button>
            <button type="button" id="infra-reset-view">Reset camera</button>
            <span class="infra-exterior-hint">Tap the building or Explore interior to see the server room.</span>
          </div>
          <div class="infra-3d-caption"><i class="ri-satellite-line" aria-hidden="true"></i> Animated Starlink satellite paths are illustrative, not live satellite telemetry.</div>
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
          <button type="button" id="infra-map-tilt" class="active">3D tilt: on</button>
          <button type="button" id="infra-map-buildings" class="active">3D buildings: on</button>
          <button type="button" id="infra-map-globe">Globe view: off</button>
        </div>
        <div id="infra-map" role="application" aria-label="3D satellite map showing SVS Kokopo, Lae Head Office, and Hagen installations"></div>
        <div class="infra-map-status" id="infra-map-status" data-state="loading" role="status" aria-live="polite">Loading satellite imagery, elevation, waterways and 3D building data…</div>
        <div class="infra-map-attribution">Satellite imagery: <a href="https://www.esri.com/en-us/arcgis/products/arcgis-world-imagery" target="_blank" rel="noopener">Esri World Imagery</a>. Elevation: AWS Terrarium terrain tiles. Roads, waterways, place names and building footprints: OpenFreeMap / OpenStreetMap. VPN links are logical overlays. 3D building heights appear only where mapped data exists; these are not photogrammetric building reconstructions.</div>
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
  ctx.font='700 42px Arial, sans-serif';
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
  const rack=new THREE.Group();
  rack.position.set(x,.1,z);
  rack.scale.setScalar(scale);
  const frame=ownedMat('#69747a',.34,.8);
  const front=ownedMat('#171d22',.52,.28);
  const metal=ownedMat('#aeb7b8',.38,.65);
  const server=ownedMat('#303b42',.38,.5);
  addBox(rack,1.04,2.45,.82,0,1.28,0,frame);
  addBox(rack,.9,2.27,.07,0,1.28,.43,front);
  addBox(rack,.045,2.28,.08,-.43,1.28,.47,metal,false);
  addBox(rack,.045,2.28,.08,.43,1.28,.47,metal,false);
  for(let unit=0;unit<7;unit++) {
    const y=.34+unit*.29;
    addBox(rack,.78,.205,.075,0,y,.5,server,false);
    addBox(rack,.58,.018,.012,0,y+.045,.545,metal,false);
    for(let led=0;led<3;led++) {
      const lamp=new THREE.Mesh(new THREE.SphereGeometry(.022,8,8),ownedMat(led===0?'#82d6a0':'#82b9dc',.3));
      lamp.position.set(.27-led*.075,y,.56); rack.add(lamp);
    }
  }
  const rackLabel=makeLabel(label,'#e8f2ed','#27352f');
  rackLabel.scale.set(1.15,.28,1);
  rackLabel.position.set(0,2.66,.52);
  rack.add(rackLabel);
  parent.add(rack);
  return rack;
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
  parent.add(device);
  return device;
}
function addCable(parent,points,color='#85b6c7') {
  const curve=new THREE.CatmullRomCurve3(points.map(point=>new THREE.Vector3(...point)));
  const cable=new THREE.Mesh(new THREE.TubeGeometry(curve,28,.024,7,false),ownedMat(color,.38,.25));
  parent.add(cable);
}
function buildInterior(site) {
  interiorRoot=new THREE.Group();
  interiorRoot.visible=false;
  modelRoot.add(interiorRoot);
  const floorMat=ownedMat('#c4cbc1',.88);
  addBox(interiorRoot,4.5,.09,3.6,0,.06,-.08,floorMat,false);
  if(site.building==='office') {
    addServerRack(interiorRoot,-1.55,.2,'SERVER RACK',.9);
    addServerRack(interiorRoot,0,.2,'NETWORK CORE',.9);
    addServerRack(interiorRoot,1.55,.2,'STORAGE / UPS',.9);
    addRouterPanel(interiorRoot,-1.15,2.35,1.05,'MIKROTIK RB1100AHx4');
    addRouterPanel(interiorRoot,1.05,2.35,1.05,'CORE SWITCH','mikrotik');
    addCable(interiorRoot,[[-1.15,2.18,.8],[-1.15,1.7,.6],[-.55,1.45,.45],[0,1.25,.45]],'#85b6c7');
    addCable(interiorRoot,[[1.05,2.18,.8],[1.05,1.7,.65],[.55,1.45,.45],[0,1.25,.45]],'#a9cc85');
    addCable(interiorRoot,[[0,1.2,.45],[.75,1.12,.5],[1.5,1.15,.4]],'#e2bc83');
  } else {
    addServerRack(interiorRoot,-1.05,-.05,'BRANCH NETWORK',.86);
    addRouterPanel(interiorRoot,.95,1.65,1.1,'MIKROTIK VPN CLIENT');
    addRouterPanel(interiorRoot,.95,1.18,1.1,'STARLINK BYPASS','starlink');
    addCable(interiorRoot,[[-.6,1.4,.46],[0,1.4,.55],[.7,1.58,.9]],'#85b6c7');
    addCable(interiorRoot,[[.7,1.24,.9],[.2,.95,.75],[-.65,.95,.45]],'#a9cc85');
    addCable(interiorRoot,[[-1.05,.65,.35],[-.3,.62,.75],[.5,.62,.85]],'#e2bc83');
  }
  const roomTitle=makeLabel(site.building==='office'?'HEAD OFFICE SERVER ROOM':'BRANCH NETWORK EQUIPMENT','#eff6ed','#24352a');
  roomTitle.scale.set(2.6,.56,1);
  roomTitle.position.set(0,site.building==='office'?5.9:3.05,-1.45);
  interiorRoot.add(roomTitle);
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
  addBox(modelRoot,11.2,.22,8.7,0,-.17,0,groundMat);
  if(site.building==='office') addOffice(modelRoot); else addHouse(modelRoot);
  addBox(modelRoot,1.5,.09,.9,-3.8,-.035,2.4,trimMat,false);
  addTree(modelRoot,-4.5,-2.8,.82);
  addTree(modelRoot,4.5,-2.7,.9);
  addTree(modelRoot,-4.6,2.8,.78);
  addTree(modelRoot,4.4,2.7,.82);
  addTree(modelRoot,-3.4,0,.55);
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
  const badge=makeLabel(site.short+' · '+(site.building==='office'?'WIREGUARD CENTRAL HUB':'STARLINK BRANCH SITE'));
  badge.scale.set(2.8,.7,1);badge.position.set(-3.15,.48,-3.15);modelRoot.add(badge);
  const groundRing=new THREE.Mesh(new THREE.TorusGeometry(1.2,.025,8,50),ownedMat('#92aa7d'));
  groundRing.rotation.x=Math.PI/2;groundRing.position.set(0,.02,0);modelRoot.add(groundRing);
  buildInterior(site);
  [0,1,2].forEach(i=>addSatelliteModel(modelRoot,dishPoint,i*2.1+0.4,8.3+i*.35));
}
function setInteriorMode(open,animate=true) {
  if(!interiorRoot||!camera||!controls)return;
  interiorMode=!!open;
  interiorRoot.visible=interiorMode;
  wallMat.transparent=interiorMode;wallMat.opacity=interiorMode?.12:1;wallMat.depthWrite=!interiorMode;wallMat.needsUpdate=true;
  roofMat.transparent=interiorMode;roofMat.opacity=interiorMode?.08:1;roofMat.depthWrite=!interiorMode;roofMat.needsUpdate=true;
  glassMat.transparent=interiorMode;glassMat.opacity=interiorMode?.35:1;glassMat.depthWrite=!interiorMode;glassMat.needsUpdate=true;
  if(interiorMode) {
    autoRotate=false;controls.autoRotate=false;
    byId('infra-rotate-toggle').classList.remove('active');
    byId('infra-rotate-toggle').textContent='Auto rotation: off';
    animateCameraTo(activeSite.building==='office'?[0.2,3.4,9.1]:[0.1,2.05,7.3],activeSite.building==='office'?[0,2.0,-.2]:[0,1.3,-.1],animate?1500:0);
  } else {
    animateCameraTo([10,8,12],[0,2.2,0],animate?1200:0);
  }
  byId('infra-explore-interior').textContent=interiorMode?'Exterior view':'Explore interior';
  byId('infra-explore-interior').classList.toggle('active',interiorMode);
}
function animateCameraTo(position,target,duration=1200) {
  if(!camera||!controls)return;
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
    if(raw<1) requestAnimationFrame(step);
    else controls.enabled=true;
  };
  requestAnimationFrame(step);
}
function enterBuildingInterior() {
  setInteriorMode(!interiorMode,true);
}
byId('infra-explore-interior').addEventListener('click',enterBuildingInterior);
canvas.addEventListener('pointerdown',event=>{modelPointerStart={x:event.clientX,y:event.clientY};});
canvas.addEventListener('pointerup',event=>{
  if(!modelPointerStart)return;
  const distance=Math.hypot(event.clientX-modelPointerStart.x,event.clientY-modelPointerStart.y);
  modelPointerStart=null;
  if(distance>7||interiorMode||!camera||!modelRoot)return;
  const rect=canvas.getBoundingClientRect();
  pointerNdc.x=((event.clientX-rect.left)/rect.width)*2-1;
  pointerNdc.y=-((event.clientY-rect.top)/rect.height)*2+1;
  raycaster.setFromCamera(pointerNdc,camera);
  const hit=raycaster.intersectObject(modelRoot,true).find(item=>item.object.userData.selectableBuilding);
  if(hit)enterBuildingInterior();
});


try {
  renderer = new THREE.WebGLRenderer({canvas,antialias:true,alpha:true});
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1,2.5));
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
  keyLight.position.set(8,13,8); keyLight.castShadow=true; keyLight.shadow.mapSize.set(2048,2048); scene.add(keyLight);
  const fillLight = new THREE.DirectionalLight('#cbd9c1',.8); fillLight.position.set(-8,6,-7); scene.add(fillLight);
  controls = new OrbitControls(camera,renderer.domElement);
  controls.enableDamping = true;
  controls.dampingFactor = .055;
  controls.minDistance = 6;
  controls.maxDistance = 26;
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
    updateSatelliteLinks(elapsed);
    renderer.render(scene,camera);
  });
} catch (error) {
  byId('infra-model-kind').textContent = '3D preview unavailable in this browser';
  modelWrap.insertAdjacentHTML('beforeend','<div class="infra-note" style="position:absolute;left:18px;right:18px;bottom:15px;background:#fff;padding:12px">Enable WebGL or open this page in a browser that supports 3D graphics to explore the model.</div>');
  console.error('SVS 3D model:',error);
}

function resetModel() {
  if (!camera || !controls) return;
  if(interiorMode)setInteriorMode(false,true);
  else animateCameraTo([10,8,12],[0,2.2,0],900);
}
function selectSite(id, moveMap = true) {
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


async function initializeSatelliteMap() {
  const mapStatus=byId('infra-map-status');
  const mapContainer=byId('infra-map');
  try {
    const maplibregl=await import('https://unpkg.com/maplibre-gl@6.23.1/dist/maplibre-gl.mjs');
    const map=new maplibregl.Map({
      container:'infra-map',
      center:[147.25,-5.35],
      zoom:4.85,
      pitch:54,
      bearing:-17,
      antialias:true,
      attributionControl:{compact:true},
      style:{
        version:8,
        glyphs:'https://tiles.openfreemap.org/fonts/{fontstack}/{range}.pbf',
        sources:{
          satellite:{
            type:'raster',
            tiles:['https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'],
            tileSize:256,
            maxzoom:19,
            attribution:'Imagery © Esri, Maxar, Earthstar Geographics; place and building data © OpenStreetMap contributors / OpenFreeMap and contributors'
          },
          terrainSource:{
            type:'raster-dem',
            tiles:['https://s3.amazonaws.com/elevation-tiles-prod/terrarium/{z}/{x}/{y}.png'],
            tileSize:256,
            maxzoom:15,
            encoding:'terrarium',
            attribution:'Terrain © AWS Elevation Tiles / Mapzen'
          }
        },
        layers:[
          {id:'satellite-imagery',type:'raster',source:'satellite',paint:{'raster-opacity':1}}
        ]
      }
    });
    window.svsMap=map;
    map.addControl(new maplibregl.NavigationControl({visualizePitch:true}),'top-right');
    map.addControl(new maplibregl.ScaleControl({unit:'metric'}),'bottom-left');

    const markerButtons=[];
    map.on('load',()=>{
      try {
        map.setTerrain({source:'terrainSource',exaggeration:1.25});
      } catch(terrainError) {
        console.warn('SVS terrain layer unavailable:',terrainError);
      }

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
        id:'svs-roads',
        source:'openfreemap',
        'source-layer':'transportation',
        type:'line',
        minzoom:10,
        paint:{'line-color':'#f1d4a8','line-width':['interpolate',['linear'],['zoom'],10,.35,16,2.2],'line-opacity':.58}
      });
      map.addLayer({
        id:'svs-3d-buildings',
        source:'openfreemap',
        'source-layer':'building',
        type:'fill-extrusion',
        minzoom:13.5,
        filter:['any',['has','render_height'],['has','height'],['has','building:levels']],
        paint:{
          'fill-extrusion-color':'#a8b6a0',
          'fill-extrusion-height':['to-number',['coalesce',['get','render_height'],['get','height'],['*',['to-number',['get','building:levels'],1],3]],0],
          'fill-extrusion-base':['to-number',['coalesce',['get','render_min_height'],['get','min_height'],0],0],
          'fill-extrusion-opacity':.86,
          'fill-extrusion-vertical-gradient':true
        }
      });

      map.addSource('vpn-lines',{type:'geojson',data:{
        type:'FeatureCollection',
        features:[
          {type:'Feature',properties:{name:'Kokopo ↔ Lae HO WireGuard'},geometry:{type:'LineString',coordinates:[[sites.kokopo.lng,sites.kokopo.lat],[sites.lae.lng,sites.lae.lat]]}},
          {type:'Feature',properties:{name:'Hagen ↔ Lae HO WireGuard'},geometry:{type:'LineString',coordinates:[[sites.hagen.lng,sites.hagen.lat],[sites.lae.lng,sites.lae.lat]]}}
        ]
      }});
      map.addLayer({
        id:'vpn-lines-layer',type:'line',source:'vpn-lines',
        layout:{'line-cap':'round','line-join':'round'},
        paint:{'line-color':'#c8e6a4','line-width':3,'line-opacity':.92,'line-dasharray':[2,2]}
      });

      Object.values(sites).forEach((site,index)=>{
        const marker=document.createElement('button');
        marker.type='button';
        marker.className='infra-map-marker';
        marker.textContent=String(index+1);
        marker.title=site.title+' · '+site.lat.toFixed(7)+', '+site.lng.toFixed(7);
        marker.setAttribute('aria-label','Select '+site.title+' installation');
        marker.addEventListener('click',()=>{
          markerButtons.forEach(button=>button.classList.toggle('is-active',button===marker));
          selectSite(site.id,false);
        });
        markerButtons.push(marker);
        new maplibregl.Marker({element:marker,anchor:'center'})
          .setLngLat([site.lng,site.lat])
          .setPopup(new maplibregl.Popup({offset:20}).setHTML(
            '<strong>'+site.title+'</strong><br>'+site.region+'<br><small>'+site.lat.toFixed(7)+', '+site.lng.toFixed(7)+'</small>'
          )).addTo(map);
      });
      map.resize();
      map.fitBounds([[sites.hagen.lng,sites.hagen.lat],[sites.kokopo.lng,sites.kokopo.lat]],{
        padding:{top:48,bottom:48,left:48,right:48},duration:650,maxZoom:5.25,pitch:52
      });
      mapStatus.dataset.state='ready';
      mapStatus.textContent='Satellite imagery ready · 3D terrain enabled · mapped buildings, rivers and roads appear where source data exists.';
      byId('infra-map-buildings').classList.add('active');
    });
    map.on('error',event=>{
      console.warn('SVS map tile or vector source:',event.error||event);
      const sourceId=event.sourceId||'';
      if(sourceId==='satellite') {
        mapStatus.dataset.state='warning';
        mapStatus.textContent='Map is active, but some satellite imagery tiles could not be fetched. Use the Google satellite link for this site.';
      }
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
      if(id==='all') {
        map.fitBounds([[sites.hagen.lng,sites.hagen.lat],[sites.kokopo.lng,sites.kokopo.lat]],{
          padding:65,duration:950,maxZoom:5.25,pitch:52
        });
      } else {
        const site=sites[id];
        selectSite(id,false);
        map.flyTo({center:[site.lng,site.lat],zoom:15.5,pitch:65,bearing:-18,duration:1300});
      }
    }));
    byId('infra-map-tilt').addEventListener('click',()=>{
      const tilted=map.getPitch()<20;
      map.easeTo({pitch:tilted?62:0,bearing:tilted?-18:0,duration:850});
      byId('infra-map-tilt').textContent='3D tilt: '+(tilted?'on':'off');
      byId('infra-map-tilt').classList.toggle('active',tilted);
    });
    byId('infra-map-buildings').addEventListener('click',()=>{
      const visible=map.getLayoutProperty('svs-3d-buildings','visibility')!=='none';
      map.setLayoutProperty('svs-3d-buildings','visibility',visible?'none':'visible');
      byId('infra-map-buildings').textContent='3D buildings: '+(visible?'off':'on');
      byId('infra-map-buildings').classList.toggle('active',!visible);
    });
    byId('infra-map-globe').addEventListener('click',()=>{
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
</script>
@endpush
