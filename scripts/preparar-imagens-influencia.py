"""Exporta miniaturas WebP e registra a origem de cada imagem editorial."""
import json
from io import BytesIO
from concurrent.futures import ThreadPoolExecutor
from pathlib import Path
from urllib.request import Request, urlopen
from PIL import Image, ImageDraw

ROOT=Path(__file__).resolve().parents[1]
metadata=json.loads((ROOT/'output/influencia/fontes-imagens.json').read_text(encoding='utf-8'))
overrides={
 'cthulhu-filme':'https://www.hplhs.org/images/movies/coctombplaza.jpg',
 'sussurro-filme':'https://www.hplhs.org/images/movies/twidmigomoon.jpg',
 'black-tom':'https://mpd-biblio-covers.imgix.net/9780765387868.jpg',
 'revival':'https://stephenking.com/promo/revival/cover.png',
 'dark-adventure':'https://www.hplhs.org/images/dart/cocimagecover.png',
}
fallback={'providence':'antigos','ktulu':'cthulhu'}
destination=ROOT/'public/img/influencia';destination.mkdir(parents=True,exist_ok=True)

def prepare(item):
 slug,data=item
 result={'slug':slug,'page':data['page'],'file':f'img/influencia/{slug}.webp'}
 try:
  if slug in fallback:
   source=ROOT/f'public/img/criaturas/{fallback[slug]}.webp'
   image=Image.open(source).convert('RGB'); result.update({'source':f'img/criaturas/{fallback[slug]}.webp','thematic':True})
  else:
   source=overrides.get(slug) or data['og'][0]
   if source.startswith('http://'):source='https://'+source[7:]
   with urlopen(Request(source,headers={'User-Agent':'Mozilla/5.0'}),timeout=30) as response: image=Image.open(BytesIO(response.read())).convert('RGB')
   result.update({'source':source,'thematic':False})
  image.thumbnail((960,720),Image.Resampling.LANCZOS)
  assert min(image.size)>=100, (slug,image.size)
  image.save(ROOT/'public'/result['file'],format='WEBP',quality=86,method=6)
  result['size']=image.size
 except Exception as error: result['error']=str(error)
 return result

if __name__=='__main__':
 results=list(ThreadPoolExecutor(max_workers=6).map(prepare,metadata.items()))
 (ROOT/'output/influencia/creditos-imagens.json').write_text(json.dumps(results,ensure_ascii=False,indent=2),encoding='utf-8')
 sheet=Image.new('RGB',(1000,5*205),'#102020');draw=ImageDraw.Draw(sheet)
 for index,item in enumerate(results):
  if 'error' in item:print(item['slug'],item['error']);continue
  image=Image.open(ROOT/'public'/item['file']);image.thumbnail((240,175))
  x=(index%4)*250;y=(index//4)*205
  sheet.paste(image,(x+(250-image.width)//2,y+(175-image.height)//2));draw.text((x+5,y+179),item['slug'],fill='#dacdad')
 sheet.save(ROOT/'output/influencia/revisao-imagens.jpg',quality=90)
 print('Preparadas:',sum('error' not in item for item in results),'de',len(results))
