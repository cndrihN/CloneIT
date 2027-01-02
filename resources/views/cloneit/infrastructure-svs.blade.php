@extends('cloneit.layout')

@push('styles')
@endpush

@push('styles')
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
  --infra-accent:#16b84e;
  --infra-accent-strong:#16b84e;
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
  color:var(--infra-bg)!important;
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
body.cv-site .infra-page .infra-map-marker.is-active{background:#22c55e;color:#142014;border-color:#f4ffe8;transform:scale(1.15)}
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


#infra-3d-fallback{position:absolute;inset:0;z-index:0;display:flex;align-items:center;justify-content:center;overflow:hidden;padding:8px;pointer-events:none}#infra-3d-fallback[hidden]{display:none!important}#infra-3d-fallback svg{width:100%;height:100%;object-fit:contain}#infra-3d-fallback span{position:absolute;bottom:10px;padding:6px 10px;background:#263b2d;color:#fff;border-radius:99px;font-size:8px}#infra-model-canvas{position:relative;z-index:1}.infra-webgl-note{position:absolute;z-index:4;left:12px;right:12px;bottom:10px;padding:9px 12px;background:#263b2d;color:#fff;border-radius:7px;font-size:10px}
/* Final SVS page polish: larger supporting type and borderless surfaces. */
body.cv-site .infra-page .infra-crumb{font-size:11px!important}
body.cv-site .infra-page .infra-hero-copy{font-size:16px!important}
body.cv-site .infra-page .infra-light-btn,body.cv-site .infra-page .infra-quiet-btn{font-size:13px!important}
body.cv-site .infra-page .infra-metric span{font-size:10px!important}
body.cv-site .infra-page .infra-kicker{font-size:11px!important}
body.cv-site .infra-page .infra-section-head p{font-size:14px!important}
body.cv-site .infra-page .infra-stage-top b{font-size:13px!important}
body.cv-site .infra-page .infra-stage-top span{font-size:10px!important}
body.cv-site .infra-page .infra-site-switch button,body.cv-site .infra-page .infra-map-controls button{font-size:11px!important}
body.cv-site .infra-page .infra-float-callout,body.cv-site .infra-page .infra-float-callout b{font-size:10px!important}
body.cv-site .infra-page .infra-float-callout small{font-size:9px!important}
body.cv-site .infra-page .infra-model-controls button{font-size:11px!important}
body.cv-site .infra-page .infra-model-controls span{font-size:10px!important}
body.cv-site .infra-page .infra-live-label{font-size:10px!important}
body.cv-site .infra-page .infra-site-kind{font-size:12px!important}
body.cv-site .infra-page .infra-site-description{font-size:13px!important}
body.cv-site .infra-page .infra-data-row span{font-size:11px!important}
body.cv-site .infra-page .infra-data-row b{font-size:12px!important}
body.cv-site .infra-page .infra-map-actions a{font-size:11px!important}
body.cv-site .infra-page .infra-note{font-size:10px!important}
body.cv-site .infra-page .infra-map-header b{font-size:13px!important}
body.cv-site .infra-page .infra-map-header span{font-size:10px!important}
body.cv-site .infra-page .infra-map-attribution{font-size:10px!important}
body.cv-site .infra-page .infra-map-status{font-size:11px!important}
body.cv-site .infra-page .infra-map-marker{font-size:12px!important}
body.cv-site .infra-page .infra-topology-foot{font-size:11px!important}
body.cv-site .infra-page .infra-info-card .infra-card-number{font-size:10px!important}
body.cv-site .infra-page .infra-info-card h3{font-size:17px!important}
body.cv-site .infra-page .infra-info-card p{font-size:12px!important}
body.cv-site .infra-page .infra-subnet-card span{font-size:10px!important}
body.cv-site .infra-page .infra-subnet-card small{font-size:11px!important}
body.cv-site .infra-page .infra-bottom-note{font-size:11px!important}
body.cv-site .infra-page .infra-back-row{font-size:12px!important}
body.cv-site .infra-page .infra-3d-caption{font-size:11px!important}
body.cv-site .infra-page .infra-exterior-hint{font-size:10px!important}
body.cv-site .infra-page .infra-map-fallback b{font-size:17px!important}
body.cv-site .infra-page .infra-map-fallback span{font-size:13px!important}
body.cv-site .infra-page .infra-map-fallback a{font-size:12px!important}
body.cv-site .infra-page #infra-3d-fallback span{font-size:10px!important}
body.cv-site .infra-page .infra-webgl-note{font-size:12px!important}
body.cv-site .infra-page :is(.infra-stage-panel,.infra-site-panel,.infra-map-panel,.infra-topology-panel,.infra-info-card,.infra-subnet-card,.infra-float-callout){
 border:0!important;background:var(--infra-surface)!important;
 box-shadow:var(--infra-shadow,0 12px 32px rgba(30,45,32,.09))!important;border-radius:16px!important;
}
body.cv-site .infra-page .infra-subnet-card{background:var(--infra-surface-soft)!important}
body.cv-site .infra-page .infra-bottom-note{
 border:0!important;border-left:0!important;border-radius:14px!important;
 background:var(--infra-surface-soft)!important;box-shadow:var(--infra-shadow,0 8px 22px rgba(30,45,32,.07));
}
body.cv-site .infra-page .infra-map-panel{background:var(--infra-surface)!important}
body.cv-site .infra-page #infra-map{border-radius:12px!important}
/* High-contrast pill actions: no borders, with distinct inactive and active fills. */
body.cv-site .infra-page :is(.infra-light-btn,.infra-quiet-btn,.infra-site-switch button,.infra-map-controls button,.infra-model-controls button,.infra-map-actions a,.infra-map-fallback a){
 border:0!important;border-radius:999px!important;min-height:40px;padding:10px 16px;
 font-weight:650;box-shadow:0 3px 10px rgba(23,39,27,.09);text-decoration:none;
}
body.cv-site .infra-page .infra-light-btn,body.cv-site .infra-page .infra-map-actions a:not(.secondary),body.cv-site .infra-page .infra-map-fallback a{color:var(--infra-bg)!important;background:var(--infra-accent-strong)!important}
body.cv-site .infra-page .infra-quiet-btn,body.cv-site .infra-page .infra-map-actions a.secondary{color:var(--infra-chip-text)!important;background:var(--infra-chip)!important}
body.cv-site .infra-page :is(.infra-site-switch button,.infra-map-controls button,.infra-model-controls button){color:var(--infra-chip-text)!important;background:var(--infra-chip)!important}
body.cv-site .infra-page :is(.infra-site-switch button[aria-pressed=true],.infra-map-controls button.active,.infra-model-controls button.active){color:var(--infra-bg)!important;background:var(--infra-accent-strong)!important}
body.cv-site .infra-page .infra-model-controls{border-top:0!important}
body.cv-site .infra-page :is(.infra-site-switch,.infra-map-controls,.infra-model-controls){gap:9px}
body.cv-site .infra-page :is(.infra-light-btn,.infra-quiet-btn,.infra-site-switch button,.infra-map-controls button,.infra-model-controls button,.infra-map-actions a):focus-visible{outline:2px solid var(--infra-accent)!important;outline-offset:3px}
body.cv-site .infra-page .infra-map-marker{border:0!important;border-radius:50%!important;box-shadow:0 0 0 2px var(--infra-surface),0 4px 14px rgba(0,0,0,.35)!important}
body.cv-site .infra-page .maplibregl-ctrl-group{border:0!important;border-radius:999px!important;overflow:hidden;background:var(--infra-surface)!important}
body.cv-site .infra-page .maplibregl-ctrl-group button{border:0!important;border-radius:999px!important;background:var(--infra-surface-soft)!important}
body.cv-site .infra-page .maplibregl-ctrl-group button+button{border-top:0!important}
/* Clear, borderless project disclosure. */
body.cv-site .infra-page .infra-disclosure{display:flex;align-items:flex-start;gap:14px;margin-top:22px;margin-bottom:10px;padding:18px 20px;border:0!important;border-radius:16px;color:var(--infra-text)!important;background:var(--infra-surface)!important;box-shadow:var(--infra-shadow,0 10px 28px rgba(30,45,32,.08))}
body.cv-site .infra-page .infra-disclosure-icon{flex:0 0 38px;width:38px;height:38px;display:grid;place-items:center;border-radius:50%;color:var(--infra-chip-text);background:var(--infra-chip);font-size:19px}
body.cv-site .infra-page .infra-disclosure h2{margin:0 0 5px;font-size:14px!important;font-weight:750;color:var(--infra-heading)!important}
body.cv-site .infra-page .infra-disclosure p{margin:0;font-size:14px!important;line-height:1.65;color:var(--infra-muted)!important}
@media(max-width:620px){body.cv-site .infra-page .infra-disclosure{gap:10px;padding:15px 14px;margin-top:16px}body.cv-site .infra-page .infra-disclosure-icon{flex-basis:34px;width:34px;height:34px}body.cv-site .infra-page .infra-disclosure p{font-size:13px!important}}


/* Keep the satellite telemetry clarification inside the 3D controls card. */
body.cv-site .infra-page .infra-model-controls .infra-3d-caption{
  display:flex;flex:0 0 100%;width:100%;max-width:100%;min-width:0;
  box-sizing:border-box;align-items:flex-start;gap:9px;
  margin:4px 0 0;padding:11px 13px;
  border:0;border-radius:12px;
  background:var(--infra-surface-soft)!important;
  color:var(--infra-muted)!important;
  font-size:11px!important;line-height:1.55;
  white-space:normal;overflow-wrap:anywhere;word-break:normal;
}
body.cv-site .infra-page .infra-model-controls .infra-3d-caption i{
  flex:0 0 auto;margin-top:2px;color:var(--infra-accent)!important;
}
body.cv-site .infra-page .infra-model-controls .infra-3d-caption span{
  display:block;flex:1 1 auto;width:auto;min-width:0;margin:0;
  color:var(--infra-muted)!important;font-size:11px!important;line-height:1.55;
  white-space:normal;overflow-wrap:anywhere;word-break:normal;
}
@media(max-width:620px){
  body.cv-site .infra-page .infra-model-controls .infra-3d-caption{
    flex-basis:100%;width:100%;margin:5px 0 0;padding:10px 12px;
    font-size:11px!important;line-height:1.5;
  }
  body.cv-site .infra-page .infra-model-controls .infra-3d-caption span{
    font-size:11px!important;line-height:1.5;
  }
}


/* SVS page action colour system: every green action uses the site green (#16b84e). */
body.cv-site .infra-page :is(
  .infra-light-btn,
  .infra-map-actions a:not(.secondary),
  .infra-map-fallback a,
  .infra-site-switch button[aria-pressed="true"],
  .infra-site-switch button.active,
  .infra-map-controls button.active,
  .infra-model-controls button.active,
){
  color:#17200f!important;
  background-color:#16b84e!important;
  border-color:transparent!important;
}
body.cv-site .infra-page :is(
  .infra-light-btn,
  .infra-map-actions a:not(.secondary),
  .infra-map-fallback a,
  .infra-site-switch button[aria-pressed="true"],
  .infra-site-switch button.active,
  .infra-map-controls button.active,
  .infra-model-controls button.active
):hover{
  color:#17200f!important;
  background-color:#22c55e!important;
}
body.cv-site .infra-page :is(
  .infra-light-btn,
  .infra-map-actions a:not(.secondary),
  .infra-map-fallback a,
  .infra-site-switch button[aria-pressed="true"],
  .infra-site-switch button.active,
  .infra-map-controls button.active,
  .infra-model-controls button.active
):focus-visible{
  outline:2px solid #4ade80!important;
  outline-offset:3px;
  box-shadow:0 0 0 4px color-mix(in srgb,#16b84e 24%,transparent)!important;
}

/* All remaining SVS accent text uses the site green (#16b84e). */
body.cv-site .infra-page :is(
  .infra-hero h1 span,
  .infra-kicker,
  .infra-live-label,
  .infra-map-attribution a,
  .maplibregl-ctrl-attrib a,
  .infra-topology-foot a,
  .infra-info-card .infra-card-number,
  .infra-back-row a:hover,
  .infra-model-controls .infra-3d-caption i
){
  color:#16b84e!important;
}
body.cv-site .infra-page .infra-map-status:before{
  background-color:#16b84e!important;
}
body.cv-site .infra-page .infra-map-fallback a{
  color:#17200f!important;
  background-color:#16b84e!important;
}
body.cv-site .infra-page .infra-map-fallback a:hover{
  color:#17200f!important;
  background-color:#22c55e!important;
}


/* Numbered red SVG pins: SVG tip coincides with the MapLibre bottom anchor. */
body.cv-site .infra-page .infra-map-marker,
body.cv-site .infra-page .infra-map-marker.is-active{
  display:block!important;
  box-sizing:border-box!important;
  width:40px!important;height:48px!important;
  min-width:40px!important;min-height:48px!important;
  max-width:40px!important;max-height:48px!important;
  margin:0!important;padding:0!important;
  overflow:visible!important;
  border:0!important;border-radius:0!important;
  background:transparent!important;
  box-shadow:none!important;
  /* Preserve MapLibre's absolute positioning and inline projection transform. */
  line-height:0!important;font-size:0!important;
  cursor:pointer;
}
body.cv-site .infra-page .infra-map-pin{
  display:block!important;
  width:40px!important;height:48px!important;
  margin:0!important;padding:0!important;
  overflow:visible!important;
  filter:drop-shadow(0 0 2px rgba(255,255,255,.9)) drop-shadow(0 2px 3px rgba(0,0,0,.45));
}
body.cv-site .infra-page .infra-map-marker.is-active .infra-map-pin{
  filter:drop-shadow(0 0 3px rgba(239,68,68,.7)) drop-shadow(0 2px 3px rgba(0,0,0,.45));
}

/* SVS game-style walkthrough controls */
body.cv-site .infra-page .infra-model-wrap{position:relative!important;isolation:isolate;overflow:hidden}
body.cv-site .infra-page #infra-model-canvas{touch-action:none}

body.cv-site .infra-page .infra-nav-modes{display:flex;flex-wrap:wrap;align-items:center;gap:8px;width:100%;margin-top:5px}
body.cv-site .infra-page .infra-nav-modes button{border-radius:999px!important;padding:9px 15px!important;min-height:40px!important;font-weight:700}
body.cv-site .infra-page .infra-navigation-hint{display:block;width:100%;font-size:12px;line-height:1.55;color:var(--infra-muted)!important}
body.cv-site .infra-page .infra-equipment-info{width:100%;padding:13px 15px;border-radius:14px;background:var(--infra-card);color:var(--infra-text);box-shadow:var(--infra-shadow);margin-top:7px}
body.cv-site .infra-page .infra-equipment-heading{display:flex;justify-content:space-between;align-items:flex-start;gap:12px}
body.cv-site .infra-page .infra-equipment-heading small{display:block;color:var(--infra-accent);font-size:10px;letter-spacing:.1em;text-transform:uppercase}
body.cv-site .infra-page .infra-equipment-heading b{display:block;color:var(--infra-heading);font-size:15px;margin-top:3px}
body.cv-site .infra-page .infra-equipment-heading button{width:34px;height:34px;min-height:34px!important;border-radius:50%!important;padding:0!important;font-size:22px;line-height:1}
body.cv-site .infra-page .infra-equipment-info p{margin:8px 0 0;color:var(--infra-muted);font-size:12px;line-height:1.55}
body.cv-site .infra-page .infra-walk-pad[hidden],body.cv-site .infra-page .infra-equipment-info[hidden]{display:none!important}
body.cv-site .infra-page .infra-walk-pad{position:absolute;z-index:12;left:13px;bottom:13px;width:128px;padding:9px;border-radius:16px;background:rgba(20,29,26,.82);backdrop-filter:blur(10px);box-shadow:0 8px 22px rgba(0,0,0,.24);touch-action:none}
body.cv-site .infra-page .infra-walk-pad-grid{display:grid;grid-template-columns:repeat(3,36px);grid-template-rows:repeat(2,36px);justify-content:center;gap:4px}
body.cv-site .infra-page .infra-walk-pad-grid button{min-height:36px!important;width:36px;height:36px;border:0!important;border-radius:50%!important;padding:0!important;background:#e5ece6!important;color:#1e3027!important;font-size:17px;font-weight:800;touch-action:none;user-select:none}
body.cv-site .infra-page .infra-walk-pad-grid button:nth-child(1){grid-column:2}
body.cv-site .infra-page .infra-walk-pad-grid button:nth-child(2){grid-column:1;grid-row:2}
body.cv-site .infra-page .infra-walk-pad-grid button:nth-child(3){grid-column:2;grid-row:2}
body.cv-site .infra-page .infra-walk-pad-grid button:nth-child(4){grid-column:3;grid-row:2}
body.cv-site .infra-page .infra-walk-pad-grid button.pressed{background:var(--infra-accent-strong)!important;transform:scale(.94)}
body.cv-site .infra-page .infra-walk-pad small{display:block;text-align:center;color:#f4f7f1;font-size:9px;letter-spacing:.18em;margin-top:5px}
body.cv-site .infra-page .infra-model-wrap:has(.infra-walk-pad:not([hidden])) .infra-float-callout{opacity:.45}
@media (min-width:761px){body.cv-site .infra-page .infra-navigation-hint{font-size:13px}}
@media (max-width:760px){
 body.cv-site .infra-page .infra-model-controls{gap:8px}
 body.cv-site .infra-page .infra-nav-modes button{flex:1 1 auto;min-width:108px}
 body.cv-site .infra-page .infra-walk-pad{width:118px}
 body.cv-site .infra-page .infra-equipment-info{padding:11px 12px}
}

/* Real 3D terrain canvas overlays the hidden-but-live MapLibre texture source. */
body.cv-site .infra-page .infra-map-viewport{position:relative;width:100%;min-height:320px;overflow:hidden;border-radius:10px;isolation:isolate;background:#102b3a}
body.cv-site .infra-page #infra-map{position:relative;z-index:1;width:100%;height:620px;border-radius:10px;overflow:hidden;background:var(--infra-surface-soft);transition:opacity .12s ease}
body.cv-site .infra-page #infra-map[hidden]{display:none!important}
body.cv-site .infra-page #infra-map.infra-map-source-hidden{opacity:0!important;pointer-events:none!important}
body.cv-site .infra-page #infra-game-world{position:absolute;z-index:5;inset:0;width:100%;height:100%;overflow:hidden;border-radius:10px;background:#8bb5c8;pointer-events:auto}
body.cv-site .infra-page #infra-game-world[hidden]{display:none!important}
body.cv-site .infra-page #infra-game-world-canvas{position:absolute;inset:0;display:block;width:100%;height:100%;touch-action:none;outline:none;cursor:grab}
 body.cv-site .infra-page #infra-game-world-canvas:active{cursor:grabbing}
body.cv-site .infra-page .infra-game-world-hud{position:absolute;z-index:2;inset:12px 12px auto 12px;display:flex;align-items:flex-start;gap:10px;flex-wrap:wrap;pointer-events:none;color:#f5f8f5;text-shadow:0 1px 6px rgba(0,0,0,.8)}
body.cv-site .infra-page .infra-game-world-hud>div{display:flex;flex-direction:column;gap:3px;padding:9px 12px;border-radius:12px;background:rgba(9,21,29,.76);backdrop-filter:blur(8px)}
body.cv-site .infra-page .infra-game-world-hud b{font-size:10px;letter-spacing:.09em;color:#f7faf6!important}
body.cv-site .infra-page .infra-game-world-hud small{font-size:8px;letter-spacing:.08em;color:#c4d7df}
body.cv-site .infra-page .infra-game-world-hud button{pointer-events:auto;margin-left:auto;min-height:36px;border:0;border-radius:999px;padding:8px 14px;background:#16b84e;color:#172516;font-weight:800;box-shadow:0 3px 12px rgba(0,0,0,.24)}
body.cv-site .infra-page .infra-game-world-hud span{align-self:flex-end;flex-basis:100%;max-width:max-content;padding:7px 10px;border-radius:9px;background:rgba(9,21,29,.72);font-size:10px;color:#e0ebee}
body.cv-site .infra-page #infra-world-mode.active{background:#16b84e!important;color:#172516!important;border-color:#16b84e!important}
body.cv-site .infra-page #infra-world-mode{font-weight:800}
body.cv-site .infra-page #infra-map-globe:disabled{opacity:.45;cursor:not-allowed}
@media(max-width:760px){
 body.cv-site .infra-page #infra-map{height:600px}
 body.cv-site .infra-page #infra-game-world{height:600px}
 body.cv-site .infra-page .infra-game-world-hud{inset:9px 9px auto 9px;gap:7px}
 body.cv-site .infra-page .infra-game-world-hud>div{padding:8px 10px}
 body.cv-site .infra-page .infra-game-world-hud b{font-size:9px}
 body.cv-site .infra-page .infra-game-world-hud small{font-size:7px}
 body.cv-site .infra-page .infra-game-world-hud span{font-size:9px}
}

/* Floating 3D camera controls stay inside the terrain viewport. */
body.cv-site .infra-page .infra-world-camera-controls{
  position:absolute;z-index:7;right:14px;top:50%;transform:translateY(-50%);
  display:flex;flex-direction:column;align-items:center;gap:7px;
  padding:9px;border-radius:20px;background:rgba(9,21,29,.78);
  border:1px solid rgba(232,245,236,.18);backdrop-filter:blur(12px);
  box-shadow:0 10px 28px rgba(0,0,0,.3);pointer-events:auto;
}
body.cv-site .infra-page .infra-world-camera-controls button{
  display:grid;place-items:center;width:43px;height:43px;min-height:43px!important;
  margin:0!important;padding:0!important;border:1px solid rgba(238,247,240,.22);
  border-radius:50%;background:rgba(242,248,243,.12);color:#f6fbf7;
  font-size:22px;line-height:1;box-shadow:none;cursor:pointer;
  transition:background .18s ease,transform .18s ease,border-color .18s ease;
}
body.cv-site .infra-page .infra-world-camera-controls button:hover{
  background:#16b84e;color:#172516;border-color:#16b84e;transform:scale(1.05);
}
body.cv-site .infra-page .infra-world-camera-controls button:focus-visible{
  outline:2px solid #4ade80;outline-offset:3px;
}
body.cv-site .infra-page .infra-world-camera-controls>span{
  display:block;width:25px;height:1px;margin:2px 0;background:rgba(235,246,238,.28);
}
body.cv-site .infra-page .infra-world-links-legend{
  display:flex;align-items:center;gap:7px;
  color:#ffe3e3!important;font-weight:750;letter-spacing:.045em;
}
body.cv-site .infra-page .infra-world-links-legend i{
  display:inline-block;flex:0 0 7px;width:7px;height:7px;border-radius:50%;
  background:#ff3434;box-shadow:0 0 0 3px rgba(255,52,52,.2),0 0 12px rgba(255,52,52,.8);
}
@media(max-width:760px){
 body.cv-site .infra-page .infra-world-camera-controls{
   top:auto;right:9px;bottom:12px;transform:none;gap:6px;padding:7px;border-radius:17px;
 }
 body.cv-site .infra-page .infra-world-camera-controls button{
   width:39px;height:39px;min-height:39px!important;font-size:20px;
 }
 body.cv-site .infra-page .infra-world-links-legend{max-width:calc(100% - 8px);font-size:8px!important}
}
</style>
@endpush

@section('content')
<div class="infra-page">
  <section class="infra-hero" id="infra-top">
    <div class="infra-container infra-hero-grid">
      <div>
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

  <aside class="infra-container infra-disclosure" aria-label="Project illustration and confidentiality notice">
    <span class="infra-disclosure-icon" aria-hidden="true"><i class="ri-shield-check-line"></i></span>
    <div><h2>Illustrative project overview</h2><p>This page presents an example illustration of the real infrastructure project I implemented across SVS Kokopo, Hagen and Lae Head Office. It does not reproduce the original live configuration or contain original operational data. All IP addresses, subnet ranges, DNS entries, VPN settings and other network values shown are illustrative placeholders only—not the actual deployed configuration. Confidential and sensitive details have intentionally been withheld.</p></div>
  </aside>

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
            <div id="infra-3d-fallback" role="img" aria-label="SVS branch house with rooftop Starlink dish and satellite signal">
<svg viewBox="0 0 800 430" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
<defs><linearGradient id="svwall" x2="0" y2="1"><stop stop-color="#f5f6ef"/><stop offset="1" stop-color="#bac6b7"/></linearGradient><linearGradient id="svside" x2="1" y2="1"><stop stop-color="#b7c2b3"/><stop offset="1" stop-color="#718370"/></linearGradient><linearGradient id="svroof" x2="1" y2="1"><stop stop-color="#596b59"/><stop offset="1" stop-color="#1d3025"/></linearGradient></defs>
<path d="M80 300 370 155 720 290 425 420Z" fill="#dfe8d7" stroke="#9eae9a" stroke-width="3"/>
<path d="M255 210 435 120 600 185 420 280Z" fill="url(#svwall)" stroke="#7b8c78" stroke-width="3"/>
<path d="M420 280 600 185 600 340 420 420Z" fill="url(#svside)" stroke="#697c68" stroke-width="3"/>
<path d="M255 210 420 280 420 420 255 350Z" fill="#e4e9de" stroke="#82917e" stroke-width="3"/>
<path d="M225 205 435 95 640 180 600 200 435 130 270 235Z" fill="url(#svroof)" stroke="#293c2e" stroke-width="5"/>
<path d="M300 248 350 269 350 324 300 303Z" fill="#6e9492" stroke="#405f58" stroke-width="4"/><path d="M445 310 493 286 493 348 445 372Z" fill="#26342b" stroke="#16251c" stroke-width="4"/>
<path d="M430 100v-38" stroke="#293a2c" stroke-width="6"/><ellipse cx="430" cy="58" rx="28" ry="10" transform="rotate(-18 430 58)" fill="#f6f8f1" stroke="#7e8e80" stroke-width="4"/>
<g transform="translate(440 22)"><rect x="-22" y="-9" width="44" height="18" rx="4" fill="#d9e4e8" stroke="#557082" stroke-width="2"/><path d="M-22 -4 -55 -14 -55 14 -22 4M22 -4 55 -14 55 14 22 4" fill="#315875" stroke="#90b6c9" stroke-width="2"/></g>
<path d="M440 40Q420 55 430 58M440 40Q490 48 438 60" fill="none" stroke="#57bce8" stroke-width="3" stroke-dasharray="7 6"/>
<g font-family="Arial,sans-serif" font-size="15" font-weight="700"><rect x="25" y="35" width="190" height="40" rx="8" fill="#263b2d"/><text x="40" y="61" fill="#fff">STARLINK SATELLITE</text><rect x="570" y="360" width="200" height="40" rx="8" fill="#263b2d"/><text x="590" y="386" fill="#fff">SVS BRANCH HOUSE</text></g>
</svg><span>Branch building · rooftop Starlink dish · satellite link</span></div>
            <div class="infra-model-grain"></div>
            <div class="infra-float-callout infra-float-top" id="infra-callout-top"><b>01 · STARLINK DISH → SATELLITE WAN</b><small>Roof-mounted satellite terminal</small></div>
            <div class="infra-float-callout infra-float-bottom" id="infra-callout-bottom"><b>02 · MIKROTIK → WIREGUARD CLIENT</b><small>Branch gateway tunnels to Lae HO</small></div>
          <div class="infra-walk-pad" id="infra-walk-pad" hidden aria-label="Walk navigation controls">
            <div class="infra-walk-pad-grid">
              <button type="button" data-walk-move="forward" aria-label="Move forward">↑</button>
              <button type="button" data-walk-move="left" aria-label="Move left">←</button>
              <button type="button" data-walk-move="backward" aria-label="Move backward">↓</button>
              <button type="button" data-walk-move="right" aria-label="Move right">→</button>
            </div><small>MOVE</small>
          </div>
          </div>
          <div class="infra-model-controls">
            <button type="button" id="infra-rotate-toggle" class="active">Auto rotation: on</button>
            <button type="button" id="infra-explore-interior">Explore interior</button>
            <button type="button" id="infra-reset-view">Reset camera</button>
            <div class="infra-nav-modes" role="group" aria-label="3D navigation mode">
              <button type="button" data-navigation-mode="orbit" class="active" aria-pressed="true">Orbit</button>
              <button type="button" data-navigation-mode="first-person" aria-pressed="false">First person</button>
              <button type="button" data-navigation-mode="third-person" aria-pressed="false">Third person</button>
            </div>
            <span class="infra-navigation-hint" id="infra-navigation-hint">Orbit: drag to rotate, pinch or scroll to zoom. Choose First person or Third person to explore.</span>
            <span class="infra-exterior-hint">Tap the building or Explore interior to see the server room.</span>
            <div class="infra-equipment-info" id="infra-equipment-info" hidden>
              <div class="infra-equipment-heading">
                <div><small id="infra-equipment-category">Infrastructure equipment</small><b id="infra-equipment-title">Equipment</b></div>
                <button type="button" id="infra-equipment-close" aria-label="Close equipment details">×</button>
              </div>
              <p id="infra-equipment-description">Select a rack or network device to inspect its illustrative details.</p>
            </div>
            <div class="infra-3d-caption" role="note">
              <i class="ri-satellite-line" aria-hidden="true"></i>
              <span>Animated Starlink satellite paths are illustrative, not live satellite telemetry.</span>
            </div>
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
          <button type="button" id="infra-map-tilt" class="active">3D tilt: on</button>
          <button type="button" id="infra-map-buildings" class="active">3D buildings: on</button>
          <button type="button" id="infra-map-globe">Globe view: off</button>
          <button type="button" id="infra-world-mode" class="active" aria-pressed="true">Satellite map</button>
        </div>
        <div class="infra-map-viewport">
          <div id="infra-map" class="infra-map-source-hidden" role="application" aria-label="Real satellite imagery map with elevation terrain, mapped roads, waterways and 3D building footprints for SVS Kokopo, Lae Head Office and Hagen"></div>
          <div id="infra-game-world" role="application" aria-label="Orbitable Three.js 3D landscape of real Papua New Guinea satellite imagery and elevation terrain">
            <canvas id="infra-game-world-canvas" aria-label="Interactive real 3D terrain with satellite-textured landscape and mapped buildings"></canvas>
            <div class="infra-game-world-hud">
              <div><b id="infra-world-focus-label">PAPUA NEW GUINEA · REGIONAL OVERVIEW</b><small>FULL PNG SATELLITE TERRAIN · LIVE HD MAP TILES · ROADS & 3D BUILDINGS</small></div>
              <button type="button" id="infra-world-reset">Reset view</button>
              <span class="infra-world-links-legend"><i aria-hidden="true"></i> RED LOGICAL VPN LINKS · KOKOPO ↔ LAE HO · HAGEN ↔ LAE HO</span>
              <span>Drag to move the map · right-drag to orbit · scroll or pinch to zoom · one-finger or two-finger drag on mobile</span>
            </div>
            <div class="infra-world-camera-controls" role="group" aria-label="3D terrain camera controls">
              <button type="button" id="infra-world-zoom-in" aria-label="Zoom in" title="Zoom in"><i class="ri-add-line" aria-hidden="true"></i></button>
              <button type="button" id="infra-world-zoom-out" aria-label="Zoom out" title="Zoom out"><i class="ri-subtract-line" aria-hidden="true"></i></button>
              <span aria-hidden="true"></span>
              <button type="button" id="infra-world-tilt-up" aria-label="Tilt camera up" title="Tilt camera up"><i class="ri-arrow-up-s-line" aria-hidden="true"></i></button>
              <button type="button" id="infra-world-tilt-down" aria-label="Tilt camera down" title="Tilt camera down"><i class="ri-arrow-down-s-line" aria-hidden="true"></i></button>
            </div>
          </div>
        </div>
        <div class="infra-map-status" id="infra-map-status" data-state="loading" role="status" aria-live="polite">Preparing the cached 3D regional terrain and HD city views for Kokopo, Lae HO and Hagen…</div>
        <div class="infra-map-attribution">Satellite imagery: <a href="https://www.esri.com/en-us/arcgis/products/arcgis-world-imagery" target="_blank" rel="noopener">Esri World Imagery</a>. Elevation: AWS Terrarium terrain tiles. Roads, waterways, place names and building footprints: OpenFreeMap / OpenStreetMap. VPN links are logical overlays. 3D building heights appear only where mapped data exists; these are not photogrammetric building reconstructions.</div>
      </div>
    </div>
  </section>

  <section class="infra-section" id="network-topology">
    <div class="infra-container">
      <div class="infra-section-head">
        <div><div class="infra-kicker">03 / Network topology</div><h2>Illustrative SVS network diagram.</h2></div>
        <p>This simplified example shows the WAN links, branch VPN clients, Lae Head Office hub and routing relationships across the three locations. It does not reproduce the original configuration or confidential operational data; every network value shown is illustrative.</p>
      </div>
      <div class="infra-topology-panel">
        <img src="{{ asset('images/svs_network_topology_monochrome.svg') }}" alt="SVS Kokopo and Hagen Starlink branch networks connected to the Lae Head Office MikroTik WireGuard hub" loading="lazy">
        <div class="infra-topology-foot"><span>Illustrative SVS network topology · sample values only · scalable vector diagram</span><a href="{{ asset('images/svs_network_topology_monochrome.svg') }}" download>Download illustrative SVG <i class="ri-download-line" aria-hidden="true"></i></a></div>
      </div>
    </div>
  </section>

  <section class="infra-section" id="routing-design">
    <div class="infra-container">
      <div class="infra-section-head">
        <div><div class="infra-kicker">04 / Routing and equipment</div><h2>How the sites connect.</h2></div>
        <p>This example shows the routing relationship: Kokopo and Hagen connect to the Lae Head Office hub. It is a conceptual view, not a copy of the original VPN configuration.</p>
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
      <div class="infra-bottom-note"><b>Illustrative addressing only:</b> Every IP address and subnet range above is a placeholder, not an original deployed range. DNS entries, VPN endpoints, keys and other confidential settings are intentionally omitted. Dashed lines show example logical VPN relationships, not physical routes.</div>
    </div>
  </section>

  <div class="infra-container infra-back-row"><a href="/#projects"><i class="ri-arrow-left-line" aria-hidden="true"></i> Back to selected projects</a><a href="#infra-top">Back to top <i class="ri-arrow-up-line" aria-hidden="true"></i></a></div>
</div>
@endsection

@push('scripts')
@vite('resources/js/infrastructure-svs.js')
@endpush
