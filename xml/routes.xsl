<?xml version="1.0" encoding="UTF-8"?>
<!-- XSLT: turns routes.xml into an HTML timetable page -->
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

  <xsl:output method="html" encoding="UTF-8" indent="yes"/>

  <xsl:template match="/routes">
    <html>
      <head>
        <title>Bus Route Timetable</title>
        <style>
          body { font-family: Arial, sans-serif; margin: 20px; }
          table { border-collapse: collapse; width: 100%; }
          th, td { border: 1px solid #999; padding: 8px; text-align: left; vertical-align: top; }
          th { background: #1f4e79; color: white; }
          tr:nth-child(even) { background: #f2f2f2; }
        </style>
      </head>
      <body>
        <p><a href="javascript:history.back()">&#8592; Back</a></p>
        <h2>College Bus Route Timetable</h2>
        <p>Generated on <xsl:value-of select="@generated"/> |
           Total routes: <xsl:value-of select="count(route)"/></p>

        <table>
          <tr>
            <th>No.</th>
            <th>Route</th>
            <th>Stops</th>
            <th>Monthly Fare</th>
            <th>Bus</th>
            <th>Driver</th>
          </tr>
          <xsl:for-each select="route">
            <xsl:sort select="name"/>
            <tr>
              <td><xsl:value-of select="position()"/></td>
              <td><xsl:value-of select="name"/></td>
              <td>
                <xsl:for-each select="stops/stop">
                  <xsl:value-of select="."/>
                  <xsl:if test="position() != last()"> &#8594; </xsl:if>
                </xsl:for-each>
              </td>
              <td>Rs. <xsl:value-of select="format-number(fare, '#,##0.00')"/></td>
              <td>
                <xsl:choose>
                  <xsl:when test="bus"><xsl:value-of select="bus/number"/></xsl:when>
                  <xsl:otherwise>-</xsl:otherwise>
                </xsl:choose>
              </td>
              <td>
                <xsl:choose>
                  <xsl:when test="bus/driver"><xsl:value-of select="bus/driver"/></xsl:when>
                  <xsl:otherwise>-</xsl:otherwise>
                </xsl:choose>
              </td>
            </tr>
          </xsl:for-each>
        </table>
      </body>
    </html>
  </xsl:template>

</xsl:stylesheet>