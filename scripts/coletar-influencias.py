"""Coleta metadados públicos para selecionar imagens de referência editorial."""
import json
from concurrent.futures import ThreadPoolExecutor
from html.parser import HTMLParser
from pathlib import Path
from urllib.request import Request, urlopen
from urllib.parse import urljoin

ROOT = Path(__file__).resolve().parents[1]
SOURCES = {
    'cthulhu-filme': 'https://www.hplhs.org/mpcoc.php',
    'sussurro-filme': 'https://www.hplhs.org/mptwid.php',
    'color-out-of-space': 'https://www.acepictures.com/projects/color-out-of-space',
    'the-thing': 'https://www.universalpicturesathome.com/movies/the-thing-1982',
    're-animator': 'https://www.arrowvideo.com/p/re-animator-blu-ray/12946827/',
    'lovecraft-country-serie': 'https://www.hbomax.com/show/2528e938-b887-4be3-97d8-f5b698871e8c',
    'bloodborne': 'https://www.playstation.com/en-us/games/bloodborne/',
    'call-of-cthulhu-jogo': 'https://store.steampowered.com/app/399810/Call_of_Cthulhu/',
    'sinking-city': 'https://store.steampowered.com/app/750130/The_Sinking_City/',
    'dredge': 'https://store.steampowered.com/app/1562430/DREDGE/',
    'darkest-dungeon': 'https://store.steampowered.com/app/262060/Darkest_Dungeon/',
    'amnesia': 'https://store.steampowered.com/app/57300/Amnesia_The_Dark_Descent/',
    'black-tom': 'https://us.macmillan.com/books/9781427273802/theballadofblacktom/',
    'lovecraft-country-livro': 'https://www.panmacmillan.com/authors/matt-ruff/lovecraft-country/9781509883356',
    'providence': 'https://www.avatarpress.com/2015/03/first-look-at-alan-moores-providence/',
    'revival': 'https://stephenking.com/promo/revival/',
    'cthulhu-rpg': 'https://www.chaosium.com/call-of-cthulhu-starter-set/',
    'arkham-horror': 'https://www.fantasyflightgames.com/product/arkham-horror-third-edition/',
    'ktulu': 'https://www.metallica.com/releases/albums/ride-the-lightning-album.html',
    'dark-adventure': 'https://www.hplhs.org/dart.php',
}

class Metadata(HTMLParser):
    def __init__(self, base):
        super().__init__(); self.base=base; self.images=[]; self.og=[]
    def handle_starttag(self,tag,attrs):
        a=dict(attrs)
        if tag=='meta' and a.get('property',a.get('name')) in ('og:image','twitter:image') and a.get('content'):
            self.og.append(urljoin(self.base,a['content']))
        if tag=='img':
            src=a.get('src') or a.get('data-src')
            if src and not src.startswith('data:'):
                self.images.append({'url':urljoin(self.base,src),'alt':a.get('alt','')})

def collect(item):
    slug,url=item
    try:
        request=Request(url,headers={'User-Agent':'Mozilla/5.0'})
        with urlopen(request,timeout=25) as response:
            html=response.read().decode('utf-8',errors='replace'); base=response.url
        parser=Metadata(base);parser.feed(html)
        return slug,{'page':url,'resolved':base,'og':list(dict.fromkeys(parser.og)),'images':parser.images}
    except Exception as error:
        return slug,{'page':url,'error':str(error)}

if __name__=='__main__':
    result=dict(ThreadPoolExecutor(max_workers=6).map(collect,SOURCES.items()))
    folder=ROOT/'output/influencia';folder.mkdir(parents=True,exist_ok=True)
    (folder/'fontes-imagens.json').write_text(json.dumps(result,ensure_ascii=False,indent=2),encoding='utf-8')
    for slug,item in result.items():
        print(slug,json.dumps({'og':item.get('og'),'candidates':item.get('images',[])[:3],'error':item.get('error')},ensure_ascii=True))
