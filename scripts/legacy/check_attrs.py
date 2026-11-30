import xml.etree.ElementTree as ET

tree = ET.parse('docs/diagrams/domain_class_diagram.drawio')
root = tree.getroot()
attrs = root.find(".//*[@id='attrs_c_lifestyle']")
print("Raw value in memory:")
print(repr(attrs.attrib['value']))
