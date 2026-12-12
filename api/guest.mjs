function reply(status,data){return Response.json(data,{status,headers:{'Cache-Control':'no-store','X-Content-Type-Options':'nosniff'}})}
export async function GET(request){
 const code=new URL(request.url).searchParams.get('code')||'';
 if(!/^[A-HJ-NP-Z2-9]{8}$/.test(code))return reply(404,{ok:false});
 const base=process.env.SUPABASE_URL, key=process.env.SUPABASE_SERVICE_ROLE_KEY;
 if(!base||!key)return reply(503,{ok:false});
 try{
  const url=new URL('/rest/v1/wedding_guests',base);
  url.searchParams.set('select','name');url.searchParams.set('code','eq.'+code);url.searchParams.set('limit','1');
  const r=await fetch(url,{headers:{apikey:key,Authorization:'Bearer '+key},cache:'no-store'});
  if(!r.ok)return reply(503,{ok:false});
  const rows=await r.json();
  if(!rows[0]?.name)return reply(404,{ok:false});
  return reply(200,{ok:true,name:rows[0].name});
 }catch{return reply(503,{ok:false});}
}
